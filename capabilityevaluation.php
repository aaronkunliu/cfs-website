<?php
// CFS Capability evaluation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Capability evaluation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Capability evaluation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Testing whether an apparent improvement generalizes rather than merely optimizing for a particular benchmark.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/capabilityevaluation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Capability evaluation | CFS Masterclasses">
    <meta property="og:description" content="Testing whether an apparent improvement generalizes rather than merely optimizing for a particular benchmark.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/capabilityevaluation.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/capabilityevaluation.php" style="color: #76b900; font-weight: 700;">Capability evaluation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS RSI Masterclass • 7 Academic Tiers
    </div>
    <h1>Capability evaluation</h1>
    <p>Testing whether an apparent improvement generalizes rather than merely optimizing for a particular benchmark.</p>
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

<!-- LEVEL 1: BENCHMARK OVERFITTING & GOODHART'S LAW (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Benchmark Overfitting & Goodhart's Law (Tier 1)</div>
            <div class="level-subtitle">Analyzing metric gaming where an optimization metric ceases to be a good measure.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of Benchmark Overfitting & Goodhart's Law</h3>
                <p>Goodhart's Law states that once a measure becomes a target, optimization pressure degrades the measure's usefulness as an indicator, and benchmark overfitting is the specific manifestation of this law in machine learning evaluation, where repeated tuning against a fixed benchmark inflates reported scores without proportional real capability gains.</p>
                <p>Recognizing benchmark overfitting requires distinguishing genuine capability improvement from memorization or exploitation of benchmark-specific artifacts, since a model's leaderboard score can rise purely from fitting to quirks of a particular test set's construction rather than from any underlying capability advance.</p>
                <ul>
                    <li>Measure-Becomes-Target Degradation: Describing how optimization pressure degrades a measure's usefulness once it becomes a target.</li><li>Benchmark-Specific Manifestation: Representing the specific machine learning manifestation of Goodhart's Law.</li><li>Score-Capability Decoupling Risk: Recognizing reported scores can rise without proportional real capability gains.</li><li>Artifact-Exploitation Distinction: Distinguishing genuine improvement from exploitation of benchmark-specific artifacts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Goodhart: When a measure becomes a target, it ceases to be a good measure (benchmark overfitting foundational principle)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Benchmark Overfitting & Goodhart's Law</h3>
                <p>The algorithmic mechanics of benchmark overfitting involve a model's training or fine-tuning process implicitly or explicitly incorporating benchmark-specific signal, whether through direct data leakage, near-duplicate training examples, or iterative hyperparameter tuning guided by repeated benchmark evaluation.</p>
                <p>Implementing contamination detection means comparing a model's training corpus against benchmark test examples using n-gram overlap, embedding similarity, or exact-match search, flagging any suspicious overlap that could explain inflated benchmark performance through memorization rather than generalization.</p>
                <ul>
                    <li>Implicit-Explicit Signal Incorporation: Incorporating benchmark-specific signal implicitly or explicitly during training.</li><li>Multiple Contamination Pathways: Occurring through direct data leakage, near-duplicate examples, or iterative tuning.</li><li>N-Gram and Embedding Detection: Comparing training corpus against test examples using n-gram or embedding similarity.</li><li>Memorization-vs-Generalization Flagging: Flagging suspicious overlap that could explain performance through memorization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Contamination score} = \max_{x\in\text{train}} \text{sim}(x, x_{\text{test}}) \text{ (benchmark contamination detection via similarity)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Benchmark Overfitting & Goodhart's Law</h3>
                <p>Production evaluation pipelines must guard against benchmark overfitting failure modes by maintaining held-out, periodically refreshed test sets that a model's developers never directly access during training, preventing the iterative-tuning-against-benchmark cycle that silently drives Goodhart's Law degradation.</p>
                <p>Safety-critical AI evaluation practice treats any benchmark score improvement with appropriate skepticism until independently verified on a genuinely unseen distribution, since Goodhart's Law implies high scores on a heavily-targeted benchmark are a weak, potentially misleading signal of true capability.</p>
                <ul>
                    <li>Held-Out Refreshed Test Sets: Maintaining periodically refreshed test sets developers never directly access during training.</li><li>Iterative-Tuning Cycle Prevention: Preventing the iterative-tuning-against-benchmark cycle that drives Goodhart degradation.</li><li>Appropriate Skepticism Practice: Treating benchmark improvement with appropriate skepticism until independently verified.</li><li>Weak-Signal Recognition: Recognizing high scores on heavily-targeted benchmarks as a weak, potentially misleading signal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Production safeguard: held-out test set refresh rate} > \text{model retraining frequency (anti-Goodhart practice)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Generalization Gap & Benchmark Contamination Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying out-of-distribution evaluation, benchmark decontamination, and generalization auditing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contamination Leakage Rate (%)</span><span class="ctrl-val" id="capabilityevaluation_l1_c1_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l1_c1" min="0" max="50" step="1" value="5" oninput="document.getElementById('capabilityevaluation_l1_c1_val').innerText = this.value + '%'; updateLab_capabilityevaluation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Shift Severity</span><span class="ctrl-val" id="capabilityevaluation_l1_c2_val">4x</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l1_c2" min="1" max="10" step="1" value="4" oninput="document.getElementById('capabilityevaluation_l1_c2_val').innerText = this.value + 'x'; updateLab_capabilityevaluation_1();">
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
                <div class="ro-label">True Generalization Capability</div>
                <div class="ro-val" id="capabilityevaluation_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overfitting Risk Factor</div>
                <div class="ro-val" id="capabilityevaluation_l1_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l1_q1">
            <div class="quiz-q-text">In the context of Capability evaluation at Level 1, what is the primary architectural objective of Benchmark Overfitting & Goodhart's Law?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q1', 0)">A) Benchmark Overfitting & Goodhart's Law (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q1', 1)">B) Assuming Benchmark Overfitting & Goodhart's Law (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q1', 2)">C) Treating Benchmark Overfitting & Goodhart's Law (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Benchmark Overfitting & Goodhart's Law (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l1_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Benchmark Overfitting & Goodhart's Law in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q2', 0)">A) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q2', 1)">B) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l1_q3">
            <div class="quiz-q-text">How does Level 1 engineering in Capability evaluation balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Capability evaluation Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in benchmark overfitting & goodhart's law and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscapaeval1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: OUT-OF-DISTRIBUTION GENERALIZATION BENCHMARKING (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Out-of-Distribution Generalization Benchmarking (Tier 2)</div>
            <div class="level-subtitle">Evaluating models on unseen distributions and stress tests to measure true capability.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Out-of-Distribution Generalization Benchmarking</h3>
                <p>Out-of-distribution generalization benchmarking measures how well a model's performance on its training distribution transfers to genuinely novel inputs drawn from a different, unseen distribution, quantified directly by the gap between in-distribution and out-of-distribution performance.</p>
                <p>A small generalization gap indicates a model has learned transferable underlying patterns rather than distribution-specific shortcuts, while a large gap signals the model's apparent competence is fragile and heavily tied to superficial statistical regularities of its specific training distribution.</p>
                <ul>
                    <li>Distribution-Transfer Performance Measurement: Measuring how training-distribution performance transfers to unseen distributions.</li><li>Gap-Based Quantification: Quantifying this directly by the gap between in-distribution and out-of-distribution performance.</li><li>Transferable-Pattern Indication: Indicating learned transferable underlying patterns when the gap is small.</li><li>Fragile-Competence Signal: Signaling fragile, distribution-tied competence when the gap is large.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GenGap} = |\mathcal{R}_{\text{in-dist}}(\theta) - \mathcal{R}_{\text{out-dist}}(\theta)| \text{ (out-of-distribution generalization gap)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Out-of-Distribution Generalization Benchmarking</h3>
                <p>Implementing out-of-distribution benchmarking in practice means constructing evaluation sets that deliberately differ from the training distribution along specific, controlled axes, like a different domain, writing style, or problem structure, while holding other factors constant for a clean comparison.</p>
                <p>Computing the generalization gap algorithmically requires running the identical model checkpoint against both the in-distribution and out-of-distribution evaluation sets under matched evaluation conditions, then taking the absolute difference between the two resulting performance metrics.</p>
                <ul>
                    <li>Controlled-Axis Differentiation: Constructing evaluation sets that deliberately differ along specific, controlled axes.</li><li>Clean-Comparison Factor Holding: Holding other factors constant for a clean comparison between distributions.</li><li>Matched-Condition Dual Evaluation: Running the identical model against both evaluation sets under matched conditions.</li><li>Absolute-Difference Computation: Computing the gap by taking the absolute difference between the two performance metrics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{R}_{\text{out-dist}} = \mathbb{E}_{(x,y)\sim \mathcal{D}_{\text{novel}}}[\ell(f_\theta(x), y)] \text{ (out-of-distribution risk computation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Out-of-Distribution Generalization Benchmarking</h3>
                <p>Production deployment of out-of-distribution benchmarking requires continuous monitoring, since a model's real-world input distribution naturally drifts over time, meaning a generalization gap measured at deployment time can silently widen as the live traffic distribution diverges further from the original training data.</p>
                <p>Safety-critical systems that rely on an out-of-distribution robustness guarantee must establish a monitoring threshold that triggers model retraining or human review before the generalization gap grows large enough to produce unacceptably degraded real-world performance.</p>
                <ul>
                    <li>Continuous Drift Monitoring: Requiring continuous monitoring since real-world input distribution naturally drifts over time.</li><li>Silent Gap Widening Risk: Risking a silently widening generalization gap as live traffic diverges from training data.</li><li>Threshold-Triggered Review: Establishing a monitoring threshold triggering retraining or human review.</li><li>Unacceptable-Degradation Prevention: Preventing the gap from growing large enough to produce unacceptable real-world degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Monitor: } \text{GenGap}(t) > \tau_{\text{alert}} \implies \text{trigger retraining/review (production OOD safeguard)}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Generalization Gap & Benchmark Contamination Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying out-of-distribution evaluation, benchmark decontamination, and generalization auditing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contamination Leakage Rate (%)</span><span class="ctrl-val" id="capabilityevaluation_l2_c1_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l2_c1" min="0" max="50" step="1" value="5" oninput="document.getElementById('capabilityevaluation_l2_c1_val').innerText = this.value + '%'; updateLab_capabilityevaluation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Shift Severity</span><span class="ctrl-val" id="capabilityevaluation_l2_c2_val">4x</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l2_c2" min="1" max="10" step="1" value="4" oninput="document.getElementById('capabilityevaluation_l2_c2_val').innerText = this.value + 'x'; updateLab_capabilityevaluation_2();">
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
                <div class="ro-label">True Generalization Capability</div>
                <div class="ro-val" id="capabilityevaluation_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overfitting Risk Factor</div>
                <div class="ro-val" id="capabilityevaluation_l2_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l2_q1">
            <div class="quiz-q-text">In the context of Capability evaluation at Level 2, what is the primary architectural objective of Out-of-Distribution Generalization Benchmarking?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q1', 0)">A) Getting Out-of-Distribution Generalization Benchmarking (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q1', 1)">B) Deferring Out-of-Distribution Generalization Benchmarking (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q1', 2)">C) Assuming Out-of-Distribution Generalization Benchmarking (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q1', 3)">D) Skipping cross-functional review of Out-of-Distribution Generalization Benchmarking (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l2_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Out-of-Distribution Generalization Benchmarking in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q2', 0)">A) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q2', 1)">B) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l2_q3">
            <div class="quiz-q-text">How does Level 2 engineering in Capability evaluation balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q3', 0)">A) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q3', 1)">B) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Capability evaluation Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in out-of-distribution generalization benchmarking and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscapaeval2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: DYNAMIC CONTAMINATION-FREE SYNTHETIC BENCHMARKS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Dynamic Contamination-Free Synthetic Benchmarks (Tier 3)</div>
            <div class="level-subtitle">Generating ephemeral evaluation datasets at evaluation time to prevent training data leakage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of Dynamic Contamination-Free Synthetic Benchmarks</h3>
                <p>Dynamic contamination-free synthetic benchmarks generate fresh evaluation problems programmatically at test time, drawing from a parametrized problem generator rather than a fixed, static test set, eliminating the possibility of training-data contamination by construction.</p>
                <p>This dynamic generation approach addresses benchmark overfitting's root cause directly, since a model cannot memorize or overfit to test examples that are generated anew for each evaluation run and therefore never existed in any training corpus beforehand.</p>
                <ul>
                    <li>Programmatic Fresh-Problem Generation: Generating fresh evaluation problems programmatically at test time.</li><li>Parametrized Generator Basis: Drawing from a parametrized problem generator rather than a fixed, static test set.</li><li>Contamination Elimination by Construction: Eliminating training-data contamination possibility by construction.</li><li>Root-Cause Overfitting Address: Addressing benchmark overfitting's root cause since examples never existed beforehand.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{D}_{\text{test}}(t) \sim \mathcal{G}_{\text{seed}}(t) \text{ (dynamically generated test distribution, fresh per evaluation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Dynamic Contamination-Free Synthetic Benchmarks</h3>
                <p>Implementing a dynamic synthetic benchmark generator means designing a parametrized problem template along with a randomization scheme that varies surface-level details, numeric values, and problem structure while preserving the underlying difficulty and skill being tested.</p>
                <p>Verifying a synthetic benchmark generator produces genuinely fresh, non-contaminated problems means confirming the generated problem instances have measurably low similarity to any publicly available training corpus, re-checking this property periodically as new training corpora emerge.</p>
                <ul>
                    <li>Parametrized Template Design: Designing a parametrized problem template with a randomization scheme for variation.</li><li>Difficulty-Preserving Randomization: Varying surface details while preserving underlying difficulty and tested skill.</li><li>Low-Similarity Verification: Confirming generated instances have measurably low similarity to public training corpora.</li><li>Periodic Re-Checking: Re-checking this freshness property periodically as new training corpora emerge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{sim}(\mathcal{D}_{\text{test}}(t), \text{Corpus}_{\text{train}}) < \epsilon_{\text{contamination}} \text{ (synthetic benchmark freshness verification)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Dynamic Contamination-Free Synthetic Benchmarks</h3>
                <p>Production deployment of dynamic synthetic benchmarks requires maintaining the problem generator itself as a carefully version-controlled, access-restricted asset, since leaking the generator's source code or parameters would effectively leak the entire benchmark's future test distribution.</p>
                <p>Safety-critical capability evaluation programs that rely on dynamic benchmarks for ongoing model certification must periodically audit the generator for unintended biases or difficulty drift, ensuring the dynamically generated problems remain a fair, consistent measure of capability over time.</p>
                <ul>
                    <li>Generator Access Restriction: Maintaining the problem generator as a carefully version-controlled, access-restricted asset.</li><li>Leak-Prevention Criticality: Preventing generator leaks that would effectively leak the entire future test distribution.</li><li>Periodic Bias Auditing: Periodically auditing the generator for unintended biases or difficulty drift.</li><li>Fair-Consistent-Measure Maintenance: Ensuring generated problems remain a fair, consistent capability measure over time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Generator integrity: access-restricted, version-controlled, periodically audited for bias/drift (production safeguard)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Generalization Gap & Benchmark Contamination Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying out-of-distribution evaluation, benchmark decontamination, and generalization auditing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contamination Leakage Rate (%)</span><span class="ctrl-val" id="capabilityevaluation_l3_c1_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l3_c1" min="0" max="50" step="1" value="5" oninput="document.getElementById('capabilityevaluation_l3_c1_val').innerText = this.value + '%'; updateLab_capabilityevaluation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Shift Severity</span><span class="ctrl-val" id="capabilityevaluation_l3_c2_val">4x</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l3_c2" min="1" max="10" step="1" value="4" oninput="document.getElementById('capabilityevaluation_l3_c2_val').innerText = this.value + 'x'; updateLab_capabilityevaluation_3();">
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
                <div class="ro-label">True Generalization Capability</div>
                <div class="ro-val" id="capabilityevaluation_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overfitting Risk Factor</div>
                <div class="ro-val" id="capabilityevaluation_l3_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l3_q1">
            <div class="quiz-q-text">In the context of Capability evaluation at Level 3, what is the primary architectural objective of Dynamic Contamination-Free Synthetic Benchmarks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q1', 0)">A) Dynamic Contamination-Free Synthetic Benchmarks (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q1', 1)">B) Qualifying Dynamic Contamination-Free Synthetic Benchmarks (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q1', 2)">C) Treating a marginal pass on Dynamic Contamination-Free Synthetic Benchmarks (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q1', 3)">D) Assuming Dynamic Contamination-Free Synthetic Benchmarks (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l3_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Dynamic Contamination-Free Synthetic Benchmarks in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l3_q3">
            <div class="quiz-q-text">How does Level 3 engineering in Capability evaluation balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Capability evaluation Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in dynamic contamination-free synthetic benchmarks and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscapaeval3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: MULTI-TURN INTERACTIVE CAPABILITY PROBING (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Multi-Turn Interactive Capability Probing (Tier 4)</div>
            <div class="level-subtitle">Evaluating complex multi-step reasoning through dynamic multi-turn dialogue challenges.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Multi-Turn Interactive Capability Probing</h3>
                <p>Multi-turn interactive capability probing evaluates a model across an extended sequence of exchanges rather than a single isolated question, measuring capabilities like context retention, error correction, and adaptive strategy adjustment that single-turn benchmarks cannot capture at all.</p>
                <p>The interactive score aggregates performance across every turn in a conversation, typically weighting later turns to reflect the model's ability to build coherently on earlier context rather than treating each turn as an independent, memoryless evaluation event.</p>
                <ul>
                    <li>Extended-Sequence Evaluation: Evaluating a model across an extended sequence of exchanges rather than a single question.</li><li>Multi-Turn-Specific Capability Measurement: Measuring context retention, error correction, and adaptive adjustment capabilities.</li><li>Single-Turn Capture Failure: Capturing capabilities that single-turn benchmarks cannot capture at all.</li><li>Turn-Weighted Aggregation: Aggregating performance across turns, typically weighting later turns for coherent context-building.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Score}_{\text{interactive}} = \sum_{t=1}^T w_t \cdot \text{Perf}(t) \text{ (multi-turn interactive capability score, turn-weighted)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Multi-Turn Interactive Capability Probing</h3>
                <p>Implementing multi-turn interactive probing means designing conversation scenarios with deliberately embedded dependencies, like information revealed only in an earlier turn that must be correctly recalled and applied several turns later, testing genuine contextual integration rather than isolated response quality.</p>
                <p>Scoring a multi-turn interaction algorithmically requires evaluating each turn's response not just for standalone correctness but for consistency with everything established in prior turns, penalizing contradictions or forgotten context even when an individual turn's response would otherwise seem reasonable.</p>
                <ul>
                    <li>Embedded-Dependency Scenario Design: Designing scenarios with deliberately embedded dependencies across turns.</li><li>Delayed-Recall Testing: Testing information revealed early that must be recalled and applied several turns later.</li><li>Contextual-Integration Focus: Testing genuine contextual integration rather than isolated response quality.</li><li>Consistency-Penalizing Scoring: Penalizing contradictions or forgotten context even when individual turns seem reasonable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Perf}(t) = \text{Correctness}(t) \times \text{Consistency}(t, \text{history}_{<t}) \text{ (multi-turn scoring with context consistency)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Multi-Turn Interactive Capability Probing</h3>
                <p>Production deployment of interactive capability evaluation requires test scenarios covering realistic failure patterns observed in deployed conversational systems, like gradual context drift over many turns or a user correction the model fails to properly incorporate into subsequent responses.</p>
                <p>Safety-critical multi-turn systems must be evaluated specifically for failure modes that only emerge over extended interaction, since a model performing flawlessly on short, isolated exchanges can still exhibit concerning degradation or inconsistency once a conversation extends beyond a handful of turns.</p>
                <ul>
                    <li>Realistic-Failure-Pattern Coverage: Covering realistic failure patterns observed in deployed conversational systems.</li><li>Context-Drift and Correction Scenarios: Testing gradual context drift and failure to incorporate user corrections.</li><li>Extended-Interaction-Specific Failure Modes: Evaluating failure modes that only emerge over extended interaction.</li><li>Short-Exchange Blind Spot: Recognizing flawless short-exchange performance can mask extended-conversation degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Production test: } \text{Perf}(t) \text{ monitored for degradation as } t \to T_{\text{max}} \text{ (long-conversation failure detection)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Generalization Gap & Benchmark Contamination Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying out-of-distribution evaluation, benchmark decontamination, and generalization auditing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contamination Leakage Rate (%)</span><span class="ctrl-val" id="capabilityevaluation_l4_c1_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l4_c1" min="0" max="50" step="1" value="5" oninput="document.getElementById('capabilityevaluation_l4_c1_val').innerText = this.value + '%'; updateLab_capabilityevaluation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Shift Severity</span><span class="ctrl-val" id="capabilityevaluation_l4_c2_val">4x</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l4_c2" min="1" max="10" step="1" value="4" oninput="document.getElementById('capabilityevaluation_l4_c2_val').innerText = this.value + 'x'; updateLab_capabilityevaluation_4();">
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
                <div class="ro-label">True Generalization Capability</div>
                <div class="ro-val" id="capabilityevaluation_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overfitting Risk Factor</div>
                <div class="ro-val" id="capabilityevaluation_l4_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l4_q1">
            <div class="quiz-q-text">In the context of Capability evaluation at Level 4, what is the primary architectural objective of Multi-Turn Interactive Capability Probing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q1', 0)">A) The core engineering purpose of Multi-Turn Interactive Capability Probing (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q1', 1)">B) Setting design margin for Multi-Turn Interactive Capability Probing (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q1', 2)">C) Assuming the physical limit governing Multi-Turn Interactive Capability Probing (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q1', 3)">D) Treating Multi-Turn Interactive Capability Probing (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l4_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Multi-Turn Interactive Capability Probing in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q2', 0)">A) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q2', 1)">B) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l4_q3">
            <div class="quiz-q-text">How does Level 4 engineering in Capability evaluation balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Capability evaluation Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in multi-turn interactive capability probing and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscapaeval4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: ROBUSTNESS, PERTURBATION & ADVERSARIAL PROBING (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Robustness, Perturbation & Adversarial Probing (Tier 5)</div>
            <div class="level-subtitle">Testing model invariance under typographic errors, paraphrasing, and semantic transformations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Robustness, Perturbation & Adversarial Probing</h3>
                <p>Robustness evaluation measures a model's worst-case performance under adversarial or naturally-occurring input perturbations, quantified as the minimum performance achieved across every perturbation within some bounded perturbation set, rather than average-case performance on unperturbed inputs.</p>
                <p>Perturbation and adversarial probing deliberately searches for inputs that expose a model's weaknesses, since average-case benchmark performance can mask serious vulnerabilities that only manifest under specific, adversarially-chosen or naturally-occurring input variations.</p>
                <ul>
                    <li>Worst-Case Performance Measurement: Measuring worst-case performance under adversarial or natural input perturbations.</li><li>Bounded-Set Minimum Quantification: Quantifying as the minimum performance across every perturbation within a bounded set.</li><li>Deliberate Weakness-Exposing Search: Deliberately searching for inputs that expose a model's weaknesses.</li><li>Masked-Vulnerability Risk: Recognizing average-case performance can mask vulnerabilities under specific input variations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Robustness} = \min_{\delta \in \Delta} \text{Perf}(f_\theta(x+\delta)) \text{ (worst-case robustness under bounded perturbation set)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Robustness, Perturbation & Adversarial Probing</h3>
                <p>Implementing adversarial probing means constructing a search procedure, whether gradient-based, genetic-algorithm-based, or manually crafted, that actively seeks the perturbation within the bounded set most likely to degrade model performance, rather than sampling perturbations randomly.</p>
                <p>Computing a robustness score algorithmically requires running this adversarial search procedure to find a near-worst-case perturbation, evaluating the model's performance under that specific perturbation, and reporting this worst-case-approximating value rather than an easily-gamed average over random perturbations.</p>
                <ul>
                    <li>Active Search-Procedure Construction: Constructing a search procedure that actively seeks degrading perturbations.</li><li>Multiple Search-Method Options: Using gradient-based, genetic-algorithm-based, or manually crafted search methods.</li><li>Near-Worst-Case Finding: Finding a near-worst-case perturbation through this active search procedure.</li><li>Worst-Case-Approximating Reporting: Reporting this worst-case-approximating value rather than an easily-gamed random average.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\delta^* = \arg\min_{\delta \in \Delta} \text{Perf}(f_\theta(x+\delta)) \text{ (adversarial search for near-worst-case perturbation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Robustness, Perturbation & Adversarial Probing</h3>
                <p>Production robustness monitoring requires ongoing adversarial red-teaming against a deployed model, since new perturbation strategies and attack vectors continue to be discovered after deployment, meaning a robustness guarantee established at launch time can erode as novel attacks emerge.</p>
                <p>Safety-critical deployed systems must treat robustness evaluation as a continuous process rather than a one-time certification, allocating ongoing resources to adversarial probing specifically because the space of possible perturbations a determined adversary might discover is effectively unbounded.</p>
                <ul>
                    <li>Ongoing Red-Teaming Requirement: Requiring ongoing adversarial red-teaming against a deployed model.</li><li>Post-Deployment Attack Discovery: Recognizing new perturbation strategies continue to be discovered after deployment.</li><li>Launch-Time Guarantee Erosion: Risking erosion of a launch-time robustness guarantee as novel attacks emerge.</li><li>Continuous-Process Treatment: Treating robustness evaluation as a continuous process rather than one-time certification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Robustness}(t) \text{ monitored continuously; } \Delta_{\text{known attacks}}(t) \text{ grows, requiring ongoing red-teaming}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Generalization Gap & Benchmark Contamination Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying out-of-distribution evaluation, benchmark decontamination, and generalization auditing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contamination Leakage Rate (%)</span><span class="ctrl-val" id="capabilityevaluation_l5_c1_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l5_c1" min="0" max="50" step="1" value="5" oninput="document.getElementById('capabilityevaluation_l5_c1_val').innerText = this.value + '%'; updateLab_capabilityevaluation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Shift Severity</span><span class="ctrl-val" id="capabilityevaluation_l5_c2_val">4x</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l5_c2" min="1" max="10" step="1" value="4" oninput="document.getElementById('capabilityevaluation_l5_c2_val').innerText = this.value + 'x'; updateLab_capabilityevaluation_5();">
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
                <div class="ro-label">True Generalization Capability</div>
                <div class="ro-val" id="capabilityevaluation_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overfitting Risk Factor</div>
                <div class="ro-val" id="capabilityevaluation_l5_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l5_q1">
            <div class="quiz-q-text">In the context of Capability evaluation at Level 5, what is the primary architectural objective of Robustness, Perturbation & Adversarial Probing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q1', 0)">A) Robustness, Perturbation & Adversarial Probing (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q1', 1)">B) Characterizing Robustness, Perturbation & Adversarial Probing (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q1', 2)">C) Assuming Robustness, Perturbation & Adversarial Probing (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q1', 3)">D) Validating Robustness, Perturbation & Adversarial Probing (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l5_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Robustness, Perturbation & Adversarial Probing in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q2', 0)">A) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q2', 1)">B) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l5_q3">
            <div class="quiz-q-text">How does Level 5 engineering in Capability evaluation balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Capability evaluation Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in robustness, perturbation & adversarial probing and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscapaeval5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: LONG-HORIZON PLANNING & REAL-WORLD SANDBOXES (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Long-Horizon Planning & Real-World Sandboxes (Tier 6)</div>
            <div class="level-subtitle">Benchmarking agents on real-world multi-hour software engineering and system tasks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Long-Horizon Planning & Real-World Sandboxes</h3>
                <p>Long-horizon planning evaluation measures a model's ability to decompose and execute extended, multi-step tasks within real-world sandbox environments, with success rate computed as the fraction of complete task trajectories that reach a correctly-verified final goal state.</p>
                <p>Real-world sandboxes provide a controlled but genuinely realistic environment, like a simulated operating system or web browser, where a model's planning and execution capability can be evaluated against the full complexity of actual tool use rather than a simplified, artificial task abstraction.</p>
                <ul>
                    <li>Multi-Step Decomposition Measurement: Measuring ability to decompose and execute extended, multi-step tasks.</li><li>Trajectory-Fraction Success Computation: Computing success rate as the fraction of trajectories reaching a verified goal state.</li><li>Controlled-Realistic Environment Provision: Providing a controlled but genuinely realistic sandbox environment.</li><li>Full-Complexity Tool-Use Evaluation: Evaluating against the full complexity of actual tool use, not simplified abstraction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SuccessRate}_{\text{horizon}} = \frac{1}{N}\sum_{i=1}^N \mathbb{1}[\text{Trajectory}_i \text{ reaches verified goal}] \text{ (long-horizon task success rate)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Long-Horizon Planning & Real-World Sandboxes</h3>
                <p>Implementing a long-horizon planning sandbox means constructing a realistic environment with genuine state persistence across many sequential actions, verifiable goal conditions, and a sufficiently rich action space that a model must engage in genuine multi-step reasoning rather than a single lucky action.</p>
                <p>Scoring a long-horizon task algorithmically requires automated verification of the final environment state against the specified goal condition, since manual verification of every trajectory doesn't scale to the volume of evaluation runs long-horizon benchmarking typically requires.</p>
                <ul>
                    <li>Realistic-State-Persistence Construction: Constructing an environment with genuine state persistence across sequential actions.</li><li>Verifiable-Goal Rich-Action-Space Design: Requiring verifiable goal conditions and a sufficiently rich action space.</li><li>Genuine-Reasoning Requirement: Requiring genuine multi-step reasoning rather than a single lucky action.</li><li>Automated-Verification Scalability: Requiring automated goal verification since manual verification doesn't scale.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GoalCheck}(\text{state}_{\text{final}}) \in \{0,1\} \text{ (automated verification of long-horizon sandbox task completion)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Long-Horizon Planning & Real-World Sandboxes</h3>
                <p>Production evaluation of long-horizon planning capability requires sandboxes that mirror real deployment environments closely enough that sandbox success genuinely predicts real-world task success, since a sandbox that's too simplified or artificial can produce misleadingly optimistic capability estimates.</p>
                <p>Safety-critical long-horizon deployment requires evaluating not just task success rate but also the safety of intermediate actions taken along the way, since a model that reaches the correct final goal through a dangerous or policy-violating intermediate action represents a genuine deployment risk despite its nominal task success.</p>
                <ul>
                    <li>Deployment-Mirroring Sandbox Fidelity: Requiring sandboxes that mirror real deployment environments closely.</li><li>Success-Prediction Validity: Ensuring sandbox success genuinely predicts real-world task success.</li><li>Misleading-Optimism Risk: Risking misleadingly optimistic estimates from an overly simplified sandbox.</li><li>Intermediate-Action Safety Evaluation: Evaluating the safety of intermediate actions, not just final task success.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Safety}_{\text{trajectory}} = \min_t \text{SafetyScore}(\text{action}_t) \text{ (intermediate-action safety alongside final task success)}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Generalization Gap & Benchmark Contamination Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying out-of-distribution evaluation, benchmark decontamination, and generalization auditing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contamination Leakage Rate (%)</span><span class="ctrl-val" id="capabilityevaluation_l6_c1_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l6_c1" min="0" max="50" step="1" value="5" oninput="document.getElementById('capabilityevaluation_l6_c1_val').innerText = this.value + '%'; updateLab_capabilityevaluation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Shift Severity</span><span class="ctrl-val" id="capabilityevaluation_l6_c2_val">4x</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l6_c2" min="1" max="10" step="1" value="4" oninput="document.getElementById('capabilityevaluation_l6_c2_val').innerText = this.value + 'x'; updateLab_capabilityevaluation_6();">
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
                <div class="ro-label">True Generalization Capability</div>
                <div class="ro-val" id="capabilityevaluation_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overfitting Risk Factor</div>
                <div class="ro-val" id="capabilityevaluation_l6_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l6_q1">
            <div class="quiz-q-text">In the context of Capability evaluation at Level 6, what is the primary architectural objective of Long-Horizon Planning & Real-World Sandboxes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q1', 0)">A) Mastering Long-Horizon Planning & Real-World Sandboxes (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q1', 1)">B) Relying exclusively on post-failure analysis of Long-Horizon Planning & Real-World Sandboxes (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q1', 2)">C) Assuming Long-Horizon Planning & Real-World Sandboxes (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q1', 3)">D) Treating edge-of-envelope behavior in Long-Horizon Planning & Real-World Sandboxes (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l6_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Long-Horizon Planning & Real-World Sandboxes in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q2', 0)">A) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q2', 1)">B) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l6_q3">
            <div class="quiz-q-text">How does Level 6 engineering in Capability evaluation balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q3', 0)">A) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q3', 1)">B) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Capability evaluation Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in long-horizon planning & real-world sandboxes and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscapaeval6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTOMATED GENERAL INTELLIGENCE VERIFICATION STANDARDS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Automated General Intelligence Verification Standards (Tier 7)</div>
            <div class="level-subtitle">Standardized frameworks evaluating broad human-level cognitive capabilities.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Automated General Intelligence Verification Standards</h3>
                <p>Automated general intelligence verification standards draw together benchmark overfitting safeguards, out-of-distribution generalization, dynamic contamination-free benchmarks, multi-turn probing, robustness testing, and long-horizon sandbox evaluation all at once, applying this entire course's evaluation toolkit to the capstone problem of rigorously verifying general intelligence claims.</p>
                <p>The AGI score aggregates performance across a weighted portfolio of diverse task categories, each task weighted by its importance and difficulty, producing a single composite metric intended to resist the Goodhart's Law gaming that a narrower, single-benchmark score would be vulnerable to.</p>
                <ul>
                    <li>Full-Toolkit Capstone Integration: Drawing together every evaluation concept from the course for the capstone problem.</li><li>AGI-Verification Capstone Application: Applying the entire toolkit to rigorously verifying general intelligence claims.</li><li>Weighted-Portfolio Aggregation: Aggregating performance across a weighted portfolio of diverse task categories.</li><li>Goodhart-Resistant Composite Design: Designing a composite metric intended to resist single-benchmark Goodhart gaming.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AGIScore} = \int_{\text{Tasks}} w(\tau) \cdot \text{Perf}(\tau) \,d\tau \text{ (composite AGI verification score across weighted task portfolio)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Automated General Intelligence Verification Standards</h3>
                <p>Quantitatively computing an AGI verification score for a specific model means evaluating that model across the full weighted task portfolio, incorporating contamination-free dynamic benchmarks, multi-turn probing, adversarial robustness testing, and long-horizon sandbox trials, then aggregating according to the portfolio's specified task weights.</p>
                <p>Verifying an AGI verification standard itself is sound means confirming the task portfolio's weighting scheme reflects genuine capability importance rather than arbitrary convenience, and that no single task or narrow task cluster dominates the composite score enough to reintroduce Goodhart's Law vulnerability.</p>
                <ul>
                    <li>Full-Portfolio Evaluation Computation: Evaluating a model across the full weighted task portfolio for the AGI score.</li><li>Multi-Technique Incorporation: Incorporating dynamic benchmarks, multi-turn probing, robustness testing, and sandbox trials.</li><li>Weighting-Scheme Soundness Verification: Confirming the weighting scheme reflects genuine capability importance.</li><li>Dominance-Vulnerability Check: Checking no single task dominates enough to reintroduce Goodhart's Law vulnerability.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AGIScore} = \sum_i w_i \cdot \left[\alpha \cdot \text{OOD}_i + \beta \cdot \text{Robust}_i + \gamma \cdot \text{Horizon}_i\right] \text{ (decomposed AGI score computation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Automated General Intelligence Verification Standards</h3>
                <p>Production deployment of automated general intelligence verification standards requires these standards to be continuously maintained and updated as new capability claims and new failure modes emerge, since a verification standard that doesn't evolve becomes itself vulnerable to the exact Goodhart's Law dynamics this entire course began by examining.</p>
                <p>This final capstone module closes the capability evaluation course's entire arc: from benchmark overfitting and Goodhart's Law in Tier 1 through certifying a rigorous, Goodhart-resistant automated general intelligence verification standard here, capability evaluation methodology becomes load-bearing infrastructure for trustworthy AI capability claims.</p>
                <ul>
                    <li>Continuous Maintenance Requirement: Requiring continuous maintenance and updates as new capability claims emerge.</li><li>Self-Vulnerability Risk: Risking the standard itself becoming vulnerable to the Goodhart dynamics examined from the start.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's Goodhart's Law to this AGI verification standard certification.</li><li>Trustworthy-Claims Infrastructure: Becoming load-bearing infrastructure for trustworthy AI capability claims.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified standard} \iff \text{AGIScore evolves with capability landscape, resisting Goodhart's Law across model generations}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Generalization Gap & Benchmark Contamination Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying out-of-distribution evaluation, benchmark decontamination, and generalization auditing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contamination Leakage Rate (%)</span><span class="ctrl-val" id="capabilityevaluation_l7_c1_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l7_c1" min="0" max="50" step="1" value="5" oninput="document.getElementById('capabilityevaluation_l7_c1_val').innerText = this.value + '%'; updateLab_capabilityevaluation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Shift Severity</span><span class="ctrl-val" id="capabilityevaluation_l7_c2_val">4x</span></div>
                    <input type="range" class="ctrl-slider" id="capabilityevaluation_l7_c2" min="1" max="10" step="1" value="4" oninput="document.getElementById('capabilityevaluation_l7_c2_val').innerText = this.value + 'x'; updateLab_capabilityevaluation_7();">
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
                <div class="ro-label">True Generalization Capability</div>
                <div class="ro-val" id="capabilityevaluation_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overfitting Risk Factor</div>
                <div class="ro-val" id="capabilityevaluation_l7_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l7_q1">
            <div class="quiz-q-text">In the context of Capability evaluation at Level 7, what is the primary architectural objective of Automated General Intelligence Verification Standards?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q1', 0)">A) At the frontier of Automated General Intelligence Verification Standards (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q1', 1)">B) Assuming the current spec for Automated General Intelligence Verification Standards (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q1', 2)">C) Treating Automated General Intelligence Verification Standards (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q1', 3)">D) Deferring next-generation Automated General Intelligence Verification Standards (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l7_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Automated General Intelligence Verification Standards in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q2', 0)">A) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q2', 1)">B) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-capabilityevaluation_l7_q3">
            <div class="quiz-q-text">How does Level 7 engineering in Capability evaluation balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q3', 0)">A) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q3', 1)">B) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('capabilityevaluation_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-capabilityevaluation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Capability evaluation Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in automated general intelligence verification standards and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscapaeval7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Capability Benchmarking & Generalization Verification</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CAPAEVAL-L1-00000000-VERIFIED</div>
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
    "capabilityevaluation_l1_q1": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l1_q2": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l1_q3": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l2_q1": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l2_q2": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l2_q3": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l3_q1": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l3_q2": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l3_q3": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l4_q1": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l4_q2": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l4_q3": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l5_q1": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l5_q2": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l5_q3": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l6_q1": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l6_q2": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l6_q3": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l7_q1": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l7_q2": {
        "correct": 0,
        "exp": ""
    },
    "capabilityevaluation_l7_q3": {
        "correct": 0,
        "exp": ""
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
        "title": "Capability evaluation Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in benchmark overfitting & goodhart's law and verified recursive self-improvement simulation performance."
    },
    "2": {
        "title": "Capability evaluation Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in out-of-distribution generalization benchmarking and verified recursive self-improvement simulation performance."
    },
    "3": {
        "title": "Capability evaluation Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in dynamic contamination-free synthetic benchmarks and verified recursive self-improvement simulation performance."
    },
    "4": {
        "title": "Capability evaluation Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in multi-turn interactive capability probing and verified recursive self-improvement simulation performance."
    },
    "5": {
        "title": "Capability evaluation Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in robustness, perturbation & adversarial probing and verified recursive self-improvement simulation performance."
    },
    "6": {
        "title": "Capability evaluation Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in long-horizon planning & real-world sandboxes and verified recursive self-improvement simulation performance."
    },
    "7": {
        "title": "Capability evaluation Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in automated general intelligence verification standards and verified recursive self-improvement simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscapaeval' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CAPAEVAL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_capabilityevaluation_1() {

                var v1 = parseFloat(document.getElementById('capabilityevaluation_l1_c1').value);
                var v2 = parseFloat(document.getElementById('capabilityevaluation_l1_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (1 * 0.9)).toFixed(1);
                document.getElementById('capabilityevaluation_l1_r1').innerText = score + ' Units (Level 1)';
                document.getElementById('capabilityevaluation_l1_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_capabilityevaluation_2() {

                var v1 = parseFloat(document.getElementById('capabilityevaluation_l2_c1').value);
                var v2 = parseFloat(document.getElementById('capabilityevaluation_l2_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (2 * 0.9)).toFixed(1);
                document.getElementById('capabilityevaluation_l2_r1').innerText = score + ' Units (Level 2)';
                document.getElementById('capabilityevaluation_l2_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_capabilityevaluation_3() {

                var v1 = parseFloat(document.getElementById('capabilityevaluation_l3_c1').value);
                var v2 = parseFloat(document.getElementById('capabilityevaluation_l3_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (3 * 0.9)).toFixed(1);
                document.getElementById('capabilityevaluation_l3_r1').innerText = score + ' Units (Level 3)';
                document.getElementById('capabilityevaluation_l3_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_capabilityevaluation_4() {

                var v1 = parseFloat(document.getElementById('capabilityevaluation_l4_c1').value);
                var v2 = parseFloat(document.getElementById('capabilityevaluation_l4_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (4 * 0.9)).toFixed(1);
                document.getElementById('capabilityevaluation_l4_r1').innerText = score + ' Units (Level 4)';
                document.getElementById('capabilityevaluation_l4_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_capabilityevaluation_5() {

                var v1 = parseFloat(document.getElementById('capabilityevaluation_l5_c1').value);
                var v2 = parseFloat(document.getElementById('capabilityevaluation_l5_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (5 * 0.9)).toFixed(1);
                document.getElementById('capabilityevaluation_l5_r1').innerText = score + ' Units (Level 5)';
                document.getElementById('capabilityevaluation_l5_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_capabilityevaluation_6() {

                var v1 = parseFloat(document.getElementById('capabilityevaluation_l6_c1').value);
                var v2 = parseFloat(document.getElementById('capabilityevaluation_l6_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (6 * 0.9)).toFixed(1);
                document.getElementById('capabilityevaluation_l6_r1').innerText = score + ' Units (Level 6)';
                document.getElementById('capabilityevaluation_l6_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_capabilityevaluation_7() {

                var v1 = parseFloat(document.getElementById('capabilityevaluation_l7_c1').value);
                var v2 = parseFloat(document.getElementById('capabilityevaluation_l7_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (7 * 0.9)).toFixed(1);
                document.getElementById('capabilityevaluation_l7_r1').innerText = score + ' Units (Level 7)';
                document.getElementById('capabilityevaluation_l7_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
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
    updateLab_capabilityevaluation_1();
    updateLab_capabilityevaluation_2();
    updateLab_capabilityevaluation_3();
    updateLab_capabilityevaluation_4();
    updateLab_capabilityevaluation_5();
    updateLab_capabilityevaluation_6();
    updateLab_capabilityevaluation_7();
    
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
