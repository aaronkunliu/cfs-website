<?php
// CFS Divergence and Curl
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Divergence and Curl | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Divergence and Curl: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Divergence measures local source or sink behavior (nabla . F). Curl measures local rotational circulation (nabla x F). The Laplacian nabla^2 f appears in heat, diffusion, potential, and wave physics.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusdivergencecurl.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Divergence and Curl | CFS Masterclasses">
    <meta property="og:description" content="Divergence measures local source or sink behavior (nabla . F). Curl measures local rotational circulation (nabla x F). The Laplacian nabla^2 f appears in heat, diffusion, potential, and wave physics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusdivergencecurl.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusdivergencecurl.php" style="color: #76b900; font-weight: 700;">Divergence and Curl <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Sources, Circulation, Vortex & Laplacian
    </div>
    <h1>Divergence and Curl</h1>
    <p>Divergence measures local source or sink behavior (nabla . F). Curl measures local rotational circulation (nabla x F). The Laplacian nabla^2 f appears in heat, diffusion, potential, and wave physics.</p>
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

<!-- LEVEL 1: THE DIVERGENCE OPERATOR AS FLUX DENSITY (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Divergence Operator as Flux Density (Tier 1)</div>
            <div class="level-subtitle">Measuring net outward flux per unit volume: positive for sources, negative for sinks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Divergence Operator as Flux Density</h3>
                <p>Divergence measures the net outward flux of a vector field per unit volume at a point, a scalar quantity obtained by summing the rate of change of each vector component with respect to its own corresponding coordinate direction, a specific combination that physically represents how strongly a point acts as a source, positive divergence, or a sink, negative divergence, of the field.</p>
                <p>This source-or-sink interpretation is not a loose metaphor but the precise physical content of the mathematical definition, since the divergence theorem, relating divergence integrated over a volume to flux integrated over that volume's bounding surface, formally establishes that divergence genuinely measures how much field is being created or destroyed within an infinitesimally small region surrounding each point.</p>
                <ul>
                    <li><strong>Divergence as Net Outward Flux Per Unit Volume: Divergence sums the rate of change of each vector component with respect to its own coordinate direction, a specific combination that physically represents net outward flux per unit volume at a point.</li><li><strong>The Divergence Theorem Formalizes the Source-Sink Interpretation: The divergence theorem, relating volume-integrated divergence to surface-integrated flux, formally establishes that divergence genuinely measures field creation or destruction within an infinitesimal region, not a loose metaphor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\cdot\mathbf{F} = \frac{\partial F_x}{\partial x} + \frac{\partial F_y}{\partial y} + \frac{\partial F_z}{\partial z}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Divergence Operator as Flux Density</h3>
                <p>Symbolically computing divergence for a vector field expressed in a non-rectangular coordinate system, such as cylindrical or spherical coordinates, requires a modified formula that explicitly incorporates the scale factors established in the coordinate transformations masterclass, since the simple sum-of-partial-derivatives formula valid in rectangular coordinates does not directly generalize without accounting for how the coordinate basis vectors themselves change direction from point to point.</p>
                <p>The divergence theorem's symbolic power lies in converting a potentially difficult volume integral of a divergence expression into a surface integral of the original field's flux, or vice versa, a bidirectional symbolic tool engineers exploit by choosing whichever side of the equation is easier to actually compute for a given field and geometry, rather than being forced to always compute the integral as originally posed.</p>
                <ul>
                    <li><strong>Curvilinear Divergence Requires Scale-Factor Correction: Computing divergence in cylindrical or spherical coordinates requires a modified formula incorporating scale factors, since the basis vectors themselves change direction from point to point, unlike the simple rectangular formula.</li><li><strong>Divergence Theorem Enables Choosing the Easier Integral: The divergence theorem's bidirectional conversion between volume and surface integrals lets engineers choose whichever side is easier to compute for a given field and geometry, rather than being forced into one fixed approach.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\oint_S \mathbf{F}\cdot d\mathbf{A} = \int_V (\nabla\cdot\mathbf{F})\,dV \quad \text{(Divergence Theorem)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Divergence Operator as Flux Density</h3>
                <p>Gauss's law in TCAD electrostatic simulation is literally a direct statement about electric field divergence, asserting that the divergence of the electric displacement field equals local free charge density, meaning TCAD solvers computing electric field distributions inside a semiconductor device are, at the mathematical level, directly solving for a field whose divergence is constrained to exactly match the device's doping profile at every single point.</p>
                <p>Current continuity in device simulation similarly relies on a divergence relationship, stating that current density's divergence equals the negative rate of local charge accumulation, a constraint TCAD solvers enforce directly when computing steady-state or transient current flow through a device, since violating this divergence relationship anywhere in the simulation domain would correspond to physically impossible charge spontaneously appearing or vanishing.</p>
                <ul>
                    <li><strong>Gauss's Law as a Direct Divergence Statement: Gauss's law asserts that electric displacement field divergence equals local free charge density, meaning TCAD electrostatic solvers directly solve for a field whose divergence matches the device's doping profile at every point.</li><li><strong>Current Continuity Enforces a Charge-Conservation Divergence Constraint: Current density's divergence equals the negative rate of local charge accumulation, a constraint TCAD solvers enforce since violating it would correspond to physically impossible spontaneous charge creation or destruction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\cdot\mathbf{D} = \rho_{free}; \quad \nabla\cdot\mathbf{J} = -\frac{\partial\rho}{\partial t}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Divergence, Curl & Laplacian Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying divergence operator, curl operator, Laplacian, irrotational/solenoidal fields, and Helmholtz decomposition conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source Intensity Div</span><span class="ctrl-val" id="calculusdivergencecurl_l1_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l1_c1" min="-5.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdivergencecurl_l1_c1_val').innerText = this.value + ''; updateLab_calculusdivergencecurl_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vortex Rotation Curl</span><span class="ctrl-val" id="calculusdivergencecurl_l1_c2_val">1.5rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l1_c2" min="-5.0" max="5.0" step="0.5" value="1.5" oninput="document.getElementById('calculusdivergencecurl_l1_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdivergencecurl_1();">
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
                <div class="ro-label">Divergence nabla . F</div>
                <div class="ro-val" id="calculusdivergencecurl_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curl Vector ||nabla x F||</div>
                <div class="ro-val" id="calculusdivergencecurl_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l1_q1">
            <div class="quiz-q-text">Why does positive divergence at a point indicate the point acts as a source of the field?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q1', 0)">A) Divergence sums the rate of change of each vector component with respect to its own coordinate direction, a combination that physically represents net outward flux per unit volume, with positive values meaning field flows outward</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q1', 1)">B) Positive divergence always indicates a point is acting as a sink, absorbing field rather than producing it</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q1', 2)">C) Divergence has no actual physical relationship to whether a point acts as a source or sink of a vector field</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q1', 3)">D) Divergence is always exactly zero at every point regardless of whether the field has any sources or sinks</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l1_q2">
            <div class="quiz-q-text">Why does the divergence theorem formally establish that divergence genuinely measures field creation or destruction rather than merely resembling it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q2', 0)">A) The theorem relates divergence integrated over a volume to flux integrated over that volume's bounding surface, formally connecting the local divergence value to how much field is actually created or destroyed in an infinitesimal region</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q2', 1)">B) The divergence theorem has no actual mathematical relationship to flux or to how much field is created or destroyed</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q2', 2)">C) Divergence is purely an abstract symbolic quantity with no genuine physical interpretation as flux density at all</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q2', 3)">D) The divergence theorem only ever applies to fields that are already known to have zero divergence everywhere</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l1_q3">
            <div class="quiz-q-text">Why is Gauss's law in TCAD electrostatic simulation literally a direct statement about electric field divergence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q3', 0)">A) Gauss's law asserts that the divergence of the electric displacement field equals local free charge density, meaning TCAD solvers directly solve for a field whose divergence is constrained to match the device's doping profile</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q3', 1)">B) Gauss's law has no actual mathematical relationship to the divergence of any electric field in a semiconductor device</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q3', 2)">C) TCAD electrostatic solvers never actually need to account for any divergence constraint when computing electric fields</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l1_q3', 3)">D) The electric displacement field's divergence is always exactly zero regardless of the device's actual doping profile</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Divergence and Curl Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the divergence operator as flux density and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdivcu1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: INCOMPRESSIBLE AND SOLENOIDAL VECTOR FIELDS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Incompressible and Solenoidal Vector Fields (Tier 2)</div>
            <div class="level-subtitle">Fields with identically zero divergence everywhere: lines of flux form unbroken closed loops.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Incompressible and Solenoidal Vector Fields</h3>
                <p>A vector field whose divergence vanishes identically everywhere is called solenoidal, a structural property meaning the field has no sources or sinks anywhere, so whatever flux enters any closed region must exactly equal the flux leaving it, a direct consequence of the divergence theorem established in the prior level applied to a field whose divergence is identically zero.</p>
                <p>Incompressible fluid flow is the archetypal physical example of a solenoidal field, where the fluid velocity's zero divergence physically expresses mass conservation for a fluid of constant density, since fluid cannot accumulate or deplete at any point without either compressing, changing density, or without that point acting as an impossible physical source or sink of mass.</p>
                <ul>
                    <li><strong>Zero Divergence Means No Sources or Sinks Anywhere: A solenoidal field's identically vanishing divergence means whatever flux enters any closed region must exactly equal the flux leaving it, a direct consequence of the divergence theorem applied to a zero-divergence field.</li><li><strong>Incompressible Flow as the Archetypal Solenoidal Example: Incompressible fluid velocity's zero divergence physically expresses mass conservation for constant-density fluid, since mass cannot accumulate or deplete at any point without compression or an impossible source or sink.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\cdot\mathbf{v} = 0 \quad \text{(solenoidal / incompressible condition)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Incompressible and Solenoidal Vector Fields</h3>
                <p>Every solenoidal vector field can be symbolically represented as the curl of some other vector field, called a vector potential, a representation whose validity is guaranteed by a foundational vector calculus identity stating that the divergence of any curl is always automatically zero, meaning constructing a field as a curl is a symbolic shortcut that automatically, and for free, guarantees the resulting field is solenoidal without any separate verification step.</p>
                <p>This curl-of-a-vector-potential representation is not unique, since adding the gradient of any arbitrary scalar function to the vector potential leaves the resulting curl, and therefore the physical field, completely unchanged, a symbolic freedom called gauge freedom that engineers exploit deliberately to choose the mathematically most convenient vector potential representation for a given problem without altering the actual physical field being represented.</p>
                <ul>
                    <li><strong>Curl of a Vector Potential Automatically Guarantees Solenoidal: Representing a solenoidal field as the curl of a vector potential is guaranteed valid by the identity that divergence of any curl is automatically zero, requiring no separate verification that the result is solenoidal.</li><li><strong>Gauge Freedom Allows Choosing the Most Convenient Potential: Adding the gradient of any scalar function to the vector potential leaves the physical field unchanged, a gauge freedom engineers exploit to choose the mathematically most convenient representation for a given problem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{B} = \nabla\times\mathbf{A}, \quad \nabla\cdot(\nabla\times\mathbf{A}) \equiv 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Incompressible and Solenoidal Vector Fields</h3>
                <p>Magnetic field simulation for integrated spiral inductors and on-chip transformers exploits the solenoidal structure of the magnetic field directly, since magnetic field is always exactly divergence-free as a fundamental physical law, meaning TCAD magnetic field solvers can always represent the computed field as the curl of a vector potential, a representational choice that simplifies the numerical solution by reducing the number of independent scalar unknowns the solver must track.</p>
                <p>Cleanroom cleanroom airflow design for particle-free laminar flow explicitly targets a solenoidal, divergence-free velocity field within the incompressible-flow approximation valid at cleanroom air speeds, since any local divergence in the airflow pattern would indicate an unwanted local air accumulation or depletion zone, a flow defect that could trap or redistribute particles in ways that compromise the cleanroom's particle control specification.</p>
                <ul>
                    <li><strong>Magnetic Vector Potential Simplifies Inductor Field Solvers: Magnetic field simulation for spiral inductors exploits that magnetic field is always exactly divergence-free, letting TCAD solvers represent it as a curl of a vector potential, reducing independent scalar unknowns to track.</li><li><strong>Divergence-Free Airflow as a Cleanroom Particle Control Target: Cleanroom laminar airflow design explicitly targets a solenoidal, divergence-free velocity field, since local divergence would indicate air accumulation or depletion zones that could trap or redistribute particles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\cdot\mathbf{B} = 0 \;\text{(always)}; \quad \nabla\cdot\mathbf{v}_{air} \approx 0 \;\text{(target for laminar cleanroom flow)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Divergence, Curl & Laplacian Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying divergence operator, curl operator, Laplacian, irrotational/solenoidal fields, and Helmholtz decomposition conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source Intensity Div</span><span class="ctrl-val" id="calculusdivergencecurl_l2_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l2_c1" min="-5.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdivergencecurl_l2_c1_val').innerText = this.value + ''; updateLab_calculusdivergencecurl_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vortex Rotation Curl</span><span class="ctrl-val" id="calculusdivergencecurl_l2_c2_val">1.5rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l2_c2" min="-5.0" max="5.0" step="0.5" value="1.5" oninput="document.getElementById('calculusdivergencecurl_l2_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdivergencecurl_2();">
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
                <div class="ro-label">Divergence nabla . F</div>
                <div class="ro-val" id="calculusdivergencecurl_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curl Vector ||nabla x F||</div>
                <div class="ro-val" id="calculusdivergencecurl_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l2_q1">
            <div class="quiz-q-text">Why does a solenoidal field's zero divergence mean flux entering any closed region must exactly equal flux leaving it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q1', 0)">A) This is a direct consequence of the divergence theorem applied to a field whose divergence is identically zero, since the theorem relates net flux through a closed surface to the enclosed divergence, which vanishes here</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q1', 1)">B) Solenoidal fields never actually have any relationship to flux entering or leaving any closed region of space</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q1', 2)">C) A zero-divergence field always has unequal flux entering and leaving any closed region it passes through</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q1', 3)">D) The divergence theorem has no actual applicability to fields that are specifically classified as solenoidal</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l2_q2">
            <div class="quiz-q-text">Why does representing a field as the curl of a vector potential automatically guarantee that field is solenoidal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q2', 0)">A) A foundational vector calculus identity states that the divergence of any curl is always automatically zero, so constructing a field as a curl guarantees solenoidal behavior for free, with no separate verification needed</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q2', 1)">B) Representing a field as a curl of a vector potential has no actual guaranteed relationship to whether that field is solenoidal</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q2', 2)">C) The divergence of a curl is always some nonzero value that must be separately checked before assuming solenoidal behavior</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q2', 3)">D) Vector potentials can only ever represent fields that are already independently confirmed to have zero divergence</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l2_q3">
            <div class="quiz-q-text">Why can TCAD magnetic field solvers for spiral inductors always represent the computed field as the curl of a vector potential?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q3', 0)">A) Magnetic field is always exactly divergence-free as a fundamental physical law, meaning it can always be represented as a curl, a representational choice that reduces the number of independent scalar unknowns the solver must track</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q3', 1)">B) Magnetic field in spiral inductors is never actually divergence-free, making the vector potential representation invalid</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q3', 2)">C) TCAD magnetic field solvers never actually use any vector potential representation when solving for inductor fields</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l2_q3', 3)">D) Representing magnetic field as a curl of a vector potential always increases rather than decreases solver complexity</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Divergence and Curl Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in incompressible and solenoidal vector fields and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdivcu2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE CURL OPERATOR AS CIRCULATION DENSITY (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Curl Operator as Circulation Density (Tier 3)</div>
            <div class="level-subtitle">Measuring rotational circulation per unit area around normal direction via cross product.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Curl Operator as Circulation Density</h3>
                <p>Curl measures the local rotational tendency of a vector field at a point, a vector-valued quantity, unlike divergence's scalar output, whose direction indicates the axis around which the field locally rotates and whose magnitude indicates how strongly that local rotation occurs, computed symbolically through a specific antisymmetric combination of partial derivatives of the field's components.</p>
                <p>Stokes' theorem, relating curl integrated over a surface to the field's circulation integrated around that surface's bounding closed curve, formally establishes curl's circulation-density interpretation exactly as rigorously as the divergence theorem established divergence's flux-density interpretation in the prior level, meaning curl genuinely measures circulation density rather than merely resembling it metaphorically.</p>
                <ul>
                    <li><strong>Curl as a Vector-Valued Local Rotation Measure: Curl's direction indicates the axis of local rotation and its magnitude indicates rotation strength, a vector-valued quantity computed through a specific antisymmetric combination of partial derivatives, unlike divergence's scalar output.</li><li><strong>Stokes' Theorem Formalizes Curl as Genuine Circulation Density: Stokes' theorem, relating surface-integrated curl to boundary-circulation, formally establishes curl's circulation-density interpretation as rigorously as the divergence theorem did for flux density, not merely metaphorically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\times\mathbf{F} = \left(\frac{\partial F_z}{\partial y}-\frac{\partial F_y}{\partial z}\right)\hat{i} + \left(\frac{\partial F_x}{\partial z}-\frac{\partial F_z}{\partial x}\right)\hat{j} + \left(\frac{\partial F_y}{\partial x}-\frac{\partial F_x}{\partial y}\right)\hat{k}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Curl Operator as Circulation Density</h3>
                <p>Symbolically computing curl via the determinant of a formal matrix combining unit vectors, partial derivative operators, and field components is a mnemonic device that correctly reproduces the antisymmetric partial-derivative combination defining curl, a notational trick exploiting the structural similarity between curl's defining formula and an ordinary three-by-three determinant expansion, even though the matrix itself contains operators rather than ordinary numbers.</p>
                <p>Stokes' theorem's symbolic power, exactly analogous to the divergence theorem's power established in the prior level, lies in converting a surface integral of curl into a line integral of the original field around that surface's boundary, or vice versa, letting engineers choose whichever representation is computationally simpler for a specific field and geometry rather than being locked into computing the problem as originally stated.</p>
                <ul>
                    <li><strong>Determinant Mnemonic Correctly Reproduces the Curl Formula: Computing curl via a formal determinant combining unit vectors, derivative operators, and field components is a mnemonic exploiting structural similarity to an ordinary determinant, despite containing operators rather than numbers.</li><li><strong>Stokes' Theorem Enables Choosing Surface vs. Line Integral Form: Stokes' theorem's bidirectional conversion between surface-integrated curl and boundary line-integral circulation lets engineers choose whichever representation is computationally simpler for a given field and geometry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\oint_C \mathbf{F}\cdot d\mathbf{l} = \int_S (\nabla\times\mathbf{F})\cdot d\mathbf{A} \quad \text{(Stokes' Theorem)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Curl Operator as Circulation Density</h3>
                <p>Faraday's law in TCAD electromagnetic simulation directly expresses curl, stating that the curl of the electric field equals the negative time derivative of magnetic flux density, meaning any time-varying magnetic field inside or around an IC package necessarily induces a rotational, nonzero-curl electric field component, a direct physical mechanism behind electromagnetic interference coupling between adjacent on-chip or on-package signal traces.</p>
                <p>Eddy current formation in a conductive heat spreader or shielding layer exposed to a time-varying magnetic field, a parasitic effect relevant to package-level thermal and electromagnetic co-design, is a direct physical manifestation of this same curl-driven induced electric field, since the induced rotational electric field drives real circulating currents within any conductive material present, currents TCAD package simulation must account for in both thermal and signal integrity analysis.</p>
                <ul>
                    <li><strong>Faraday's Law as a Direct Curl Statement Driving EMI Coupling: Faraday's law states curl of electric field equals negative time-derivative of magnetic flux density, meaning time-varying magnetic fields induce rotational electric fields, a direct mechanism behind EMI coupling between signal traces.</li><li><strong>Eddy Currents as a Physical Manifestation of Induced Curl: Eddy current formation in a conductive heat spreader exposed to a time-varying magnetic field is a direct manifestation of curl-driven induced electric field, driving real circulating currents TCAD package simulation must account for.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\times\mathbf{E} = -\frac{\partial\mathbf{B}}{\partial t}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Divergence, Curl & Laplacian Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying divergence operator, curl operator, Laplacian, irrotational/solenoidal fields, and Helmholtz decomposition conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source Intensity Div</span><span class="ctrl-val" id="calculusdivergencecurl_l3_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l3_c1" min="-5.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdivergencecurl_l3_c1_val').innerText = this.value + ''; updateLab_calculusdivergencecurl_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vortex Rotation Curl</span><span class="ctrl-val" id="calculusdivergencecurl_l3_c2_val">1.5rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l3_c2" min="-5.0" max="5.0" step="0.5" value="1.5" oninput="document.getElementById('calculusdivergencecurl_l3_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdivergencecurl_3();">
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
                <div class="ro-label">Divergence nabla . F</div>
                <div class="ro-val" id="calculusdivergencecurl_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curl Vector ||nabla x F||</div>
                <div class="ro-val" id="calculusdivergencecurl_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l3_q1">
            <div class="quiz-q-text">Why does curl, unlike divergence, produce a vector-valued rather than scalar-valued output?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q1', 0)">A) Curl's direction indicates the axis around which the field locally rotates and its magnitude indicates how strongly that rotation occurs, requiring a vector to capture both pieces of information simultaneously</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q1', 1)">B) Curl is always exactly identical to divergence in both its mathematical structure and its physical interpretation</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q1', 2)">C) A scalar value is always sufficient to fully capture any local rotational tendency a vector field might exhibit</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q1', 3)">D) Curl has no actual relationship to the axis or strength of any local rotational tendency in a vector field</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l3_q2">
            <div class="quiz-q-text">Why does Stokes' theorem formally establish curl as a genuine measure of circulation density rather than a metaphorical one?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q2', 0)">A) Stokes' theorem relates curl integrated over a surface to the field's circulation integrated around that surface's bounding closed curve, rigorously connecting curl to actual measured circulation</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q2', 1)">B) Stokes' theorem has no actual mathematical relationship to curl or to any circulation integral around a closed curve</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q2', 2)">C) Curl is purely an abstract symbolic quantity with no genuine physical interpretation as circulation density at all</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q2', 3)">D) Stokes' theorem only ever applies to fields that are already known to have zero curl everywhere in their domain</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l3_q3">
            <div class="quiz-q-text">Why does a time-varying magnetic field inside an IC package necessarily induce a rotational electric field component?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q3', 0)">A) Faraday's law directly states that curl of the electric field equals the negative time derivative of magnetic flux density, meaning a time-varying magnetic field necessarily produces a nonzero-curl, rotational electric field</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q3', 1)">B) Faraday's law has no actual mathematical relationship to the curl of the electric field in any electromagnetic system</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q3', 2)">C) Time-varying magnetic fields never actually produce any rotational component in a surrounding electric field</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l3_q3', 3)">D) A nonzero-curl electric field can only ever arise from a static, unchanging magnetic field configuration</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Divergence and Curl Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the curl operator as circulation density and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdivcu3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: IRROTATIONAL VECTOR FIELDS AND EXACT DIFFERENTIALS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Irrotational Vector Fields and Exact Differentials (Tier 4)</div>
            <div class="level-subtitle">Fields with identically zero curl everywhere, admitting a scalar potential function.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Irrotational Vector Fields and Exact Differentials</h3>
                <p>A vector field whose curl vanishes identically everywhere is called irrotational, a structural property meaning the field has no local rotational tendency anywhere, and such a field can always be expressed as the gradient of some scalar potential function, a representation guaranteed valid by a foundational vector calculus identity stating that the curl of any gradient is always automatically zero.</p>
                <p>This gradient representation is what makes an irrotational field's line integral path-independent, depending only on the integral's starting and ending points rather than on the specific path taken between them, a property directly equivalent to the exact differential concept from multivariable calculus, since a path-independent line integral is precisely what it means for the field's components to form an exact differential.</p>
                <ul>
                    <li><strong>Zero Curl Guarantees Representation as a Gradient: An irrotational field's identically vanishing curl guarantees it can be expressed as the gradient of a scalar potential, validated by the identity that curl of any gradient is automatically zero.</li><li><strong>Gradient Representation Makes Line Integrals Path-Independent: An irrotational field's gradient representation makes its line integral path-independent, a property directly equivalent to the field's components forming an exact differential in multivariable calculus.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{F} = \nabla\phi, \quad \nabla\times(\nabla\phi) \equiv 0, \quad \int_C \mathbf{F}\cdot d\mathbf{l} = \phi(\text{end})-\phi(\text{start})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Irrotational Vector Fields and Exact Differentials</h3>
                <p>Symbolically testing whether a given vector field is irrotational requires computing all three components of its curl directly from the defining antisymmetric partial-derivative formula and confirming each component evaluates to exactly zero everywhere in the domain, a mechanical verification step that must precede attempting to find a scalar potential, since a nonzero curl anywhere makes finding such a potential impossible rather than merely inconvenient.</p>
                <p>Once irrotationality is symbolically confirmed, recovering the actual scalar potential function requires integrating each component of the field with respect to its corresponding coordinate, then comparing and reconciling the resulting partial expressions to determine the integration constants that make all component integrations mutually consistent, a systematic symbolic reconstruction procedure that works precisely because the irrotationality condition guarantees such a consistent reconciliation is always achievable.</p>
                <ul>
                    <li><strong>Mandatory Curl-Zero Verification Before Seeking a Potential: Testing irrotationality requires confirming all three curl components evaluate to exactly zero everywhere, a necessary verification since a nonzero curl anywhere makes finding a scalar potential genuinely impossible, not merely inconvenient.</li><li><strong>Systematic Reconstruction of the Scalar Potential: Recovering the scalar potential requires integrating each field component and reconciling the resulting expressions to determine consistent integration constants, a reconstruction guaranteed achievable precisely because irrotationality holds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi(x,y,z) = \int F_x\,dx + g(y,z), \quad \text{reconcile via } \frac{\partial \phi}{\partial y}=F_y, \frac{\partial \phi}{\partial z}=F_z$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Irrotational Vector Fields and Exact Differentials</h3>
                <p>Electrostatic fields in any static, charge-driven TCAD device simulation are always irrotational by fundamental physical law in the absence of time-varying magnetic fields, a property that directly justifies the standard TCAD practice of solving for an electric potential function first and then computing the electric field as that potential's gradient, rather than attempting to solve for the three-component electric field vector directly.</p>
                <p>Steady, inviscid airflow in a cleanroom HVAC duct design, modeled as an irrotational velocity field in regions away from boundary layers, similarly justifies using a velocity potential function for rapid computational fluid dynamics estimates, a simplification engineers exploit specifically because the irrotational assumption, when physically valid, converts a full three-component vector field problem into a much simpler single scalar potential problem.</p>
                <ul>
                    <li><strong>Electrostatic Potential-First Solving Justified by Irrotationality: Static electrostatic fields are always irrotational, directly justifying the standard TCAD practice of solving for a scalar electric potential first, then computing the electric field as its gradient, rather than solving the vector field directly.</li><li><strong>Velocity Potential Simplification for Cleanroom HVAC Airflow: Steady, inviscid cleanroom HVAC airflow modeled as irrotational away from boundary layers justifies using a scalar velocity potential, converting a full vector field problem into a much simpler scalar problem for rapid CFD estimates.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{E} = -\nabla\phi \quad \text{(valid since } \nabla\times\mathbf{E}=0 \text{ in electrostatics)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Divergence, Curl & Laplacian Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying divergence operator, curl operator, Laplacian, irrotational/solenoidal fields, and Helmholtz decomposition conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source Intensity Div</span><span class="ctrl-val" id="calculusdivergencecurl_l4_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l4_c1" min="-5.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdivergencecurl_l4_c1_val').innerText = this.value + ''; updateLab_calculusdivergencecurl_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vortex Rotation Curl</span><span class="ctrl-val" id="calculusdivergencecurl_l4_c2_val">1.5rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l4_c2" min="-5.0" max="5.0" step="0.5" value="1.5" oninput="document.getElementById('calculusdivergencecurl_l4_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdivergencecurl_4();">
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
                <div class="ro-label">Divergence nabla . F</div>
                <div class="ro-val" id="calculusdivergencecurl_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curl Vector ||nabla x F||</div>
                <div class="ro-val" id="calculusdivergencecurl_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l4_q1">
            <div class="quiz-q-text">Why does an irrotational field's zero curl guarantee it can be expressed as the gradient of a scalar potential?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q1', 0)">A) A foundational vector calculus identity states that the curl of any gradient is always automatically zero, guaranteeing an irrotational field's gradient representation is valid</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q1', 1)">B) Irrotational fields can never actually be expressed as the gradient of any scalar potential function whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q1', 2)">C) The curl of a gradient is always some nonzero value that must be separately checked before assuming irrotationality</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q1', 3)">D) Zero curl has no actual guaranteed mathematical relationship to whether a field can be written as a gradient</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l4_q2">
            <div class="quiz-q-text">Why does an irrotational field's line integral depend only on the starting and ending points rather than on the specific path taken?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q2', 0)">A) The field's gradient representation makes its line integral path-independent, a property directly equivalent to the field's components forming an exact differential</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q2', 1)">B) Irrotational fields always have line integrals that depend heavily on the specific path taken between two points</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q2', 2)">C) Path independence of a line integral has no actual relationship to whether the underlying field is irrotational</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q2', 3)">D) Exact differentials in multivariable calculus have no actual connection to path-independent line integrals of a field</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l4_q3">
            <div class="quiz-q-text">Why does the standard TCAD practice of solving for electric potential first, then computing field as its gradient, depend on irrotationality?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q3', 0)">A) Static electrostatic fields are always irrotational by fundamental physical law in the absence of time-varying magnetic fields, directly justifying solving for a scalar potential rather than the three-component field vector directly</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q3', 1)">B) Electrostatic fields in TCAD device simulation are never actually irrotational under any physical circumstances</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q3', 2)">C) Solving for electric potential first has no actual mathematical justification related to field irrotationality</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l4_q3', 3)">D) The standard TCAD practice always solves for the full three-component electric field vector directly, never a potential</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Divergence and Curl Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in irrotational vector fields and exact differentials and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdivcu4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THE LAPLACIAN OPERATOR ON SCALARS AND VECTORS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">The Laplacian Operator on Scalars and Vectors (Tier 5)</div>
            <div class="level-subtitle">Divergence of the gradient: curvature of scalar fields and harmonic potential theory.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of The Laplacian Operator on Scalars and Vectors</h3>
                <p>The Laplacian operator, the divergence of the gradient, combines two of the operators established earlier in this masterclass level into a single second-order differential operator that measures how much a scalar function's value at a point differs from the average of its values on a small surrounding sphere, a precise quantitative statement of the intuitive idea that the Laplacian detects local peaks, valleys, and saddle-like curvature.</p>
                <p>Applied to a vector field component by component rather than to a single scalar function, the vector Laplacian extends this same curvature-detecting operator to each spatial component of the vector independently, a structural generalization that appears directly in the vector wave equation and in viscous fluid flow equations wherever a vector quantity's own internal spatial smoothness or roughness needs to be quantified.</p>
                <ul>
                    <li><strong>Laplacian as Divergence of Gradient Measuring Local Curvature: The Laplacian combines divergence and gradient into one operator measuring how a scalar function's value at a point differs from the average of its values on a small surrounding sphere, detecting local peaks, valleys, and saddles.</li><li><strong>Vector Laplacian Extends Curvature Detection Component-Wise: The vector Laplacian applies the scalar Laplacian to each spatial component of a vector field independently, a generalization appearing in the vector wave equation and viscous fluid flow equations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla^2\phi = \nabla\cdot(\nabla\phi) = \frac{\partial^2\phi}{\partial x^2}+\frac{\partial^2\phi}{\partial y^2}+\frac{\partial^2\phi}{\partial z^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Laplacian Operator on Scalars and Vectors</h3>
                <p>A useful vector identity symbolically relates the curl of a curl to the vector Laplacian through a specific combination involving the gradient of divergence, a relationship derivable by careful symbolic expansion of both sides using the component-wise definitions established earlier in this level, and this identity is the key algebraic step that converts Maxwell's coupled first-order curl equations into the decoupled second-order wave equation used throughout electromagnetic simulation.</p>
                <p>Solving Laplace's equation, the Laplacian set equal to zero, symbolically for a function satisfying specific boundary values on a domain's edge is the foundational boundary value problem underlying electrostatic field solvers, and the symbolic technique of separation of variables established in the differential equations masterclass applies directly and without modification to Laplace's equation in simple geometries, converting it into the same ordinary differential equation machinery covered there.</p>
                <ul>
                    <li><strong>Curl-of-Curl Identity Converts Maxwell's Equations to Wave Form: The identity relating curl of curl to the vector Laplacian and gradient of divergence is the key algebraic step converting Maxwell's coupled first-order curl equations into the decoupled second-order wave equation.</li><li><strong>Separation of Variables Applies Directly to Laplace's Equation: Solving Laplace's equation for boundary-constrained functions, the foundational electrostatic boundary value problem, uses the separation of variables technique directly and without modification in simple geometries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\times(\nabla\times\mathbf{F}) = \nabla(\nabla\cdot\mathbf{F}) - \nabla^2\mathbf{F}, \quad \nabla^2\phi = 0 \;\text{(Laplace's equation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Laplacian Operator on Scalars and Vectors</h3>
                <p>TCAD electrostatic potential solvers numerically solve Poisson's equation, the Laplacian of potential equal to negative charge density over permittivity, at every mesh node across a device's entire simulation domain, making the Laplacian operator's discretized numerical form the single most frequently evaluated mathematical expression inside virtually any TCAD device simulator, executed millions of times per simulation run across every mesh point and every solver iteration.</p>
                <p>Thermal simulation of chip-scale heat spreading similarly solves a Laplacian-based equation, the steady-state heat equation reducing to Laplace's equation when no internal heat generation is present, and the same mesh-based numerical Laplacian evaluation machinery underlying electrostatic solvers is directly reused for thermal solvers, a practical software-engineering consequence of the Laplacian's mathematical universality across completely different physical domains established throughout this level.</p>
                <ul>
                    <li><strong>Poisson's Equation as the Most-Evaluated TCAD Expression: TCAD electrostatic solvers numerically solve Poisson's equation at every mesh node, making the discretized Laplacian the single most frequently evaluated expression inside virtually any device simulator.</li><li><strong>Shared Numerical Machinery Between Electrostatic and Thermal Solvers: Steady-state heat spreading reduces to Laplace's equation absent internal heat generation, letting thermal solvers directly reuse the same mesh-based Laplacian evaluation machinery as electrostatic solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla^2\phi = -\frac{\rho}{\epsilon} \;\text{(Poisson)}; \quad \nabla^2T = 0 \;\text{(steady-state, no heat source)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Divergence, Curl & Laplacian Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying divergence operator, curl operator, Laplacian, irrotational/solenoidal fields, and Helmholtz decomposition conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source Intensity Div</span><span class="ctrl-val" id="calculusdivergencecurl_l5_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l5_c1" min="-5.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdivergencecurl_l5_c1_val').innerText = this.value + ''; updateLab_calculusdivergencecurl_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vortex Rotation Curl</span><span class="ctrl-val" id="calculusdivergencecurl_l5_c2_val">1.5rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l5_c2" min="-5.0" max="5.0" step="0.5" value="1.5" oninput="document.getElementById('calculusdivergencecurl_l5_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdivergencecurl_5();">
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
                <div class="ro-label">Divergence nabla . F</div>
                <div class="ro-val" id="calculusdivergencecurl_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curl Vector ||nabla x F||</div>
                <div class="ro-val" id="calculusdivergencecurl_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l5_q1">
            <div class="quiz-q-text">Why does the Laplacian, as the divergence of the gradient, detect local peaks, valleys, and saddle-like curvature in a scalar function?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q1', 0)">A) The Laplacian measures how much a scalar function's value at a point differs from the average of its values on a small surrounding sphere, a precise quantitative statement of local curvature detection</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q1', 1)">B) The Laplacian has no actual mathematical relationship to detecting any local curvature features of a scalar function</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q1', 2)">C) Combining divergence and gradient into the Laplacian always produces a result identical to the gradient alone</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q1', 3)">D) Local peaks, valleys, and saddle points can only ever be detected using the gradient operator, never the Laplacian</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l5_q2">
            <div class="quiz-q-text">Why is the curl-of-curl vector identity the key algebraic step converting Maxwell's coupled equations into the wave equation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q2', 0)">A) This identity relates curl of a curl to the vector Laplacian and gradient of divergence, a relationship that symbolically converts the coupled first-order curl equations into the decoupled second-order wave equation</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q2', 1)">B) The curl-of-curl identity has no actual mathematical relationship to Maxwell's equations or to the wave equation</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q2', 2)">C) Maxwell's coupled first-order equations can never actually be converted into any second-order wave equation form</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q2', 3)">D) The vector Laplacian has no actual role in deriving the electromagnetic wave equation from Maxwell's equations</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l5_q3">
            <div class="quiz-q-text">Why is the discretized Laplacian the single most frequently evaluated mathematical expression inside a TCAD device simulator?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q3', 0)">A) TCAD electrostatic potential solvers numerically solve Poisson's equation, which involves the Laplacian, at every mesh node across a device's entire domain, executed millions of times per simulation run</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q3', 1)">B) The Laplacian operator is never actually evaluated numerically at any point during a TCAD device simulation run</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q3', 2)">C) Poisson's equation and the Laplacian have no actual relationship to electrostatic potential solving in device simulation</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l5_q3', 3)">D) TCAD solvers only ever evaluate the Laplacian a small handful of times regardless of mesh size or simulation complexity</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Divergence and Curl Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the laplacian operator on scalars and vectors and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdivcu5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HELMHOLTZ DECOMPOSITION THEOREM (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Helmholtz Decomposition Theorem (Tier 6)</div>
            <div class="level-subtitle">Decomposing any sufficiently smooth vector field into irrotational curl-free and solenoidal div-free parts.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Helmholtz Decomposition Theorem</h3>
                <p>The Helmholtz decomposition theorem states that any sufficiently well-behaved vector field, under broad and generally physically applicable conditions, can be uniquely split into the sum of an irrotational part, expressible as a scalar potential's gradient, and a solenoidal part, expressible as a vector potential's curl, a universal structural decomposition synthesizing the two special field categories established separately earlier in this masterclass level.</p>
                <p>This decomposition's existence is foundationally significant because it means every vector field, no matter how complicated its overall behavior, is ultimately built from only two structurally simple building blocks, demonstrating that the irrotational and solenoidal field categories are not merely two special cases among many but are, taken together, genuinely exhaustive and complete.</p>
                <ul>
                    <li><strong>Unique Split Into Irrotational Plus Solenoidal Parts: Helmholtz decomposition states any well-behaved vector field uniquely splits into an irrotational gradient part and a solenoidal curl part, synthesizing the two special field categories established separately earlier in this level.</li><li><strong>Only Two Building Blocks Are Needed for Any Vector Field: Because every vector field decomposes into just these two structurally simple parts, irrotational and solenoidal categories are shown to be genuinely exhaustive and complete, not merely two special cases among many.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{F} = -\nabla\phi + \nabla\times\mathbf{A} \quad \text{(Helmholtz Decomposition)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Helmholtz Decomposition Theorem</h3>
                <p>Symbolically extracting the irrotational and solenoidal components from a general vector field requires computing the field's divergence and curl separately, then solving a Poisson equation involving the Laplacian operator from the prior level for the scalar potential and a related vector equation for the vector potential, meaning the practical symbolic mechanics of Helmholtz decomposition directly depend on every single operator established throughout this masterclass level working together.</p>
                <p>This decomposition's practical symbolic value lies in separating a complicated field's source-driven behavior, fully determined by divergence alone, from its rotation-driven behavior, fully determined by curl alone, allowing an engineer to analyze and solve for each contribution independently using the specialized techniques appropriate to irrotational or solenoidal fields respectively, rather than confronting the full combined field's behavior all at once.</p>
                <ul>
                    <li><strong>Decomposition Requires Divergence, Curl, and the Laplacian Together: Extracting the irrotational and solenoidal components requires computing divergence and curl separately, then solving Poisson equations involving the Laplacian, meaning every operator from this masterclass level works together in the mechanics.</li><li><strong>Separating Source-Driven From Rotation-Driven Behavior: Helmholtz decomposition's practical value separates a field's divergence-determined source behavior from its curl-determined rotation behavior, letting each be analyzed independently with its own specialized techniques.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla^2\phi = -\nabla\cdot\mathbf{F}, \quad \nabla^2\mathbf{A} = -\nabla\times\mathbf{F}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Helmholtz Decomposition Theorem</h3>
                <p>Full electromagnetic field simulation for a complex IC package exploits Helmholtz decomposition directly when separating the electric field into its electrostatic, irrotational component driven by charge distribution and its induced, solenoidal-adjacent component driven by time-varying magnetic coupling, a decomposition that lets TCAD electromagnetic solvers apply the appropriately specialized numerical technique to each physical contribution rather than solving one maximally general and computationally expensive combined field equation.</p>
                <p>This closing-level synthesis demonstrates that Helmholtz decomposition is the unifying theorem this entire masterclass level has been building toward, since correctly simulating Maxwell's full coupled electromagnetic field equations inside nanoscale IC interconnects, the application this masterclass level's final module addresses, fundamentally requires understanding divergence, solenoidal fields, curl, irrotational fields, and the Laplacian all simultaneously as the component pieces Helmholtz decomposition assembles into one complete field description.</p>
                <ul>
                    <li><strong>Separating Electrostatic from Induced Field Components: IC package electromagnetic simulation separates the electric field into an irrotational electrostatic component and an induced solenoidal-adjacent component, letting TCAD solvers apply specialized techniques to each rather than one expensive combined equation.</li><li><strong>Helmholtz Decomposition as This Level's Unifying Theorem: Correctly simulating Maxwell's full coupled equations in nanoscale IC interconnects requires understanding divergence, solenoidal fields, curl, irrotational fields, and the Laplacian simultaneously as the pieces Helmholtz decomposition assembles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{E}_{total} = \mathbf{E}_{electrostatic} + \mathbf{E}_{induced}, \quad \nabla\times\mathbf{E}_{electrostatic}=0$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Divergence, Curl & Laplacian Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying divergence operator, curl operator, Laplacian, irrotational/solenoidal fields, and Helmholtz decomposition conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source Intensity Div</span><span class="ctrl-val" id="calculusdivergencecurl_l6_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l6_c1" min="-5.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdivergencecurl_l6_c1_val').innerText = this.value + ''; updateLab_calculusdivergencecurl_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vortex Rotation Curl</span><span class="ctrl-val" id="calculusdivergencecurl_l6_c2_val">1.5rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l6_c2" min="-5.0" max="5.0" step="0.5" value="1.5" oninput="document.getElementById('calculusdivergencecurl_l6_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdivergencecurl_6();">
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
                <div class="ro-label">Divergence nabla . F</div>
                <div class="ro-val" id="calculusdivergencecurl_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curl Vector ||nabla x F||</div>
                <div class="ro-val" id="calculusdivergencecurl_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l6_q1">
            <div class="quiz-q-text">Why does the Helmholtz decomposition theorem demonstrate that irrotational and solenoidal field categories are genuinely exhaustive?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q1', 0)">A) The theorem states any well-behaved vector field uniquely splits into an irrotational gradient part and a solenoidal curl part, meaning every vector field is built from only these two structurally simple building blocks</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q1', 1)">B) Helmholtz decomposition only ever applies to fields that are already known to be exclusively irrotational or solenoidal</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q1', 2)">C) Irrotational and solenoidal fields are always completely unrelated categories with no decomposition connecting them</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q1', 3)">D) Most vector fields cannot actually be decomposed into any combination of irrotational and solenoidal components</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l6_q2">
            <div class="quiz-q-text">Why does extracting the Helmholtz decomposition's two components require every operator established throughout this masterclass level working together?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q2', 0)">A) Extracting the components requires computing divergence and curl separately, then solving Poisson equations involving the Laplacian for the scalar and vector potentials, directly depending on every operator from this level</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q2', 1)">B) Helmholtz decomposition can always be performed using only the gradient operator with no need for divergence, curl, or the Laplacian</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q2', 2)">C) The symbolic mechanics of Helmholtz decomposition have no actual relationship to any operator covered in this masterclass level</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q2', 3)">D) Extracting a field's irrotational and solenoidal components never actually requires solving any Poisson equation</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l6_q3">
            <div class="quiz-q-text">Why does separating a complex IC package's electric field into electrostatic and induced components let TCAD solvers use specialized techniques for each?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q3', 0)">A) This Helmholtz-style decomposition lets solvers apply the appropriately specialized numerical technique to each physical contribution rather than solving one maximally general and computationally expensive combined field equation</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q3', 1)">B) Separating an electric field into electrostatic and induced components always makes the overall simulation more computationally expensive</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q3', 2)">C) Electrostatic and induced field components in an IC package are always physically identical with no meaningful distinction</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l6_q3', 3)">D) TCAD electromagnetic solvers never actually benefit from separating a field into irrotational and solenoidal-adjacent parts</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Divergence and Curl Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in helmholtz decomposition theorem and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdivcu6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: MAXWELL'S FIELD EQUATIONS IN NANOSCALE IC INTERCONNECTS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Maxwell's Field Equations in Nanoscale IC Interconnects (Tier 7)</div>
            <div class="level-subtitle">Expressing electromagnetism entirely through divergence and curl differential equations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Maxwell's Field Equations in Nanoscale IC Interconnects</h3>
                <p>Maxwell's four coupled field equations, two divergence statements and two curl statements, are themselves nothing more than the divergence and curl operators from this masterclass level's earlier modules applied directly to the electric and magnetic fields, meaning every one of this level's foundational concepts is not merely useful background for electromagnetics but is literally, word for word, the mathematical content of Maxwell's equations themselves.</p>
                <p>At the nanoscale dimensions of modern IC interconnects, every term in Maxwell's equations becomes genuinely significant simultaneously, unlike at larger length scales where simplified quasi-static approximations dropping certain terms are often adequate, meaning accurate nanoscale interconnect simulation requires the full, unsimplified coupled system this level has built up to, rather than any single-operator simplified subset of it.</p>
                <ul>
                    <li><strong>Maxwell's Equations Are Literally This Level's Operators Applied: Maxwell's four coupled equations, two divergence and two curl statements, are nothing more than this level's divergence and curl operators applied directly to electric and magnetic fields, not merely useful background.</li><li><strong>Nanoscale Dimensions Demand the Full Unsimplified System: At nanoscale IC interconnect dimensions, every Maxwell equation term becomes significant simultaneously, unlike larger scales where quasi-static approximations suffice, requiring the full coupled system rather than any simplified subset.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla\cdot\mathbf{E}=\frac{\rho}{\epsilon}, \; \nabla\cdot\mathbf{B}=0, \; \nabla\times\mathbf{E}=-\frac{\partial\mathbf{B}}{\partial t}, \; \nabla\times\mathbf{B}=\mu\mathbf{J}+\mu\epsilon\frac{\partial\mathbf{E}}{\partial t}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Maxwell's Field Equations in Nanoscale IC Interconnects</h3>
                <p>Symbolically combining Maxwell's two curl equations using the curl-of-curl vector identity from the Laplacian module earlier in this level directly derives the electromagnetic wave equation, a second-order partial differential equation whose solutions propagate at a speed determined entirely by the interconnect material's permittivity and permeability, converting Maxwell's coupled first-order system into the exact same wave equation structure solvable by separation of variables established in the differential equations masterclass.</p>
                <p>At nanoscale interconnect dimensions, the Helmholtz decomposition established earlier in this level becomes symbolically essential rather than merely convenient, since separating the induced electromagnetic wave contribution from the quasi-static charge-driven contribution is precisely what distinguishes true electromagnetic wave propagation effects, significant at nanoscale dimensions and high frequencies, from the simpler quasi-static circuit-like behavior that dominates at larger scales or lower frequencies.</p>
                <ul>
                    <li><strong>Curl-of-Curl Identity Derives the Electromagnetic Wave Equation: Combining Maxwell's two curl equations using the curl-of-curl identity directly derives the wave equation, converting the coupled first-order Maxwell system into the same wave equation structure solved via separation of variables.</li><li><strong>Helmholtz Decomposition Distinguishes Wave From Quasi-Static Behavior: At nanoscale dimensions, Helmholtz decomposition becomes essential for separating induced wave contributions from quasi-static charge-driven contributions, distinguishing true wave propagation from simpler circuit-like behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla^2\mathbf{E} - \mu\epsilon\frac{\partial^2\mathbf{E}}{\partial t^2} = 0 \quad \text{(electromagnetic wave equation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Maxwell's Field Equations in Nanoscale IC Interconnects</h3>
                <p>Full-wave electromagnetic signal integrity simulation for advanced-node interconnects, required once interconnect dimensions and signal frequencies make the simplified RC or RLC lumped models from earlier masterclasses insufficient, directly solves the complete coupled Maxwell system established in this closing level, since only the full divergence-curl-Laplacian-Helmholtz machinery correctly captures electromagnetic wave propagation, crosstalk coupling, and radiation effects that genuinely matter at nanoscale interconnect dimensions.</p>
                <p>This masterclass-level closing synthesis demonstrates that every vector calculus concept covered throughout this level, divergence as flux density, solenoidal fields, curl as circulation density, irrotational fields, the Laplacian, and Helmholtz decomposition, converges on one revenue-critical foundry capability, since correctly predicting whether an advanced-node chip's interconnect electromagnetic behavior will meet signal integrity specifications fundamentally requires every single one of these operators working together exactly as Maxwell's equations themselves require.</p>
                <ul>
                    <li><strong>Full-Wave Simulation Required Beyond Simplified Lumped Models: Advanced-node interconnect signal integrity simulation, once RC or RLC lumped models become insufficient, directly solves the complete Maxwell system to correctly capture wave propagation, crosstalk, and radiation effects significant at nanoscale dimensions.</li><li><strong>Synthesis of Every Vector Calculus Concept in One Foundry Capability: Every concept from this masterclass level, divergence, solenoidal fields, curl, irrotational fields, the Laplacian, and Helmholtz decomposition, converges on correctly predicting whether a chip's interconnects meet signal integrity specifications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Full-wave Maxwell solve required when } \lambda_{signal} \sim \text{interconnect dimension}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Divergence, Curl & Laplacian Analyzer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying divergence operator, curl operator, Laplacian, irrotational/solenoidal fields, and Helmholtz decomposition conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source Intensity Div</span><span class="ctrl-val" id="calculusdivergencecurl_l7_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l7_c1" min="-5.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdivergencecurl_l7_c1_val').innerText = this.value + ''; updateLab_calculusdivergencecurl_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vortex Rotation Curl</span><span class="ctrl-val" id="calculusdivergencecurl_l7_c2_val">1.5rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdivergencecurl_l7_c2" min="-5.0" max="5.0" step="0.5" value="1.5" oninput="document.getElementById('calculusdivergencecurl_l7_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdivergencecurl_7();">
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
                <div class="ro-label">Divergence nabla . F</div>
                <div class="ro-val" id="calculusdivergencecurl_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curl Vector ||nabla x F||</div>
                <div class="ro-val" id="calculusdivergencecurl_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l7_q1">
            <div class="quiz-q-text">Why are Maxwell's four coupled field equations literally the mathematical content of this masterclass level's operators rather than merely related background?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q1', 0)">A) Maxwell's equations, two divergence statements and two curl statements, are nothing more than the divergence and curl operators from this level's earlier modules applied directly to the electric and magnetic fields</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q1', 1)">B) Maxwell's equations have no actual mathematical relationship to the divergence or curl operators covered earlier in this level</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q1', 2)">C) Divergence and curl operators are only ever loosely analogous to Maxwell's equations without any direct literal connection</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q1', 3)">D) Maxwell's four coupled equations involve entirely different mathematical operators unrelated to divergence or curl</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l7_q2">
            <div class="quiz-q-text">Why does Helmholtz decomposition become symbolically essential rather than merely convenient at nanoscale interconnect dimensions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q2', 0)">A) Separating the induced electromagnetic wave contribution from the quasi-static charge-driven contribution is precisely what distinguishes true wave propagation effects, significant at nanoscale dimensions, from simpler quasi-static behavior</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q2', 1)">B) Helmholtz decomposition has no actual relevance to distinguishing wave propagation from quasi-static behavior at any scale</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q2', 2)">C) Quasi-static circuit-like behavior always dominates completely regardless of interconnect dimensions or signal frequency</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q2', 3)">D) Electromagnetic wave propagation effects are never actually significant at any nanoscale interconnect dimension</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdivergencecurl_l7_q3">
            <div class="quiz-q-text">Why does accurate advanced-node interconnect signal integrity prediction require every vector calculus concept from this masterclass level working together?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q3', 0)">A) Correctly predicting whether a chip's interconnect electromagnetic behavior meets signal integrity specifications fundamentally requires divergence, solenoidal fields, curl, irrotational fields, the Laplacian, and Helmholtz decomposition all working together exactly as Maxwell's equations require</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q3', 1)">B) Signal integrity prediction for advanced-node interconnects never actually requires any vector calculus concept whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q3', 2)">C) A single isolated vector calculus operator, used alone, is always sufficient for complete interconnect signal integrity prediction</button><button class="quiz-option" onclick="checkQuiz('calculusdivergencecurl_l7_q3', 3)">D) Maxwell's equations have no actual requirement for divergence, curl, the Laplacian, or Helmholtz decomposition to work together</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdivergencecurl_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Divergence and Curl Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in maxwell's field equations in nanoscale ic interconnects and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdivcu7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Divergence, Circulation & Laplacians</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-DIV-CURL-L1-00000000-VERIFIED</div>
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
    "calculusdivergencecurl_l1_q1": {
        "correct": 0,
        "exp": "Because divergence sums the rate of change of each vector component with respect to its own coordinate direction, representing net outward flux per unit volume, a positive value means field is flowing outward from that point, exactly the physical signature of a source."
    },
    "calculusdivergencecurl_l1_q2": {
        "correct": 0,
        "exp": "Because the divergence theorem formally relates divergence integrated over a volume to flux integrated over that volume's bounding surface, this rigorous mathematical connection is what establishes that divergence genuinely measures field creation or destruction, not merely resembles it metaphorically."
    },
    "calculusdivergencecurl_l1_q3": {
        "correct": 0,
        "exp": "Because Gauss's law directly asserts that the divergence of the electric displacement field equals local free charge density, TCAD electrostatic solvers are, at the mathematical level, directly solving for a field whose divergence is constrained to exactly match the device's doping profile at every point."
    },
    "calculusdivergencecurl_l2_q1": {
        "correct": 0,
        "exp": "Because the divergence theorem relates net flux through a closed surface to the divergence enclosed within it, and a solenoidal field's divergence is identically zero everywhere, this directly implies that flux entering any closed region must exactly equal flux leaving it."
    },
    "calculusdivergencecurl_l2_q2": {
        "correct": 0,
        "exp": "Because a foundational vector calculus identity guarantees that the divergence of any curl is always automatically zero, representing a field as the curl of a vector potential guarantees that field is solenoidal for free, without requiring any separate verification step."
    },
    "calculusdivergencecurl_l2_q3": {
        "correct": 0,
        "exp": "Because magnetic field is always exactly divergence-free as a fundamental physical law, it can always be represented as the curl of a vector potential, a representational choice TCAD solvers exploit specifically because it reduces the number of independent scalar unknowns that must be tracked."
    },
    "calculusdivergencecurl_l3_q1": {
        "correct": 0,
        "exp": "Because curl's direction indicates the axis around which the field locally rotates and its magnitude indicates how strongly that rotation occurs, capturing both the rotation axis and strength genuinely requires a vector-valued quantity, unlike divergence's purely scalar flux-density output."
    },
    "calculusdivergencecurl_l3_q2": {
        "correct": 0,
        "exp": "Because Stokes' theorem rigorously relates curl integrated over a surface to the field's actual circulation integrated around that surface's bounding closed curve, this formal connection establishes that curl genuinely measures circulation density, exactly as rigorously as the divergence theorem established flux density."
    },
    "calculusdivergencecurl_l3_q3": {
        "correct": 0,
        "exp": "Because Faraday's law directly states that curl of the electric field equals the negative time derivative of magnetic flux density, any time-varying magnetic field necessarily induces a rotational, nonzero-curl electric field component, a direct mechanism behind electromagnetic interference coupling."
    },
    "calculusdivergencecurl_l4_q1": {
        "correct": 0,
        "exp": "Because a foundational vector calculus identity guarantees that the curl of any gradient is always automatically zero, an irrotational field's identically vanishing curl guarantees it can be expressed as the gradient of some scalar potential function."
    },
    "calculusdivergencecurl_l4_q2": {
        "correct": 0,
        "exp": "Because an irrotational field's gradient representation makes its line integral path-independent, depending only on starting and ending points, this property is directly equivalent to the field's components forming an exact differential, a concept from multivariable calculus."
    },
    "calculusdivergencecurl_l4_q3": {
        "correct": 0,
        "exp": "Because static electrostatic fields are always irrotational by fundamental physical law in the absence of time-varying magnetic fields, this property directly justifies the standard TCAD practice of solving for a scalar electric potential first and computing the field as its gradient, rather than solving the full vector field directly."
    },
    "calculusdivergencecurl_l5_q1": {
        "correct": 0,
        "exp": "Because the Laplacian measures how much a scalar function's value at a point differs from the average of its values on a small surrounding sphere, this is a precise quantitative statement of the intuitive idea that the Laplacian detects local peaks, valleys, and saddle-like curvature."
    },
    "calculusdivergencecurl_l5_q2": {
        "correct": 0,
        "exp": "Because the curl-of-curl identity relates curl of a curl to the vector Laplacian and gradient of divergence, this specific algebraic relationship is the key step that converts Maxwell's coupled first-order curl equations into the decoupled second-order wave equation used throughout electromagnetic simulation."
    },
    "calculusdivergencecurl_l5_q3": {
        "correct": 0,
        "exp": "Because TCAD electrostatic potential solvers numerically solve Poisson's equation, which directly involves the Laplacian, at every mesh node across a device's entire simulation domain, this discretized Laplacian evaluation is executed millions of times per simulation run, making it the single most frequently evaluated expression."
    },
    "calculusdivergencecurl_l6_q1": {
        "correct": 0,
        "exp": "Because the Helmholtz decomposition theorem states that any well-behaved vector field uniquely splits into an irrotational gradient part and a solenoidal curl part, this demonstrates that every vector field, no matter how complicated, is ultimately built from just these two structurally simple, genuinely exhaustive building blocks."
    },
    "calculusdivergencecurl_l6_q2": {
        "correct": 0,
        "exp": "Because extracting the irrotational and solenoidal components requires computing divergence and curl separately, then solving Poisson equations involving the Laplacian operator for the scalar and vector potentials, the practical mechanics of Helmholtz decomposition directly depend on every operator established throughout this masterclass level."
    },
    "calculusdivergencecurl_l6_q3": {
        "correct": 0,
        "exp": "Because the decomposition lets solvers apply the appropriately specialized numerical technique to each physical contribution, electrostatic or induced, rather than solving one maximally general and computationally expensive combined field equation, this separation directly improves TCAD electromagnetic simulation efficiency."
    },
    "calculusdivergencecurl_l7_q1": {
        "correct": 0,
        "exp": "Because Maxwell's four coupled field equations, two divergence statements and two curl statements, are nothing more than the divergence and curl operators established earlier in this level applied directly to the electric and magnetic fields, these equations are literally, word for word, the mathematical content of this level's foundational concepts."
    },
    "calculusdivergencecurl_l7_q2": {
        "correct": 0,
        "exp": "Because separating the induced electromagnetic wave contribution from the quasi-static charge-driven contribution via Helmholtz decomposition is precisely what distinguishes true wave propagation effects, significant at nanoscale dimensions and high frequencies, from simpler quasi-static circuit-like behavior, this decomposition becomes symbolically essential rather than merely convenient."
    },
    "calculusdivergencecurl_l7_q3": {
        "correct": 0,
        "exp": "Because correctly predicting whether an advanced-node chip's interconnect electromagnetic behavior meets signal integrity specifications fundamentally requires every operator, divergence, solenoidal fields, curl, irrotational fields, the Laplacian, and Helmholtz decomposition, working together exactly as Maxwell's equations themselves require, no single isolated concept suffices."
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
        "title": "Divergence and Curl Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the divergence operator as flux density and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Divergence and Curl Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in incompressible and solenoidal vector fields and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Divergence and Curl Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the curl operator as circulation density and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Divergence and Curl Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in irrotational vector fields and exact differentials and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Divergence and Curl Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the laplacian operator on scalars and vectors and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Divergence and Curl Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in helmholtz decomposition theorem and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Divergence and Curl Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in maxwell's field equations in nanoscale ic interconnects and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcdivcu' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-DIV-CURL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusdivergencecurl_1() {

                var v1 = parseFloat(document.getElementById('calculusdivergencecurl_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdivergencecurl_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusdivergencecurl_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusdivergencecurl_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdivergencecurl_2() {

                var v1 = parseFloat(document.getElementById('calculusdivergencecurl_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdivergencecurl_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusdivergencecurl_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusdivergencecurl_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdivergencecurl_3() {

                var v1 = parseFloat(document.getElementById('calculusdivergencecurl_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdivergencecurl_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusdivergencecurl_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusdivergencecurl_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdivergencecurl_4() {

                var v1 = parseFloat(document.getElementById('calculusdivergencecurl_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdivergencecurl_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusdivergencecurl_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusdivergencecurl_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdivergencecurl_5() {

                var v1 = parseFloat(document.getElementById('calculusdivergencecurl_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdivergencecurl_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusdivergencecurl_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusdivergencecurl_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdivergencecurl_6() {

                var v1 = parseFloat(document.getElementById('calculusdivergencecurl_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdivergencecurl_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusdivergencecurl_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusdivergencecurl_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdivergencecurl_7() {

                var v1 = parseFloat(document.getElementById('calculusdivergencecurl_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdivergencecurl_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusdivergencecurl_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusdivergencecurl_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusdivergencecurl_1();
    updateLab_calculusdivergencecurl_2();
    updateLab_calculusdivergencecurl_3();
    updateLab_calculusdivergencecurl_4();
    updateLab_calculusdivergencecurl_5();
    updateLab_calculusdivergencecurl_6();
    updateLab_calculusdivergencecurl_7();
    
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
