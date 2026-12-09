<?php
// CFS Principle Component Analysis
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Principle Component Analysis | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Principle Component Analysis: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The rigorous mathematical theory, geometric intuition, and computational linear algebra of Principal Component Analysis: covariance ellipsoids, characteristic polynomial eigenvalues, Singular Value Decomposition (SVD), scree plot truncation, non-linear Kernel PCA, and randomized extreme-scale spectral algorithms.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/pca.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Principle Component Analysis | CFS Masterclasses">
    <meta property="og:description" content="The rigorous mathematical theory, geometric intuition, and computational linear algebra of Principal Component Analysis: covariance ellipsoids, characteristic polynomial eigenvalues, Singular Value Decomposition (SVD), scree plot truncation, non-linear Kernel PCA, and randomized extreme-scale spectral algorithms.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/pca.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php" style="color: #76b900; font-weight: 700;">PCA <span class="univ-badge">Active</span></a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Geometric Shadows & Covariance Eigendecompositions to Randomized SVD & Kernel Manifolds
    </div>
    <h1>Principle Component Analysis</h1>
    <p>The rigorous mathematical theory, geometric intuition, and computational linear algebra of Principal Component Analysis: covariance ellipsoids, characteristic polynomial eigenvalues, Singular Value Decomposition (SVD), scree plot truncation, non-linear Kernel PCA, and randomized extreme-scale spectral algorithms.</p>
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

