<?php
// CFS Silicon Power MOSFETs and IGBTs
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Silicon Power MOSFETs and IGBTs | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Silicon Power MOSFETs and IGBTs: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level intensive masterclass covering vertical trench MOSFETs, field-stop IGBTs, backside laser annealing, short-circuit withstand physics, and EV traction module packaging.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autosiliconpower.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Silicon Power MOSFETs and IGBTs | CFS Masterclasses">
    <meta property="og:description" content="7-level intensive masterclass covering vertical trench MOSFETs, field-stop IGBTs, backside laser annealing, short-circuit withstand physics, and EV traction module packaging.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autosiliconpower.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autosiliconpower.php" style="color: #76b900; font-weight: 700;">Silicon Power MOSFETs and IGBTs <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Power MOSFET & IGBT Masterclass
    </div>
    <h1>Silicon Power MOSFETs and IGBTs</h1>
    <p>7-level intensive masterclass covering vertical trench MOSFETs, field-stop IGBTs, backside laser annealing, short-circuit withstand physics, and EV traction module packaging.</p>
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

<!-- LEVEL 1: FOUNDATIONAL PRINCIPLES & AUTOMOTIVE SILICON INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Foundational Principles & Automotive Silicon Intuition</div>
            <div class="level-subtitle">Understand how semiconductor chips control vehicles, ensure passenger safety, and operate reliably across extreme temperatures.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Silicon Power MOSFET & IGBT Operation</h3>
                <p>A power MOSFET conducts entirely through majority carrier drift once its channel is turned on, while an IGBT adds a bipolar PNP structure beneath the MOSFET channel, injecting minority carriers into the drift region to achieve conductivity modulation that lowers on-resistance at higher voltage ratings than a pure MOSFET structure efficiently supports.</p>
                <p>Automotive power electronics designers choose between these two device types based on operating voltage and switching frequency, since the IGBT's conductivity modulation benefit at high voltage comes paired with slower turn-off behavior from stored minority carriers, a tradeoff the pure MOSFET's majority-carrier-only conduction avoids.</p>
                <ul>
                    <li><strong>MOSFET vs IGBT Conduction Mechanism:</strong> Pure majority-carrier drift versus added bipolar minority-carrier injection for conductivity modulation at higher voltage ratings.</li><li><strong>Voltage-Frequency Selection Tradeoff:</strong> IGBT's high-voltage conductivity modulation benefit pairs with slower turn-off from stored minority carriers, a tradeoff pure MOSFET conduction avoids.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on,\text{MOSFET}} \propto V_{BR}^{2.5}, \quad V_{F,\text{IGBT}} \text{ nearly voltage-independent due to conductivity modulation}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Trench-Gate vs Planar Vertical Structures</h3>
                <p>Planar vertical power devices place the gate on the die surface with current flowing vertically beneath it, retaining a JFET resistance region between adjacent cells, while trench-gate structures etch the gate vertically into the silicon, eliminating that JFET region and achieving higher cell density.</p>
                <p>Automotive trench-gate adoption for power MOSFETs and IGBTs specifically targets the on-resistance reduction this JFET elimination provides, though trench structures introduce their own electric field concentration risk at the trench bottom corner that planar structures manage differently through their surface gate geometry.</p>
                <ul>
                    <li><strong>JFET-Elimination Resistance Benefit:</strong> Trench gate removes the JFET resistance region planar structures retain, achieving higher cell density and lower on-resistance.</li><li><strong>Trench-Corner Field Tradeoff:</strong> Trench structures introduce field concentration risk at the trench bottom corner that planar surface-gate geometry manages differently.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on,\text{trench}} = R_{\text{drift}} + R_{\text{channel}}, \quad R_{on,\text{planar}} = R_{\text{drift}} + R_{\text{JFET}} + R_{\text{channel}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automotive Inverters and Actuator Drives</h3>
                <p>Automotive traction inverters and smaller actuator motor drives both rely on power MOSFETs or IGBTs as the switching elements converting DC battery power to the AC waveforms motors require, with device selection between MOSFET and IGBT driven primarily by the specific application's voltage and current demands.</p>
                <p>Automotive actuator drives at lower voltage typically favor power MOSFETs for their faster switching and simpler gate drive requirements, while higher-voltage traction inverter applications more often favor IGBTs where the conductivity modulation benefit outweighs the switching speed penalty at those voltage and power levels.</p>
                <ul>
                    <li><strong>Shared Switching-Element Role:</strong> Both traction inverters and actuator drives rely on power MOSFETs or IGBTs as switching elements converting DC to motor-required AC waveforms.</li><li><strong>Voltage-Driven Device Selection:</strong> Lower-voltage actuator drives favor MOSFETs for switching speed; higher-voltage traction inverters more often favor IGBTs for conductivity modulation benefit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DeviceChoice} = \begin{cases} \text{MOSFET} & V_{\text{bus}} \text{ low, frequency high} \\ \text{IGBT} & V_{\text{bus}} \text{ high, conduction-dominated} \end{cases}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Silicon Power MOSFETs and IGBTs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in silicon power mosfets and igbts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector Current Ic (A)</span><span class="ctrl-val" id="autosiliconpower_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosiliconpower_l1_c1_val').innerText = this.value + ' %'; updateLab_autosiliconpower_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosiliconpower_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosiliconpower_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autosiliconpower_1();">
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
                <div class="ro-label">On-State Voltage Drop (V)</div>
                <div class="ro-val" id="autosiliconpower_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosiliconpower_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosiliconpower_l1_q1">
            <div class="quiz-q-text">Why does an IGBT's added bipolar PNP structure enable lower on-resistance than a pure power MOSFET at higher voltage ratings?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q1', 0)">A) It injects minority carriers into the drift region, achieving conductivity modulation that a pure majority-carrier MOSFET structure does not provide</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q1', 1)">B) The bipolar structure eliminates the need for any drift region whatsoever in the device</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q1', 2)">C) IGBTs always conduct through majority carriers alone, identical to a pure power MOSFET</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q1', 3)">D) Conductivity modulation has no relationship to on-resistance at any voltage rating</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l1_q2">
            <div class="quiz-q-text">Why does the IGBT's conductivity modulation benefit at high voltage come paired with a switching speed tradeoff?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q2', 0)">A) Stored minority carriers cannot be removed instantaneously, producing slower turn-off behavior that pure majority-carrier MOSFET conduction avoids</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q2', 1)">B) Conductivity modulation always improves switching speed along with on-resistance, with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q2', 2)">C) IGBTs always switch faster than equivalent power MOSFETs at the same voltage rating</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q2', 3)">D) Minority carrier storage has no relationship to how quickly a device can turn off</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l1_q3">
            <div class="quiz-q-text">Why do lower-voltage automotive actuator drives typically favor power MOSFETs while higher-voltage traction inverters more often favor IGBTs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q3', 0)">A) Device selection is driven by whether switching speed or conductivity modulation benefit matters more at the specific voltage and power level of the application</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q3', 1)">B) Power MOSFETs and IGBTs always perform identically regardless of application voltage or power level</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q3', 2)">C) Traction inverters never actually use power MOSFETs under any circumstance</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l1_q3', 3)">D) Actuator drives always require higher voltage ratings than traction inverter applications</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Silicon Power MOSFETs and IGBTs Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosipow1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: AUTOMOTIVE FUNCTIONAL SYSTEMS & TRANSDUCER BLOCKS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Automotive Functional Systems & Transducer Blocks</div>
            <div class="level-subtitle">Explore automotive MCUs, battery management, BCD power stages, radar transceivers, LiDAR sensors, and in-vehicle networking.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Vertical DMOS (VDMOS) & Trench MOSFET Cells</h3>
                <p>VDMOS structures place the drain contact on the backside of the die, with current flowing vertically from source at the top surface through the channel and drift region to the drain at the bottom, a geometry that enables much higher breakdown voltage per unit die area than a lateral device structure could achieve.</p>
                <p>Automotive trench MOSFET cell design packs these vertical current paths at extremely high density per unit area, since cell density directly determines total channel width and therefore on-resistance, making cell pitch one of the most consequential layout parameters in automotive power MOSFET process development.</p>
                <ul>
                    <li><strong>Vertical Current Path Advantage:</strong> Backside drain contact with vertical current flow enables much higher breakdown voltage per unit die area than lateral device geometry.</li><li><strong>Cell Density as Key Layout Parameter:</strong> Cell pitch directly determines total channel width and on-resistance, making it one of the most consequential layout parameters in process development.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on} \cdot A \propto \frac{1}{N_{\text{cells per area}}} \quad \text{(finer cell pitch reduces specific on-resistance)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Conductivity Modulation in N-Drift Region</h3>
                <p>In an IGBT, minority carriers injected from the bipolar collector junction flood the N-drift region during conduction, dramatically reducing the drift region's effective resistance compared to what the same region would exhibit under pure majority-carrier drift in an equivalent MOSFET.</p>
                <p>Automotive IGBT design tunes this conductivity modulation level specifically to balance forward voltage drop reduction against the turn-off switching loss penalty, since a higher degree of conductivity modulation lowers conduction loss but also means more stored minority charge that must be removed during the turn-off transient.</p>
                <ul>
                    <li><strong>Minority-Carrier Flooding Mechanism:</strong> Injected minority carriers flood the N-drift region, dramatically reducing effective resistance versus pure majority-carrier drift in an equivalent MOSFET.</li><li><strong>Modulation-vs-Turnoff Tradeoff:</strong> Higher conductivity modulation lowers conduction loss but increases stored minority charge that must clear during turn-off, raising switching loss.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{drift,modulated}} \ll R_{\text{drift,unmodulated}}, \quad E_{\text{turn-off}} \propto Q_{\text{stored minority charge}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>IGBT Tail Current & Turn-Off Switching Losses</h3>
                <p>When an IGBT turns off, the stored minority carriers in the drift region cannot be removed instantaneously by the gate signal alone, producing a decaying 'tail current' that continues flowing through the device at full voltage for a period after the gate has already switched off, directly contributing to turn-off switching loss.</p>
                <p>Automotive IGBT process development specifically tunes carrier lifetime in the drift region to control tail current duration, since a shorter carrier lifetime reduces tail current and turn-off loss but also reduces the conductivity modulation benefit that same carrier population provided during conduction, requiring the tradeoff to be optimized rather than simply minimized on one side.</p>
                <ul>
                    <li><strong>Tail Current Mechanism:</strong> Stored minority carriers cannot be removed instantaneously at turn-off, producing a decaying tail current through the device at full voltage.</li><li><strong>Carrier-Lifetime Optimization:</strong> Shorter carrier lifetime reduces tail current and turn-off loss but also reduces conduction-mode conductivity modulation benefit, requiring balanced optimization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{turn-off}} = \int V_{CE}(t) \cdot I_{\text{tail}}(t)\,dt, \quad I_{\text{tail}}(t) \propto e^{-t/\tau_{\text{carrier lifetime}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Silicon Power MOSFETs and IGBTs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in silicon power mosfets and igbts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Resistance Rg (Ω)</span><span class="ctrl-val" id="autosiliconpower_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosiliconpower_l2_c1_val').innerText = this.value + ' %'; updateLab_autosiliconpower_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosiliconpower_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosiliconpower_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autosiliconpower_2();">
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
                <div class="ro-label">Turn-Off Energy Loss (mJ)</div>
                <div class="ro-val" id="autosiliconpower_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosiliconpower_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosiliconpower_l2_q1">
            <div class="quiz-q-text">Why does vertical device geometry with a backside drain contact enable much higher breakdown voltage per unit die area than a lateral structure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q1', 0)">A) The vertical current path from top-surface source through drift region to backside drain supports higher breakdown voltage within the same die footprint than lateral geometry could achieve</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q1', 1)">B) Lateral device structures always achieve higher breakdown voltage per unit area than vertical structures</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q1', 2)">C) Breakdown voltage has no relationship to whether current flows vertically or laterally through the device</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q1', 3)">D) Backside drain contacts always reduce the achievable breakdown voltage compared to a frontside contact</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l2_q2">
            <div class="quiz-q-text">Why is cell pitch considered one of the most consequential layout parameters in automotive trench power MOSFET design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q2', 0)">A) Cell density directly determines total channel width and therefore on-resistance across the device</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q2', 1)">B) Cell pitch has no measurable relationship to a power MOSFET's achievable on-resistance</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q2', 2)">C) Finer cell pitch always increases on-resistance rather than reducing it</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q2', 3)">D) Channel width is determined entirely by gate oxide thickness, independent of cell density</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l2_q3">
            <div class="quiz-q-text">Why must automotive IGBT design balance conductivity modulation level rather than simply maximizing it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q3', 0)">A) Higher conductivity modulation lowers conduction loss but increases stored minority charge, raising turn-off switching loss</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q3', 1)">B) Maximizing conductivity modulation always improves both conduction loss and switching loss simultaneously</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q3', 2)">C) Conductivity modulation level has no relationship to either conduction loss or switching loss</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l2_q3', 3)">D) Stored minority charge during conduction has no bearing on the device's eventual turn-off behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Silicon Power MOSFETs and IGBTs Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosipow2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE, WIDE-BANDGAP & HIGH-RELIABILITY INTEGRATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science, Wide-Bandgap & High-Reliability Integration</div>
            <div class="level-subtitle">Master automotive-grade Silicon, SiC, GaN, high-k dielectrics, thick gate oxides, and ruggedized packaging substrates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Ultra-Thin Wafer Grinding (&lt;70 µm) for Vertical Power</h3>
                <p>Thinning the silicon wafer below 70 micrometers reduces the bulk substrate resistance contribution to total device on-resistance, since the current path through a vertical power device traverses the full wafer thickness from front to back.</p>
                <p>Automotive ultra-thin wafer processing qualification manages the substantially increased mechanical fragility this extreme thinning introduces, since a wafer thinned to below 70 micrometers requires specialized handling equipment and modified backend processing sequences compared to standard-thickness wafer processing that a less aggressive thinning target would not require.</p>
                <ul>
                    <li><strong>Direct Resistance Reduction Benefit:</strong> Thinning below 70µm reduces bulk substrate resistance, since the vertical current path traverses the full wafer thickness.</li><li><strong>Specialized Handling Requirement:</strong> Extreme thinning requires specialized handling equipment and modified backend sequences beyond what standard-thickness processing would need.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{substrate}} = \rho_{\text{substrate}} \cdot \frac{t_{\text{wafer}}}{A}, \quad t_{\text{wafer}} < 70\mu\text{m requires specialized handling}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Backside Collector/Drain Implantation & Laser Anneal</h3>
                <p>Forming the backside collector or drain contact after wafer thinning requires implanting dopant into the already-thinned, mechanically fragile backside surface, then activating that dopant through a localized laser anneal that heats only the implanted region rather than the entire thin wafer.</p>
                <p>Automotive backside processing qualification specifically validates that this laser anneal process does not warp or crack the ultra-thin wafer, since the thermal stress of even a localized, brief laser pulse can be more consequential on a mechanically fragile thinned wafer than the same thermal stress would be on a standard-thickness wafer.</p>
                <ul>
                    <li><strong>Thinned-Surface Implant and Anneal:</strong> Backside contact formation on an already-thinned, fragile wafer requires implant followed by localized laser anneal rather than full-wafer thermal processing.</li><li><strong>Fragility-Specific Thermal Stress Risk:</strong> Even brief, localized laser thermal stress can warp or crack a mechanically fragile thinned wafer more readily than it would affect standard-thickness wafers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{WarpRisk}(t_{\text{wafer}}) \text{ increases sharply as } t_{\text{wafer}} \downarrow \text{ below standard thickness}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Field-Stop (FS) Layer Design and Electric Field Termination</h3>
                <p>A field-stop layer placed near the backside of a thinned power device absorbs the electric field before it reaches the backside contact, allowing the drift region itself to be made thinner than a non-field-stop design would require while still safely supporting the device's rated blocking voltage.</p>
                <p>Automotive field-stop design qualification balances field-stop doping concentration and thickness against both blocking voltage margin and backside contact resistance, since an inadequately designed field-stop layer either fails to fully terminate the field, risking backside breakdown, or consumes excessive thickness that offsets the drift-region-thinning benefit the field-stop was added to enable.</p>
                <ul>
                    <li><strong>Field-Absorption Function:</strong> The field-stop layer absorbs electric field before it reaches the backside contact, enabling a thinner drift region while still safely supporting rated blocking voltage.</li><li><strong>Doping-Thickness Balance Requirement:</strong> Field-stop design balances doping and thickness against blocking voltage margin and backside contact resistance to avoid either incomplete termination or excessive thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{BR} = V_{BR,\text{drift}} + \Delta V_{BR,\text{field-stop absorbed}}, \quad t_{\text{drift,with FS}} < t_{\text{drift,without FS}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Silicon Power MOSFETs and IGBTs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in silicon power mosfets and igbts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Thickness (µm)</span><span class="ctrl-val" id="autosiliconpower_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosiliconpower_l3_c1_val').innerText = this.value + ' %'; updateLab_autosiliconpower_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosiliconpower_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosiliconpower_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autosiliconpower_3();">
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
                <div class="ro-label">Breakdown Voltage Margin (V)</div>
                <div class="ro-val" id="autosiliconpower_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosiliconpower_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosiliconpower_l3_q1">
            <div class="quiz-q-text">Why must automotive IGBT process development tune carrier lifetime rather than simply minimizing it to reduce tail current?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q1', 0)">A) Shorter carrier lifetime reduces tail current and turn-off loss but also reduces the conduction-mode conductivity modulation benefit that same carrier population provided</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q1', 1)">B) Carrier lifetime has no relationship to either tail current or conductivity modulation benefit</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q1', 2)">C) Minimizing carrier lifetime always improves both turn-off loss and conduction loss simultaneously</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q1', 3)">D) Tail current is completely independent of the drift region's carrier lifetime</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l3_q2">
            <div class="quiz-q-text">Why does ultra-thin wafer grinding below 70 micrometers require specialized handling equipment beyond standard-thickness wafer processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q2', 0)">A) A wafer thinned to this degree becomes substantially more mechanically fragile, requiring modified handling and backend processing sequences</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q2', 1)">B) Ultra-thin wafers are always mechanically stronger and easier to handle than standard-thickness wafers</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q2', 2)">C) Wafer thickness has no relationship to mechanical fragility during backend processing</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q2', 3)">D) Standard wafer handling equipment always works equally well regardless of wafer thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l3_q3">
            <div class="quiz-q-text">Why must backside laser anneal qualification specifically verify that the process does not warp or crack an ultra-thin wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q3', 0)">A) Thermal stress from even a localized, brief laser pulse can be more consequential on a mechanically fragile thinned wafer than the same stress on a standard-thickness wafer</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q3', 1)">B) Laser anneal never introduces any thermal stress regardless of wafer thickness</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q3', 2)">C) Ultra-thin wafers are always more resistant to thermal stress than standard-thickness wafers</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l3_q3', 3)">D) Warping and cracking risk has no relationship to how thin the wafer has been ground</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Silicon Power MOSFETs and IGBTs Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosipow3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS & HARSH-ENVIRONMENT TRANSPORT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics & Harsh-Environment Transport</div>
            <div class="level-subtitle">Analyze high-temperature carrier transport, impact ionization, safe operating areas (SOA), electromechanical MEMS, and optical sensitivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Safe Operating Area (SOA) & Thermal Instability</h3>
                <p>The safe operating area defines the combined voltage-current-time envelope within which a power device can operate without exceeding its thermal or electrical limits, with the boundary shaped by different limiting mechanisms depending on pulse duration — thermal limits dominate at longer durations while avalanche and current limits dominate briefly.</p>
                <p>Automotive SOA qualification validates this envelope specifically under realistic automotive load conditions, including inductive load switching transients, since a device's SOA boundary measured under idealized resistive load test conditions does not necessarily predict its actual safe operating envelope under the inductive load behavior automotive motor drive applications typically present.</p>
                <ul>
                    <li><strong>Duration-Dependent Limiting Mechanism:</strong> SOA boundary shaped by different limits depending on pulse duration — thermal limits dominate longer durations, avalanche/current limits dominate brief transients.</li><li><strong>Inductive-Load-Specific Validation:</strong> Idealized resistive-load SOA testing does not necessarily predict actual safe envelope under the inductive load behavior automotive motor drives typically present.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SOA(t) = \min\left(I_{\max}(\text{thermal}, t),\ I_{\max}(\text{avalanche}),\ I_{\max}(\text{bonding wire})\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Short-Circuit Withstand Time (SCWT / tsc) Engineering</h3>
                <p>Short-circuit withstand time measures how long a power device can survive a fault condition where current rises far beyond its normal rating while gate drive remains active, bounded by how quickly the resulting power dissipation drives junction temperature to a destructive level.</p>
                <p>Automotive SCWT qualification for silicon IGBTs and power MOSFETs validates withstand time specifically at the worst-case automotive fault current and voltage combination, since SCWT depends steeply on both parameters simultaneously, making a withstand time qualified at one fault severity level a poor predictor of withstand time at a more severe fault condition.</p>
                <ul>
                    <li><strong>Fault-Driven Thermal Limit:</strong> SCWT is bounded by how quickly fault-current power dissipation drives junction temperature to a destructive level while gate drive remains active.</li><li><strong>Severity-Specific Qualification:</strong> SCWT depends steeply on both fault current and voltage together, so withstand time at one severity level poorly predicts withstand time at a more severe fault.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{sc} \propto \frac{C_{th}\,\Delta T_{\max}}{I_{\text{fault}}^2 \cdot R_{on}} \quad \text{(steeply dependent on fault current magnitude)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Parasitic Thyristor Latchup Prevention in IGBTs</h3>
                <p>An IGBT's internal structure contains a parasitic four-layer NPNP thyristor path that, if triggered, latches into a self-sustaining conduction state the gate can no longer turn off, a catastrophic failure mode distinct from normal IGBT operation's intended three-layer PNP bipolar behavior.</p>
                <p>Automotive IGBT cell design specifically incorporates a heavily doped P+ region beneath the source to short out the parasitic NPN portion of this structure, preventing the lateral current flow that would otherwise trigger latchup, a design feature validated through dedicated latchup current testing distinct from normal device electrical characterization.</p>
                <ul>
                    <li><strong>Parasitic Thyristor Risk:</strong> A parasitic four-layer NPNP path, if triggered, latches into self-sustaining conduction the gate cannot turn off, distinct from intended PNP bipolar behavior.</li><li><strong>P+ Shorting Prevention Structure:</strong> A heavily doped P+ region beneath the source shorts out the parasitic NPN portion, preventing the lateral current flow that would trigger latchup.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{latchup trigger}} \propto \frac{1}{R_{\text{lateral,P+ shorted}}} \quad \text{(higher shorting effectiveness raises the trigger threshold)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Silicon Power MOSFETs and IGBTs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in silicon power mosfets and igbts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Short-Circuit Current Multiplier</span><span class="ctrl-val" id="autosiliconpower_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosiliconpower_l4_c1_val').innerText = this.value + ' %'; updateLab_autosiliconpower_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosiliconpower_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosiliconpower_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autosiliconpower_4();">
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
                <div class="ro-label">Withstand Time tsc (µs)</div>
                <div class="ro-val" id="autosiliconpower_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosiliconpower_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosiliconpower_l4_q1">
            <div class="quiz-q-text">Why does a field-stop layer allow the drift region of a power device to be made thinner while still safely supporting the rated blocking voltage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q1', 0)">A) The field-stop layer absorbs electric field before it reaches the backside contact, letting the drift region contribute less of the total blocking voltage support</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q1', 1)">B) Field-stop layers always increase the required drift region thickness rather than reducing it</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q1', 2)">C) Blocking voltage support comes entirely from the backside contact with no contribution from the drift region</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q1', 3)">D) Field-stop layers have no relationship to how much blocking voltage the drift region alone must support</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l4_q2">
            <div class="quiz-q-text">Why does SOA qualification validate device behavior specifically under inductive load switching transients rather than relying only on idealized resistive load testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q2', 0)">A) A device's SOA boundary measured under resistive load conditions does not necessarily predict its actual safe envelope under the inductive load behavior automotive motor drives present</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q2', 1)">B) Resistive and inductive load SOA testing always produce identical results for any power device</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q2', 2)">C) Automotive motor drive applications never actually present any inductive load switching behavior</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q2', 3)">D) SOA boundaries are completely independent of the type of load the device switches</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l4_q3">
            <div class="quiz-q-text">Why is short-circuit withstand time qualified specifically at the worst-case automotive fault current and voltage combination rather than a single generic fault condition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q3', 0)">A) SCWT depends steeply on both fault current and voltage simultaneously, making withstand time at one severity level a poor predictor at a more severe fault condition</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q3', 1)">B) Short-circuit withstand time is always identical regardless of fault current or voltage magnitude</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q3', 2)">C) Fault current magnitude has no relationship to how long a device can survive a short-circuit condition</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l4_q3', 3)">D) A single generic fault test condition always accurately predicts withstand time at every other severity level</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Silicon Power MOSFETs and IGBTs Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosipow4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNIT PROCESS INTEGRATION & ZERO-DEFECT MANUFACTURING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Unit Process Integration & Zero-Defect Manufacturing</div>
            <div class="level-subtitle">Examine automotive FEOL/BEOL fabrication, deep trench isolation, high-energy well implants, thick copper metallization, and backside processing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>High-Current Copper Clip & Ribbon Bonding</h3>
                <p>Copper clip and ribbon bonding replace traditional thin wire bonds with a flat copper structure soldered or sintered directly to the die surface, providing substantially lower electrical resistance and better thermal conduction than an equivalent number of thin wire bonds could achieve for a given package footprint.</p>
                <p>Automotive power module qualification for high-current applications favors copper clip bonding specifically because high current density through conventional wire bonds concentrates both resistive heating and mechanical fatigue stress at each individual bond point, while a clip's larger contact area distributes both effects over a much greater surface area.</p>
                <ul>
                    <li><strong>Clip vs Wire Bond Resistance/Thermal Advantage:</strong> Flat copper clip structure provides substantially lower resistance and better thermal conduction than equivalent thin wire bonds for the same footprint.</li><li><strong>Distributed Stress Benefit:</strong> Clip's larger contact area distributes resistive heating and mechanical fatigue stress over far greater surface area than wire bonds concentrate at individual bond points.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{clip}} \ll R_{\text{equivalent wire bonds}}, \quad \sigma_{\text{fatigue,clip}} = \sigma_{\text{fatigue,wire}} \cdot \frac{A_{\text{wire contact}}}{A_{\text{clip contact}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Direct Bonded Copper (DBC) Substrates & Solder Fatigue</h3>
                <p>DBC substrates bond a copper layer directly to a ceramic insulator without an intermediate adhesive layer, providing both electrical isolation and efficient thermal spreading beneath the power device, while the solder layer attaching the die to the DBC remains a fatigue-prone interface subject to thermal cycling stress.</p>
                <p>Automotive power module qualification tracks solder fatigue specifically at the die-to-DBC interface as a distinct reliability concern from the DBC substrate's own ceramic-to-copper bond integrity, since these two interfaces experience different thermal expansion mismatch magnitudes and therefore degrade through independent fatigue mechanisms requiring separate qualification tracking.</p>
                <ul>
                    <li><strong>DBC Structure Benefit:</strong> Direct ceramic-to-copper bonding without adhesive provides electrical isolation and efficient thermal spreading beneath the power device.</li><li><strong>Independent Fatigue Interface Tracking:</strong> Die-to-DBC solder fatigue and the DBC's own ceramic-to-copper bond integrity experience different thermal mismatch magnitudes, requiring separate qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{f,\text{die-solder}}(\Delta T) \ne N_{f,\text{DBC ceramic-copper}}(\Delta T) \quad \text{(independent fatigue mechanisms)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Power Cycling Lifetime (PCmin / PCmax) Standards</h3>
                <p>Power cycling lifetime testing repeatedly turns a device on and off to generate junction-to-case temperature swings through the device's own self-heating rather than external chamber temperature control, directly replicating the thermal fatigue stress a device experiences from real switching duty cycles.</p>
                <p>Automotive PCmin and PCmax standards specify different temperature swing magnitudes representing different realistic automotive duty cycle severities, since power cycling lifetime depends steeply on temperature swing magnitude, making it essential to qualify against the actual swing range the target application will impose rather than a single generic power cycling condition.</p>
                <ul>
                    <li><strong>Self-Heating-Driven Cycling:</strong> Power cycling generates temperature swings through the device's own self-heating from on/off switching, directly replicating real duty-cycle thermal fatigue.</li><li><strong>Swing-Magnitude-Specific Standards:</strong> PCmin/PCmax specify different swing magnitudes for different duty cycle severities, since lifetime depends steeply on swing magnitude, requiring application-matched qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{f,\text{power cycling}} = C \cdot (\Delta T_j)^{-n}, \quad n \gg 1 \quad \text{(steep dependence on temperature swing)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Silicon Power MOSFETs and IGBTs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in silicon power mosfets and igbts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thermal Delta ΔTj (°C)</span><span class="ctrl-val" id="autosiliconpower_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosiliconpower_l5_c1_val').innerText = this.value + ' %'; updateLab_autosiliconpower_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosiliconpower_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosiliconpower_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autosiliconpower_5();">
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
                <div class="ro-label">Power Cycles to Failure (Cycles)</div>
                <div class="ro-val" id="autosiliconpower_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosiliconpower_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosiliconpower_l5_q1">
            <div class="quiz-q-text">Why does an IGBT cell design incorporate a heavily doped P+ region beneath the source specifically to prevent parasitic thyristor latchup?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q1', 0)">A) The P+ region shorts out the parasitic NPN portion of the structure, preventing the lateral current flow that would otherwise trigger self-sustaining latchup</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q1', 1)">B) The P+ region has no relationship to the parasitic thyristor structure present in IGBT devices</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q1', 2)">C) Latchup can only be prevented by eliminating the IGBT's intended PNP bipolar conduction path entirely</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q1', 3)">D) P+ regions beneath the source always increase rather than decrease latchup risk</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l5_q2">
            <div class="quiz-q-text">Why does automotive power module design favor copper clip bonding over conventional wire bonds for high-current applications?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q2', 0)">A) A clip's larger contact area distributes resistive heating and mechanical fatigue stress over far greater surface area than wire bonds concentrate at individual points</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q2', 1)">B) Copper clip bonding always has higher electrical resistance than an equivalent number of wire bonds</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q2', 2)">C) Wire bonds always distribute current and thermal stress more evenly than a copper clip structure</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q2', 3)">D) Contact area has no relationship to how resistive heating or fatigue stress distributes across a bond structure</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l5_q3">
            <div class="quiz-q-text">Why does automotive power module qualification track die-to-DBC solder fatigue separately from the DBC substrate's own ceramic-to-copper bond integrity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q3', 0)">A) These two interfaces experience different thermal expansion mismatch magnitudes and degrade through independent fatigue mechanisms</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q3', 1)">B) Die-to-DBC solder and the DBC's internal ceramic-copper bond always degrade through exactly the same mechanism</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q3', 2)">C) Thermal expansion mismatch is identical at every interface within a power module package</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l5_q3', 3)">D) Solder fatigue and ceramic-copper bond integrity have no relationship to thermal cycling stress</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Silicon Power MOSFETs and IGBTs Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosipow5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AEC-Q100, IATF 16949, ASIL D & STOCHASTIC RELIABILITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability</div>
            <div class="level-subtitle">Investigate Arrhenius thermal acceleration, electromigration, BTI, gate oxide breakdown, part-average testing (PAT), and zero-DPPM methodology.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>AEC-Q101 Qualification for Discrete Power Silicon</h3>
                <p>AEC-Q101 governs discrete and power semiconductor qualification with a stress test matrix specifically tailored to power device failure mechanisms like high-current switching stress and large thermal swings, distinct from AEC-Q100's integrated-circuit-focused qualification matrix.</p>
                <p>Automotive AEC-Q101 qualification for silicon power MOSFETs and IGBTs validates the full applicable stress matrix rather than only the tests most obviously relevant to the specific device's primary application, since a failure mechanism outside the device's typical use case can still manifest under field conditions the qualification scope is specifically designed to anticipate.</p>
                <ul>
                    <li><strong>Power-Specific Stress Matrix:</strong> AEC-Q101's test matrix is tailored to power device mechanisms like high-current switching and large thermal swings, distinct from AEC-Q100's IC-focused matrix.</li><li><strong>Full-Matrix Application Requirement:</strong> Full applicable stress matrix must be validated, not just tests obviously relevant to primary application, since unanticipated field conditions can still trigger other mechanisms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}_{\text{AEC-Q101}} = \bigwedge_{\text{applicable tests}} \text{Pass}(\text{test})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Temperature Reverse Bias (HTRB) Leakage Drift</h3>
                <p>HTRB qualification applies rated reverse voltage at elevated temperature to accelerate leakage-current-driven degradation in silicon power devices, verifying blocking performance holds across the device's full automotive thermal operating range.</p>
                <p>Automotive HTRB qualification for silicon power MOSFETs and IGBTs trends leakage current across the full test duration rather than checking only a final endpoint value, since a gradually increasing leakage trend that still technically passes the final threshold can reveal a slow degradation mechanism that would eventually exceed spec given additional field operating time beyond the test duration.</p>
                <ul>
                    <li><strong>Accelerated Leakage Degradation Test:</strong> Rated reverse voltage at elevated temperature accelerates leakage-driven degradation, verifying blocking performance across the full automotive thermal range.</li><li><strong>Trend-Based Degradation Detection:</strong> A leakage trend passing the final threshold can still reveal slow degradation that would eventually exceed spec with more field time, requiring trend monitoring, not just an endpoint check.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dI_{\text{leakage}}}{dt}\bigg|_{\text{HTRB}} \text{ trended over full test duration, not just endpoint-checked}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Unclamped Inductive Switching (UIS) Avalanche Energy</h3>
                <p>UIS testing switches a device into an inductive load with no external clamping circuit present, forcing the device itself to absorb the inductor's stored energy through avalanche breakdown when the switch opens, directly measuring how much avalanche energy the device can safely dissipate.</p>
                <p>Automotive UIS qualification for silicon power MOSFETs validates this avalanche energy rating specifically because automotive motor drive and solenoid actuator applications routinely present genuinely unclamped or under-clamped inductive loads during certain fault conditions, making UIS robustness a realistic field-relevant requirement rather than merely a worst-case theoretical stress test.</p>
                <ul>
                    <li><strong>Device-Absorbed Inductive Energy:</strong> With no external clamp, the device itself absorbs the inductor's stored energy through avalanche breakdown when the switch opens, directly measuring safe dissipation capability.</li><li><strong>Field-Relevant Fault Condition:</strong> Automotive motor drive and solenoid applications routinely present genuinely unclamped inductive loads during certain faults, making UIS a realistic requirement, not merely theoretical.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{AV} = \frac{1}{2} L I_{peak}^2 \quad \text{(inductor energy the device must absorb via avalanche)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Silicon Power MOSFETs and IGBTs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in silicon power mosfets and igbts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HTRB Stress Hours</span><span class="ctrl-val" id="autosiliconpower_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosiliconpower_l6_c1_val').innerText = this.value + ' %'; updateLab_autosiliconpower_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosiliconpower_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosiliconpower_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autosiliconpower_6();">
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
                <div class="ro-label">Drain Leakage Stability (nA)</div>
                <div class="ro-val" id="autosiliconpower_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosiliconpower_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosiliconpower_l6_q1">
            <div class="quiz-q-text">Why must power cycling lifetime qualification use swing magnitudes matched to the actual target application's duty cycle rather than a single generic power cycling condition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q1', 0)">A) Power cycling lifetime depends steeply on temperature swing magnitude, making application-matched qualification essential rather than relying on one generic condition</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q1', 1)">B) Power cycling lifetime is always identical regardless of the temperature swing magnitude tested</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q1', 2)">C) PCmin and PCmax standards always specify exactly the same swing magnitude for every application</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q1', 3)">D) Temperature swing magnitude has no relationship to how many power cycles a device can survive</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l6_q2">
            <div class="quiz-q-text">Why must AEC-Q101 qualification for silicon power devices validate the full applicable stress matrix rather than only the tests most relevant to the device's primary application?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q2', 0)">A) A failure mechanism outside the device's typical use case can still manifest under field conditions the qualification scope is specifically designed to anticipate</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q2', 1)">B) Only tests directly relevant to the primary application can ever reveal any real failure mechanism</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q2', 2)">C) AEC-Q101's full stress matrix only applies to devices with no clearly defined primary application</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q2', 3)">D) Failure mechanisms outside a device's typical use case can never actually occur in the field</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l6_q3">
            <div class="quiz-q-text">Why is unclamped inductive switching avalanche energy treated as a realistic field-relevant requirement rather than merely a worst-case theoretical test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q3', 0)">A) Automotive motor drive and solenoid actuator applications routinely present genuinely unclamped or under-clamped inductive loads during certain fault conditions</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q3', 1)">B) Unclamped inductive switching conditions never actually occur in any real automotive application</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q3', 2)">C) UIS testing is purely a theoretical exercise with no relationship to actual field operating conditions</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l6_q3', 3)">D) Automotive inductive loads are always fully clamped under every possible operating and fault condition</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Silicon Power MOSFETs and IGBTs AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosipow6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS VEHICLES, MEGAWATT POWERTRAINS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Autonomous Vehicles, Megawatt Powertrains & Fellow Honors</div>
            <div class="level-subtitle">Evaluate next-generation centralized zonal architectures, sub-ppb failure rates, 800V/1200V wide-bandgap powertrains, and Fellow honors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Trench Field-Stop Micro-Pattern IGBTs for Traction Inverters</h3>
                <p>Trench field-stop micro-pattern IGBTs combine fine trench-gate cell geometry with a precisely engineered field-stop layer, pushing both on-resistance reduction and switching loss reduction simultaneously further than either improvement alone could achieve for automotive traction inverter applications.</p>
                <p>Automotive qualification of these advanced micro-pattern IGBTs validates that the combined trench-plus-field-stop optimization does not introduce new failure modes at the interaction between the two features, since each feature individually qualified does not guarantee their combination introduces no new electric field distribution or thermal behavior requiring independent verification.</p>
                <ul>
                    <li><strong>Combined Trench-Plus-Field-Stop Optimization:</strong> Fine trench geometry and engineered field-stop together push on-resistance and switching loss reduction further than either improvement alone.</li><li><strong>Interaction-Level Validation:</strong> Each feature individually qualified does not guarantee their combination introduces no new field distribution or thermal behavior requiring independent verification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Benefit}_{\text{combined}} \ne \text{Benefit}_{\text{trench}} + \text{Benefit}_{\text{field-stop}} \quad \text{(interaction effects require independent verification)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Integrated On-Chip Temperature and Desaturation Sensors</h3>
                <p>Integrating temperature and desaturation sensing structures directly onto the power device die enables real-time fault detection and junction temperature estimation without the thermal response lag an external sensor would introduce, allowing faster protective action during a developing fault condition.</p>
                <p>Automotive on-chip sensing qualification validates that these integrated sensing structures do not themselves degrade the main power device's electrical performance or introduce a new failure path, since the protective value of integrated sensing would be undermined if achieving it required compromising the primary power device's own reliability or efficiency.</p>
                <ul>
                    <li><strong>Fast-Response Integrated Sensing:</strong> On-chip temperature/desaturation sensing eliminates external sensor thermal lag, enabling faster protective action during a developing fault.</li><li><strong>Non-Degradation Validation Requirement:</strong> Sensing integration must not degrade main device electrical performance or introduce a new failure path, or the protective benefit would be undermined by a reliability tradeoff.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Performance}_{\text{power device, with sensing}} = \text{Performance}_{\text{power device, without sensing}} \quad \text{(required, not merely desired)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Silicon Power Semiconductor Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive silicon power semiconductor engineering is reserved for contributors whose MOSFET or IGBT architecture, packaging, or thermal management innovation has been adopted across multiple automotive product generations with demonstrated, sustained reduction in field failure rate or switching loss.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as power device current ratings and switching frequencies scaled toward increasingly demanding automotive traction and actuator applications, not merely whether it solved the specific silicon power device challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Silicon Power Semiconductor Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in field failure rate or switching loss.</li><li><strong>Scaling-Durability Criterion:</strong> Judged on benefit holding up as current ratings and switching frequencies scaled toward demanding traction/actuator applications, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{FieldFailureRate})_p \cdot \text{GenerationsSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Silicon Power MOSFETs and IGBTs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in silicon power mosfets and igbts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cooling Flow Rate (L/min)</span><span class="ctrl-val" id="autosiliconpower_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosiliconpower_l7_c1_val').innerText = this.value + ' %'; updateLab_autosiliconpower_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosiliconpower_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosiliconpower_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosiliconpower_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autosiliconpower_7();">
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
                <div class="ro-label">Traction Inverter Power (kW)</div>
                <div class="ro-val" id="autosiliconpower_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosiliconpower_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosiliconpower_l7_q1">
            <div class="quiz-q-text">Why must combined trench-plus-field-stop IGBT optimization be independently validated rather than assuming each feature's individual qualification guarantees safe combination?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q1', 0)">A) Each feature individually qualified does not guarantee their combination introduces no new electric field distribution or thermal behavior requiring independent verification</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q1', 1)">B) Combining two individually qualified features always automatically produces a safely qualified combined result</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q1', 2)">C) Trench geometry and field-stop layers never interact with each other in any meaningful way</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q1', 3)">D) Interaction effects between combined device features are always negligible and require no separate testing</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l7_q2">
            <div class="quiz-q-text">Why must integrated on-chip temperature and desaturation sensing be validated to confirm it does not degrade the main power device's electrical performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q2', 0)">A) The protective value of integrated sensing would be undermined if achieving it required compromising the primary power device's own reliability or efficiency</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q2', 1)">B) On-chip sensing structures never have any possible interaction with the main power device's performance</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q2', 2)">C) Degrading the main device's performance always improves the effectiveness of integrated sensing</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q2', 3)">D) Sensing integration and main device performance are entirely unrelated engineering concerns</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosiliconpower_l7_q3">
            <div class="quiz-q-text">What distinguishes Silicon Power Semiconductor Distinguished Fellow Honors from solving a single generation's power device challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as current ratings and switching frequencies scaled toward increasingly demanding automotive applications</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single silicon power device challenge once</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q3', 2)">C) Scaling toward demanding traction and actuator applications has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autosiliconpower_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how power device requirements evolve over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autosiliconpower_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Silicon Power MOSFETs and IGBTs Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosipow7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Silicon Power Semiconductors</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SIPOWER-904-L1-00000000-VERIFIED</div>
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
    "autosiliconpower_l1_q1": {
        "correct": 0,
        "exp": "By injecting minority carriers that flood the drift region, the IGBT's bipolar structure dramatically lowers effective drift resistance compared to the majority-carrier-only conduction a pure MOSFET relies on, especially beneficial at higher voltage ratings."
    },
    "autosiliconpower_l1_q2": {
        "correct": 0,
        "exp": "Because the minority carriers responsible for conductivity modulation must be removed before the device can fully turn off, their presence inherently slows turn-off compared to a MOSFET's purely majority-carrier conduction."
    },
    "autosiliconpower_l1_q3": {
        "correct": 0,
        "exp": "At lower voltage, MOSFET's faster switching and simpler gate drive outweigh IGBT's conductivity modulation benefit, while at higher voltage and power, the conductivity modulation benefit becomes more valuable despite the switching speed tradeoff."
    },
    "autosiliconpower_l2_q1": {
        "correct": 0,
        "exp": "By routing current vertically through the full wafer thickness rather than laterally across the surface, this geometry supports higher blocking voltage within a much smaller die footprint than an equivalent lateral structure would require."
    },
    "autosiliconpower_l2_q2": {
        "correct": 0,
        "exp": "Because packing more cells into the same area directly increases total channel width available for conduction, cell pitch becomes a primary lever for reducing specific on-resistance, making it highly consequential to process development."
    },
    "autosiliconpower_l2_q3": {
        "correct": 0,
        "exp": "Because more conductivity modulation means more stored minority charge that must be removed at turn-off, this benefit directly trades against turn-off switching loss, requiring a balanced optimization rather than simple maximization."
    },
    "autosiliconpower_l3_q1": {
        "correct": 0,
        "exp": "Because the same minority carriers that enable conductivity modulation during conduction also produce tail current at turn-off, carrier lifetime must be optimized to balance these opposing effects rather than minimized purely to shorten tail current."
    },
    "autosiliconpower_l3_q2": {
        "correct": 0,
        "exp": "Because extreme thinning significantly increases wafer fragility, specialized handling equipment and modified processing sequences are needed to avoid damage that standard-thickness wafer processing would not risk."
    },
    "autosiliconpower_l3_q3": {
        "correct": 0,
        "exp": "Because thinned wafers are mechanically fragile, even brief localized thermal stress from laser annealing poses a greater warping or cracking risk than the identical thermal exposure would pose on a standard-thickness wafer."
    },
    "autosiliconpower_l4_q1": {
        "correct": 0,
        "exp": "By absorbing a portion of the electric field before it reaches the backside, the field-stop layer shares the voltage-blocking responsibility, allowing the drift region itself to be thinner while the device still meets its overall rated blocking voltage."
    },
    "autosiliconpower_l4_q2": {
        "correct": 0,
        "exp": "Because inductive loads create different voltage and current transient behavior than resistive loads, SOA testing under idealized resistive conditions cannot be assumed to predict the device's actual safe envelope under real motor drive inductive switching."
    },
    "autosiliconpower_l4_q3": {
        "correct": 0,
        "exp": "Because withstand time is steeply sensitive to both fault current and voltage together, qualification must specifically test the worst-case combination rather than assuming results from a less severe fault condition will transfer."
    },
    "autosiliconpower_l5_q1": {
        "correct": 0,
        "exp": "By shorting out the parasitic NPN path with a heavily doped P+ region, the design specifically blocks the lateral current flow that would otherwise trigger the destructive, self-sustaining latchup condition."
    },
    "autosiliconpower_l5_q2": {
        "correct": 0,
        "exp": "Because high current through thin wire bonds concentrates heating and fatigue stress at each individual bond point, a clip's much larger contact area spreads these effects over a far greater surface area, improving reliability."
    },
    "autosiliconpower_l5_q3": {
        "correct": 0,
        "exp": "Because each interface experiences a different degree of thermal expansion mismatch under cycling, they degrade through independent fatigue mechanisms, requiring separate qualification tracking rather than treating them as one combined failure point."
    },
    "autosiliconpower_l6_q1": {
        "correct": 0,
        "exp": "Because lifetime drops steeply as temperature swing magnitude increases, qualifying against a swing magnitude that doesn't match the real application's duty cycle severity could either overestimate or underestimate true field lifetime."
    },
    "autosiliconpower_l6_q2": {
        "correct": 0,
        "exp": "Because unanticipated field conditions can trigger failure mechanisms beyond a device's obvious primary-use stresses, the full applicable AEC-Q101 matrix exists specifically to catch these less-obvious risks that narrower, application-focused testing could miss."
    },
    "autosiliconpower_l6_q3": {
        "correct": 0,
        "exp": "Because real automotive motor drive and solenoid applications can present genuinely unclamped inductive loads during certain fault scenarios, UIS robustness reflects an actual field-relevant requirement rather than an artificially severe laboratory-only stress."
    },
    "autosiliconpower_l7_q1": {
        "correct": 0,
        "exp": "Because combining two features can introduce new field distribution or thermal interactions that neither feature's standalone qualification would reveal, the combination itself requires independent verification before being assumed safe."
    },
    "autosiliconpower_l7_q2": {
        "correct": 0,
        "exp": "Because the entire purpose of adding protective sensing is to improve overall reliability, that benefit would be self-defeating if achieving it meant sacrificing the primary power device's own electrical performance or robustness."
    },
    "autosiliconpower_l7_q3": {
        "correct": 0,
        "exp": "Because automotive power device requirements have scaled toward increasingly demanding traction and actuator applications, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that scaling, not just its original-era performance."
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
        "title": "Silicon Power MOSFETs and IGBTs Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 1."
    },
    "2": {
        "title": "Silicon Power MOSFETs and IGBTs Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 2."
    },
    "3": {
        "title": "Silicon Power MOSFETs and IGBTs Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 3."
    },
    "4": {
        "title": "Silicon Power MOSFETs and IGBTs Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 4."
    },
    "5": {
        "title": "Silicon Power MOSFETs and IGBTs Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 5."
    },
    "6": {
        "title": "Silicon Power MOSFETs and IGBTs AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 6."
    },
    "7": {
        "title": "Silicon Power MOSFETs and IGBTs Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Silicon Power MOSFETs and IGBTs at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautosipow' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SIPOWER-904-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autosiliconpower_1() {

                    var c1 = parseFloat(document.getElementById('autosiliconpower_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autosiliconpower_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosiliconpower_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autosiliconpower_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosiliconpower_2() {

                    var c1 = parseFloat(document.getElementById('autosiliconpower_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autosiliconpower_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosiliconpower_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autosiliconpower_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosiliconpower_3() {

                    var c1 = parseFloat(document.getElementById('autosiliconpower_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autosiliconpower_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosiliconpower_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autosiliconpower_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosiliconpower_4() {

                    var c1 = parseFloat(document.getElementById('autosiliconpower_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autosiliconpower_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosiliconpower_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autosiliconpower_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosiliconpower_5() {

                    var c1 = parseFloat(document.getElementById('autosiliconpower_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autosiliconpower_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosiliconpower_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autosiliconpower_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosiliconpower_6() {

                    var c1 = parseFloat(document.getElementById('autosiliconpower_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autosiliconpower_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosiliconpower_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autosiliconpower_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosiliconpower_7() {

                    var c1 = parseFloat(document.getElementById('autosiliconpower_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autosiliconpower_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosiliconpower_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autosiliconpower_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autosiliconpower_1();
    updateLab_autosiliconpower_2();
    updateLab_autosiliconpower_3();
    updateLab_autosiliconpower_4();
    updateLab_autosiliconpower_5();
    updateLab_autosiliconpower_6();
    updateLab_autosiliconpower_7();
    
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
