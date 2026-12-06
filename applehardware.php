<?php
// CFS Apple Hardware
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Apple Hardware | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Apple Hardware: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Hardware engineering, Apple silicon SoC architectures, unified memory, thermal design, and system-level packaging for professional Mac computing.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/applehardware.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Apple Hardware | CFS Masterclasses">
    <meta property="og:description" content="Hardware engineering, Apple silicon SoC architectures, unified memory, thermal design, and system-level packaging for professional Mac computing.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/applehardware.php">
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
            padding: 60px 24px 40px;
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
            max-width: 840px;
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
            position: sticky; top: 57px; z-index: 990;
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
            max-width: 1200px;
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
            max-width: 780px;
            margin-top: 6px;
        }

        /* Module Grid */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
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
.cfs2-cta{display:inline-flex;align-items:center;height:40px;padding:0 16px;background:#76b900;color:#000;font-weight:600;font-size:14px;text-decoration:none;white-space:nowrap}
.cfs2-cta:hover{background:#8fd400}
.cfs2-menu{display:none;margin-left:auto;background:none;border:0;color:#fff;width:44px;height:44px;cursor:pointer}
.cfs2-menu svg{width:26px;height:26px;margin:auto;display:block}
.cfs2-ftr{background:#1a1a1a;color:#cfcfcf;padding:56px 0 0;font-size:14.5px;margin-top:48px}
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
 .cfs2-hdr.open .cfs2-nav a{padding:13px 8px;border-bottom:1px solid #1e1e1e;font-size:16px}}
.cfs2-ad{max-width:1240px;margin:36px auto 0;padding:0 24px}
ins.adsbygoogle[data-ad-status="unfilled"]{display:none!important}
@media (max-width:600px){.cfs2-ad{padding:0 16px}.cfs2-in{padding:0 16px}.cfs2-brand{font-size:15.5px}.cfs2-brand img{width:30px;height:30px}.cfs2-top{grid-template-columns:1fr 1fr}}
</style><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/#simulators" data-nav="simulators">Simulators</a><a href="/#demos" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="cfs2-cta" href="/request-assessment/#request">Request Assessment</a>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/applehardware.php" style="color: #76b900; font-weight: 700;">Apple Hardware <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS macOS Masterclass • 7 Academic Tiers
    </div>
    <h1>Apple Hardware</h1>
    <p>Hardware engineering, Apple silicon SoC architectures, unified memory, thermal design, and system-level packaging for professional Mac computing.</p>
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

<!-- LEVEL 1: MAC LOGIC BOARD & SYSTEM ARCHITECTURE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Mac Logic Board & System Architecture (Tier 1)</div>
            <div class="level-subtitle">Foundational layout of modern Mac logic boards, system buses, and power delivery rails.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Architectural Foundations of Mac Logic Board & System Architecture</h3>
                <p>The Mac logic board integrates the Apple Silicon SoC, power delivery rails, and system buses onto a single high-density substrate, routing hundreds of power and signal traces between the SoC package, memory, and I/O controllers within a few square inches.</p>
                <p>Multi-phase voltage regulators step battery or AC input down to the SoC's sub-1V core rail while independent rails serve memory, I/O, and sensor subsystems, each with its own sequencing and inrush-current requirements.</p>
                <ul>
                    <li><strong>Power Rail Topology:</strong> Sequencing multi-phase VRs that supply the SoC core, memory, and I/O rails independently.</li><li><strong>Trace Routing Density:</strong> Fitting hundreds of high-speed signal traces into a board a few square inches in size.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{total}} = P_{\text{dynamic}} + P_{\text{static}} = \alpha C V^2 f + I_{\text{leak}} V$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Mac Logic Board & System Architecture</h3>
                <p>Dynamic voltage and frequency scaling algorithms continuously trade clock speed against supply voltage, following the power equation that couples switching activity, capacitance, and leakage current to measured thermal and battery state.</p>
                <p>The scheduler cooperates with DVFS by migrating threads toward performance or efficiency cores based on real-time power budget, rather than treating clock speed as fixed.</p>
                <ul>
                    <li><strong>DVFS Control Loop:</strong> Adjusting core voltage and frequency in real time against the dynamic/static power equation.</li><li><strong>Scheduler Cooperation:</strong> Migrating threads between performance and efficiency cores based on live power budget.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{cycle}} = \frac{1}{f_{\text{clk}}}, \quad \text{Timing Margin} = T_{\text{cycle}} - t_{\text{pd}} - t_{\text{su}} > 0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Mac Logic Board & System Architecture</h3>
                <p>Every logic board undergoes automated optical inspection and in-circuit test before SoC placement, screening for solder bridging, missing passives, and trace opens that would otherwise surface as field failures.</p>
                <p>Binning separates SoCs by achieved clock speed and leakage current, routing each part to the product tier and thermal envelope it can reliably sustain across its warranty life.</p>
                <ul>
                    <li><strong>Automated Optical Inspection:</strong> Screening every board for solder defects before SoC placement.</li><li><strong>SoC Binning:</strong> Routing silicon by clock speed and leakage into the product tier it can sustain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = e^{-D_0 A}, \quad f_{\max} \sim \mathcal{N}(\mu, \sigma^2)\ \text{(SKU binning)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Apple Silicon Unified Memory & Thermal Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying Apple hardware engineering, unified memory, SoC packaging, and silicon integration workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bus Width (Bits)</span><span class="ctrl-val" id="applehardware_l1_c1_val">512bits</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l1_c1" min="128" max="1024" step="128" value="512" oninput="document.getElementById('applehardware_l1_c1_val').innerText = this.value + 'bits'; updateLab_applehardware_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Die Power (Watts)</span><span class="ctrl-val" id="applehardware_l1_c2_val">45W</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l1_c2" min="15" max="120" step="5" value="45" oninput="document.getElementById('applehardware_l1_c2_val').innerText = this.value + 'W'; updateLab_applehardware_1();">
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
                <div class="ro-label">Peak Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="applehardware_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Equilibrium State</div>
                <div class="ro-val" id="applehardware_l1_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l1_q1">
            <div class="quiz-q-text">What is the primary engineering purpose of Mac Logic Board & System Architecture, specifically regarding foundational layout of modern mac logic boards, system buses, and power delivery rails?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q1', 0)">A) Apple Silicon's unified high-bandwidth memory and dedicated co-processors are routed through independently sequenced power rails, letting the logic board optimize system buses and power delivery for the SoC's workload in real time.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q1', 1)">B) It routes every power rail through a single shared regulator, so any load on one subsystem droops voltage for all the others simultaneously.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q1', 2)">C) It places the SoC, memory, and I/O controllers on separate boards connected by ribbon cables to simplify repair.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q1', 3)">D) It relies entirely on software throttling to manage power, with no dedicated voltage regulation hardware on the board at all.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l1_q2">
            <div class="quiz-q-text">Given $P_{\text{total}} = P_{\text{dynamic}} + P_{\text{static}} = \alpha C V^2 f + I_{\text{leak}} V$, which factor would an engineer adjust first to improve foundational layout of modern mac logic boards, system buses, and power delivery rails?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q2', 0)">A) Disconnecting the battery mid-workload to see whether the SoC throttles immediately.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q2', 1)">B) Measuring only ambient room temperature, assuming die temperature always tracks it exactly.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q2', 2)">C) An engineer would profile dynamic and static power contributions separately under real workloads, since the equation's two terms respond differently to voltage/frequency scaling versus leakage-driven idle power.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q2', 3)">D) Running the workload once and treating that single sample as statistically conclusive.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l1_q3">
            <div class="quiz-q-text">What is the single most important validation step before shipping a design that depends on Mac Logic Board & System Architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q3', 0)">A) The most important validation step is confirming the logic board's power sequencing and thermal behavior under sustained worst-case load, not just a brief burst test, before the design ships.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q3', 1)">B) Skipping code-signing verification to speed up internal build iteration before final release.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q3', 2)">C) Assuming kernel panics are rare enough in testing that production telemetry isn't necessary.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l1_q3', 3)">D) Deferring all security policy checks to a future OS update rather than the current release.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Apple Hardware Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in mac logic board & system architecture and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsapplhw1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: UNIFIED MEMORY ARCHITECTURE (UMA) (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Unified Memory Architecture (UMA) (Tier 2)</div>
            <div class="level-subtitle">Multi-channel high-bandwidth LPDDR5/LPDDR5X memory sharing between CPU, GPU, and NPU.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Architectural Foundations of Unified Memory Architecture (UMA)</h3>
                <p>UMA places CPU, GPU, and Neural Engine on a single pool of high-bandwidth LPDDR memory behind a shared memory controller, eliminating the explicit copy step that discrete-memory GPUs require before each compute pass.</p>
                <p>A wide, multi-channel bus and large on-die cache keep every compute engine fed simultaneously, since all of them contend for the same physical DRAM behind one controller.</p>
                <ul>
                    <li><strong>Shared Memory Pool:</strong> Giving CPU, GPU, and Neural Engine access to one physical DRAM pool with no explicit copies.</li><li><strong>Multi-Channel Bus Width:</strong> Sizing the LPDDR interface wide enough that no single engine starves the others.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bandwidth} = \text{BusWidth} \times \text{ClockRate} \times 2 \quad (\text{up to } 800\,\text{GB/s})$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Unified Memory Architecture (UMA)</h3>
                <p>The memory controller arbitrates bandwidth between simultaneous CPU, GPU, and media-engine requests using the aggregate bus-width-times-clock-rate bandwidth ceiling as its hard budget.</p>
                <p>Software that holds large zero-copy buffers shared between CPU and GPU instead of issuing explicit transfers is what actually lets applications approach the theoretical bandwidth ceiling.</p>
                <ul>
                    <li><strong>Bandwidth Arbitration:</strong> Scheduling simultaneous CPU/GPU/media requests against a hard aggregate bandwidth ceiling.</li><li><strong>Zero-Copy Buffers:</strong> Letting CPU and GPU share one buffer instead of issuing explicit memory transfers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{access}} = t_{\text{row}} + t_{\text{col}} + t_{\text{burst}}, \quad \text{Effective BW} = \frac{\text{Data}}{t_{\text{access}}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Unified Memory Architecture (UMA)</h3>
                <p>Package-on-package LPDDR dies are tested for row-hammer resistance and timing margin before being paired with a given SoC bin, since a marginal memory die would silently corrupt data under heavy concurrent access.</p>
                <p>Fleet telemetry tracks memory-pressure jetsam events in the field, feeding back into how aggressively future OS releases compress or evict background app memory.</p>
                <ul>
                    <li><strong>Memory Die Qualification:</strong> Screening LPDDR dies for timing margin and row-hammer resistance before SoC pairing.</li><li><strong>Field Memory-Pressure Telemetry:</strong> Using real jetsam-event data to tune OS memory compression policy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UMA Capacity} = n_{\text{dies}} \times \text{DensityPerDie}, \quad \text{Cost/GB} \downarrow\ \text{with scale}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Apple Silicon Unified Memory & Thermal Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying Apple hardware engineering, unified memory, SoC packaging, and silicon integration workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bus Width (Bits)</span><span class="ctrl-val" id="applehardware_l2_c1_val">512bits</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l2_c1" min="128" max="1024" step="128" value="512" oninput="document.getElementById('applehardware_l2_c1_val').innerText = this.value + 'bits'; updateLab_applehardware_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Die Power (Watts)</span><span class="ctrl-val" id="applehardware_l2_c2_val">45W</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l2_c2" min="15" max="120" step="5" value="45" oninput="document.getElementById('applehardware_l2_c2_val').innerText = this.value + 'W'; updateLab_applehardware_2();">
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
                <div class="ro-label">Peak Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="applehardware_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Equilibrium State</div>
                <div class="ro-val" id="applehardware_l2_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l2_q1">
            <div class="quiz-q-text">Which design goal most accurately characterizes Unified Memory Architecture (UMA) in the context of multi-channel high-bandwidth lpddr5/lpddr5x memory sharing between cpu, gpu, and npu?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q1', 0)">A) It keeps CPU and GPU memory in separate physical pools, requiring an explicit copy operation before the GPU can touch any CPU-produced data.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q1', 1)">B) It statically partitions the LPDDR pool into fixed CPU-only and GPU-only regions that can never be resized at runtime.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q1', 2)">C) It routes all memory traffic through a software driver layer instead of a hardware memory controller, adding latency to every access.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q1', 3)">D) A single shared LPDDR pool behind one memory controller lets the CPU, GPU, and NPU read the same physical data without any copy step, which is exactly what makes multi-channel high-bandwidth memory sharing possible.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l2_q2">
            <div class="quiz-q-text">Using $\text{Bandwidth} = \text{BusWidth} \times \text{ClockRate} \times 2 \quad (\text{up to } 800\,\text{GB/s})$ as the governing relationship, what happens to the outcome if the key driving variable increases while others are held constant, in the context of multi-channel high-bandwidth lpddr5/lpddr5x memory sharing between cpu, gpu, and npu?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q2', 0)">A) Assuming theoretical peak bandwidth is always achieved regardless of actual memory access patterns.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q2', 1)">B) Measuring bandwidth only when the GPU is idle, ignoring simultaneous CPU and media-engine contention.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q2', 2)">C) Treating a single synthetic benchmark result as representative of every real application's memory behavior.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q2', 3)">D) An engineer would measure sustained bandwidth under simultaneous CPU/GPU/media contention, since the bus-width-times-clock-rate ceiling only describes the theoretical maximum, not what any single workload actually achieves.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l2_q3">
            <div class="quiz-q-text">Which failure would a field engineer investigate first if Unified Memory Architecture (UMA) underperformed for multi-channel high-bandwidth lpddr5/lpddr5x memory sharing between cpu, gpu, and npu?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q3', 0)">A) Assuming memory-pressure handling can be tuned later via a patch without re-testing jetsam behavior.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q3', 1)">B) Skipping row-hammer qualification on memory dies since it rarely shows up in short demo sessions.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q3', 2)">C) The most important validation step is stress-testing the shared memory pool under simultaneous CPU/GPU/NPU contention to confirm no subsystem starves another under real application load.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l2_q3', 3)">D) Treating a passing synthetic memory benchmark as sufficient proof of real-world application stability.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Apple Hardware Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in unified memory architecture (uma) and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsapplhw2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THERMAL DISSIPATION & ACOUSTIC MANAGEMENT (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Thermal Dissipation & Acoustic Management (Tier 3)</div>
            <div class="level-subtitle">Active vs passive vapor chamber cooling, thermal throttling curves, and fan speed acoustics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Architectural Foundations of Thermal Dissipation & Acoustic Management</h3>
                <p>Heat generated at the SoC die must conduct through the package, a vapor chamber or heat spreader, and finally to either a passive chassis or an active fan stack, each interface adding thermal resistance the design must budget for.</p>
                <p>The governing heat-equation balance between conduction and convection sets the maximum sustained SoC power before junction temperature crosses its throttling threshold.</p>
                <ul>
                    <li><strong>Thermal Stack Budget:</strong> Allocating allowable temperature rise across die, package, and heat-spreader interfaces.</li><li><strong>Sustained Power Ceiling:</strong> Setting the maximum SoC power the thermal stack can reject before throttling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\dot{Q} = \frac{k A (T_{\text{die}} - T_{\text{ambient}})}{L} = h A \Delta T$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Thermal Dissipation & Acoustic Management</h3>
                <p>A closed-loop fan controller reads die temperature and adjusts RPM incrementally rather than snapping to a fixed speed, trading acoustic noise against thermal headroom in real time.</p>
                <p>Firmware predicts an upcoming thermal excursion from recent power-draw trends and preemptively ramps the fan, avoiding the audible RPM spike a purely reactive controller would produce.</p>
                <ul>
                    <li><strong>Closed-Loop Fan Control:</strong> Adjusting RPM incrementally from measured die temperature rather than fixed steps.</li><li><strong>Predictive Ramp:</strong> Anticipating thermal excursions from power-draw trends to avoid audible RPM spikes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RPM}(t) = \text{RPM}(t-1) + K_p e(T) + K_i \textstyle\sum e(T), \quad e(T) = T_{\text{target}} - T_{\text{die}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Thermal Dissipation & Acoustic Management</h3>
                <p>Every chassis design is qualified in an anechoic chamber against a target sound-pressure-level ceiling under full sustained load, since a design that throttles silently is still a design failure if it's too loud to ship.</p>
                <p>Field thermal telemetry from fan RPM and die temperature feeds back into future firmware thermal-policy tuning across the installed fleet.</p>
                <ul>
                    <li><strong>Acoustic Qualification:</strong> Testing chassis designs in an anechoic chamber against a target SPL ceiling under load.</li><li><strong>Fleet Thermal Telemetry:</strong> Tuning firmware thermal policy from real-world fan and temperature data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SPL} = 20\log_{10}\left(\frac{p}{p_0}\right)\,\text{dB(A)}, \quad \text{Target} < 22\,\text{dB(A)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Apple Silicon Unified Memory & Thermal Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying Apple hardware engineering, unified memory, SoC packaging, and silicon integration workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bus Width (Bits)</span><span class="ctrl-val" id="applehardware_l3_c1_val">512bits</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l3_c1" min="128" max="1024" step="128" value="512" oninput="document.getElementById('applehardware_l3_c1_val').innerText = this.value + 'bits'; updateLab_applehardware_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Die Power (Watts)</span><span class="ctrl-val" id="applehardware_l3_c2_val">45W</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l3_c2" min="15" max="120" step="5" value="45" oninput="document.getElementById('applehardware_l3_c2_val').innerText = this.value + 'W'; updateLab_applehardware_3();">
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
                <div class="ro-label">Peak Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="applehardware_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Equilibrium State</div>
                <div class="ro-val" id="applehardware_l3_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l3_q1">
            <div class="quiz-q-text">How would you best describe the core function that Thermal Dissipation & Acoustic Management performs for active vs passive vapor chamber cooling, thermal throttling curves, and fan speed acoustics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q1', 0)">A) It runs the fan at a single fixed speed regardless of measured die temperature, relying purely on the chassis mass to absorb heat.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q1', 1)">B) It shuts the system down completely rather than throttling clock speed whenever thermal limits are approached.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q1', 2)">C) It vents hot air directly over the battery compartment, trading thermal performance for battery longevity.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q1', 3)">D) A closed-loop thermal system pairs vapor-chamber heat spreading with adaptive fan control, trading acoustic headroom for sustained performance under active vs passive cooling conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l3_q2">
            <div class="quiz-q-text">How does $\dot{Q} = \frac{k A (T_{\text{die}} - T_{\text{ambient}})}{L} = h A \Delta T$ get applied in practice when validating active vs passive vapor chamber cooling, thermal throttling curves, and fan speed acoustics during hardware bring-up?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q2', 0)">A) An engineer would measure die temperature against the conduction/convection heat-equation prediction under full sustained load, since a spot measurement at idle says nothing about the governing thermal balance.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q2', 1)">B) Measuring heat dissipation only at idle, ignoring the sustained full-load thermal condition.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q2', 2)">C) Assuming ambient temperature stays constant regardless of enclosure airflow or room conditions.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q2', 3)">D) Relying on a single surface-temperature reading instead of tracking the full thermal gradient.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l3_q3">
            <div class="quiz-q-text">What best practice should a hardware team follow to avoid common pitfalls when implementing Thermal Dissipation & Acoustic Management?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q3', 0)">A) The most important validation step is running the thermal design through sustained full-load testing in an anechoic chamber, confirming both temperature and acoustic targets are met together, not separately.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q3', 1)">B) Shipping without acoustic qualification since users can always just turn the volume up on other audio.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q3', 2)">C) Assuming thermal throttling behavior tuned for one chassis size transfers directly to a different enclosure.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l3_q3', 3)">D) Skipping sustained full-load thermal testing because short burst tests already looked acceptable.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Apple Hardware Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in thermal dissipation & acoustic management and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsapplhw3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THUNDERBOLT 4 & USB4 HIGH-SPEED I/O (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Thunderbolt 4 & USB4 High-Speed I/O (Tier 4)</div>
            <div class="level-subtitle">PCIe tunneling, DisplayPort multiplexing, and DMA protection across 40 Gbps/80 Gbps physical links.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Architectural Foundations of Thunderbolt 4 & USB4 High-Speed I/O</h3>
                <p>Thunderbolt 4 and USB4 share a common physical layer that tunnels PCIe, DisplayPort, and USB traffic simultaneously over the same four-lane connection, negotiated per-device at connect time.</p>
                <p>Channel capacity follows the Shannon-Hartley bound, so signal integrity across the cable and connector directly determines how much of the protocol's nominal 40Gb/s is actually usable.</p>
                <ul>
                    <li><strong>Protocol Tunneling:</strong> Carrying PCIe, DisplayPort, and USB traffic simultaneously over one physical connection.</li><li><strong>Channel Capacity Limit:</strong> Bounding usable throughput by the cable and connector's achievable signal-to-noise ratio.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C = B \log_2\left(1 + \frac{S}{N}\right) \quad (\text{Shannon-Hartley I/O Channel})$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Thunderbolt 4 & USB4 High-Speed I/O</h3>
                <p>A tunneling protocol layer wraps each native packet type in a common transport frame, and the fraction of each frame spent on overhead versus payload sets effective throughput below the raw 40Gb/s link rate.</p>
                <p>Dynamic bandwidth allocation between simultaneous PCIe, display, and USB streams is renegotiated whenever a device is hot-plugged into the shared link.</p>
                <ul>
                    <li><strong>Protocol Overhead Accounting:</strong> Tracking payload-to-overhead ratio to determine effective throughput below link rate.</li><li><strong>Dynamic Bandwidth Renegotiation:</strong> Reallocating link capacity between streams whenever a device is hot-plugged.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{protocol}} = \frac{\text{Payload}}{\text{Payload}+\text{Overhead}}, \quad \text{Effective Throughput} = \eta \times 40\,\text{Gb/s}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Thunderbolt 4 & USB4 High-Speed I/O</h3>
                <p>Every port and cable assembly is qualified against a maximum bit-error-rate specification at Nyquist frequency, since a marginal connector would intermittently drop frames under real-world cable flexing.</p>
                <p>Field return data on port failures feeds directly into connector and cable qualification criteria for the next hardware revision.</p>
                <ul>
                    <li><strong>Cable/Port BER Qualification:</strong> Testing every assembly against a maximum bit-error-rate spec at Nyquist frequency.</li><li><strong>Field Failure Feedback:</strong> Using port-failure return data to tighten the next hardware revision's qualification bar.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BER} < 10^{-12}, \quad \text{Insertion Loss} < 1.5\,\text{dB at Nyquist}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Apple Silicon Unified Memory & Thermal Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying Apple hardware engineering, unified memory, SoC packaging, and silicon integration workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bus Width (Bits)</span><span class="ctrl-val" id="applehardware_l4_c1_val">512bits</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l4_c1" min="128" max="1024" step="128" value="512" oninput="document.getElementById('applehardware_l4_c1_val').innerText = this.value + 'bits'; updateLab_applehardware_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Die Power (Watts)</span><span class="ctrl-val" id="applehardware_l4_c2_val">45W</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l4_c2" min="15" max="120" step="5" value="45" oninput="document.getElementById('applehardware_l4_c2_val').innerText = this.value + 'W'; updateLab_applehardware_4();">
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
                <div class="ro-label">Peak Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="applehardware_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Equilibrium State</div>
                <div class="ro-val" id="applehardware_l4_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l4_q1">
            <div class="quiz-q-text">Which of the following captures what Thunderbolt 4 & USB4 High-Speed I/O is actually responsible for within pcie tunneling, displayport multiplexing, and dma protection across 40 gbps/80 gbps physical links?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q1', 0)">A) It requires a separate physical port for each tunneled protocol, so PCIe, DisplayPort, and USB each need their own connector.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q1', 1)">B) It negotiates link speed once at factory calibration and never renegotiates again regardless of the cable or device plugged in.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q1', 2)">C) A shared four-lane physical layer tunnels PCIe, DisplayPort, and protected DMA traffic simultaneously, negotiating bandwidth allocation per device at connect time across the 40/80 Gbps link.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q1', 3)">D) It discards any packet that doesn't fit neatly into a fixed-size frame, dropping tunneled traffic rather than buffering it.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l4_q2">
            <div class="quiz-q-text">Which term in $C = B \log_2\left(1 + \frac{S}{N}\right) \quad (\text{Shannon-Hartley I/O Channel})$ dominates under worst-case conditions for pcie tunneling, displayport multiplexing, and dma protection across 40 gbps/80 gbps physical links?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q2', 0)">A) An engineer would measure actual achieved throughput against the Shannon-Hartley capacity bound for the specific cable and connector in use, since signal-to-noise ratio varies by cable quality and length.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q2', 1)">B) Assuming the cable achieves ideal noiseless capacity regardless of its physical length or quality.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q2', 2)">C) Testing link throughput with a single short, high-quality cable and extrapolating to all cable lengths.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q2', 3)">D) Ignoring protocol tunneling overhead entirely when estimating usable application-level throughput.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l4_q3">
            <div class="quiz-q-text">Which test would most reliably catch a design flaw in Thunderbolt 4 & USB4 High-Speed I/O before mass production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q3', 0)">A) The most important validation step is qualifying every port and cable assembly against a bit-error-rate specification at Nyquist frequency, since a marginal connector fails intermittently rather than outright.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q3', 1)">B) Shipping a port without bit-error-rate qualification since most cables will probably work fine.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q3', 2)">C) Assuming a connector that passed one cable brand's test will pass with every other brand too.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l4_q3', 3)">D) Skipping cable-flex testing since the port already passed a single static bend-radius check.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Apple Hardware Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in thunderbolt 4 & usb4 high-speed i/o and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsapplhw4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: RETINA DISPLAY & PROMOTION SUBSYSTEMS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Retina Display & ProMotion Subsystems (Tier 5)</div>
            <div class="level-subtitle">Mini-LED backlighting, 120 Hz variable refresh timing, and hardware color-management lookup tables.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Architectural Foundations of Retina Display & ProMotion Subsystems</h3>
                <p>ProMotion displays vary refresh rate between 24Hz and 120Hz by changing the interval between active-scan and vertical-blank periods, rather than running a single fixed refresh rate at all times.</p>
                <p>A dedicated display pipeline timing controller, not the GPU directly, manages this variable-rate scanning to keep power draw proportional to actual content motion.</p>
                <ul>
                    <li><strong>Variable Refresh Range:</strong> Scanning the panel anywhere from 24Hz to 120Hz by adjusting vertical-blank interval.</li><li><strong>Dedicated Timing Controller:</strong> Managing variable-rate scanning independently of the GPU to save power.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{refresh}} = \frac{1}{\Delta t_{\text{vblank}} + \Delta t_{\text{active}}} \in [24\,\text{Hz}, 120\,\text{Hz}]$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Retina Display & ProMotion Subsystems</h3>
                <p>The compositor matches its frame-pacing interval to actual content motion, holding a static frame at low refresh and ramping to 120Hz only when scrolling or animation is detected.</p>
                <p>This adaptive-sync window must stay within the panel's supported refresh range, or the display pipeline falls back to a fixed rate and sacrifices the power benefit.</p>
                <ul>
                    <li><strong>Content-Adaptive Frame Pacing:</strong> Matching refresh interval to actual motion instead of running 120Hz constantly.</li><li><strong>Adaptive-Sync Window Bounds:</strong> Falling back to fixed-rate scanning if content motion exceeds the supported VRR range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta t_{\text{frame}} = \frac{1}{f_{\text{content}}}, \quad \text{VRR Window} = [t_{\min}, t_{\max}]$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Retina Display & ProMotion Subsystems</h3>
                <p>Every panel is measured against a tight color-difference tolerance and wide-gamut coverage target before leaving the factory, since visible panel-to-panel color variation would be immediately noticeable to users side by side.</p>
                <p>ProMotion firmware calibration is loaded per-panel at final test, correcting for small variations in backlight and pixel response between individual units.</p>
                <ul>
                    <li><strong>Color Tolerance Qualification:</strong> Screening every panel against a tight color-difference and gamut-coverage spec.</li><li><strong>Per-Panel Calibration:</strong> Loading individual firmware correction data at final test to match backlight response.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta E_{ab} < 1.0, \quad \text{Gamut Coverage} \ge 98\%\ \text{DCI-P3}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Apple Silicon Unified Memory & Thermal Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying Apple hardware engineering, unified memory, SoC packaging, and silicon integration workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bus Width (Bits)</span><span class="ctrl-val" id="applehardware_l5_c1_val">512bits</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l5_c1" min="128" max="1024" step="128" value="512" oninput="document.getElementById('applehardware_l5_c1_val').innerText = this.value + 'bits'; updateLab_applehardware_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Die Power (Watts)</span><span class="ctrl-val" id="applehardware_l5_c2_val">45W</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l5_c2" min="15" max="120" step="5" value="45" oninput="document.getElementById('applehardware_l5_c2_val').innerText = this.value + 'W'; updateLab_applehardware_5();">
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
                <div class="ro-label">Peak Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="applehardware_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Equilibrium State</div>
                <div class="ro-val" id="applehardware_l5_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l5_q1">
            <div class="quiz-q-text">What governing constraint shapes the design of Retina Display & ProMotion Subsystems when addressing mini-led backlighting, 120 hz variable refresh timing, and hardware color-management lookup tables?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q1', 0)">A) It redraws the entire panel at a fixed 60Hz at all times, regardless of whether on-screen content is static or in motion.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q1', 1)">B) It routes all refresh-rate decisions through the CPU instead of a dedicated display timing controller, raising power draw.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q1', 2)">C) A dedicated display timing controller varies the panel's refresh interval to match actual content motion, which is how ProMotion achieves its full 24-120Hz adaptive range.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q1', 3)">D) It disables variable refresh whenever the device is on battery power, forcing a single fixed rate to save energy.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l5_q2">
            <div class="quiz-q-text">If a measurement of mini-led backlighting, 120 hz variable refresh timing, and hardware color-management lookup tables violated the bound implied by $f_{\text{refresh}} = \frac{1}{\Delta t_{\text{vblank}} + \Delta t_{\text{active}}} \in [24\,\text{Hz}, 120\,\text{Hz}]$, what would that indicate about the design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q2', 0)">A) Measuring refresh rate only while the display shows a static image, never during scrolling or video.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q2', 1)">B) An engineer would measure the vertical-blank-to-active-scan timing ratio directly on the panel, since refresh rate is a direct consequence of that timing split rather than a separately configurable number.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q2', 2)">C) Assuming the panel always runs at its maximum rated refresh rate regardless of content motion.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q2', 3)">D) Testing variable refresh behavior with the compositor disabled, bypassing the actual adaptive logic.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l5_q3">
            <div class="quiz-q-text">How should an engineering team stage validation of Retina Display & ProMotion Subsystems to catch issues early in mini-led backlighting, 120 hz variable refresh timing, and hardware color-management lookup tables?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q3', 0)">A) The most important validation step is per-panel color and gamut calibration at final test, since panel-to-panel variation would otherwise be visible to users comparing two units side by side.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q3', 1)">B) Shipping panels without per-unit color calibration since factory averages are close enough.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q3', 2)">C) Assuming adaptive refresh logic validated on one app generalizes correctly to every other app untested.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l5_q3', 3)">D) Skipping gamut-coverage testing because the panel vendor's datasheet number is assumed accurate.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Apple Hardware Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in retina display & promotion subsystems and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsapplhw5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HARDWARE ENCLOSURE & STRUCTURAL MECHANICS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Hardware Enclosure & Structural Mechanics (Tier 6)</div>
            <div class="level-subtitle">Precision CNC aluminum unibody machining, structural rigidity, and drop-impact resistance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Architectural Foundations of Hardware Enclosure & Structural Mechanics</h3>
                <p>The unibody aluminum enclosure must resist bending stress from the structural beam formed by the chassis walls, keeping peak stress under the material's yield limit even under a worst-case drop or load event.</p>
                <p>Internal ribbing and component placement are designed jointly with the enclosure's bending-stress profile, rather than treating the chassis as a separate mechanical afterthought.</p>
                <ul>
                    <li><strong>Bending Stress Limit:</strong> Keeping peak chassis stress under the aluminum's yield limit during worst-case loading.</li><li><strong>Joint Structural Design:</strong> Co-designing internal ribbing and component placement with the chassis stress profile.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma = \frac{M y}{I} \le \sigma_{\text{yield}} \quad (\text{Structural Stress Limit})$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Hardware Enclosure & Structural Mechanics</h3>
                <p>Finite-element drop simulation models the chassis as a structural beam under the peak deceleration of a worst-case drop, predicting stress concentration points before a single physical prototype is built.</p>
                <p>Simulated results are validated against instrumented physical drop tests, with any discrepancy feeding back into the next simulation mesh refinement.</p>
                <ul>
                    <li><strong>FEA Drop Simulation:</strong> Predicting stress concentration points under worst-case drop deceleration before prototyping.</li><li><strong>Simulation-to-Physical Validation:</strong> Correlating FEA predictions against instrumented drop-test data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$a_{\text{peak}} = g \times \text{CFF}, \quad \text{FEA Stress} < \frac{\sigma_{\text{yield}}}{\text{Safety Factor}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Hardware Enclosure & Structural Mechanics</h3>
                <p>Anodized surface finishes are qualified against a minimum coating thickness and adhesion standard, since a thin or poorly-adhered coating would wear through at contact points well before the product's expected lifetime.</p>
                <p>Every enclosure batch is spot-checked for finish defects and dimensional tolerance before packaging, since a cosmetic flaw at this stage is far cheaper to catch than a field return.</p>
                <ul>
                    <li><strong>Anodizing Qualification:</strong> Testing coating thickness and adhesion against a minimum durability standard.</li><li><strong>Batch Finish Inspection:</strong> Spot-checking dimensional tolerance and cosmetic defects before packaging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Coating Thickness} = 10\text{--}25\,\mu\text{m}, \quad \text{Adhesion} > \text{ASTM D3359 4B}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Apple Silicon Unified Memory & Thermal Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying Apple hardware engineering, unified memory, SoC packaging, and silicon integration workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bus Width (Bits)</span><span class="ctrl-val" id="applehardware_l6_c1_val">512bits</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l6_c1" min="128" max="1024" step="128" value="512" oninput="document.getElementById('applehardware_l6_c1_val').innerText = this.value + 'bits'; updateLab_applehardware_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Die Power (Watts)</span><span class="ctrl-val" id="applehardware_l6_c2_val">45W</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l6_c2" min="15" max="120" step="5" value="45" oninput="document.getElementById('applehardware_l6_c2_val').innerText = this.value + 'W'; updateLab_applehardware_6();">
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
                <div class="ro-label">Peak Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="applehardware_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Equilibrium State</div>
                <div class="ro-val" id="applehardware_l6_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l6_q1">
            <div class="quiz-q-text">Which statement correctly identifies the engineering role of Hardware Enclosure & Structural Mechanics in precision cnc aluminum unibody machining, structural rigidity, and drop-impact resistance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q1', 0)">A) It relies solely on the internal battery pack for structural rigidity, with no load-bearing aluminum structure at all.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q1', 1)">B) Internal ribbing and component placement are co-designed with the unibody aluminum chassis's bending-stress profile, so the enclosure itself contributes to structural rigidity rather than being a passive shell.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q1', 2)">C) It welds the enclosure shut after assembly, preventing any internal component replacement for the product's lifetime.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q1', 3)">D) It uses a uniform wall thickness everywhere, ignoring where internal components concentrate mechanical stress.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l6_q2">
            <div class="quiz-q-text">What does $\sigma = \frac{M y}{I} \le \sigma_{\text{yield}} \quad (\text{Structural Stress Limit})$ predict about the trade-off space engineers must navigate for precision cnc aluminum unibody machining, structural rigidity, and drop-impact resistance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q2', 0)">A) Testing structural stress only at room temperature, ignoring how cold weather embrittles aluminum.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q2', 1)">B) An engineer would measure peak bending stress under worst-case load against the material's yield limit, since the stress equation is only meaningful when evaluated at the actual worst-case loading condition.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q2', 2)">C) Applying a static load test alone, without ever simulating a dynamic drop-impact scenario.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q2', 3)">D) Assuming every unit from the production line has identical material yield strength with zero variance.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l6_q3">
            <div class="quiz-q-text">What operational safeguard is essential when deploying Hardware Enclosure & Structural Mechanics at scale for precision cnc aluminum unibody machining, structural rigidity, and drop-impact resistance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q3', 0)">A) The most important validation step is physical drop testing that validates the FEA stress simulation against real instrumented impact data, since simulation alone can miss manufacturing-introduced stress concentrations.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q3', 1)">B) Shipping a chassis design without physical drop testing since the FEA simulation already predicted success.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q3', 2)">C) Assuming one anodizing batch's adhesion result applies to every future production batch automatically.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l6_q3', 3)">D) Skipping dimensional-tolerance inspection since the CNC program itself is assumed to be error-free.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Apple Hardware Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in hardware enclosure & structural mechanics and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsapplhw6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: HYPERSCALE MAC FARM & FOUNDRY RACK ENGINEERING (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Hyperscale Mac Farm & Foundry Rack Engineering (Tier 7)</div>
            <div class="level-subtitle">Rack-mounting Mac Studio and Mac mini hardware for continuous integration, EDA, and cluster computing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Architectural Foundations of Hyperscale Mac Farm & Foundry Rack Engineering</h3>
                <p>Rack-mounting Mac Studio and Mac mini hardware for CI and cluster compute means packing as many compute nodes as the rack's thermal budget allows, rather than the single-unit cooling assumptions a desktop enclosure was designed around.</p>
                <p>Rack density is fundamentally limited by the rack's total thermal rejection capacity, not by floor space, once node count passes a modest threshold.</p>
                <ul>
                    <li><strong>Rack-Scale Node Density:</strong> Packing compute nodes to the rack's thermal ceiling rather than its floor-space limit.</li><li><strong>Thermal Rejection Budget:</strong> Treating total rack cooling capacity, not space, as the real density constraint.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RackDensity} = \frac{N_{\text{nodes}} \times \text{ComputeFlops}}{\text{RackUnits} \times P_{\text{thermal}}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Hyperscale Mac Farm & Foundry Rack Engineering</h3>
                <p>A cluster job scheduler divides workload across available rack nodes and tracks utilization in real time, since idle nodes in a hyperscale Mac farm directly waste the capital cost of the rack.</p>
                <p>Job placement must also account for thermal coupling between adjacent nodes, since co-locating two high-utilization jobs can push shared rack cooling past its design margin even when each node individually is within spec.</p>
                <ul>
                    <li><strong>Cluster Job Scheduling:</strong> Dividing workload across rack nodes while tracking real-time utilization.</li><li><strong>Thermal-Aware Placement:</strong> Avoiding job co-location that pushes shared rack cooling past its margin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{job}} = \frac{W}{N_{\text{nodes}} \times \text{Throughput}}, \quad \text{Utilization} = \frac{T_{\text{busy}}}{T_{\text{total}}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Hyperscale Mac Farm & Foundry Rack Engineering</h3>
                <p>Facility-level power usage effectiveness is tracked as the ratio of total facility power to IT equipment power, with every watt spent on cooling or distribution overhead counted against the target.</p>
                <p>Hyperscale Mac farms qualify new rack configurations against this PUE target before fleet-wide rollout, since a configuration that looks fine at small scale can blow the facility power budget at full rack density.</p>
                <ul>
                    <li><strong>PUE Tracking:</strong> Measuring total facility power against IT equipment power as the efficiency target.</li><li><strong>Pre-Rollout Qualification:</strong> Validating new rack configurations against the PUE target before fleet-wide deployment.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PUE} = \frac{\text{Total Facility Power}}{\text{IT Equipment Power}}, \quad \text{Target} < 1.2$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Apple Silicon Unified Memory & Thermal Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying Apple hardware engineering, unified memory, SoC packaging, and silicon integration workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bus Width (Bits)</span><span class="ctrl-val" id="applehardware_l7_c1_val">512bits</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l7_c1" min="128" max="1024" step="128" value="512" oninput="document.getElementById('applehardware_l7_c1_val').innerText = this.value + 'bits'; updateLab_applehardware_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Die Power (Watts)</span><span class="ctrl-val" id="applehardware_l7_c2_val">45W</span></div>
                    <input type="range" class="ctrl-slider" id="applehardware_l7_c2" min="15" max="120" step="5" value="45" oninput="document.getElementById('applehardware_l7_c2_val').innerText = this.value + 'W'; updateLab_applehardware_7();">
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
                <div class="ro-label">Peak Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="applehardware_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Equilibrium State</div>
                <div class="ro-val" id="applehardware_l7_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Practical Systems Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l7_q1">
            <div class="quiz-q-text">What problem does Hyperscale Mac Farm & Foundry Rack Engineering solve at the system level, specifically through rack-mounting mac studio and mac mini hardware for continuous integration, eda, and cluster computing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q1', 0)">A) It assumes every rack node can be cooled identically regardless of its neighbors, ignoring shared thermal headroom.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q1', 1)">B) It schedules jobs purely by arrival order, with no accounting for current node utilization or thermal state.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q1', 2)">C) It requires manually power-cycling each node individually rather than any centralized fleet management.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q1', 3)">D) Compute nodes are packed to the rack's thermal rejection ceiling rather than its floor-space limit, which is what actually governs achievable density in a hyperscale Mac farm.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l7_q2">
            <div class="quiz-q-text">Which real-world measurement would an engineer take to verify $\text{RackDensity} = \frac{N_{\text{nodes}} \times \text{ComputeFlops}}{\text{RackUnits} \times P_{\text{thermal}}}$ holds for rack-mounting mac studio and mac mini hardware for continuous integration, eda, and cluster computing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q2', 0)">A) Assuming every rack node runs at the same utilization simultaneously, ignoring real workload variability.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q2', 1)">B) Measuring thermal rejection capacity only once at install time, ignoring facility HVAC seasonal drift.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q2', 2)">C) Treating floor space as the binding constraint on density while ignoring the rack's cooling budget entirely.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q2', 3)">D) An engineer would measure actual achieved compute throughput per rack unit against the thermal power budget, since rack density is bounded by real thermal rejection capacity, not a theoretical node count.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-applehardware_l7_q3">
            <div class="quiz-q-text">Which engineering discipline check is non-negotiable before relying on Hyperscale Mac Farm & Foundry Rack Engineering in production for rack-mounting mac studio and mac mini hardware for continuous integration, eda, and cluster computing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q3', 0)">A) Rolling out a new rack configuration fleet-wide before validating its real measured PUE at full density.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q3', 1)">B) The most important validation step is measuring actual PUE at full rack density before fleet-wide rollout, since a configuration that looks efficient at small scale can still blow the facility power budget at scale.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q3', 2)">C) Assuming a job scheduler tuned for one cluster size will scale correctly to ten times as many nodes untested.</button>                <button class="quiz-option" onclick="checkQuiz('applehardware_l7_q3', 3)">D) Skipping thermal-coupling validation between adjacent nodes since each node passed its own isolated test.</button>
            </div>
            <div class="quiz-explanation" id="exp-applehardware_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Apple Hardware Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in hyperscale mac farm & foundry rack engineering and verified macOS systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsapplhw7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Apple Silicon & System Hardware Engineering</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-APPLHW-L1-00000000-VERIFIED</div>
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
    <div style="max-width: 1200px; margin: 0 auto 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 24px;">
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
    "applehardware_l1_q1": {
        "correct": 0,
        "exp": "In Mac Logic Board & System Architecture, Apple silicon integration pairs low-latency unified memory with specialized execution engines (Neural Engine, Metal GPU, AMX) for high-efficiency foundational layout of modern mac logic boards, system buses, and power delivery rails."
    },
    "applehardware_l1_q2": {
        "correct": 2,
        "exp": "In Apple Hardware, $P_{\\text{total}} = P_{\\text{dynamic}} + P_{\\text{static}} = \\alpha C V^2 f + I_{\\text{leak}} V$ models the physical and algorithmic trade-offs governing foundational layout of modern mac logic boards, system buses, and power delivery rails, driving kernel and userland optimizations under changing system workloads."
    },
    "applehardware_l1_q3": {
        "correct": 0,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing foundational layout of modern mac logic boards, system buses, and power delivery rails."
    },
    "applehardware_l2_q1": {
        "correct": 3,
        "exp": "In Unified Memory Architecture (UMA), Apple silicon integration pairs low-latency unified memory with specialized execution engines (Neural Engine, Metal GPU, AMX) for high-efficiency multi-channel high-bandwidth lpddr5/lpddr5x memory sharing between cpu, gpu, and npu."
    },
    "applehardware_l2_q2": {
        "correct": 3,
        "exp": "In Apple Hardware, $\\text{Bandwidth} = \\text{BusWidth} \\times \\text{ClockRate} \\times 2 \\quad (\\text{up to } 800\\,\\text{GB/s})$ models the physical and algorithmic trade-offs governing multi-channel high-bandwidth lpddr5/lpddr5x memory sharing between cpu, gpu, and npu, driving kernel and userland optimizations under changing system workloads."
    },
    "applehardware_l2_q3": {
        "correct": 2,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing multi-channel high-bandwidth lpddr5/lpddr5x memory sharing between cpu, gpu, and npu."
    },
    "applehardware_l3_q1": {
        "correct": 3,
        "exp": "In Thermal Dissipation & Acoustic Management, Apple silicon integration pairs low-latency unified memory with specialized execution engines (Neural Engine, Metal GPU, AMX) for high-efficiency active vs passive vapor chamber cooling, thermal throttling curves, and fan speed acoustics."
    },
    "applehardware_l3_q2": {
        "correct": 0,
        "exp": "In Apple Hardware, $\\dot{Q} = \\frac{k A (T_{\\text{die}} - T_{\\text{ambient}})}{L} = h A \\Delta T$ models the physical and algorithmic trade-offs governing active vs passive vapor chamber cooling, thermal throttling curves, and fan speed acoustics, driving kernel and userland optimizations under changing system workloads."
    },
    "applehardware_l3_q3": {
        "correct": 0,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing active vs passive vapor chamber cooling, thermal throttling curves, and fan speed acoustics."
    },
    "applehardware_l4_q1": {
        "correct": 2,
        "exp": "In Thunderbolt 4 & USB4 High-Speed I/O, Apple silicon integration pairs low-latency unified memory with specialized execution engines (Neural Engine, Metal GPU, AMX) for high-efficiency pcie tunneling, displayport multiplexing, and dma protection across 40 gbps/80 gbps physical links."
    },
    "applehardware_l4_q2": {
        "correct": 0,
        "exp": "In Apple Hardware, $C = B \\log_2\\left(1 + \\frac{S}{N}\\right) \\quad (\\text{Shannon-Hartley I/O Channel})$ models the physical and algorithmic trade-offs governing pcie tunneling, displayport multiplexing, and dma protection across 40 gbps/80 gbps physical links, driving kernel and userland optimizations under changing system workloads."
    },
    "applehardware_l4_q3": {
        "correct": 0,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing pcie tunneling, displayport multiplexing, and dma protection across 40 gbps/80 gbps physical links."
    },
    "applehardware_l5_q1": {
        "correct": 2,
        "exp": "In Retina Display & ProMotion Subsystems, Apple silicon integration pairs low-latency unified memory with specialized execution engines (Neural Engine, Metal GPU, AMX) for high-efficiency mini-led backlighting, 120 hz variable refresh timing, and hardware color-management lookup tables."
    },
    "applehardware_l5_q2": {
        "correct": 1,
        "exp": "In Apple Hardware, $f_{\\text{refresh}} = \\frac{1}{\\Delta t_{\\text{vblank}} + \\Delta t_{\\text{active}}} \\in [24\\,\\text{Hz}, 120\\,\\text{Hz}]$ models the physical and algorithmic trade-offs governing mini-led backlighting, 120 hz variable refresh timing, and hardware color-management lookup tables, driving kernel and userland optimizations under changing system workloads."
    },
    "applehardware_l5_q3": {
        "correct": 0,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing mini-led backlighting, 120 hz variable refresh timing, and hardware color-management lookup tables."
    },
    "applehardware_l6_q1": {
        "correct": 1,
        "exp": "In Hardware Enclosure & Structural Mechanics, Apple silicon integration pairs low-latency unified memory with specialized execution engines (Neural Engine, Metal GPU, AMX) for high-efficiency precision cnc aluminum unibody machining, structural rigidity, and drop-impact resistance."
    },
    "applehardware_l6_q2": {
        "correct": 1,
        "exp": "In Apple Hardware, $\\sigma = \\frac{M y}{I} \\le \\sigma_{\\text{yield}} \\quad (\\text{Structural Stress Limit})$ models the physical and algorithmic trade-offs governing precision cnc aluminum unibody machining, structural rigidity, and drop-impact resistance, driving kernel and userland optimizations under changing system workloads."
    },
    "applehardware_l6_q3": {
        "correct": 0,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing precision cnc aluminum unibody machining, structural rigidity, and drop-impact resistance."
    },
    "applehardware_l7_q1": {
        "correct": 3,
        "exp": "In Hyperscale Mac Farm & Foundry Rack Engineering, Apple silicon integration pairs low-latency unified memory with specialized execution engines (Neural Engine, Metal GPU, AMX) for high-efficiency rack-mounting mac studio and mac mini hardware for continuous integration, eda, and cluster computing."
    },
    "applehardware_l7_q2": {
        "correct": 3,
        "exp": "In Apple Hardware, $\\text{RackDensity} = \\frac{N_{\\text{nodes}} \\times \\text{ComputeFlops}}{\\text{RackUnits} \\times P_{\\text{thermal}}}$ models the physical and algorithmic trade-offs governing rack-mounting mac studio and mac mini hardware for continuous integration, eda, and cluster computing, driving kernel and userland optimizations under changing system workloads."
    },
    "applehardware_l7_q3": {
        "correct": 1,
        "exp": "Enterprise and foundry reliability standards require strict compliance with macOS security policies (SIP, code signing, launchd daemons) and memory monitoring when executing rack-mounting mac studio and mac mini hardware for continuous integration, eda, and cluster computing."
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
        "title": "Apple Hardware Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in mac logic board & system architecture and verified macOS systems engineering simulation performance."
    },
    "2": {
        "title": "Apple Hardware Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in unified memory architecture (uma) and verified macOS systems engineering simulation performance."
    },
    "3": {
        "title": "Apple Hardware Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in thermal dissipation & acoustic management and verified macOS systems engineering simulation performance."
    },
    "4": {
        "title": "Apple Hardware Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in thunderbolt 4 & usb4 high-speed i/o and verified macOS systems engineering simulation performance."
    },
    "5": {
        "title": "Apple Hardware Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in retina display & promotion subsystems and verified macOS systems engineering simulation performance."
    },
    "6": {
        "title": "Apple Hardware Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in hardware enclosure & structural mechanics and verified macOS systems engineering simulation performance."
    },
    "7": {
        "title": "Apple Hardware Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in hyperscale mac farm & foundry rack engineering and verified macOS systems engineering simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsapplhw' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-APPLHW-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_applehardware_1() {

                var v1 = parseFloat(document.getElementById('applehardware_l1_c1').value);
                var v2 = parseFloat(document.getElementById('applehardware_l1_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (1 * 0.95)).toFixed(1);
                document.getElementById('applehardware_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('applehardware_l1_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_applehardware_2() {

                var v1 = parseFloat(document.getElementById('applehardware_l2_c1').value);
                var v2 = parseFloat(document.getElementById('applehardware_l2_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (2 * 0.95)).toFixed(1);
                document.getElementById('applehardware_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('applehardware_l2_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_applehardware_3() {

                var v1 = parseFloat(document.getElementById('applehardware_l3_c1').value);
                var v2 = parseFloat(document.getElementById('applehardware_l3_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (3 * 0.95)).toFixed(1);
                document.getElementById('applehardware_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('applehardware_l3_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_applehardware_4() {

                var v1 = parseFloat(document.getElementById('applehardware_l4_c1').value);
                var v2 = parseFloat(document.getElementById('applehardware_l4_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (4 * 0.95)).toFixed(1);
                document.getElementById('applehardware_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('applehardware_l4_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_applehardware_5() {

                var v1 = parseFloat(document.getElementById('applehardware_l5_c1').value);
                var v2 = parseFloat(document.getElementById('applehardware_l5_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (5 * 0.95)).toFixed(1);
                document.getElementById('applehardware_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('applehardware_l5_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_applehardware_6() {

                var v1 = parseFloat(document.getElementById('applehardware_l6_c1').value);
                var v2 = parseFloat(document.getElementById('applehardware_l6_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (6 * 0.95)).toFixed(1);
                document.getElementById('applehardware_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('applehardware_l6_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_applehardware_7() {

                var v1 = parseFloat(document.getElementById('applehardware_l7_c1').value);
                var v2 = parseFloat(document.getElementById('applehardware_l7_c2').value);
                var score = ((v1 * 0.88) + (v2 * 11.6) * (7 * 0.95)).toFixed(1);
                document.getElementById('applehardware_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('applehardware_l7_r2').innerText = score > 110 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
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
    updateLab_applehardware_1();
    updateLab_applehardware_2();
    updateLab_applehardware_3();
    updateLab_applehardware_4();
    updateLab_applehardware_5();
    updateLab_applehardware_6();
    updateLab_applehardware_7();
    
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
        <li><a href="/#simulators">Live simulators</a></li><li><a href="/#demos">Device demos</a></li>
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
<script src="/assets/cfs-v2.js?v=3" defer></script><script>(function(){var h=document.getElementById('cfs2Hdr'),b=document.getElementById('cfs2Menu');if(h&&b)b.addEventListener('click',function(){var o=h.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');});
document.querySelectorAll('[data-privacy-settings]').forEach(function(x){x.addEventListener('click',function(){window.googlefc=window.googlefc||{};window.googlefc.callbackQueue=window.googlefc.callbackQueue||[];window.googlefc.callbackQueue.push(function(){if(typeof window.googlefc.showRevocationMessage==='function')window.googlefc.showRevocationMessage();});if(!window.googlefc.showRevocationMessage)location.href='/privacy/#consent';});});})();</script>
</body>
</html>