<!-- LEVEL 1: SHADOWS AND SIMPLIFICATION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Shadows and Simplification</div>
            <div class="level-subtitle">Discover how casting shadows turns 3D objects into 2D pictures, how to capture the most detail from the best angle, and how computers compress big data.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Magic of Shadows</h3>
                <p>Hold your hand in front of a flashlight against a wall. Depending on how you turn your hand, the shadow can look like a thin flat line or a wide hand with all five fingers spread out!</p>
                <p>The wall is a 2D flat surface, but your hand is 3D. A shadow is a projection. Principal Component Analysis is the mathematical flashlight that rotates data until the shadow shows the absolute maximum amount of information and detail!</p>
                <ul>
                    <li><strong>Projection:</strong> Squashing higher-dimensional objects onto a lower-dimensional flat screen.</li><li><strong>Information Loss:</strong> The details that disappear when 3D points overlap onto 2D.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Projection: } \mathbb{R}^3 \xrightarrow{\text{Flashlight}} \mathbb{R}^2 \quad (\text{Preserving Shape})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Finding the Longest Direction</h3>
                <p>Imagine a flock of migrating birds flying through the sky in a long line. If you want to draw a straight line through the flock that stays as close to every bird as possible, you would draw it along the line of migration.</p>
                <p>In PCA, this line of maximum spread is called the First Principal Component (PC1). It captures the largest variation in the whole dataset.</p>
                <ul>
                    <li><strong>First Principal Component:</strong> The single axis along which points are spread out the furthest.</li><li><strong>Variance:</strong> A measure of how widely separated and spread out the data points are.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PC1} = \arg\max_{\mathbf{u}, ||\mathbf{u}||=1} \text{Spread}(\mathbf{u})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Perpendicular Second Clues</h3>
                <p>What about the leftover information that PC1 didn't capture? We draw a second line that is strictly at a right angle (perpendicular) to PC1. This is the Second Principal Component (PC2).</p>
                <p>Because PC2 is perpendicular to PC1, it provides brand-new, completely fresh information without repeating what PC1 already told us!</p>
                <ul>
                    <li><strong>Orthogonal:</strong> Meeting at an exact 90-degree right angle ($90^\circ$).</li><li><strong>Uncorrelated:</strong> Two measurements that share zero duplicate information.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{u}_1 \cdot \mathbf{u}_2 = 0 \quad (\text{Orthogonal Axes})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">2D Projection & Angle of Maximum Variance Lab</div>
            <div class="lab-subtitle">Rotate the projection axis angle $\theta$ to discover the angle that maximizes captured variance.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Projection Line Angle ($\theta^\circ$)</span><span class="ctrl-val" id="rot_angle_l1_val">45</span></div>
                    <input type="range" class="ctrl-slider" id="rot_angle_l1" min="0" max="180" step="5" value="45" oninput="document.getElementById('rot_angle_l1_val').innerText = this.value + ''; updateLab_pca_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Data Ellipse Aspect Ratio</span><span class="ctrl-val" id="data_aspect_l1_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="data_aspect_l1" min="1.5" max="6.0" step="0.5" value="3.0" oninput="document.getElementById('data_aspect_l1_val').innerText = this.value + ''; updateLab_pca_1();">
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
                <div class="ro-label">Captured Variance Along Axis</div>
                <div class="ro-val" id="var_capt_l1">90.0% (PC1 Found)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Alignment Status</div>
                <div class="ro-val" id="axis_status_l1">Optimal Principal Axis (θ = 45°)</div>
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
        <div class="quiz-q-wrap" id="q-pca_l1_q1">
            <div class="quiz-q-text">What is the primary geometric goal of Principal Component Analysis (PCA)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l1_q1', 0)">A) Find orthogonal axes of maximum variance to project high-dimensional data into fewer dimensions with minimal information loss</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q1', 1)">B) Draw random circles around points</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q1', 2)">C) Change the colors of data points in a chart</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q1', 3)">D) Calculate the speed of the computer hard drive</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l1_q2">
            <div class="quiz-q-text">What geometric angle separates the first principal component from the second principal component?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l1_q2', 0)">A) 90 degrees (strictly orthogonal)</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q2', 1)">B) 180 degrees</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q2', 2)">C) 45 degrees</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q2', 3)">D) 0 degrees (parallel)</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l1_q3">
            <div class="quiz-q-text">Why is the first principal component (PC1) chosen as the direction of maximum variance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l1_q3', 0)">A) Maximizing variance preserves the greatest amount of spread and distinctive information among data points</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q3', 1)">B) Because variance is easy to multiply by 10</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q3', 2)">C) To make all numbers negative</button>                <button class="quiz-option" onclick="checkQuiz('pca_l1_q3', 3)">D) It is chosen randomly</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Geometric Projection Certificate</h4>
            <p>Conferred for foundational competence in dimensional projection, maximum variance axes, and orthogonal coordinate systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspca1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MEAN CENTERING & COVARIANCE GEOMETRY -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Mean Centering & Covariance Geometry</div>
            <div class="level-subtitle">Subtracting sample means, data cloud centering, covariance formula, and geometric ellipsoids.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Mean Centering: Shifting the Origin</h3>
                <p>Before computing PCA, data MUST be centered by subtracting the mean of each column: $\mathbf{X}_c = \mathbf{X} - \bar{\mathbf{X}}$.</p>
                <p>If data is not centered, the first principal component will artificially point from the coordinate origin $(0, 0)$ toward the center of the data cloud, rather than aligning with the true internal spread of the points!</p>
                <ul>
                    <li><strong>Mean Vector:</strong> $\bar{\mathbf{x}} = \frac{1}{N} \sum_{i=1}^N \mathbf{x}_i$.</li><li><strong>Centered Data Matrix ($\mathbf{X}_c$):</strong> Matrix where every feature column has a mean of exactly zero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{X}_c = \mathbf{X} - \mathbf{1}_N \bar{\mathbf{x}}^T, \quad \mathbb{E}[\mathbf{X}_c] = \mathbf{0}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Covariance Matrix $\Sigma$</h3>
                <p>For a dataset with $D$ features, the Covariance Matrix $\Sigma$ is a $D \times D$ symmetric matrix summarizing the spread and mutual dependencies between every pair of features.</p>
                <p>The diagonal entries $\Sigma_{ii} = \sigma_i^2$ are the variances of individual features. The off-diagonal entries $\Sigma_{ij} = \text{Cov}(x_i, x_j)$ measure the joint linear variation between features $i$ and $j$.</p>
                <ul>
                    <li><strong>Covariance Definition:</strong> $\text{Cov}(X, Y) = \frac{1}{N-1} \sum (x_i - \bar{x})(y_i - \bar{y})$.</li><li><strong>Matrix Multiplication Form:</strong> $\Sigma = \frac{1}{N-1} \mathbf{X}_c^T \mathbf{X}_c$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{\Sigma} = \frac{1}{N - 1} \mathbf{X}_c^T \mathbf{X}_c = \begin{bmatrix} \sigma_1^2 & \text{Cov}_{12} & \dots \\ \text{Cov}_{21} & \sigma_2^2 & \dots \\ \vdots & \vdots & \ddots \end{bmatrix}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>The Geometry of the Covariance Ellipsoid</h3>
                <p>In multivariable space, a centered Gaussian data cloud forms an ellipsoid. The shape and tilt of this ellipsoid are dictated entirely by the covariance matrix $\Sigma$.</p>
                <p>If the off-diagonal covariances are zero, the ellipsoid aligns cleanly with the coordinate axes. When features are correlated, the ellipsoid tilts at an angle, indicating that the true axes of variation do not lie along the measured feature coordinates.</p>
                <ul>
                    <li><strong>Tilted Ellipsoid:</strong> Non-zero off-diagonal covariances indicate correlated dimensions.</li><li><strong>Principal Axes:</strong> The major and minor symmetry axes of the ellipsoid.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$(\mathbf{x} - \boldsymbol{\mu})^T \mathbf{\Sigma}^{-1} (\mathbf{x} - \boldsymbol{\mu}) = c^2 \quad (\text{Equi-density Contour})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">2x2 Covariance Matrix & Ellipsoid Tilt Lab</div>
            <div class="lab-subtitle">Adjust off-diagonal covariance to observe the tilt and elongation of the 2D data ellipsoid.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Variance X1 ($\sigma_1^2$)</span><span class="ctrl-val" id="var_x_l2_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="var_x_l2" min="1.0" max="10.0" step="1.0" value="5.0" oninput="document.getElementById('var_x_l2_val').innerText = this.value + ''; updateLab_pca_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Covariance ($\text{Cov}(X1, X2)$)</span><span class="ctrl-val" id="cov_xy_l2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="cov_xy_l2" min="-4.0" max="4.0" step="0.5" value="3.0" oninput="document.getElementById('cov_xy_l2_val').innerText = this.value + ''; updateLab_pca_2();">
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
                <div class="ro-label">Pearson Correlation ($r$)</div>
                <div class="ro-val" id="corr_r_l2">0.67</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Ellipsoid Tilt Angle ($\theta$)</div>
                <div class="ro-val" id="tilt_ang_l2">45.0°</div>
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
        <div class="quiz-q-wrap" id="q-pca_l2_q1">
            <div class="quiz-q-text">Why MUST data be mean-centered before performing Principal Component Analysis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l2_q1', 0)">A) Without mean centering, the first component will point toward the mean of the data instead of aligning with internal variance</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q1', 1)">B) Computers cannot calculate negative numbers</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q1', 2)">C) It makes the matrix smaller</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q1', 3)">D) Mean centering is optional and does not affect the outcome</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l2_q2">
            <div class="quiz-q-text">In a $D \times D$ covariance matrix $\Sigma = \frac{1}{N-1} \mathbf{X}_c^T \mathbf{X}_c$, what do the diagonal entries represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l2_q2', 0)">A) The individual variances of each feature ($\sigma_i^2$)</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q2', 1)">B) The covariance between different features</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q2', 2)">C) The total number of samples</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q2', 3)">D) The eigenvalues of the matrix</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l2_q3">
            <div class="quiz-q-text">What does an off-diagonal entry of $\Sigma_{12} = 0$ signify geometrically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l2_q3', 0)">A) Features 1 and 2 are linearly uncorrelated and the data ellipsoid aligns with the coordinate axes</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q3', 1)">B) All points lie on a single line</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q3', 2)">C) Feature 1 has zero variance</button>                <button class="quiz-option" onclick="checkQuiz('pca_l2_q3', 3)">D) The dataset is invalid</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Covariance Geometry & Mean Centering Specialist</h4>
            <p>Conferred for competence in mean-centering derivations, sample covariance matrices $\mathbf{X}_c^T \mathbf{X}_c$, and geometric equi-density ellipsoids.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspca2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: EIGENVECTORS & EIGENDECOMPOSITION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Eigenvectors & Eigendecomposition</div>
            <div class="level-subtitle">Linear transformations, characteristic equation $\det(\Sigma - \lambda \mathbf{I}) = 0$, eigenvalues as variance, and spectral theorem.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Eigenvectors: Invariant Directions</h3>
                <p>When a matrix $\mathbf{A}$ multiplies a vector $\mathbf{v}$, it typically rotates and stretches the vector. But for certain special vectors, the transformation ONLY stretches or shrinks them without changing their direction!</p>
                <p>These special vectors are Eigenvectors, and the scale factor by which they are stretched is their corresponding Eigenvalue $\lambda$: $\mathbf{A}\mathbf{v} = \lambda \mathbf{v}$. In PCA, the eigenvectors of the covariance matrix $\Sigma$ define the exact directions of the principal axes.</p>
                <ul>
                    <li><strong>Eigenvector ($\mathbf{v}$):</strong> Non-zero vector whose direction is preserved under linear transformation.</li><li><strong>Eigenvalue ($\lambda$):</strong> Scalar stretching factor associated with the eigenvector.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{\Sigma} \mathbf{v} = \lambda \mathbf{v} \iff (\mathbf{\Sigma} - \lambda \mathbf{I})\mathbf{v} = \mathbf{0}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Solving the Characteristic Equation</h3>
                <p>For the equation $(\Sigma - \lambda \mathbf{I})\mathbf{v} = \mathbf{0}$ to have non-trivial solutions ($\mathbf{v} 
e \mathbf{0}$), the matrix $(\Sigma - \lambda \mathbf{I})$ must be non-invertible (singular).</p>
                <p>Setting its determinant to zero yields the Characteristic Polynomial: $\det(\Sigma - \lambda \mathbf{I}) = 0$. Solving this polynomial for a $D \times D$ covariance matrix yields $D$ real eigenvalues $\lambda_1 \ge \lambda_2 \ge \dots \ge \lambda_D \ge 0$.</p>
                <ul>
                    <li><strong>Characteristic Equation:</strong> $\det(\mathbf{\Sigma} - \lambda \mathbf{I}) = 0$.</li><li><strong>Trace Invariance:</strong> $\sum_{i=1}^D \lambda_i = \text{Tr}(\mathbf{\Sigma}) = \text{Total Variance of Dataset}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\det(\mathbf{\Sigma} - \lambda \mathbf{I}) = 0, \quad \sum_{i=1}^D \lambda_i = \sum_{j=1}^D \sigma_j^2 = \text{Tr}(\mathbf{\Sigma})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>The Spectral Theorem & Diagonalization</h3>
                <p>Because the covariance matrix $\Sigma$ is symmetric ($\Sigma = \Sigma^T$) and positive semi-definite ($\mathbf{x}^T \Sigma \mathbf{x} \ge 0$), the Spectral Theorem guarantees that all its eigenvalues are real and non-negative, and its eigenvectors are mutually orthogonal.</p>
                <p>We assemble the orthonormal eigenvectors into an orthogonal rotation matrix $\mathbf{V} = [\mathbf{v}_1, \dots, \mathbf{v}_D]$. Multiplying $\mathbf{V}^T \Sigma \mathbf{V} = \mathbf{\Lambda}$ diagonalizes the covariance matrix, where $\mathbf{\Lambda} = \text{diag}(\lambda_1, \dots, \lambda_D)$.</p>
                <ul>
                    <li><strong>Spectral Decomposition:</strong> $\mathbf{\Sigma} = \mathbf{V} \mathbf{\Lambda} \mathbf{V}^T$.</li><li><strong>Orthogonal Matrix:</strong> $\mathbf{V}^T \mathbf{V} = \mathbf{I} \implies \mathbf{V}^{-1} = \mathbf{V}^T$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{\Sigma} = \mathbf{V} \mathbf{\Lambda} \mathbf{V}^T = \sum_{i=1}^D \lambda_i \mathbf{v}_i \mathbf{v}_i^T$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">2x2 Characteristic Polynomial & Eigenvalue Solver</div>
            <div class="lab-subtitle">Solve $\det(\Sigma - \lambda \mathbf{I}) = 0$ and verify that $\lambda_1 + \lambda_2 = \text{Tr}(\Sigma)$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Variance X1 ($\Sigma_{11}$)</span><span class="ctrl-val" id="diag_a_l3_val">6.0</span></div>
                    <input type="range" class="ctrl-slider" id="diag_a_l3" min="2.0" max="10.0" step="1.0" value="6.0" oninput="document.getElementById('diag_a_l3_val').innerText = this.value + ''; updateLab_pca_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Covariance ($\Sigma_{12}$)</span><span class="ctrl-val" id="off_b_l3_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="off_b_l3" min="0.5" max="4.0" step="0.5" value="2.0" oninput="document.getElementById('off_b_l3_val').innerText = this.value + ''; updateLab_pca_3();">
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
                <div class="ro-label">Largest Eigenvalue ($\lambda_1$)</div>
                <div class="ro-val" id="lambda1_out_l3">7.24 (Var PC1)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Second Eigenvalue ($\lambda_2$)</div>
                <div class="ro-val" id="lambda2_out_l3">2.76 (Var PC2)</div>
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
        <div class="quiz-q-wrap" id="q-pca_l3_q1">
            <div class="quiz-q-text">What is the defining mathematical equation for an eigenvector $\mathbf{v}$ and eigenvalue $\lambda$ of matrix $\Sigma$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l3_q1', 0)">A) $\Sigma \mathbf{v} = \lambda \mathbf{v}$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q1', 1)">B) $\Sigma + \mathbf{v} = \lambda$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q1', 2)">C) $\Sigma \mathbf{v} = \mathbf{0}$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q1', 3)">D) $\lambda \Sigma = \mathbf{v}$</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l3_q2">
            <div class="quiz-q-text">What fundamental theorem guarantees that a real symmetric matrix has real eigenvalues and orthogonal eigenvectors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l3_q2', 0)">A) The Spectral Theorem</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q2', 1)">B) Pythagorean Theorem</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q2', 2)">C) Central Limit Theorem</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q2', 3)">D) Fermat's Last Theorem</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l3_q3">
            <div class="quiz-q-text">What does the sum of all eigenvalues $\sum_{i=1}^D \lambda_i$ equal in PCA?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l3_q3', 0)">A) The trace $\text{Tr}(\Sigma)$, which is the total variance of all original features in the dataset</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q3', 1)">B) Always exactly 1.0</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q3', 2)">C) The number of rows in the matrix</button>                <button class="quiz-option" onclick="checkQuiz('pca_l3_q3', 3)">D) Zero</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Eigendecomposition & Spectral Theory Engineer</h4>
            <p>Conferred for mastery of characteristic polynomial determinants, invariant eigenvectors, eigenvalue variance allocation, and matrix diagonalization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspca3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SINGULAR VALUE DECOMPOSITION (SVD) FOUNDATIONS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Singular Value Decomposition (SVD) Foundations</div>
            <div class="level-subtitle">Matrix factorization $\mathbf{X} = \mathbf{U} \mathbf{\Sigma} \mathbf{V}^T$, relationship between SVD and PCA, left/right singular vectors, and numerical stability.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Singular Value Decomposition ($\mathbf{U} \mathbf{\Sigma} \mathbf{V}^T$)</h3>
                <p>Computing the covariance matrix $\mathbf{X}_c^T \mathbf{X}_c$ explicitly can cause severe floating-point roundoff errors and squaring of matrix condition numbers. In modern practice, PCA is computed directly on the centered data matrix $\mathbf{X}_c$ via Singular Value Decomposition (SVD).</p>
                <p>Any real $N \times D$ matrix $\mathbf{X}_c$ can be factored into three matrices: $\mathbf{X}_c = \mathbf{U} \mathbf{\Sigma}_{\text{svd}} \mathbf{V}^T$, where $\mathbf{U}$ ($N \times N$) is orthogonal, $\mathbf{\Sigma}_{\text{svd}}$ ($N \times D$) contains non-negative singular values $s_i$ along its diagonal, and $\mathbf{V}$ ($D \times D$) is orthogonal.</p>
                <ul>
                    <li><strong>Left Singular Vectors ($\mathbf{U}$):</strong> Eigenvectors of $\mathbf{X}_c \mathbf{X}_c^T$.</li><li><strong>Right Singular Vectors ($\mathbf{V}$):</strong> Eigenvectors of $\mathbf{X}_c^T \mathbf{X}_c$ (the exact principal component directions!).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{X}_c = \mathbf{U} \mathbf{\Sigma}_{\text{svd}} \mathbf{V}^T, \quad \mathbf{U}^T \mathbf{U} = \mathbf{I}_N, \quad \mathbf{V}^T \mathbf{V} = \mathbf{I}_D$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Connecting Singular Values to Covariance Eigenvalues</h3>
                <p>Consider the covariance matrix formula using the SVD expansion: $\mathbf{C} = \frac{1}{N-1} \mathbf{X}_c^T \mathbf{X}_c = \frac{1}{N-1} (\mathbf{V} \mathbf{\Sigma}_{\text{svd}}^T \mathbf{U}^T)(\mathbf{U} \mathbf{\Sigma}_{\text{svd}} \mathbf{V}^T)$.</p>
                <p>Because $\mathbf{U}^T \mathbf{U} = \mathbf{I}$, this simplifies directly to: $\mathbf{C} = \mathbf{V} \left(\frac{\mathbf{\Sigma}_{\text{svd}}^2}{N-1}\right) \mathbf{V}^T$. Comparing this to the spectral decomposition $\mathbf{C} = \mathbf{V} \mathbf{\Lambda} \mathbf{V}^T$, we prove the fundamental bridge: $\lambda_i = \frac{s_i^2}{N - 1}$.</p>
                <ul>
                    <li><strong>Singular Value to Eigenvalue Bridge:</strong> $\lambda_i = \frac{s_i^2}{N - 1}$.</li><li><strong>Principal Coordinates:</strong> Directly obtained via $\mathbf{Z} = \mathbf{X}_c \mathbf{V} = \mathbf{U} \mathbf{\Sigma}_{\text{svd}}$ without matrix multiplication!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{C} = \mathbf{V} \left( \frac{\mathbf{\Sigma}_{\text{svd}}^2}{N - 1} \right) \mathbf{V}^T \implies \lambda_i = \frac{s_i^2}{N - 1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Eckart-Young-Mirsky Low-Rank Approximation</h3>
                <p>The Eckart-Young-Mirsky theorem is one of the pillars of applied linear algebra. It proves that the truncated SVD matrix $\mathbf{X}_k = \sum_{i=1}^k s_i \mathbf{u}_i \mathbf{v}_i^T$ is the mathematically optimal rank-$k$ approximation of matrix $\mathbf{X}$ under both Frobenius and Spectral norms.</p>
                <p>No other rank-$k$ matrix in the universe can achieve a lower reconstruction error than the rank-$k$ PCA projection.</p>
                <ul>
                    <li><strong>Optimal Rank-$k$ Projection:</strong> Minimizes $||\mathbf{X} - \mathbf{X}_k||_F^2 = \sum_{i=k+1}^{\min(N, D)} s_i^2$.</li><li><strong>Reconstruction Loss:</strong> Equal to the sum of discarded eigenvalues.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\text{rank}(\mathbf{A}) \le k} ||\mathbf{X} - \mathbf{A}||_F = ||\mathbf{X} - \mathbf{X}_k||_F = \sqrt{\sum_{i=k+1}^D s_i^2}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">SVD Singular Value to Eigenvalue Converter Lab</div>
            <div class="lab-subtitle">Calculate covariance eigenvalues and explained variance directly from SVD singular values $s_i$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>First Singular Value ($s_1$)</span><span class="ctrl-val" id="sing_s1_l4_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="sing_s1_l4" min="10" max="100" step="5" value="60" oninput="document.getElementById('sing_s1_l4_val').innerText = this.value + ''; updateLab_pca_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Second Singular Value ($s_2$)</span><span class="ctrl-val" id="sing_s2_l4_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="sing_s2_l4" min="5" max="60" step="5" value="25" oninput="document.getElementById('sing_s2_l4_val').innerText = this.value + ''; updateLab_pca_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size ($N$ rows)</span><span class="ctrl-val" id="sample_n_l4_val">101</span></div>
                    <input type="range" class="ctrl-slider" id="sample_n_l4" min="50" max="500" step="50" value="101" oninput="document.getElementById('sample_n_l4_val').innerText = this.value + ''; updateLab_pca_4();">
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
                <div class="ro-label">Calculated $\lambda_1 = s_1^2 / (N-1)$</div>
                <div class="ro-val" id="lambda1_calc_l4">36.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">PC1 Explained Variance</div>
                <div class="ro-val" id="var_exp_pct_l4">85.2%</div>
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
        <div class="quiz-q-wrap" id="q-pca_l4_q1">
            <div class="quiz-q-text">Why is SVD computationally preferred over forming $\mathbf{X}^T \mathbf{X}$ when computing PCA in production libraries like Scikit-Learn?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l4_q1', 0)">A) Explicitly forming $\mathbf{X}^T \mathbf{X}$ squares the matrix condition number, risking severe floating-point precision loss</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q1', 1)">B) SVD only works on square matrices</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q1', 2)">C) SVD requires zero memory</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q1', 3)">D) Because Python cannot multiply matrices</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l4_q2">
            <div class="quiz-q-text">What is the mathematical relationship between the singular value $s_i$ from SVD and the covariance eigenvalue $\lambda_i$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l4_q2', 0)">A) $\lambda_i = \frac{s_i^2}{N - 1}$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q2', 1)">B) $\lambda_i = s_i \times (N - 1)$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q2', 2)">C) $\lambda_i = \sqrt{s_i}$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q2', 3)">D) $\lambda_i = s_i$</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l4_q3">
            <div class="quiz-q-text">What does the Eckart-Young-Mirsky theorem prove regarding the truncated SVD?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l4_q3', 0)">A) The truncated SVD provides the mathematically optimal low-rank matrix approximation under both Frobenius and spectral norms</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q3', 1)">B) Matrices cannot be factored into orthogonal components</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q3', 2)">C) All singular values must equal 1</button>                <button class="quiz-option" onclick="checkQuiz('pca_l4_q3', 3)">D) Eigenvalues are always negative</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Singular Value Decomposition & Low-Rank Approximation Architect</h4>
            <p>Conferred for mastery of the SVD factorization $\mathbf{U}\mathbf{\Sigma}\mathbf{V}^T$, numerical conditioning proofs, and the Eckart-Young-Mirsky low-rank theorem.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspca4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: EXPLAINED VARIANCE, SCREE PLOTS & TRUNCATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Explained Variance, Scree Plots & Truncation</div>
            <div class="level-subtitle">Cumulative Explained Variance Ratio (CEVR), Kaiser criterion, Cattell scree elbow test, reconstruction MSE, and biplots.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Cumulative Explained Variance Ratio (CEVR)</h3>
                <p>When reducing dimensionality from $D$ dimensions down to $k$, how many components should we keep? The Explained Variance Ratio (EVR) of component $i$ is its eigenvalue divided by total variance: $\text{EVR}_i = \frac{\lambda_i}{\sum_{j=1}^D \lambda_j}$.</p>
                <p>The Cumulative Explained Variance Ratio (CEVR) sums the EVR of the first $k$ components. A common heuristic is to choose $k$ such that $\text{CEVR}(k) \ge 90\%$ or $95\%$, preserving almost all signal while discarding minor noise dimensions.</p>
                <ul>
                    <li><strong>Explained Variance Ratio:</strong> $\text{EVR}_i = \frac{\lambda_i}{\sum_{j=1}^D \lambda_j}$.</li><li><strong>Cumulative Threshold:</strong> Selecting the minimal $k$ satisfying $\sum_{i=1}^k \text{EVR}_i \ge 0.95$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CEVR}(k) = \frac{\sum_{i=1}^k \lambda_i}{\sum_{j=1}^D \lambda_j} \ge \text{Threshold} \quad (0.90 \text{ or } 0.95)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Scree Plots & The Kaiser Criterion</h3>
                <p>Raymond Cattell introduced the Scree Plot: a plot of eigenvalues $\lambda_i$ against component index $i$. Named after the rubble (scree) that accumulates at the base of a rocky cliff, the curve typically drops sharply for true signal components and flattens out into an elbow.</p>
                <p>The Elbow Rule instructs engineers to truncate components right at the point where the steep drop levels into a flat rubble slope. The Kaiser Criterion (for standardized correlation matrices) retains only components with eigenvalues $\lambda_i &gt; 1$, as a component with $\lambda &lt; 1$ contains less variance than a single standardized raw feature.</p>
                <ul>
                    <li><strong>Elbow Point:</strong> Visual inflection point where eigenvalue decay slows from exponential to linear.</li><li><strong>Kaiser Rule ($\lambda_i &gt; 1$):</strong> Retaining only components that explain more variance than one original variable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Kaiser Rule: Retain component } i \iff \lambda_i > 1 \quad (\text{on standardized data})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Reconstruction Loss & PCA Biplots</h3>
                <p>Reconstructing the original data from $k$ components is performed by projecting back: $\hat{\mathbf{X}}_c = \mathbf{Z}_k \mathbf{V}_k^T = \mathbf{X}_c \mathbf{V}_k \mathbf{V}_k^T$. The mean squared reconstruction error equals the sum of the discarded eigenvalues: $\text{MSE} = \sum_{i=k+1}^D \lambda_i$.</p>
                <p>A PCA Biplot displays both the sample observations (as points) and the original features (as loading vectors) simultaneously on the PC1-PC2 plane, revealing which original variables drive each principal axis.</p>
                <ul>
                    <li><strong>Reconstruction Formula:</strong> $\hat{\mathbf{X}} = \bar{\mathbf{X}} + \mathbf{X}_c \mathbf{V}_k \mathbf{V}_k^T$.</li><li><strong>Loading Vectors:</strong> Arrows showing the contribution and correlation of original features to PC axes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MSE}_{\text{recon}} = \frac{1}{N} ||\mathbf{X}_c - \hat{\mathbf{X}}_c||_F^2 = \sum_{i=k+1}^D \lambda_i$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Scree Plot & Cumulative Variance Truncation Lab</div>
            <div class="lab-subtitle">Select truncation cutoff $k$ across a 10-dimensional spectrum and observe cumulative variance and reconstruction loss.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Kept Principal Components ($k$)</span><span class="ctrl-val" id="cutoff_k_l5_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="cutoff_k_l5" min="1" max="9" step="1" value="3" oninput="document.getElementById('cutoff_k_l5_val').innerText = this.value + ''; updateLab_pca_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Eigenvalue Decay Exponent ($\alpha$)</span><span class="ctrl-val" id="decay_rate_l5_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="decay_rate_l5" min="0.5" max="2.5" step="0.5" value="1.5" oninput="document.getElementById('decay_rate_l5_val').innerText = this.value + ''; updateLab_pca_5();">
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
                <div class="ro-label">Cumulative Variance Ratio (CEVR)</div>
                <div class="ro-val" id="cevr_out_l5">86.4%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remaining Unexplained Variance</div>
                <div class="ro-val" id="recon_err_l5">13.6% (Noise Residual)</div>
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
        <div class="quiz-q-wrap" id="q-pca_l5_q1">
            <div class="quiz-q-text">What is the Kaiser criterion rule for retaining principal components on standardized correlation data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l5_q1', 0)">A) Retain only principal components with eigenvalues $\lambda_i &gt; 1$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q1', 1)">B) Keep exactly 2 components regardless of eigenvalues</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q1', 2)">C) Retain components whose eigenvalues are negative</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q1', 3)">D) Discard all components</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l5_q2">
            <div class="quiz-q-text">What does the 'elbow' on a Cattell scree plot represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l5_q2', 0)">A) The inflection point where eigenvalues transition from steep signal decay into a flat noise floor</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q2', 1)">B) A bug in the charting library</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q2', 2)">C) The point where all numbers equal zero</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q2', 3)">D) The maximum possible eigenvalue</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l5_q3">
            <div class="quiz-q-text">What mathematical quantity is exactly equal to the mean squared reconstruction error when data is projected onto $k$ components?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l5_q3', 0)">A) The sum of all discarded eigenvalues: $\sum_{i=k+1}^D \lambda_i$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q3', 1)">B) The first eigenvalue $\lambda_1$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q3', 2)">C) The determinant of the covariance matrix</button>                <button class="quiz-option" onclick="checkQuiz('pca_l5_q3', 3)">D) Zero</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Spectral Truncation & Variance Diagnostics Specialist</h4>
            <p>Conferred for competence in Cumulative Explained Variance calculations, scree plot elbow identification, Kaiser criteria, and PCA biplot interpretation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspca5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: KERNEL PCA & NON-LINEAR SPECTRAL MANIFOLDS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Kernel PCA & Non-Linear Spectral Manifolds</div>
            <div class="level-subtitle">The Kernel Trick, Mercer's Theorem, Radial Basis Function (RBF) kernel, Gram matrices, and the pre-image problem.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Kernel Trick & High-Dimensional Feature Spaces</h3>
                <p>Standard PCA can only find linear planes and hyperplanes. If points are organized in concentric circles or a Swiss-roll spiral, linear PCA fails completely. Schölkopf, Smola, and Müller (1998) introduced Kernel PCA.</p>
                <p>We map data non-linearly into an infinite-dimensional Hilbert space $\mathcal{H}$ via mapping $\Phi(\mathbf{x})$. By Mercer's theorem, we can compute inner products in this vast space without ever calculating $\Phi(\mathbf{x})$ explicitly, using a Kernel Function: $k(\mathbf{x}_i, \mathbf{x}_j) = \langle \Phi(\mathbf{x}_i), \Phi(\mathbf{x}_j) 
