<?php
// CFS Vector Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Vector Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Vector Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Vector calculus studies vector fields such as electric, magnetic, velocity, and flux fields. Major operations include gradient, divergence, curl, line integrals, surface integrals, and volume integrals.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusvector.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Vector Calculus | CFS Masterclasses">
    <meta property="og:description" content="Vector calculus studies vector fields such as electric, magnetic, velocity, and flux fields. Major operations include gradient, divergence, curl, line integrals, surface integrals, and volume integrals.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusvector.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusvector.php" style="color: #76b900; font-weight: 700;">Vector Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Vector Fields, Line Integrals & Flux
    </div>
    <h1>Vector Calculus</h1>
    <p>Vector calculus studies vector fields such as electric, magnetic, velocity, and flux fields. Major operations include gradient, divergence, curl, line integrals, surface integrals, and volume integrals.</p>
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

<!-- LEVEL 1: VECTOR FIELDS IN EUCLIDEAN SPACE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Vector Fields in Euclidean Space (Tier 1)</div>
            <div class="level-subtitle">Assigning vector quantities F(r) to every spatial point: velocity fields, force fields, and fluxes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Vector Fields in Euclidean Space</h3>
                <p>A vector field assigns a vector, rather than a single scalar number, to every point in Euclidean space, with the vector's magnitude and direction at each point typically representing a physical quantity like force, velocity, or electric field strength varying across space.</p>
                <p>Visualizing a vector field means plotting representative vectors at a sample of points throughout the space, with the resulting pattern of arrows revealing structural features like regions of convergence, divergence, or circulation that a purely symbolic formula alone doesn't immediately convey.</p>
                <ul>
                    <li>Vector-Per-Point Assignment: Assigning a vector, rather than a scalar, to every point in Euclidean space.</li><li>Physical-Quantity Representation: Representing a physical quantity like force, velocity, or electric field strength.</li><li>Representative-Arrow Visualization: Plotting representative vectors at sample points to visualize the field.</li><li>Structural-Feature Revelation: Revealing convergence, divergence, or circulation patterns not immediately obvious from the formula.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{F}(x,y,z) = P\,\hat{\imath} + Q\,\hat{\jmath} + R\,\hat{k}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Vector Fields in Euclidean Space</h3>
                <p>Quantitatively evaluating a specific vector field at a given point means substituting that point's coordinates into each of the field's component functions explicitly, producing the specific vector the field assigns to that location.</p>
                <p>Verifying a vector field's qualitative behavior at a point means examining whether the field's vectors nearby point generally toward, away from, or around that point, a local structural check that anticipates the more rigorous divergence and curl calculations covered later.</p>
                <ul>
                    <li>Explicit Component Substitution: Substituting a point's coordinates into each component function explicitly.</li><li>Specific Vector Production: Producing the specific vector the field assigns to that location through this substitution.</li><li>Local Directional Examination: Examining whether nearby vectors point toward, away from, or around a point.</li><li>Anticipatory Structural Check: Anticipating the more rigorous divergence and curl calculations covered later.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{F} = (xy,\ x^2,\ z) \\ \mathbf{F}(1,2,0) = (2,\ 1,\ 0) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Vector Fields in Euclidean Space</h3>
                <p>Semiconductor electromagnetic field modeling represents the electric and magnetic fields surrounding a device or interconnect structure as vector fields, with field strength and direction varying continuously across the device's three-dimensional geometry.</p>
                <p>TCAD electromagnetic simulators numerically compute these vector fields across a device's entire simulation domain, providing the foundational field data that every subsequent electromagnetic calculation in this course, from line integrals to flux, builds directly upon.</p>
                <ul>
                    <li>Device Field Representation: Representing electric and magnetic fields surrounding a device as vector fields.</li><li>Continuous Geometric Variation: Varying continuously across the device's three-dimensional geometry.</li><li>Numerical Field Computation: Computing these vector fields numerically across a device's entire simulation domain.</li><li>Foundational Data Provision: Providing foundational field data that every subsequent calculation in this course builds upon.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{E} = -\nabla\phi \\ \text{(field from the TCAD potential solution)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Vector Field & Flux Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying vector fields, line integrals, work, path independence, surface flux, and differential forms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Field Intensity Factor F_0</span><span class="ctrl-val" id="calculusvector_l1_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l1_c1" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusvector_l1_c1_val').innerText = this.value + ''; updateLab_calculusvector_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Radius / Area R</span><span class="ctrl-val" id="calculusvector_l1_c2_val">3.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l1_c2" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusvector_l1_c2_val').innerText = this.value + 'cm'; updateLab_calculusvector_1();">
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
                <div class="ro-label">Line Integral Work int F . dr</div>
                <div class="ro-val" id="calculusvector_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Surface Flux iint F . dS</div>
                <div class="ro-val" id="calculusvector_l1_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l1_q1">
            <div class="quiz-q-text">What does a vector field $\mathbf{F}(x, y, z)$ assign to each point in space?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q1', 0)">A) A vector with three components $(P, Q, R)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q1', 1)">B) A matrix</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q1', 2)">C) A curve</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q1', 3)">D) A single number</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l1_q2">
            <div class="quiz-q-text">For $\mathbf{F} = (xy,\ x^2,\ z)$, what is $\mathbf{F}(1, 2, 0)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q2', 0)">A) $(1, 2, 0)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q2', 1)">B) $(2, 1, 0)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q2', 2)">C) $(2, 4, 0)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q2', 3)">D) $(0, 1, 2)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l1_q3">
            <div class="quiz-q-text">How does a TCAD simulator usually obtain the electric field $\mathbf{E}$ in a device?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q3', 0)">A) By assuming it is constant everywhere.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q3', 1)">B) By measuring it directly on the wafer.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q3', 2)">C) By solving for the potential $\phi$ and taking $\mathbf{E} = -\nabla\phi$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l1_q3', 3)">D) By integrating the current density.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Vector Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in vector fields in euclidean space and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvecto1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: LINE INTEGRALS OF VECTOR FIELDS AND WORK (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Line Integrals of Vector Fields and Work (Tier 2)</div>
            <div class="level-subtitle">Integrating tangential field components along parameterized curves: W = int F . dr.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Line Integrals of Vector Fields and Work</h3>
                <p>A line integral of a vector field along a specified path computes the accumulated component of the field tangent to the path at every point, summed continuously along the entire path's length, a quantity with the direct physical interpretation of work done by a force field.</p>
                <p>This line integral's value depends not just on the path's endpoints but potentially on the specific route taken between them, since a vector field's tangential component along one path may differ from its tangential component along a different path connecting the same two points.</p>
                <ul>
                    <li>Tangential-Component Accumulation: Computing the accumulated tangential component of the field along the entire path.</li><li>Work Physical Interpretation: Having the direct physical interpretation of work done by a force field.</li><li>Path-Dependence Possibility: Depending not just on endpoints but potentially on the specific route taken.</li><li>Route-Specific Tangential Variation: Varying tangential component values along different paths connecting the same two points.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} W = \int_C \mathbf{F}\cdot d\mathbf{r} \\ = \int_a^b \mathbf{F}(\mathbf{r}(t))\cdot \mathbf{r}'(t)\,dt \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Line Integrals of Vector Fields and Work</h3>
                <p>Quantitatively computing a line integral for a specific vector field and path means parametrizing the path explicitly, substituting the parametrization into the vector field and the path's derivative, then evaluating the resulting one-variable integral directly.</p>
                <p>Verifying a computed line integral means checking the parametrization genuinely traces the specified path in the correct direction and over the correct parameter range, since a reversed direction or incorrect range changes the integral's sign or value.</p>
                <ul>
                    <li>Explicit Path Parametrization: Parametrizing the path explicitly before substituting into the field and its derivative.</li><li>Direct One-Variable Evaluation: Evaluating the resulting one-variable integral directly after substitution.</li><li>Direction-and-Range Verification: Checking the parametrization traces the path in the correct direction and parameter range.</li><li>Sign-Value Error Risk: Recognizing a reversed direction or incorrect range changes the integral's sign or value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{r}(t) = (t, t^2),\ \ 0 \le t \le 1 \\ W = \int_0^1 \mathbf{F}(t, t^2)\cdot(1, 2t)\,dt \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Line Integrals of Vector Fields and Work</h3>
                <p>Semiconductor charged-particle trajectory work calculations use line integrals of the electric field along an ion's path through a process chamber to compute the energy gained or lost by that particle as it traverses the chamber's electromagnetic environment.</p>
                <p>TCAD particle-tracing simulators compute these path-dependent work integrals for every simulated ion trajectory, directly informing predicted ion energy distributions relevant to etch damage and implant depth profile predictions.</p>
                <ul>
                    <li>Charged-Particle Work Calculation: Using line integrals of the electric field to compute energy gained or lost by a particle.</li><li>Chamber-Traversal Application: Applying this as an ion traverses the chamber's electromagnetic environment.</li><li>Simulator Work-Integral Computation: Computing these path-dependent work integrals for every simulated ion trajectory.</li><li>Energy-Distribution Informing: Directly informing predicted ion energy distributions relevant to etch and implant predictions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} W_{\text{ion}} = q\int_C \mathbf{E}\cdot d\mathbf{r} = q\,\Delta V \\ \text{(ion energy gained in a sheath)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Vector Field & Flux Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying vector fields, line integrals, work, path independence, surface flux, and differential forms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Field Intensity Factor F_0</span><span class="ctrl-val" id="calculusvector_l2_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l2_c1" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusvector_l2_c1_val').innerText = this.value + ''; updateLab_calculusvector_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Radius / Area R</span><span class="ctrl-val" id="calculusvector_l2_c2_val">3.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l2_c2" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusvector_l2_c2_val').innerText = this.value + 'cm'; updateLab_calculusvector_2();">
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
                <div class="ro-label">Line Integral Work int F . dr</div>
                <div class="ro-val" id="calculusvector_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Surface Flux iint F . dS</div>
                <div class="ro-val" id="calculusvector_l2_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l2_q1">
            <div class="quiz-q-text">What does the line integral $\int_C \mathbf{F}\cdot d\mathbf{r}$ represent when $\mathbf{F}$ is a force?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q1', 0)">A) The length of $C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q1', 1)">B) The average force</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q1', 2)">C) The area under the curve</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q1', 3)">D) The work done by the force along the path $C$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l2_q2">
            <div class="quiz-q-text">For the path $\mathbf{r}(t) = (t, t^2)$, what is $\mathbf{r}'(t)$ in the line integral setup?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q2', 0)">A) $(1, 2t)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q2', 1)">B) $(t, 2t)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q2', 2)">C) $(0, 2)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q2', 3)">D) $(1, t)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l2_q3">
            <div class="quiz-q-text">An ion crosses a plasma sheath with potential drop $\Delta V = 300\,\text{V}$. How much energy does a singly charged ion gain?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q3', 0)">A) $30\,\text{eV}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q3', 1)">B) $300\,\text{eV}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q3', 2)">C) It depends on the path shape.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l2_q3', 3)">D) $3\,\text{eV}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Vector Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in line integrals of vector fields and work and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvecto2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: PATH INDEPENDENCE AND CONSERVATIVE VECTOR FIELDS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Path Independence and Conservative Vector Fields (Tier 3)</div>
            <div class="level-subtitle">Equivalence of conservative fields, gradient potentials, path independence, and vanishing loop integrals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Path Independence and Conservative Vector Fields</h3>
                <p>Path independence means a line integral's value depends only on its endpoints, not on the specific route taken between them, a property that holds if and only if the vector field is conservative, meaning it equals the gradient of some scalar potential function.</p>
                <p>Conservative vector fields are characterized by this gradient structure precisely because a gradient field's line integral, by the fundamental theorem for line integrals covered next, reduces entirely to the potential function's values at the two endpoints, erasing any dependence on the path's specific shape.</p>
                <ul>
                    <li>Endpoint-Only Dependence: Depending a line integral's value only on its endpoints, not the specific route.</li><li>Conservative-Field Equivalence: Holding if and only if the vector field is conservative.</li><li>Gradient-Structure Characterization: Characterizing conservative fields by equaling the gradient of some scalar potential.</li><li>Path-Erasing Reduction: Reducing the line integral to potential values at endpoints, erasing path-shape dependence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{F} = \nabla f \iff \oint_C \mathbf{F}\cdot d\mathbf{r} = 0 \\ \iff \text{path independence} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Path Independence and Conservative Vector Fields</h3>
                <p>Quantitatively determining whether a specific vector field is conservative means checking the curl of the field vanishes identically throughout its domain, a necessary condition that becomes sufficient as well on a simply-connected domain without holes.</p>
                <p>Verifying a line integral is genuinely path-independent for a specific conservative field means computing the integral along two different paths connecting the same endpoints and confirming both computations produce the identical numerical value.</p>
                <ul>
                    <li>Curl-Vanishing Conservative Check: Checking the curl of the field vanishes identically throughout its domain.</li><li>Necessary-and-Sufficient Domain Condition: Becoming sufficient as well as necessary on a simply-connected domain.</li><li>Two-Path Comparison Verification: Computing the integral along two different paths connecting the same endpoints.</li><li>Identical-Value Confirmation: Confirming both path computations produce the identical numerical value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \nabla \times \mathbf{F} = \mathbf{0} \implies \mathbf{F} = \nabla f \\ \text{(on a simply connected domain)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Path Independence and Conservative Vector Fields</h3>
                <p>Semiconductor electrostatic field analysis exploits path independence directly, since the electric field in a static, charge-free region is conservative, letting engineers compute voltage differences between any two device terminals using whichever integration path is most mathematically convenient.</p>
                <p>TCAD electrostatic simulators rely on this conservative-field property to define a well-defined electrostatic potential throughout a device, a potential function that remains independent of how the simulator's internal integration path happens to be computed.</p>
                <ul>
                    <li>Static-Field Path-Independence Exploitation: Exploiting path independence directly for a static, charge-free electric field.</li><li>Convenient-Path Voltage Computation: Computing voltage differences using whichever integration path is most convenient.</li><li>Conservative-Property Reliance: Relying on this conservative-field property to define a well-defined electrostatic potential.</li><li>Path-Independent Potential Definition: Defining a potential function independent of the simulator's internal integration path.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V(A) - V(B) = -\int_B^A \mathbf{E}\cdot d\mathbf{r}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Vector Field & Flux Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying vector fields, line integrals, work, path independence, surface flux, and differential forms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Field Intensity Factor F_0</span><span class="ctrl-val" id="calculusvector_l3_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l3_c1" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusvector_l3_c1_val').innerText = this.value + ''; updateLab_calculusvector_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Radius / Area R</span><span class="ctrl-val" id="calculusvector_l3_c2_val">3.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l3_c2" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusvector_l3_c2_val').innerText = this.value + 'cm'; updateLab_calculusvector_3();">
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
                <div class="ro-label">Line Integral Work int F . dr</div>
                <div class="ro-val" id="calculusvector_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Surface Flux iint F . dS</div>
                <div class="ro-val" id="calculusvector_l3_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l3_q1">
            <div class="quiz-q-text">What does it mean for a vector field to be conservative?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q1', 0)">A) Its divergence is always positive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q1', 1)">B) It has zero magnitude.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q1', 2)">C) It is the gradient of a scalar potential, so its line integrals depend only on the endpoints.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q1', 3)">D) It points in one direction everywhere.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l3_q2">
            <div class="quiz-q-text">Why does the curl test $\nabla \times \mathbf{F} = \mathbf{0}$ require a simply connected domain to prove $\mathbf{F}$ is conservative?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q2', 0)">A) Because simply connected domains have no boundaries.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q2', 1)">B) It does not; the test always works.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q2', 2)">C) Because curl is undefined otherwise.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q2', 3)">D) Because on a domain with holes, a curl-free field can still have nonzero circulation around a hole.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l3_q3">
            <div class="quiz-q-text">Why is a voltage between two device terminals well defined in electrostatics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q3', 0)">A) Because the electrostatic field is conservative, so $-\int \mathbf{E}\cdot d\mathbf{r}$ is the same for every path.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q3', 1)">B) Because current flows along one path only.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q3', 2)">C) Because voltage depends on the path chosen.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l3_q3', 3)">D) Because the field is zero everywhere.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Vector Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in path independence and conservative vector fields and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvecto3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: FUNDAMENTAL THEOREM FOR LINE INTEGRALS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Fundamental Theorem for Line Integrals (Tier 4)</div>
            <div class="level-subtitle">Evaluating line integrals of conservative gradient fields directly through potential differences.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Fundamental Theorem for Line Integrals</h3>
                <p>The fundamental theorem for line integrals states that the line integral of a gradient field along any path equals simply the potential function's value at the path's ending point minus its value at the starting point, directly paralleling the single-variable fundamental theorem of calculus.</p>
                <p>This theorem is the genuine vector-calculus generalization of the ordinary fundamental theorem, since it replaces the single-variable antiderivative with the multivariable scalar potential function, and the interval's endpoints with the path's starting and ending points.</p>
                <ul>
                    <li>Endpoint-Difference Statement: Stating the line integral of a gradient field equals the potential's difference at the endpoints.</li><li>Single-Variable Theorem Parallel: Directly paralleling the single-variable fundamental theorem of calculus.</li><li>Genuine Vector-Calculus Generalization: Representing the genuine vector-calculus generalization of the ordinary theorem.</li><li>Antiderivative-to-Potential Replacement: Replacing the single-variable antiderivative with the multivariable scalar potential.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_C \nabla f \cdot d\mathbf{r} = f(B) - f(A)$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Fundamental Theorem for Line Integrals</h3>
                <p>Quantitatively applying the fundamental theorem for line integrals to a specific conservative field means first finding the field's scalar potential function explicitly, then evaluating that potential function at the path's two endpoints and subtracting.</p>
                <p>Verifying this theorem's application is correct means confirming the found potential function's gradient genuinely reproduces the original vector field exactly, a check that must pass before the theorem's endpoint-evaluation shortcut can be trusted.</p>
                <ul>
                    <li>Explicit Potential Finding: Finding the field's scalar potential function explicitly before applying the theorem.</li><li>Endpoint-Evaluation Subtraction: Evaluating the potential at the two endpoints and subtracting.</li><li>Gradient-Reproduction Check: Confirming the found potential's gradient genuinely reproduces the original vector field.</li><li>Pre-Trust Requirement: Requiring this check pass before trusting the theorem's endpoint-evaluation shortcut.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f = x^2 y,\quad \nabla f = (2xy,\ x^2) \\ \int_{(0,0)}^{(1,2)} \nabla f\cdot d\mathbf{r} = f(1,2) - f(0,0) = 2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Fundamental Theorem for Line Integrals</h3>
                <p>Semiconductor device voltage computation between two terminals, when the relevant electric field is conservative, applies the fundamental theorem for line integrals directly, reducing a potentially complex path integral into a simple subtraction of potential values.</p>
                <p>TCAD circuit-device co-simulation tools exploit this theorem's computational shortcut extensively, since finding and evaluating a scalar potential function is almost always computationally cheaper than numerically integrating along an actual field line path.</p>
                <ul>
                    <li>Direct Theorem Application: Applying the fundamental theorem directly for conservative-field terminal voltage computation.</li><li>Complex-to-Simple Reduction: Reducing a potentially complex path integral into a simple subtraction of potential values.</li><li>Computational Shortcut Exploitation: Exploiting this theorem's computational shortcut extensively in simulation tools.</li><li>Cheaper-Than-Path-Integration Advantage: Being almost always computationally cheaper than numerically integrating along a path.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} V_{AB} = \phi(B) - \phi(A) \\ \text{(independent of the path through the device)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Vector Field & Flux Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying vector fields, line integrals, work, path independence, surface flux, and differential forms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Field Intensity Factor F_0</span><span class="ctrl-val" id="calculusvector_l4_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l4_c1" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusvector_l4_c1_val').innerText = this.value + ''; updateLab_calculusvector_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Radius / Area R</span><span class="ctrl-val" id="calculusvector_l4_c2_val">3.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l4_c2" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusvector_l4_c2_val').innerText = this.value + 'cm'; updateLab_calculusvector_4();">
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
                <div class="ro-label">Line Integral Work int F . dr</div>
                <div class="ro-val" id="calculusvector_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Surface Flux iint F . dS</div>
                <div class="ro-val" id="calculusvector_l4_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l4_q1">
            <div class="quiz-q-text">What does the fundamental theorem for line integrals state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q1', 0)">A) $\int_C f\,ds = f(B)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q1', 1)">B) $\int_C \nabla f\cdot d\mathbf{r} = f(B) - f(A)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q1', 2)">C) $\int_C \mathbf{F}\cdot d\mathbf{r} = 0$ for every field</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q1', 3)">D) $\oint \nabla f\cdot d\mathbf{r} = 2\pi$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l4_q2">
            <div class="quiz-q-text">For $f = x^2 y$, what is $\int_C \nabla f\cdot d\mathbf{r}$ from $(0,0)$ to $(1,2)$ along any path?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q2', 0)">A) $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q2', 1)">B) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q2', 2)">C) $2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q2', 3)">D) It depends on the path.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l4_q3">
            <div class="quiz-q-text">How does the fundamental theorem simplify computing terminal voltages from a TCAD potential solution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q3', 0)">A) It makes the voltage zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q3', 1)">B) It only applies to magnetic fields.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q3', 2)">C) It requires integrating $\mathbf{E}$ along many paths.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l4_q3', 3)">D) The voltage is just $\phi(B) - \phi(A)$, read from the potential at the two terminals.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Vector Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fundamental theorem for line integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvecto4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SURFACE INTEGRALS OF VECTOR FIELDS AND FLUX (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Surface Integrals of Vector Fields and Flux (Tier 5)</div>
            <div class="level-subtitle">Integrating normal field components across parameterized oriented surfaces: Phi = iint F . dS.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Surface Integrals of Vector Fields and Flux</h3>
                <p>A surface integral of a vector field, also called flux, measures the net amount of the field passing through a given surface, computed by integrating the field's component perpendicular to the surface across the surface's entire area.</p>
                <p>Flux through a closed surface has a direct physical interpretation whenever the vector field represents a flow, like fluid velocity or electric field, since the flux quantifies the net rate at which that flowing quantity crosses the surface's boundary.</p>
                <ul>
                    <li>Net-Passage Flux Measurement: Measuring the net amount of the field passing through a given surface.</li><li>Perpendicular-Component Integration: Integrating the field's component perpendicular to the surface across its entire area.</li><li>Flow-Field Physical Interpretation: Having a direct physical interpretation for flow-representing fields like velocity or electric field.</li><li>Net-Crossing-Rate Quantification: Quantifying the net rate at which a flowing quantity crosses the surface's boundary.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Phi = \iint_S \mathbf{F}\cdot \hat{n}\,dA$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Surface Integrals of Vector Fields and Flux</h3>
                <p>Quantitatively computing the flux through a specific surface means parametrizing the surface explicitly, computing the resulting normal vector from the parametrization's partial derivatives, and integrating the vector field's dot product with this normal across the parameter domain.</p>
                <p>Verifying a computed flux's sign is correct means confirming the chosen normal vector orientation, outward or inward, matches the convention the problem actually specifies, since flipping the normal's orientation simply flips the flux value's sign.</p>
                <ul>
                    <li>Explicit Surface Parametrization: Parametrizing the surface explicitly before computing the flux integral.</li><li>Partial-Derivative Normal Computation: Computing the normal vector from the parametrization's partial derivatives.</li><li>Orientation Sign Verification: Confirming the chosen normal vector orientation matches the specified convention.</li><li>Sign-Flip Risk: Recognizing flipping the normal's orientation simply flips the flux value's sign.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{r}(u,v):\quad \hat{n}\,dA = \mathbf{r}_u \times \mathbf{r}_v\,du\,dv \\ \Phi = \iint_D \mathbf{F}(\mathbf{r})\cdot(\mathbf{r}_u \times \mathbf{r}_v)\,du\,dv \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Surface Integrals of Vector Fields and Flux</h3>
                <p>Semiconductor magnetic flux calculations through an on-chip inductor's coil geometry use surface integrals directly, with the computed flux determining the inductor's inductance value and its coupling behavior with neighboring circuit elements.</p>
                <p>TCAD electromagnetic simulators compute flux through arbitrarily shaped device and interconnect surfaces numerically, providing the foundational flux data needed for predicting inductance, capacitance, and electromagnetic coupling in advanced-node chip designs.</p>
                <ul>
                    <li>Inductor-Coil Flux Calculation: Using surface integrals directly for magnetic flux through an on-chip inductor's coil geometry.</li><li>Inductance-Determining Role: Determining the inductor's inductance value through this computed flux.</li><li>Arbitrary-Surface Numerical Computation: Computing flux through arbitrarily shaped device and interconnect surfaces numerically.</li><li>Coupling-Prediction Foundation: Providing foundational data for predicting inductance, capacitance, and electromagnetic coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \Phi_B = \iint_S \mathbf{B}\cdot d\mathbf{A} \\ L = \frac{N\,\Phi_B}{I} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Vector Field & Flux Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying vector fields, line integrals, work, path independence, surface flux, and differential forms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Field Intensity Factor F_0</span><span class="ctrl-val" id="calculusvector_l5_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l5_c1" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusvector_l5_c1_val').innerText = this.value + ''; updateLab_calculusvector_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Radius / Area R</span><span class="ctrl-val" id="calculusvector_l5_c2_val">3.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l5_c2" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusvector_l5_c2_val').innerText = this.value + 'cm'; updateLab_calculusvector_5();">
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
                <div class="ro-label">Line Integral Work int F . dr</div>
                <div class="ro-val" id="calculusvector_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Surface Flux iint F . dS</div>
                <div class="ro-val" id="calculusvector_l5_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l5_q1">
            <div class="quiz-q-text">What does the flux integral $\iint_S \mathbf{F}\cdot\hat{n}\,dA$ measure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q1', 0)">A) How much of the field passes through the surface $S$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q1', 1)">B) The circulation around $S$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q1', 2)">C) The average field magnitude</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q1', 3)">D) The area of $S$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l5_q2">
            <div class="quiz-q-text">For a surface parametrized as $\mathbf{r}(u, v)$, what gives the oriented area element $\hat{n}\,dA$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q2', 0)">A) $\mathbf{r}_u \cdot \mathbf{r}_v$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q2', 1)">B) $\mathbf{r}_u \times \mathbf{r}_v\,du\,dv$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q2', 2)">C) $|\mathbf{r}|\,du\,dv$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q2', 3)">D) $\mathbf{r}_u + \mathbf{r}_v$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l5_q3">
            <div class="quiz-q-text">How is the inductance of an on-chip coil related to magnetic flux?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q3', 0)">A) $L$ does not depend on flux.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q3', 1)">B) $L = \Phi_B \cdot I$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q3', 2)">C) $L = \frac{N\Phi_B}{I}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l5_q3', 3)">D) $L = \frac{I}{\Phi_B}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Vector Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in surface integrals of vector fields and flux and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvecto5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DIFFERENTIAL FORMS AND EXTERIOR CALCULUS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Differential Forms and Exterior Calculus (Tier 6)</div>
            <div class="level-subtitle">Unifying line, surface, and volume integrals via differential 1-forms, 2-forms, and wedge products.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Differential Forms and Exterior Calculus</h3>
                <p>Differential forms generalize the familiar objects of vector calculus, gradients, curls, and divergences, into a single unified algebraic framework built from antisymmetric multilinear objects that naturally handle integration over curves, surfaces, and volumes within one consistent notation.</p>
                <p>Exterior calculus introduces the exterior derivative as a single operation that specializes to the gradient, curl, or divergence depending on the differential form's degree, unifying all three classical vector calculus operators that otherwise appear as seemingly unrelated constructions.</p>
                <ul>
                    <li>Unified Algebraic Generalization: Generalizing gradients, curls, and divergences into a single unified algebraic framework.</li><li>Antisymmetric Multilinear Construction: Building this framework from antisymmetric multilinear objects.</li><li>Single-Notation Integration Handling: Handling integration over curves, surfaces, and volumes in one consistent notation.</li><li>Exterior-Derivative Unification: Unifying gradient, curl, and divergence into a single exterior derivative operation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} 0\text{-form} \xrightarrow{d} \nabla f,\quad 1\text{-form} \xrightarrow{d} \nabla\times\mathbf{F} \\ 2\text{-form} \xrightarrow{d} \nabla\cdot\mathbf{F},\qquad d^2 = 0 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Differential Forms and Exterior Calculus</h3>
                <p>Quantitatively computing the exterior derivative of a specific differential form means applying the exterior derivative operator's explicit formula to the form's component functions, producing a new differential form of one degree higher.</p>
                <p>Verifying a computed exterior derivative is consistent with classical vector calculus means translating the result back into gradient, curl, or divergence notation and confirming it matches whatever the corresponding classical vector calculus computation would independently produce.</p>
                <ul>
                    <li>Explicit Operator-Formula Application: Applying the exterior derivative operator's explicit formula to the form's components.</li><li>Degree-Increase Production: Producing a new differential form of one degree higher through this operation.</li><li>Classical-Notation Translation: Translating the result back into gradient, curl, or divergence notation.</li><li>Independent-Computation Matching: Confirming the translated result matches the corresponding classical vector calculus computation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \omega = P\,dx + Q\,dy \\ d\omega = \left(\frac{\partial Q}{\partial x} - \frac{\partial P}{\partial y}\right) dx \wedge dy \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Differential Forms and Exterior Calculus</h3>
                <p>Semiconductor advanced electromagnetic field theory applications occasionally use differential forms and exterior calculus for their superior handling of complex device geometries, since the unified notation avoids the coordinate-system-specific complications that classical vector calculus notation can introduce.</p>
                <p>Research-level TCAD electromagnetic solvers exploring genuinely novel device topologies sometimes adopt exterior calculus formulations specifically because the framework's coordinate independence simplifies formulating Maxwell's equations on topologically unusual device geometries.</p>
                <ul>
                    <li>Complex-Geometry Handling Preference: Using differential forms for superior handling of complex device geometries.</li><li>Coordinate-Complication Avoidance: Avoiding coordinate-system-specific complications that classical notation can introduce.</li><li>Novel-Topology Research Application: Adopting exterior calculus formulations for genuinely novel device topologies.</li><li>Coordinate-Independent Simplification: Simplifying formulating Maxwell's equations on topologically unusual geometries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} dF = 0,\qquad d\star F = \star J \\ \text{(Maxwell's equations as forms)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Vector Field & Flux Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying vector fields, line integrals, work, path independence, surface flux, and differential forms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Field Intensity Factor F_0</span><span class="ctrl-val" id="calculusvector_l6_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l6_c1" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusvector_l6_c1_val').innerText = this.value + ''; updateLab_calculusvector_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Radius / Area R</span><span class="ctrl-val" id="calculusvector_l6_c2_val">3.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l6_c2" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusvector_l6_c2_val').innerText = this.value + 'cm'; updateLab_calculusvector_6();">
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
                <div class="ro-label">Line Integral Work int F . dr</div>
                <div class="ro-val" id="calculusvector_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Surface Flux iint F . dS</div>
                <div class="ro-val" id="calculusvector_l6_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l6_q1">
            <div class="quiz-q-text">What does the identity $d^2 = 0$ for the exterior derivative correspond to in vector calculus?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q1', 0)">A) $\nabla^2 f = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q1', 1)">B) $\nabla \cdot \mathbf{F} = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q1', 2)">C) Nothing</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q1', 3)">D) $\nabla \times (\nabla f) = \mathbf{0}$ and $\nabla \cdot (\nabla \times \mathbf{F}) = 0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l6_q2">
            <div class="quiz-q-text">For the 1-form $\omega = P\,dx + Q\,dy$, what is $d\omega$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q2', 0)">A) $\left(\frac{\partial Q}{\partial x} - \frac{\partial P}{\partial y}\right) dx \wedge dy$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q2', 1)">B) $\frac{\partial P}{\partial x}\,dx$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q2', 2)">C) $0$ always</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q2', 3)">D) $(P + Q)\,dx\,dy$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l6_q3">
            <div class="quiz-q-text">What is the advantage of writing Maxwell's equations as $dF = 0$ and $d\star F = \star J$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q3', 0)">A) It removes the need for units.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q3', 1)">B) It is coordinate independent, so the same equations hold in any coordinate system or curved geometry.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q3', 2)">C) It makes the fields scalar.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l6_q3', 3)">D) It only works in two dimensions.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Vector Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in differential forms and exterior calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvecto6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ELECTROMAGNETIC FLUX IN ON-CHIP INDUCTOR DESIGN (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Electromagnetic Flux in On-Chip Inductor Design (Tier 7)</div>
            <div class="level-subtitle">Integrating magnetic flux density B across interconnect loops to calculate mutual inductance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Electromagnetic Flux in On-Chip Inductor Design</h3>
                <p>Electromagnetic flux in on-chip inductor design draws together vector fields, line integrals and work, path independence, the fundamental theorem for line integrals, surface integrals and flux, and differential forms all at once, applying this entire course's vector calculus toolkit to the capstone on-chip inductor design problem.</p>
                <p>On-chip inductor design requires computing magnetic flux through the inductor's coil geometry to determine inductance, computing the induced electric field's line integral to determine coupled voltage, and ensuring all these electromagnetic calculations remain mutually consistent.</p>
                <ul>
                    <li>Full-Toolkit Capstone Drawing-Together: Drawing together every vector calculus concept from the course for the capstone problem.</li><li>On-Chip Inductor Capstone Application: Applying the entire toolkit to the capstone on-chip inductor design problem.</li><li>Flux-and-Line-Integral Dual Computation: Computing magnetic flux for inductance and electric field line integral for voltage.</li><li>Mutual-Consistency Requirement: Ensuring all these electromagnetic calculations remain mutually consistent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} L = \frac{\Phi_B}{I},\qquad \oint_C \mathbf{E}\cdot d\mathbf{r} = -\frac{d\Phi_B}{dt} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Electromagnetic Flux in On-Chip Inductor Design</h3>
                <p>Quantitatively designing an on-chip inductor's geometry means computing the flux integral for a proposed coil shape, extracting the resulting inductance value, and iterating the geometry until the computed inductance matches the target circuit design specification.</p>
                <p>Verifying an on-chip inductor design means confirming the computed flux, inductance, and induced voltage calculations are mutually consistent with each other and with Maxwell's equations, validating the full electromagnetic vector calculus chain underlying the design.</p>
                <ul>
                    <li>Flux-Integral Geometry Computation: Computing the flux integral for a proposed coil shape during design.</li><li>Target-Matching Iteration: Iterating the geometry until the computed inductance matches the target specification.</li><li>Mutual-Consistency Confirmation: Confirming flux, inductance, and induced voltage calculations are mutually consistent.</li><li>Full-Chain Validation: Validating the full electromagnetic vector calculus chain underlying the design against Maxwell's equations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} L \approx \frac{\mu_0 N^2 d_{\text{avg}} c_1}{2}\left[\ln\frac{c_2}{\rho} + c_3\rho + c_4\rho^2\right] \\ \rho = \frac{d_{\text{out}} - d_{\text{in}}}{d_{\text{out}} + d_{\text{in}}} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Electromagnetic Flux in On-Chip Inductor Design</h3>
                <p>Automotive-grade on-chip inductor qualification requires demonstrating consistent, predictable inductance and electromagnetic coupling behavior across every operating frequency and temperature the automotive specification demands, verified through this entire course's vector calculus toolkit.</p>
                <p>This final capstone module closes the vector calculus course's entire arc: from basic vector fields in Tier 1 through certifying a qualified on-chip inductor's electromagnetic flux behavior here, vector calculus becomes load-bearing infrastructure for automotive semiconductor interconnect and passive component design.</p>
                <ul>
                    <li>Consistent-Behavior Demonstration Requirement: Requiring demonstration of consistent, predictable inductance and coupling behavior.</li><li>Full-Range Operating Requirement: Requiring this consistency across every operating frequency and temperature.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's vector fields to this inductor qualification certification.</li><li>Passive-Component Infrastructure: Becoming load-bearing infrastructure for automotive interconnect and passive component design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} Q = \frac{\omega L}{R(\omega, T)} \\ |L - L_{\text{spec}}| \le \delta_L \ \text{ for all } \omega,\ T \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Vector Field & Flux Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying vector fields, line integrals, work, path independence, surface flux, and differential forms conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Field Intensity Factor F_0</span><span class="ctrl-val" id="calculusvector_l7_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l7_c1" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusvector_l7_c1_val').innerText = this.value + ''; updateLab_calculusvector_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Radius / Area R</span><span class="ctrl-val" id="calculusvector_l7_c2_val">3.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvector_l7_c2" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusvector_l7_c2_val').innerText = this.value + 'cm'; updateLab_calculusvector_7();">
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
                <div class="ro-label">Line Integral Work int F . dr</div>
                <div class="ro-val" id="calculusvector_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Surface Flux iint F . dS</div>
                <div class="ro-val" id="calculusvector_l7_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l7_q1">
            <div class="quiz-q-text">By Faraday's law, what produces the induced voltage around an inductor's loop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q1', 0)">A) The resistance of the coil</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q1', 1)">B) A constant current</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q1', 2)">C) A changing magnetic flux: $\oint \mathbf{E}\cdot d\mathbf{r} = -\frac{d\Phi_B}{dt}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q1', 3)">D) A static charge</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l7_q2">
            <div class="quiz-q-text">In planar spiral inductor formulas, what does the fill ratio $\rho = \frac{d_{\text{out}} - d_{\text{in}}}{d_{\text{out}} + d_{\text{in}}}$ describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q2', 0)">A) The substrate resistivity</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q2', 1)">B) The operating frequency</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q2', 2)">C) The metal thickness</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q2', 3)">D) How much of the spiral area is filled by turns versus left hollow in the center</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvector_l7_q3">
            <div class="quiz-q-text">Why must an automotive RF inductor be qualified across temperature as well as frequency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q3', 0)">A) Because metal resistance rises with temperature, lowering $Q = \frac{\omega L}{R}$, and substrate losses also change.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q3', 1)">B) Because the coil changes shape.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q3', 2)">C) Because flux is zero at high temperature.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvector_l7_q3', 3)">D) Because inductance is independent of temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvector_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Vector Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in electromagnetic flux in on-chip inductor design and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvecto7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Vector Fields & Differential Forms</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-VECTOR-L1-00000000-VERIFIED</div>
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
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Operating Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/kernelarchitecture.php">Kernel Architecture</a>
                <a href="/processandthreadmanagement.php">Process &amp; Thread Management</a>
                <a href="/memorymanagement.php">Memory Management</a>
                <a href="/filestoragesystems.php">File &amp; Storage Systems Univ</a>
                <a href="/iodevicemanagement.php">I/O &amp; Device Management Univ</a>
                <a href="/securityaccesscontrol.php">Security &amp; Access Control Univ</a>
                <a href="/osnetworking.php">Networking</a>
                <a href="/userinterfaces.php">User Interfaces</a>
                <a href="/applicationruntimesupport.php">App &amp; Runtime Support Univ</a>
                <a href="/virtualizationcontainers.php">Virtualization &amp; Containers</a>
                <a href="/reliabilityfaultmanagement.php">Reliability &amp; Fault Mgmt Univ</a>
                <a href="/powerperformancemanagement.php">Power &amp; Performance Mgmt</a>
                <a href="/distributedcloudos.php">Distributed &amp; Cloud OS Univ</a>
                <a href="/embeddedrtos.php">Embedded &amp; Real-Time Systems</a>
                <a href="/mobileoperatingsystems.php">Mobile Operating Systems Univ</a>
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
    "calculusvector_l1_q1": {
        "correct": 0,
        "exp": "A vector field gives a vector at every point, such as velocity in a fluid or electric field in a device. A scalar field would give one number per point."
    },
    "calculusvector_l1_q2": {
        "correct": 1,
        "exp": "Substitute $x = 1$, $y = 2$, $z = 0$: $P = 1 \\cdot 2 = 2$, $Q = 1^2 = 1$, $R = 0$."
    },
    "calculusvector_l1_q3": {
        "correct": 2,
        "exp": "Poisson's equation is solved for the scalar potential. The electric field is then the negative gradient, which automatically makes it a conservative field in electrostatics."
    },
    "calculusvector_l2_q1": {
        "correct": 3,
        "exp": "Only the component of force along the path does work. The dot product $\\mathbf{F}\\cdot d\\mathbf{r}$ picks out that component, and the integral sums it along $C$."
    },
    "calculusvector_l2_q2": {
        "correct": 0,
        "exp": "Differentiate each component: $\\frac{d}{dt}t = 1$ and $\\frac{d}{dt}t^2 = 2t$. The integral becomes $\\int_0^1 \\mathbf{F}(t, t^2)\\cdot(1, 2t)\\,dt$."
    },
    "calculusvector_l2_q3": {
        "correct": 1,
        "exp": "$W = q\\int \\mathbf{E}\\cdot d\\mathbf{r} = q\\,\\Delta V = 300\\,\\text{eV}$. Because the electrostatic field is conservative, the result does not depend on the exact path."
    },
    "calculusvector_l3_q1": {
        "correct": 2,
        "exp": "If $\\mathbf{F} = \\nabla f$, every line integral equals $f(B) - f(A)$. Equivalently, the integral around every closed loop is zero."
    },
    "calculusvector_l3_q2": {
        "correct": 3,
        "exp": "The classic example is $\\mathbf{F} = \\frac{(-y, x)}{x^2 + y^2}$, which has zero curl but circulation $2\\pi$ around the origin. The hole at the origin breaks the test."
    },
    "calculusvector_l3_q3": {
        "correct": 0,
        "exp": "$\\nabla \\times \\mathbf{E} = 0$ in electrostatics, so the potential difference is path independent. With changing magnetic flux this breaks down, which is why induction matters."
    },
    "calculusvector_l4_q1": {
        "correct": 1,
        "exp": "For a gradient field, the line integral collapses to the potential difference between the endpoints, just as $\\int_a^b f'(x)\\,dx = f(b) - f(a)$ in one variable."
    },
    "calculusvector_l4_q2": {
        "correct": 2,
        "exp": "By the fundamental theorem, the integral is $f(1,2) - f(0,0) = 1^2 \\cdot 2 - 0 = 2$, whatever the path."
    },
    "calculusvector_l4_q3": {
        "correct": 3,
        "exp": "Since $\\mathbf{E} = -\\nabla\\phi$, no path integration is needed. The potential values at the terminals give the voltage directly."
    },
    "calculusvector_l5_q1": {
        "correct": 0,
        "exp": "The dot product with the unit normal picks out the component crossing the surface. Integrating it gives the net flow of the field through $S$."
    },
    "calculusvector_l5_q2": {
        "correct": 1,
        "exp": "The tangent vectors $\\mathbf{r}_u$ and $\\mathbf{r}_v$ span a small parallelogram. Their cross product is normal to the surface with magnitude equal to its area."
    },
    "calculusvector_l5_q3": {
        "correct": 2,
        "exp": "Inductance is flux linkage per unit current. Computing $\\Phi_B$ through each turn and summing gives $L = \\frac{N\\Phi_B}{I}$ for $N$ turns."
    },
    "calculusvector_l6_q1": {
        "correct": 3,
        "exp": "Applying $d$ twice always gives zero. In three dimensions this is the statement that the curl of a gradient and the divergence of a curl both vanish."
    },
    "calculusvector_l6_q2": {
        "correct": 0,
        "exp": "Using $dx \\wedge dx = 0$ and $dy \\wedge dx = -dx \\wedge dy$ gives the scalar curl times $dx \\wedge dy$. Green's theorem is the integral form of this result."
    },
    "calculusvector_l6_q3": {
        "correct": 1,
        "exp": "Differential forms do not depend on a choice of coordinates. This is useful for numerical methods on unstructured meshes, where discrete versions preserve $d^2 = 0$ exactly."
    },
    "calculusvector_l7_q1": {
        "correct": 2,
        "exp": "A time-varying flux makes the electric field non-conservative, so its circulation is nonzero. For an inductor this gives $V = -L\\frac{dI}{dt}$."
    },
    "calculusvector_l7_q2": {
        "correct": 3,
        "exp": "A small $\\rho$ means a hollow spiral with turns near the outside. Inner turns contribute little flux and add resistance, so the fill ratio strongly affects $L$ and $Q$."
    },
    "calculusvector_l7_q3": {
        "correct": 0,
        "exp": "Copper resistance rises about $0.4\\%$ per kelvin, and substrate loss varies too. Qualification checks $L$ and $Q$ over the full frequency and temperature envelope."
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
        "title": "Vector Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in vector fields in euclidean space and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Vector Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in line integrals of vector fields and work and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Vector Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in path independence and conservative vector fields and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Vector Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fundamental theorem for line integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Vector Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in surface integrals of vector fields and flux and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Vector Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in differential forms and exterior calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Vector Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in electromagnetic flux in on-chip inductor design and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcvecto' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-VECTOR-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusvector_1() {

                var v1 = parseFloat(document.getElementById('calculusvector_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvector_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusvector_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusvector_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvector_2() {

                var v1 = parseFloat(document.getElementById('calculusvector_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvector_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusvector_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusvector_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvector_3() {

                var v1 = parseFloat(document.getElementById('calculusvector_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvector_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusvector_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusvector_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvector_4() {

                var v1 = parseFloat(document.getElementById('calculusvector_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvector_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusvector_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusvector_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvector_5() {

                var v1 = parseFloat(document.getElementById('calculusvector_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvector_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusvector_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusvector_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvector_6() {

                var v1 = parseFloat(document.getElementById('calculusvector_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvector_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusvector_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusvector_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvector_7() {

                var v1 = parseFloat(document.getElementById('calculusvector_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvector_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusvector_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusvector_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusvector_1();
    updateLab_calculusvector_2();
    updateLab_calculusvector_3();
    updateLab_calculusvector_4();
    updateLab_calculusvector_5();
    updateLab_calculusvector_6();
    updateLab_calculusvector_7();
    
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
<script id="cfs-formula-fit">
(function () {
  // Shrink a display formula just enough to fit its card (never below 62%), instead of clipping/scrolling.
  function fit() {
    document.querySelectorAll('.formula-box').forEach(function (el) {
      if (!el.offsetParent) return;
      el.style.fontSize = '';
      var base = parseFloat(getComputedStyle(el).fontSize), min = base * 0.62;
      for (var i = 0; i < 10 && el.scrollWidth > el.clientWidth + 1; i++) {
        var cur = parseFloat(getComputedStyle(el).fontSize);
        var s = Math.max(cur * 0.98 * (el.clientWidth - 32) / (el.scrollWidth - 32), min);
        el.style.fontSize = s + 'px';
        if (s <= min) break;
      }
    });
  }
  var orig = window.renderMath;
  if (typeof orig === 'function') {
    window.renderMath = function () { orig.apply(this, arguments); requestAnimationFrame(fit); setTimeout(fit, 400); };
  }
  window.addEventListener('load', function () { setTimeout(fit, 300); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { fit(); setTimeout(fit, 500); });
  window.addEventListener('resize', fit);
})();
</script>
</body>
</html>
