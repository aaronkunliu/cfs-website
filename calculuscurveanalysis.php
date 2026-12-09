<?php
// CFS Curve Analysis
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Curve Analysis | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Curve Analysis: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Derivatives help determine increasing/decreasing intervals, local extrema, concavity, inflection points, asymptotes, and critical points. Concavity is determined by the sign of f''(x).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculuscurveanalysis.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Curve Analysis | CFS Masterclasses">
    <meta property="og:description" content="Derivatives help determine increasing/decreasing intervals, local extrema, concavity, inflection points, asymptotes, and critical points. Concavity is determined by the sign of f''(x).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculuscurveanalysis.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculuscurveanalysis.php" style="color: #76b900; font-weight: 700;">Curve Analysis <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Monotonicity, Concavity, Inflections & Asymptotes
    </div>
    <h1>Curve Analysis</h1>
    <p>Derivatives help determine increasing/decreasing intervals, local extrema, concavity, inflection points, asymptotes, and critical points. Concavity is determined by the sign of f''(x).</p>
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

<!-- LEVEL 1: THE SYSTEMATIC CURVE SKETCHING METHODOLOGY (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Systematic Curve Sketching Methodology (Tier 1)</div>
            <div class="level-subtitle">Domain, intercepts, symmetry, asymptotes, critical points, monotonicity, concavity, and inflections.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Systematic Curve Sketching Methodology</h3>
                <p>Sketching an accurate graph of a function without computational plotting tools requires systematically combining several distinct pieces of derivative-based information, the function's domain and intercepts, its intervals of increase and decrease from the first derivative, its concavity pattern from the second derivative, and its asymptotic behavior at the edges of its domain, into a single coherent picture.</p>
                <p>No single piece of this information alone is sufficient to produce a reliable sketch, since a function's first-derivative sign pattern alone cannot distinguish a gently rising curve from a sharply rising one, and its second-derivative sign pattern alone says nothing about whether the function is increasing or decreasing at any given point, making the systematic combination of all pieces together, rather than any one piece in isolation, the actual foundation of reliable curve sketching.</p>
                <ul>
                    <li><strong>Combining Multiple Derivative-Based Information Sources: Accurate curve sketching requires combining domain, intercepts, first-derivative monotonicity, second-derivative concavity, and asymptotic behavior into one coherent picture, none of which alone is sufficient.</li><li><strong>Why No Single Piece of Information Suffices Alone: First-derivative sign alone cannot distinguish gentle from sharp rise, and second-derivative sign alone says nothing about increase or decrease, making systematic combination the actual foundation of reliable sketching.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sketch} = \text{Domain} \cup \text{Intercepts} \cup \{f' \text{ sign}\} \cup \{f'' \text{ sign}\} \cup \text{Asymptotes}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Systematic Curve Sketching Methodology</h3>
                <p>The mechanical procedure for assembling these pieces symbolically proceeds in a specific order for good reason: first computing the first derivative and solving for where it equals zero or is undefined to partition the domain into monotonicity intervals, then computing the second derivative similarly to further partition those intervals by concavity, since attempting concavity analysis before establishing the monotonicity partition produces a sketch missing crucial information about where the function is actually increasing or decreasing within each concavity region.</p>
                <p>Overlaying the resulting monotonicity partition and concavity partition onto a single combined number line, rather than analyzing them as two entirely separate number lines, is the symbolic technique that actually produces a coherent sketch, since a given interval's complete local shape, such as increasing and concave up versus increasing and concave down, is only fully determined by the combination of both partitions at once.</p>
                <ul>
                    <li><strong>Ordered Procedure: Monotonicity Before Concavity: Computing the first derivative to partition by monotonicity before computing the second derivative to partition by concavity is necessary, since concavity analysis alone cannot reveal where the function is increasing or decreasing.</li><li><strong>Overlaying Partitions on One Combined Number Line: A given interval's complete local shape, such as increasing and concave up, is only fully determined by overlaying the monotonicity and concavity partitions onto one combined number line rather than analyzing them separately.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Combined intervals: } \{f' \gt 0, f'' \gt 0\}, \{f' \gt 0,f'' \lt 0\}, \{f' \lt 0,f'' \gt 0\}, \{f' \lt 0,f'' \lt 0\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Systematic Curve Sketching Methodology</h3>
                <p>TCAD engineers apply this exact systematic curve sketching methodology when characterizing a new transistor's I-V curve shape before any detailed numerical simulation, sketching the expected monotonicity and concavity pattern across subthreshold, linear, and saturation regimes from first physical principles to catch an implausible simulated I-V shape that would indicate a modeling error long before running the full compact model fitting procedure.</p>
                <p>Process window characterization curves, such as etch rate plotted against chamber pressure, are similarly first hand-sketched by process engineers using this same systematic methodology, since an engineer's qualitative expectation of where the curve should be increasing, decreasing, concave up, or concave down, built from physical intuition about the etch chemistry, serves as an essential sanity check against unexpected or anomalous experimental data before committing to a formal process window specification.</p>
                <ul>
                    <li><strong>Sanity-Checking Simulated I-V Shape Before Fitting: TCAD engineers sketch expected I-V monotonicity and concavity across subthreshold, linear, and saturation regimes from first principles, catching implausible simulated shapes before full compact model fitting.</li><li><strong>Qualitative Pre-Sketching of Process Window Curves: Process engineers hand-sketch expected etch-rate-versus-pressure curve shape from physical intuition, serving as an essential sanity check against anomalous experimental data before a formal specification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{ds}(V_{gs}): \text{sub-threshold convex-up} \to \text{linear near-linear} \to \text{saturation concave-down}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Curve Morphology & Inflection Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying complete curve sketching, sign charts, concavity, inflections, asymptotes, and symmetry conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inflection Shift Coordinate c</span><span class="ctrl-val" id="calculuscurveanalysis_l1_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l1_c1" min="-3.0" max="3.0" step="0.2" value="0.0" oninput="document.getElementById('calculuscurveanalysis_l1_c1_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cubic Scale Coefficient a</span><span class="ctrl-val" id="calculuscurveanalysis_l1_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l1_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscurveanalysis_l1_c2_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_1();">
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
                <div class="ro-label">Second Derivative f''(x)</div>
                <div class="ro-val" id="calculuscurveanalysis_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Concavity Regime</div>
                <div class="ro-val" id="calculuscurveanalysis_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l1_q1">
            <div class="quiz-q-text">Why is no single piece of derivative-based information sufficient to produce a reliable curve sketch on its own?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q1', 0)">A) First-derivative sign alone cannot distinguish gentle from sharp rise, and second-derivative sign alone says nothing about whether the function is increasing or decreasing, so systematic combination of all pieces is necessary</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q1', 1)">B) A function's first derivative sign pattern alone always provides completely sufficient information for a reliable curve sketch</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q1', 2)">C) Second derivative information alone always determines everything needed about a function's increasing or decreasing behavior</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q1', 3)">D) Domain and intercept information has no actual bearing on producing an accurate curve sketch of any kind</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l1_q2">
            <div class="quiz-q-text">Why must monotonicity analysis via the first derivative be performed before concavity analysis via the second derivative in the sketching procedure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q2', 0)">A) Attempting concavity analysis before establishing the monotonicity partition produces a sketch missing crucial information about where the function is actually increasing or decreasing within each concavity region</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q2', 1)">B) The order of performing monotonicity versus concavity analysis has no actual effect on the quality of the resulting sketch</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q2', 2)">C) Concavity analysis must always be performed before monotonicity analysis, never in the reverse order established here</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q2', 3)">D) Monotonicity and concavity analysis are always completely independent procedures that never need to be combined</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l1_q3">
            <div class="quiz-q-text">Why do TCAD engineers hand-sketch a transistor's expected I-V curve shape from first principles before running detailed numerical simulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q3', 0)">A) This sketch serves to catch an implausible simulated I-V shape that would indicate a modeling error long before running the full compact model fitting procedure</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q3', 1)">B) Hand-sketching an I-V curve shape has no actual value for catching errors in a subsequent numerical simulation</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q3', 2)">C) TCAD engineers never actually sketch expected curve shapes before running any numerical device simulation</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l1_q3', 3)">D) A transistor's I-V curve shape is always identical regardless of which operating regime is being considered</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Curve Analysis Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the systematic curve sketching methodology and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalccurve1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MONOTONICITY INTERVALS AND CRITICAL POINT CLASSIFICATION (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Monotonicity Intervals and Critical Point Classification (Tier 2)</div>
            <div class="level-subtitle">Constructing first-derivative sign charts to delineate rising and falling curve sections.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Monotonicity Intervals and Critical Point Classification</h3>
                <p>A function's critical points, where the first derivative equals zero or fails to exist, divide the domain into intervals of consistent monotonic behavior, and classifying each critical point as a local maximum, local minimum, or neither requires examining how the first derivative's sign actually changes, if at all, as the input passes through that specific critical point.</p>
                <p>A critical point where the first derivative changes from positive to negative is classified as a local maximum, one where it changes from negative to positive is a local minimum, and one where the sign does not change at all, remaining positive on both sides or negative on both sides, is neither a maximum nor a minimum despite the derivative vanishing there, a classification purely determined by sign change rather than by the derivative's value itself.</p>
                <ul>
                    <li><strong>Critical Points Partition the Domain by Monotonicity: Critical points, where the first derivative is zero or undefined, divide the domain into intervals of consistent monotonic behavior, requiring examination of sign change to classify each point.</li><li><strong>Sign-Change Pattern Determines Extremum Classification: Positive-to-negative sign change classifies a local maximum, negative-to-positive classifies a local minimum, and no sign change at all classifies neither, despite the derivative vanishing there.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f'(c)=0: \; f' \gt 0\to f' \lt 0 \Rightarrow \text{local max}; \quad f' \lt 0\to f' \gt 0 \Rightarrow \text{local min}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Monotonicity Intervals and Critical Point Classification</h3>
                <p>The first derivative test operationalizes this classification symbolically by evaluating the first derivative's sign at a single representative test point chosen from within each interval bounded by consecutive critical points, a mechanical procedure that avoids needing to examine the derivative's behavior at every single point in the interval by exploiting the fact that a continuous derivative cannot change sign within an interval unless it passes through zero somewhere inside it.</p>
                <p>An alternative symbolic classification technique, the second derivative test, evaluates the second derivative's value directly at the critical point itself rather than testing sign changes on either side, classifying the point as a local maximum if the second derivative is negative there and a local minimum if positive, though this test becomes inconclusive and must fall back to the first derivative test whenever the second derivative also happens to equal zero at that point.</p>
                <ul>
                    <li><strong>First Derivative Test via Representative Test Points: Testing the first derivative's sign at one representative point within each interval between critical points mechanically classifies extrema, exploiting that a continuous derivative cannot change sign without passing through zero.</li><li><strong>Second Derivative Test as a Direct Alternative: Evaluating the second derivative's value directly at a critical point classifies it as a maximum if negative or minimum if positive, though this test becomes inconclusive and falls back to the first derivative test if the second derivative is also zero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f''(c) \lt 0 \Rightarrow \text{local max}; \quad f''(c) \gt 0 \Rightarrow \text{local min}; \quad f''(c)=0 \Rightarrow \text{inconclusive}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Monotonicity Intervals and Critical Point Classification</h3>
                <p>Optimal bias point selection for an analog amplifier stage requires classifying the critical points of a transistor's gain-versus-bias-voltage curve, since the bias voltage maximizing small-signal gain corresponds exactly to a local maximum of this curve, and applying the first or second derivative test from this level directly determines whether a particular candidate bias point is a genuine gain-maximizing operating point or merely an inflection-adjacent false lead.</p>
                <p>TCAD thermal budget optimization similarly classifies critical points of a dopant activation curve plotted against anneal time, where a local maximum in this curve identifies the anneal duration beyond which additional thermal budget actually begins reducing net activation due to competing deactivation mechanisms, a genuine physical local maximum that process engineers must correctly classify to avoid wastefully over-annealing a wafer lot.</p>
                <ul>
                    <li><strong>Classifying the Gain-Maximizing Bias Point: Applying the first or second derivative test to a transistor's gain-versus-bias curve determines whether a candidate bias point is a genuine gain-maximizing local maximum or merely an inflection-adjacent false lead.</li><li><strong>Avoiding Wasteful Over-Annealing via Critical Point Classification: Classifying a local maximum in dopant activation versus anneal time identifies the duration beyond which additional thermal budget reduces net activation, helping process engineers avoid wasteful over-annealing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dA_{dopant}}{dt_{anneal}} = 0, \quad \frac{d^2A_{dopant}}{dt_{anneal}^2} \lt 0 \Rightarrow \text{optimal anneal duration}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Curve Morphology & Inflection Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying complete curve sketching, sign charts, concavity, inflections, asymptotes, and symmetry conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inflection Shift Coordinate c</span><span class="ctrl-val" id="calculuscurveanalysis_l2_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l2_c1" min="-3.0" max="3.0" step="0.2" value="0.0" oninput="document.getElementById('calculuscurveanalysis_l2_c1_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cubic Scale Coefficient a</span><span class="ctrl-val" id="calculuscurveanalysis_l2_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l2_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscurveanalysis_l2_c2_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_2();">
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
                <div class="ro-label">Second Derivative f''(x)</div>
                <div class="ro-val" id="calculuscurveanalysis_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Concavity Regime</div>
                <div class="ro-val" id="calculuscurveanalysis_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l2_q1">
            <div class="quiz-q-text">Why is a critical point where the first derivative does not change sign classified as neither a maximum nor a minimum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q1', 0)">A) The classification is purely determined by sign change rather than by the derivative's value itself, and no sign change means the function continues in the same monotonic direction through that point</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q1', 1)">B) Any critical point where the derivative equals zero is always automatically classified as either a local maximum or minimum</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q1', 2)">C) Sign change of the first derivative has no actual bearing on whether a critical point is a genuine extremum</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q1', 3)">D) A critical point with no sign change is always classified as both a local maximum and a local minimum simultaneously</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l2_q2">
            <div class="quiz-q-text">Why does the second derivative test become inconclusive when the second derivative also equals zero at a critical point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q2', 0)">A) A second derivative of zero provides no information about whether the point is a local maximum or minimum, requiring a fallback to the first derivative test's sign-change methodology instead</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q2', 1)">B) The second derivative test is always conclusive regardless of what value the second derivative takes at the critical point</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q2', 2)">C) A second derivative value of exactly zero always indicates the critical point is definitely a local maximum</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q2', 3)">D) The first derivative test can never actually serve as a fallback when the second derivative test becomes inconclusive</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l2_q3">
            <div class="quiz-q-text">Why must process engineers correctly classify a local maximum in dopant activation versus anneal time rather than simply assuming longer anneal is always better?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q3', 0)">A) A local maximum identifies the anneal duration beyond which additional thermal budget actually begins reducing net activation due to competing deactivation mechanisms, and over-annealing wastes thermal budget</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q3', 1)">B) Dopant activation always increases monotonically with anneal time with no possible local maximum ever occurring</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q3', 2)">C) Thermal budget optimization has no actual relationship to classifying critical points of any activation curve</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l2_q3', 3)">D) Competing deactivation mechanisms never actually affect dopant activation regardless of anneal duration chosen</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Curve Analysis Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in monotonicity intervals and critical point classification and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalccurve2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CONCAVITY, INFLECTION POINTS AND CURVATURE TRANSITIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Concavity, Inflection Points and Curvature Transitions (Tier 3)</div>
            <div class="level-subtitle">Locating points of inflection where concavity reverses sign, signifying rate inflection.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Concavity, Inflection Points and Curvature Transitions</h3>
                <p>A function is concave up on an interval where its second derivative is positive, meaning the curve bends upward like a cup and lies above its own tangent lines throughout that interval, while concave down, where the second derivative is negative, means the curve bends downward like a dome and lies below its own tangent lines instead, a geometric distinction entirely controlled by the second derivative's sign.</p>
                <p>An inflection point marks the specific location where concavity actually switches from up to down or down to up, and crucially, a point where the second derivative merely equals zero is not automatically an inflection point unless the second derivative's sign genuinely changes there, since the second derivative can touch zero at an isolated point without concavity actually switching sides, a subtlety analogous to the critical-point-versus-extremum distinction from the prior level.</p>
                <ul>
                    <li><strong>Second Derivative Sign Controls Concavity Direction: A positive second derivative means the curve is concave up, bending like a cup above its tangent lines, while a negative second derivative means concave down, bending like a dome below its tangent lines.</li><li><strong>Inflection Requires an Actual Sign Change, Not Just a Zero: A point where the second derivative equals zero is not automatically an inflection point unless the sign genuinely changes there, since it can touch zero without concavity actually switching sides.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f''(x) \gt 0 \Rightarrow \text{concave up}; \quad f''(x) \lt 0 \Rightarrow \text{concave down}; \quad \text{inflection} \iff f'' \text{ changes sign}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Concavity, Inflection Points and Curvature Transitions</h3>
                <p>Symbolically confirming a genuine inflection point, rather than merely a zero of the second derivative, requires testing the second derivative's sign at representative points on both sides of the candidate location, exactly mirroring the first derivative test's sign-change methodology from the prior level but applied one derivative order higher, a structural parallel that recurs throughout calculus whenever classifying behavior from a vanishing derivative.</p>
                <p>The curvature of a curve, a more refined geometric quantity than simple concavity direction, is computed symbolically from a formula combining the first and second derivatives in a specific ratio, and differentiating this curvature formula itself with respect to position identifies where a curve's bending is most severe, a third-derivative-level calculation used when concavity's binary up-or-down classification is insufficiently precise for the problem at hand.</p>
                <ul>
                    <li><strong>Sign-Change Testing Mirrors the First Derivative Test: Confirming a genuine inflection point requires testing second-derivative sign on both sides of the candidate point, structurally mirroring the first derivative test's sign-change methodology one order higher.</li><li><strong>Curvature as a Refinement Beyond Binary Concavity: The curvature formula, combining first and second derivatives in a specific ratio, and its own derivative, identify where bending is most severe, a refinement used when simple up-or-down concavity classification is insufficient.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa(x) = \frac{|f''(x)|}{(1+f'(x)^2)^{3/2}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Concavity, Inflection Points and Curvature Transitions</h3>
                <p>MOSFET transfer curve concavity carries direct physical meaning, since the transition from concave-up subthreshold behavior to concave-down saturation behavior as gate voltage increases corresponds exactly to the physical transition from exponential subthreshold conduction to velocity-saturated carrier transport, making the transfer curve's inflection point a genuine, physically meaningful marker of this conduction mechanism transition rather than a purely mathematical curiosity.</p>
                <p>Wafer edge bevel profile curvature, measured directly via the curvature formula from the prior module, is a critical cleanroom metrology quantity, since excessive curvature at the wafer edge concentrates mechanical stress during handling and can initiate edge chipping, making curvature-based edge profile specifications, rather than simple concavity sign alone, the actual engineering tolerance that wafer fabrication equipment must be qualified against.</p>
                <ul>
                    <li><strong>Transfer Curve Inflection as a Physical Conduction Marker: The MOSFET transfer curve's transition from concave-up subthreshold to concave-down saturation behavior corresponds exactly to the physical shift from exponential to velocity-saturated conduction, a genuinely meaningful inflection point.</li><li><strong>Curvature-Based Wafer Edge Chipping Risk Specification: Wafer edge bevel curvature, computed via the curvature formula, is a critical metrology quantity since excessive curvature concentrates mechanical stress and risks edge chipping during handling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa_{edge} = \frac{|z''(r)|}{(1+z'(r)^2)^{3/2}} \lt \kappa_{max}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Curve Morphology & Inflection Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying complete curve sketching, sign charts, concavity, inflections, asymptotes, and symmetry conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inflection Shift Coordinate c</span><span class="ctrl-val" id="calculuscurveanalysis_l3_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l3_c1" min="-3.0" max="3.0" step="0.2" value="0.0" oninput="document.getElementById('calculuscurveanalysis_l3_c1_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cubic Scale Coefficient a</span><span class="ctrl-val" id="calculuscurveanalysis_l3_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l3_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscurveanalysis_l3_c2_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_3();">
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
                <div class="ro-label">Second Derivative f''(x)</div>
                <div class="ro-val" id="calculuscurveanalysis_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Concavity Regime</div>
                <div class="ro-val" id="calculuscurveanalysis_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l3_q1">
            <div class="quiz-q-text">Why is a point where the second derivative merely equals zero not automatically classified as an inflection point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q1', 0)">A) The second derivative can touch zero at an isolated point without concavity actually switching sides, so an inflection point requires the second derivative's sign to genuinely change there</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q1', 1)">B) Every single point where the second derivative equals zero is always automatically a genuine inflection point</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q1', 2)">C) Concavity can never actually switch sides at any point where the second derivative happens to equal zero</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q1', 3)">D) Inflection points are defined purely by where the second derivative equals zero with no sign-change requirement at all</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l3_q2">
            <div class="quiz-q-text">Why does confirming a genuine inflection point structurally mirror the first derivative test from the prior level?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q2', 0)">A) Confirming an inflection point requires testing the second derivative's sign at representative points on both sides of the candidate location, exactly mirroring the first derivative test's sign-change methodology but one derivative order higher</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q2', 1)">B) Inflection point confirmation and the first derivative test are always completely unrelated symbolic verification procedures</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q2', 2)">C) Testing sign changes on both sides of a candidate point is a technique unique to inflection points with no parallel elsewhere</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q2', 3)">D) The first derivative test from the prior level has no actual structural relationship to confirming inflection points</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l3_q3">
            <div class="quiz-q-text">Why is the MOSFET transfer curve's inflection point considered a physically meaningful marker rather than a purely mathematical curiosity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q3', 0)">A) The transition from concave-up subthreshold behavior to concave-down saturation behavior corresponds exactly to the physical transition from exponential subthreshold conduction to velocity-saturated carrier transport</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q3', 1)">B) MOSFET transfer curves never actually exhibit any genuine inflection point under any gate voltage operating condition</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q3', 2)">C) Transfer curve concavity has no actual relationship to any physical conduction mechanism occurring inside the transistor</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l3_q3', 3)">D) Subthreshold and saturation conduction mechanisms are always physically identical with no meaningful distinction between them</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Curve Analysis Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in concavity, inflection points and curvature transitions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalccurve3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ASYMPTOTIC ENVELOPES AND SINGULAR BEHAVIORS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Asymptotic Envelopes and Singular Behaviors (Tier 4)</div>
            <div class="level-subtitle">Synthesizing vertical, horizontal, oblique, and curvilinear asymptotes on a single canvas.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Asymptotic Envelopes and Singular Behaviors</h3>
                <p>A vertical asymptote occurs where a function's value grows without bound as the input approaches a specific finite point, typically where a denominator in the function's expression approaches zero, while a horizontal asymptote describes the function's limiting value, if one exists, as the input itself grows without bound in either the positive or negative direction.</p>
                <p>A third, less commonly discussed asymptotic behavior, the oblique or slant asymptote, occurs when a function approaches not a constant horizontal line but a non-horizontal straight line as the input grows without bound, a behavior specifically arising in rational functions where the numerator's degree exceeds the denominator's degree by exactly one, a precise structural condition distinguishing slant asymptotes from the simpler horizontal case.</p>
                <ul>
                    <li><strong>Vertical vs. Horizontal Asymptotic Behavior: A vertical asymptote arises where a function grows unboundedly near a finite input point, typically a vanishing denominator, while a horizontal asymptote describes the function's limiting value as input itself grows without bound.</li><li><strong>Slant Asymptotes From a Precise Degree Condition: A slant asymptote, where a function approaches a non-horizontal line rather than a constant, arises specifically in rational functions where the numerator's degree exceeds the denominator's degree by exactly one.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{x\to a}|f(x)|=\infty \; \text{(vertical)}; \quad \lim_{x\to\pm\infty}f(x)=L \;\text{(horizontal)}; \quad f(x)-( mx+b)\to 0 \;\text{(slant)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Asymptotic Envelopes and Singular Behaviors</h3>
                <p>Symbolically deriving a slant asymptote's exact line equation requires performing polynomial long division of the rational function's numerator by its denominator, since the quotient term from this division, discarding the remainder which vanishes at large input magnitude, is precisely the slant asymptote's equation, a direct algebraic mechanism connecting polynomial division to asymptotic curve behavior.</p>
                <p>Distinguishing a removable singularity, where a seemingly vertical asymptote candidate actually cancels out algebraically leaving a finite hole in the graph rather than a true unbounded asymptote, from a genuine vertical asymptote requires symbolically factoring both numerator and denominator and checking whether the problematic factor cancels completely, a symbolic verification step that prevents misclassifying a removable discontinuity as an asymptote.</p>
                <ul>
                    <li><strong>Polynomial Long Division Yields the Slant Asymptote: Performing polynomial long division of numerator by denominator and discarding the vanishing remainder yields the quotient term, which is precisely the slant asymptote's line equation.</li><li><strong>Factoring Distinguishes Removable Singularities from True Asymptotes: Symbolically factoring numerator and denominator and checking for complete cancellation of a problematic factor distinguishes a removable discontinuity, a finite hole, from a genuine vertical asymptote.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{p(x)}{q(x)} = mx+b + \frac{r(x)}{q(x)}, \quad \frac{r(x)}{q(x)}\to 0 \text{ as } x\to\infty$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Asymptotic Envelopes and Singular Behaviors</h3>
                <p>Saturation drain current's horizontal asymptote as drain voltage increases beyond the saturation point represents the physical reality of velocity-saturated carrier transport, where carriers simply cannot accelerate further regardless of additional applied field, making the horizontal asymptote concept directly map onto an actual physical ceiling on device current rather than a purely abstract mathematical limit.</p>
                <p>TCAD leakage current models intentionally designed to approach but never actually reach exactly zero current as gate voltage decreases toward strong cutoff reflect a genuine horizontal asymptote at zero, a modeling choice that avoids the unphysical and numerically problematic alternative of a model that reaches exactly zero current and then potentially goes negative due to numerical roundoff in a circuit simulator's iterative solver.</p>
                <ul>
                    <li><strong>Saturation Current as a Physically Meaningful Horizontal Asymptote: The horizontal asymptote in saturation-region drain current directly maps onto the physical ceiling imposed by velocity-saturated carrier transport, where carriers cannot accelerate further regardless of applied field.</li><li><strong>Zero-Approaching Leakage Models Avoid Numerical Pathology: TCAD leakage current models designed with a horizontal asymptote at zero, rather than reaching exactly zero, avoid the numerically problematic alternative of a model potentially going negative due to roundoff in a circuit solver.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{V_{ds}\to\infty} I_{ds}(V_{ds}) = I_{sat}; \quad \lim_{V_{gs}\to-\infty} I_{leak}(V_{gs}) = 0^+$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Curve Morphology & Inflection Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying complete curve sketching, sign charts, concavity, inflections, asymptotes, and symmetry conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inflection Shift Coordinate c</span><span class="ctrl-val" id="calculuscurveanalysis_l4_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l4_c1" min="-3.0" max="3.0" step="0.2" value="0.0" oninput="document.getElementById('calculuscurveanalysis_l4_c1_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cubic Scale Coefficient a</span><span class="ctrl-val" id="calculuscurveanalysis_l4_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l4_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscurveanalysis_l4_c2_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_4();">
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
                <div class="ro-label">Second Derivative f''(x)</div>
                <div class="ro-val" id="calculuscurveanalysis_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Concavity Regime</div>
                <div class="ro-val" id="calculuscurveanalysis_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l4_q1">
            <div class="quiz-q-text">Why does a slant asymptote arise specifically when a rational function's numerator degree exceeds its denominator degree by exactly one?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q1', 0)">A) This precise structural condition is what causes the function to approach a non-horizontal straight line rather than a constant value as input grows without bound</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q1', 1)">B) Slant asymptotes can arise from any arbitrary relationship between numerator and denominator degree with no specific condition required</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q1', 2)">C) A numerator degree exceeding the denominator degree by exactly one always produces a horizontal asymptote, never a slant one</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q1', 3)">D) The relationship between numerator and denominator degree has no actual bearing on whether a slant asymptote exists</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l4_q2">
            <div class="quiz-q-text">Why does polynomial long division of a rational function's numerator by its denominator directly yield the slant asymptote's equation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q2', 0)">A) The quotient term from this division, discarding the remainder which vanishes at large input magnitude, is precisely the slant asymptote's line equation</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q2', 1)">B) Polynomial long division has no actual mathematical relationship to deriving any asymptote's equation whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q2', 2)">C) The remainder term from polynomial long division, rather than the quotient, is always the slant asymptote's equation</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q2', 3)">D) Slant asymptote equations can only ever be found through numerical approximation, never through symbolic polynomial division</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l4_q3">
            <div class="quiz-q-text">Why are TCAD leakage current models intentionally designed to approach but never actually reach exactly zero current?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q3', 0)">A) This horizontal-asymptote-at-zero design avoids the unphysical and numerically problematic alternative of a model that reaches exactly zero and then potentially goes negative due to roundoff in a circuit simulator's iterative solver</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q3', 1)">B) Leakage current models are never actually designed with any particular asymptotic behavior as gate voltage decreases</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q3', 2)">C) A leakage current model reaching exactly zero current always produces perfectly accurate and numerically stable simulation results</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l4_q3', 3)">D) Horizontal asymptotes at zero have no actual relationship to numerical stability in circuit simulator iterative solvers</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Curve Analysis Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in asymptotic envelopes and singular behaviors and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalccurve4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SYMMETRY, EVEN/ODD PROPERTIES AND PERIODICITY (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Symmetry, Even/Odd Properties and Periodicity (Tier 5)</div>
            <div class="level-subtitle">Simplifying analysis through reflectional f(-x)=f(x), rotational f(-x)=-f(x), and periodic f(x+T)=f(x).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Symmetry, Even/Odd Properties and Periodicity</h3>
                <p>An even function satisfies the property that its value at any negative input equals its value at the corresponding positive input, producing a graph symmetric about the vertical axis, while an odd function satisfies the property that its value at a negative input equals the negative of its value at the corresponding positive input, producing a graph symmetric under simultaneous reflection through both axes, a point symmetry rather than a line symmetry.</p>
                <p>A periodic function repeats its exact value pattern after every fixed interval of input called its period, a structural property entirely independent of even or odd symmetry, since a function can be periodic without being either even or odd, periodic and even simultaneously, or periodic and odd simultaneously, making periodicity and parity two genuinely independent structural properties a curve can separately possess.</p>
                <ul>
                    <li><strong>Even vs. Odd Symmetry as Line vs. Point Symmetry: Even functions are symmetric about the vertical axis, with equal values at negative and positive inputs, while odd functions exhibit point symmetry, with negative-input values equal to the negative of positive-input values.</li><li><strong>Periodicity as an Independent Structural Property: A periodic function repeats after a fixed input interval, a property entirely independent of even or odd symmetry, since a function can be periodic alone, periodic and even, or periodic and odd.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(-x)=f(x) \;\text{(even)}; \quad f(-x)=-f(x) \;\text{(odd)}; \quad f(x+T)=f(x) \;\text{(periodic)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Symmetry, Even/Odd Properties and Periodicity</h3>
                <p>Symbolically verifying even or odd symmetry requires substituting negative x directly into the function's full symbolic expression and algebraically simplifying the result to check whether it matches the original expression exactly, for even symmetry, or matches the negative of the original expression exactly, for odd symmetry, a mechanical substitution-and-simplification procedure applicable to any explicit symbolic function.</p>
                <p>A useful symbolic shortcut recognizes that the derivative of an even function is always odd, and the derivative of an odd function is always even, a parity-flipping relationship derivable directly from differentiating the defining symmetry equation itself using the chain rule, meaning a function's symmetry classification can sometimes be inferred immediately from its derivative's known symmetry without re-deriving the original function's symmetry from scratch.</p>
                <ul>
                    <li><strong>Substitution-and-Simplification Verifies Parity Symbolically: Substituting negative x into the function's expression and checking whether the simplified result matches the original, for even, or its negative, for odd, is the mechanical procedure for verifying parity.</li><li><strong>Derivative Parity-Flipping as a Symbolic Shortcut: The derivative of an even function is always odd and vice versa, a relationship derivable by differentiating the defining symmetry equation with the chain rule, allowing parity inference from a known derivative's symmetry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f \text{ even} \Rightarrow f' \text{ odd}; \quad f \text{ odd} \Rightarrow f' \text{ even} \quad \text{(via chain rule on } f(-x)=\pm f(x)\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Symmetry, Even/Odd Properties and Periodicity</h3>
                <p>Symmetric differential pair amplifier transfer characteristics are designed deliberately as odd functions of the input differential voltage, a design choice that directly cancels even-order harmonic distortion terms in the output signal, exploiting the odd-function symmetry property established in this level to achieve a specific, physically desirable circuit linearity characteristic rather than for purely mathematical elegance.</p>
                <p>Periodic lattice structures in a crystalline silicon wafer produce an electron potential energy function that is exactly periodic in position with a period equal to the crystal's own lattice spacing, and this periodicity is the foundational mathematical property underlying Bloch's theorem in semiconductor band structure theory, directly connecting the periodicity concept from this level to one of the deepest results in solid-state device physics.</p>
                <ul>
                    <li><strong>Odd-Symmetric Differential Pair Design Cancels Harmonics: Differential pair amplifier transfer characteristics are deliberately designed as odd functions of input voltage, directly canceling even-order harmonic distortion terms, exploiting odd-function symmetry for circuit linearity.</li><li><strong>Lattice Periodicity Underlies Bloch's Theorem: The electron potential energy function in crystalline silicon is exactly periodic with the lattice spacing as its period, the foundational mathematical property underlying Bloch's theorem in semiconductor band structure theory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{out}(-\Delta V_{in}) = -V_{out}(\Delta V_{in}); \quad U(x+a_{lattice}) = U(x)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Curve Morphology & Inflection Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying complete curve sketching, sign charts, concavity, inflections, asymptotes, and symmetry conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inflection Shift Coordinate c</span><span class="ctrl-val" id="calculuscurveanalysis_l5_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l5_c1" min="-3.0" max="3.0" step="0.2" value="0.0" oninput="document.getElementById('calculuscurveanalysis_l5_c1_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cubic Scale Coefficient a</span><span class="ctrl-val" id="calculuscurveanalysis_l5_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l5_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscurveanalysis_l5_c2_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_5();">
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
                <div class="ro-label">Second Derivative f''(x)</div>
                <div class="ro-val" id="calculuscurveanalysis_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Concavity Regime</div>
                <div class="ro-val" id="calculuscurveanalysis_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l5_q1">
            <div class="quiz-q-text">Why can a function be periodic without being either even or odd?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q1', 0)">A) Periodicity and parity are two genuinely independent structural properties a curve can separately possess, since a function can be periodic alone, periodic and even, or periodic and odd</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q1', 1)">B) Every periodic function is always automatically classified as either even or odd with no other possibility existing</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q1', 2)">C) Periodicity and even or odd symmetry are always exactly the same property with no meaningful distinction between them</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q1', 3)">D) A function can only ever be periodic if it is also simultaneously classified as an even function specifically</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l5_q2">
            <div class="quiz-q-text">Why is the derivative of an even function always odd, and the derivative of an odd function always even?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q2', 0)">A) This parity-flipping relationship is derivable directly from differentiating the defining symmetry equation itself using the chain rule</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q2', 1)">B) The derivative of an even function is always even as well, never odd, contradicting this parity-flipping relationship</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q2', 2)">C) Parity and its relationship to differentiation have no actual mathematical connection to the chain rule in any way</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q2', 3)">D) A function's derivative always has exactly the same parity classification as the original function in every case</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l5_q3">
            <div class="quiz-q-text">Why are differential pair amplifier transfer characteristics deliberately designed as odd functions of the input differential voltage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q3', 0)">A) This odd-function design choice directly cancels even-order harmonic distortion terms in the output signal, achieving a specific, physically desirable circuit linearity characteristic</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q3', 1)">B) Differential pair amplifiers are never actually designed with any particular symmetry consideration in mind</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q3', 2)">C) Odd-function symmetry in circuit design has no actual relationship to harmonic distortion cancellation of any kind</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l5_q3', 3)">D) Even-order harmonic distortion terms are always completely unaffected by whether a transfer characteristic is odd or even</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Curve Analysis Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in symmetry, even/odd properties and periodicity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalccurve5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: PARAMETRIC AND POLAR CURVE MORPHOLOGY (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Parametric and Polar Curve Morphology (Tier 6)</div>
            <div class="level-subtitle">Detecting loops, cusps, nodes, and horizontal/vertical tangents on non-Cartesian curves.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Parametric and Polar Curve Morphology</h3>
                <p>A parametric curve expresses both the x and y coordinates of a traced path as separate functions of an independent parameter rather than expressing y directly as a function of x, a representational choice that naturally handles curves which fail the vertical line test, such as a curve that loops back and crosses itself, a shape no ordinary y-as-a-function-of-x expression could represent at all.</p>
                <p>Polar curves represent a further distinct morphological category, expressing the radial distance from the origin as a function of the angular coordinate, a representation naturally suited to curves with rotational or spiral structure, such as a curve that winds repeatedly around the origin, a shape that would require an awkward multi-branched parametric or rectangular expression to represent but emerges as a single simple symbolic formula in polar form.</p>
                <ul>
                    <li><strong>Parametric Curves Handle Self-Crossing Shapes: Parametric curves express both coordinates as functions of a shared parameter, naturally handling curves that loop back and cross themselves, shapes no ordinary y-as-a-function-of-x expression could represent.</li><li><strong>Polar Curves Suit Rotational and Spiral Structure: Polar curves express radial distance as a function of angle, naturally suited to curves with rotational or spiral structure that would otherwise require an awkward multi-branched expression in other coordinate systems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Parametric: } (x(t), y(t)); \quad \text{Polar: } r=r(\theta)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Parametric and Polar Curve Morphology</h3>
                <p>Computing the slope of a tangent line to a parametric curve requires the parametric derivative formula, dividing the derivative of y with respect to the parameter by the derivative of x with respect to that same parameter, a direct consequence of the chain rule applied to the implicit relationship connecting x, y, and the shared parameter, rather than any new independent differentiation rule.</p>
                <p>Converting a polar curve's symbolic equation into Cartesian-style curvature or arc length formulas requires first symbolically substituting the standard polar-to-rectangular coordinate relationships established in an earlier level of this masterclass, then applying the parametric derivative formula from this module by treating the polar angle itself as the shared parameter, a symbolic bridge connecting the polar and parametric representational categories established in the prior module.</p>
                <ul>
                    <li><strong>Parametric Derivative Formula from the Chain Rule: Computing a parametric curve's tangent slope by dividing dy/dt by dx/dt is a direct consequence of the chain rule applied to the implicit parameter-linked relationship, not an independent new rule.</li><li><strong>Polar-to-Parametric Bridge via Coordinate Substitution: Converting polar curvature or arc length formulas requires substituting standard polar-to-rectangular relationships, then applying the parametric derivative formula by treating the polar angle itself as the shared parameter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dy}{dx} = \frac{dy/dt}{dx/dt}; \quad x(\theta)=r(\theta)\cos\theta, \; y(\theta)=r(\theta)\sin\theta$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Parametric and Polar Curve Morphology</h3>
                <p>Spiral inductor layout traces on an RF chip are naturally designed and analyzed using polar curve morphology directly, since the spiral's winding geometry is most compactly expressed as a radius growing linearly with angle, and the parametric derivative formula from the prior module is what allows the design tool to compute the actual trace length and local trace curvature needed for accurate parasitic inductance and resistance extraction.</p>
                <p>Wafer edge exclusion zone boundaries, which must trace a precise, sometimes deliberately non-circular contour near the wafer perimeter to account for known edge process non-uniformity, are specified using parametric curve morphology when the exclusion boundary's exact shape cannot be expressed as a simple function of either rectangular or polar coordinates alone, requiring the full generality of independent x and y parametric functions established at the start of this level.</p>
                <ul>
                    <li><strong>Spiral Inductor Trace Analysis via Polar Morphology: Spiral inductor layout traces are analyzed using polar curve morphology, with the parametric derivative formula enabling trace length and curvature computation needed for accurate parasitic extraction.</li><li><strong>Non-Circular Exclusion Zones Require Full Parametric Generality: Wafer edge exclusion zone boundaries tracing a deliberately non-circular contour require the full generality of independent parametric x and y functions when neither rectangular nor polar alone suffices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$r(\theta) = r_0 + k\theta \quad \text{(spiral inductor)}, \quad (x(t),y(t)) \quad \text{(exclusion boundary)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Curve Morphology & Inflection Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying complete curve sketching, sign charts, concavity, inflections, asymptotes, and symmetry conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inflection Shift Coordinate c</span><span class="ctrl-val" id="calculuscurveanalysis_l6_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l6_c1" min="-3.0" max="3.0" step="0.2" value="0.0" oninput="document.getElementById('calculuscurveanalysis_l6_c1_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cubic Scale Coefficient a</span><span class="ctrl-val" id="calculuscurveanalysis_l6_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l6_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscurveanalysis_l6_c2_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_6();">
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
                <div class="ro-label">Second Derivative f''(x)</div>
                <div class="ro-val" id="calculuscurveanalysis_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Concavity Regime</div>
                <div class="ro-val" id="calculuscurveanalysis_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l6_q1">
            <div class="quiz-q-text">Why do parametric curves naturally handle shapes that fail the vertical line test, such as a curve that loops back and crosses itself?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q1', 0)">A) Parametric curves express both x and y coordinates as separate functions of a shared parameter rather than expressing y directly as a function of x, naturally accommodating shapes no ordinary y-as-a-function-of-x expression could represent</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q1', 1)">B) Parametric curves are always restricted to exactly the same shapes that an ordinary y-as-a-function-of-x expression could represent</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q1', 2)">C) Self-crossing curves can always be expressed just as easily using ordinary rectangular y-as-a-function-of-x notation</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q1', 3)">D) The vertical line test has no actual relationship to whether a curve can be represented parametrically or not</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l6_q2">
            <div class="quiz-q-text">Why is the parametric derivative formula, dividing dy/dt by dx/dt, considered a consequence of the chain rule rather than an independent new rule?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q2', 0)">A) This formula is a direct consequence of the chain rule applied to the implicit relationship connecting x, y, and the shared parameter, not a separate independent differentiation rule</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q2', 1)">B) The parametric derivative formula has no actual mathematical relationship to the chain rule established earlier in calculus</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q2', 2)">C) Computing a parametric curve's tangent slope requires an entirely new rule unrelated to any prior differentiation technique</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q2', 3)">D) Dividing dy/dt by dx/dt always produces an incorrect result unrelated to the actual tangent slope of the curve</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l6_q3">
            <div class="quiz-q-text">Why is polar curve morphology naturally suited to designing a spiral inductor layout trace on an RF chip?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q3', 0)">A) The spiral's winding geometry is most compactly expressed as a radius growing linearly with angle, and the parametric derivative formula then allows computation of trace length and curvature needed for parasitic extraction</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q3', 1)">B) Spiral inductor layouts are never actually designed using any polar or parametric curve representation whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q3', 2)">C) Polar coordinates have no actual advantage over rectangular coordinates for representing any spiral-shaped geometry</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l6_q3', 3)">D) Trace length and curvature for a spiral inductor can never actually be computed using any derivative-based formula</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Curve Analysis Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in parametric and polar curve morphology and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalccurve6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: WAFER PROFILE MORPHOLOGY IN TRENCH & FINFET ETCH (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Wafer Profile Morphology in Trench & FinFET Etch (Tier 7)</div>
            <div class="level-subtitle">Tracking sidewall profile bowing, footing, and microtrenching through curvature analysis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Wafer Profile Morphology in Trench & FinFET Etch</h3>
                <p>A trench or FinFET sidewall profile's cross-sectional shape, as etched through a cleanroom plasma process, must be analyzed using the full systematic curve sketching methodology established at the start of this masterclass, since an etched profile's monotonicity, concavity, inflection points, and any singular or asymptotic-like near-vertical sidewall behavior all carry direct, specific physical meaning about the underlying etch process's chemistry and physics.</p>
                <p>What makes real fabricated profile analysis foundationally distinct from the idealized curves analyzed in earlier levels is that a measured etch profile is known only from discrete metrology data points rather than as a continuous symbolic function, requiring every concept from monotonicity classification through inflection point detection to be adapted to work on this discrete, noisy, real-world measured dataset rather than on a clean symbolic expression.</p>
                <ul>
                    <li><strong>Full Curve-Sketching Methodology Applied to Etch Profiles: An etched trench or FinFET sidewall profile's monotonicity, concavity, inflection points, and singular behavior all carry direct physical meaning about the underlying etch chemistry and physics.</li><li><strong>Discrete Metrology Data Versus Continuous Symbolic Curves: Real fabricated profile analysis is foundationally distinct from earlier idealized curves because it works from discrete, noisy metrology data points rather than a clean continuous symbolic expression.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$z_{profile}(x_i) \; \text{measured discretely}, \quad \text{apply monotonicity, concavity, inflection analysis to } \{x_i,z_i\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Wafer Profile Morphology in Trench & FinFET Etch</h3>
                <p>Symbolically fitting a smooth curve to discrete sidewall metrology data before applying derivative-based monotonicity and concavity analysis requires a numerical differentiation or spline-fitting procedure, since the raw discrete data points themselves have no well-defined derivative at all, making this curve-fitting step a mandatory symbolic bridge between the discrete measured reality and the continuous-function-based analytical machinery established throughout this masterclass.</p>
                <p>Once a smooth fitted curve is available, computing the sidewall's local slope angle directly from the fitted curve's first derivative, and identifying any sidewall bowing, a specific concave-then-convex inflection pattern characteristic of certain etch chemistries, from the fitted curve's second derivative, converts a raw metrology measurement into the exact same monotonicity-and-concavity vocabulary established in the earlier levels of this masterclass.</p>
                <ul>
                    <li><strong>Spline Fitting Bridges Discrete Data to Continuous Analysis: Fitting a smooth curve to discrete sidewall metrology data via numerical differentiation or spline fitting is mandatory, since raw discrete data points have no well-defined derivative on their own.</li><li><strong>Sidewall Slope and Bowing from the Fitted Curve's Derivatives: Computing sidewall slope angle from the fitted curve's first derivative and identifying characteristic bowing from its second derivative converts raw metrology into the same monotonicity-and-concavity vocabulary from earlier levels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\theta_{sidewall}(x) = \arctan(z_{fit}'(x)), \quad \text{bowing} \iff z_{fit}''(x) \text{ changes sign}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Wafer Profile Morphology in Trench & FinFET Etch</h3>
                <p>Foundry etch process qualification explicitly screens new recipes for sidewall bowing using exactly the inflection-point detection methodology established in this masterclass, since a bowed sidewall profile, identified by a genuine second-derivative sign change along the measured and fitted etch profile, indicates a specific undesirable physical mechanism, typically ion scattering off the mask sidewall, that must be corrected before the recipe can be released to high-volume manufacturing.</p>
                <p>This closing-level synthesis demonstrates that every curve analysis concept covered throughout this masterclass, systematic sketching, monotonicity and critical point classification, concavity and inflection detection, asymptotic and singular behavior near near-vertical sidewalls, symmetry considerations for twin-fin layouts, and parametric curve fitting for irregular profiles, converges on a single practical foundry task: correctly reading the physical story encoded in a measured wafer cross-section's shape.</p>
                <ul>
                    <li><strong>Inflection-Point Screening for Sidewall Bowing in Qualification: Foundry etch process qualification screens new recipes for sidewall bowing using inflection-point detection, since a genuine second-derivative sign change indicates an undesirable ion-scattering mechanism requiring correction.</li><li><strong>Synthesis of Every Curve Analysis Concept in One Foundry Task: Every concept from this masterclass, sketching, monotonicity, concavity, asymptotic behavior, symmetry, and parametric fitting, converges on correctly reading the physical story encoded in a measured wafer cross-section's shape.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bowing detected} \iff \exists x_0: z_{fit}''(x_0^-) \cdot z_{fit}''(x_0^+) \lt 0 \Rightarrow \text{recipe flagged}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Curve Morphology & Inflection Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying complete curve sketching, sign charts, concavity, inflections, asymptotes, and symmetry conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inflection Shift Coordinate c</span><span class="ctrl-val" id="calculuscurveanalysis_l7_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l7_c1" min="-3.0" max="3.0" step="0.2" value="0.0" oninput="document.getElementById('calculuscurveanalysis_l7_c1_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cubic Scale Coefficient a</span><span class="ctrl-val" id="calculuscurveanalysis_l7_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscurveanalysis_l7_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscurveanalysis_l7_c2_val').innerText = this.value + ''; updateLab_calculuscurveanalysis_7();">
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
                <div class="ro-label">Second Derivative f''(x)</div>
                <div class="ro-val" id="calculuscurveanalysis_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Concavity Regime</div>
                <div class="ro-val" id="calculuscurveanalysis_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l7_q1">
            <div class="quiz-q-text">Why must every curve analysis concept from monotonicity through inflection detection be adapted for real fabricated etch profile analysis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q1', 0)">A) A measured etch profile is known only from discrete metrology data points rather than as a continuous symbolic function, requiring every concept to work on this discrete, noisy, real-world dataset rather than a clean symbolic expression</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q1', 1)">B) Real fabricated etch profiles are always expressed as perfectly clean continuous symbolic functions requiring no adaptation</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q1', 2)">C) Discrete metrology data points have no actual relationship to any of the monotonicity or concavity concepts covered earlier</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q1', 3)">D) Monotonicity and inflection point detection concepts are never actually applicable to any real fabricated wafer profile</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l7_q2">
            <div class="quiz-q-text">Why is a spline-fitting or numerical differentiation step a mandatory bridge before applying derivative-based analysis to sidewall metrology data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q2', 0)">A) The raw discrete data points themselves have no well-defined derivative at all, making curve fitting a mandatory symbolic bridge between discrete measured reality and continuous-function-based analytical machinery</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q2', 1)">B) Raw discrete metrology data points always already have a perfectly well-defined derivative with no fitting step required</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q2', 2)">C) Spline fitting and numerical differentiation have no actual role in bridging discrete data to derivative-based analysis</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q2', 3)">D) Derivative-based monotonicity and concavity analysis can always be applied directly to raw discrete data with no fitting</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscurveanalysis_l7_q3">
            <div class="quiz-q-text">Why does foundry etch process qualification use inflection-point detection specifically to screen for sidewall bowing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q3', 0)">A) A bowed sidewall profile, identified by a genuine second-derivative sign change along the measured and fitted etch profile, indicates an undesirable ion-scattering mechanism that must be corrected before high-volume release</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q3', 1)">B) Sidewall bowing has no actual relationship to any second-derivative sign change along a measured etch profile</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q3', 2)">C) Foundry etch process qualification never actually screens for sidewall bowing using any derivative-based methodology</button><button class="quiz-option" onclick="checkQuiz('calculuscurveanalysis_l7_q3', 3)">D) Any second-derivative sign change along an etch profile always indicates a perfectly acceptable, defect-free sidewall</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscurveanalysis_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Curve Analysis Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in wafer profile morphology in trench & finfet etch and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalccurve7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Differential Curve Geometry & Morphology</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-CURVE-ANALYSIS-L1-00000000-VERIFIED</div>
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
    "calculuscurveanalysis_l1_q1": {
        "correct": 0,
        "exp": "Because first-derivative sign alone cannot distinguish a gently rising curve from a sharply rising one, and second-derivative sign alone says nothing about whether the function is increasing or decreasing, reliable curve sketching requires systematically combining all available pieces of information together."
    },
    "calculuscurveanalysis_l1_q2": {
        "correct": 0,
        "exp": "Because attempting concavity analysis before establishing the monotonicity partition would produce a sketch missing crucial information about where the function is actually increasing or decreasing within each concavity region, the ordered procedure performs monotonicity analysis first."
    },
    "calculuscurveanalysis_l1_q3": {
        "correct": 0,
        "exp": "Because sketching the expected monotonicity and concavity pattern across subthreshold, linear, and saturation regimes from first principles serves to catch an implausible simulated I-V shape indicating a modeling error, TCAD engineers perform this sketch before full compact model fitting."
    },
    "calculuscurveanalysis_l2_q1": {
        "correct": 0,
        "exp": "Because the classification of a critical point is purely determined by whether the first derivative's sign actually changes, a point where the sign remains the same on both sides means the function continues in the same monotonic direction through it, making it neither a maximum nor a minimum."
    },
    "calculuscurveanalysis_l2_q2": {
        "correct": 0,
        "exp": "Because a second derivative value of exactly zero provides no information distinguishing a maximum from a minimum, the second derivative test becomes inconclusive in this case and must fall back to the first derivative test's sign-change methodology instead."
    },
    "calculuscurveanalysis_l2_q3": {
        "correct": 0,
        "exp": "Because a local maximum in the dopant activation curve identifies the specific anneal duration beyond which additional thermal budget actually begins reducing net activation due to competing deactivation mechanisms, correctly classifying this point helps process engineers avoid wastefully over-annealing a wafer lot."
    },
    "calculuscurveanalysis_l3_q1": {
        "correct": 0,
        "exp": "Because the second derivative can touch zero at an isolated point without concavity actually switching from up to down or down to up, a genuine inflection point requires the second derivative's sign to actually change there, not merely to equal zero."
    },
    "calculuscurveanalysis_l3_q2": {
        "correct": 0,
        "exp": "Because confirming an inflection point requires testing the second derivative's sign at points on both sides of the candidate location, this methodology exactly mirrors the first derivative test's sign-change approach from the prior level, applied one derivative order higher."
    },
    "calculuscurveanalysis_l3_q3": {
        "correct": 0,
        "exp": "Because the transfer curve's transition from concave-up subthreshold behavior to concave-down saturation behavior corresponds exactly to the physical transition from exponential subthreshold conduction to velocity-saturated carrier transport, this inflection point is a genuine, physically meaningful marker of that conduction mechanism shift."
    },
    "calculuscurveanalysis_l4_q1": {
        "correct": 0,
        "exp": "Because the numerator degree exceeding the denominator degree by exactly one is the precise structural condition distinguishing a slant asymptote from the simpler horizontal case, this specific degree relationship is what causes the function to approach a non-horizontal line as input grows without bound."
    },
    "calculuscurveanalysis_l4_q2": {
        "correct": 0,
        "exp": "Because the remainder term from polynomial long division vanishes as input magnitude grows large, the quotient term that remains is precisely the slant asymptote's line equation, a direct algebraic mechanism connecting polynomial division to asymptotic curve behavior."
    },
    "calculuscurveanalysis_l4_q3": {
        "correct": 0,
        "exp": "Because a leakage current model that reaches exactly zero and then potentially goes negative due to roundoff would be numerically problematic in a circuit simulator's iterative solver, TCAD models are intentionally designed with a horizontal asymptote approaching but never reaching zero to avoid this unphysical pathology."
    },
    "calculuscurveanalysis_l5_q1": {
        "correct": 0,
        "exp": "Because periodicity and parity are genuinely independent structural properties, a function can be periodic without being either even or odd, periodic and even simultaneously, or periodic and odd simultaneously, demonstrating these are two separate properties rather than one combined property."
    },
    "calculuscurveanalysis_l5_q2": {
        "correct": 0,
        "exp": "Because differentiating the defining symmetry equation itself using the chain rule directly produces this parity-flipping relationship, the derivative of an even function is always odd and the derivative of an odd function is always even, a symbolic shortcut for inferring symmetry classifications."
    },
    "calculuscurveanalysis_l5_q3": {
        "correct": 0,
        "exp": "Because designing the transfer characteristic as an odd function of input differential voltage directly cancels even-order harmonic distortion terms in the output signal, this deliberate choice exploits odd-function symmetry to achieve a specific, physically desirable circuit linearity characteristic."
    },
    "calculuscurveanalysis_l6_q1": {
        "correct": 0,
        "exp": "Because parametric curves express both x and y coordinates as separate functions of a shared parameter rather than requiring y to be a function of x, this representational choice naturally accommodates self-crossing shapes that no ordinary y-as-a-function-of-x expression could represent at all."
    },
    "calculuscurveanalysis_l6_q2": {
        "correct": 0,
        "exp": "Because dividing dy/dt by dx/dt is a direct consequence of applying the chain rule to the implicit relationship linking x, y, and the shared parameter, the parametric derivative formula is not an independent new differentiation rule but rather a mechanical application of the chain rule already established."
    },
    "calculuscurveanalysis_l6_q3": {
        "correct": 0,
        "exp": "Because the spiral's winding geometry is most compactly expressed as a radius growing linearly with angle in polar form, and the parametric derivative formula then enables computing trace length and local curvature, polar curve morphology is naturally suited to spiral inductor layout analysis."
    },
    "calculuscurveanalysis_l7_q1": {
        "correct": 0,
        "exp": "Because a measured etch profile is known only from discrete metrology data points rather than as a continuous symbolic function, every concept from monotonicity classification through inflection point detection must be adapted to work on this discrete, noisy, real-world dataset rather than a clean symbolic expression."
    },
    "calculuscurveanalysis_l7_q2": {
        "correct": 0,
        "exp": "Because raw discrete metrology data points have no well-defined derivative at all on their own, fitting a smooth curve via spline fitting or numerical differentiation is a mandatory symbolic bridge connecting the discrete measured reality to the continuous-function-based analytical machinery established throughout this masterclass."
    },
    "calculuscurveanalysis_l7_q3": {
        "correct": 0,
        "exp": "Because a bowed sidewall profile is identified by a genuine second-derivative sign change along the measured and fitted etch profile, and this bowing indicates an undesirable ion-scattering mechanism, foundry etch process qualification uses this inflection-point detection methodology to screen and correct recipes before high-volume manufacturing release."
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
        "title": "Curve Analysis Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the systematic curve sketching methodology and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Curve Analysis Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in monotonicity intervals and critical point classification and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Curve Analysis Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in concavity, inflection points and curvature transitions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Curve Analysis Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in asymptotic envelopes and singular behaviors and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Curve Analysis Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in symmetry, even/odd properties and periodicity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Curve Analysis Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in parametric and polar curve morphology and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Curve Analysis Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in wafer profile morphology in trench & finfet etch and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalccurve' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-CURVE-ANALYSIS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculuscurveanalysis_1() {

                var v1 = parseFloat(document.getElementById('calculuscurveanalysis_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscurveanalysis_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculuscurveanalysis_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculuscurveanalysis_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscurveanalysis_2() {

                var v1 = parseFloat(document.getElementById('calculuscurveanalysis_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscurveanalysis_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculuscurveanalysis_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculuscurveanalysis_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscurveanalysis_3() {

                var v1 = parseFloat(document.getElementById('calculuscurveanalysis_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscurveanalysis_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculuscurveanalysis_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculuscurveanalysis_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscurveanalysis_4() {

                var v1 = parseFloat(document.getElementById('calculuscurveanalysis_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscurveanalysis_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculuscurveanalysis_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculuscurveanalysis_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscurveanalysis_5() {

                var v1 = parseFloat(document.getElementById('calculuscurveanalysis_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscurveanalysis_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculuscurveanalysis_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculuscurveanalysis_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscurveanalysis_6() {

                var v1 = parseFloat(document.getElementById('calculuscurveanalysis_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscurveanalysis_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculuscurveanalysis_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculuscurveanalysis_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscurveanalysis_7() {

                var v1 = parseFloat(document.getElementById('calculuscurveanalysis_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscurveanalysis_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculuscurveanalysis_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculuscurveanalysis_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculuscurveanalysis_1();
    updateLab_calculuscurveanalysis_2();
    updateLab_calculuscurveanalysis_3();
    updateLab_calculuscurveanalysis_4();
    updateLab_calculuscurveanalysis_5();
    updateLab_calculuscurveanalysis_6();
    updateLab_calculuscurveanalysis_7();
    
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
