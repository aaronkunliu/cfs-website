<?php
// CFS Tensor Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Tensor Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Tensor Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Tensor calculus extends vector calculus to coordinate-independent multidimensional quantities. Applications include stress/strain, electromagnetism, fluid mechanics, anisotropy, and machine learning.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculustensor.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Tensor Calculus | CFS Masterclasses">
    <meta property="og:description" content="Tensor calculus extends vector calculus to coordinate-independent multidimensional quantities. Applications include stress/strain, electromagnetism, fluid mechanics, anisotropy, and machine learning.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculustensor.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculustensor.php" style="color: #76b900; font-weight: 700;">Tensor Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Metric Tensors, Covariance & Christoffel
    </div>
    <h1>Tensor Calculus</h1>
    <p>Tensor calculus extends vector calculus to coordinate-independent multidimensional quantities. Applications include stress/strain, electromagnetism, fluid mechanics, anisotropy, and machine learning.</p>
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

<!-- LEVEL 1: MULTILINEAR ALGEBRA AND TENSOR TRANSFORMATION LAWS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Multilinear Algebra and Tensor Transformation Laws (Tier 1)</div>
            <div class="level-subtitle">Coordinate transformations for contravariant vectors, covariant vectors, and general rank-(r,s) tensors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Multilinear Algebra and Tensor Transformation Laws</h3>
                <p>Multilinear algebra generalizes vectors and matrices into tensors, objects that take multiple vector or covector inputs and produce a scalar output linearly in each input separately, with a tensor's rank counting how many such inputs it accepts.</p>
                <p>Tensor transformation laws specify precisely how a tensor's numerical components change when switching between coordinate systems, a transformation rule that distinguishes a genuine tensor from a mere array of numbers that happens to look similar in one particular coordinate system.</p>
                <ul>
                    <li>Multi-Input Scalar-Output Generalization: Generalizing vectors and matrices into tensors taking multiple inputs for scalar output.</li><li>Separate-Linearity Requirement: Producing output linearly in each input separately.</li><li>Rank as Input Count: Counting how many such inputs a tensor accepts as its rank.</li><li>Coordinate-Change Transformation Specification: Specifying precisely how components change when switching coordinate systems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} T'^{\,i'}{}_{j'} = \frac{\partial x^{i'}}{\partial x^{i}}\,\frac{\partial x^{j}}{\partial x^{j'}}\;T^{i}{}_{j} \\ \text{(rank-}(1,1)\text{ transformation law)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Multilinear Algebra and Tensor Transformation Laws</h3>
                <p>Quantitatively verifying a specific array of numbers transforms as a genuine tensor means checking its components under a specific coordinate change against the tensor transformation law explicitly, confirming the transformed components match exactly what the law predicts.</p>
                <p>Checking whether a mathematical object qualifies as a tensor despite superficially resembling one means testing it against this transformation law directly, since an object violating the law, however tensor-like its appearance, is not a true tensor at all.</p>
                <ul>
                    <li>Explicit Transformation-Law Checking: Checking components under a coordinate change against the transformation law explicitly.</li><li>Exact Match Confirmation: Confirming the transformed components match exactly what the law predicts.</li><li>Direct Law-Based Testing: Testing a suspected object against the transformation law directly for qualification.</li><li>Appearance-vs-Reality Distinction: Distinguishing a true tensor from an object violating the law despite tensor-like appearance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$v'^{\,i} = \frac{\partial x'^{\,i}}{\partial x^j}\,v^j, \qquad w'_i = \frac{\partial x^j}{\partial x'^{\,i}}\,w_j$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Multilinear Algebra and Tensor Transformation Laws</h3>
                <p>Semiconductor crystal structure analysis uses tensor transformation laws whenever a material property, like elastic stiffness or thermal conductivity, must be expressed in a rotated crystallographic coordinate frame relative to the wafer's own cutting orientation.</p>
                <p>TCAD mechanical and thermal simulators that model anisotropic material properties rely on correct tensor transformation to convert material property tensors from their natural crystal-axis frame into the simulation's own device-geometry coordinate frame.</p>
                <ul>
                    <li>Crystal-Property Transformation Need: Using tensor transformation whenever a material property is expressed in a rotated frame.</li><li>Crystallographic-Wafer Frame Relation: Relating the crystallographic frame to the wafer's own cutting orientation.</li><li>Anisotropic Property Modeling Reliance: Relying on correct transformation for modeling anisotropic material properties.</li><li>Crystal-to-Device Frame Conversion: Converting material property tensors from crystal-axis frame to device-geometry frame.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C'_{ijkl} = R_{im}R_{jn}R_{kp}R_{lq}\,C_{mnpq} \\ \text{(crystal frame} \to \text{device frame)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Tensor Metric & Stress Field Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying tensors, contravariance/covariance, metric tensor, Christoffel symbols, and covariant derivatives conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Component sigma_xx (MPa)</span><span class="ctrl-val" id="calculustensor_l1_c1_val">150.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l1_c1" min="-500.0" max="500.0" step="25.0" value="150.0" oninput="document.getElementById('calculustensor_l1_c1_val').innerText = this.value + 'MPa'; updateLab_calculustensor_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shear Component sigma_xy (MPa)</span><span class="ctrl-val" id="calculustensor_l1_c2_val">50.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l1_c2" min="-200.0" max="200.0" step="10.0" value="50.0" oninput="document.getElementById('calculustensor_l1_c2_val').innerText = this.value + 'MPa'; updateLab_calculustensor_1();">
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
                <div class="ro-label">Von Mises Stress sigma_vm</div>
                <div class="ro-val" id="calculustensor_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Principal Strain Tensor Tr(epsilon)</div>
                <div class="ro-val" id="calculustensor_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustensor_l1_q1">
            <div class="quiz-q-text">What distinguishes a genuine tensor from an arbitrary array of numbers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q1', 0)">A) Its components change under a coordinate change according to the tensor transformation law.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q1', 1)">B) Its components are the same in every coordinate system.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q1', 2)">C) It can only be written as a matrix.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q1', 3)">D) A tensor always has more than two indices.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l1_q2">
            <div class="quiz-q-text">Under a change of coordinates, how do the components $v^j$ of a contravariant vector transform?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q2', 0)">A) $v'^{\,i} = v^i$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q2', 1)">B) $v'^{\,i} = \frac{\partial x'^{\,i}}{\partial x^j}\,v^j$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q2', 2)">C) $v'^{\,i} = \det\!\left(\frac{\partial x'}{\partial x}\right) v^i$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q2', 3)">D) $v'^{\,i} = \frac{\partial x^j}{\partial x'^{\,i}}\,v_j$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l1_q3">
            <div class="quiz-q-text">A TCAD simulator needs the stiffness tensor $C_{ijkl}$ of silicon in a device frame rotated from the crystal axes. What does the conversion require?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q3', 0)">A) Averaging the components over all orientations.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q3', 1)">B) Copying the crystal-frame components unchanged.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q3', 2)">C) Applying one rotation matrix factor per index: $C'_{ijkl} = R_{im}R_{jn}R_{kp}R_{lq}\,C_{mnpq}$.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l1_q3', 3)">D) Rotating only the first index of $C_{ijkl}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Tensor Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in multilinear algebra and tensor transformation laws and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctenso1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE METRIC TENSOR AND RIEMANNIAN GEOMETRY (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Metric Tensor and Riemannian Geometry (Tier 2)</div>
            <div class="level-subtitle">Defining generalized lengths, angles, and volumes in curved spaces via the metric tensor g_ij.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Metric Tensor and Riemannian Geometry</h3>
                <p>The metric tensor defines how to measure distances and angles at every point in a space, generalizing the familiar Euclidean dot product to spaces that may be curved, with the metric tensor's specific components encoding exactly how that space's geometry departs from flat Euclidean space.</p>
                <p>Riemannian geometry builds its entire framework on top of this metric tensor, deriving every geometric notion, distance, angle, volume, and curvature, directly from the metric's components rather than from any external coordinate-independent geometric assumption.</p>
                <ul>
                    <li>Distance-Angle Measurement Definition: Defining how to measure distances and angles at every point in a space.</li><li>Euclidean Dot-Product Generalization: Generalizing the familiar Euclidean dot product to possibly curved spaces.</li><li>Geometry-Departure Encoding: Encoding exactly how a space's geometry departs from flat Euclidean space.</li><li>Metric-Derived Framework: Deriving every geometric notion directly from the components $g_{ij}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$ds^2 = g_{ij}\,dx^i dx^j$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Metric Tensor and Riemannian Geometry</h3>
                <p>Quantitatively computing distances or angles in a specific Riemannian space means substituting that space's known metric tensor components directly into the distance formula or the generalized dot-product formula, then evaluating the resulting expression explicitly.</p>
                <p>Verifying a proposed metric tensor is valid means confirming it is symmetric and non-degenerate at every point, two structural requirements any genuine metric tensor must satisfy regardless of how curved or unusual the underlying space actually is.</p>
                <ul>
                    <li>Direct Metric Substitution: Substituting known metric tensor components directly into distance or dot-product formulas.</li><li>Explicit Expression Evaluation: Evaluating the resulting expression explicitly for a specific computation.</li><li>Symmetry-Non-Degeneracy Verification: Confirming $g_{ij} = g_{ji}$ and $\det(g_{ij}) \neq 0$ at every point.</li><li>Universal Structural Requirement: Satisfying these two requirements regardless of how curved the underlying space is.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$g_{ij} = g_{ji}, \qquad \det(g_{ij}) \neq 0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Metric Tensor and Riemannian Geometry</h3>
                <p>Semiconductor strained-silicon lattice analysis uses metric tensor concepts to quantify precisely how a strained crystal lattice's local distance measurements depart from the unstrained reference lattice's flat Euclidean geometry.</p>
                <p>TCAD strain engineering simulators compute an effective strain-modified metric describing the deformed lattice geometry, using this metric directly to predict how strain alters electronic band structure and carrier mobility within the strained region.</p>
                <ul>
                    <li>Strained-Lattice Distance Quantification: Quantifying how a strained lattice's distances depart from unstrained flat geometry.</li><li>Reference-Lattice Comparison: Comparing against the unstrained reference lattice's flat Euclidean geometry.</li><li>Effective Strain-Metric Computation: Computing an effective strain-modified metric describing the deformed lattice geometry.</li><li>Band-Structure Prediction Use: Using this metric directly to predict how strain alters band structure and mobility.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} g_{ij}^{\text{strained}} \approx \delta_{ij} + 2\epsilon_{ij} \\ \text{(small-strain approximation)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Tensor Metric & Stress Field Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying tensors, contravariance/covariance, metric tensor, Christoffel symbols, and covariant derivatives conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Component sigma_xx (MPa)</span><span class="ctrl-val" id="calculustensor_l2_c1_val">150.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l2_c1" min="-500.0" max="500.0" step="25.0" value="150.0" oninput="document.getElementById('calculustensor_l2_c1_val').innerText = this.value + 'MPa'; updateLab_calculustensor_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shear Component sigma_xy (MPa)</span><span class="ctrl-val" id="calculustensor_l2_c2_val">50.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l2_c2" min="-200.0" max="200.0" step="10.0" value="50.0" oninput="document.getElementById('calculustensor_l2_c2_val').innerText = this.value + 'MPa'; updateLab_calculustensor_2();">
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
                <div class="ro-label">Von Mises Stress sigma_vm</div>
                <div class="ro-val" id="calculustensor_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Principal Strain Tensor Tr(epsilon)</div>
                <div class="ro-val" id="calculustensor_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustensor_l2_q1">
            <div class="quiz-q-text">What does the metric tensor $g_{ij}$ define at each point of a space?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q1', 0)">A) The curvature tensor directly, without derivatives.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q1', 1)">B) The number of dimensions of the space.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q1', 2)">C) Only the coordinates of the point.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q1', 3)">D) The inner product of tangent vectors, and therefore lengths, angles and volumes.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l2_q2">
            <div class="quiz-q-text">In polar coordinates the metric is $ds^2 = dr^2 + r^2\,d\theta^2$. What is the length of a circle of radius $a$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q2', 0)">A) $2\pi a$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q2', 1)">B) $2\pi$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q2', 2)">C) $a$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q2', 3)">D) $\pi a^2$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l2_q3">
            <div class="quiz-q-text">For a lattice under small strain $\epsilon_{ij}$, what is the approximate strained metric?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q3', 0)">A) $g_{ij} \approx \delta_{ij}$, since strain does not change distances.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q3', 1)">B) $g_{ij} \approx \delta_{ij} + 2\epsilon_{ij}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q3', 2)">C) $g_{ij} \approx \epsilon_{ij}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l2_q3', 3)">D) $g_{ij} \approx \delta_{ij} - \epsilon_{ij}^2$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Tensor Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the metric tensor and riemannian geometry and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctenso2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CHRISTOFFEL SYMBOLS AND THE CONNECTION (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Christoffel Symbols and the Connection (Tier 3)</div>
            <div class="level-subtitle">Quantifying how coordinate basis vectors change across space; affine connection on manifolds.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Christoffel Symbols and the Connection</h3>
                <p>Christoffel symbols encode how the basis vectors of a coordinate system themselves change from point to point in a curved space, providing the correction terms needed to differentiate vector and tensor fields correctly on a curved manifold.</p>
                <p>The connection, built directly from the Christoffel symbols computed from the metric tensor, specifies precisely how to compare vectors at nearby but distinct points in a curved space, a comparison that is mathematically ambiguous without this additional structure.</p>
                <ul>
                    <li>Basis-Vector Change Encoding: Encoding how basis vectors themselves change from point to point in a curved space.</li><li>Correction-Term Provision: Providing correction terms needed to differentiate vector and tensor fields correctly on a manifold.</li><li>Metric-Derived Connection Construction: Building the connection directly from Christoffel symbols computed from the metric.</li><li>Nearby-Point Comparison Specification: Specifying how to compare vectors at nearby but distinct points in curved space.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Gamma^k_{ij} = \tfrac{1}{2}g^{kl}\left(\partial_j g_{il} + \partial_i g_{jl} - \partial_l g_{ij}\right)$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Christoffel Symbols and the Connection</h3>
                <p>Quantitatively computing the Christoffel symbols for a specific metric tensor means differentiating each metric component with respect to every coordinate explicitly, then substituting these derivatives into the Christoffel symbol formula and simplifying.</p>
                <p>Verifying computed Christoffel symbols are correct means checking the symmetry property they must satisfy in their lower two indices, a direct algebraic consequence of the metric tensor's own symmetry that any correctly computed Christoffel symbol set must respect.</p>
                <ul>
                    <li>Explicit Metric-Derivative Computation: Differentiating each metric component with respect to every coordinate explicitly.</li><li>Formula-Substitution and Simplification: Substituting these derivatives into the Christoffel symbol formula and simplifying.</li><li>Lower-Index Symmetry Checking: Checking that $\Gamma^k_{ij} = \Gamma^k_{ji}$ in the lower two indices.</li><li>Metric-Symmetry Consequence: Representing a direct algebraic consequence of the metric tensor's own symmetry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Gamma^k_{ij} = \Gamma^k_{ji} \quad \text{(follows from } g_{ij} = g_{ji})$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Christoffel Symbols and the Connection</h3>
                <p>Semiconductor device modeling in genuinely curved geometric configurations, such as a wrapped-gate nanowire or nanosheet transistor's curved channel surface, requires Christoffel-symbol-based correction terms to correctly differentiate physical quantities along that curved surface.</p>
                <p>TCAD simulators handling non-planar device geometries at advanced technology nodes compute Christoffel symbols for the device's own curved coordinate system to ensure differential equations like Poisson's equation are solved correctly on the actual curved geometry rather than an approximated flat one.</p>
                <ul>
                    <li>Curved-Channel Modeling Requirement: Requiring Christoffel-symbol correction terms for curved channel surfaces like nanosheets.</li><li>Correct Differentiation on Curved Surface: Correctly differentiating physical quantities along a curved surface.</li><li>Advanced-Node Non-Planar Handling: Handling non-planar device geometries at advanced technology nodes.</li><li>Flat-Approximation Avoidance: Solving equations on the actual curved geometry rather than an approximated flat one.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla_i V^j = \partial_i V^j + \Gamma^j_{ik}\,V^k$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Tensor Metric & Stress Field Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying tensors, contravariance/covariance, metric tensor, Christoffel symbols, and covariant derivatives conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Component sigma_xx (MPa)</span><span class="ctrl-val" id="calculustensor_l3_c1_val">150.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l3_c1" min="-500.0" max="500.0" step="25.0" value="150.0" oninput="document.getElementById('calculustensor_l3_c1_val').innerText = this.value + 'MPa'; updateLab_calculustensor_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shear Component sigma_xy (MPa)</span><span class="ctrl-val" id="calculustensor_l3_c2_val">50.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l3_c2" min="-200.0" max="200.0" step="10.0" value="50.0" oninput="document.getElementById('calculustensor_l3_c2_val').innerText = this.value + 'MPa'; updateLab_calculustensor_3();">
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
                <div class="ro-label">Von Mises Stress sigma_vm</div>
                <div class="ro-val" id="calculustensor_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Principal Strain Tensor Tr(epsilon)</div>
                <div class="ro-val" id="calculustensor_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustensor_l3_q1">
            <div class="quiz-q-text">What do the Christoffel symbols $\Gamma^k_{ij}$ describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q1', 0)">A) The determinant of the metric.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q1', 1)">B) The components of a tensor that transforms like any other tensor.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q1', 2)">C) How the coordinate basis vectors change from point to point, which supplies the correction terms for differentiation.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q1', 3)">D) The curvature of the space directly.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l3_q2">
            <div class="quiz-q-text">Which symmetry must Christoffel symbols of a metric (Levi-Civita) connection satisfy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q2', 0)">A) $\Gamma^k_{ij} = -\Gamma^k_{ji}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q2', 1)">B) $\Gamma^k_{ij} = \Gamma^i_{kj}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q2', 2)">C) $\Gamma^k_{ij} = 0$ always</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q2', 3)">D) $\Gamma^k_{ij} = \Gamma^k_{ji}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l3_q3">
            <div class="quiz-q-text">In polar coordinates $(r, \theta)$ on a flat plane, which Christoffel symbol is nonzero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q3', 0)">A) $\Gamma^r_{\theta\theta} = -r$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q3', 1)">B) $\Gamma^r_{rr} = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q3', 2)">C) $\Gamma^\theta_{\theta\theta} = r$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l3_q3', 3)">D) None, because the plane is flat.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Tensor Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in christoffel symbols and the connection and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctenso3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THE COVARIANT DERIVATIVE AND PARALLEL TRANSPORT (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">The Covariant Derivative and Parallel Transport (Tier 4)</div>
            <div class="level-subtitle">Generalizing differentiation to curved manifolds while preserving tensor transformation properties.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of The Covariant Derivative and Parallel Transport</h3>
                <p>The covariant derivative extends ordinary differentiation to tensor fields on a curved space, incorporating the Christoffel symbol correction terms needed to produce a result that itself transforms correctly as a tensor, unlike an ordinary partial derivative applied naively.</p>
                <p>Parallel transport uses the covariant derivative to define how to move a vector along a curved path while keeping it, in a precise mathematical sense, pointing in the same direction throughout the motion, a notion that becomes genuinely subtle on a curved manifold.</p>
                <ul>
                    <li>Christoffel-Corrected Differentiation Extension: Extending ordinary differentiation with Christoffel correction terms.</li><li>Correct-Tensor-Transformation Result: Producing a result that itself transforms correctly as a tensor, unlike a naive partial derivative.</li><li>Direction-Preserving Vector Motion: Defining how to move a vector while keeping it pointing in the same direction.</li><li>Curved-Manifold Subtlety: Becoming genuinely subtle on a curved manifold compared to flat space intuition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \nabla_i T^{jk} = \partial_i T^{jk} \\ + \Gamma^j_{il}\,T^{lk} + \Gamma^k_{il}\,T^{jl} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Covariant Derivative and Parallel Transport</h3>
                <p>Quantitatively computing a covariant derivative for a specific tensor field means evaluating the ordinary partial derivative term explicitly, then adding the appropriate Christoffel symbol correction terms for each tensor index, with one correction term per index.</p>
                <p>Verifying a parallel transport calculation is correct means confirming the transported vector's covariant derivative along the specified path vanishes identically, the precise mathematical condition defining parallel transport along that curve.</p>
                <ul>
                    <li>Partial-Derivative-Plus-Correction Computation: Evaluating the ordinary partial derivative then adding Christoffel corrections.</li><li>Per-Index Correction Term: Adding one correction term per tensor index in the covariant derivative formula.</li><li>Vanishing-Derivative Verification: Confirming the transported vector's covariant derivative along the path vanishes identically.</li><li>Precise Parallel-Transport Condition: Representing the precise mathematical condition defining parallel transport.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dV^i}{d\lambda} + \Gamma^i_{jk}\,V^j\,\frac{dx^k}{d\lambda} = 0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Covariant Derivative and Parallel Transport</h3>
                <p>Semiconductor strain field analysis along a curved device channel uses covariant differentiation to correctly compute strain gradients and their physical consequences, since an ordinary partial derivative applied naively on curved device geometry would produce an incorrect, non-physical result.</p>
                <p>TCAD mechanical simulators modeling stress propagation through a curved or non-planar device structure apply covariant derivatives throughout their governing equations to ensure the computed stress and strain fields remain physically meaningful on the device's actual curved geometry.</p>
                <ul>
                    <li>Curved-Channel Strain-Gradient Computation: Correctly computing strain gradients using covariant differentiation on curved geometry.</li><li>Naive-Derivative Error Avoidance: Avoiding an incorrect, non-physical result from naively applying an ordinary partial derivative.</li><li>Stress-Propagation Modeling Application: Applying covariant derivatives in modeling stress propagation through curved structures.</li><li>Physical-Meaningfulness Preservation: Ensuring computed stress and strain fields remain physically meaningful on curved geometry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \nabla_i\,\sigma^{ij} + f^j = 0 \\ \text{(equilibrium on curved geometry)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Tensor Metric & Stress Field Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying tensors, contravariance/covariance, metric tensor, Christoffel symbols, and covariant derivatives conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Component sigma_xx (MPa)</span><span class="ctrl-val" id="calculustensor_l4_c1_val">150.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l4_c1" min="-500.0" max="500.0" step="25.0" value="150.0" oninput="document.getElementById('calculustensor_l4_c1_val').innerText = this.value + 'MPa'; updateLab_calculustensor_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shear Component sigma_xy (MPa)</span><span class="ctrl-val" id="calculustensor_l4_c2_val">50.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l4_c2" min="-200.0" max="200.0" step="10.0" value="50.0" oninput="document.getElementById('calculustensor_l4_c2_val').innerText = this.value + 'MPa'; updateLab_calculustensor_4();">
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
                <div class="ro-label">Von Mises Stress sigma_vm</div>
                <div class="ro-val" id="calculustensor_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Principal Strain Tensor Tr(epsilon)</div>
                <div class="ro-val" id="calculustensor_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustensor_l4_q1">
            <div class="quiz-q-text">Why is the ordinary partial derivative $\partial_i V^j$ not enough on a curved space or in curvilinear coordinates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q1', 0)">A) Because partial derivatives do not exist there.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q1', 1)">B) Because $\partial_i V^j$ does not transform as a tensor, so it needs the Christoffel correction $\Gamma^j_{ik}V^k$.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q1', 2)">C) Because the covariant derivative is only defined for scalars.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q1', 3)">D) Because the metric is always constant.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l4_q2">
            <div class="quiz-q-text">How many Christoffel correction terms appear in the covariant derivative $\nabla_i T^{jk}$ of a rank-2 contravariant tensor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q2', 0)">A) None</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q2', 1)">B) One</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q2', 2)">C) Two, one for each upper index</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q2', 3)">D) Four</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l4_q3">
            <div class="quiz-q-text">What condition defines parallel transport of a vector $V$ along a curve $x(\lambda)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q3', 0)">A) The length of $V$ doubles along the curve.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q3', 1)">B) $V$ always points along the curve's tangent.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q3', 2)">C) The components $V^i$ stay constant in every coordinate system.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l4_q3', 3)">D) The covariant derivative along the curve vanishes: $\frac{dV^i}{d\lambda} + \Gamma^i_{jk}V^j\frac{dx^k}{d\lambda} = 0$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Tensor Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the covariant derivative and parallel transport and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctenso4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CURVATURE TENSORS: RIEMANN, RICCI AND SCALAR CURVATURE (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Curvature Tensors: Riemann, Ricci and Scalar Curvature (Tier 5)</div>
            <div class="level-subtitle">Measuring geodesic deviation and intrinsic geometric curvature of spaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Curvature Tensors: Riemann, Ricci and Scalar Curvature</h3>
                <p>The Riemann curvature tensor measures the failure of parallel transport around a closed loop to return a vector to its original direction, providing the most complete and fundamental description of a space's intrinsic curvature at every point.</p>
                <p>The Ricci tensor and scalar curvature are successive contractions of the full Riemann tensor, each discarding some directional curvature information while retaining a progressively simpler, single-number-per-point summary of the space's overall curvature.</p>
                <ul>
                    <li>Parallel-Transport Failure Measurement: Measuring the failure of parallel transport around a closed loop to preserve direction.</li><li>Most Complete Curvature Description: Providing the most complete and fundamental description of intrinsic curvature.</li><li>Successive Contraction Simplification: Deriving $R_{ij} = R^k_{\ ikj}$ and $R = g^{ij}R_{ij}$ as successive contractions of the Riemann tensor.</li><li>Progressive Information Discarding: Discarding directional information while retaining progressively simpler curvature summaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} R^l{}_{ijk} = \partial_j\Gamma^l_{ik} - \partial_k\Gamma^l_{ij} + \Gamma^l_{jm}\Gamma^m_{ik} - \Gamma^l_{km}\Gamma^m_{ij} \\ R_{ij} = R^k{}_{ikj}, \qquad R = g^{ij}R_{ij} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Curvature Tensors: Riemann, Ricci and Scalar Curvature</h3>
                <p>Quantitatively computing the Riemann curvature tensor for a specific metric means first computing the Christoffel symbols explicitly, then substituting them into the Riemann tensor formula, differentiating the Christoffel symbols themselves where the formula requires it.</p>
                <p>Verifying a space is genuinely flat, having zero intrinsic curvature everywhere, means confirming the full Riemann tensor vanishes identically at every point, a stronger and more complete condition than merely checking the simpler Ricci tensor or scalar curvature vanish.</p>
                <ul>
                    <li>Christoffel-Then-Riemann Computation: Computing Christoffel symbols first, then substituting into the Riemann tensor formula.</li><li>Christoffel-Differentiation Requirement: Differentiating the Christoffel symbols themselves where the formula requires it.</li><li>Full-Tensor Flatness Confirmation: Confirming the full Riemann tensor vanishes identically for genuine flatness.</li><li>Stronger-Than-Simplified Condition: Representing a stronger condition than merely checking Ricci tensor or scalar curvature vanish.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} R^l{}_{ijk} \equiv 0 \iff \text{locally flat} \\ \text{(stronger than } R_{ij} = 0 \text{ or } R = 0) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Curvature Tensors: Riemann, Ricci and Scalar Curvature</h3>
                <p>Semiconductor advanced-node device curvature characterization uses Riemann and Ricci tensor concepts to rigorously quantify the intrinsic curvature of a nanosheet or gate-all-around transistor's channel surface, information directly relevant to strain-induced band structure modification.</p>
                <p>TCAD mechanical-electrical coupled simulators computing curvature-dependent strain effects in curved channel geometries rely on these curvature tensor quantities to correctly capture how geometric curvature itself, beyond simple strain magnitude alone, influences the device's electronic properties.</p>
                <ul>
                    <li>Advanced-Node Curvature Quantification: Rigorously quantifying intrinsic curvature of a nanosheet or GAA channel surface.</li><li>Band-Structure Relevance: Being directly relevant to strain-induced band structure modification.</li><li>Curvature-Dependent Strain Effect Computation: Computing curvature-dependent strain effects in coupled simulators.</li><li>Beyond-Magnitude Geometric Influence: Capturing how geometric curvature itself, beyond strain magnitude, influences electronic properties.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Cylinder of radius } r: \quad K = 0 \\ \text{Sphere of radius } r: \quad K = \frac{1}{r^2},\ \ R = \frac{2}{r^2} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Tensor Metric & Stress Field Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying tensors, contravariance/covariance, metric tensor, Christoffel symbols, and covariant derivatives conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Component sigma_xx (MPa)</span><span class="ctrl-val" id="calculustensor_l5_c1_val">150.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l5_c1" min="-500.0" max="500.0" step="25.0" value="150.0" oninput="document.getElementById('calculustensor_l5_c1_val').innerText = this.value + 'MPa'; updateLab_calculustensor_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shear Component sigma_xy (MPa)</span><span class="ctrl-val" id="calculustensor_l5_c2_val">50.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l5_c2" min="-200.0" max="200.0" step="10.0" value="50.0" oninput="document.getElementById('calculustensor_l5_c2_val').innerText = this.value + 'MPa'; updateLab_calculustensor_5();">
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
                <div class="ro-label">Von Mises Stress sigma_vm</div>
                <div class="ro-val" id="calculustensor_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Principal Strain Tensor Tr(epsilon)</div>
                <div class="ro-val" id="calculustensor_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustensor_l5_q1">
            <div class="quiz-q-text">What does the Riemann curvature tensor $R^l{}_{ijk}$ measure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q1', 0)">A) The failure of a vector to return to itself after parallel transport around a small closed loop.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q1', 1)">B) Only the distance between two points.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q1', 2)">C) The rate at which coordinates change.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q1', 3)">D) The stiffness of the material.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l5_q2">
            <div class="quiz-q-text">A metric has zero scalar curvature $R = 0$ everywhere. Is the space necessarily flat?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q2', 0)">A) Yes, because $R = 0$ implies $R^l{}_{ijk} = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q2', 1)">B) No; flatness requires the full Riemann tensor to vanish, which is a stronger condition than $R = 0$ or $R_{ij} = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q2', 2)">C) Yes, if the space is two-dimensional or higher.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q2', 3)">D) No, because scalar curvature is never zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l5_q3">
            <div class="quiz-q-text">A nanowire channel surface is a cylinder of radius $r$. What is its intrinsic (Gaussian) curvature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q3', 0)">A) $\frac{1}{r^2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q3', 1)">B) $\frac{1}{r}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q3', 2)">C) $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l5_q3', 3)">D) $\frac{2}{r^2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Tensor Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in curvature tensors: riemann, ricci and scalar curvature and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctenso5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: STRESS AND STRAIN TENSORS IN CONTINUUM MECHANICS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Stress and Strain Tensors in Continuum Mechanics (Tier 6)</div>
            <div class="level-subtitle">Rank-2 symmetric tensors relating internal traction forces and deformation gradients in solid materials.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Stress and Strain Tensors in Continuum Mechanics</h3>
                <p>The stress tensor describes the internal forces per unit area acting across every possible orientation of surface within a deformed material, while the strain tensor describes the resulting local deformation, with each tensor's components fully characterizing the material's mechanical state at a point.</p>
                <p>Continuum mechanics relates stress and strain tensors through a material-specific constitutive relation, typically linear for small deformations, that encodes exactly how a given material's internal structure converts applied stress into the resulting observed strain.</p>
                <ul>
                    <li>Internal-Force Stress Description: Describing internal forces per unit area across every possible surface orientation.</li><li>Local-Deformation Strain Description: Describing the resulting local deformation via the strain tensor.</li><li>Complete Mechanical-State Characterization: Fully characterizing the material's mechanical state at a point via both tensors.</li><li>Material-Specific Constitutive Relation: Relating stress and strain through a material-specific, typically linear, constitutive relation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sigma_{ij} = C_{ijkl}\,\epsilon_{kl} \\ \text{(generalized Hooke's law)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Stress and Strain Tensors in Continuum Mechanics</h3>
                <p>Quantitatively computing the stress tensor from a known strain tensor for a specific material means substituting the strain tensor's components along with the material's known stiffness tensor directly into the generalized Hooke's law constitutive relation.</p>
                <p>Verifying a computed stress-strain relationship means confirming the stress tensor's symmetry, a direct physical consequence of angular momentum conservation that any correctly computed stress tensor for a material in mechanical equilibrium must satisfy.</p>
                <ul>
                    <li>Direct Constitutive Substitution: Substituting strain components and stiffness tensor directly into Hooke's law.</li><li>Stress-From-Strain Computation: Computing the stress tensor from a known strain tensor for a specific material.</li><li>Symmetry Verification: Confirming $\sigma_{ij} = \sigma_{ji}$ as a verification check.</li><li>Angular-Momentum Physical Consequence: Representing a direct physical consequence of angular momentum conservation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sigma_{ij} = \sigma_{ji}, \qquad \epsilon_{ij} = \tfrac{1}{2}\left(\partial_i u_j + \partial_j u_i\right) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Stress and Strain Tensors in Continuum Mechanics</h3>
                <p>Semiconductor strain engineering process design uses stress and strain tensor analysis extensively to predict how an introduced stressor layer, like a strained SiGe source-drain region, mechanically deforms the surrounding silicon channel and modifies its electronic properties.</p>
                <p>TCAD mechanical process simulators compute the full stress and strain tensor fields resulting from a proposed process flow, letting process engineers predict and optimize strain-induced mobility enhancement before committing to an expensive physical process development run.</p>
                <ul>
                    <li>Stressor-Layer Deformation Prediction: Predicting how a stressor layer mechanically deforms the surrounding silicon channel.</li><li>Electronic-Property Modification: Modifying the channel's electronic properties through this mechanical deformation.</li><li>Process-Flow Stress-Field Computation: Computing the full stress and strain tensor fields resulting from a proposed process flow.</li><li>Pre-Development Optimization: Letting engineers optimize mobility enhancement before an expensive physical development run.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\Delta\rho}{\rho_0} = \pi_{\parallel}\,\sigma_{\parallel} + \pi_{\perp}\,\sigma_{\perp} \\ \frac{\Delta\mu}{\mu_0} \approx -\frac{\Delta\rho}{\rho_0} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Tensor Metric & Stress Field Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying tensors, contravariance/covariance, metric tensor, Christoffel symbols, and covariant derivatives conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Component sigma_xx (MPa)</span><span class="ctrl-val" id="calculustensor_l6_c1_val">150.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l6_c1" min="-500.0" max="500.0" step="25.0" value="150.0" oninput="document.getElementById('calculustensor_l6_c1_val').innerText = this.value + 'MPa'; updateLab_calculustensor_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shear Component sigma_xy (MPa)</span><span class="ctrl-val" id="calculustensor_l6_c2_val">50.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l6_c2" min="-200.0" max="200.0" step="10.0" value="50.0" oninput="document.getElementById('calculustensor_l6_c2_val').innerText = this.value + 'MPa'; updateLab_calculustensor_6();">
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
                <div class="ro-label">Von Mises Stress sigma_vm</div>
                <div class="ro-val" id="calculustensor_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Principal Strain Tensor Tr(epsilon)</div>
                <div class="ro-val" id="calculustensor_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustensor_l6_q1">
            <div class="quiz-q-text">What does the rank-4 stiffness tensor $C_{ijkl}$ do in generalized Hooke's law?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q1', 0)">A) It measures the curvature of the material.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q1', 1)">B) It converts temperature into strain only.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q1', 2)">C) It is the inverse of the metric tensor.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q1', 3)">D) It converts the strain tensor $\epsilon_{kl}$ into the stress tensor $\sigma_{ij} = C_{ijkl}\epsilon_{kl}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l6_q2">
            <div class="quiz-q-text">Why must the stress tensor satisfy $\sigma_{ij} = \sigma_{ji}$ for a body in equilibrium?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q2', 0)">A) Because of balance of angular momentum: an asymmetric stress would produce a net torque on an infinitesimal element.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q2', 1)">B) Because strain is antisymmetric.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q2', 2)">C) Because the metric is diagonal.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q2', 3)">D) Because stress is always zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l6_q3">
            <div class="quiz-q-text">Embedded SiGe source-drain regions put a PMOS silicon channel under uniaxial compressive stress. What is the main effect on the channel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q3', 0)">A) Hole mobility decreases.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q3', 1)">B) Hole mobility increases, through the piezoresistive response of the strained band structure.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q3', 2)">C) The channel becomes insulating.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l6_q3', 3)">D) There is no electrical effect.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Tensor Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in stress and strain tensors in continuum mechanics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctenso6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: STRAIN ENGINEERING IN 2NM NANOSHEET GAAFETS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Strain Engineering in 2nm Nanosheet GAAFETs (Tier 7)</div>
            <div class="level-subtitle">Applying anisotropic silicon piezoresistive stress tensors to double electron and hole mobility.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Strain Engineering in 2nm Nanosheet GAAFETs</h3>
                <p>Strain engineering in 2nm nanosheet gate-all-around FETs draws together multilinear algebra, the metric tensor, Christoffel symbols, covariant derivatives, curvature tensors, and stress-strain continuum mechanics all at once, applying this entire course's tensor calculus toolkit to the capstone problem of advanced-node strain engineering.</p>
                <p>2nm nanosheet GAAFETs present a genuinely coupled curved-geometry mechanical-electrical problem, since the nanosheet channel's curved, wrapped geometry means strain analysis must incorporate curvature tensor corrections that a simpler planar device's strain analysis could safely ignore.</p>
                <ul>
                    <li>Full-Toolkit Capstone Application: Drawing together every tensor calculus concept from the course for the capstone problem.</li><li>Advanced-Node Strain-Engineering Problem: Applying the toolkit to the capstone problem of advanced-node strain engineering.</li><li>Coupled Curved-Geometry Problem: Presenting a genuinely coupled curved-geometry mechanical-electrical problem.</li><li>Curvature-Correction Necessity: Requiring curvature tensor corrections a simpler planar device's analysis could safely ignore.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sigma_{ij}^{\text{sheet}} = C_{ijkl}\,\epsilon_{kl} \\ \epsilon_{kl} = \epsilon_{kl}^{\text{stressor}} + \epsilon_{kl}^{\text{geometry}} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Strain Engineering in 2nm Nanosheet GAAFETs</h3>
                <p>Quantitatively computing strain-induced mobility enhancement in a specific 2nm nanosheet GAAFET design means solving the full coupled stress-strain-curvature system numerically for the nanosheet's actual wrapped channel geometry, then translating the resulting strain tensor field into a predicted carrier mobility change.</p>
                <p>Verifying a nanosheet strain engineering TCAD prediction means confirming the computed stress and strain tensors satisfy mechanical equilibrium and the required tensor transformation laws consistently across the nanosheet's full curved channel geometry.</p>
                <ul>
                    <li>Coupled-System Numerical Solving: Solving the full coupled stress-strain-curvature system numerically for the actual geometry.</li><li>Strain-to-Mobility Translation: Translating the resulting strain tensor field into a predicted carrier mobility change.</li><li>Equilibrium-and-Transformation Verification: Confirming mechanical equilibrium and tensor transformation law consistency.</li><li>Full-Geometry Consistency Check: Checking this consistency across the nanosheet's full curved channel geometry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\Delta\mu}{\mu_0} \approx -\pi_{ijkl}\,\sigma_{kl}\,\hat{n}_i\hat{n}_j \\ \hat{n} = \text{transport direction} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Strain Engineering in 2nm Nanosheet GAAFETs</h3>
                <p>Automotive-grade 2nm nanosheet GAAFET qualification depends entirely on this tensor-calculus-based strain engineering analysis correctly predicting device performance across every process variation and operating condition the automotive specification demands at this extreme technology node.</p>
                <p>This final capstone module closes the tensor calculus course's entire arc: from multilinear algebra and tensor transformation laws in Tier 1 through certifying a qualified 2nm automotive nanosheet transistor's strain engineering here, tensor calculus becomes load-bearing infrastructure for the most advanced semiconductor technology nodes.</p>
                <ul>
                    <li>Entire-Dependency on Tensor Analysis: Depending qualification entirely on correctly predicting performance via tensor calculus.</li><li>Full-Variation Prediction Requirement: Requiring correct prediction across every process variation and operating condition.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's multilinear algebra to this 2nm nanosheet qualification.</li><li>Most-Advanced-Node Infrastructure: Becoming load-bearing infrastructure for the most advanced semiconductor technology nodes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \left|\left(\tfrac{\Delta\mu}{\mu_0}\right)_{\text{pred}} - \left(\tfrac{\Delta\mu}{\mu_0}\right)_{\text{meas}}\right| \le \delta_{\text{spec}} \\ \text{across the qualified envelope} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Tensor Metric & Stress Field Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying tensors, contravariance/covariance, metric tensor, Christoffel symbols, and covariant derivatives conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Component sigma_xx (MPa)</span><span class="ctrl-val" id="calculustensor_l7_c1_val">150.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l7_c1" min="-500.0" max="500.0" step="25.0" value="150.0" oninput="document.getElementById('calculustensor_l7_c1_val').innerText = this.value + 'MPa'; updateLab_calculustensor_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Shear Component sigma_xy (MPa)</span><span class="ctrl-val" id="calculustensor_l7_c2_val">50.0MPa</span></div>
                    <input type="range" class="ctrl-slider" id="calculustensor_l7_c2" min="-200.0" max="200.0" step="10.0" value="50.0" oninput="document.getElementById('calculustensor_l7_c2_val').innerText = this.value + 'MPa'; updateLab_calculustensor_7();">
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
                <div class="ro-label">Von Mises Stress sigma_vm</div>
                <div class="ro-val" id="calculustensor_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Principal Strain Tensor Tr(epsilon)</div>
                <div class="ro-val" id="calculustensor_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustensor_l7_q1">
            <div class="quiz-q-text">In a 2nm nanosheet GAAFET, why is the channel strain field a genuinely tensor problem rather than a single stress number?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q1', 0)">A) Because the stiffness tensor is isotropic.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q1', 1)">B) Because nanosheets have no strain.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q1', 2)">C) Because stressors, the wrapped gate and the sheet geometry produce different normal and shear components along different crystal directions.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q1', 3)">D) Because only temperature matters at 2nm.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l7_q2">
            <div class="quiz-q-text">How is a computed stress tensor turned into a predicted mobility change along the transport direction $\hat{n}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q2', 0)">A) By dividing the stress by the Young's modulus.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q2', 1)">B) By computing the Riemann tensor of the channel.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q2', 2)">C) By taking the trace of $\sigma_{ij}$ only.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q2', 3)">D) By contracting with the piezoresistance tensor: $\frac{\Delta\mu}{\mu_0} \approx -\pi_{ijkl}\,\sigma_{kl}\,\hat{n}_i\hat{n}_j$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustensor_l7_q3">
            <div class="quiz-q-text">What evidence qualifies a nanosheet strain-engineering model for automotive use?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q3', 0)">A) Predicted mobility enhancement matching measured values within a set tolerance across the full process and temperature envelope.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q3', 1)">B) A visually smooth stress map.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q3', 2)">C) Using the largest possible mesh.</button>                <button class="quiz-option" onclick="checkQuiz('calculustensor_l7_q3', 3)">D) Agreement with measurement at the nominal corner only.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustensor_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Tensor Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in strain engineering in 2nm nanosheet gaafets and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctenso7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Tensor Analysis & Differential Geometry</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-TENSOR-L1-00000000-VERIFIED</div>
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
    "calculustensor_l1_q1": {
        "correct": 0,
        "exp": "A tensor is defined by how its components transform. Vectors, covectors and higher-rank tensors each follow a specific law built from $\\frac{\\partial x'}{\\partial x}$ factors. An array that fails the law in some coordinate system is not a tensor, however similar it looks."
    },
    "calculustensor_l1_q2": {
        "correct": 1,
        "exp": "Contravariant components transform with the Jacobian $\\frac{\\partial x'^{\\,i}}{\\partial x^j}$, summed over $j$. Covariant components $w_j$ use the inverse Jacobian $\\frac{\\partial x^j}{\\partial x'^{\\,i}}$ instead."
    },
    "calculustensor_l1_q3": {
        "correct": 2,
        "exp": "A rank-4 tensor needs four rotation factors, one per index. Silicon is anisotropic, so stiffness along $\\langle 110 \\rangle$ differs from stiffness along $\\langle 100 \\rangle$, and skipping the transformation gives wrong stresses for rotated wafers or channels."
    },
    "calculustensor_l2_q1": {
        "correct": 3,
        "exp": "The metric gives the inner product $g_{ij}u^i v^j$ of tangent vectors. Distances come from $ds^2 = g_{ij}\\,dx^i dx^j$, and angles and volumes follow from the same components."
    },
    "calculustensor_l2_q2": {
        "correct": 0,
        "exp": "Along the circle $dr = 0$, so $ds = a\\,d\\theta$. Integrating $\\theta$ from $0$ to $2\\pi$ gives a length of $2\\pi a$. The factor $g_{\\theta\\theta} = r^2$ is what converts an angle change into a distance."
    },
    "calculustensor_l2_q3": {
        "correct": 1,
        "exp": "Squared lengths change by $ds^2 = (\\delta_{ij} + 2\\epsilon_{ij})\\,dx^i dx^j$ to first order in strain. This strained metric is the link between mechanical deformation and the changed electronic band structure of strained silicon."
    },
    "calculustensor_l3_q1": {
        "correct": 2,
        "exp": "Christoffel symbols measure how basis vectors vary across the space. They are not tensors themselves, and they can be nonzero in flat space with curved coordinates, such as polar coordinates."
    },
    "calculustensor_l3_q2": {
        "correct": 3,
        "exp": "The formula $\\Gamma^k_{ij} = \\tfrac{1}{2}g^{kl}(\\partial_j g_{il} + \\partial_i g_{jl} - \\partial_l g_{ij})$ is symmetric in $i$ and $j$ because $g_{ij} = g_{ji}$. A computed set that breaks this symmetry contains an error."
    },
    "calculustensor_l3_q3": {
        "correct": 0,
        "exp": "With $g_{\\theta\\theta} = r^2$, the formula gives $\\Gamma^r_{\\theta\\theta} = -r$ and $\\Gamma^\\theta_{r\\theta} = \\frac{1}{r}$. Flat space can have nonzero Christoffel symbols in curved coordinates. Curvature is measured by the Riemann tensor, not by $\\Gamma$."
    },
    "calculustensor_l4_q1": {
        "correct": 1,
        "exp": "The partial derivative picks up extra terms from the changing basis. The covariant derivative $\\nabla_i V^j = \\partial_i V^j + \\Gamma^j_{ik}V^k$ removes them, so the result transforms correctly as a rank-$(1,1)$ tensor."
    },
    "calculustensor_l4_q2": {
        "correct": 2,
        "exp": "Each tensor index gets one correction term: $\\nabla_i T^{jk} = \\partial_i T^{jk} + \\Gamma^j_{il}T^{lk} + \\Gamma^k_{il}T^{jl}$. Lower indices get correction terms with a minus sign."
    },
    "calculustensor_l4_q3": {
        "correct": 3,
        "exp": "Parallel transport keeps $V$ as constant as the geometry allows, meaning its covariant derivative along the path is zero. On a curved surface, transporting around a closed loop can still rotate the vector, and that rotation measures curvature."
    },
    "calculustensor_l5_q1": {
        "correct": 0,
        "exp": "The Riemann tensor captures the change in a vector after parallel transport around an infinitesimal loop. It vanishes everywhere exactly when the space is locally flat."
    },
    "calculustensor_l5_q2": {
        "correct": 1,
        "exp": "$R_{ij}$ and $R$ are contractions of the Riemann tensor and discard information. In dimensions above two, $R = 0$ or even $R_{ij} = 0$ can hold while $R^l{}_{ijk} \\neq 0$."
    },
    "calculustensor_l5_q3": {
        "correct": 2,
        "exp": "A cylinder can be unrolled into a flat sheet without stretching, so its Gaussian curvature is $0$. It only bends in the surrounding space (extrinsic curvature $\\frac{1}{r}$). A sphere of radius $r$ has Gaussian curvature $\\frac{1}{r^2}$."
    },
    "calculustensor_l6_q1": {
        "correct": 3,
        "exp": "For small deformations stress is linear in strain, $\\sigma_{ij} = C_{ijkl}\\,\\epsilon_{kl}$. For a cubic crystal like silicon, symmetry reduces the 81 components of $C_{ijkl}$ to three independent constants: $C_{11}$, $C_{12}$ and $C_{44}$."
    },
    "calculustensor_l6_q2": {
        "correct": 0,
        "exp": "For a small volume element, an antisymmetric part of $\\sigma_{ij}$ would create a torque that grows without bound as the element shrinks. Angular momentum balance rules this out, so $\\sigma_{ij} = \\sigma_{ji}$ and there are six independent components."
    },
    "calculustensor_l6_q3": {
        "correct": 1,
        "exp": "The larger SiGe lattice compresses the channel along the transport direction. Through the piezoresistance tensor $\\pi_{ijkl}$, this compressive stress lowers the effective hole mass and raises hole mobility."
    },
    "calculustensor_l7_q1": {
        "correct": 2,
        "exp": "The full $\\sigma_{ij}$ and $\\epsilon_{ij}$ fields vary with position and direction. Mobility depends on their projection onto the transport direction and on the crystal orientation, so a single scalar stress loses the information that matters."
    },
    "calculustensor_l7_q2": {
        "correct": 3,
        "exp": "The piezoresistance tensor maps stress to a change in resistivity, and for small changes $\\frac{\\Delta\\mu}{\\mu_0} \\approx -\\frac{\\Delta\\rho}{\\rho_0}$. Contracting with $\\hat{n}_i\\hat{n}_j$ selects the transport direction."
    },
    "calculustensor_l7_q3": {
        "correct": 0,
        "exp": "Automotive qualification needs prediction accuracy everywhere the part will operate. The model passes when $\\left|\\left(\\tfrac{\\Delta\\mu}{\\mu_0}\\right)_{\\text{pred}} - \\left(\\tfrac{\\Delta\\mu}{\\mu_0}\\right)_{\\text{meas}}\\right| \\le \\delta_{\\text{spec}}$ across process corners and temperatures."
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
        "title": "Tensor Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in multilinear algebra and tensor transformation laws and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Tensor Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the metric tensor and riemannian geometry and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Tensor Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in christoffel symbols and the connection and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Tensor Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the covariant derivative and parallel transport and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Tensor Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in curvature tensors: riemann, ricci and scalar curvature and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Tensor Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in stress and strain tensors in continuum mechanics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Tensor Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in strain engineering in 2nm nanosheet gaafets and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalctenso' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-TENSOR-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculustensor_1() {

                var v1 = parseFloat(document.getElementById('calculustensor_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculustensor_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculustensor_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculustensor_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustensor_2() {

                var v1 = parseFloat(document.getElementById('calculustensor_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculustensor_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculustensor_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculustensor_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustensor_3() {

                var v1 = parseFloat(document.getElementById('calculustensor_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculustensor_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculustensor_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculustensor_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustensor_4() {

                var v1 = parseFloat(document.getElementById('calculustensor_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculustensor_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculustensor_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculustensor_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustensor_5() {

                var v1 = parseFloat(document.getElementById('calculustensor_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculustensor_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculustensor_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculustensor_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustensor_6() {

                var v1 = parseFloat(document.getElementById('calculustensor_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculustensor_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculustensor_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculustensor_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustensor_7() {

                var v1 = parseFloat(document.getElementById('calculustensor_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculustensor_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculustensor_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculustensor_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculustensor_1();
    updateLab_calculustensor_2();
    updateLab_calculustensor_3();
    updateLab_calculustensor_4();
    updateLab_calculustensor_5();
    updateLab_calculustensor_6();
    updateLab_calculustensor_7();
    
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
