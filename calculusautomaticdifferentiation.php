<?php
// CFS Automatic Differentiation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automatic Differentiation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automatic Differentiation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Automatic differentiation calculates exact derivatives by systematically applying the chain rule to computer operations. It differs from symbolic differentiation and finite differences.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusautomaticdifferentiation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automatic Differentiation | CFS Masterclasses">
    <meta property="og:description" content="Automatic differentiation calculates exact derivatives by systematically applying the chain rule to computer operations. It differs from symbolic differentiation and finite differences.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusautomaticdifferentiation.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusautomaticdifferentiation.php" style="color: #76b900; font-weight: 700;">Automatic Differentiation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Forward & Reverse Mode AD, Backprop
    </div>
    <h1>Automatic Differentiation</h1>
    <p>Automatic differentiation calculates exact derivatives by systematically applying the chain rule to computer operations. It differs from symbolic differentiation and finite differences.</p>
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

<!-- LEVEL 1: THE TRIAD: SYMBOLIC, NUMERICAL AND AUTOMATIC DIFFERENTIATION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Triad: Symbolic, Numerical and Automatic Differentiation (Tier 1)</div>
            <div class="level-subtitle">Comparing algebraic expression explosion, finite-difference roundoff error, and exact machine-precision AD.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Triad: Symbolic, Numerical and Automatic Differentiation</h3>
                <p>Symbolic differentiation manipulates mathematical expressions as formal symbols to produce an exact closed-form derivative expression, numerical differentiation approximates a derivative by evaluating the function at nearby points and computing a finite difference, and automatic differentiation computes exact derivative values by systematically applying the chain rule through a program's actual sequence of elementary operations.</p>
                <p>These three approaches are not interchangeable alternatives for the same underlying computation, since symbolic differentiation can produce expressions that grow explosively in size for complex functions, numerical differentiation introduces truncation and floating-point error that automatic differentiation avoids, and automatic differentiation uniquely computes exact derivative values without ever constructing a symbolic expression at all.</p>
                <ul>
                    <li><strong>Three Distinct Computational Approaches:</strong> Symbolic manipulation, numerical approximation via finite differences, and automatic differentiation via chain rule through actual program operations, each a fundamentally different mechanism.</li><li><strong>Non-Interchangeable Tradeoffs:</strong> Symbolic expressions can grow explosively, numerical differentiation introduces truncation and floating-point error, while automatic differentiation computes exact values without ever forming a symbolic expression.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NumericalDeriv} \approx \frac{f(x+h)-f(x)}{h}, \quad \text{AD computes exact value, no } h \text{ or truncation error}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Triad: Symbolic, Numerical and Automatic Differentiation</h3>
                <p>Automatic differentiation decomposes any computable function into a sequence of elementary operations, each with a known, simple derivative rule, then mechanically combines these elementary derivatives through the chain rule to produce the derivative of the composite function, without ever requiring the overall function to have a known closed-form symbolic derivative.</p>
                <p>This decomposition into elementary operations means automatic differentiation applies identically well to functions containing control flow such as loops and conditionals, a function class symbolic differentiation struggles with directly, since automatic differentiation simply traces whichever specific sequence of elementary operations the program actually executes for a given input, rather than needing to symbolically represent every possible execution path in advance.</p>
                <ul>
                    <li><strong>Elementary-Operation Decomposition:</strong> Any computable function decomposes into elementary operations with known simple derivatives, mechanically combined via chain rule without needing an overall closed-form symbolic derivative.</li><li><strong>Native Control-Flow Compatibility:</strong> AD traces whichever specific operation sequence a program actually executes for a given input, handling loops and conditionals naturally, unlike symbolic differentiation which struggles to represent every possible execution path.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}f(g(x)) = f'(g(x)) \cdot g'(x), \quad \text{applied mechanically to the actual traced operation sequence}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Triad: Symbolic, Numerical and Automatic Differentiation</h3>
                <p>Semiconductor process simulators historically relied on numerical differentiation, perturbing a single process parameter slightly and re-running the full simulation to estimate sensitivity, an approach requiring a separate complete simulation run for every parameter whose sensitivity is needed.</p>
                <p>Automatic differentiation applied to a differentiable process simulator computes sensitivity to every parameter simultaneously in roughly the cost of one additional backward pass, a dramatic efficiency improvement over the numerical finite-difference approach's requirement for one full additional simulation per parameter, making comprehensive sensitivity analysis across many process parameters computationally practical where it previously was not.</p>
                <ul>
                    <li><strong>Legacy Finite-Difference Sensitivity Analysis:</strong> Traditional process simulators perturb one parameter at a time and re-run the full simulation, requiring a separate complete run for every parameter whose sensitivity is needed.</li><li><strong>AD-Enabled Simultaneous Sensitivity:</strong> A differentiable simulator with AD computes sensitivity to every parameter simultaneously in roughly one backward pass, dramatically more efficient than one full simulation run per parameter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{finite-difference}} = N_{\text{params}} \times \text{Cost}_{\text{full simulation}}, \quad \text{Cost}_{\text{AD}} \approx \text{Cost}_{\text{one backward pass}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Computational Graph & Autodiff Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying forward mode, reverse mode autodiff, computational graphs, vector-Jacobian products, and adjoints conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_1</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l1_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l1_c1" min="-3.0" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusautomaticdifferentiation_l1_c1_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_2</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l1_c2_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l1_c2" min="-3.0" max="3.0" step="0.1" value="0.5" oninput="document.getElementById('calculusautomaticdifferentiation_l1_c2_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_1();">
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
                <div class="ro-label">Graph Output y = f(x)</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reverse Adjoint dy/dx_1</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l1_q1">
            <div class="quiz-q-text">Why are symbolic, numerical, and automatic differentiation not interchangeable alternatives for the same underlying computation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q1', 0)">A) Symbolic expressions can grow explosively in size, numerical differentiation introduces truncation and floating-point error, and AD computes exact values without ever forming a symbolic expression</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q1', 1)">B) All three approaches always produce exactly identical computational cost and accuracy for any function</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q1', 2)">C) Numerical differentiation always produces exact derivative values with zero truncation or floating-point error</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q1', 3)">D) Symbolic differentiation never actually produces expressions that grow in size for any function complexity</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l1_q2">
            <div class="quiz-q-text">Why does automatic differentiation handle functions containing loops and conditionals more naturally than symbolic differentiation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q2', 0)">A) AD simply traces whichever specific sequence of elementary operations the program actually executes for a given input, rather than needing to represent every possible execution path symbolically in advance</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q2', 1)">B) Symbolic differentiation always handles loops and conditionals exactly as naturally as automatic differentiation does</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q2', 2)">C) Automatic differentiation cannot actually process any function containing control flow structures like loops</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q2', 3)">D) Control flow structures have no relationship to why symbolic differentiation struggles with certain function types</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l1_q3">
            <div class="quiz-q-text">Why does AD applied to a differentiable process simulator offer a dramatic efficiency improvement over traditional finite-difference sensitivity analysis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q3', 0)">A) AD computes sensitivity to every parameter simultaneously in roughly one backward pass, versus finite differences requiring one full additional simulation run per parameter</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q3', 1)">B) Finite-difference sensitivity analysis always requires fewer total simulation runs than AD-based sensitivity computation</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q3', 2)">C) AD-based sensitivity analysis always requires exactly the same number of simulation runs as finite-difference methods</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l1_q3', 3)">D) The number of process parameters being analyzed has no relationship to the relative efficiency of AD versus finite differences</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automatic Differentiation Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the triad: symbolic, numerical and automatic differentiation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcautod1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: FORWARD MODE AD AND DUAL NUMBERS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Forward Mode AD and Dual Numbers (Tier 2)</div>
            <div class="level-subtitle">Propagating primal values and tangents simultaneously using the algebra of dual numbers a + b epsilon where epsilon^2 = 0.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Forward Mode AD and Dual Numbers</h3>
                <p>Forward mode automatic differentiation propagates both a function's value and its derivative together through the computation, starting from the input and moving forward, using dual numbers, a number system extending real numbers with an infinitesimal component that automatically tracks the derivative alongside the ordinary value at every computational step.</p>
                <p>This forward propagation computes the derivative with respect to one specific input direction per pass, meaning obtaining the full gradient with respect to many inputs requires one forward pass per input, a cost structure that becomes expensive precisely when the number of inputs is large, the opposite cost profile from reverse mode's efficiency characteristics.</p>
                <ul>
                    <li><strong>Dual-Number Value-Derivative Propagation:</strong> Dual numbers extend reals with an infinitesimal component that automatically tracks the derivative alongside the ordinary value at every forward computational step.</li><li><strong>Per-Input-Direction Cost Structure:</strong> Forward mode computes derivative with respect to one input direction per pass, requiring one pass per input, becoming expensive precisely when input count is large, opposite reverse mode's cost profile.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x = a + b\epsilon, \quad \epsilon^2 = 0, \quad f(x) = f(a) + f'(a)b\epsilon \quad \text{(dual number propagation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Forward Mode AD and Dual Numbers</h3>
                <p>Implementing forward mode AD requires overloading every elementary arithmetic operation, addition, multiplication, and elementary functions like sine or exponential, to correctly propagate the dual number's derivative component according to that specific operation's derivative rule, since a naive implementation treating dual numbers as ordinary numbers would silently compute incorrect derivatives.</p>
                <p>This operator overloading approach means forward mode AD implementations must maintain a complete, correctly-implemented derivative rule for every elementary operation the target programming language or numerical library supports, a maintenance burden that grows with the breadth of operations the differentiable program needs to use, making operation coverage a genuine implementation constraint rather than a solved, finite problem.</p>
                <ul>
                    <li><strong>Operator-Overloading Requirement:</strong> Every elementary operation must be overloaded to correctly propagate the dual number's derivative component per its specific derivative rule, or derivatives are silently computed incorrectly.</li><li><strong>Operation-Coverage Maintenance Burden:</strong> Implementations must maintain correct derivative rules for every elementary operation supported, a maintenance burden growing with the breadth of operations the differentiable program actually uses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$(a_1 + b_1\epsilon)(a_2+b_2\epsilon) = a_1a_2 + (a_1b_2+a_2b_1)\epsilon \quad \text{(product rule via dual number multiplication)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Forward Mode AD and Dual Numbers</h3>
                <p>Forward mode AD applies naturally to semiconductor device physics simulations computing sensitivity with respect to a small number of key process parameters, such as a single implant dose value, where the per-input-direction cost structure forward mode presents is not a limitation since the actual number of sensitivity directions needed is genuinely small.</p>
                <p>A TCAD engineer computing how device threshold voltage responds to a specific single process knob can apply forward mode AD directly through the simulator's existing numerical code with dual-number-overloaded arithmetic, obtaining the exact sensitivity in roughly the same computational cost as the original simulation itself, without needing to restructure the simulator for the more complex reverse-mode traceback that would be unnecessary for this single-parameter sensitivity case.</p>
                <ul>
                    <li><strong>Natural Fit for Few-Parameter Sensitivity:</strong> Forward mode's per-input-direction cost is not a limitation when the actual number of sensitivity directions needed, like a single implant dose, is genuinely small.</li><li><strong>Direct Application Without Simulator Restructuring:</strong> Dual-number-overloaded arithmetic through existing simulator code obtains exact single-parameter sensitivity at roughly original simulation cost, without needing reverse-mode's more complex traceback infrastructure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial V_t}{\partial (\text{implant dose})} \text{ via forward-mode AD, cost} \approx \text{Cost}_{\text{original simulation}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Computational Graph & Autodiff Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying forward mode, reverse mode autodiff, computational graphs, vector-Jacobian products, and adjoints conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_1</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l2_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l2_c1" min="-3.0" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusautomaticdifferentiation_l2_c1_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_2</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l2_c2_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l2_c2" min="-3.0" max="3.0" step="0.1" value="0.5" oninput="document.getElementById('calculusautomaticdifferentiation_l2_c2_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_2();">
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
                <div class="ro-label">Graph Output y = f(x)</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reverse Adjoint dy/dx_1</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l2_q1">
            <div class="quiz-q-text">Why does forward mode AD's cost structure become expensive precisely when the number of inputs is large?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q1', 0)">A) Forward mode computes the derivative with respect to one specific input direction per pass, requiring one forward pass per input to obtain the full gradient</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q1', 1)">B) Forward mode always computes the gradient with respect to every input simultaneously in a single pass regardless of input count</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q1', 2)">C) The number of inputs has no relationship to how many forward passes are needed in forward mode AD</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q1', 3)">D) Forward mode AD's cost is always completely independent of how many input directions must be differentiated</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l2_q2">
            <div class="quiz-q-text">Why must forward mode AD implementations maintain a correctly-implemented derivative rule for every elementary operation the target language or library supports?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q2', 0)">A) A naive implementation treating dual numbers as ordinary numbers would silently compute incorrect derivatives for operations lacking a correct overload</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q2', 1)">B) Operator overloading for dual numbers is always automatically correct with no implementation effort required</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q2', 2)">C) Dual number arithmetic never actually requires any special handling beyond ordinary number arithmetic</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q2', 3)">D) Missing or incorrect derivative rules for specific operations never actually affect the resulting computed derivatives</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l2_q3">
            <div class="quiz-q-text">Why is forward mode AD well-suited to computing TCAD device sensitivity with respect to a single implant dose parameter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q3', 0)">A) Forward mode's per-input-direction cost structure is not a limitation when the actual number of sensitivity directions needed is genuinely small</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q3', 1)">B) Forward mode AD is always less efficient than reverse mode regardless of how many sensitivity directions are actually needed</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q3', 2)">C) A single implant dose parameter always requires reverse mode's full tape-retention infrastructure to compute sensitivity</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l2_q3', 3)">D) The number of sensitivity directions needed has no bearing on which differentiation mode is more appropriate to use</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automatic Differentiation Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in forward mode ad and dual numbers and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcautod2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: REVERSE MODE AD AND ADJOINT TRACEBACK (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Reverse Mode AD and Adjoint Traceback (Tier 3)</div>
            <div class="level-subtitle">The two-pass algorithm: forward pass recording values, backward pass accumulating adjoint sensitivities.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Reverse Mode AD and Adjoint Traceback</h3>
                <p>Reverse mode automatic differentiation first executes the computation forward, recording every elementary operation performed, then traces backward through this recorded sequence applying the chain rule in reverse, propagating adjoint values, the accumulated partial derivatives of the final output with respect to each intermediate quantity.</p>
                <p>This two-phase structure, forward recording followed by backward traceback, computes the gradient with respect to all inputs in a single backward pass regardless of how many inputs exist, the opposite cost structure from forward mode, making reverse mode the preferred approach specifically when the number of inputs vastly exceeds the number of outputs, the structure neural network training and most sensitivity analysis problems present.</p>
                <ul>
                    <li><strong>Two-Phase Forward-Record-Then-Backward-Trace Structure:</strong> Reverse mode first records every operation during a forward pass, then traces backward applying the chain rule to propagate adjoint values.</li><li><strong>All-Inputs-in-One-Pass Cost Structure:</strong> Reverse mode computes the gradient with respect to all inputs in a single backward pass regardless of input count, the opposite of forward mode, favoring problems with many inputs and few outputs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\bar{x}_i = \sum_{j: x_i \to x_j} \bar{x}_j \cdot \frac{\partial x_j}{\partial x_i} \quad \text{(adjoint accumulation during backward traceback)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Reverse Mode AD and Adjoint Traceback</h3>
                <p>Implementing reverse mode AD requires constructing and retaining a computational graph, or equivalently a recorded tape of operations, during the forward pass, since the backward traceback phase needs access to this recorded structure, along with any intermediate values the backward derivative rules require, to correctly propagate adjoints.</p>
                <p>This retention requirement directly drives reverse mode's memory cost, which scales with the number of intermediate operations recorded during the forward pass, a cost forward mode does not incur since forward mode never needs to retroactively traceback through a recorded history, making the memory-versus-input-count tradeoff between forward and reverse mode a direct consequence of their fundamentally different computational structures.</p>
                <ul>
                    <li><strong>Tape Retention Requirement:</strong> The backward traceback phase needs access to the recorded forward-pass operation structure and intermediate values, requiring the computational graph or tape to be retained in memory.</li><li><strong>Memory Cost Scaling With Operation Count:</strong> Reverse mode's memory cost scales with the number of forward-pass operations recorded, a cost forward mode avoids since it never needs retroactive traceback through recorded history.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MemoryCost}_{\text{reverse}} = O(\text{number of operations in forward pass}), \quad \text{MemoryCost}_{\text{forward}} = O(1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Reverse Mode AD and Adjoint Traceback</h3>
                <p>Reverse mode AD applied to automotive process recipe optimization computes sensitivity of a single final device yield metric with respect to every one of potentially hundreds of individual process recipe parameters in a single backward pass, a dramatic efficiency advantage over forward mode when the number of recipe parameters genuinely is large.</p>
                <p>Implementing this reverse-mode recipe sensitivity analysis requires the underlying process simulator to retain the full operation tape across its entire simulated process flow, a memory requirement that scales with simulation complexity and can become substantial for simulating a complete multi-step automotive fabrication sequence, making memory management a genuine engineering constraint for reverse-mode TCAD sensitivity analysis at full-flow scale.</p>
                <ul>
                    <li><strong>Single-Backward-Pass Many-Parameter Sensitivity:</strong> Reverse mode computes yield sensitivity to hundreds of recipe parameters in one backward pass, a dramatic advantage over forward mode when parameter count is genuinely large.</li><li><strong>Full-Flow Tape Memory Constraint:</strong> The simulator must retain the full operation tape across the entire simulated process flow, a memory requirement scaling with simulation complexity and becoming substantial for complete multi-step fabrication sequences.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial \text{Yield}}{\partial \theta_i} \ \forall i \in \{1,\ldots,\text{hundreds}\} \text{ in one backward pass, bounded by full-flow tape memory}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Computational Graph & Autodiff Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying forward mode, reverse mode autodiff, computational graphs, vector-Jacobian products, and adjoints conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_1</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l3_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l3_c1" min="-3.0" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusautomaticdifferentiation_l3_c1_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_2</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l3_c2_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l3_c2" min="-3.0" max="3.0" step="0.1" value="0.5" oninput="document.getElementById('calculusautomaticdifferentiation_l3_c2_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_3();">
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
                <div class="ro-label">Graph Output y = f(x)</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reverse Adjoint dy/dx_1</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l3_q1">
            <div class="quiz-q-text">Why does reverse mode AD compute the gradient with respect to all inputs in a single backward pass regardless of how many inputs exist?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q1', 0)">A) Reverse mode first records the forward computation, then traces backward propagating adjoint values through the chain rule, a structure that naturally accumulates sensitivity to every input in one traceback</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q1', 1)">B) Reverse mode requires a separate backward pass for each individual input parameter, just like forward mode requires separate forward passes</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q1', 2)">C) The number of inputs in a computation always directly determines how many backward passes reverse mode AD requires</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q1', 3)">D) Reverse mode AD and forward mode AD always have exactly identical per-input cost structures with no distinction</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l3_q2">
            <div class="quiz-q-text">Why does reverse mode AD's memory cost scale with the number of operations recorded during the forward pass?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q2', 0)">A) The backward traceback phase needs access to the recorded forward-pass operation structure and intermediate values to correctly propagate adjoints</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q2', 1)">B) Reverse mode AD never actually needs to retain any information from the forward pass to perform its backward traceback</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q2', 2)">C) Memory cost in reverse mode AD is always completely independent of how many operations occurred during the forward pass</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q2', 3)">D) Forward mode AD requires exactly the same memory retention as reverse mode AD for any given computation</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l3_q3">
            <div class="quiz-q-text">Why does reverse mode AD's full-flow tape memory requirement become a genuine engineering constraint for automotive recipe sensitivity analysis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q3', 0)">A) The simulator must retain the full operation tape across the entire simulated multi-step fabrication sequence, a memory requirement that scales with simulation complexity</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q3', 1)">B) Reverse mode AD never actually requires retaining any operation tape for a multi-step simulated process flow</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q3', 2)">C) Memory requirements for reverse-mode sensitivity analysis always remain constant regardless of simulation flow complexity</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l3_q3', 3)">D) Multi-step fabrication sequence complexity has no relationship to the memory needed for reverse-mode sensitivity analysis</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automatic Differentiation Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in reverse mode ad and adjoint traceback and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcautod3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: VECTOR-JACOBIAN PRODUCTS (VJPS) AND JACOBIAN-VECTOR PRODUCTS (JVPS) (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Vector-Jacobian Products (VJPs) and Jacobian-Vector Products (JVPs) (Tier 4)</div>
            <div class="level-subtitle">Computing full gradient vectors in a single backward pass regardless of parameter dimension.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Vector-Jacobian Products (VJPs) and Jacobian-Vector Products (JVPs)</h3>
                <p>A vector-Jacobian product computes the product of a row vector with a function's Jacobian matrix, the fundamental operation reverse mode AD performs at each backward step, while a Jacobian-vector product computes the product of the Jacobian with a column vector, the fundamental operation forward mode AD performs at each forward step.</p>
                <p>Both operations specifically avoid ever forming the full Jacobian matrix explicitly, computing only the needed vector-matrix product directly, a critical efficiency property since the full Jacobian for a function mapping between high-dimensional spaces can be prohibitively large to materialize even when the specific vector-product result actually needed is comparatively small.</p>
                <ul>
                    <li><strong>Dual Fundamental Operations:</strong> VJP (row-vector times Jacobian) is reverse mode's fundamental backward-step operation; JVP (Jacobian times column vector) is forward mode's fundamental forward-step operation.</li><li><strong>Full-Jacobian-Avoidance Efficiency:</strong> Both operations compute only the needed vector-matrix product directly without ever materializing the full Jacobian, critical since the full Jacobian can be prohibitively large even when the needed result is small.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VJP}: v^T J, \quad \text{JVP}: Jv, \quad \text{neither requires forming } J \text{ explicitly}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Vector-Jacobian Products (VJPs) and Jacobian-Vector Products (JVPs)</h3>
                <p>Computing a full Jacobian matrix when genuinely needed, rather than just a single vector product, can be accomplished by repeatedly applying VJP with each standard basis vector to extract one row at a time, or repeatedly applying JVP with each standard basis vector to extract one column at a time, with the choice between these two approaches depending on whether the Jacobian's row count or column count is smaller.</p>
                <p>This basis-vector extraction technique reveals why VJP and JVP are the more fundamental primitives from which full Jacobian computation, when actually required, can be constructed, rather than full Jacobian computation being the primitive from which VJP and JVP are derived, an inversion of the naive assumption that computing individual vector products should logically follow from first having the full matrix.</p>
                <ul>
                    <li><strong>Basis-Vector Row/Column Extraction:</strong> Full Jacobian extraction, when needed, repeatedly applies VJP or JVP with standard basis vectors to extract rows or columns, choosing based on whichever dimension is smaller.</li><li><strong>VJP/JVP as the More Fundamental Primitives:</strong> VJP and JVP are the fundamental operations from which full Jacobian computation is constructed when needed, inverting the naive assumption that vector products should derive from an already-formed matrix.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J_{i,:} = e_i^T J \text{ (via VJP)}, \quad J_{:,j} = J e_j \text{ (via JVP)}, \quad \text{full } J \text{ built from these primitives if needed}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Vector-Jacobian Products (VJPs) and Jacobian-Vector Products (JVPs)</h3>
                <p>A semiconductor simulator mapping many process parameters to a single yield scalar presents a Jacobian with many columns and one row, making a single VJP call sufficient to extract the complete sensitivity vector in one operation, exactly the scenario reverse mode's single-backward-pass efficiency targets.</p>
                <p>A different semiconductor application, simulating how a single process parameter affects many individual device electrical measurements across a test structure, presents the opposite Jacobian shape with one column and many rows, making JVP and forward mode the more efficient choice instead, illustrating that engineers must match the differentiation mode to the actual input-output dimensionality of their specific simulation problem rather than defaulting to one mode universally.</p>
                <ul>
                    <li><strong>Many-Parameters-to-One-Yield Favors VJP:</strong> A many-columns, one-row Jacobian (many parameters, one yield scalar) makes a single VJP call sufficient to extract the complete sensitivity vector, exactly reverse mode's target scenario.</li><li><strong>One-Parameter-to-Many-Measurements Favors JVP:</strong> The opposite Jacobian shape (one column, many rows) makes JVP and forward mode more efficient, illustrating that mode choice must match actual problem dimensionality, not a universal default.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Shape}(J) = (\text{outputs} \times \text{inputs}), \quad \text{VJP efficient if outputs} \ll \text{inputs}, \quad \text{JVP efficient if inputs} \ll \text{outputs}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Computational Graph & Autodiff Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying forward mode, reverse mode autodiff, computational graphs, vector-Jacobian products, and adjoints conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_1</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l4_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l4_c1" min="-3.0" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusautomaticdifferentiation_l4_c1_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_2</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l4_c2_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l4_c2" min="-3.0" max="3.0" step="0.1" value="0.5" oninput="document.getElementById('calculusautomaticdifferentiation_l4_c2_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_4();">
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
                <div class="ro-label">Graph Output y = f(x)</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reverse Adjoint dy/dx_1</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l4_q1">
            <div class="quiz-q-text">Why do both VJP and JVP specifically avoid ever forming the full Jacobian matrix explicitly?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q1', 0)">A) The full Jacobian for a function mapping between high-dimensional spaces can be prohibitively large to materialize even when the needed vector-product result is comparatively small</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q1', 1)">B) VJP and JVP always require forming the full Jacobian matrix as a necessary first computational step</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q1', 2)">C) The full Jacobian matrix is always small and easy to materialize regardless of the function's input and output dimensionality</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q1', 3)">D) Avoiding full Jacobian formation provides no actual computational efficiency benefit for high-dimensional functions</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l4_q2">
            <div class="quiz-q-text">Why are VJP and JVP considered the more fundamental primitives from which full Jacobian computation is constructed, rather than the reverse?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q2', 0)">A) Full Jacobian extraction, when needed, repeatedly applies VJP or JVP with standard basis vectors to extract rows or columns</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q2', 1)">B) Full Jacobian computation is always the fundamental primitive from which VJP and JVP are derived as special cases</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q2', 2)">C) VJP and JVP can never actually be used to construct or extract a full Jacobian matrix under any circumstance</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q2', 3)">D) Basis vectors have no relationship to how VJP or JVP can be used to extract individual Jacobian rows or columns</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l4_q3">
            <div class="quiz-q-text">Why would a semiconductor simulator mapping many process parameters to a single yield scalar favor VJP over JVP?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q3', 0)">A) A many-columns, one-row Jacobian makes a single VJP call sufficient to extract the complete sensitivity vector in one operation</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q3', 1)">B) JVP always provides more efficient sensitivity computation than VJP for a many-parameters-to-one-output mapping</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q3', 2)">C) The shape of the Jacobian matrix has no bearing on whether VJP or JVP is the more efficient choice</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l4_q3', 3)">D) A single VJP call can never extract a complete sensitivity vector regardless of the Jacobian's shape</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automatic Differentiation Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in vector-jacobian products (vjps) and jacobian-vector products (jvps) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcautod4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HIGHER-ORDER AUTODIFF AND HESSIAN-VECTOR PRODUCTS (HVPS) (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Higher-Order Autodiff and Hessian-Vector Products (HVPs) (Tier 5)</div>
            <div class="level-subtitle">Efficiently computing curvature along search directions without materializing full n x n Hessian matrices.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Higher-Order Autodiff and Hessian-Vector Products (HVPs)</h3>
                <p>Higher-order automatic differentiation computes derivatives of derivatives, such as the Hessian matrix of second partial derivatives, by applying automatic differentiation recursively, differentiating through the computational graph that itself represents a first-derivative computation.</p>
                <p>A Hessian-vector product specifically computes the Hessian's action on a given vector without ever forming the full Hessian matrix, accomplished by first computing a VJP to obtain the gradient, then applying a second differentiation pass, typically forward mode, to that gradient computation itself, a double-differentiation technique sometimes called the double-backward or forward-over-reverse approach.</p>
                <ul>
                    <li><strong>Recursive Differentiation for Second-Order Quantities:</strong> Higher-order AD computes derivatives of derivatives, like the Hessian, by applying AD recursively through the computational graph representing a first-derivative computation.</li><li><strong>HVP via Double-Differentiation Without Full Hessian:</strong> HVP computes the Hessian's action on a vector by first computing a VJP for the gradient, then applying a second differentiation pass to that gradient computation, avoiding ever forming the full Hessian.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Hv = \nabla_\theta\left(\nabla_\theta L(\theta) \cdot v\right) \quad \text{(forward-over-reverse: differentiate the gradient-vector dot product)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Higher-Order Autodiff and Hessian-Vector Products (HVPs)</h3>
                <p>Implementing higher-order AD correctly requires the underlying differentiation framework to itself support being differentiated through, meaning the gradient computation produced by a first differentiation pass must remain a valid, differentiable computational graph rather than collapsing into a final numerical value that cannot be differentiated through a second time.</p>
                <p>This nested-differentiability requirement is a genuine implementation constraint distinct from first-order automatic differentiation, since a framework optimized purely for computing first-order gradients efficiently, perhaps by discarding intermediate graph structure immediately after use, would be structurally incapable of supporting the second differentiation pass higher-order autodiff requires without additional architectural support.</p>
                <ul>
                    <li><strong>Differentiable-Through-Differentiation Requirement:</strong> The gradient computation from a first differentiation pass must remain a valid, differentiable computational graph, not collapse into a final numerical value incapable of further differentiation.</li><li><strong>Genuine Implementation Constraint Beyond First-Order AD:</strong> A framework optimized purely for first-order gradients that discards intermediate graph structure immediately would be structurally incapable of supporting higher-order autodiff without additional architectural support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla_\theta L(\theta) \text{ must remain a differentiable graph node}, \text{ not collapse to a leaf value, for HVP to be computable}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Higher-Order Autodiff and Hessian-Vector Products (HVPs)</h3>
                <p>Semiconductor yield model training applying sharpness-aware optimization techniques requires Hessian-vector products to approximate the local curvature around a candidate parameter configuration, identifying whether that configuration represents a robust, flat solution likely to generalize well across realistic process variation or a sharp solution vulnerable to small process drift.</p>
                <p>This HVP-based curvature estimation for automotive yield model robustness directly reuses the same higher-order autodiff infrastructure developed for general machine learning sharpness-aware training, illustrating how the underlying differentiation technology transfers directly between the general machine learning context and the automotive semiconductor yield prediction application without requiring a fundamentally different implementation.</p>
                <ul>
                    <li><strong>Curvature Estimation for Yield Model Robustness:</strong> HVPs approximate local curvature around a candidate parameter configuration, distinguishing a flat solution robust to process variation from a sharp, drift-vulnerable one.</li><li><strong>Direct Infrastructure Transfer Across Domains:</strong> The same higher-order autodiff infrastructure from general ML sharpness-aware training applies directly to automotive yield model robustness, without needing a fundamentally different implementation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sharpness}(\theta_{\text{yield model}}) \propto v^T H v \text{ via HVP}, \quad \text{same infrastructure as general ML sharpness-aware training}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Computational Graph & Autodiff Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying forward mode, reverse mode autodiff, computational graphs, vector-Jacobian products, and adjoints conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_1</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l5_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l5_c1" min="-3.0" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusautomaticdifferentiation_l5_c1_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_2</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l5_c2_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l5_c2" min="-3.0" max="3.0" step="0.1" value="0.5" oninput="document.getElementById('calculusautomaticdifferentiation_l5_c2_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_5();">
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
                <div class="ro-label">Graph Output y = f(x)</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reverse Adjoint dy/dx_1</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l5_q1">
            <div class="quiz-q-text">Why does a Hessian-vector product avoid ever forming the full Hessian matrix explicitly?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q1', 0)">A) HVP computes the Hessian's action on a vector by first computing a VJP for the gradient, then applying a second differentiation pass to that gradient computation</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q1', 1)">B) Hessian-vector products always require forming the full Hessian matrix as a mandatory intermediate computational step</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q1', 2)">C) The full Hessian matrix is always small and cheap to compute regardless of the number of model parameters involved</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q1', 3)">D) HVP computation has no relationship to how the gradient itself was originally computed via a first differentiation pass</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l5_q2">
            <div class="quiz-q-text">Why must a differentiation framework supporting higher-order autodiff keep the first-pass gradient computation as a differentiable graph rather than collapsing it to a final value?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q2', 0)">A) A framework that discards intermediate graph structure immediately after use would be structurally incapable of supporting the second differentiation pass higher-order autodiff requires</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q2', 1)">B) Collapsing the gradient computation into a final numerical value always still allows a second differentiation pass to proceed normally</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q2', 2)">C) Higher-order autodiff never actually requires the first-pass gradient to remain in any differentiable form</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q2', 3)">D) A framework optimized purely for first-order gradients is always equally capable of supporting higher-order autodiff</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l5_q3">
            <div class="quiz-q-text">Why does HVP-based curvature estimation for automotive yield model robustness directly reuse general machine learning sharpness-aware training infrastructure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q3', 0)">A) The underlying differentiation technology transfers directly between the general machine learning context and the automotive semiconductor yield prediction application without requiring a fundamentally different implementation</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q3', 1)">B) Automotive yield model curvature estimation always requires an entirely separate, fundamentally different differentiation infrastructure from general ML</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q3', 2)">C) HVP computation techniques developed for general machine learning never actually apply to any semiconductor application</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l5_q3', 3)">D) Sharpness-aware training infrastructure has no relationship to how curvature is estimated for yield model robustness</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automatic Differentiation Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in higher-order autodiff and hessian-vector products (hvps) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcautod5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DIFFERENTIABLE PROGRAMMING AND PHYSICS-INFORMED NEURAL NETWORKS (PINNS) (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Differentiable Programming and Physics-Informed Neural Networks (PINNs) (Tier 6)</div>
            <div class="level-subtitle">Embedding differential equations directly into loss functions through automated operator gradients.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Differentiable Programming and Physics-Informed Neural Networks (PINNs)</h3>
                <p>Differentiable programming treats an entire program, not just a neural network, as a differentiable function whose parameters can be optimized via gradient-based methods, extending automatic differentiation's reach beyond traditional neural network layers to encompass arbitrary differentiable computational logic.</p>
                <p>Physics-informed neural networks specifically exploit this broader differentiable programming capability by incorporating the residual of a governing differential equation directly into the training loss function, using automatic differentiation to compute the derivatives the differential equation requires directly from the neural network's own output, training the network to satisfy known physics constraints alongside fitting any available data.</p>
                <ul>
                    <li><strong>Differentiable Programming Beyond Neural Layers:</strong> Treats an entire program as a differentiable, gradient-optimizable function, extending AD's reach beyond traditional neural network layers to arbitrary differentiable computational logic.</li><li><strong>PINN Physics-Residual Loss Incorporation:</strong> PINNs incorporate a governing differential equation's residual directly into the training loss, using AD to compute the equation's required derivatives from the network's own output.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L}_{\text{PINN}} = \mathcal{L}_{\text{data}} + \lambda \cdot \left\|\frac{\partial u_{NN}}{\partial t} - f\left(u_{NN}, \frac{\partial u_{NN}}{\partial x}\right)\right\|^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Differentiable Programming and Physics-Informed Neural Networks (PINNs)</h3>
                <p>Implementing a PINN requires computing derivatives of the neural network's output with respect to its own input coordinates, such as spatial position or time, a distinct differentiation target from the usual gradient with respect to network parameters that standard neural network training computes, requiring the automatic differentiation framework to support differentiation with respect to inputs, not only parameters.</p>
                <p>This input-differentiation requirement means PINN implementations must apply automatic differentiation twice within a single training step, once with respect to inputs to compute the physics residual terms the differential equation requires, and once with respect to parameters to actually update the network through standard gradient descent, a nested application of automatic differentiation that must be correctly orchestrated for the training process to function.</p>
                <ul>
                    <li><strong>Input-Differentiation Beyond Standard Parameter Gradients:</strong> PINNs require derivatives of network output with respect to input coordinates like space or time, a distinct target from the usual parameter gradient standard training computes.</li><li><strong>Nested Dual Differentiation Per Training Step:</strong> PINN training applies AD twice per step, once with respect to inputs for physics residuals and once with respect to parameters for the standard gradient update, requiring correct orchestration of both.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial u_{NN}}{\partial x} \text{ (input differentiation)} \quad \text{and} \quad \nabla_\theta \mathcal{L}_{\text{PINN}} \text{ (parameter differentiation)}, \text{ both per step}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Differentiable Programming and Physics-Informed Neural Networks (PINNs)</h3>
                <p>Semiconductor device physics equations, such as the drift-diffusion equations governing carrier transport, are natural candidates for physics-informed neural network modeling, since training a PINN to satisfy these governing equations directly through automatic differentiation can accelerate device simulation compared to conventional numerical solvers while still respecting the underlying physical constraints the equations encode.</p>
                <p>Automotive device simulation applications specifically benefit from PINN-based acceleration when rapid iteration across many candidate device geometries or doping profiles is needed during design exploration, since a trained PINN can evaluate new configurations far faster than re-running a full conventional numerical solver for each candidate, provided the PINN's training adequately covered the relevant range of configurations being explored.</p>
                <ul>
                    <li><strong>Natural PINN Candidate: Drift-Diffusion Equations:</strong> Device physics equations governing carrier transport are natural PINN candidates, training to satisfy governing equations via AD while accelerating simulation versus conventional numerical solvers.</li><li><strong>Design-Exploration Acceleration Benefit:</strong> A trained PINN evaluates new device configurations far faster than re-running a full numerical solver per candidate, enabling rapid design exploration, provided training coverage matches the explored range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EvalCost}_{\text{PINN,new config}} \ll \text{EvalCost}_{\text{conventional solver,new config}}, \quad \text{valid within trained configuration range}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Computational Graph & Autodiff Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying forward mode, reverse mode autodiff, computational graphs, vector-Jacobian products, and adjoints conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_1</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l6_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l6_c1" min="-3.0" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusautomaticdifferentiation_l6_c1_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_2</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l6_c2_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l6_c2" min="-3.0" max="3.0" step="0.1" value="0.5" oninput="document.getElementById('calculusautomaticdifferentiation_l6_c2_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_6();">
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
                <div class="ro-label">Graph Output y = f(x)</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reverse Adjoint dy/dx_1</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l6_q1">
            <div class="quiz-q-text">Why do physics-informed neural networks specifically rely on differentiable programming's broader reach beyond traditional neural network layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q1', 0)">A) PINNs incorporate a governing differential equation's residual directly into the training loss, using AD to compute the equation's required derivatives from the network's own output</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q1', 1)">B) PINNs never actually require computing any derivatives of the network's output with respect to its input coordinates</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q1', 2)">C) Differentiable programming's broader reach has no actual relevance to how physics-informed neural networks are trained</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q1', 3)">D) Standard neural network training already fully supports everything PINNs require with no additional differentiation capability needed</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l6_q2">
            <div class="quiz-q-text">Why must PINN training apply automatic differentiation twice within a single training step?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q2', 0)">A) Once with respect to inputs to compute the physics residual terms the differential equation requires, and once with respect to parameters to update the network through gradient descent</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q2', 1)">B) PINN training only ever needs to apply automatic differentiation once per training step, identical to standard neural network training</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q2', 2)">C) Differentiating with respect to inputs and differentiating with respect to parameters are always exactly the same operation</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q2', 3)">D) The physics residual terms in a PINN's loss function never actually require any derivative computation to construct</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l6_q3">
            <div class="quiz-q-text">Why do automotive device simulation applications benefit from PINN-based acceleration specifically during rapid design exploration across many candidate geometries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q3', 0)">A) A trained PINN can evaluate new configurations far faster than re-running a full conventional numerical solver for each candidate</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q3', 1)">B) Conventional numerical solvers always evaluate new device configurations faster than any trained PINN model</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q3', 2)">C) PINN-based acceleration provides no actual speed benefit over conventional solvers for evaluating new candidate configurations</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l6_q3', 3)">D) Rapid design exploration across many candidates has no relationship to whether PINN-based simulation acceleration is beneficial</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automatic Differentiation Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in differentiable programming and physics-informed neural networks (pinns) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcautod6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: DIFFERENTIABLE LITHOGRAPHY AND INVERSE MASK SYNTHESIS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Differentiable Lithography and Inverse Mask Synthesis (Tier 7)</div>
            <div class="level-subtitle">Optimizing billion-pixel photomasks by backpropagating wafer error gradients through optical models.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Differentiable Lithography and Inverse Mask Synthesis</h3>
                <p>Inverse mask synthesis works backward from a desired final printed pattern on the wafer to determine the photomask pattern that, after passing through the lithography system's optical physics, would actually produce that desired result, inverting the conventional forward direction of specifying a mask and simulating its printed outcome.</p>
                <p>Differentiable lithography makes this inverse problem tractable through gradient-based optimization specifically because the optical imaging physics connecting mask pattern to printed result can itself be expressed as a differentiable function, allowing automatic differentiation to compute how a small change to the mask pattern would change the printed result, information gradient-based mask optimization directly requires.</p>
                <ul>
                    <li><strong>Backward-Working Inverse Problem:</strong> Inverse mask synthesis works backward from desired printed pattern to the mask pattern that would produce it, inverting the conventional forward mask-to-printed-result direction.</li><li><strong>Differentiability Enabling Gradient-Based Inversion:</strong> Because optical imaging physics connecting mask to printed result is differentiable, AD computes how mask changes affect printed results, information gradient-based mask optimization directly requires.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mask}^* = \arg\min_{\text{Mask}} \|\text{OpticalSimulation}(\text{Mask}) - \text{DesiredPattern}\|^2, \quad \text{solved via gradient descent}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Differentiable Lithography and Inverse Mask Synthesis</h3>
                <p>Implementing differentiable lithography requires expressing the optical imaging process, including diffraction, interference, and the photoresist's own nonlinear response to exposure dose, as a fully differentiable computational pipeline, since any non-differentiable step in this chain would block gradient information from propagating back to the mask pattern parameters being optimized.</p>
                <p>A particular implementation challenge arises from the photoresist response's inherent nonlinearity, often involving a sharp threshold behavior between exposed and unexposed regions, requiring a smooth differentiable approximation to this threshold similar in spirit to the differentiable approximations needed for non-smooth objectives elsewhere in gradient-based optimization, since the true sharp threshold provides no usable gradient at the threshold boundary itself.</p>
                <ul>
                    <li><strong>Fully Differentiable Optical Pipeline Requirement:</strong> Diffraction, interference, and photoresist response must all be expressed as a differentiable pipeline, since any non-differentiable step blocks gradient propagation back to mask parameters.</li><li><strong>Photoresist Threshold Smoothing Challenge:</strong> The photoresist's sharp exposure threshold provides no usable gradient at the boundary, requiring a smooth differentiable approximation analogous to other non-smooth-objective smoothing techniques.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PhotoresistResponse}_{\text{smooth}}(\text{dose}) \approx \text{sign}(\text{dose} - \text{threshold}), \quad \text{differentiable approximation of sharp threshold}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Differentiable Lithography and Inverse Mask Synthesis</h3>
                <p>Automotive chip manufacturing applies differentiable inverse mask synthesis specifically for the most dimensionally critical layers, such as gate patterning layers where automotive device electrical performance is especially sensitive to small printed dimension variations, justifying the additional computational cost of gradient-based mask optimization over simpler, less computationally demanding mask correction techniques.</p>
                <p>Production deployment of differentiable lithography for automotive mask synthesis validates that the optimized mask pattern remains manufacturable by actual mask-writing equipment, since a mask pattern optimization that purely minimizes printed-pattern error without considering mask fabrication constraints could produce a mathematically optimal but practically unmanufacturable mask geometry, requiring manufacturability constraints to be incorporated into the optimization objective alongside the printed-pattern accuracy goal.</p>
                <ul>
                    <li><strong>Critical-Layer-Targeted Application:</strong> Applied specifically to the most dimensionally critical layers like gate patterning, where automotive electrical sensitivity to dimension variation justifies the added computational cost over simpler correction techniques.</li><li><strong>Manufacturability Constraint Incorporation:</strong> Optimization purely minimizing printed-pattern error without mask fabrication constraints could produce a mathematically optimal but unmanufacturable geometry, requiring manufacturability terms alongside accuracy in the objective.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Objective} = \|\text{PrintedPattern} - \text{Desired}\|^2 + \lambda \cdot \text{ManufacturabilityPenalty}(\text{Mask})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Computational Graph & Autodiff Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying forward mode, reverse mode autodiff, computational graphs, vector-Jacobian products, and adjoints conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_1</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l7_c1_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l7_c1" min="-3.0" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusautomaticdifferentiation_l7_c1_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Scalar x_2</span><span class="ctrl-val" id="calculusautomaticdifferentiation_l7_c2_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusautomaticdifferentiation_l7_c2" min="-3.0" max="3.0" step="0.1" value="0.5" oninput="document.getElementById('calculusautomaticdifferentiation_l7_c2_val').innerText = this.value + ''; updateLab_calculusautomaticdifferentiation_7();">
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
                <div class="ro-label">Graph Output y = f(x)</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reverse Adjoint dy/dx_1</div>
                <div class="ro-val" id="calculusautomaticdifferentiation_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l7_q1">
            <div class="quiz-q-text">Why does differentiable lithography make inverse mask synthesis tractable through gradient-based optimization specifically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q1', 0)">A) Because the optical imaging physics connecting mask pattern to printed result can itself be expressed as a differentiable function, enabling AD to compute how mask changes affect printed results</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q1', 1)">B) Inverse mask synthesis has always been tractable through gradient-based optimization regardless of whether the optical physics is differentiable</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q1', 2)">C) Optical imaging physics connecting mask to printed result can never actually be expressed as a differentiable function</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q1', 3)">D) Gradient-based optimization requires no actual information about how mask changes affect the final printed result</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l7_q2">
            <div class="quiz-q-text">Why does the photoresist's sharp exposure threshold behavior require a smooth differentiable approximation for differentiable lithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q2', 0)">A) The true sharp threshold provides no usable gradient at the threshold boundary itself, requiring a smooth approximation similar to other non-smooth-objective smoothing techniques</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q2', 1)">B) The photoresist's sharp threshold always provides a perfectly usable gradient at every point including the boundary</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q2', 2)">C) Photoresist response nonlinearity has no bearing on whether gradient-based mask optimization can actually be performed</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q2', 3)">D) Smooth differentiable approximations are never actually needed anywhere in the differentiable lithography pipeline</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusautomaticdifferentiation_l7_q3">
            <div class="quiz-q-text">Why must manufacturability constraints be incorporated directly into the differentiable lithography optimization objective rather than checked afterward?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q3', 0)">A) Optimization purely minimizing printed-pattern error without mask fabrication constraints could produce a mathematically optimal but practically unmanufacturable mask geometry</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q3', 1)">B) Mask manufacturability has no actual relationship to whether a gradient-optimized mask pattern can be successfully fabricated</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q3', 2)">C) Checking manufacturability constraints only after optimization completes always produces identical results to embedding them directly</button><button class="quiz-option" onclick="checkQuiz('calculusautomaticdifferentiation_l7_q3', 3)">D) Gradient-based mask optimization always automatically produces manufacturable results with no additional constraint needed</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusautomaticdifferentiation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automatic Differentiation Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in differentiable lithography and inverse mask synthesis and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcautod7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Computational Graphs & Differentiable Systems</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-AUTODIFF-L1-00000000-VERIFIED</div>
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
    "calculusautomaticdifferentiation_l1_q1": {
        "correct": 0,
        "exp": "Because each approach has a distinct failure mode, symbolic expression explosion, numerical approximation error, versus AD's exact value computation without symbolic expression construction, they represent genuinely different tradeoffs rather than interchangeable options."
    },
    "calculusautomaticdifferentiation_l1_q2": {
        "correct": 0,
        "exp": "Because AD operates on the actual traced sequence of operations executed for a specific input rather than requiring an upfront symbolic representation covering every possible path, it naturally accommodates control flow that symbolic differentiation struggles to represent in advance."
    },
    "calculusautomaticdifferentiation_l1_q3": {
        "correct": 0,
        "exp": "Because AD computes the gradient with respect to all parameters in roughly one additional backward pass while finite differences need a separate full simulation per parameter, AD's efficiency advantage grows dramatically as the number of parameters increases."
    },
    "calculusautomaticdifferentiation_l2_q1": {
        "correct": 0,
        "exp": "Because each forward pass in forward mode only computes the derivative with respect to one input direction, obtaining a full gradient across many inputs requires one pass per input, making this approach costly precisely when input count grows large."
    },
    "calculusautomaticdifferentiation_l2_q2": {
        "correct": 0,
        "exp": "Because each elementary operation requires its own specific derivative rule to correctly propagate the dual number's infinitesimal component, any operation lacking a correct overload would silently produce incorrect derivative values rather than raising an obvious error."
    },
    "calculusautomaticdifferentiation_l2_q3": {
        "correct": 0,
        "exp": "Because forward mode's cost scales with the number of input directions needed, and a single implant dose represents just one such direction, forward mode's characteristic limitation becomes irrelevant, making it a natural and efficient fit for this specific sensitivity analysis."
    },
    "calculusautomaticdifferentiation_l3_q1": {
        "correct": 0,
        "exp": "Because reverse mode's backward traceback accumulates adjoint values for every intermediate quantity in a single pass through the recorded operation history, it naturally computes sensitivity to all inputs simultaneously, unlike forward mode's per-input repetition."
    },
    "calculusautomaticdifferentiation_l3_q2": {
        "correct": 0,
        "exp": "Because the backward phase must reference the recorded forward-pass structure and intermediate values to correctly apply the chain rule in reverse, this retention requirement directly causes reverse mode's memory cost to scale with the number of recorded operations."
    },
    "calculusautomaticdifferentiation_l3_q3": {
        "correct": 0,
        "exp": "Because reverse mode requires retaining the complete operation history across the entire simulated process flow to enable backward traceback, simulating a complex multi-step automotive fabrication sequence can impose substantial memory demands that must be engineered around."
    },
    "calculusautomaticdifferentiation_l4_q1": {
        "correct": 0,
        "exp": "Because the full Jacobian can be enormous for high-dimensional mappings while the actual needed vector-product result may be much smaller, both VJP and JVP are designed to compute only that needed result directly, avoiding the prohibitive cost of materializing the full matrix."
    },
    "calculusautomaticdifferentiation_l4_q2": {
        "correct": 0,
        "exp": "Because repeatedly applying VJP or JVP with standard basis vectors extracts individual rows or columns of the Jacobian, these vector-product operations serve as the building blocks from which a full Jacobian can be assembled when actually required, inverting the naive assumption."
    },
    "calculusautomaticdifferentiation_l4_q3": {
        "correct": 0,
        "exp": "Because the Jacobian for this many-inputs-one-output mapping has far more columns than rows, a single VJP call efficiently extracts the full sensitivity vector in one operation, exactly matching reverse mode's efficient scenario."
    },
    "calculusautomaticdifferentiation_l5_q1": {
        "correct": 0,
        "exp": "Because HVP computes the Hessian's effect on a vector by double-differentiating, first obtaining the gradient and then differentiating that gradient computation, it avoids ever needing to form or store the full, potentially enormous Hessian matrix."
    },
    "calculusautomaticdifferentiation_l5_q2": {
        "correct": 0,
        "exp": "Because computing a second derivative requires differentiating through the first derivative's own computation, a framework that discards that computation's graph structure immediately cannot support this nested differentiation without additional architectural support."
    },
    "calculusautomaticdifferentiation_l5_q3": {
        "correct": 0,
        "exp": "Because the same HVP-based curvature estimation mathematics applies regardless of the specific application domain, the infrastructure originally developed for general ML sharpness-aware training transfers directly to the automotive yield prediction context without needing reimplementation."
    },
    "calculusautomaticdifferentiation_l6_q1": {
        "correct": 0,
        "exp": "Because PINNs need to compute derivatives satisfying a governing physical equation directly from the network's output, they rely on AD's capability to differentiate with respect to inputs, a capability differentiable programming's broader scope specifically enables beyond standard parameter-gradient training."
    },
    "calculusautomaticdifferentiation_l6_q2": {
        "correct": 0,
        "exp": "Because PINN training needs both the physics residual, requiring derivatives with respect to input coordinates, and the standard parameter update, requiring derivatives with respect to network weights, two distinct differentiation targets must both be computed within each training step."
    },
    "calculusautomaticdifferentiation_l6_q3": {
        "correct": 0,
        "exp": "Because evaluating a new configuration with a trained PINN is far cheaper than running a full conventional solver for each candidate, PINN-based acceleration provides substantial practical benefit specifically when many candidate configurations must be rapidly explored."
    },
    "calculusautomaticdifferentiation_l7_q1": {
        "correct": 0,
        "exp": "Because expressing the optical imaging physics as a differentiable function allows automatic differentiation to compute the sensitivity of printed result to mask changes, gradient-based optimization becomes a tractable approach to solving the otherwise difficult inverse mask synthesis problem."
    },
    "calculusautomaticdifferentiation_l7_q2": {
        "correct": 0,
        "exp": "Because the true photoresist response has a sharp, non-differentiable threshold boundary, gradient-based optimization requires a smooth approximation of this behavior, analogous to how non-smooth objectives elsewhere require similar smoothing to provide usable gradient information."
    },
    "calculusautomaticdifferentiation_l7_q3": {
        "correct": 0,
        "exp": "Because an optimization focused purely on minimizing printed-pattern error could discover a mathematically ideal but practically unmanufacturable mask geometry, manufacturability constraints must be incorporated directly into the objective to steer the optimization toward genuinely producible results."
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
        "title": "Automatic Differentiation Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the triad: symbolic, numerical and automatic differentiation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Automatic Differentiation Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in forward mode ad and dual numbers and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Automatic Differentiation Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in reverse mode ad and adjoint traceback and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Automatic Differentiation Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in vector-jacobian products (vjps) and jacobian-vector products (jvps) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Automatic Differentiation Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in higher-order autodiff and hessian-vector products (hvps) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Automatic Differentiation Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in differentiable programming and physics-informed neural networks (pinns) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Automatic Differentiation Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in differentiable lithography and inverse mask synthesis and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcautod' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-AUTODIFF-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusautomaticdifferentiation_1() {

                var v1 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusautomaticdifferentiation_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusautomaticdifferentiation_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusautomaticdifferentiation_2() {

                var v1 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusautomaticdifferentiation_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusautomaticdifferentiation_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusautomaticdifferentiation_3() {

                var v1 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusautomaticdifferentiation_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusautomaticdifferentiation_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusautomaticdifferentiation_4() {

                var v1 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusautomaticdifferentiation_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusautomaticdifferentiation_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusautomaticdifferentiation_5() {

                var v1 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusautomaticdifferentiation_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusautomaticdifferentiation_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusautomaticdifferentiation_6() {

                var v1 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusautomaticdifferentiation_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusautomaticdifferentiation_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusautomaticdifferentiation_7() {

                var v1 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusautomaticdifferentiation_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusautomaticdifferentiation_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusautomaticdifferentiation_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusautomaticdifferentiation_1();
    updateLab_calculusautomaticdifferentiation_2();
    updateLab_calculusautomaticdifferentiation_3();
    updateLab_calculusautomaticdifferentiation_4();
    updateLab_calculusautomaticdifferentiation_5();
    updateLab_calculusautomaticdifferentiation_6();
    updateLab_calculusautomaticdifferentiation_7();
    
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
