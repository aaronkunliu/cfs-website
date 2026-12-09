<?php
// CFS Time to Market Strategy
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Time to Market Strategy | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Time to Market Strategy: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Architecting hyper-velocity semiconductor execution from concept to revenue: market window economics, pre-verified third-party IP qualification, shift-left hardware emulation, continuous physical verification, Tape-Out Review (TOR) sign-off, and rapid first-silicon bring-up.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/timetomarket.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Time to Market Strategy | CFS Masterclasses">
    <meta property="og:description" content="Architecting hyper-velocity semiconductor execution from concept to revenue: market window economics, pre-verified third-party IP qualification, shift-left hardware emulation, continuous physical verification, Tape-Out Review (TOR) sign-off, and rapid first-silicon bring-up.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/timetomarket.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php" style="color: #76b900; font-weight: 700;">TTM <span class="univ-badge">Active</span></a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> MPW Shuttles, Verification Acceleration & First-Pass Silicon Tape-Out
    </div>
    <h1>Time to Market Strategy</h1>
    <p>Architecting hyper-velocity semiconductor execution from concept to revenue: market window economics, pre-verified third-party IP qualification, shift-left hardware emulation, continuous physical verification, Tape-Out Review (TOR) sign-off, and rapid first-silicon bring-up.</p>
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