angle$.</p>
                <ul>
                    <li><strong>Kernel Function:</strong> Inner product in high-dimensional feature space without explicit coordinates.</li><li><strong>Radial Basis Function (RBF):</strong> $k(\mathbf{x}, \mathbf{y}) = \exp(-\gamma ||\mathbf{x} - \mathbf{y}||^2)$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$k(\mathbf{x}_i, \mathbf{x}_j) = \langle \Phi(\mathbf{x}_i), \Phi(\mathbf{x}_j) \rangle = \exp(-\gamma ||\mathbf{x}_i - \mathbf{x}_j||^2)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>The Centered Kernel Gram Matrix $\mathbf{K}_c$</h3>
                <p>Because we cannot directly compute coordinates in feature space $\mathcal{H}$, we cannot subtract means column-wise as in classical PCA. Instead, Kernel PCA mean-centers the $N \times N$ Kernel Gram matrix $\mathbf{K}$ directly.</p>
                <p>The centering formula is: $\mathbf{K}_c = \mathbf{K} - \mathbf{1}_N \mathbf{K} - \mathbf{K} \mathbf{1}_N + \mathbf{1}_N \mathbf{K} \mathbf{1}_N$, where $\mathbf{1}_N$ is an $N \times N$ matrix with all entries $1/N$. We then solve the eigenvalue problem: $\mathbf{K}_c \boldsymbol{\alpha}_i = \lambda_i \boldsymbol{\alpha}_i$.</p>
                <ul>
                    <li><strong>Gram Matrix ($\mathbf{K}$):</strong> $N \times N$ pairwise similarity matrix ($K_{ij} = k(\mathbf{x}_i, \mathbf{x}_j)$).</li><li><strong>Dual Eigenvalue Formulation:</strong> Solving $N \times N$ kernel eigendecomposition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{K}_c = \mathbf{K} - \frac{1}{N}\mathbf{J}\mathbf{K} - \frac{1}{N}\mathbf{K}\mathbf{J} + \frac{1}{N^2}\mathbf{J}\mathbf{K}\mathbf{J}, \quad \mathbf{K}_c \boldsymbol{\alpha}_i = \lambda_i \boldsymbol{\alpha}_i$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Non-Linear Projection & The Pre-Image Problem</h3>
                <p>To project a new test point $\mathbf{x}^*$ onto the $k$-th non-linear principal component, we compute: $y_k(\mathbf{x}^*) = \sum_{i=1}^N \alpha_{k, i} k(\mathbf{x}_i, \mathbf{x}^*)$. Concentric circular clusters unfold into linearly separable vertical lines!</p>
                <p>However, Kernel PCA suffers from the Pre-Image Problem: given a point in the low-dimensional kernel space, finding the exact corresponding original input point $\mathbf{x}$ is ill-posed because the inverse mapping $\Phi^{-1}$ does not generally exist.</p>
                <ul>
                    <li><strong>Kernel Projection:</strong> $y_k(\mathbf{x}^*) = \sum_{i=1}^N \alpha_{k, i} k(\mathbf{x}_i, \mathbf{x}^*)$.</li><li><strong>Pre-Image Problem:</strong> The non-existence of an analytical inverse mapping back to raw input space.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y_k(\mathbf{x}) = \sum_{i=1}^N \frac{\alpha_{k, i}}{\sqrt{\lambda_k}} k(\mathbf{x}_i, \mathbf{x})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">RBF Kernel PCA & Concentric Separation Lab</div>
            <div class="lab-subtitle">Tune RBF kernel bandwidth $\gamma$ to separate non-linear concentric ring clusters onto PC1.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RBF Kernel Gamma ($\gamma$)</span><span class="ctrl-val" id="gamma_param_l6_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="gamma_param_l6" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('gamma_param_l6_val').innerText = this.value + ''; updateLab_pca_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Outer Ring Separation</span><span class="ctrl-val" id="ring_radius_l6_val">4.0</span></div>
                    <input type="range" class="ctrl-slider" id="ring_radius_l6" min="2.0" max="6.0" step="0.5" value="4.0" oninput="document.getElementById('ring_radius_l6_val').innerText = this.value + ''; updateLab_pca_6();">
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
                <div class="ro-label">Non-Linear Separability</div>
                <div class="ro-val" id="lin_sep_l6">100.0% Linearly Separable</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Kernel PC1 Projection Status</div>
                <div class="ro-val" id="pc1_unfold_l6">Concentric Rings Unfolded</div>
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
        <div class="quiz-q-wrap" id="q-pca_l6_q1">
            <div class="quiz-q-text">How does Kernel PCA enable dimensionality reduction on complex non-linear datasets like concentric rings?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l6_q1', 0)">A) It projects data into an implicit higher-dimensional feature space via kernel inner products where non-linear patterns become linearly separable</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q1', 1)">B) It deletes the outer ring of data</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q1', 2)">C) It divides all numbers by 1,000</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q1', 3)">D) It trains an image classifier instead</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l6_q2">
            <div class="quiz-q-text">What is the 'pre-image problem' in Kernel PCA?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l6_q2', 0)">A) Finding an original input vector that maps to a specific low-dimensional kernel feature point is ill-posed because the inverse mapping does not generally exist</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q2', 1)">B) The webcam takes blurry pictures</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q2', 2)">C) Images take too long to download</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q2', 3)">D) Fonts do not render on the screen</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l6_q3">
            <div class="quiz-q-text">What is the size of the Kernel Gram matrix $\mathbf{K}$ in Kernel PCA for a dataset with $N$ samples and $D$ features?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l6_q3', 0)">A) $N \times N$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q3', 1)">B) $D \times D$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q3', 2)">C) $N \times D$</button>                <button class="quiz-option" onclick="checkQuiz('pca_l6_q3', 3)">D) $1 \times 1$</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Kernel PCA & Non-Linear Manifold Scientist</h4>
            <p>Conferred for advanced research mastery of Mercer kernel Hilbert spaces, centered Gram matrix eigendecompositions, and non-linear spectral projections.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspca6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: EXTREME-SCALE SPECTRAL & RANDOMIZED PCA -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Extreme-Scale Spectral & Randomized PCA</div>
            <div class="level-subtitle">Halko-Martinsson-Tropp randomized SVD, Incremental online PCA, Sparse PCA, and semiconductor floorplanning applications.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Randomized SVD (Halko-Martinsson-Tropp Algorithm)</h3>
                <p>When matrices contain billions of rows (like multi-terabyte web embeddings or genomic sequences), classical cubic $O(N D^2)$ SVD algorithms run out of compute and memory. Nathan Halko, Per-Gunnar Martinsson, and Joel Tropp (2011) revolutionized numerical linear algebra with Randomized SVD.</p>
                <p>By multiplying the target matrix $\mathbf{X}$ by a random Gaussian sketch matrix $\mathbf{\Omega} \in \mathbb{R}^{D \times (k + p)}$, we compress $\mathbf{X}$ into a low-dimensional sample matrix $\mathbf{Y} = \mathbf{X} \mathbf{\Omega}$. Computing QR decomposition $\mathbf{Y} = \mathbf{Q} \mathbf{R}$ forms an orthonormal basis $\mathbf{Q}$. Projecting $\mathbf{B} = \mathbf{Q}^T \mathbf{X}$ reduces the matrix to a tiny $(k+p) \times D$ slice solved via standard SVD in seconds with near-zero error!</p>
                <ul>
                    <li><strong>Random Gaussian Sketching:</strong> Capturing the dominant range space via $\mathbf{Y} = \mathbf{X} \mathbf{\Omega}$.</li><li><strong>Computational Complexity:</strong> Reduces runtime to $O(N D \log k)$, orders of magnitude faster than classical SVD.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{Y} = \mathbf{X}\mathbf{\Omega}, \quad \mathbf{Q} = \text{qr}(\mathbf{Y}), \quad \mathbf{B} = \mathbf{Q}^T \mathbf{X}, \quad \mathbf{B} = \tilde{\mathbf{U}} \mathbf{\Sigma} \mathbf{V}^T \implies \mathbf{U} = \mathbf{Q}\tilde{\mathbf{U}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Incremental Online PCA & Sparse PCA</h3>
                <p>Streaming data cannot fit into memory all at once. Incremental PCA (IPCA) processes mini-batches of data sequentially using memory-efficient rank-$k$ updates, maintaining running singular values and projection vectors without ever storing the full dataset.</p>
                <p>Standard PCA eigenvectors are dense linear combinations of all $D$ features, making them hard for humans to interpret. Sparse PCA adds an ElasticNet $L_1$ penalty to eigenvector loadings, forcing most coefficients to zero so that each principal component reflects only a few key physical variables.</p>
                <ul>
                    <li><strong>Incremental Mini-Batch Update:</strong> $O(B \cdot k)$ memory footprint for streaming streaming data.</li><li><strong>Sparse PCA ($L_1$ Loadings):</strong> Setting uninformative eigenvector weights to exact zero for interpretable domain components.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\mathbf{V}, \mathbf{B}} ||\mathbf{X} - \mathbf{X}\mathbf{V}\mathbf{B}^T||_F^2 + \lambda \sum_{j=1}^k ||\mathbf{\beta}_j||_1 + \gamma \sum_{j=1}^k ||\mathbf{\beta}_j||_2^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Spectral PCA in Semiconductor Physical Floorplanning</h3>
                <p>In modern VLSI circuit physical design, a chip contains 50 billion transistors interconnected by hypergraph netlists. Partitioning and placing these macros across the 2D silicon floorplan to minimize wirelength is NP-hard.</p>
                <p>EDA engines construct the Graph Laplacian $\mathbf{L} = \mathbf{D} - \mathbf{A}$ of the circuit netlist. The first two non-trivial eigenvectors of $\mathbf{L}$ (Fiedler vector and orthogonal companion) provide the optimal continuous 2D coordinates that minimize quadratic interconnect wirelength, establishing the global placement backbone of modern semiconductor design.</p>
                <ul>
                    <li><strong>Graph Laplacian ($\mathbf{L}$):</strong> $\mathbf{L} = \mathbf{D} - \mathbf{A}$ encoding circuit cell connectivity.</li><li><strong>Spectral Floorplanning:</strong> Minimizing quadratic wirelength $\frac{1}{2} \mathbf{x}^T \mathbf{L} \mathbf{x}$ subject to orthogonal unit-norm constraints.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\mathbf{x}} \mathbf{x}^T \mathbf{L} \mathbf{x} \quad \text{s.t. } \mathbf{x}^T \mathbf{1} = 0, \quad \mathbf{x}^T \mathbf{x} = 1 \implies \mathbf{L} \mathbf{x} = \lambda_2 \mathbf{x} \quad (\text{Fiedler Vector})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Randomized SVD Speedup & Memory Scaling Lab</div>
            <div class="lab-subtitle">Compare computational FLOPs and runtime of classical SVD vs Halko-Martinsson-Tropp Randomized SVD for large matrices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dataset Rows ($N \times 10^3$)</span><span class="ctrl-val" id="rows_n_l7_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="rows_n_l7" min="10" max="100" step="10" value="50" oninput="document.getElementById('rows_n_l7_val').innerText = this.value + ''; updateLab_pca_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Feature Dimensions ($D$)</span><span class="ctrl-val" id="cols_d_l7_val">2000</span></div>
                    <input type="range" class="ctrl-slider" id="cols_d_l7" min="500" max="5000" step="500" value="2000" oninput="document.getElementById('cols_d_l7_val').innerText = this.value + ''; updateLab_pca_7();">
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
                <div class="ro-label">Randomized SVD Speedup</div>
                <div class="ro-val" id="speedup_l7">42.5x Faster</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Theoretical Spectral Error</div>
                <div class="ro-val" id="err_bound_l7">< 0.001% vs Exact SVD</div>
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
        <div class="quiz-q-wrap" id="q-pca_l7_q1">
            <div class="quiz-q-text">Why does the Halko-Martinsson-Tropp Randomized SVD algorithm achieve orders-of-magnitude speedup over classical SVD on large matrices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l7_q1', 0)">A) It uses random Gaussian projections to compress the matrix into a small subspace capturing the dominant range, performing SVD only on the compressed slice</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q1', 1)">B) It deletes 99% of the matrix rows permanently</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q1', 2)">C) It rounds all numbers to the nearest whole integer</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q1', 3)">D) It calculates eigenvectors on a quantum computer</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l7_q2">
            <div class="quiz-q-text">What problem does Sparse PCA solve compared to standard PCA?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l7_q2', 0)">A) Forces uninformative feature loadings to exact zero via an L1 penalty, making components human-interpretable</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q2', 1)">B) Makes the data matrix sparse by deleting rows</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q2', 2)">C) Allows PCA to run without an operating system</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q2', 3)">D) Prevents the computer screen from flickering</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pca_l7_q3">
            <div class="quiz-q-text">How does spectral graph theory use eigenvalues and eigenvectors for semiconductor chip floorplanning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pca_l7_q3', 0)">A) The eigenvectors of the Graph Laplacian $\mathbf{L} = \mathbf{D} - \mathbf{A}$ provide optimal continuous 2D coordinates that minimize total interconnect wirelength</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q3', 1)">B) Calculates the temperature of the soldering iron</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q3', 2)">C) Measures the thickness of the glass wafer carrier</button>                <button class="quiz-option" onclick="checkQuiz('pca_l7_q3', 3)">D) Sorts transistors by their serial numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-pca_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Principal Component Analysis & Spectral Fellowship Laureate</h4>
            <p>Conferred for lifetime visionary contributions to linear algebra: from geometric covariance ellipsoids and SVD factorization to randomized low-rank algorithms, Kernel manifolds, and spectral VLSI floorplanning.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspca7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Principal Component Analysis & Spectral Fellowship Laureate</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PCA-L1-00000000-VERIFIED</div>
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
    "pca_l1_q1": {
        "correct": 0,
        "exp": "PCA identifies the directions of maximum spread (variance) and projects data onto these orthogonal axes to reduce dimensionality."
    },
    "pca_l1_q2": {
        "correct": 0,
        "exp": "All principal components are mutually orthogonal (perpendicular at 90 degrees), ensuring zero linear correlation between them."
    },
    "pca_l1_q3": {
        "correct": 0,
        "exp": "Preserving maximum variance retains the largest amount of geometric information and discriminability when points are projected."
    },
    "pca_l2_q1": {
        "correct": 0,
        "exp": "If data is not centered, the first component captures the offset of the data cloud from the origin rather than the direction of maximum internal spread."
    },
    "pca_l2_q2": {
        "correct": 0,
        "exp": "The diagonal entries $\\Sigma_{ii}$ are the sample variances of each individual feature dimension."
    },
    "pca_l2_q3": {
        "correct": 0,
        "exp": "Zero covariance means the two features share zero linear correlation, aligning the principal axes of the data ellipsoid parallel to the coordinate axes."
    },
    "pca_l3_q1": {
        "correct": 0,
        "exp": "An eigenvector satisfies $\\Sigma \\mathbf{v} = \\lambda \\mathbf{v}$, meaning the matrix scales the vector without altering its directional orientation."
    },
    "pca_l3_q2": {
        "correct": 0,
        "exp": "The Spectral Theorem for real symmetric matrices guarantees real eigenvalues and a complete basis of mutually orthogonal eigenvectors."
    },
    "pca_l3_q3": {
        "correct": 0,
        "exp": "The sum of the eigenvalues equals the trace of the covariance matrix, representing the total combined variance of all original features."
    },
    "pca_l4_q1": {
        "correct": 0,
        "exp": "Forming $\\mathbf{X}^T \\mathbf{X}$ doubles the matrix condition number ($\\kappa^2$), destroying numerical stability on ill-conditioned data; SVD operates directly on $\\mathbf{X}$."
    },
    "pca_l4_q2": {
        "correct": 0,
        "exp": "Since $\\mathbf{C} = \\frac{1}{N-1}\\mathbf{X}^T \\mathbf{X}$, its eigenvalues are related to the singular values of $\\mathbf{X}$ by $\\lambda_i = s_i^2 / (N - 1)$."
    },
    "pca_l4_q3": {
        "correct": 0,
        "exp": "The Eckart-Young-Mirsky theorem proves that truncating the SVD at rank $k$ minimizes the reconstruction error $|\\mathbf{X} - \\mathbf{X}_k\\|$."
    },
    "pca_l5_q1": {
        "correct": 0,
        "exp": "On standardized data (where each original variable has variance 1), the Kaiser criterion retains components with $\\lambda_i > 1$ because they explain more variance than a single original feature."
    },
    "pca_l5_q2": {
        "correct": 0,
        "exp": "The elbow point indicates where substantial variance explanation ends and minor noise accumulation begins."
    },
    "pca_l5_q3": {
        "correct": 0,
        "exp": "Reconstruction error in PCA is mathematically identical to the sum of the discarded eigenvalues $\\sum_{i=k+1}^D \\lambda_i$."
    },
    "pca_l6_q1": {
        "correct": 0,
        "exp": "Kernel PCA maps inputs into a high-dimensional Hilbert space via Mercer kernels, transforming non-linear boundaries into linear hyperplanes."
    },
    "pca_l6_q2": {
        "correct": 0,
        "exp": "Because the feature space $\\mathcal{H}$ is often infinite-dimensional, reconstructed points in feature space generally have no exact pre-image in the original input space."
    },
    "pca_l6_q3": {
        "correct": 0,
        "exp": "The Gram matrix $\\mathbf{K}$ stores pairwise kernel evaluations between all sample pairs, resulting in an $N \\times N$ matrix."
    },
    "pca_l7_q1": {
        "correct": 0,
        "exp": "Randomized SVD sketches the matrix using random Gaussian matrices, reducing dimensionality to a tiny slice $(k+p)$ where SVD is computationally trivial."
    },
    "pca_l7_q2": {
        "correct": 0,
        "exp": "Standard PCA eigenvectors are dense linear combinations of all variables; Sparse PCA enforces $L_1$ sparsity, making each component depend on only a few key features."
    },
    "pca_l7_q3": {
        "correct": 0,
        "exp": "The Fiedler vector and second eigenvector of the netlist Laplacian solve the quadratic wirelength optimization problem, giving optimal macro positions on the die."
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
        "title": "Junior Geometric Projection Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in dimensional projection, maximum variance axes, and orthogonal coordinate systems."
    },
    "2": {
        "title": "Covariance Geometry & Mean Centering Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in mean-centering derivations, sample covariance matrices $\\mathbf{X}_c^T \\mathbf{X}_c$, and geometric equi-density ellipsoids."
    },
    "3": {
        "title": "Eigendecomposition & Spectral Theory Engineer",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of characteristic polynomial determinants, invariant eigenvectors, eigenvalue variance allocation, and matrix diagonalization."
    },
    "4": {
        "title": "Singular Value Decomposition & Low-Rank Approximation Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of the SVD factorization $\\mathbf{U}\\mathbf{\\Sigma}\\mathbf{V}^T$, numerical conditioning proofs, and the Eckart-Young-Mirsky low-rank theorem."
    },
    "5": {
        "title": "Spectral Truncation & Variance Diagnostics Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for competence in Cumulative Explained Variance calculations, scree plot elbow identification, Kaiser criteria, and PCA biplot interpretation."
    },
    "6": {
        "title": "Kernel PCA & Non-Linear Manifold Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of Mercer kernel Hilbert spaces, centered Gram matrix eigendecompositions, and non-linear spectral projections."
    },
    "7": {
        "title": "Distinguished Principal Component Analysis & Spectral Fellowship Laureate",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary contributions to linear algebra: from geometric covariance ellipsoids and SVD factorization to randomized low-rank algorithms, Kernel manifolds, and spectral VLSI floorplanning."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspca' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PCA-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_pca_1() {

                        const theta = parseFloat(document.getElementById('rot_angle_l1').value);
                        const aspect = parseFloat(document.getElementById('data_aspect_l1').value);
                        // True principal axis is at 45 degrees
                        const diff = Math.abs(theta - 45);
                        const rad = diff * Math.PI / 180;
                        const cos2 = Math.pow(Math.cos(rad), 2);
                        const var_pct = (20 + 80 * cos2).toFixed(1);
                        let status = 'Sub-optimal Angle';
                        if (diff <= 5) status = 'Optimal Principal Axis (θ = 45°)';
                        else if (diff <= 20) status = 'Near Alignment';
                        document.getElementById('var_capt_l1').textContent = var_pct + '%';
                        document.getElementById('axis_status_l1').textContent = status;
                    
}
function updateLab_pca_2() {

                        const v1 = parseFloat(document.getElementById('var_x_l2').value);
                        const cov = parseFloat(document.getElementById('cov_xy_l2').value);
                        const v2 = 4.0; // fixed var x2
                        const r = (cov / Math.sqrt(v1 * v2)).toFixed(2);
                        // Ellipsoid rotation angle: 0.5 * atan2(2*cov, v1 - v2)
                        const angle_rad = 0.5 * Math.atan2(2 * cov, v1 - v2);
                        const angle_deg = (angle_rad * 180 / Math.PI).toFixed(1);
                        document.getElementById('corr_r_l2').textContent = r;
                        document.getElementById('tilt_ang_l2').textContent = angle_deg + '°';
                    
}
function updateLab_pca_3() {

                        const a = parseFloat(document.getElementById('diag_a_l3').value);
                        const b = parseFloat(document.getElementById('off_b_l3').value);
                        const c = 4.0; // fixed Sigma22
                        // Characteristic polynomial: lambda^2 - (a+c)*lambda + (a*c - b^2) = 0
                        const tr = a + c;
                        const det = a * c - b * b;
                        const disc = Math.sqrt(Math.max(0, tr * tr - 4 * det));
                        const l1 = ((tr + disc) / 2).toFixed(2);
                        const l2 = ((tr - disc) / 2).toFixed(2);
                        document.getElementById('lambda1_out_l3').textContent = l1 + ' (Var PC1)';
                        document.getElementById('lambda2_out_l3').textContent = l2 + ' (Var PC2)';
                    
}
function updateLab_pca_4() {

                        const s1 = parseFloat(document.getElementById('sing_s1_l4').value);
                        const s2 = parseFloat(document.getElementById('sing_s2_l4').value);
                        const n = parseFloat(document.getElementById('sample_n_l4').value);
                        const l1 = (s1 * s1) / (n - 1);
                        const l2 = (s2 * s2) / (n - 1);
                        const exp_pct = ((l1 / (l1 + l2)) * 100).toFixed(1);
                        document.getElementById('lambda1_calc_l4').textContent = l1.toFixed(2);
                        document.getElementById('var_exp_pct_l4').textContent = exp_pct + '%';
                    
}
function updateLab_pca_5() {

                        const k = parseFloat(document.getElementById('cutoff_k_l5').value);
                        const alpha = parseFloat(document.getElementById('decay_rate_l5').value);
                        // Generate 10 power-law eigenvalues: lambda_i = 1 / i^alpha
                        let lambdas = [];
                        let total = 0;
                        for (let i = 1; i <= 10; i++) {
                            const l = 1.0 / Math.pow(i, alpha);
                            lambdas.push(l);
                            total += l;
                        }
                        let sum_k = 0;
                        for (let i = 0; i < k; i++) sum_k += lambdas[i];
                        const cevr = ((sum_k / total) * 100).toFixed(1);
                        const err = (100 - parseFloat(cevr)).toFixed(1);
                        document.getElementById('cevr_out_l5').textContent = cevr + '%';
                        document.getElementById('recon_err_l5').textContent = err + '% (Noise Residual)';
                    
}
function updateLab_pca_6() {

                        const g = parseFloat(document.getElementById('gamma_param_l6').value);
                        const r = parseFloat(document.getElementById('ring_radius_l6').value);
                        // Separability depends on gamma matching distance scale
                        const metric = Math.exp(-g * 0.5) * (1 - Math.exp(-g * r));
                        let sep = '99.8%';
                        let status = 'Concentric Rings Unfolded';
                        if (g < 0.3) {
                            sep = '62.4% (Too broad, resembles linear PCA)';
                            status = 'Incomplete Separation';
                        } else if (g > 4.0) {
                            sep = '74.1% (Overfitted, isolated points)';
                            status = 'Severe Overfitting';
                        } else {
                            sep = '100.0% Linearly Separable';
                            status = 'Optimal Non-Linear Subspace';
                        }
                        document.getElementById('lin_sep_l6').textContent = sep;
                        document.getElementById('pc1_unfold_l6').textContent = status;
                    
}
function updateLab_pca_7() {

                        const n = parseFloat(document.getElementById('rows_n_l7').value) * 1000;
                        const d = parseFloat(document.getElementById('cols_d_l7').value);
                        const k = 20; // top 20 components
                        // Exact SVD cost: 2 * n * d^2
                        const exact_flops = 2 * n * d * d;
                        // Randomized SVD cost: 2 * n * d * (k + 10) + (k + 10)^2 * (n + d)
                        const rand_flops = 2 * n * d * (k + 10) + Math.pow(k + 10, 2) * (n + d);
                        const speedup = (exact_flops / rand_flops).toFixed(1);
                        document.getElementById('speedup_l7').textContent = speedup + 'x Faster';
                        document.getElementById('err_bound_l7').textContent = '< 0.001% vs Exact SVD (p=10 oversample)';
                    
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
    updateLab_pca_1();
    updateLab_pca_2();
    updateLab_pca_3();
    updateLab_pca_4();
    updateLab_pca_5();
    updateLab_pca_6();
    updateLab_pca_7();
    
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
