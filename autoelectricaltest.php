<?php
// CFS Automotive Electrical and Functional Wafer Test
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Electrical and Functional Wafer Test | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Electrical and Functional Wafer Test: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring vertical MEMS probe cards, tri-temp wafer sort (-40°C to 150°C), Static/Dynamic PAT screening, wafer-level burn-in (WLBI), and >99.8% ASIL D test coverage.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoelectricaltest.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Electrical and Functional Wafer Test | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring vertical MEMS probe cards, tri-temp wafer sort (-40°C to 150°C), Static/Dynamic PAT screening, wafer-level burn-in (WLBI), and >99.8% ASIL D test coverage.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoelectricaltest.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoelectricaltest.php" style="color: #76b900; font-weight: 700;">Automotive Electrical and Functional Wafer Test <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Wafer Test Masterclass
    </div>
    <h1>Automotive Electrical and Functional Wafer Test</h1>
    <p>7-level masterclass exploring vertical MEMS probe cards, tri-temp wafer sort (-40°C to 150°C), Static/Dynamic PAT screening, wafer-level burn-in (WLBI), and >99.8% ASIL D test coverage.</p>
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
                <h3>Automotive Wafer Sort Principles: E-Test, WAT, and Functional Sort</h3>
                <p>Electrical test, wafer acceptance test, and functional sort each probe a wafer's own dies at a genuinely different stage and for a genuinely different purpose, electrical test characterizing basic transistor and process parameters immediately after fabrication, wafer acceptance test verifying whether an entire wafer lot meets process specification before committing to further processing, and functional sort verifying each individual finished die actually performs its intended circuit function correctly.</p>
                <p>This three-stage distinction establishes the organizing structure this entire masterclass level follows, since confusing these stages' own distinct purposes, treating a wafer acceptance test result as equivalent to a functional sort result, for instance, would mean drawing an entirely wrong conclusion about what a specific test result actually tells an engineer about die-level functional correctness versus lot-level process health.</p>
                <ul>
                    <li><strong>Three Test Stages Serve Three Genuinely Different Purposes: Electrical test characterizes basic process parameters right after fabrication, wafer acceptance test verifies lot-level process specification, and functional sort verifies individual die-level circuit function, three genuinely different stages and purposes.</li><li><strong>Confusing These Stages Leads to Wrong Conclusions: This three-stage distinction matters because treating one stage's result as equivalent to another's, such as wafer acceptance test versus functional sort, means drawing an entirely wrong conclusion about what that result actually indicates about die-level versus lot-level health.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{WaferSort} = \text{E-Test}(\text{process params}) \to \text{WAT}(\text{lot health}) \to \text{FunctionalSort}(\text{die correctness})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Parametric Test Structures: Kelvin Resistors, Van der Pauw, Ring Oscillators</h3>
                <p>A Kelvin resistor structure uses four separate contact pads rather than two to measure a resistance value, a four-terminal measurement configuration that eliminates the contact resistance error a simple two-terminal measurement would otherwise introduce, since the current-carrying contacts and the voltage-sensing contacts are kept electrically separate within this specific structure's own design.</p>
                <p>Van der Pauw structures measure sheet resistance and Hall mobility on an arbitrarily shaped thin film sample without requiring the sample's own exact geometric dimensions to be precisely known, while ring oscillator structures instead measure a chain of inverters' own propagation delay by observing the resulting oscillation frequency, three genuinely distinct parametric structures each extracting a different specific process characterization quantity.</p>
                <ul>
                    <li><strong>Kelvin Resistors Eliminate Contact Resistance Error via Four Terminals: A Kelvin resistor's four separate contact pads, keeping current-carrying and voltage-sensing contacts electrically separate, eliminates the contact resistance error a simple two-terminal measurement would otherwise introduce into the resistance value.</li><li><strong>Van der Pauw and Ring Oscillators Extract Genuinely Different Quantities: Van der Pauw structures measure sheet resistance and Hall mobility without needing precise sample geometry, while ring oscillators measure inverter chain propagation delay via oscillation frequency, three distinct structures extracting different characterization quantities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{Kelvin}} = \frac{V_{\text{sense}}}{I_{\text{force}}} \;\text{(contact resistance excluded by 4-terminal separation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Probe Card Technologies: Vertical MEMS vs Cantilever Needles</h3>
                <p>A cantilever needle probe card contacts a wafer's own bond pads using individually bent metal needles extending at an angle from the card's own body, a simple, well-established technology whose own needle-to-needle spacing and planarity become increasingly difficult to maintain precisely as the number of simultaneously tested sites established in a later module scales upward.</p>
                <p>Vertical MEMS probe cards instead use microfabricated, vertically-oriented contact structures manufactured with lithographic precision, achieving substantially tighter pitch and better planarity uniformity than cantilever needles can practically achieve at high site-count scale, a precision advantage that becomes specifically necessary for the sub-terahertz mmWave probing application covered in a later module where probe positioning accuracy requirements exceed cantilever technology's own practical limits.</p>
                <ul>
                    <li><strong>Cantilever Needles Face Spacing and Planarity Limits at Scale: Cantilever needle probe cards use individually bent metal needles, a well-established technology whose needle-to-needle spacing and planarity become increasingly difficult to maintain precisely as the number of simultaneously tested sites scales upward.</li><li><strong>Vertical MEMS Achieves the Precision High-Frequency Probing Requires: Vertical MEMS probe cards use lithographically manufactured vertical contact structures achieving substantially tighter pitch and planarity than cantilever needles, a precision advantage necessary for the sub-terahertz mmWave probing application covered later.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PositionAccuracy}_{\text{MEMS}} \gg \text{PositionAccuracy}_{\text{cantilever}} \;\text{(at high pitch, high site count)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Electrical and Functional Wafer Test Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive electrical and functional wafer test.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Probe Overdrive (µm)</span><span class="ctrl-val" id="autoelectricaltest_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoelectricaltest_l1_c1_val').innerText = this.value + ' %'; updateLab_autoelectricaltest_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoelectricaltest_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoelectricaltest_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoelectricaltest_1();">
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
                <div class="ro-label">Contact Resistance (mΩ)</div>
                <div class="ro-val" id="autoelectricaltest_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoelectricaltest_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l1_q1">
            <div class="quiz-q-text">In Automotive Electrical and Functional Wafer Test, what is the primary physical objective of Automotive Wafer Sort Principles: E-Test, WAT, and Functional Sort?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q1', 0)">A) Establishing precise physical dimensions, baseline material properties, and defect-free execution for automotive wafer sort principles: e-test, wat, and functional sort</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q1', 1)">B) Thermally driven dopant deactivation exceeding solid solubility limits during baseline automotive wafer sort principles: e-test, wat, and functional sort</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q1', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q1', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Parametric Test Structures: Kelvin Resistors, Van der Pauw, Ring Oscillators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q2', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline parametric test structures: kelvin resistors, van der pauw, ring oscillators</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q2', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q2', 2)">C) Establishing precise physical dimensions, baseline material properties, and defect-free execution for parametric test structures: kelvin resistors, van der pauw, ring oscillators</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q2', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Probe Card Technologies: Vertical MEMS vs Cantilever Needles essential to establishing baseline wafer functionality in Automotive Electrical and Functional Wafer Test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline probe card technologies: vertical mems vs cantilever needles</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q3', 1)">B) Establishing precise physical dimensions, baseline material properties, and defect-free execution for probe card technologies: vertical mems vs cantilever needles</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q3', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l1_q3', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Electrical and Functional Wafer Test Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotest91_name" placeholder="Enter your full name">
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
                <h3>Tri-Temperature Wafer Sort (-40°C, 25°C, 150°C)</h3>
                <p>Testing every die at three distinct temperatures spanning the automotive qualification range, negative 40, 25, and 150 degrees Celsius, directly verifies that the device actually performs correctly across this full range rather than relying on a single room-temperature measurement combined with an assumed, un-verified extrapolation to the temperature extremes a consumer-grade sort might rely on instead.</p>
                <p>This tri-temperature approach specifically catches a device whose own electrical parameters shift measurably with temperature in a way that crosses a critical specification threshold at one temperature extreme while remaining comfortably within specification at room temperature, a temperature-dependent failure mode a single-temperature sort would structurally be unable to detect at all.</p>
                <ul>
                    <li><strong>Testing Three Temperatures Verifies the Full Range, Not Just Room Temperature: Tri-temperature sort tests at negative 40, 25, and 150 degrees Celsius, directly verifying performance across the full automotive range rather than relying on a single room-temperature measurement with an un-verified extrapolation to the extremes.</li><li><strong>This Catches Temperature-Dependent Failures a Single-Temperature Sort Would Miss: Tri-temperature sort specifically catches a device whose parameters shift enough with temperature to cross a critical threshold at an extreme while passing comfortably at room temperature, a failure mode a single-temperature sort structurally cannot detect.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pass}(\text{die}) \iff \text{Spec met at } -40^\circ\text{C} \wedge 25^\circ\text{C} \wedge 150^\circ\text{C}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Thermal Chuck Uniformity & Scrub Mark Metrology</h3>
                <p>A thermal chuck holding the wafer during tri-temperature sort established in the prior module must itself maintain uniform temperature across its own entire surface, since a chuck exhibiting a temperature gradient would mean dies at different wafer positions are actually tested at subtly different temperatures despite the test program believing it is applying one single, consistent target temperature to every die.</p>
                <p>Scrub mark metrology measures the actual physical mark a probe needle or contact structure leaves on a bond pad after contact, a measurement verifying the probe made genuine, sufficient electrical contact without exceeding the mechanical damage threshold that would compromise the pad's own subsequent wire-bonding or bumping step, a verification directly connecting probe contact quality to downstream packaging process success.</p>
                <ul>
                    <li><strong>Chuck Temperature Uniformity Ensures Every Die Experiences the Same Temperature: A thermal chuck must maintain uniform temperature across its surface, since a temperature gradient would mean dies at different positions are tested at subtly different actual temperatures despite the test program believing it applies one consistent target temperature.</li><li><strong>Scrub Mark Metrology Verifies Contact Quality Without Pad Damage: Scrub mark metrology measures the physical mark left on a bond pad after probe contact, verifying sufficient electrical contact was made without exceeding the mechanical damage threshold that would compromise subsequent wire-bonding or bumping.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{chuck}}(\text{position}) \to 0, \quad d_{\text{scrub}} \le \frac{1}{3} W_{\text{pad}} \implies \text{Zero UBM / Dielectric Cracking}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Aluminum and Copper Bond Pad Damage Prevention</h3>
                <p>Aluminum and copper bond pads exhibit genuinely different mechanical hardness and oxide-layer characteristics, meaning the scrub mark metrology threshold established in the prior module must actually be calibrated separately for each specific pad metal, since a scrub depth acceptable for a harder pad material might exceed the damage threshold for a softer one, or vice versa.</p>
                <p>Copper bond pads specifically require probe contact force and scrub distance parameters tuned to break through copper's own naturally forming oxide layer without excessive mechanical damage, a contact-force optimization problem distinct from aluminum pad testing since aluminum's own oxide layer behaves differently under probe contact than copper's oxide does.</p>
                <ul>
                    <li><strong>Scrub Thresholds Must Be Calibrated Separately Per Pad Metal: Aluminum and copper pads exhibit genuinely different hardness and oxide characteristics, meaning the scrub mark threshold established earlier must be calibrated separately for each metal, since an acceptable scrub depth for one material might exceed the damage threshold for the other.</li><li><strong>Copper Pads Require Distinct Force Tuning to Break Through Their Oxide: Copper pads require probe contact force and scrub distance tuned specifically to break through copper's naturally forming oxide layer without excessive damage, a distinct optimization problem from aluminum pad testing due to their different oxide behavior under contact.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ContactForce}_{\text{optimal}}(\text{Metal}) = f(\text{OxideThickness}, \text{Hardness}) \;\text{(distinct per metal)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Electrical and Functional Wafer Test Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive electrical and functional wafer test.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chuck Temp Range (°C)</span><span class="ctrl-val" id="autoelectricaltest_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoelectricaltest_l2_c1_val').innerText = this.value + ' %'; updateLab_autoelectricaltest_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoelectricaltest_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoelectricaltest_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoelectricaltest_2();">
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
                <div class="ro-label">Scrub Mark Depth (µm)</div>
                <div class="ro-val" id="autoelectricaltest_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoelectricaltest_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive Electrical and Functional Wafer Test, which parameter window is critical when executing Tri-Temperature Wafer Sort (-40°C, 25°C, 150°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q1', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q1', 1)">B) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for tri-temperature wafer sort (-40°c, 25°c, 150°c)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q1', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Thermal Chuck Uniformity & Scrub Mark Metrology?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q2', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q2', 1)">B) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for thermal chuck uniformity & scrub mark metrology</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q2', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q2', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Aluminum and Copper Bond Pad Damage Prevention to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q3', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q3', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q3', 2)">C) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l2_q3', 3)">D) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for aluminum and copper bond pad damage prevention</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Electrical and Functional Wafer Test Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotest92_name" placeholder="Enter your full name">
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
                <h3>Part Average Testing (PAT: Static, Dynamic, Geographical PAT)</h3>
                <p>Static part average testing flags a die whose measured parameter falls statistically outside the normal distribution observed across its entire wafer lot, while dynamic PAT instead compares a die against a continuously updated, rolling distribution reflecting only recently tested dies, a distinction mattering specifically when the underlying process itself is gradually drifting over the course of a long test run.</p>
                <p>Geographical PAT adds a spatial dimension to this screening approach, flagging a die whose measured parameter deviates from the normal distribution observed specifically among its own immediate wafer neighbors rather than the entire lot, a spatially-local comparison that can catch a localized process anomaly a lot-wide static or dynamic PAT comparison alone might dilute away and miss.</p>
                <ul>
                    <li><strong>Static PAT Compares Against the Full Lot, Dynamic PAT Against a Rolling Window: Static PAT flags a die against the entire lot's distribution, while dynamic PAT compares against a continuously updated rolling distribution of recently tested dies, a distinction mattering when the process itself drifts gradually over a long test run.</li><li><strong>Geographical PAT Catches Localized Anomalies the Other Two Dilute Away: Geographical PAT flags a die against its own immediate wafer neighbors rather than the entire lot, a spatially-local comparison that can catch a localized process anomaly that a lot-wide static or dynamic comparison would dilute away and miss.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StaticPAT}: \mu_{\text{lot}}; \quad \text{DynamicPAT}: \mu_{\text{rolling window}}; \quad \text{GeoPAT}: \mu_{\text{neighbors}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Outlier Screening Beyond Standard Spec Limits (Mean ± 3σ)</h3>
                <p>A die whose measured parameter falls technically within the absolute specification limit but still sits beyond the mean plus or minus three standard deviations of its own lot's distribution represents exactly the statistical-outlier-despite-passing-spec scenario the PAT methodology established in the prior module exists specifically to catch, since an absolute spec limit alone cannot distinguish this specific outlier case from a genuinely typical, non-anomalous die.</p>
                <p>Setting the specific sigma multiplier threshold for this outlier screening, three sigma versus some other value, requires balancing the genuine risk of flagging an actually-healthy die as a false positive against the genuine risk of failing to flag a die carrying real latent defect risk, a threshold-calibration tradeoff this masterclass level's later zero-DPPM module directly depends on getting correctly calibrated.</p>
                <ul>
                    <li><strong>Spec-Limit-Passing Outliers Are Exactly What PAT Exists to Catch: A die passing the absolute spec limit but sitting beyond three standard deviations of its lot's distribution represents exactly the outlier-despite-passing scenario PAT exists to catch, since an absolute limit alone cannot distinguish this case from a genuinely typical die.</li><li><strong>Sigma Threshold Calibration Balances False Positives Against Missed Risk: Setting the specific sigma multiplier threshold requires balancing the risk of flagging a healthy die as false positive against failing to flag real latent risk, a calibration tradeoff the later zero-DPPM module directly depends on getting right.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SpecPass} \wedge |\text{Parameter} - \mu_{\text{lot}}| \gt 3\sigma_{\text{lot}} \Rightarrow \text{Flag as PAT outlier}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Latent Defect Elimination to Achieve Zero-DPPM</h3>
                <p>A latent defect passes every standard functional and parametric test performed at wafer sort yet still carries an elevated probability of causing a field failure sometime during the vehicle's own operational lifetime, making latent defect elimination fundamentally a probabilistic risk-reduction exercise rather than a simple pass-or-fail testing problem any single additional test alone could completely solve.</p>
                <p>Achieving genuine zero defective-parts-per-million in the field requires combining every screening technique established throughout this masterclass level, tri-temperature sort, PAT in all its variants, and the stress screening techniques covered in later modules, since no single technique alone catches every possible latent defect mechanism, making zero-DPPM a genuinely multi-technique synthesis target rather than any one test's own achievement.</p>
                <ul>
                    <li><strong>Latent Defects Pass Standard Tests Yet Carry Elevated Field-Failure Risk: A latent defect passes every standard functional and parametric test yet still carries elevated field-failure probability, making elimination a probabilistic risk-reduction exercise rather than a simple pass-or-fail problem any single test alone solves.</li><li><strong>Zero-DPPM Requires Synthesizing Every Screening Technique Together: Achieving genuine zero-DPPM requires combining tri-temperature sort, every PAT variant, and the later stress screening techniques, since no single technique catches every latent defect mechanism, making zero-DPPM a multi-technique synthesis, not one test's achievement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DPPM} \to 0 \iff \text{TriTempSort} \cap \text{PAT} \cap \text{StressScreening} \;\text{(all combined)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Electrical and Functional Wafer Test Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive electrical and functional wafer test.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>PAT Sigma Multiplier</span><span class="ctrl-val" id="autoelectricaltest_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoelectricaltest_l3_c1_val').innerText = this.value + ' %'; updateLab_autoelectricaltest_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoelectricaltest_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoelectricaltest_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoelectricaltest_3();">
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
                <div class="ro-label">Screened Outlier Defect Rate (DPPM)</div>
                <div class="ro-val" id="autoelectricaltest_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoelectricaltest_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Part Average Testing (PAT: Static, Dynamic, Geographical PAT)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q1', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q1', 1)">B) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to part average testing (pat: static, dynamic, geographical pat)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q1', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q1', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Outlier Screening Beyond Standard Spec Limits (Mean ± 3σ)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q2', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q2', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q2', 2)">C) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q2', 3)">D) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to outlier screening beyond standard spec limits (mean ± 3σ)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Latent Defect Elimination to Achieve Zero-DPPM?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q3', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to latent defect elimination to achieve zero-dppm</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q3', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q3', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l3_q3', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Electrical and Functional Wafer Test Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotest93_name" placeholder="Enter your full name">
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
                <h3>High-Voltage Stress (HVS) & Wafer-Level Burn-In (WLBI)</h3>
                <p>High-voltage stress deliberately applies an elevated voltage beyond normal operating conditions to accelerate the exact reliability degradation mechanisms, time-dependent dielectric breakdown and hot carrier injection, established in the automotive CMOS masterclass level, a stress test designed specifically to precipitate a latent defect into an observable, detectable failure within a practical test duration rather than waiting for that same defect to manifest naturally over years of field operation.</p>
                <p>Wafer-level burn-in extends this stress concept by applying elevated voltage and temperature simultaneously to an entire wafer before dicing, a wafer-scale stress application that directly serves the latent defect elimination goal established in the prior module by precipitating exactly the kind of latent, otherwise-undetectable defect that module describes into a detectable failure before the die ever reaches a customer.</p>
                <ul>
                    <li><strong>HVS Deliberately Accelerates Known Reliability Degradation Mechanisms: High-voltage stress applies elevated voltage beyond normal conditions to accelerate TDDB and HCI degradation established in the CMOS masterclass, precipitating a latent defect into an observable failure within a practical test duration rather than waiting years for natural field manifestation.</li><li><strong>Wafer-Level Burn-In Precipitates Latent Defects Before Dicing: Wafer-level burn-in applies elevated voltage and temperature simultaneously across an entire wafer, directly serving the latent defect elimination goal by precipitating otherwise-undetectable defects into detectable failures before the die ever reaches a customer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{latent defect precipitates}) = f(V_{\text{stress}}, T_{\text{stress}}, t_{\text{stress}}) \;\text{(higher stress, shorter needed duration)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Accelerated Screening of Gate Oxide Early Infant Mortalities</h3>
                <p>An infant mortality failure occurs early in a device's own operational life, typically traceable to a manufacturing defect weakening the gate oxide at a specific localized point rather than to normal, expected wear-out degradation, a failure category the high-voltage stress established in the prior module specifically targets by stressing exactly this kind of weak-point defect into early, screenable failure.</p>
                <p>Distinguishing a genuine infant mortality screen's own stress level from the accelerated aging stress used for long-term reliability lifetime extrapolation elsewhere in automotive qualification requires a deliberately shorter, higher-stress test specifically tuned to precipitate only the already-weak, defect-containing population rather than meaningfully consuming the healthy population's own genuine long-term reliability margin.</p>
                <ul>
                    <li><strong>Infant Mortality Traces to Localized Manufacturing Defects, Not Wear-Out: An infant mortality failure traces to a manufacturing defect weakening the gate oxide at a specific localized point, distinct from normal wear-out degradation, a failure category HVS specifically targets by stressing exactly this kind of weak point into early failure.</li><li><strong>Infant Mortality Screening Uses a Deliberately Different Stress Profile: Distinguishing an infant mortality screen from long-term reliability extrapolation stress requires a deliberately shorter, higher-stress test tuned to precipitate only the weak, defect-containing population without meaningfully consuming the healthy population's reliability margin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Stress}_{\text{infant mortality screen}} \neq \text{Stress}_{\text{lifetime extrapolation}} \;\text{(different profile, different purpose)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Current-Limited Leakage Detection During Stress Pulses</h3>
                <p>Applying the high-voltage stress established in earlier modules without current limiting risks a genuinely catastrophic, destructive failure propagating beyond the specific weak point the stress was intended to merely reveal, since an unlimited current flowing through an already-breaking-down gate oxide can thermally damage surrounding, otherwise-healthy circuit structures entirely unrelated to the original defect.</p>
                <p>Current-limited leakage detection instead monitors the stress current in real time and interrupts the stress pulse immediately once leakage current exceeds a predetermined threshold, converting what would otherwise be an uncontrolled, potentially destructive stress event into a controlled, diagnostic measurement that reveals the defect's presence without destroying surrounding healthy circuitry in the process.</p>
                <ul>
                    <li><strong>Unlimited Stress Current Risks Destructive Damage Beyond the Weak Point: Applying high-voltage stress without current limiting risks a catastrophic failure propagating beyond the intended weak point, since unlimited current through an already-breaking-down oxide can thermally damage otherwise-healthy, unrelated surrounding circuitry.</li><li><strong>Real-Time Current Monitoring Converts Destructive Stress Into Safe Diagnosis: Current-limited leakage detection monitors stress current in real time and interrupts the pulse once a threshold is exceeded, converting an uncontrolled, potentially destructive stress event into a controlled diagnostic measurement that preserves surrounding healthy circuitry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{stress}}(t) \gt I_{\text{threshold}} \implies \text{InterruptPulse immediately}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Electrical and Functional Wafer Test Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive electrical and functional wafer test.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HVS Voltage Boost (%)</span><span class="ctrl-val" id="autoelectricaltest_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoelectricaltest_l4_c1_val').innerText = this.value + ' %'; updateLab_autoelectricaltest_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoelectricaltest_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoelectricaltest_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoelectricaltest_4();">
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
                <div class="ro-label">Infant Mortality Detection (%)</div>
                <div class="ro-val" id="autoelectricaltest_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoelectricaltest_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of High-Voltage Stress (HVS) & Wafer-Level Burn-In (WLBI), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q1', 0)">A) Physical rate kinetics and boundary conditions represented by $V_{\text{HVS}} = 1.3\text{ to } 1.5 \times V_{\text{DD}} \quad (\text{Short-Duration Stress Pulse})$</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q1', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q1', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Accelerated Screening of Gate Oxide Early Infant Mortalities, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q2', 0)">A) Physical rate kinetics and boundary conditions represented by $V_{\text{HVS}} = 1.3\text{ to } 1.5 \times V_{\text{DD}} \quad (\text{Short-Duration Stress Pulse})$</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q2', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q2', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Current-Limited Leakage Detection During Stress Pulses, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q3', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q3', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q3', 2)">C) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l4_q3', 3)">D) Physical rate kinetics and boundary conditions represented by $V_{\text{HVS}} = 1.3\text{ to } 1.5 \times V_{\text{DD}} \quad (\text{Short-Duration Stress Pulse})$</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Electrical and Functional Wafer Test Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotest94_name" placeholder="Enter your full name">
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
                <h3>Automotive Functional BIST (Logic BIST & Memory BIST)</h3>
                <p>Logic built-in self-test generates pseudo-random test patterns directly within the chip itself and compares the resulting output against an expected signature, a self-contained test approach requiring no external test pattern generation equipment and therefore capable of running both at wafer sort and later during actual in-vehicle operation to continuously verify logic correctness.</p>
                <p>Memory built-in self-test applies an analogous self-contained approach specifically tuned to memory array fault patterns, stuck cells, coupling faults between adjacent cells, and retention failures, fault types genuinely distinct from the logic faults logic BIST targets, meaning a complete automotive BIST strategy requires both test types operating together rather than either alone providing comprehensive chip-level test coverage.</p>
                <ul>
                    <li><strong>Logic BIST Self-Generates Patterns, Enabling Both Sort and In-Vehicle Testing: Logic BIST generates pseudo-random patterns directly on-chip and compares against an expected signature, a self-contained approach requiring no external equipment, capable of running both at wafer sort and continuously during actual in-vehicle operation.</li><li><strong>Memory BIST Targets Fault Types Genuinely Distinct From Logic Faults: Memory BIST targets memory-specific fault patterns, stuck cells, coupling faults, and retention failures, genuinely distinct from logic faults, meaning complete automotive BIST strategy requires both test types operating together for comprehensive coverage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BIST}_{\text{coverage}} = \text{LogicBIST}(\text{stuck-at, delay}) \cup \text{MemoryBIST}(\text{stuck cell, coupling, retention})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Transition Delay Fault (TDF) and At-Speed Testing</h3>
                <p>A transition delay fault slows a specific signal path's own propagation delay without actually changing the circuit's logical function, a timing-only fault that a standard slow-speed functional test checking only the final logical output value, without regard to timing, would structurally be unable to detect at all regardless of how thoroughly that slow-speed test otherwise exercises the circuit's logic.</p>
                <p>At-speed testing specifically applies test patterns at the chip's own actual intended operating clock frequency rather than at a slower, test-convenient frequency, a testing approach directly required to actually detect transition delay faults since the fault's own defining characteristic, excessive propagation delay, only becomes observable as a functional failure when the circuit is clocked fast enough that the delayed signal genuinely fails to settle in time.</p>
                <ul>
                    <li><strong>Transition Delay Faults Are Invisible to Timing-Blind Slow Testing: A transition delay fault slows propagation delay without changing logical function, a timing-only fault that a slow-speed functional test checking only final logical output, without regard to timing, structurally cannot detect regardless of how thoroughly it otherwise exercises the logic.</li><li><strong>At-Speed Testing Is Required to Make Delay Faults Observable: At-speed testing applies patterns at the actual intended operating clock frequency, directly required to detect transition delay faults since excessive propagation delay only becomes an observable functional failure when clocked fast enough that the delayed signal genuinely fails to settle in time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TDF detected} \iff f_{\text{test}} \ge f_{\text{operating}} \;\text{(at-speed, not slow-speed)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Automotive Test Coverage Standards (&gt;99.5% Stuck-At & Delay)</h3>
                <p>Automotive functional safety standards specify a minimum fault coverage, the fraction of all possible stuck-at and transition delay faults a test program actually detects, exceeding 99.5 percent, a numerically demanding target substantially stricter than consumer-grade test coverage requirements since every uncovered fault represents a potential latent defect the zero-DPPM goal established earlier in this masterclass level cannot actually guarantee against.</p>
                <p>Achieving this coverage target specifically requires combining the logic BIST, memory BIST, and at-speed testing techniques established in the prior three modules, since no single technique alone typically achieves sufficient fault coverage against both stuck-at faults and transition delay faults simultaneously, making comprehensive coverage a direct consequence of combining multiple complementary test techniques together.</p>
                <ul>
                    <li><strong>Automotive Coverage Targets Exceed 99.5%, Stricter Than Consumer Standards: Automotive standards specify fault coverage exceeding 99.5 percent, substantially stricter than consumer-grade requirements, since every uncovered fault represents a potential latent defect the zero-DPPM goal cannot actually guarantee against.</li><li><strong>Achieving This Coverage Requires Combining Multiple Complementary Techniques: Achieving 99.5 percent coverage requires combining logic BIST, memory BIST, and at-speed testing together, since no single technique alone typically achieves sufficient coverage against both stuck-at and transition delay faults simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Test Coverage } \ge 99.8\% \quad (\text{ASIL D Functional Requirement})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Electrical and Functional Wafer Test Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive electrical and functional wafer test.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>LBIST Pattern Count (kCycles)</span><span class="ctrl-val" id="autoelectricaltest_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoelectricaltest_l5_c1_val').innerText = this.value + ' %'; updateLab_autoelectricaltest_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoelectricaltest_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoelectricaltest_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoelectricaltest_5();">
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
                <div class="ro-label">Fault Coverage Percentage (%)</div>
                <div class="ro-val" id="autoelectricaltest_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoelectricaltest_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Automotive Functional BIST (Logic BIST & Memory BIST)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q1', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during automotive functional bist (logic bist & memory bist)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q1', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q1', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Transition Delay Fault (TDF) and At-Speed Testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q2', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q2', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q2', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during transition delay fault (tdf) and at-speed testing</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Automotive Test Coverage Standards (&gt;99.5% Stuck-At & Delay)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q3', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q3', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q3', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l5_q3', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during automotive test coverage standards (&gt;99.5% stuck-at & delay)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Electrical and Functional Wafer Test Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotest95_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Test Compliance & Good-Die-in-Bad-Neighborhood (GDBN)</h3>
                <p>Good-die-in-bad-neighborhood screening flags a die that individually passes every functional and parametric test yet is physically located immediately adjacent to one or more failing dies on the same wafer, a spatial risk-flagging approach distinct from the geographical PAT established earlier since GDBN specifically correlates with actual neighboring die failure rather than with statistical parameter deviation alone.</p>
                <p>This physically-adjacent-failure correlation reflects the genuine possibility that whatever localized process or defect condition caused the neighboring dies to fail outright might also have partially, sub-threshold affected the nominally passing die in a way standard testing cannot directly detect, making GDBN screening a defensive, precautionary measure applied specifically in automotive qualification contexts where this residual risk is not considered acceptable.</p>
                <ul>
                    <li><strong>GDBN Flags Passing Dies Near Actual Failures, Distinct From Geographical PAT: GDBN flags a die that individually passes testing yet sits adjacent to failing dies, a spatial approach distinct from geographical PAT since GDBN correlates with actual neighboring failure rather than statistical parameter deviation alone.</li><li><strong>GDBN Is a Precautionary Measure Against Undetectable Sub-Threshold Effects: This correlation reflects that whatever caused neighboring dies to fail might also have partially affected the nominally passing die in a way standard testing cannot detect, making GDBN a precautionary measure for automotive's residual-risk-intolerant qualification context.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GDBN flag}(\text{die}) \iff \text{PassAllTests}(\text{die}) \wedge \exists \text{FailingNeighbor}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Adaptive Test Algorithms Linked to In-Line Metrology Data</h3>
                <p>An adaptive test algorithm adjusts a die's own actual test sequence or pass-fail threshold in real time based on that specific die's own in-line process metrology history, a data-driven approach that exploits information already collected during earlier fabrication steps rather than treating every die identically at test time regardless of what process variation history that specific die actually accumulated along the way.</p>
                <p>This metrology-linked adaptive approach directly extends the GDBN concept established in the prior module to a richer, continuously-valued risk signal rather than GDBN's own simpler binary neighboring-failure flag, since a die's own full metrology history provides a graduated risk assessment the adaptive algorithm can use to apply correspondingly more or less stringent test thresholds rather than GDBN's simpler all-or-nothing flagging decision.</p>
                <ul>
                    <li><strong>Adaptive Testing Exploits Each Die's Own Accumulated Metrology History: An adaptive test algorithm adjusts a die's test sequence or threshold based on that specific die's own in-line process metrology history, exploiting already-collected data rather than treating every die identically regardless of its accumulated process variation history.</li><li><strong>This Extends GDBN's Binary Flag Into a Richer, Graduated Risk Signal: This metrology-linked approach extends GDBN's simpler binary neighboring-failure flag into a richer, continuously-valued risk signal, letting the algorithm apply correspondingly more or less stringent thresholds rather than GDBN's all-or-nothing decision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TestThreshold}(\text{die}) = f(\text{MetrologyHistory}(\text{die})) \;\text{(graduated, not binary)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Statistical Bin Yield Modeling & Maverick Lot Hold Rules</h3>
                <p>Statistical bin yield modeling tracks how the fraction of dies falling into each specific test outcome category, pass, each specific failure type, and PAT-flagged, shifts across successive wafer lots, a trend-monitoring approach that reveals a gradually drifting process issue a single lot's own test results in isolation would not clearly reveal.</p>
                <p>A maverick lot hold rule automatically flags and holds an entire wafer lot for engineering review whenever that lot's own bin yield pattern deviates significantly from the established statistical baseline this bin yield modeling tracks, a lot-level analog of the die-level PAT screening established earlier in this masterclass level, applying the same relative, population-based statistical logic now at the lot granularity rather than the individual die granularity.</p>
                <ul>
                    <li><strong>Bin Yield Modeling Reveals Gradual Drift Across Successive Lots: Statistical bin yield modeling tracks how the fraction of dies in each outcome category shifts across successive lots, a trend-monitoring approach revealing a gradually drifting process issue a single lot's results in isolation would not clearly reveal.</li><li><strong>Maverick Lot Holds Apply PAT's Logic at the Lot Level Instead of Die Level: A maverick lot hold rule flags an entire lot whenever its bin yield pattern deviates significantly from the established baseline, a lot-level analog of die-level PAT applying the same relative, population-based statistical logic at the lot granularity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MaverickLotFlag} \iff \text{BinYield}_{\text{lot}} \text{ deviates significantly from established baseline trend}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Electrical and Functional Wafer Test Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive electrical and functional wafer test.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Statistical Yield Limit SYL (%)</span><span class="ctrl-val" id="autoelectricaltest_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoelectricaltest_l6_c1_val').innerText = this.value + ' %'; updateLab_autoelectricaltest_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoelectricaltest_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoelectricaltest_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoelectricaltest_6();">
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
                <div class="ro-label">Lot Disposition Status</div>
                <div class="ro-val" id="autoelectricaltest_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoelectricaltest_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Test Compliance & Good-Die-in-Bad-Neighborhood (GDBN)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q1', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q1', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q1', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Adaptive Test Algorithms Linked to In-Line Metrology Data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q2', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q2', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Statistical Bin Yield Modeling & Maverick Lot Hold Rules?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q3', 0)">A) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q3', 1)">B) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q3', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l6_q3', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Electrical and Functional Wafer Test AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotest96_name" placeholder="Enter your full name">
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
                <h3>Sub-Terahertz mmWave Wafer Probing for 77GHz Radar SoCs</h3>
                <p>Testing a 77-gigahertz automotive radar system-on-chip at wafer sort requires the probe card to maintain genuinely controlled, low-loss signal integrity at this extremely high frequency, a requirement the vertical MEMS probe card technology established earlier in this masterclass level specifically satisfies through its tighter positioning precision and more consistent electrical contact characteristics compared to cantilever needle technology's own practical limits at this frequency range.</p>
                <p>Achieving accurate radar SoC performance characterization at wafer sort additionally requires the test fixture's own signal path, from the probe tip through to the test instrument, to be carefully calibrated to remove the fixture's own frequency-dependent loss and reflection characteristics, since an uncalibrated test fixture at these extreme frequencies would itself introduce measurement error comparable to or exceeding the actual device performance variation the test is trying to characterize.</p>
                <ul>
                    <li><strong>77GHz Testing Requires MEMS Probe Precision Cantilever Needles Cannot Match: Testing a 77GHz radar SoC requires genuinely controlled, low-loss signal integrity at wafer sort, a requirement the vertical MEMS probe technology established earlier satisfies through tighter positioning precision and more consistent contact than cantilever needles achieve at this frequency.</li><li><strong>Fixture Calibration Is Required to Avoid Measurement Error at Extreme Frequencies: Accurate radar SoC characterization requires calibrating the test fixture's signal path to remove its own frequency-dependent loss and reflection, since an uncalibrated fixture at these frequencies would itself introduce measurement error comparable to the actual device variation being characterized.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MeasurementError}_{\text{uncalibrated}} \sim \text{DeviceVariation} \;\text{(at 77GHz, requiring fixture calibration)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>High-Throughput Multi-Site Parallel Testing (&gt;128 Sites)</h3>
                <p>Testing more than 128 dies simultaneously within a single test insertion directly reduces the total test time per die by dividing the fixed per-wafer test overhead across a correspondingly larger number of parallel sites, a throughput improvement that becomes economically necessary given the comprehensive, multi-stage test sequence this entire masterclass level has established, tri-temperature sort, PAT, stress screening, and BIST, each adding genuine test time per die.</p>
                <p>Achieving genuinely reliable operation at this high parallelism requires the probe card technology established earlier in this masterclass level to maintain consistent electrical and mechanical performance simultaneously across every one of these many parallel sites, since a probe card technology whose performance degrades even slightly when scaled to this many simultaneous sites would undermine the very throughput benefit high-parallelism testing is specifically intended to provide.</p>
                <ul>
                    <li><strong>Parallel Testing Divides Fixed Overhead Across More Sites: Testing more than 128 dies simultaneously reduces test time per die by dividing fixed per-wafer overhead across more parallel sites, a throughput improvement economically necessary given the comprehensive, multi-stage test sequence this masterclass level has established.</li><li><strong>High Parallelism Requires Consistent Probe Performance Across Every Site: Achieving reliable high-parallelism operation requires the probe card to maintain consistent electrical and mechanical performance across every site simultaneously, since any degradation at this scale would undermine the throughput benefit high-parallelism testing is meant to provide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Test Parallelism } N_{\text{sites}} \ge 128 \implies \text{Test Time } \le 50 \text{ ms/die}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Wafer Test Distinguished Fellow Honors</h3>
                <p>Recognition of distinguished technical leadership in automotive wafer sort and electrical test reflects sustained contribution across the full breadth of disciplines this masterclass level has covered, parametric test structure design, statistical screening methodology, stress-based latent defect elimination, and high-frequency test infrastructure, since no single narrow specialization alone produces the integrated test understanding automotive wafer qualification actually demands.</p>
                <p>This closing-level recognition exists specifically because the field's hardest unsolved automotive test problems genuinely sit at the intersection of these disciplines rather than within any single one, meaning the engineers recognized for distinguished fellow honors are specifically those who have demonstrated the cross-disciplinary synthesis this entire masterclass has been building toward across every prior level.</p>
                <ul>
                    <li><strong>Distinguished Recognition Reflects Breadth Across Every Discipline Covered: Recognition of technical leadership in automotive wafer test reflects sustained contribution across parametric structure design, statistical screening, stress-based defect elimination, and high-frequency test infrastructure, since no single specialization produces this understanding.</li><li><strong>The Hardest Problems Sit at the Intersection, Not Within One Discipline: This recognition exists because the field's hardest automotive test problems sit at the intersection of these disciplines, meaning the most valuable contributions are from engineers demonstrating the cross-disciplinary synthesis this masterclass has built toward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DistinguishedContribution} = f(\text{ParametricStructures}, \text{StatisticalScreening}, \text{StressScreening}, \text{HighFreqTest})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Electrical and Functional Wafer Test Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive electrical and functional wafer test.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active Prober Sites</span><span class="ctrl-val" id="autoelectricaltest_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoelectricaltest_l7_c1_val').innerText = this.value + ' %'; updateLab_autoelectricaltest_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoelectricaltest_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoelectricaltest_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoelectricaltest_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoelectricaltest_7();">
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
                <div class="ro-label">Total Test Throughput (UPH)</div>
                <div class="ro-val" id="autoelectricaltest_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoelectricaltest_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Sub-Terahertz mmWave Wafer Probing for 77GHz Radar SoCs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q1', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in sub-terahertz mmwave wafer probing for 77ghz radar socs</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q1', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q1', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q1', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend High-Throughput Multi-Site Parallel Testing (&gt;128 Sites) beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q2', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in high-throughput multi-site parallel testing (&gt;128 sites)</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q2', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q2', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q2', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoelectricaltest_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Wafer Test Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q3', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in automotive wafer test distinguished fellow honors</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q3', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoelectricaltest_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoelectricaltest_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Electrical and Functional Wafer Test Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotest97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Wafer Sort & Test</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-TEST-953-L1-00000000-VERIFIED</div>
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
    "autoelectricaltest_l1_q1": {
        "correct": 0,
        "exp": "Automotive Wafer Sort Principles: E-Test, WAT, and Functional Sort is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Electrical and Functional Wafer Test."
    },
    "autoelectricaltest_l1_q2": {
        "correct": 2,
        "exp": "Parametric Test Structures: Kelvin Resistors, Van der Pauw, Ring Oscillators is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Electrical and Functional Wafer Test."
    },
    "autoelectricaltest_l1_q3": {
        "correct": 1,
        "exp": "Probe Card Technologies: Vertical MEMS vs Cantilever Needles is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Electrical and Functional Wafer Test."
    },
    "autoelectricaltest_l2_q1": {
        "correct": 1,
        "exp": "Executing Tri-Temperature Wafer Sort (-40\u00b0C, 25\u00b0C, 150\u00b0C) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoelectricaltest_l2_q2": {
        "correct": 1,
        "exp": "Executing Thermal Chuck Uniformity & Scrub Mark Metrology requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoelectricaltest_l2_q3": {
        "correct": 3,
        "exp": "Executing Aluminum and Copper Bond Pad Damage Prevention requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoelectricaltest_l3_q1": {
        "correct": 1,
        "exp": "Materials science in Part Average Testing (PAT: Static, Dynamic, Geographical PAT) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoelectricaltest_l3_q2": {
        "correct": 3,
        "exp": "Materials science in Outlier Screening Beyond Standard Spec Limits (Mean \u00b1 3\u03c3) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoelectricaltest_l3_q3": {
        "correct": 0,
        "exp": "Materials science in Latent Defect Elimination to Achieve Zero-DPPM is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoelectricaltest_l4_q1": {
        "correct": 0,
        "exp": "Quantitative modeling of High-Voltage Stress (HVS) & Wafer-Level Burn-In (WLBI) relies on rigorous device physics described by the governing relationship $V_{\\text{HVS}} = 1.3\\text{ to } 1.5 \\times V_{\\text{DD}} \\quad (\\text{Short-Duration Stress Pulse})$."
    },
    "autoelectricaltest_l4_q2": {
        "correct": 0,
        "exp": "Quantitative modeling of Accelerated Screening of Gate Oxide Early Infant Mortalities relies on rigorous device physics described by the governing relationship $V_{\\text{HVS}} = 1.3\\text{ to } 1.5 \\times V_{\\text{DD}} \\quad (\\text{Short-Duration Stress Pulse})$."
    },
    "autoelectricaltest_l4_q3": {
        "correct": 3,
        "exp": "Quantitative modeling of Current-Limited Leakage Detection During Stress Pulses relies on rigorous device physics described by the governing relationship $V_{\\text{HVS}} = 1.3\\text{ to } 1.5 \\times V_{\\text{DD}} \\quad (\\text{Short-Duration Stress Pulse})$."
    },
    "autoelectricaltest_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Automotive Functional BIST (Logic BIST & Memory BIST) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoelectricaltest_l5_q2": {
        "correct": 3,
        "exp": "High-volume fab integration of Transition Delay Fault (TDF) and At-Speed Testing requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoelectricaltest_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Automotive Test Coverage Standards (>99.5% Stuck-At & Delay) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoelectricaltest_l6_q1": {
        "correct": 3,
        "exp": "Leading fabs qualify AEC-Q100 Test Compliance & Good-Die-in-Bad-Neighborhood (GDBN) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoelectricaltest_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Adaptive Test Algorithms Linked to In-Line Metrology Data using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoelectricaltest_l6_q3": {
        "correct": 0,
        "exp": "Leading fabs qualify Statistical Bin Yield Modeling & Maverick Lot Hold Rules using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoelectricaltest_l7_q1": {
        "correct": 0,
        "exp": "Fellow-tier innovations in Sub-Terahertz mmWave Wafer Probing for 77GHz Radar SoCs push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoelectricaltest_l7_q2": {
        "correct": 0,
        "exp": "Fellow-tier innovations in High-Throughput Multi-Site Parallel Testing (>128 Sites) push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoelectricaltest_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in Automotive Wafer Test Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive Electrical and Functional Wafer Test Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 1."
    },
    "2": {
        "title": "Automotive Electrical and Functional Wafer Test Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 2."
    },
    "3": {
        "title": "Automotive Electrical and Functional Wafer Test Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 3."
    },
    "4": {
        "title": "Automotive Electrical and Functional Wafer Test Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 4."
    },
    "5": {
        "title": "Automotive Electrical and Functional Wafer Test Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 5."
    },
    "6": {
        "title": "Automotive Electrical and Functional Wafer Test AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 6."
    },
    "7": {
        "title": "Automotive Electrical and Functional Wafer Test Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Electrical and Functional Wafer Test at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautotest9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-TEST-953-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoelectricaltest_1() {

                    var c1 = parseFloat(document.getElementById('autoelectricaltest_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoelectricaltest_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoelectricaltest_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoelectricaltest_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoelectricaltest_2() {

                    var c1 = parseFloat(document.getElementById('autoelectricaltest_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoelectricaltest_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoelectricaltest_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoelectricaltest_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoelectricaltest_3() {

                    var c1 = parseFloat(document.getElementById('autoelectricaltest_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoelectricaltest_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoelectricaltest_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoelectricaltest_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoelectricaltest_4() {

                    var c1 = parseFloat(document.getElementById('autoelectricaltest_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoelectricaltest_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoelectricaltest_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoelectricaltest_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoelectricaltest_5() {

                    var c1 = parseFloat(document.getElementById('autoelectricaltest_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoelectricaltest_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoelectricaltest_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoelectricaltest_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoelectricaltest_6() {

                    var c1 = parseFloat(document.getElementById('autoelectricaltest_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoelectricaltest_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoelectricaltest_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoelectricaltest_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoelectricaltest_7() {

                    var c1 = parseFloat(document.getElementById('autoelectricaltest_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoelectricaltest_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoelectricaltest_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoelectricaltest_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoelectricaltest_1();
    updateLab_autoelectricaltest_2();
    updateLab_autoelectricaltest_3();
    updateLab_autoelectricaltest_4();
    updateLab_autoelectricaltest_5();
    updateLab_autoelectricaltest_6();
    updateLab_autoelectricaltest_7();
    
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
