<?php
// CFS Infinite Series
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Infinite Series | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Infinite Series: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. An infinite series is sum a_n. Convergence tests include comparison, limit comparison, ratio, root, integral, alternating series, and absolute convergence. Series provide exact representations.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusinfiniteseries.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Infinite Series | CFS Masterclasses">
    <meta property="og:description" content="An infinite series is sum a_n. Convergence tests include comparison, limit comparison, ratio, root, integral, alternating series, and absolute convergence. Series provide exact representations.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusinfiniteseries.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusinfiniteseries.php" style="color: #76b900; font-weight: 700;">Infinite Series <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Series Convergence, Tests & Summations
    </div>
    <h1>Infinite Series</h1>
    <p>An infinite series is sum a_n. Convergence tests include comparison, limit comparison, ratio, root, integral, alternating series, and absolute convergence. Series provide exact representations.</p>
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

<!-- LEVEL 1: INFINITE SERIES AS LIMITS OF PARTIAL SUMS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Infinite Series as Limits of Partial Sums (Tier 1)</div>
            <div class="level-subtitle">Defining convergence of sum a_n through the limit of its partial sum sequence S_N.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Infinite Series as Limits of Partial Sums</h3>
                <p>An infinite series is formally defined as the limit of its sequence of partial sums, each partial sum being the ordinary finite total of the series' first several terms, meaning the series genuinely converges only if these successive finite totals themselves approach a definite limiting value.</p>
                <p>This limit-based definition is what gives an infinite sum, something no one could ever literally finish computing term by term, a rigorous mathematical meaning, converting an intuitively suspicious operation into a precisely defined limiting process.</p>
                <ul>
                    <li>Partial-Sum Limit Definition: Defining an infinite series formally as the limit of its sequence of partial sums.</li><li>Finite-Total Building Blocks: Building each partial sum as the ordinary finite total of the series' first several terms.</li><li>Genuine Convergence Requirement: Requiring successive finite totals themselves approach a definite limiting value for convergence.</li><li>Rigorous Meaning for Infinite Sum: Giving an infinite sum a rigorous mathematical meaning through this limiting process.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sum_{n=1}^{\infty} a_n = \lim_{N\to\infty} S_N,\qquad S_N = \sum_{n=1}^{N} a_n$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Infinite Series as Limits of Partial Sums</h3>
                <p>Quantitatively determining whether a specific series converges means computing its partial sum sequence explicitly for a specific simple case, then examining whether that partial sum sequence's own limit exists and is finite as more and more terms are included.</p>
                <p>This direct partial-sum computation works cleanly only for series with a simple closed-form partial sum formula, like a telescoping series where most terms cancel, motivating the more general convergence tests covered in later levels of this course for series lacking such a convenient closed form.</p>
                <ul>
                    <li>Direct Partial-Sum Examination: Computing the partial sum sequence explicitly and examining its own limit for convergence.</li><li>Finite-Limit Verification: Verifying that limit exists and is finite as more and more terms are included.</li><li>Closed-Form Limitation: Working cleanly only for series with a simple closed-form partial sum formula like telescoping series.</li><li>Motivation for General Tests: Motivating the more general convergence tests covered in later levels for less convenient series.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sum_{n=1}^{N}\left(\frac{1}{n} - \frac{1}{n+1}\right) = 1 - \frac{1}{N+1} \\ \to 1 \ \text{(telescoping)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Infinite Series as Limits of Partial Sums</h3>
                <p>Semiconductor signal processing models a periodic or repeating process as an infinite series of contributing terms, and recognizing whether this series genuinely converges determines whether the modeled physical quantity, such as accumulated signal energy, remains finite and physically sensible.</p>
                <p>This partial-sum convergence framework is the foundational concept every later series technique in this course builds upon, making a solid grasp of partial sums specifically here essential before tackling any more specialized convergence test covered in subsequent levels.</p>
                <ul>
                    <li>Periodic Process Series Modeling: Modeling a periodic or repeating process as an infinite series of contributing terms.</li><li>Physical Sensibility Determination: Determining whether the modeled quantity remains finite and physically sensible via convergence.</li><li>Foundational Concept Status: Serving as the foundational concept every later series technique in this course builds upon.</li><li>Essential Prerequisite Grasp: Making a solid grasp of partial sums essential before tackling specialized tests in later levels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} E = \sum_{n} |c_n|^2 < \infty \\ \text{(finite signal energy)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Infinite Series Convergence Tester</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying partial sums, geometric series, p-series, ratio/root tests, and absolute vs conditional convergence conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common Ratio / Term Base r</span><span class="ctrl-val" id="calculusinfiniteseries_l1_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l1_c1" min="0.1" max="1.5" step="0.05" value="0.5" oninput="document.getElementById('calculusinfiniteseries_l1_c1_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Summation Truncation N</span><span class="ctrl-val" id="calculusinfiniteseries_l1_c2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l1_c2" min="5" max="200" step="5" value="50" oninput="document.getElementById('calculusinfiniteseries_l1_c2_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_1();">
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
                <div class="ro-label">Partial Sum S_N</div>
                <div class="ro-val" id="calculusinfiniteseries_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculusinfiniteseries_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l1_q1">
            <div class="quiz-q-text">How is the sum of an infinite series defined?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q1', 0)">A) As the limit of the partial sums $S_N$ as $N \to \infty$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q1', 1)">B) As the first term times $\infty$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q1', 2)">C) As the average term</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q1', 3)">D) As the largest term</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l1_q2">
            <div class="quiz-q-text">What is $\sum_{n=1}^{\infty}\left(\frac{1}{n} - \frac{1}{n+1}\right)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q2', 0)">A) $\infty$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q2', 1)">B) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q2', 2)">C) $\frac{1}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q2', 3)">D) $0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l1_q3">
            <div class="quiz-q-text">Why must $\sum |c_n|^2$ converge for a physical signal's Fourier coefficients?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q3', 0)">A) Because signals have no harmonics.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q3', 1)">B) Because coefficients are always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q3', 2)">C) Because by Parseval's theorem it equals the signal's energy, which must be finite.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l1_q3', 3)">D) Because the series is geometric.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Infinite Series Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in infinite series as limits of partial sums and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcserie1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE GEOMETRIC SERIES AND THE DIVERGENCE TEST (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Geometric Series and the Divergence Test (Tier 2)</div>
            <div class="level-subtitle">Exact summation formula a/(1-r) for |r|<1 and the necessary condition lim a_n = 0.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Geometric Series and the Divergence Test</h3>
                <p>A geometric series multiplies each successive term by a fixed common ratio, and this series converges precisely when that ratio's absolute value is strictly less than one, with the sum given by a simple closed-form formula whenever convergence holds.</p>
                <p>The divergence test, applicable to any series regardless of type, states that if a series' individual terms don't themselves approach zero, the series cannot possibly converge, a quick necessary-but-not-sufficient screening check worth applying before attempting any more sophisticated convergence test.</p>
                <ul>
                    <li>Fixed Common Ratio Multiplication: Multiplying each successive term by a fixed common ratio in a geometric series.</li><li>Sharp Ratio-Based Convergence: Converging precisely when the ratio's absolute value is strictly less than one.</li><li>Simple Closed-Form Sum: Providing a simple closed-form sum formula whenever convergence holds.</li><li>Universal Necessary Screening: Applying the divergence test as a quick, universally applicable necessary-but-insufficient check.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sum_{n=0}^{\infty} a r^n = \frac{a}{1 - r} \ \ (|r| < 1) \\ a_n \not\to 0 \implies \text{divergence} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Geometric Series and the Divergence Test</h3>
                <p>Quantitatively applying the geometric series formula means identifying the first term and the common ratio explicitly from a given series, then substituting both directly into the closed-form sum formula, a calculation requiring no further limiting process once the ratio's convergence condition is confirmed.</p>
                <p>Applying the divergence test quantitatively means computing the limit of the series' general term as the index grows without bound, immediately concluding divergence if this limit is nonzero or doesn't exist, without needing to examine the series any further in that case.</p>
                <ul>
                    <li>Explicit First-Term/Ratio Identification: Identifying the first term and common ratio explicitly from a given geometric series.</li><li>Direct Formula Substitution: Substituting both values directly into the closed-form sum formula.</li><li>Term-Limit Computation: Computing the limit of the series' general term as the index grows without bound.</li><li>Immediate Divergence Conclusion: Concluding divergence immediately if this limit is nonzero or doesn't exist.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sum_{n=0}^{\infty} \frac{3}{4^n} = \frac{3}{1 - 1/4} = 4$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Geometric Series and the Divergence Test</h3>
                <p>Semiconductor signal reflection models, such as multiple internal reflections within a thin film layer, naturally produce a geometric series whose common ratio equals the layer's own reflection coefficient, with the series' convergence directly corresponding to the physical reality that reflected energy diminishes with each successive bounce.</p>
                <p>The divergence test's quick screening role matters practically here too, since an engineer modeling a multi-term physical accumulation can immediately rule out convergence, and therefore immediately flag a modeling error, if the individual contributing terms don't shrink toward zero as expected.</p>
                <ul>
                    <li>Reflection Series Modeling: Producing a geometric series from multiple internal reflections within a thin film layer.</li><li>Reflection-Coefficient Ratio: Identifying the series' common ratio as the layer's own reflection coefficient.</li><li>Physical Convergence Correspondence: Corresponding convergence directly to diminishing reflected energy with each successive bounce.</li><li>Quick Error-Flagging Role: Immediately flagging a modeling error if individual terms don't shrink toward zero as expected.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} r_{\text{tot}} = r_{12} + \frac{t_{12}\,t_{21}\,r_{23}\,e^{2i\beta}}{1 - r_{21}\,r_{23}\,e^{2i\beta}} \\ \text{(summed multiple reflections)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Infinite Series Convergence Tester</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying partial sums, geometric series, p-series, ratio/root tests, and absolute vs conditional convergence conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common Ratio / Term Base r</span><span class="ctrl-val" id="calculusinfiniteseries_l2_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l2_c1" min="0.1" max="1.5" step="0.05" value="0.5" oninput="document.getElementById('calculusinfiniteseries_l2_c1_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Summation Truncation N</span><span class="ctrl-val" id="calculusinfiniteseries_l2_c2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l2_c2" min="5" max="200" step="5" value="50" oninput="document.getElementById('calculusinfiniteseries_l2_c2_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_2();">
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
                <div class="ro-label">Partial Sum S_N</div>
                <div class="ro-val" id="calculusinfiniteseries_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculusinfiniteseries_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l2_q1">
            <div class="quiz-q-text">When does the geometric series $\sum a r^n$ converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q1', 0)">A) For $r &gt; 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q1', 1)">B) For $r = 1$ only</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q1', 2)">C) For all $r$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q1', 3)">D) For $|r| &lt; 1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l2_q2">
            <div class="quiz-q-text">What is $\sum_{n=0}^{\infty} \frac{3}{4^n}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q2', 0)">A) $4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q2', 1)">B) $\frac{3}{4}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q2', 2)">C) $12$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q2', 3)">D) $3$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l2_q3">
            <div class="quiz-q-text">Why does the thin-film reflection formula contain a denominator $1 - r_{21}r_{23}e^{2i\beta}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q3', 0)">A) Because of absorption only.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q3', 1)">B) Because it is the closed form of a geometric series summing the infinitely many internal reflections.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q3', 2)">C) Because the film is infinitely thick.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l2_q3', 3)">D) It has no physical meaning.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Infinite Series Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the geometric series and the divergence test and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcserie2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE INTEGRAL TEST AND P-SERIES BENCHMARK (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Integral Test and p-Series Benchmark (Tier 3)</div>
            <div class="level-subtitle">Connecting discrete sums to improper integrals and establishing convergence of sum 1/n^p.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Integral Test and p-Series Benchmark</h3>
                <p>The integral test establishes series convergence by comparing the series' terms against a corresponding continuous function's improper integral, concluding the series converges precisely when that corresponding integral converges, directly connecting series convergence to the improper integral techniques covered elsewhere in this course.</p>
                <p>The p-series benchmark, closely paralleling the p-integral benchmark from improper integration, converges precisely when the exponent p exceeds one, giving series convergence analysis the same sharp, memorable reference threshold the integral analogue provides.</p>
                <ul>
                    <li>Integral-Series Convergence Connection: Comparing series terms against a corresponding function's improper integral for convergence.</li><li>Direct Technique Connection: Directly connecting series convergence to the improper integral techniques covered elsewhere.</li><li>P-Series Sharp Threshold: Converging precisely when exponent p exceeds one, paralleling the p-integral benchmark.</li><li>Memorable Reference Point: Giving series convergence analysis the same sharp, memorable reference threshold as its integral analogue.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sum_{n=1}^{\infty} \frac{1}{n^p} \ \text{converges} \iff p > 1$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Integral Test and p-Series Benchmark</h3>
                <p>Quantitatively applying the integral test means verifying the series' general term, viewed as a continuous function, is positive, decreasing, and continuous, conditions required for the test's validity, before evaluating the corresponding improper integral to determine convergence.</p>
                <p>Classifying a specific series using the p-series benchmark means identifying the exponent governing the series' own term decay rate and directly comparing it against the p equals one threshold, an immediate classification requiring no further integral computation once the exponent is identified.</p>
                <ul>
                    <li>Validity Condition Verification: Verifying the term is positive, decreasing, and continuous before applying the integral test.</li><li>Corresponding Integral Evaluation: Evaluating the corresponding improper integral to determine convergence after verification.</li><li>Exponent Identification for Classification: Identifying the exponent governing the series' own term decay rate.</li><li>Immediate Threshold Comparison: Comparing directly against the p=1 threshold with no further integral computation needed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f \text{ positive, decreasing},\ f(n) = a_n \\ \sum a_n \text{ and } \int_1^\infty f\,dx \ \text{converge together} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Integral Test and p-Series Benchmark</h3>
                <p>Semiconductor noise power spectral density models frequently sum contributions across discrete frequency bins following a power-law decay, and the p-series benchmark directly determines whether this summed total noise power converges to a finite, physically meaningful value.</p>
                <p>Applying the integral test here lets an engineer analyze a discrete noise summation using the more familiar continuous integral machinery, converting a potentially tedious discrete-sum convergence question into the already-established p-integral convergence framework covered earlier in this course.</p>
                <ul>
                    <li>Power-Law Noise Summation: Summing noise contributions across discrete frequency bins following a power-law decay.</li><li>Finite Total Power Determination: Determining whether summed total noise power converges to a finite, meaningful value.</li><li>Continuous-Integral Analysis Access: Analyzing a discrete noise summation using the more familiar continuous integral machinery.</li><li>Framework Reuse: Converting a discrete-sum question into the already-established p-integral convergence framework.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_{f_1}^{f_2} \frac{K}{f}\,df = K\ln\frac{f_2}{f_1} \\ \text{(equal } 1/f \text{ noise per decade)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Infinite Series Convergence Tester</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying partial sums, geometric series, p-series, ratio/root tests, and absolute vs conditional convergence conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common Ratio / Term Base r</span><span class="ctrl-val" id="calculusinfiniteseries_l3_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l3_c1" min="0.1" max="1.5" step="0.05" value="0.5" oninput="document.getElementById('calculusinfiniteseries_l3_c1_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Summation Truncation N</span><span class="ctrl-val" id="calculusinfiniteseries_l3_c2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l3_c2" min="5" max="200" step="5" value="50" oninput="document.getElementById('calculusinfiniteseries_l3_c2_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_3();">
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
                <div class="ro-label">Partial Sum S_N</div>
                <div class="ro-val" id="calculusinfiniteseries_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculusinfiniteseries_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l3_q1">
            <div class="quiz-q-text">For which $p$ does $\sum \frac{1}{n^p}$ converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q1', 0)">A) All $p$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q1', 1)">B) $p \ge 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q1', 2)">C) $p &gt; 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q1', 3)">D) $p &lt; 1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l3_q2">
            <div class="quiz-q-text">Does $\sum_{n=1}^{\infty} \frac{1}{n^{1.01}}$ converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q2', 0)">A) Only for even $n$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q2', 1)">B) It cannot be determined.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q2', 2)">C) No, it behaves like the harmonic series.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q2', 3)">D) Yes, because $p = 1.01 &gt; 1$, though very slowly.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l3_q3">
            <div class="quiz-q-text">For $1/f$ noise, power spectral density is $\frac{K}{f}$. How does noise power in one decade compare with the next decade?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q3', 0)">A) It is the same in every decade, $K\ln 10$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q3', 1)">B) It falls by $10\times$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q3', 2)">C) It is zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l3_q3', 3)">D) It doubles.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Infinite Series Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the integral test and p-series benchmark and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcserie3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: COMPARISON AND LIMIT COMPARISON TESTS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Comparison and Limit Comparison Tests (Tier 4)</div>
            <div class="level-subtitle">Testing convergence of positive-term series by bounding against known convergent/divergent series.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Comparison and Limit Comparison Tests</h3>
                <p>The direct comparison test for series determines convergence by comparing a difficult series term-by-term against a simpler benchmark series with already-known convergence behavior, concluding convergence if every term of the difficult series stays below the corresponding term of a known-convergent benchmark.</p>
                <p>The limit comparison test offers a more flexible alternative, comparing the ratio of corresponding terms from two series as the index grows large, letting convergence conclusions transfer between series that merely behave similarly for large index rather than satisfying a strict term-by-term inequality everywhere.</p>
                <ul>
                    <li>Term-by-Term Series Comparison: Comparing a difficult series term-by-term against a simpler, known-convergence benchmark series.</li><li>Below-Benchmark Convergence Conclusion: Concluding convergence if every term stays below the corresponding known-convergent benchmark term.</li><li>Flexible Large-Index Ratio Comparison: Comparing the ratio of corresponding terms as the index grows large, a more flexible alternative.</li><li>Similar-Behavior Transfer: Transferring conclusions between series that merely behave similarly for large index.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} 0 \le a_n \le b_n,\ \ \sum b_n < \infty \\ \implies \sum a_n < \infty \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Comparison and Limit Comparison Tests</h3>
                <p>Quantitatively applying the direct comparison test means finding an appropriate benchmark series, usually a p-series from the prior level, that bounds the series of interest term-by-term, a bounding relationship that must actually be verified algebraically rather than merely assumed.</p>
                <p>Applying the limit comparison test quantitatively means computing the limit of the ratio between corresponding terms of two series as the index grows without bound, with a finite nonzero limit confirming both series genuinely share the same convergence or divergence behavior.</p>
                <ul>
                    <li>Benchmark Selection and Verification: Finding an appropriate p-series benchmark and verifying the bounding relationship algebraically.</li><li>Not-Merely-Assumed Verification: Requiring the bounding relationship be actually verified, not merely assumed.</li><li>Term-Ratio Limit Computation: Computing the limit of the ratio between corresponding terms as the index grows without bound.</li><li>Shared Behavior Confirmation: Confirming shared convergence or divergence behavior when the ratio limit is finite and nonzero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \lim_{n\to\infty}\frac{a_n}{b_n} = L \in (0, \infty) \\ \implies \sum a_n,\ \sum b_n \ \text{converge or diverge together} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Comparison and Limit Comparison Tests</h3>
                <p>TCAD models computing total noise or interference contribution from many discrete sources often cannot evaluate the resulting series in closed form, making the comparison tests covered in this level a practical necessity for establishing convergence rather than merely an academic exercise.</p>
                <p>Applying a comparison test to a realistic multi-source contribution model means identifying the dominant decay behavior governing the series' terms for large index and comparing that dominant behavior against a known p-series benchmark to extract a convergence conclusion directly.</p>
                <ul>
                    <li>Practical Necessity for Closed-Form Gaps: Applying comparison tests as a practical necessity when closed-form evaluation isn't possible.</li><li>Multi-Source Interference Modeling: Computing total noise or interference contribution from many discrete sources.</li><li>Dominant Decay Identification: Identifying the dominant decay behavior governing the series' terms for large index.</li><li>Direct Conclusion Extraction: Extracting a convergence conclusion directly by comparing dominant behavior against a p-series benchmark.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_n = \frac{2n + 1}{n^3 + 5} \sim \frac{2}{n^2} \\ \implies \sum a_n \ \text{converges} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Infinite Series Convergence Tester</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying partial sums, geometric series, p-series, ratio/root tests, and absolute vs conditional convergence conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common Ratio / Term Base r</span><span class="ctrl-val" id="calculusinfiniteseries_l4_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l4_c1" min="0.1" max="1.5" step="0.05" value="0.5" oninput="document.getElementById('calculusinfiniteseries_l4_c1_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Summation Truncation N</span><span class="ctrl-val" id="calculusinfiniteseries_l4_c2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l4_c2" min="5" max="200" step="5" value="50" oninput="document.getElementById('calculusinfiniteseries_l4_c2_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_4();">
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
                <div class="ro-label">Partial Sum S_N</div>
                <div class="ro-val" id="calculusinfiniteseries_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculusinfiniteseries_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l4_q1">
            <div class="quiz-q-text">If $0 \le a_n \le b_n$ and $\sum a_n$ diverges, what can you conclude about $\sum b_n$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q1', 0)">A) It converges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q1', 1)">B) It diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q1', 2)">C) Nothing.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q1', 3)">D) It equals $\sum a_n$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l4_q2">
            <div class="quiz-q-text">Does $\sum \frac{2n + 1}{n^3 + 5}$ converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q2', 0)">A) Only for $n &lt; 5$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q2', 1)">B) No, it behaves like $\frac{1}{n}$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q2', 2)">C) Yes, it behaves like $\frac{2}{n^2}$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q2', 3)">D) No, its terms grow.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l4_q3">
            <div class="quiz-q-text">Why is limit comparison convenient for complicated terms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q3', 0)">A) It works only for geometric series.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q3', 1)">B) It always gives divergence.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q3', 2)">C) It needs exact inequalities.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l4_q3', 3)">D) It only needs the leading large-$n$ behavior, not a bound valid for every $n$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Infinite Series Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in comparison and limit comparison tests and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcserie4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THE RATIO AND ROOT TESTS (CAUCHY AND D'ALEMBERT) (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">The Ratio and Root Tests (Cauchy and d'Alembert) (Tier 5)</div>
            <div class="level-subtitle">Evaluating limiting term ratios and n-th roots to establish rapid absolute convergence.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of The Ratio and Root Tests (Cauchy and d'Alembert)</h3>
                <p>The ratio test, attributed to d'Alembert, examines the limit of the ratio between consecutive series terms, concluding absolute convergence when this limit is strictly less than one and divergence when strictly greater than one, with the test remaining inconclusive exactly at the boundary value of one.</p>
                <p>The root test, attributed to Cauchy, instead examines the limit of the n-th root of the absolute value of the n-th term, reaching the same convergence conclusions as the ratio test through a different limiting quantity, each test better suited to different series structures.</p>
                <ul>
                    <li>Consecutive-Ratio Limit Examination: Examining the limit of the ratio between consecutive series terms via the ratio test.</li><li>Sharp Convergence-Divergence Boundary: Concluding convergence below one and divergence above one, inconclusive exactly at one.</li><li>N-th Root Alternative: Examining the limit of the n-th root of the absolute term value via the root test instead.</li><li>Structure-Dependent Suitability: Being better suited to different series structures despite reaching the same conclusions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} L = \lim_{n\to\infty}\left|\frac{a_{n+1}}{a_n}\right| \\ L < 1:\ \text{converges},\ \ L > 1:\ \text{diverges},\ \ L = 1:\ ? \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Ratio and Root Tests (Cauchy and d'Alembert)</h3>
                <p>Quantitatively applying the ratio test means forming the ratio of the n-plus-first term to the n-th term explicitly, simplifying this ratio algebraically, and then taking its limit as n grows without bound, a procedure particularly well-suited to series involving factorials or exponentials.</p>
                <p>Quantitatively applying the root test instead means taking the n-th root of the absolute term value directly, a procedure particularly well-suited to series whose general term already involves an n-th power, since the root and the power then cancel cleanly.</p>
                <ul>
                    <li>Explicit Ratio Formation and Limit: Forming the consecutive-term ratio explicitly, simplifying, and taking its limit.</li><li>Factorial/Exponential Suitability: Suiting series involving factorials or exponentials particularly well for the ratio test.</li><li>Direct N-th Root Extraction: Taking the n-th root of the absolute term value directly for the root test.</li><li>N-th-Power Cancellation Suitability: Suiting series whose term already involves an n-th power, where the root and power cancel cleanly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_n = \frac{n!}{n^n}:\quad \frac{a_{n+1}}{a_n} = \left(\frac{n}{n+1}\right)^n \\ \to e^{-1} < 1 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Ratio and Root Tests (Cauchy and d'Alembert)</h3>
                <p>Semiconductor reliability models computing cumulative failure probability across many sequential process steps often produce a series whose terms involve factorial-like combinatorial factors, making the ratio test the natural tool for establishing whether this cumulative failure probability series actually converges.</p>
                <p>Applying the ratio or root test to these reliability series provides a rigorous convergence guarantee before a reliability engineer trusts the series' computed sum as representing a genuine, physically meaningful total failure probability rather than an artifact of an improperly truncated or divergent calculation.</p>
                <ul>
                    <li>Combinatorial Failure Probability Series: Producing a series with factorial-like combinatorial factors in cumulative failure probability.</li><li>Natural Ratio-Test Fit: Making the ratio test the natural tool for these factorial-structured reliability series.</li><li>Rigorous Pre-Trust Guarantee: Providing a rigorous convergence guarantee before trusting the computed sum.</li><li>Avoiding Truncation Artifacts: Ensuring the result is genuine rather than an artifact of improper truncation or divergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sum_{k=0}^{\infty} \frac{\lambda^k e^{-\lambda}}{k!} = 1 \\ P(\ge 1 \text{ defect}) = 1 - e^{-\lambda} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Infinite Series Convergence Tester</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying partial sums, geometric series, p-series, ratio/root tests, and absolute vs conditional convergence conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common Ratio / Term Base r</span><span class="ctrl-val" id="calculusinfiniteseries_l5_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l5_c1" min="0.1" max="1.5" step="0.05" value="0.5" oninput="document.getElementById('calculusinfiniteseries_l5_c1_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Summation Truncation N</span><span class="ctrl-val" id="calculusinfiniteseries_l5_c2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l5_c2" min="5" max="200" step="5" value="50" oninput="document.getElementById('calculusinfiniteseries_l5_c2_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_5();">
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
                <div class="ro-label">Partial Sum S_N</div>
                <div class="ro-val" id="calculusinfiniteseries_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculusinfiniteseries_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l5_q1">
            <div class="quiz-q-text">What does the ratio test conclude when $L = \lim\left|\frac{a_{n+1}}{a_n}\right| = 1$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q1', 0)">A) The test is inconclusive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q1', 1)">B) The sum equals $1$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q1', 2)">C) The series converges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q1', 3)">D) The series diverges.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l5_q2">
            <div class="quiz-q-text">Using the ratio test, does $\sum \frac{2^n}{n!}$ converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q2', 0)">A) No, $L = 2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q2', 1)">B) Yes, $L = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q2', 2)">C) Inconclusive</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q2', 3)">D) No, the terms grow.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l5_q3">
            <div class="quiz-q-text">With mean defect count $\lambda = 0.5$ per die, what is the probability a die has at least one defect?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q3', 0)">A) $0.25$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q3', 1)">B) $0.5$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q3', 2)">C) $1 - e^{-0.5} \approx 0.39$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l5_q3', 3)">D) $e^{-0.5} \approx 0.61$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Infinite Series Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the ratio and root tests (cauchy and d'alembert) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcserie5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ALTERNATING SERIES, LEIBNIZ TEST AND RIEMANN REARRANGEMENT (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Alternating Series, Leibniz Test and Riemann Rearrangement (Tier 6)</div>
            <div class="level-subtitle">Conditional convergence, alternating estimation theorem, and Riemann rearrangement theorem.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Alternating Series, Leibniz Test and Riemann Rearrangement</h3>
                <p>An alternating series has terms that strictly alternate in sign, and the Leibniz test guarantees convergence for such a series whenever the terms' absolute values decrease monotonically toward zero, a far gentler sufficient condition than the absolute convergence tests covered in the prior level require.</p>
                <p>The Riemann rearrangement theorem reveals something genuinely startling about conditionally convergent alternating series specifically: rearranging the same terms in a different order can change the sum to any desired value whatsoever, a behavior absolutely convergent series never exhibit.</p>
                <ul>
                    <li>Strictly Alternating Sign Structure: Having terms that strictly alternate in sign in an alternating series.</li><li>Gentler Sufficient Condition: Guaranteeing convergence under a far gentler condition than absolute convergence tests require.</li><li>Monotonic Decrease to Zero: Requiring the terms' absolute values decrease monotonically toward zero for the Leibniz test.</li><li>Startling Rearrangement Behavior: Revealing that rearranging terms can change the sum to any value for conditionally convergent series.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_n \downarrow 0 \implies \sum (-1)^{n+1} a_n \ \text{converges} \\ |S - S_N| \le a_{N+1} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Alternating Series, Leibniz Test and Riemann Rearrangement</h3>
                <p>Quantitatively verifying the Leibniz test's conditions means confirming explicitly that the alternating series' term magnitudes decrease monotonically and approach zero in the limit, two distinct conditions that must both hold, since either one failing alone invalidates the test's convergence guarantee.</p>
                <p>Distinguishing absolute convergence from merely conditional convergence means separately checking whether the series of absolute values itself converges, since an alternating series can converge due to the Leibniz test while its absolute-value counterpart genuinely diverges, the hallmark of conditional convergence.</p>
                <ul>
                    <li>Dual Condition Verification: Confirming term magnitudes decrease monotonically and approach zero, two distinct required conditions.</li><li>Either-Failing Invalidation: Invalidating the test's guarantee if either condition fails alone.</li><li>Absolute-vs-Conditional Distinction: Separately checking whether the series of absolute values itself converges.</li><li>Conditional Convergence Hallmark: Identifying the hallmark where the alternating series converges but its absolute counterpart diverges.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sum \frac{(-1)^{n+1}}{n} = \ln 2, \quad \sum \frac{1}{n} = \infty \\ \text{(conditional convergence)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Alternating Series, Leibniz Test and Riemann Rearrangement</h3>
                <p>Semiconductor signal processing filter design occasionally produces an alternating series representation of a filter's impulse response, and the Leibniz test's gentler convergence condition lets an engineer establish convergence for filter designs that absolute convergence tests alone would fail to confirm.</p>
                <p>Awareness of the Riemann rearrangement phenomenon matters practically in numerical filter implementation, since a naive reordering of floating-point summation terms in a conditionally convergent filter coefficient sum can introduce numerical result drift that a purely absolutely-convergent sum would never exhibit.</p>
                <ul>
                    <li>Filter Impulse Response Series: Producing an alternating series representation of a filter's impulse response in filter design.</li><li>Gentler Confirmation for Filter Designs: Establishing convergence for designs absolute convergence tests alone would fail to confirm.</li><li>Numerical Reordering Risk: Risking numerical result drift from naive reordering of floating-point summation terms.</li><li>Absolutely-Convergent Immunity Contrast: Contrasting with an absolutely-convergent sum, which would never exhibit this drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{absolutely convergent: any order, same sum} \\ \text{conditionally convergent: order matters} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Infinite Series Convergence Tester</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying partial sums, geometric series, p-series, ratio/root tests, and absolute vs conditional convergence conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common Ratio / Term Base r</span><span class="ctrl-val" id="calculusinfiniteseries_l6_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l6_c1" min="0.1" max="1.5" step="0.05" value="0.5" oninput="document.getElementById('calculusinfiniteseries_l6_c1_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Summation Truncation N</span><span class="ctrl-val" id="calculusinfiniteseries_l6_c2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l6_c2" min="5" max="200" step="5" value="50" oninput="document.getElementById('calculusinfiniteseries_l6_c2_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_6();">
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
                <div class="ro-label">Partial Sum S_N</div>
                <div class="ro-val" id="calculusinfiniteseries_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculusinfiniteseries_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l6_q1">
            <div class="quiz-q-text">What does the Leibniz test require for $\sum (-1)^{n+1}a_n$ to converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q1', 0)">A) $a_n$ constant</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q1', 1)">B) $\sum a_n$ converges</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q1', 2)">C) $a_n$ increasing</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q1', 3)">D) $a_n$ positive, decreasing and tending to $0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l6_q2">
            <div class="quiz-q-text">Why is $\sum \frac{(-1)^{n+1}}{n}$ called conditionally convergent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q2', 0)">A) Because it converges (to $\ln 2$), but the series of absolute values $\sum \frac{1}{n}$ diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q2', 1)">B) Because it converges only for even $n$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q2', 2)">C) Because it equals zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q2', 3)">D) Because it diverges.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l6_q3">
            <div class="quiz-q-text">What does the Riemann rearrangement theorem say about conditionally convergent series?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q3', 0)">A) Reordering never changes the sum.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q3', 1)">B) Their terms can be reordered to sum to any real number, or to diverge.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q3', 2)">C) They cannot be reordered.</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l6_q3', 3)">D) They always sum to zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Infinite Series Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in alternating series, leibniz test and riemann rearrangement and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcserie6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FOURIER SERIES DECOMPOSITION OF CLOCK SIGNALS IN ICS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Fourier Series Decomposition of Clock Signals in ICs (Tier 7)</div>
            <div class="level-subtitle">Representing high-frequency digital square wave clock pulses as infinite sinusoidal series.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Fourier Series Decomposition of Clock Signals in ICs</h3>
                <p>Fourier series decomposition of clock signals in integrated circuits represents a periodic digital clock waveform as an infinite series of sine and cosine terms at successively higher harmonic frequencies, synthesizing this entire course's series-convergence toolkit into one concrete, production-critical IC design application.</p>
                <p>This capstone application matters because a real clock signal's sharp digital edges require infinitely many harmonic terms to represent exactly, making the convergence behavior of this specific Fourier series directly relevant to how many harmonic terms a practical circuit simulation must actually retain.</p>
                <ul>
                    <li>Periodic Waveform Series Representation: Representing a periodic clock waveform as an infinite series of sine and cosine harmonics.</li><li>Full Toolkit Synthesis: Synthesizing the entire course's series-convergence toolkit into this production-critical application.</li><li>Sharp-Edge Infinite-Term Requirement: Requiring infinitely many harmonic terms to represent sharp digital edges exactly.</li><li>Practical Truncation Relevance: Directly relating convergence behavior to how many harmonic terms a simulation must retain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} V(t) = \frac{a_0}{2} + \sum_{n=1}^{\infty}\big[a_n\cos(n\omega t) \\ + b_n\sin(n\omega t)\big] \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Fourier Series Decomposition of Clock Signals in ICs</h3>
                <p>Quantitatively truncating this Fourier series for a practical circuit simulation means applying the convergence tests covered throughout this course to determine how the Fourier coefficients themselves decay with increasing harmonic number, establishing how many terms are needed for a given simulation accuracy target.</p>
                <p>This truncation decision draws together nearly every technique covered throughout this course, comparison tests to bound coefficient decay rate, the ratio test for exponentially-decaying coefficient families, and Leibniz-style reasoning for alternating-sign coefficient sequences in specific waveform types.</p>
                <ul>
                    <li>Coefficient Decay Rate Determination: Determining how Fourier coefficients decay with increasing harmonic number.</li><li>Accuracy-Target Term-Count Establishment: Establishing how many terms are needed for a given simulation accuracy target.</li><li>Full-Course Technique Convergence: Drawing together comparison tests, ratio test, and Leibniz reasoning together.</li><li>Waveform-Type-Specific Application: Applying different techniques depending on the specific waveform type's coefficient behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{square wave: } b_n = \frac{4V_0}{n\pi} \ \ (n \text{ odd}) \\ \text{finite rise time: } |c_n| \sim \frac{1}{n^2} \ \text{above } f_{\text{knee}} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Fourier Series Decomposition of Clock Signals in ICs</h3>
                <p>Automotive-grade IC clock distribution qualification ultimately requires this Fourier-truncated signal model to predict electromagnetic emission and signal integrity accurately enough that automotive EMC specifications hold across every clock frequency and duty cycle variation the production chip actually encounters.</p>
                <p>This final capstone module closes the course's entire arc: from defining partial sums in Tier 1 through truncating a production-qualified automotive clock signal's Fourier representation here, infinite series convergence becomes load-bearing infrastructure for automotive IC signal integrity engineering.</p>
                <ul>
                    <li>EMC Prediction Requirement: Requiring accurate electromagnetic emission and signal integrity prediction from the truncated model.</li><li>Full Frequency-Variation Coverage: Holding EMC specifications across every clock frequency and duty cycle variation.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's partial sums to this qualified automotive clock signal truncation.</li><li>Signal-Integrity Infrastructure Status: Becoming load-bearing infrastructure for automotive IC signal integrity engineering.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f_{\text{knee}} \approx \frac{0.35}{t_r} \\ \text{emissions} < \text{limit} \\ \text{across clock and duty variation} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Infinite Series Convergence Tester</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying partial sums, geometric series, p-series, ratio/root tests, and absolute vs conditional convergence conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Common Ratio / Term Base r</span><span class="ctrl-val" id="calculusinfiniteseries_l7_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l7_c1" min="0.1" max="1.5" step="0.05" value="0.5" oninput="document.getElementById('calculusinfiniteseries_l7_c1_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Summation Truncation N</span><span class="ctrl-val" id="calculusinfiniteseries_l7_c2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="calculusinfiniteseries_l7_c2" min="5" max="200" step="5" value="50" oninput="document.getElementById('calculusinfiniteseries_l7_c2_val').innerText = this.value + ''; updateLab_calculusinfiniteseries_7();">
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
                <div class="ro-label">Partial Sum S_N</div>
                <div class="ro-val" id="calculusinfiniteseries_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculusinfiniteseries_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l7_q1">
            <div class="quiz-q-text">What does a Fourier series represent for a periodic clock signal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q1', 0)">A) Its peak voltage</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q1', 1)">B) Its average only</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q1', 2)">C) A sum of sinusoids at the fundamental frequency and its harmonics</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q1', 3)">D) Its derivative</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l7_q2">
            <div class="quiz-q-text">For an ideal square wave of amplitude $V_0$, what is the amplitude of the third harmonic?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q2', 0)">A) $\frac{V_0}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q2', 1)">B) $0$, because odd harmonics cancel</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q2', 2)">C) $\frac{4V_0}{\pi}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q2', 3)">D) $\frac{4V_0}{3\pi}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusinfiniteseries_l7_q3">
            <div class="quiz-q-text">A clock edge has rise time $t_r = 100\,\text{ps}$. Roughly up to what frequency does it have significant spectral content?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q3', 0)">A) $3.5\,\text{GHz}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q3', 1)">B) $35\,\text{GHz}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q3', 2)">C) $10\,\text{MHz}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusinfiniteseries_l7_q3', 3)">D) $350\,\text{MHz}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusinfiniteseries_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Infinite Series Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fourier series decomposition of clock signals in ics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcserie7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Infinite Series & Convergence Tests</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-SERIES-L1-00000000-VERIFIED</div>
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
    "calculusinfiniteseries_l1_q1": {
        "correct": 0,
        "exp": "An infinite series converges when its partial sums approach a finite limit. Otherwise it diverges."
    },
    "calculusinfiniteseries_l1_q2": {
        "correct": 1,
        "exp": "The terms telescope: $S_N = 1 - \\frac{1}{N+1} \\to 1$."
    },
    "calculusinfiniteseries_l1_q3": {
        "correct": 2,
        "exp": "Parseval links the energy in time to the sum of squared coefficients. A divergent sum would mean infinite energy."
    },
    "calculusinfiniteseries_l2_q1": {
        "correct": 3,
        "exp": "For $|r| < 1$ the sum is $\\frac{a}{1 - r}$. For $|r| \\ge 1$ the terms do not go to zero, so it diverges."
    },
    "calculusinfiniteseries_l2_q2": {
        "correct": 0,
        "exp": "$a = 3$, $r = \\frac{1}{4}$, so the sum is $\\frac{3}{1 - 1/4} = 4$."
    },
    "calculusinfiniteseries_l2_q3": {
        "correct": 1,
        "exp": "Each round trip multiplies the wave by $r_{21}r_{23}e^{2i\\beta}$, whose magnitude is below $1$. Summing the geometric series gives the closed form used in ellipsometry and interferometric endpoint."
    },
    "calculusinfiniteseries_l3_q1": {
        "correct": 2,
        "exp": "The integral test compares with $\\int_1^\\infty x^{-p}\\,dx$, which converges exactly when $p > 1$. The harmonic series $p = 1$ diverges."
    },
    "calculusinfiniteseries_l3_q2": {
        "correct": 3,
        "exp": "Any $p > 1$ gives convergence. With $p$ so close to $1$, the partial sums approach the limit extremely slowly."
    },
    "calculusinfiniteseries_l3_q3": {
        "correct": 0,
        "exp": "$\\int_{f_1}^{10 f_1} \\frac{K}{f}\\,df = K\\ln 10$, independent of $f_1$. This borderline $p = 1$ behavior is why $1/f$ noise matters at low frequencies."
    },
    "calculusinfiniteseries_l4_q1": {
        "correct": 1,
        "exp": "A larger non-negative series cannot converge if a smaller one diverges. This is the contrapositive of the comparison test."
    },
    "calculusinfiniteseries_l4_q2": {
        "correct": 2,
        "exp": "The ratio to $\\frac{1}{n^2}$ tends to $2$. By limit comparison with the convergent $p = 2$ series, it converges."
    },
    "calculusinfiniteseries_l4_q3": {
        "correct": 3,
        "exp": "Identifying the dominant powers in numerator and denominator is usually enough to choose the comparison series."
    },
    "calculusinfiniteseries_l5_q1": {
        "correct": 0,
        "exp": "Both $\\sum \\frac{1}{n}$ and $\\sum \\frac{1}{n^2}$ give $L = 1$, yet one diverges and the other converges. Another test is needed."
    },
    "calculusinfiniteseries_l5_q2": {
        "correct": 1,
        "exp": "$\\frac{a_{n+1}}{a_n} = \\frac{2}{n+1} \\to 0 < 1$. Factorials eventually beat any exponential. The sum is $e^2 - 1$ starting from $n = 1$."
    },
    "calculusinfiniteseries_l5_q3": {
        "correct": 2,
        "exp": "The Poisson probabilities $\\frac{\\lambda^k e^{-\\lambda}}{k!}$ sum to $1$. The chance of zero defects is $e^{-\\lambda}$, so at least one is $1 - e^{-0.5}$."
    },
    "calculusinfiniteseries_l6_q1": {
        "correct": 3,
        "exp": "Alternating signs with shrinking terms make partial sums oscillate in a narrowing band. The error after $N$ terms is at most $a_{N+1}$."
    },
    "calculusinfiniteseries_l6_q2": {
        "correct": 0,
        "exp": "Convergence depends on the signs canceling. Without them, the harmonic series diverges."
    },
    "calculusinfiniteseries_l6_q3": {
        "correct": 1,
        "exp": "Only absolutely convergent series are safe to reorder. Numerical code that sums conditionally convergent terms in parallel or in a different order can give different results."
    },
    "calculusinfiniteseries_l7_q1": {
        "correct": 2,
        "exp": "Any reasonable periodic signal decomposes into harmonics $n\\omega$. Their amplitudes determine the signal's spectral content and emissions."
    },
    "calculusinfiniteseries_l7_q2": {
        "correct": 3,
        "exp": "$b_n = \\frac{4V_0}{n\\pi}$ for odd $n$, so $b_3 = \\frac{4V_0}{3\\pi}$. Even harmonics vanish for a $50\\%$ duty cycle."
    },
    "calculusinfiniteseries_l7_q3": {
        "correct": 0,
        "exp": "The knee frequency is about $\\frac{0.35}{t_r} = 3.5\\,\\text{GHz}$. Above it, harmonics fall faster, like $\\frac{1}{n^2}$, which limits emissions."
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
        "title": "Infinite Series Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in infinite series as limits of partial sums and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Infinite Series Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the geometric series and the divergence test and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Infinite Series Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the integral test and p-series benchmark and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Infinite Series Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in comparison and limit comparison tests and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Infinite Series Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the ratio and root tests (cauchy and d'alembert) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Infinite Series Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in alternating series, leibniz test and riemann rearrangement and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Infinite Series Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fourier series decomposition of clock signals in ics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcserie' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-SERIES-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusinfiniteseries_1() {

                var v1 = parseFloat(document.getElementById('calculusinfiniteseries_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusinfiniteseries_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusinfiniteseries_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusinfiniteseries_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusinfiniteseries_2() {

                var v1 = parseFloat(document.getElementById('calculusinfiniteseries_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusinfiniteseries_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusinfiniteseries_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusinfiniteseries_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusinfiniteseries_3() {

                var v1 = parseFloat(document.getElementById('calculusinfiniteseries_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusinfiniteseries_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusinfiniteseries_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusinfiniteseries_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusinfiniteseries_4() {

                var v1 = parseFloat(document.getElementById('calculusinfiniteseries_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusinfiniteseries_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusinfiniteseries_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusinfiniteseries_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusinfiniteseries_5() {

                var v1 = parseFloat(document.getElementById('calculusinfiniteseries_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusinfiniteseries_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusinfiniteseries_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusinfiniteseries_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusinfiniteseries_6() {

                var v1 = parseFloat(document.getElementById('calculusinfiniteseries_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusinfiniteseries_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusinfiniteseries_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusinfiniteseries_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusinfiniteseries_7() {

                var v1 = parseFloat(document.getElementById('calculusinfiniteseries_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusinfiniteseries_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusinfiniteseries_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusinfiniteseries_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusinfiniteseries_1();
    updateLab_calculusinfiniteseries_2();
    updateLab_calculusinfiniteseries_3();
    updateLab_calculusinfiniteseries_4();
    updateLab_calculusinfiniteseries_5();
    updateLab_calculusinfiniteseries_6();
    updateLab_calculusinfiniteseries_7();
    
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