<!-- LEVEL 1: THE RACE TO THE STORE SHELF -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Race to the Store Shelf</div>
            <div class="level-subtitle">Discover why missing a holiday launch can ruin a chip company, how long it takes to bake a chip, and why being first matters.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Holiday Shopping Deadline</h3>
                <p>Have you ever wanted a brand new video game console for your birthday? If the chip company finishes building the chip one week AFTER your birthday, they miss the sale completely!</p>
                <p>In the technology business, being first to market is everything. If you launch your AI processor 6 months before your competitor, you win all the customers, set high prices, and establish your technology as the standard.</p>
                <ul>
                    <li><strong>Market Window:</strong> The critical time period when customers are eagerly buying new technology.</li><li><strong>Late Penalty:</strong> Launching 6 months late can destroy over 50% of the total profit a chip could ever make!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lost Revenue} \propto (\text{Peak Revenue Rate}) \times (\text{Months of Schedule Slip})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The 3-Month Silicon Bakery</h3>
                <p>Making a cake in your kitchen takes about 45 minutes. But baking a silicon wafer through an advanced cleanroom fab takes <strong>three to four full months</strong>!</p>
                <p>A wafer must travel through over 1,000 individual precision manufacturing steps: laser etching, chemical baths, and atomic baking ovens. Because you cannot rush the physics of atoms, planning ahead is mandatory.</p>
                <ul>
                    <li><strong>Fab Cycle Time:</strong> Typically 12 to 16 weeks from raw silicon wafer start to finished packaged dies.</li><li><strong>Hot Lot Express:</strong> Paying extra money to double the speed of a wafer through the fab for emergency testing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Lead Time} = \text{Design Phase} + \text{Mask Making (4 wks)} + \text{Fab (14 wks)} + \text{OSAT Packaging (3 wks)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Getting It Right the First Time</h3>
                <p>In software, if you make a spelling mistake in your code, you can fix it and click 'save' in 5 seconds. But in hardware, if you have a bug in your silicon, fixing it requires remaking the photomasks and waiting another 4 months!</p>
                <p>This is called a <strong>Silicon Respin</strong>. A respin costs millions of dollars and causes disastrous market delays. Time-to-market engineers use exhaustive automated testing to guarantee 'First-Pass Silicon Success'.</p>
                <ul>
                    <li><strong>First-Pass Success:</strong> The chip works perfectly on the very first day it arrives from the fab.</li><li><strong>Respin:</strong> Having to redesign masks and restart the 4-month fab cycle to fix a design flaw.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost of Respin} = \text{Mask NRE} + \text{Engineering Salaries} + \text{Lost Market Window Opportunity}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ TTM Lab 1</div>
            <div class="lab-title">Market Window Opportunity Loss & Schedule Slip Sandbox</div>
            <div class="lab-subtitle">Adjust launch schedule slip in months and market window duration to calculate lost revenue and competitor market share loss.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Tape-Out Schedule Slip (Months)</span><span class="ctrl-val" id="ttm1_slip_val">3 mos</span></div>
                    <input type="range" class="ctrl-slider" id="ttm1_slip" min="0" max="12" step="1" value="3" oninput="document.getElementById('ttm1_slip_val').innerText = this.value + ' mos'; updateLab_timetomarket_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Market Window Lifespan (Months)</span><span class="ctrl-val" id="ttm1_window_val">24 mos</span></div>
                    <input type="range" class="ctrl-slider" id="ttm1_window" min="12" max="36" step="3" value="24" oninput="document.getElementById('ttm1_window_val').innerText = this.value + ' mos'; updateLab_timetomarket_1();">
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
                <div class="ro-label">Estimated Revenue Loss (%)</div>
                <div class="ro-val" id="ttm1_rev_loss">-22.5% Lifetime Sales</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dollar Impact ($500M Target)</div>
                <div class="ro-val" id="ttm1_dollar_loss">$112.5 Million Lost</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Market Position</div>
                <div class="ro-val" id="ttm1_verdict">Competitor Gaining First-Mover Lead</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Time to Market Basics Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l1_q1">
            <div class="quiz-q-text">Why is a schedule delay in semiconductor hardware far more damaging than a delay in a pure software project?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q1', 0)">A) Silicon fabrication takes 3 to 4 months in a cleanroom fab, and fixing a physical hardware bug requires remaking multi-million-dollar photomasks</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q1', 1)">B) Because silicon chips expire like milk after 2 weeks</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q1', 2)">C) Because hardware engineers work slower than software engineers</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q1', 3)">D) Because computers cannot be sold in the summer</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l1_q2">
            <div class="quiz-q-text">What is 'First-Pass Silicon Success'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q2', 0)">A) The integrated circuit functions correctly and meets commercial specifications on the very first tape-out without requiring a mask respin</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q2', 1)">B) When a chip passes through the airport security scanner without beeping</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q2', 2)">C) When a student passes their first college exam</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q2', 3)">D) When the wafer does not crack during slicing</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l1_q3">
            <div class="quiz-q-text">How long does a leading-edge wafer typically spend traveling through cleanroom fabrication steps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q3', 0)">A) 12 to 16 weeks (3 to 4 months)</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q3', 1)">B) 24 hours</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q3', 2)">C) 5 minutes</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l1_q3', 3)">D) 3 years</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Time to Market Apprentice</h4>
            <p>Conferred for mastering the fundamentals of market window decay, semiconductor manufacturing lead times, and first-pass silicon success.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsttm1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: PRE-VERIFIED SILICON IP & THE 'BUY VS BUILD' DECISION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Pre-Verified Silicon IP & The 'Buy vs Build' Decision</div>
            <div class="level-subtitle">Understand why chip designers license PCIe, USB, and DDR controllers instead of designing them from scratch to save 12 months.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Don't Reinvent the Wheel: Commercial Silicon IP</h3>
                <p>If you are designing a revolutionary new AI chip, is your secret sauce the USB port or the PCIe bus? Of course not! Your secret sauce is your neural network accelerator.</p>
                <p>Designing a high-speed PCIe Gen 5 interface from scratch takes a team of 15 analog engineers over two full years. Instead, companies license pre-verified <strong>Third-Party Silicon IP</strong> from companies like Synopsys or Arm. You plug in the proven IP block like a Lego piece and save 18 months of development time!</p>
                <ul>
                    <li><strong>Soft IP:</strong> Synthesizable Verilog RTL code (e.g. crypto engines, CPU cores, memory controllers).</li><li><strong>Hard IP:</strong> Pre-laid-out, silicon-proven GDSII layout blocks (e.g. high-speed SerDes, DDR5 PHY, PLLs).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Time Saved} = T_{\text{In-House Development}} - T_{\text{IP Integration \& Verification}} \approx 12\text{--}18\text{ Months}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The 'Buy vs Build' Mathematical Trade-Off</h3>
                <p>Licensing silicon IP is not free: an advanced DDR5 PHY license might cost $1.5 million upfront plus a $0.20 royalty per chip sold.</p>
                <p>Strategy engineers perform a rigorous <strong>Buy vs Build Analysis</strong>: compare the licensing fee against the salary cost of hiring an engineering team AND the financial value of entering the market 12 months earlier. In 90% of cases, buying standard interface IP is vastly superior.</p>
                <ul>
                    <li><strong>Build Cost:</strong> Engineering salaries + EDA tool licenses + silicon test chip tape-out.</li><li><strong>Buy Cost:</strong> Upfront license fee + per-unit royalty + integration support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Decision Rule}: \text{License IP if } (\text{License Fee} + \text{Royalty}) < (\text{Internal Cost} + \text{Cost of 12-Month Market Delay})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>IP Qualification & Foundry PDK Matching</h3>
                <p>You cannot simply take an IP block designed for TSMC 7nm and drop it into an Intel 3nm chip. Transistor physics, layer thicknesses, and design rules are completely different!</p>
                <p>Engineers must verify that the IP is <strong>Silicon-Proven</strong> on the exact foundry process node and metal stack being used. Using unproven IP is the number one cause of silicon respins.</p>
                <ul>
                    <li><strong>PDK Alignment:</strong> Process Design Kit version matching between IP vendor and target foundry.</li><li><strong>Test Chip Silicon Proven:</strong> Demanding lab test reports showing the IP running on real test wafers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Risk Score} \propto \frac{1}{\text{Number of Prior Silicon-Proven Tape-Outs on Target PDK}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ TTM Lab 2</div>
            <div class="lab-title">Buy vs Build Silicon IP Financial & Schedule Solver</div>
            <div class="lab-subtitle">Compare internal in-house IP design against licensing commercial pre-verified hard IP across cost, engineering headcount, and time-to-market.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Internal Team Size Required</span><span class="ctrl-val" id="ttm2_headcount_val">15 engineers</span></div>
                    <input type="range" class="ctrl-slider" id="ttm2_headcount" min="5" max="25" step="5" value="15" oninput="document.getElementById('ttm2_headcount_val').innerText = this.value + ' engineers'; updateLab_timetomarket_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Commercial IP License Fee ($M)</span><span class="ctrl-val" id="ttm2_license_fee_val">1.5 $M</span></div>
                    <input type="range" class="ctrl-slider" id="ttm2_license_fee" min="0.5" max="4.0" step="0.5" value="1.5" oninput="document.getElementById('ttm2_license_fee_val').innerText = this.value + ' $M'; updateLab_timetomarket_2();">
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
                <div class="ro-label">Internal Build Cost (18 Mos)</div>
                <div class="ro-val" id="ttm2_internal_cost">$6.75 Million</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Time-to-Market Acceleration</div>
                <div class="ro-val" id="ttm2_time_savings">14 Months Faster</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Strategic Recommendation</div>
                <div class="ro-val" id="ttm2_recommendation">LICENSE COMMERCIAL IP (Strong Buy)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Silicon IP & Buy vs Build Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l2_q1">
            <div class="quiz-q-text">Why do commercial chip companies license standard interface IP (PCIe, USB, DDR) rather than designing it in-house?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q1', 0)">A) To save 12 to 18 months of engineering time and eliminate the risk of silicon respin on commodity standard protocols</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q1', 1)">B) Because designing USB ports is illegal without a government license</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q1', 2)">C) Because third-party IP uses zero silicon area</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q1', 3)">D) Because commercial IP never uses electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l2_q2">
            <div class="quiz-q-text">What is the key difference between 'Soft IP' and 'Hard IP' in semiconductor design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q2', 0)">A) Soft IP is provided as synthesizable RTL Verilog code; Hard IP is provided as pre-characterized, silicon-proven GDSII physical layout</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q2', 1)">B) Soft IP is printed on paper, Hard IP is printed on metal</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q2', 2)">C) Soft IP is for software engineers, Hard IP is for plumbers</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q2', 3)">D) Soft IP has no clock signal</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l2_q3">
            <div class="quiz-q-text">What does it mean when a third-party IP block is 'silicon-proven'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q3', 0)">A) The IP has already been fabricated on test wafers on the target process node and verified in laboratory testing to meet specifications</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q3', 1)">B) The IP was written by a computer</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q3', 2)">C) The IP is made of 100% pure silicon</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l2_q3', 3)">D) The IP has been patented in 50 countries</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Silicon IP & Buy-vs-Build Strategist</h4>
            <p>Conferred for competence in third-party silicon IP licensing economics, buy-vs-build trade-off modeling, and PDK qualification verification.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsttm2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SHIFT-LEFT VERIFICATION & HARDWARE EMULATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Shift-Left Verification & Hardware Emulation</div>
            <div class="level-subtitle">Discover how hardware emulators (Palladium, Zebu) run billions of cycles per second to boot operating systems months before silicon arrives.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Simulation Speed Barrier</h3>
                <p>Software RTL simulators (like Synopsys VCS or Cadence Xcelium) run on standard computer CPUs. They simulate hardware by computing signal changes one gate at a time. This runs at roughly <strong>1 to 10 Hertz</strong> (10 clock cycles per second)!</p>
                <p>At 10 Hertz, booting the Linux operating system on a 1 GHz processor model would take <strong>two full years of continuous simulation</strong>! Software simulation is far too slow to verify complex multi-core processors and drivers.</p>
                <ul>
                    <li><strong>Software Simulation Limit:</strong> ~10 to 100 Hz simulation throughput.</li><li><strong>Verification Coverage Gap:</strong> Software simulation can only test a tiny fraction ($<0.001\%$) of the chip's possible states.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Simulation Time} = \frac{\text{Cycles to Boot OS (e.g. } 10^9)}{\text{Simulation Speed (10 Hz)}} = 10^8\text{ seconds} \approx 3.17\text{ Years}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Hardware Emulation: The Million-Cycle Supercomputer</h3>
                <p>To break the simulation speed barrier, the industry invented <strong>Hardware Emulation</strong> (e.g. Cadence Palladium, Synopsys Zebu, Siemens Veloce). Emulators are massive supercomputers built from thousands of custom FPGAs or specialized processor arrays.</p>
                <p>Instead of simulating logic in software, the emulator compiles the chip's RTL directly into real reconfigurable hardware gates! It runs at <strong>1 to 10 Megahertz</strong>—nearly 1,000,000 times faster than software simulation! Linux boots in just 10 minutes.</p>
                <ul>
                    <li><strong>Speedup Factor:</strong> 1,000,000x faster than software simulators.</li><li><strong>Hardware-in-the-Loop (HIL):</strong> Connects real physical PCIe cards and ethernet cables directly to the emulated chip.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Emulation Speedup} = \frac{f_{\text{emulator}} \approx 5\text{ MHz}}{f_{\text{simulator}} \approx 5\text{ Hz}} = 1{,}000{,}000\times$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>The Shift-Left Philosophy</h3>
                <p>In traditional chip design, software engineers had to wait until physical chips arrived from the foundry before they could start writing firmware and operating system drivers. This added 6 to 9 months of delay.</p>
                <p>The <strong>Shift-Left</strong> philosophy moves software development to the left on the timeline! By booting the operating system and running customer software on hardware emulators months before tape-out, software and drivers are 100% finished and tested the day first silicon arrives.</p>
                <ul>
                    <li><strong>Pre-Silicon Software Bring-Up:</strong> OS and drivers are validated on emulators before mask tape-out.</li><li><strong>First-Day Production:</strong> Chips can begin shipping to customers within days of wafer fab delivery.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Time-to-Revenue Acceleration} = T_{\text{fab waiting (14 wks)}} - \text{Zero Software Wait Time}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ TTM Lab 3</div>
            <div class="lab-title">Simulation vs Emulation Speed & OS Boot Benchmark</div>
            <div class="lab-subtitle">Compare software RTL simulation against hardware emulation speed to evaluate OS boot cycles and verification test coverage.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Verification Workload (Cycles)</span><span class="ctrl-val" id="ttm3_cycles_val">100000000 cycles</span></div>
                    <input type="range" class="ctrl-slider" id="ttm3_cycles" min="10000000" max="500000000" step="20000000" value="100000000" oninput="document.getElementById('ttm3_cycles_val').innerText = this.value + ' cycles'; updateLab_timetomarket_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hardware Emulator Speed</span><span class="ctrl-val" id="ttm3_emu_freq_val">4.0 MHz</span></div>
                    <input type="range" class="ctrl-slider" id="ttm3_emu_freq" min="1.0" max="10.0" step="1.0" value="4.0" oninput="document.getElementById('ttm3_emu_freq_val').innerText = this.value + ' MHz'; updateLab_timetomarket_3();">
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
                <div class="ro-label">Software Simulation Time</div>
                <div class="ro-val" id="ttm3_sim_time">115.7 Days</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hardware Emulation Time</div>
                <div class="ro-val" id="ttm3_emu_time">25.0 Seconds</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Shift-Left Acceleration</div>
                <div class="ro-val" id="ttm3_speedup">400,000x Speedup</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Shift-Left & Emulation Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l3_q1">
            <div class="quiz-q-text">What does the term 'Shift-Left' mean in semiconductor project management?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q1', 0)">A) Moving verification, firmware development, and OS bring-up earlier (to the left) on the project timeline before silicon is fabricated</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q1', 1)">B) Moving the design team's desks to the left side of the building</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q1', 2)">C) Writing code from right to left in Arabic</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q1', 3)">D) Synthesizing logic only on the left side of the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l3_q2">
            <div class="quiz-q-text">Why is hardware emulation approximately 1,000,000x faster than software RTL simulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q2', 0)">A) The design is compiled into physical reconfigurable FPGA gates that execute in real hardware at megahertz frequencies rather than computing equations sequentially in software</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q2', 1)">B) Emulators skip all verification checks</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q2', 2)">C) Emulators use radioactive lithium</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q2', 3)">D) Software simulation runs on dial-up internet</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l3_q3">
            <div class="quiz-q-text">What is 'Hardware-in-the-Loop' (HIL) emulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q3', 0)">A) Connecting real physical peripheral devices (like a real PCIe network card or HDMI display) directly to the emulated chip in real time</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q3', 1)">B) Connecting two emulators with a circular wire loop</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q3', 2)">C) Testing the chip while running on a treadmill</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l3_q3', 3)">D) A looping video game benchmark</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Shift-Left Verification & Emulation Specialist</h4>
            <p>Conferred for mastering hardware emulation acceleration (Palladium/Zebu), pre-silicon OS bring-up, and shift-left verification methodology.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsttm3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PHYSICAL SIGN-OFF CLOSURE & ENGINEERING CHANGE ORDERS (ECO) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • College BS</div>
            <div class="level-title">Physical Sign-Off Closure & Engineering Change Orders (ECO)</div>
            <div class="level-subtitle">Accelerate physical verification: hierarchical DRC/LVS closure, metal fill density rules, and automated spare-cell Engineering Change Orders (ECO).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The DRC/LVS Sign-Off Wall</h3>
                <p>Before a foundry will accept your GDSII layout database, the chip must pass millions of Design Rule Checking (DRC) and Layout Versus Schematic (LVS) rules. In a 3nm chip, running a full-chip Calibre DRC verification takes <strong>over 48 hours across 2,000 CPU cores</strong>!</p>
                <p>If the design has thousands of spacing violations, fixing them manually one-by-one can take months. Strategy engineers deploy <strong>Hierarchical DRC</strong>, verifying individual macros independently and running incremental sign-off runs to compress closure timelines.</p>
                <ul>
                    <li><strong>DRC (Design Rule Checking):</strong> Verifies physical geometries (wire widths, spacing, enclosure rules).</li><li><strong>LVS (Layout Versus Schematic):</strong> Verifies that the physical geometric polygons match the electrical transistor netlist.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DRC Runtime} \propto (\text{Transistor Count}) \times (\text{Pattern Complexity})^{1.5} \times \frac{1}{\text{Compute Cores}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Metal Fill & Density Compliance</h3>
                <p>During Chemical Mechanical Planarization (CMP), the polishing pad buffs the wafer flat. If one region of the chip has dense copper wires while a neighboring region is empty, the empty region polishes faster, causing dish-shaped depressions (dishing and erosion) that ruin the wafer.</p>
                <p>Foundries require every metal layer to maintain a strict copper density (e.g. between 35% and 65% density). Automated <strong>Dummy Metal Fill</strong> algorithms inject millions of non-functional floating metal squares into empty spaces.</p>
                <ul>
                    <li><strong>CMP Dishing:</strong> Thinning of dielectric oxide due to uneven copper pattern density.</li><li><strong>Parasitic Capacitance Penalty:</strong> Metal fill increases coupling capacitance to nearby signal wires by 5% to 10%, requiring timing re-validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Density} = \frac{\sum \text{Area}_{\text{metal wires}} + \sum \text{Area}_{\text{dummy fill}}}{\text{Window Area}} \in [0.35, 0.65]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Spare Cells & Metal-Only ECOs</h3>
                <p>What happens if a critical timing or logic bug is discovered late in the design cycle, or even after the first wafer is already in the fab? Redesigning all 80 mask layers costs $20 million and takes 4 months.</p>
                <p>To prevent this, physical designers scatter thousands of uncommitted <strong>Spare Cells</strong> (unconnected NAND, NOR, and flip-flops) across the entire chip. When a bug is found, an <strong>Engineering Change Order (ECO)</strong> rewires the spare cells using ONLY the top 2 or 3 metal masks! The base silicon layers remain unchanged, saving 80% of the cost and 10 weeks of time.</p>
                <ul>
                    <li><strong>Base-Layer Freezing:</strong> Silicon diffusion and polysilicon gates are frozen and fabricating in the cleanroom.</li><li><strong>Metal-Only ECO:</strong> Modifying only metal interconnect masks (e.g. M4/M5) to fix logic bugs in weeks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ECO Cost} = \text{Cost}(N_{\text{metal masks}} \approx 3) \ll \text{Cost}(N_{\text{all masks}} \approx 80) \quad(90\%\text{ Savings})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ TTM Lab 4</div>
            <div class="lab-title">Engineering Change Order (ECO) Turnaround & Spare Cell Solver</div>
            <div class="lab-subtitle">Simulate spare cell density allocation across a floorplan and calculate the schedule and cost advantage of metal-only ECOs versus full mask respins.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spare Cell Density (%)</span><span class="ctrl-val" id="ttm4_spare_density_val">2%</span></div>
                    <input type="range" class="ctrl-slider" id="ttm4_spare_density" min="1" max="5" step="1" value="2" oninput="document.getElementById('ttm4_spare_density_val').innerText = this.value + '%'; updateLab_timetomarket_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bug Severity / Gates Required</span><span class="ctrl-val" id="ttm4_bug_complexity_val">20 gates</span></div>
                    <input type="range" class="ctrl-slider" id="ttm4_bug_complexity" min="5" max="50" step="5" value="20" oninput="document.getElementById('ttm4_bug_complexity_val').innerText = this.value + ' gates'; updateLab_timetomarket_4();">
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
                <div class="ro-label">Metal-Only ECO Fab Lead Time</div>
                <div class="ro-val" id="ttm4_eco_time">3.5 Weeks</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Full Respin Alternative</div>
                <div class="ro-val" id="ttm4_respin_time">16.0 Weeks</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Schedule Time Saved</div>
                <div class="ro-val" id="ttm4_savings">12.5 Weeks Reclaimed</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Physical Sign-Off & ECO Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l4_q1">
            <div class="quiz-q-text">What is the primary advantage of scattering spare cells across a digital floorplan?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q1', 0)">A) It enables late-stage logic and timing bug fixes using a metal-only ECO (modifying 2-3 metal masks) rather than an expensive full-layer mask respin</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q1', 1)">B) It makes the chip heavier so it doesn't blow away</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q1', 2)">C) It converts standard cells into memory cells</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q1', 3)">D) It provides spare electricity during blackouts</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l4_q2">
            <div class="quiz-q-text">Why do foundries mandate automated dummy metal fill on every metal layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q2', 0)">A) To maintain uniform pattern density and prevent CMP polishing dishing and erosion defects across the wafer</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q2', 1)">B) To make the chip shinier under microscopes</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q2', 2)">C) To increase the weight of the wafer</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q2', 3)">D) To block radio signals from escaping</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l4_q3">
            <div class="quiz-q-text">What does Layout Versus Schematic (LVS) verification prove before tape-out?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q3', 0)">A) That the physical geometric polygons drawn in the GDSII layout file are electrically and topologically identical to the intended schematic netlist</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q3', 1)">B) That the schematic was drawn with neat handwriting</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q3', 2)">C) That the layout fits on a single computer screen</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l4_q3', 3)">D) That the chip meets its retail selling price</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Physical Sign-Off & ECO Closure Engineer</h4>
            <p>Conferred for rigorous expertise in hierarchical DRC/LVS sign-off closure, CMP metal fill density compliance, and spare-cell metal-only ECO methodology.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsttm4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: TAPE-OUT REVIEW (TOR) & MASK SHOP DIRECT EXECUTION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's MS</div>
            <div class="level-title">Tape-Out Review (TOR) & Mask Shop Direct Execution</div>
            <div class="level-subtitle">Execute the critical final checkpoint: Tape-Out Review (TOR), OASIS mask data preparation, Optical Proximity Correction (OPC), and foundry handoff.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Tape-Out Review (TOR): The No-Return Checkpoint</h3>
                <p>The moment you transmit the final layout database to the foundry, you initiate a multi-million-dollar financial commitment. Once the laser mask writers start carving quartz plates, you cannot hit 'cancel'.</p>
                <p>The <strong>Tape-Out Review (TOR)</strong> is the rigorous final executive and technical gatekeeper. Every engineering lead—RTL design, verification, STA timing, physical design, DFT, package engineering, and foundry interface—must sign their formal name on the sign-off checklist.</p>
                <ul>
                    <li><strong>Zero Violations Policy:</strong> Zero setup violations, zero hold violations, zero unconstrained pins, zero DRC errors.</li><li><strong>Executive Authorization:</strong> Cryptographic hash verification of the final layout database.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TOR Approval} = \prod_{k=1}^{N_{\text{domains}}} \mathbb{I}(\text{SignOff}_{k} = \text{PASSED}) \in \{0, 1\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>OASIS vs GDSII Database Formats</h3>
                <p>For 30 years, GDSII was the standard file format for integrated circuit layout. But as chips grew to billions of transistors, GDSII files exploded to over 1 Terabyte in size, choking computer networks and storage arrays.</p>
                <p>The industry transitioned to <strong>OASIS (Open Artwork System Interchange Standard)</strong>. OASIS compresses coordinate data, eliminates redundant syntax, and uses modal geometric relative offsets, slashing file sizes by 10x to 50x and cutting database transfer times from days to hours.</p>
                <ul>
                    <li><strong>OASIS Compression:</strong> 10x to 50x smaller than raw GDSII files.</li><li><strong>Checksum Integrity:</strong> Cryptographic SHA-256 validation to guarantee zero bit flips during transatlantic transmission.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{File Size Ratio}: \frac{\text{Size}_{\text{OASIS}}}{\text{Size}_{\text{GDSII}}} \approx 0.05\text{--}0.15$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Mask Data Preparation (MDP) & Optical Proximity Correction (OPC)</h3>
                <p>The polygons you draw in OASIS are NOT what gets etched onto the quartz photomask! Because light diffracts at nanometer wavelengths, sharp 90-degree rectangle corners turn into round blurry blobs on the wafer.</p>
                <p>Foundry Mask Data Preparation (MDP) applies <strong>Optical Proximity Correction (OPC)</strong>: adding serifs to corners, shifting line edges, and generating complex curvilinear shapes so that the diffracted light reconstructs the intended sharp rectangle on the wafer surface.</p>
                <ul>
                    <li><strong>Inverse Lithography Technology (ILT):</strong> Computing mathematically ideal curvilinear mask shapes using GPU clusters.</li><li><strong>Mask Writing Time:</strong> Multi-beam mask writers carve over 200 billion complex fractured polygons per mask.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Image}: I(x,y) = |\mathcal{F}^{-1}\{\mathcal{F}\{\text{Mask}(x,y)\} \cdot H_{\text{optics}}(f_x, f_y)\}|^2$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ TTM Lab 5</div>
            <div class="lab-title">Tape-Out Review (TOR) Sign-Off Gatekeeper Sandbox</div>
            <div class="lab-subtitle">Audit sign-off domains (STA, DRC, LVS, DFT, ERC, ESD) and verify database SHA-256 checksum integrity before foundry release.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Remaining DRC Warnings</span><span class="ctrl-val" id="ttm5_drc_rem_val">0 errors</span></div>
                    <input type="range" class="ctrl-slider" id="ttm5_drc_rem" min="0" max="20" step="1" value="0" oninput="document.getElementById('ttm5_drc_rem_val').innerText = this.value + ' errors'; updateLab_timetomarket_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Worst Negative Slack (WNS)</span><span class="ctrl-val" id="ttm5_timing_slack_val">10 ps</span></div>
                    <input type="range" class="ctrl-slider" id="ttm5_timing_slack" min="-50" max="50" step="10" value="10" oninput="document.getElementById('ttm5_timing_slack_val').innerText = this.value + ' ps'; updateLab_timetomarket_5();">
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
                <div class="ro-label">TOR Executive Sign-Off</div>
                <div class="ro-val" id="ttm5_signoff_status">AUTHORIZED FOR MASK TAPE-OUT</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Database Checksum Status</div>
                <div class="ro-val" id="ttm5_sha256">VERIFIED (SHA-256 Match)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Foundry Dispatch Action</div>
                <div class="ro-val" id="ttm5_action">Transmit OASIS to TSMC CyberShuttle</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">TOR & Mask Data Preparation Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l5_q1">
            <div class="quiz-q-text">What is the purpose of Optical Proximity Correction (OPC) during foundry mask data preparation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q1', 0)">A) To pre-distort mask polygon shapes with serifs and edge shifts so that diffracted light reconstructs the intended rectangular geometry on the wafer</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q1', 1)">B) To make the chip lenses look clear through glasses</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q1', 2)">C) To reduce the file size of the layout database</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q1', 3)">D) To speed up the software simulator</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l5_q2">
            <div class="quiz-q-text">Why did the semiconductor industry transition from GDSII to the OASIS file format?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q2', 0)">A) OASIS provides 10x to 50x file compression and supports 64-bit coordinates, solving the multi-terabyte database bottleneck of advanced chips</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q2', 1)">B) Because GDSII was banned by the United Nations</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q2', 2)">C) Because OASIS is written in HTML</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q2', 3)">D) Because GDSII only works on floppy disks</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l5_q3">
            <div class="quiz-q-text">What is the consequence of releasing a tape-out database with unresolved DRC violations to the foundry mask shop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q3', 0)">A) The photomasks will etch defective short-circuits or opens into every wafer, ruining the entire multi-million-dollar manufacturing lot</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q3', 1)">B) The foundry automatically fixes all bugs for free</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q3', 2)">C) The chip will simply run at half speed</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l5_q3', 3)">D) The cleanroom robot will send an email warning</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Tape-Out Execution & Mask Data Prep</h4>
            <p>Conferred for mastery of Tape-Out Review (TOR) sign-off checklists, OASIS database compression, and Optical Proximity Correction (OPC) mask preparation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsttm5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: FIRST-SILICON BRING-UP & AUTOMATED SILICON DEBUG -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • PhD / Post-Doc</div>
            <div class="level-title">First-Silicon Bring-Up & Automated Silicon Debug</div>
            <div class="level-subtitle">Orchestrate post-silicon laboratory bring-up: JTAG scan chain diagnosis, wafer thermal probing, focused ion beam (FIB) circuit edits, and silicon bug localization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Day Silicon Arrives: First-Silicon Bring-Up</h3>
                <p>When the courier delivers the first package containing physical silicon from the fab, the high-stakes <strong>Silicon Bring-Up</strong> phase begins in the laboratory. Engineers work 24/7 around logic analyzers, high-bandwidth oscilloscopes, and thermal chambers.</p>
                <p>The team powers up the rails carefully with current-limiting power supplies to check for catastrophic VDD-to-GND shorts, verifies the reference clock crystal, releases the reset signal, and attempts the first JTAG scan chain shift. A smoke test failure on Day 1 sets the company back months.</p>
                <ul>
                    <li><strong>Smoke Test:</strong> Verifying static power draw and basic I/O pin impedance.</li><li><strong>JTAG IEEE 1149.1 Boundary Scan:</strong> Shifting test patterns through all chip pins to verify package connectivity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bring-Up Milestone: Smoke Test } \to \text{JTAG Scan } \to \text{Clock PLL Lock } \to \text{ROM Boot } \to \text{OS Console}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Focused Ion Beam (FIB) Circuit Surgery</h3>
                <p>If a critical bug is found on first silicon that prevents the chip from booting, do you have to wait 4 months for a new mask set? Not necessarily! Engineers use a <strong>Focused Ion Beam (FIB)</strong> microscope to perform microscopic surgery directly on the silicon die!</p>
                <p>A FIB uses a nanometer-sharp beam of gallium ions to mill away dielectric oxide, sever broken metal wires, and deposit platinum gas needles to rewire connections in real time! A skilled FIB engineer can fix a clock bug on 5 prototype dies in 48 hours, enabling software development to continue uninterrupted.</p>
                <ul>
                    <li><strong>Ion Beam Milling:</strong> Etching nanoscale holes through 15 metal layers with sub-10nm precision.</li><li><strong>Gas-Assisted Platinum Deposition:</strong> Depositing conductive platinum wire traces directly on the chip surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FIB Turnaround} \approx 48\text{ Hours vs } 16\text{ Weeks for Mask Respin}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>On-Chip Logic Analyzers & Post-Silicon Trace Buffers</h3>
                <p>Modern chips have zero physical test points: transistors and wires are buried under 15 layers of metal and thousands of micro-bumps. You cannot connect an oscilloscope probe to an internal wire!</p>
                <p>Architects embed <strong>On-Chip Logic Analyzers</strong> (such as Synopsys Silicon Lifecycle Management / Arm CoreSight) directly into the silicon. Embedded trace buffers record internal state transitions at full clock speed (4 GHz) and stream them out over high-speed debug ports.</p>
                <ul>
                    <li><strong>Embedded Trace Buffers (ETB):</strong> Dedicated on-chip circular SRAM buffers recording internal signal histories.</li><li><strong>Silicon Bug Localization:</strong> Correlating physical waveform traces against golden RTL simulation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Debug Observability} = \frac{\text{Trace Buffer Depth (samples)}}{\text{System Clock Frequency}} \approx 10^5 \text{ cycles of pre-trigger history}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ TTM Lab 6</div>
            <div class="lab-title">Silicon Bring-Up JTAG & FIB Circuit Surgery Simulator</div>
            <div class="lab-subtitle">Diagnose post-silicon boot failures, isolate clock PLL lock errors, and evaluate Focused Ion Beam (FIB) wire edits versus mask respins.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Silicon Bug Category</span><span class="ctrl-val" id="ttm6_bug_type_val">2 (1=Power Short, 2=Clock PLL Invert, 3=Logic Error)</span></div>
                    <input type="range" class="ctrl-slider" id="ttm6_bug_type" min="1" max="3" step="1" value="2" oninput="document.getElementById('ttm6_bug_type_val').innerText = this.value + ' (1=Power Short, 2=Clock PLL Invert, 3=Logic Error)'; updateLab_timetomarket_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>FIB Micro-Surgery Attempt</span><span class="ctrl-val" id="ttm6_use_fib_val">2 (1=Wait Respin, 2=Perform FIB)</span></div>
                    <input type="range" class="ctrl-slider" id="ttm6_use_fib" min="1" max="2" step="1" value="2" oninput="document.getElementById('ttm6_use_fib_val').innerText = this.value + ' (1=Wait Respin, 2=Perform FIB)'; updateLab_timetomarket_6();">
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
                <div class="ro-label">Working Prototype Available</div>
                <div class="ro-val" id="ttm6_bringup_time">48 Hours (via FIB Surgery)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Software Team Status</div>
                <div class="ro-val" id="ttm6_sw_unblocked">UNBLOCKED (Booting Linux Kernel)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Schedule Recovery</div>
                <div class="ro-val" id="ttm6_schedule_impact">14 Weeks Reclaimed Ahead of Respin</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Post-Silicon Bring-Up Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l6_q1">
            <div class="quiz-q-text">What is the primary function of Focused Ion Beam (FIB) circuit surgery during first-silicon bring-up?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q1', 0)">A) To physically sever and rewire nanoscale metal connections inside working prototype dies in 48 hours, unblocking software teams while a mask respin is prepared</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q1', 1)">B) To polish the chip package until it is shiny</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q1', 2)">C) To permanently destroy counterfeit microchips</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q1', 3)">D) To increase the storage capacity of on-chip SRAM</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l6_q2">
            <div class="quiz-q-text">Why are on-chip embedded trace buffers (like Arm CoreSight) essential for debugging modern nanometer SoCs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q2', 0)">A) Internal wires are buried under 15 layers of metal and cannot be physically contacted by external oscilloscope probes</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q2', 1)">B) Because external wires are too colorful</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q2', 2)">C) Because chips cannot connect to USB cables</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q2', 3)">D) Because software debuggers only work on paper</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l6_q3">
            <div class="quiz-q-text">What is the first electrical test performed when physical silicon prototypes arrive in the laboratory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q3', 0)">A) The 'smoke test': checking static supply rail current draw and pin impedances for destructive VDD-to-GND shorts</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q3', 1)">B) Running 3D video game benchmarks</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q3', 2)">C) Measuring the temperature of the cooling fan</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l6_q3', 3)">D) Connecting the chip to the internet</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Silicon Bring-Up & Post-Silicon Debug</h4>
            <p>Conferred for pioneering doctoral research in first-silicon laboratory bring-up methodologies, Focused Ion Beam (FIB) micro-surgery, and embedded trace buffer diagnostics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsttm6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS EXECUTION VELOCITY & THE 9-MONTH TAPE-OUT CYCLE -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous Execution Velocity & The 9-Month Tape-Out Cycle</div>
            <div class="level-subtitle">Pioneer the next frontier of semiconductor leadership: generative AI RTL synthesis, fully autonomous EDA loops, continuous tape-out pipelines, and sub-9-month conception-to-revenue execution.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Compressing the 24-Month Cycle to 9 Months</h3>
                <p>Historically, designing a complex frontier server processor took 24 to 36 months from architectural concept to commercial volume production. In hyper-competitive markets, taking 36 months means your chip is obsolete before it even ships!</p>
                <p>Distinguished Fellows architect <strong>Hyper-Velocity Silicon Execution</strong>: leveraging modular chiplets, autonomous generative AI coding agents, pre-qualified silicon IP, and continuous physical verification to compress the entire concept-to-silicon tape-out cycle down to just <strong>9 months</strong>.</p>
                <ul>
                    <li><strong>Concurrent Engineering:</strong> Software, firmware, physical design, and packaging teams working simultaneously on day one.</li><li><strong>Continuous Tape-Out:</strong> Treating silicon tape-out like a continuous delivery software sprint.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Velocity Metric}: \mathcal{V} = \frac{\text{GigaTransistors Delivered}}{\text{Months from Concept to Tape-Out}} \ge 10\text{ GTr/Month}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Generative AI Agents in Autonomous Silicon Synthesis</h3>
                <p>Traditional digital design required hundreds of human engineers manually writing Verilog, analyzing timing reports, and adjusting placement constraints over months of tedious trial and error.</p>
                <p>The frontier of semiconductor execution deploys <strong>Autonomous Agentic AI Foundry Frameworks</strong>. Multi-agent teams generate Verilog from architectural specifications, run formal equivalence proofs, execute synthesis, parse DRC error logs, and perform closed-loop AST patches autonomously overnight without human intervention.</p>
                <ul>
                    <li><strong>Closed-Loop AST Patching:</strong> AI agents parse synthesis error logs and automatically rewrite Verilog code.</li><li><strong>Zero-Touch Closure:</strong> Automating 90% of routine timing and DRC closure iterations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Closure Velocity} = \frac{\Delta \text{DRC Violations}}{\Delta \text{Agent Iteration}} \quad\xrightarrow{\text{Autonomous Loops}}\quad \text{DRC-Clean in Hours}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>70-Year Strategy Roadmap: The Unforgiving Law of Silicon Speed</h3>
                <p>Tracing semiconductor execution across seven decades demonstrates an unforgiving law: the fastest team with the highest execution velocity consistently wins the market, regardless of company size. Fairchild beat Bell Labs; Intel beat Fairchild; Apple and NVIDIA beat established giants.</p>
                <p>Time to Market is the grand synthesis of engineering, economics, physics, and leadership. Mastering velocity transforms scientific breakthroughs into commercial civilization.</p>
                <ul>
                    <li><strong>The Velocity Dividend:</strong> Early market entry commands 80% market share and 70% gross margins.</li><li><strong>Strategic Vision:</strong> Aligning thousands of engineers and millions of compute cores to achieve first-pass silicon glory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Enterprise Valuation} \propto \prod (\text{Execution Velocity} \times \text{First-Pass Silicon Success} \times \text{Market Timing})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ TTM Lab 7</div>
            <div class="lab-title">Hyper-Velocity 9-Month Tape-Out Cycle Simulator</div>
            <div class="lab-subtitle">Simulate concurrent engineering, AI agent acceleration, and pre-verified IP reuse to compress product schedules from 24 months down to 9 months.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>AI Agentic Automation Level</span><span class="ctrl-val" id="ttm7_ai_agents_val">3 (1=Manual, 2=Assisted, 3=Autonomous, 4=Full Lights-Out)</span></div>
                    <input type="range" class="ctrl-slider" id="ttm7_ai_agents" min="1" max="4" step="1" value="3" oninput="document.getElementById('ttm7_ai_agents_val').innerText = this.value + ' (1=Manual, 2=Assisted, 3=Autonomous, 4=Full Lights-Out)'; updateLab_timetomarket_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pre-Verified IP Reuse (%)</span><span class="ctrl-val" id="ttm7_ip_reuse_val">60%</span></div>
                    <input type="range" class="ctrl-slider" id="ttm7_ip_reuse" min="20" max="80" step="10" value="60" oninput="document.getElementById('ttm7_ip_reuse_val').innerText = this.value + '%'; updateLab_timetomarket_7();">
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
                <div class="ro-label">Concept-to-Tapeout Schedule</div>
                <div class="ro-val" id="ttm7_cycle_time">8.8 Months</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Acceleration vs Legacy 24-Mo</div>
                <div class="ro-val" id="ttm7_time_saved">15.2 Months Reclaimed</div>
            </div>            <div class="readout-item">
                <div class="ro-label">First-Mover Economic Dividend</div>
                <div class="ro-val" id="ttm7_market_val">+$320M Enterprise Value</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Distinguished Fellow Laureate Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l7_q1">
            <div class="quiz-q-text">How does autonomous agentic AI silicon synthesis compress the digital design cycle from 24 months to under 9 months?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q1', 0)">A) By automating routine Verilog writing, formal verification, and iterative DRC/timing closed-loop AST patching overnight without human bottlenecking</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q1', 1)">B) By skipping all physical verification checks</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q1', 2)">C) By using computers that run on quantum time travel</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q1', 3)">D) By hiring 50,000 interns to work 24 hours a day</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l7_q2">
            <div class="quiz-q-text">Why does pre-verified silicon IP reuse (60%+ reuse ratio) serve as an indispensable cornerstone of hyper-velocity tape-out execution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q2', 0)">A) It eliminates the multi-year development and analog qualification timeline for complex non-differentiating interfaces, focusing resources strictly on core innovation</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q2', 1)">B) It makes the chip free to fabricate</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q2', 2)">C) It reduces the size of the atoms in silicon</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q2', 3)">D) It bypasses the need for photolithography masks</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-timetomarket_l7_q3">
            <div class="quiz-q-text">What is the historical lesson drawn from 70 years of commercial semiconductor competition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q3', 0)">A) Execution velocity and first-mover timing consistently conquer market share, while late-arriving chips suffer margin collapse and commercial irrelevance</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q3', 1)">B) The company with the tallest building always wins</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q3', 2)">C) Chips with the most metal layers always sell for the highest price</button>                <button class="quiz-option" onclick="checkQuiz('timetomarket_l7_q3', 3)">D) Market timing has zero correlation with profitability</button>
            </div>
            <div class="quiz-explanation" id="exp-timetomarket_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Semiconductor Strategy & Commercial Execution Fellow</h4>
            <p>Conferred for lifetime leadership spanning 70 years of commercial semiconductor execution: from first-pass silicon success and shift-left emulation to autonomous AI agent synthesis and 9-month tape-out velocity.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsttm7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Semiconductor Strategy & Commercial Execution Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-TTM-L1-00000000-VERIFIED</div>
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
    "timetomarket_l1_q1": {
        "correct": 0,
        "exp": "Correct! Unlike software that can be patched instantly, hardware bugs require redesigning masks and waiting another 12-16 week manufacturing cycle, causing devastating market window loss."
    },
    "timetomarket_l1_q2": {
        "correct": 0,
        "exp": "Correct! First-pass silicon success means the chip is functionally and electrically sound on Rev A silicon, enabling immediate customer sampling and avoiding costly respins."
    },
    "timetomarket_l1_q3": {
        "correct": 0,
        "exp": "Correct! An advanced wafer undergoes over 1,000 sequential processing steps (lithography, etch, implant, CMP, thin-film deposition), requiring roughly 3 to 4 months of cleanroom processing time."
    },
    "timetomarket_l2_q1": {
        "correct": 0,
        "exp": "Correct! Non-differentiating interface protocols take massive engineering effort to develop. Licensing proven IP allows the design team to focus 100% of their energy on proprietary core innovations while cutting time-to-market."
    },
    "timetomarket_l2_q2": {
        "correct": 0,
        "exp": "Correct! Soft IP is flexible RTL code that can be synthesized to any process node. Hard IP is already laid out, DRC-clean, and optimized for a specific foundry node and metal stack (crucial for high-speed analog/SerDes)."
    },
    "timetomarket_l2_q3": {
        "correct": 0,
        "exp": "Correct! Silicon-proven means the vendor has actually taped out the IP on real silicon wafers on the target foundry process node and proved in lab testing that its electrical and timing parameters meet specs."
    },
    "timetomarket_l3_q1": {
        "correct": 0,
        "exp": "Correct! Shift-left refers to shifting tasks (such as firmware testing, driver validation, and system verification) earlier on the project schedule using virtual platforms and emulators before physical tape-out."
    },
    "timetomarket_l3_q2": {
        "correct": 0,
        "exp": "Correct! Emulators map the RTL netlist onto massive arrays of physical FPGA logic gates running in parallel at 3 to 10 MHz, avoiding the sequential instruction-by-instruction overhead of software simulators."
    },
    "timetomarket_l3_q3": {
        "correct": 0,
        "exp": "Correct! Hardware-in-the-Loop connects physical real-world I/O hardware (using speed-adapters to bridge frequency differences) to verify that the emulated chip communicates correctly with real external devices."
    },
    "timetomarket_l4_q1": {
        "correct": 0,
        "exp": "Correct! Spare cells are pre-fabricated transistors already sitting on the silicon substrate. If a bug is found, EDA tools simply rewire connections between spare cells using top metal layers, saving millions of dollars and months of delay."
    },
    "timetomarket_l4_q2": {
        "correct": 0,
        "exp": "Correct! Chemical Mechanical Planarization (CMP) buffs away excess copper. If copper density is non-uniform, soft regions over-polish, causing dishing and thickness variations that destroy yield."
    },
    "timetomarket_l4_q3": {
        "correct": 0,
        "exp": "Correct! LVS extracts transistors and netlist connectivity directly from the physical polygon masks and performs an isomorphism graph comparison against the original electrical circuit netlist."
    },
    "timetomarket_l5_q1": {
        "correct": 0,
        "exp": "Correct! Because lithography wavelengths are comparable to feature sizes, optical diffraction rounds corners and narrows lines. OPC pre-distorts the mask polygons so that the blurred light image on the wafer produces the desired sharp shape."
    },
    "timetomarket_l5_q2": {
        "correct": 0,
        "exp": "Correct! Modern multi-billion-transistor chips generated GDSII files exceeding 1\u20132 Terabytes. OASIS uses modal relative syntax and native compression, shrinking databases to tens of gigabytes."
    },
    "timetomarket_l5_q3": {
        "correct": 0,
        "exp": "Correct! Mask shops fabricate exactly what is in the database. A DRC violation represents physical geometries that violate lithographic tolerances, causing guaranteed metal shorts or opens across all manufactured wafers."
    },
    "timetomarket_l6_q1": {
        "correct": 0,
        "exp": "Correct! A FIB uses a gallium ion beam to mill away oxide and deposit conductive platinum needles, rewiring broken logic on prototype dies in hours so firmware teams can boot the system without waiting months for a respin."
    },
    "timetomarket_l6_q2": {
        "correct": 0,
        "exp": "Correct! At modern advanced nodes, all signals are buried inside sub-micron dielectric stacks. On-chip trace buffers capture high-speed internal bus signals in real time and stream them out via debug protocols."
    },
    "timetomarket_l6_q3": {
        "correct": 0,
        "exp": "Correct! The smoke test verifies that power supplies do not draw excessive current due to packaging shorts or ESD damage before turning on sensitive internal circuitry."
    },
    "timetomarket_l7_q1": {
        "correct": 0,
        "exp": "Correct! Autonomous agentic frameworks execute closed-loop synthesis, parse error reports, patch code, and re-verify continuously, eliminating the weeks of human wait time spent between iterations."
    },
    "timetomarket_l7_q2": {
        "correct": 0,
        "exp": "Correct! High-speed memory controllers, SerDes PHYs, and standard interfaces carry immense verification risk. Reusing proven IP eliminates the 12\u201318 month development cycle for commodity blocks."
    },
    "timetomarket_l7_q3": {
        "correct": 0,
        "exp": "Correct! In technology markets, timing is supreme. The first company to deliver working silicon to market captures the lion's share of profits, customer design-wins, and ecosystem lock-in."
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
    }
}

// Certificate Data
var certData = {
    "1": {
        "title": "Time to Market Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the fundamentals of market window decay, semiconductor manufacturing lead times, and first-pass silicon success."
    },
    "2": {
        "title": "Silicon IP & Buy-vs-Build Strategist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for competence in third-party silicon IP licensing economics, buy-vs-build trade-off modeling, and PDK qualification verification."
    },
    "3": {
        "title": "Shift-Left Verification & Emulation Specialist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering hardware emulation acceleration (Palladium/Zebu), pre-silicon OS bring-up, and shift-left verification methodology."
    },
    "4": {
        "title": "Physical Sign-Off & ECO Closure Engineer",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous expertise in hierarchical DRC/LVS sign-off closure, CMP metal fill density compliance, and spare-cell metal-only ECO methodology."
    },
    "5": {
        "title": "Master of Tape-Out Execution & Mask Data Prep",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for mastery of Tape-Out Review (TOR) sign-off checklists, OASIS database compression, and Optical Proximity Correction (OPC) mask preparation."
    },
    "6": {
        "title": "Doctor of Silicon Bring-Up & Post-Silicon Debug",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in first-silicon laboratory bring-up methodologies, Focused Ion Beam (FIB) micro-surgery, and embedded trace buffer diagnostics."
    },
    "7": {
        "title": "Distinguished Semiconductor Strategy & Commercial Execution Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime leadership spanning 70 years of commercial semiconductor execution: from first-pass silicon success and shift-left emulation to autonomous AI agent synthesis and 9-month tape-out velocity."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsttm' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-TTM-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_timetomarket_1() {

                    var slip = parseFloat(document.getElementById('ttm1_slip').value);
                    var win = parseFloat(document.getElementById('ttm1_window').value);
                    var d = slip / win;
                    var loss_pct = Math.min(100.0, (d * (3.0 - d) / 2.0) * 100.0).toFixed(1);
                    var dollar = ((parseFloat(loss_pct) / 100.0) * 500.0).toFixed(1);
                    var verd = slip === 0 ? "First-Mover Advantage (Maximum Market Share)" : (slip <= 3 ? "Minor Delay (Defendable Position)" : "Severe Market Window Loss (Competitor Dominance!)");
                    document.getElementById('ttm1_rev_loss').innerText = "-" + loss_pct + "% Lifetime Revenue";
                    document.getElementById('ttm1_dollar_loss').innerText = "$" + dollar + "M Lost ($500M Base)";
                    document.getElementById('ttm1_verdict').innerText = verd;
                    
}
function updateLab_timetomarket_2() {

                    var eng = parseInt(document.getElementById('ttm2_headcount').value);
                    var lic = parseFloat(document.getElementById('ttm2_license_fee').value);
                    var salary_per_yr = 0.25; // $250k fully loaded per engineer
                    var internal_cost = (eng * salary_per_yr * 1.5 + 1.0).toFixed(2); // 18 mos + $1M EDA tools
                    var months_saved = 14;
                    var rec = (lic < parseFloat(internal_cost)) ? "LICENSE COMMERCIAL IP (Strong Buy)" : "Build In-House (Strategic Core)";
                    document.getElementById('ttm2_internal_cost').innerText = "$" + internal_cost + " Million";
                    document.getElementById('ttm2_time_savings').innerText = months_saved + " Months Acceleration";
                    document.getElementById('ttm2_recommendation').innerText = rec;
                    
}
function updateLab_timetomarket_3() {

                    var cycles = parseFloat(document.getElementById('ttm3_cycles').value);
                    var f_emu = parseFloat(document.getElementById('ttm3_emu_freq').value) * 1e6; // Hz
                    var f_sim = 10.0; // 10 Hz software simulator
                    var sim_sec = cycles / f_sim;
                    var emu_sec = cycles / f_emu;
                    var sim_days = (sim_sec / 86400.0).toFixed(1);
                    var speedup = Math.round(f_emu / f_sim);
                    document.getElementById('ttm3_sim_time').innerText = sim_days + " Days (Impractical)";
                    document.getElementById('ttm3_emu_time').innerText = emu_sec.toFixed(1) + " Seconds";
                    document.getElementById('ttm3_speedup').innerText = speedup.toLocaleString() + "x Faster";
                    
}
function updateLab_timetomarket_4() {

                    var spare = parseInt(document.getElementById('ttm4_spare_density').value);
                    var gates = parseInt(document.getElementById('ttm4_bug_complexity').value);
                    var eco_weeks = 3.5;
                    var respin_weeks = 16.0;
                    var saved = respin_weeks - eco_weeks;
                    var feasible = (gates <= spare * 15) ? "Feasible via Local Spare Cells (Pass)" : "Spare Cells Exhausted (Full Respin Required!)";
                    document.getElementById('ttm4_eco_time').innerText = eco_weeks.toFixed(1) + " Weeks (" + feasible + ")";
                    document.getElementById('ttm4_respin_time').innerText = respin_weeks.toFixed(1) + " Weeks";
                    document.getElementById('ttm4_savings').innerText = saved.toFixed(1) + " Weeks Saved";
                    
}
function updateLab_timetomarket_5() {

                    var drc = parseInt(document.getElementById('ttm5_drc_rem').value);
                    var wns = parseFloat(document.getElementById('ttm5_timing_slack').value);
                    var pass = (drc === 0 && wns >= 0);
                    var status = pass ? "AUTHORIZED (All Checklists Clean)" : "BLOCKED (Tape-Out Gatekeeper Violation!)";
                    var action = pass ? "Authorize Foundry Laser Mask Writers" : (drc > 0 ? "Resolve " + drc + " DRC Violations First" : "Close Negative Timing Slack (-" + Math.abs(wns) + "ps)");
                    document.getElementById('ttm5_signoff_status').innerText = status;
                    document.getElementById('ttm5_sha256').innerText = pass ? "VERIFIED (SHA-256 Cryptographic Lock)" : "UNVERIFIED (Pending Fixes)";
                    document.getElementById('ttm5_action').innerText = action;
                    
}
function updateLab_timetomarket_6() {

                    var bug = parseInt(document.getElementById('ttm6_bug_type').value);
                    var fib = parseInt(document.getElementById('ttm6_use_fib').value);
                    var time = fib === 2 ? "48 Hours (FIB Platinum Surgery)" : "16 Weeks (Full Mask Respin)";
                    var sw = fib === 2 ? "UNBLOCKED (Firmware Team Boots OS)" : "BLOCKED (16 Weeks Dead Wait)";
                    var impact = fib === 2 ? "14 Weeks Saved (Immediate Sampling)" : "Zero Schedule Recovery (Delay Incurred)";
                    document.getElementById('ttm6_bringup_time').innerText = time;
                    document.getElementById('ttm6_sw_unblocked').innerText = sw;
                    document.getElementById('ttm6_schedule_impact').innerText = impact;
                    
}
function updateLab_timetomarket_7() {

                    var ai = parseInt(document.getElementById('ttm7_ai_agents').value);
                    var ip = parseFloat(document.getElementById('ttm7_ip_reuse').value);
                    var base_mo = 24.0;
                    var ip_factor = 1.0 - (ip / 100.0) * 0.45;
                    var ai_factor = 1.0 - (ai - 1) * 0.16;
                    var total_mo = (base_mo * ip_factor * ai_factor).toFixed(1);
                    var saved = (base_mo - parseFloat(total_mo)).toFixed(1);
                    var dividend = Math.round(parseFloat(saved) * 21.0);
                    document.getElementById('ttm7_cycle_time').innerText = total_mo + " Months (Sub-9 Month!)";
                    document.getElementById('ttm7_time_saved').innerText = saved + " Months Faster";
                    document.getElementById('ttm7_market_val').innerText = "+$" + dividend + "M Enterprise Value";
                    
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
    updateLab_timetomarket_1();
    updateLab_timetomarket_2();
    updateLab_timetomarket_3();
    updateLab_timetomarket_4();
    updateLab_timetomarket_5();
    updateLab_timetomarket_6();
    updateLab_timetomarket_7();
    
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
