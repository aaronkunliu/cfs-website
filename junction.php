<?php
// CFS Junction
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Junction | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Junction: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The foundational atomistic building block of all semiconductor devices: thermal equilibrium, Poisson band bending, built-in potential, Shockley ideal diode equation, junction capacitance, avalanche breakdown, and heterojunction bandgap engineering.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/junction.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Junction | CFS Masterclasses">
    <meta property="og:description" content="The foundational atomistic building block of all semiconductor devices: thermal equilibrium, Poisson band bending, built-in potential, Shockley ideal diode equation, junction capacitance, avalanche breakdown, and heterojunction bandgap engineering.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/junction.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/junction.php" style="color: #76b900; font-weight: 700;">Junction <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> P-N Electrostatics, Band Bending & Recombination Dynamics
    </div>
    <h1>Junction</h1>
    <p>The foundational atomistic building block of all semiconductor devices: thermal equilibrium, Poisson band bending, built-in potential, Shockley ideal diode equation, junction capacitance, avalanche breakdown, and heterojunction bandgap engineering.</p>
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

<!-- LEVEL 1: THE ONE-WAY ELECTRICAL VALVE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The One-Way Electrical Valve</div>
            <div class="level-subtitle">Discover how bringing p-type and n-type silicon together creates an invisible electrical gate that only lets current flow one way.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Atoms with Extra and Missing Electrons</h3>
                <p>Pure silicon crystal is an electrical insulator at cold temperatures. To make it conduct, scientists add tiny pinches of other elements—a process called doping.</p>
                <p>Adding phosphorus adds extra mobile electrons (n-type for negative). Adding boron creates missing electrons called 'holes' (p-type for positive). Holes act like positive bubbles of charge.</p>
                <ul>
                    <li><strong>N-Type (Negative):</strong> Silicon crystal with extra free-swimming conduction electrons.</li><li><strong>P-Type (Positive):</strong> Silicon crystal with empty atomic spots (holes) that attract electrons.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Thermal Equilibrium Neutrality: } n_0 p_0 = n_i^2 \approx 1.0 \times 10^{20}\ \text{cm}^{-6} \text{ (in Silicon at 300K)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>When P Meets N: The Depletion Wall</h3>
                <p>When a p-type block and an n-type block are merged in the same crystal, electrons at the boundary rush across to fill the holes, leaving behind charged atomic ions.</p>
                <p>This creates an invisible middle zone completely emptied of mobile charges: the <strong>Depletion Region</strong>. It acts like an electric fence preventing any further traffic.</p>
                <ul>
                    <li><strong>Fixed Atomic Ions:</strong> Positive donor ions on the n-side; negative acceptor ions on the p-side.</li><li><strong>Built-in Electric Fence:</strong> Creates a natural internal battery voltage of about 0.7 Volts in silicon.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Built-in Potential in Silicon: } V_{bi} \approx 0.7\ \text{V}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Forward and Reverse Bias: One-Way Traffic</h3>
                <p>If you connect an external battery plus-to-P and minus-to-N (<strong>Forward Bias</strong>), you overcome the built-in fence and a roaring river of electrical current surges through.</p>
                <p>If you reverse the battery (<strong>Reverse Bias</strong>), you pull carriers further away, widening the fence so virtually zero current can cross. It is the world's most perfect one-way valve!</p>
                <ul>
                    <li><strong>Forward Bias:</strong> Wall collapses; current flows easily with negligible resistance.</li><li><strong>Reverse Bias:</strong> Wall widens; only a tiny whisper of leakage current passes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{One-Way Diode Action: } I(V > 0.7\text{V}) \gg 0 \quad\text{and}\quad I(V < 0) \approx 0$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Junction Lab 1</div>
            <div class="lab-title">Interactive P-N Valve Flow Simulator</div>
            <div class="lab-subtitle">Dial forward and reverse bias voltage to watch the depletion wall shrink or expand and observe the resulting current flow.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage $V$ (Volts)</span><span class="ctrl-val" id="jnc1_vbias_val">0.6 V</span></div>
                    <input type="range" class="ctrl-slider" id="jnc1_vbias" min="-3.0" max="1.0" step="0.1" value="0.6" oninput="document.getElementById('jnc1_vbias_val').innerText = this.value + ' V'; updateLab_junction_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temperature (°C)</span><span class="ctrl-val" id="jnc1_temp_val">25 °C</span></div>
                    <input type="range" class="ctrl-slider" id="jnc1_temp" min="-40" max="120" step="5" value="25" oninput="document.getElementById('jnc1_temp_val').innerText = this.value + ' °C'; updateLab_junction_1();">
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
                <div class="ro-label">Diode Current</div>
                <div class="ro-val" id="jnc1_current">14.2 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Depletion Wall</div>
                <div class="ro-val" id="jnc1_wall">0.18 µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Junction State</div>
                <div class="ro-val" id="jnc1_state">Forward Conduction</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Knowledge Check: P-N Junction Fundamentals</div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l1_q1">
            <div class="quiz-q-text">1. What creates the 'depletion region' at the metallurgical interface of a P-N junction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q1', 0)">A) Electrons and holes diffuse across the junction and recombine, leaving behind uncompensated charged donor and acceptor ions.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q1', 1)">B) A plastic insulating tape placed between the two silicon blocks.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q1', 2)">C) High air pressure in the cleanroom squeezing the silicon.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q1', 3)">D) Liquid chemical glue used to attach the wires.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l1_q2">
            <div class="quiz-q-text">2. Approximately what built-in threshold voltage must be overcome to turn on a standard silicon P-N diode in forward bias?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q2', 0)">A) About 0.7 Volts.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q2', 1)">B) Exactly 100 Volts.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q2', 2)">C) Zero Volts.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q2', 3)">D) 12,000 Volts.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l1_q3">
            <div class="quiz-q-text">3. What happens to the depletion region thickness when you apply reverse bias (positive battery terminal to N, negative to P)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q3', 0)">A) The depletion wall becomes wider, blocking current flow.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q3', 1)">B) The depletion wall disappears completely.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q3', 2)">C) The silicon melts into liquid.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l1_q3', 3)">D) The diode turns into an electric lightbulb.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Junction Physics Apprentice</h4>
            <p>Conferred for mastering atomic dopants, depletion space-charge formation, and forward/reverse bias one-way conduction.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsjnc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: DIFFUSION, DRIFT & ENERGY BAND BENDING -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Diffusion, Drift & Energy Band Bending</div>
            <div class="level-subtitle">Explore the equilibrium tug-of-war between carrier diffusion and electric drift, Fermi level alignment, and energy band curvature.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Dynamic Balance: Diffusion vs Drift</h3>
                <p>In thermal equilibrium with no external wires connected, zero net current flows through a P-N junction. But microscopic current is roaring in both directions!</p>
                <p>Concentration gradients drive huge diffusion currents: electrons diffuse from N to P, holes from P to N. Meanwhile, the internal electric field pulls them backward via drift. In equilibrium, diffusion and drift exactly cancel out.</p>
                <ul>
                    <li><strong>Fick's Diffusion:</strong> Driven by carrier concentration gradients ($dn/dx$ and $dp/dx$).</li><li><strong>Ohmic Drift:</strong> Driven by the internal electrostatic field: $J_{drift} = q(n\mu_n + p\mu_p)\mathcal{E}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Equilibrium Current Balance: } J_n = q D_n \frac{dn}{dx} + q \mu_n n \mathcal{E} = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Fermi Levels & Energy Band Bending</h3>
                <p>The Fermi level ($E_F$) represents the chemical potential of electrons. In any system in thermodynamic equilibrium, $E_F$ must be a flat, horizontal line throughout the entire device.</p>
                <p>Because $E_F$ is close to the conduction band $E_c$ in n-type and close to the valence band $E_v$ in p-type, the bands must physically bend across the depletion region by an energy equal to $q V_{bi}$.</p>
                <ul>
                    <li><strong>Flat Fermi Level:</strong> $\frac{dE_F}{dx} = 0$ in equilibrium.</li><li><strong>Band Bending Barrier:</strong> Height of the potential hill is $q V_{bi} = (E_c)_{\text{p-side}} - (E_c)_{\text{n-side}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Built-in Potential Formula: } V_{bi} = \frac{k_B T}{q} \ln\left(\frac{N_A N_D}{n_i^2}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Majority vs Minority Carrier Dynamics</h3>
                <p>In the n-region, electrons are <em>majority</em> carriers ($n \approx N_D$), while holes are rare <em>minority</em> carriers ($p \approx n_i^2 / N_D$).</p>
                <p>When forward bias reduces the barrier, majority electrons from the n-side flood into the p-side, where they become minority carriers and diffuse until they recombine with holes.</p>
                <ul>
                    <li><strong>Minority Injection:</strong> Crucial principle enabling both junction diodes and bipolar transistors.</li><li><strong>Diffusion Length $L$:</strong> Average distance a minority carrier travels before recombining: $L = \sqrt{D \tau}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Minority Diffusion Length: } L_n = \sqrt{D_n \tau_n} \quad\text{and}\quad L_p = \sqrt{D_p \tau_p}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Junction Lab 2</div>
            <div class="lab-title">Built-in Potential & Band Bending Calculator</div>
            <div class="lab-subtitle">Enter acceptor doping $N_A$ and donor doping $N_D$ to calculate the built-in potential $V_{bi}$, Fermi level positions, and band curvature.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>P-Side Doping $N_A$ ($10^{16}\text{ cm}^{-3}$)</span><span class="ctrl-val" id="jnc2_na_val">10 ×10¹⁶</span></div>
                    <input type="range" class="ctrl-slider" id="jnc2_na" min="1" max="100" step="5" value="10" oninput="document.getElementById('jnc2_na_val').innerText = this.value + ' ×10¹⁶'; updateLab_junction_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>N-Side Doping $N_D$ ($10^{16}\text{ cm}^{-3}$)</span><span class="ctrl-val" id="jnc2_nd_val">10 ×10¹⁶</span></div>
                    <input type="range" class="ctrl-slider" id="jnc2_nd" min="1" max="100" step="5" value="10" oninput="document.getElementById('jnc2_nd_val').innerText = this.value + ' ×10¹⁶'; updateLab_junction_2();">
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
                <div class="ro-label">Built-in Potential $V_{bi}$</div>
                <div class="ro-val" id="jnc2_vbi">0.814 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">$E_F - E_v$ (P-side)</div>
                <div class="ro-val" id="jnc2_efp">0.168 eV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">$E_c - E_F$ (N-side)</div>
                <div class="ro-val" id="jnc2_efn">0.168 eV</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Knowledge Check: Equilibrium & Band Bending</div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l2_q1">
            <div class="quiz-q-text">1. In thermal equilibrium with no applied voltage, why is the net current through a P-N junction zero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q1', 0)">A) Carrier diffusion current driven by concentration gradients is exactly balanced by electrostatic drift current driven by the built-in electric field.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q1', 1)">B) All electrons inside the crystal are completely frozen solid.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q1', 2)">C) The semiconductor runs out of electrical charge.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q1', 3)">D) The resistance of the crystal is infinitely high.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l2_q2">
            <div class="quiz-q-text">2. What happens to the Fermi level ($E_F$) across a P-N junction in thermodynamic equilibrium?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q2', 0)">A) It remains flat and constant across the entire device.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q2', 1)">B) It has a 90-degree vertical jump at the junction.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q2', 2)">C) It oscillates up and down like a sine wave.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q2', 3)">D) It drops to negative infinity.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l2_q3">
            <div class="quiz-q-text">3. What is the minority carrier diffusion length $L_n$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q3', 0)">A) The average distance an injected minority electron diffuses before recombining ($L_n = \sqrt{D_n \tau_n}$).</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q3', 1)">B) The total length of the silicon wafer in meters.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q3', 2)">C) The thickness of the metal wire connecting the diode.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l2_q3', 3)">D) The diameter of an individual silicon atom.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Certified Junction Electrostatics Specialist</h4>
            <p>Conferred for demonstrated mastery of diffusion-drift equilibrium, Fermi level alignment, and energy band bending physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsjnc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE SHOCKLEY IDEAL DIODE EQUATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Shockley Ideal Diode Equation</div>
            <div class="level-subtitle">Master William Shockley's celebrated equation, reverse saturation current $I_0$, temperature dependence, and dynamic resistance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>William Shockley's 1949 Derivation</h3>
                <p>In 1949, William Shockley derived the fundamental mathematical equation governing carrier transport across a P-N junction under applied bias $V$.</p>
                <p>By applying Boltzmann boundary conditions at the depletion edges ($p(x_n) = p_{n0} e^{qV/k_B T}$), he solved the steady-state diffusion equation to obtain the classic diode law.</p>
                <ul>
                    <li><strong>Ideality Factor $\eta$:</strong> In ideal diffusion, $\eta = 1$. In real diodes with recombination in the depletion zone, $\eta \approx 1.5 - 2.0$.</li><li><strong>Thermal Voltage $V_T$:</strong> $V_T = \frac{k_B T}{q} \approx 25.85\ \text{mV}$ at room temperature ($300\ \text{K}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Shockley Ideal Diode Equation: } I = I_0 \left( \exp\left(\frac{q V}{\eta k_B T}\right) - 1 \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Reverse Saturation Current ($I_0$) Origins</h3>
                <p>The coefficient $I_0$ represents the tiny reverse current that flows when reverse bias sweeps minority carriers across the junction. It depends purely on minority carrier generation within one diffusion length of the depletion edge.</p>
                <p>Because $I_0$ is proportional to $n_i^2 \propto T^3 e^{-E_g / k_B T}$, reverse leakage current doubles roughly every 7 to 10 °C increase in temperature!</p>
                <ul>
                    <li><strong>Material Parameters:</strong> $I_0 = q A \left(\frac{D_p p_{n0}}{L_p} + \frac{D_n n_{p0}}{L_n}\right) = q A n_i^2 \left(\frac{D_p}{L_p N_D} + \frac{D_n}{L_n N_A}\right)$.</li><li><strong>Thermal Sensitivity:</strong> High temperatures dramatically increase reverse leakage in silicon chips.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Reverse Saturation Current: } I_0 = q A n_i^2 \left( \frac{D_p}{L_p N_D} + \frac{D_n}{L_n N_A} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Small-Signal Dynamic Resistance ($r_d$)</h3>
                <p>For small AC signals superimposed on a DC forward bias $I_D$, the junction behaves as a small-signal dynamic resistance $r_d = \left(\frac{dI}{dV}\right)^{-1}$.</p>
                <p>Differentiating the Shockley equation yields $r_d = \frac{\eta V_T}{I_D}$. At a bias of $1\ \text{mA}$, dynamic resistance is an astonishingly low $26\ \Omega$!</p>
                <ul>
                    <li><strong>Small-Signal Rule:</strong> Dynamic resistance is inversely proportional to DC bias current: $r_d \propto 1/I_D$.</li><li><strong>Varactor & RF Attenuator:</strong> Variable DC current directly tunes the AC impedance of the diode.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Dynamic Resistance: } r_d = \frac{dV}{dI} = \frac{\eta k_B T}{q (I_D + I_0)} \approx \frac{\eta V_T}{I_D}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Junction Lab 3</div>
            <div class="lab-title">Shockley Diode IV Curve & Dynamic Resistance Engine</div>
            <div class="lab-subtitle">Calculate forward current $I_D$, reverse saturation current $I_0$, and small-signal dynamic resistance $r_d$ across temperature and ideality factor.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Forward Bias $V$ (V)</span><span class="ctrl-val" id="jnc3_bias_val">0.65 V</span></div>
                    <input type="range" class="ctrl-slider" id="jnc3_bias" min="0.3" max="0.85" step="0.01" value="0.65" oninput="document.getElementById('jnc3_bias_val').innerText = this.value + ' V'; updateLab_junction_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ideality Factor $\eta$</span><span class="ctrl-val" id="jnc3_eta_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="jnc3_eta" min="1.0" max="2.0" step="0.1" value="1.2" oninput="document.getElementById('jnc3_eta_val').innerText = this.value + ''; updateLab_junction_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Temperature $T$ (K)</span><span class="ctrl-val" id="jnc3_temp_val">300 K</span></div>
                    <input type="range" class="ctrl-slider" id="jnc3_temp" min="250" max="400" step="10" value="300" oninput="document.getElementById('jnc3_temp_val').innerText = this.value + ' K'; updateLab_junction_3();">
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
                <div class="ro-label">Forward Current $I_D$</div>
                <div class="ro-val" id="jnc3_id">1.85 mA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamic Resistance $r_d$</div>
                <div class="ro-val" id="jnc3_rd">16.8 Ω</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Leakage $I_0$</div>
                <div class="ro-val" id="jnc3_i0">1.42 pA</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Knowledge Check: Shockley Diode Law</div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l3_q1">
            <div class="quiz-q-text">1. What is the value of thermal voltage $V_T = k_B T / q$ at standard room temperature ($300\text{ K}$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q1', 0)">A) Approximately $25.85\ \text{mV}$ (roughly $26\ \text{mV}$).</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q1', 1)">B) Exactly $5.0\ \text{Volts}$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q1', 2)">C) $1.0\ \text{Volt}$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q1', 3)">D) $0.001\ \mu\text{V}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l3_q2">
            <div class="quiz-q-text">2. If a diode carries a forward DC bias current of $I_D = 2.6\ \text{mA}$ with ideality factor $\eta = 1$, what is its AC dynamic resistance $r_d$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q2', 0)">A) Approximately $10\ \Omega$ ($r_d \approx 26\text{ mV} / 2.6\text{ mA}$).</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q2', 1)">B) $1,000,000\ \Omega$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q2', 2)">C) $0.01\ \Omega$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q2', 3)">D) Zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l3_q3">
            <div class="quiz-q-text">3. Why does the reverse saturation current $I_0$ increase so rapidly with temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q3', 0)">A) Because intrinsic carrier concentration squared ($n_i^2$) scales exponentially with bandgap and temperature ($n_i^2 \propto T^3 e^{-E_g/k_B T}$).</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q3', 1)">B) Because copper wires melt at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q3', 2)">C) Because electrons expand in physical size when heated.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l3_q3', 3)">D) Because voltage becomes negative.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Shockley Diode Equations Specialist</h4>
            <p>Conferred for mastery of the Shockley diode equation, reverse saturation current physics, and small-signal dynamic resistance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsjnc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: POISSON ELECTROSTATICS & DEPLETION CAPACITANCE -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate BS</div>
            <div class="level-title">Poisson Electrostatics & Depletion Capacitance</div>
            <div class="level-subtitle">Solve Poisson's equation analytically under the depletion approximation, derive depletion width $W_{dep}$, and calculate junction capacitance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Solving Poisson's 1D Equation</h3>
                <p>Inside the depletion region, mobile carrier concentrations are negligible compared to ionized dopants. Poisson's equation reduces to piecewise constant charge densities.</p>
                <p>Integrating $\frac{d^2\psi}{dx^2} = -\frac{
ho(x)}{\epsilon_s}$ twice with boundary conditions of zero electric field at the depletion edges yields triangular electric field profiles and parabolic potential distributions.</p>
                <ul>
                    <li><strong>Peak Electric Field:</strong> Occurs exactly at the metallurgical junction ($x=0$): $\mathcal{E}_{max} = \frac{2(V_{bi}-V)}{W}$.</li><li><strong>Charge Neutrality:</strong> $q N_A x_p = q N_D x_n$ (depletion penetrates deeper into the lightly doped side).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Peak Electric Field: } \mathcal{E}_{max} = \sqrt{\frac{2 q (V_{bi}-V)}{\epsilon_s} \left(\frac{N_A N_D}{N_A + N_D}\right)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Depletion Width Formula</h3>
                <p>Summing the depletion penetration depths $x_n$ and $x_p$ yields the total depletion width $W = x_n + x_p$.</p>
                <p>Under reverse bias ($V &lt; 0$), $(V_{bi} - V)$ increases, causing the depletion region to widen proportionally to the square root of reverse voltage.</p>
                <ul>
                    <li><strong>Asymmetric One-Sided Junction ($p^+ - n$):</strong> When $N_A \gg N_D$, $W \approx x_n = \sqrt{\frac{2\epsilon_s (V_{bi}-V)}{q N_D}}$.</li><li><strong>Voltage Dependency:</strong> $W(V) \propto \sqrt{V_{bi} - V}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Total Depletion Width: } W = \sqrt{\frac{2 \epsilon_s}{q} \left(\frac{N_A + N_D}{N_A N_D}\right) (V_{bi} - V)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Depletion & Diffusion Capacitances</h3>
                <p>A reverse-biased P-N junction stores dipole charge across the depletion layer, behaving as a voltage-dependent capacitor: $C_j = \left|\frac{dQ}{dV}\right| = \frac{\epsilon_s A}{W}$.</p>
                <p>Under forward bias, a second capacitance dominates: <strong>Diffusion Capacitance</strong> ($C_{diff}$), representing stored minority carrier charge in the neutral regions.</p>
                <ul>
                    <li><strong>Depletion Capacitance:</strong> $C_j = \frac{C_{j0}}{\sqrt{1 - V/V_{bi}}}$ (basis of RF varactor tuning diodes).</li><li><strong>Diffusion Capacitance:</strong> $C_{diff} = \frac{q I_D \tau_{tr}}{k_B T}$ (proportional to forward current $I_D$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Capacitance Decomposition: } C_{total} = C_j(V) + C_{diff}(I_D) = \frac{\epsilon_s A}{W(V)} + \frac{q I_D \tau}{k_B T}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Junction Lab 4</div>
            <div class="lab-title">Poisson Depletion Solver & Varactor $C-V$ Profiler</div>
            <div class="lab-subtitle">Calculate depletion width $W$, peak electric field $\mathcal{E}_{max}$, and junction capacitance $C_j$ across bias voltage.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reverse Bias $-V_R$ (V)</span><span class="ctrl-val" id="jnc4_v_val">-3.0 V</span></div>
                    <input type="range" class="ctrl-slider" id="jnc4_v" min="-10.0" max="0.5" step="0.25" value="-3.0" oninput="document.getElementById('jnc4_v_val').innerText = this.value + ' V'; updateLab_junction_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substrate Doping $N_D$ ($10^{16}\text{ cm}^{-3}$)</span><span class="ctrl-val" id="jnc4_nd_val">5 ×10¹⁶</span></div>
                    <input type="range" class="ctrl-slider" id="jnc4_nd" min="1" max="50" step="1" value="5" oninput="document.getElementById('jnc4_nd_val').innerText = this.value + ' ×10¹⁶'; updateLab_junction_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Area $A$ ($10^{-4}\text{ cm}^2$)</span><span class="ctrl-val" id="jnc4_area_val">5 ×10⁻⁴</span></div>
                    <input type="range" class="ctrl-slider" id="jnc4_area" min="1" max="20" step="1" value="5" oninput="document.getElementById('jnc4_area_val').innerText = this.value + ' ×10⁻⁴'; updateLab_junction_4();">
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
                <div class="ro-label">Depletion Width $W$</div>
                <div class="ro-val" id="jnc4_w">0.98 µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Field $\mathcal{E}_{max}$</div>
                <div class="ro-val" id="jnc4_emax">77.5 kV/cm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Capacitance $C_j$</div>
                <div class="ro-val" id="jnc4_cj">5.32 pF</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Knowledge Check: Poisson Electrostatics & Capacitance</div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l4_q1">
            <div class="quiz-q-text">1. In an asymmetric one-sided junction where the p-side is heavily doped ($p^+ - n$, with $N_A \gg N_D$), where does the depletion region primarily extend?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q1', 0)">A) Almost entirely into the lightly doped n-side.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q1', 1)">B) Almost entirely into the heavily doped p-side.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q1', 2)">C) Equally into both sides.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q1', 3)">D) It vanishes completely.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l4_q2">
            <div class="quiz-q-text">2. How does the depletion capacitance $C_j$ scale with applied reverse voltage $V_R$ in a step junction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q2', 0)">A) Inversely with the square root of reverse voltage: $C_j \propto (V_{bi} + V_R)^{-1/2}$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q2', 1)">B) Linearly with reverse voltage ($C_j \propto V_R$).</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q2', 2)">C) Quadratically ($C_j \propto V_R^2$).</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q2', 3)">D) Capacitance is invariant to voltage.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l4_q3">
            <div class="quiz-q-text">3. What is the physical origin of Diffusion Capacitance ($C_{diff}$) in a forward-biased diode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q3', 0)">A) Stored excess minority carriers diffusing in the neutral regions that must be removed when switching off.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q3', 1)">B) Copper lead wire inductance.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q3', 2)">C) Mechanical vibration of the silicon package.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l4_q3', 3)">D) Dielectric breakdown of the outer resin.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Junction Physics</h4>
            <p>Conferred for undergraduate mastery of Poisson electrostatics, depletion width derivations, and voltage-dependent capacitance modeling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsjnc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: JUNCTION BREAKDOWN & RECOMBINATION PHYSICS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate MS</div>
            <div class="level-title">Junction Breakdown & Recombination Physics</div>
            <div class="level-subtitle">Examine quantum Zener tunneling, avalanche impact ionization, Shockley-Read-Hall (SRH) recombination, and Auger limits.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Avalanche Breakdown & Impact Ionization</h3>
                <p>When reverse voltage exceeds a critical threshold, the electric field in the depletion region reaches hundreds of kilovolts per centimeter ($\mathcal{E} &gt; 3 \times 10^5\ \text{V/cm}$).</p>
                <p>Carriers gain sufficient kinetic energy between collisions to knock valence electrons into the conduction band, creating new electron-hole pairs in a cascading <strong>Avalanche Multiplication</strong> process.</p>
                <ul>
                    <li><strong>Ionization Coefficients $\alpha_n, \alpha_p$:</strong> Number of electron-hole pairs generated per unit centimeter of carrier travel.</li><li><strong>Breakdown Criterion:</strong> $\int_0^W \alpha_n \exp\left[-\int_0^x (\alpha_n - \alpha_p) dx'\right] dx = 1$ (multiplication factor $M \to \infty$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Empirical Avalanche Breakdown Voltage: } V_{BR} \approx 60 \left(\frac{E_g}{1.1\ \text{eV}}\right)^{3/2} \left(\frac{N_D}{10^{16}\ \text{cm}^{-3}}\right)^{-3/4}\ \text{Volts}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Zener Quantum Tunneling Breakdown</h3>
                <p>In heavily doped junctions ($N_A, N_D &gt; 10^{18}\ \text{cm}^{-3}$), the depletion width becomes ultra-thin ($W &lt; 10\ \text{nm}$).</p>
                <p>The conduction and valence bands overlap in space, allowing electrons to quantum-tunnel directly from the valence band of the p-side into the conduction band of the n-side without any collision. This is <strong>Zener Breakdown</strong>.</p>
                <ul>
                    <li><strong>Voltage Separation:</strong> Zener occurs below $5\text{V}$ (negative temperature coefficient). Avalanche occurs above $6\text{V}$ (positive temperature coefficient).</li><li><strong>Zero-Tempco Diodes:</strong> Zener diodes rated near $5.6\text{V}$ balance both mechanisms, achieving near-zero temperature drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Wentzel-Kramers-Brillouin (WKB) Tunneling: } T_t \approx \exp\left( -\frac{4 \sqrt{2 m^*} E_g^{3/2}}{3 q \hbar \mathcal{E}} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Shockley-Read-Hall (SRH) Recombination in the Depletion Zone</h3>
                <p>At low forward bias ($V &lt; 0.4\text{V}$), carrier recombination within the depletion region through mid-gap defect states (deep levels) dominates over neutral bulk diffusion.</p>
                <p>This explains why real diodes exhibit an ideality factor $\eta \approx 2$ at microamp currents, transitioning to $\eta \approx 1$ at milliamp currents where ideal diffusion dominates.</p>
                <ul>
                    <li><strong>Recombination Rate $U_{SRH}$:</strong> Peaks when energy level is near mid-gap: $E_t \approx E_i$.</li><li><strong>Depletion Recombination Current:</strong> $I_{rec} = q \frac{n_i W}{2 \tau_0} e^{qV / (2 k_B T)}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{SRH Recombination Rate: } U_{SRH} = \frac{p n - n_i^2}{\tau_p (n + n_1) + \tau_n (p + p_1)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Junction Lab 5</div>
            <div class="lab-title">Zener vs Avalanche Breakdown Discriminator</div>
            <div class="lab-subtitle">Analyze breakdown voltage $V_{BR}$, temperature coefficient, and tunneling probability across dopant concentrations $N_A, N_D$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Doping ($10^{17}\text{ cm}^{-3}$)</span><span class="ctrl-val" id="jnc5_doping_val">2.0 ×10¹⁷</span></div>
                    <input type="range" class="ctrl-slider" id="jnc5_doping" min="0.1" max="50.0" step="0.5" value="2.0" oninput="document.getElementById('jnc5_doping_val').innerText = this.value + ' ×10¹⁷'; updateLab_junction_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Temperature (°C)</span><span class="ctrl-val" id="jnc5_temp_val">25 °C</span></div>
                    <input type="range" class="ctrl-slider" id="jnc5_temp" min="-50" max="150" step="10" value="25" oninput="document.getElementById('jnc5_temp_val').innerText = this.value + ' °C'; updateLab_junction_5();">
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
                <div class="ro-label">Breakdown Voltage $V_{BR}$</div>
                <div class="ro-val" id="jnc5_vbr">16.4 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dominant Mechanism</div>
                <div class="ro-val" id="jnc5_mech">Avalanche Multiplication</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Temp Coefficient</div>
                <div class="ro-val" id="jnc5_tempco">+14.2 mV/°C</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Knowledge Check: Breakdown & SRH Dynamics</div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l5_q1">
            <div class="quiz-q-text">1. How do you experimentally distinguish between Zener tunneling breakdown and Avalanche multiplication breakdown using temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q1', 0)">A) Zener breakdown has a negative temperature coefficient (voltage drops as temperature rises), while Avalanche has a positive temperature coefficient.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q1', 1)">B) Zener breakdown only works in ice water.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q1', 2)">C) Avalanche diodes turn blue when heated.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q1', 3)">D) There is no difference; both are identical.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l5_q2">
            <div class="quiz-q-text">2. Why does a diode's current-voltage slope show an ideality factor $\eta \approx 2$ at very low forward voltages ($&lt; 0.3\text{V}$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q2', 0)">A) Shockley-Read-Hall (SRH) recombination through mid-gap trap states inside the depletion region dominates over neutral bulk diffusion.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q2', 1)">B) The diode wires have 2 ohms of resistance.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q2', 2)">C) Quantum tunneling occurs in forward bias.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q2', 3)">D) Two electrons combine into a single photon.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l5_q3">
            <div class="quiz-q-text">3. At what breakdown voltage does a standard Zener diode exhibit near-zero temperature coefficient?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q3', 0)">A) Approximately $5.6\ \text{Volts}$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q3', 1)">B) $120\ \text{Volts}$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q3', 2)">C) $0.7\ \text{Volts}$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l5_q3', 3)">D) $1.1\ \text{Volts}$.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Junction Breakdown & Recombination</h4>
            <p>Conferred for graduate mastery of avalanche impact ionization, Zener band-to-band tunneling, and Shockley-Read-Hall recombination kinetics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsjnc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HETEROJUNCTIONS & BANDGAP ENGINEERING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral PhD</div>
            <div class="level-title">Heterojunctions & Bandgap Engineering</div>
            <div class="level-subtitle">Analyze semiconductor heterojunctions, Anderson's electron affinity rule, 2D electron gases (2DEG), and quantum well band offsets.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Anderson's Rule & Band Discontinuities</h3>
                <p>When two different semiconductor crystals are joined epitaxially (such as GaAs/AlGaAs or Si/SiGe), differences in electron affinity $\chi$ and bandgap $E_g$ create sharp steps in the conduction and valence band edges.</p>
                <p>According to Anderson's electron affinity rule, the conduction band discontinuity equals the difference in electron affinities: $\Delta E_c = \chi_1 - \chi_2$. The valence band discontinuity absorbs the remainder: $\Delta E_v = \Delta E_g - \Delta E_c$.</p>
                <ul>
                    <li><strong>Conduction Band Offset:</strong> $\Delta E_c = \chi_A - \chi_B$.</li><li><strong>Valence Band Offset:</strong> $\Delta E_v = \Delta E_g - \Delta E_c$ (often modified by interface dipoles).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Anderson's Band Offset Rule: } \Delta E_c = \chi_1 - \chi_2 \quad\text{and}\quad \Delta E_v = (E_{g1} - E_{g2}) - \Delta E_c$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Modulation Doping & The 2D Electron Gas (2DEG)</h3>
                <p>In a classic P-N junction, high carrier density requires high dopant concentration, which introduces ionized impurity scattering that severely degrades electron mobility.</p>
                <p>Horst Störmer and Ray Dingle invented <strong>Modulation Doping</strong>: dopants are placed exclusively in a wide-bandgap layer (AlGaAs), while electrons spill over into an undoped narrow-bandgap channel (GaAs), forming a triangular quantum well with mobility exceeding $10^6\ \text{cm}^2/\text{V}\cdot\text{s}$!</p>
                <ul>
                    <li><strong>Separation of Carriers:</strong> Mobile electrons are spatially separated from parent donor ions by an undoped spacer layer.</li><li><strong>Fractional Quantum Hall Effect:</strong> This clean 2DEG earned Störmer, Tsui, and Laughlin the 1998 Nobel Prize in Physics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{2DEG Sheet Carrier Density: } n_s = \frac{\epsilon}{q d} \left( V_g - V_{off} \right) \approx 10^{11} \text{ to } 10^{12}\ \text{cm}^{-2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Graded Heterojunctions & Quasi-Electric Fields</h3>
                <p>Herbert Kroemer (2000 Nobel Laureate) proved that by spatially grading the alloy composition $x(z)$ of a semiconductor (such as $\text{Si}_{1-x}\text{Ge}_x$), one creates asymmetric effective forces on electrons and holes independently.</p>
                <p>The spatial gradient of the band edge creates a <em>quasi-electric field</em> $\mathcal{E}^* = -\frac{1}{q}\frac{dE_c}{dx}$ that accelerates electrons across a base region without applying any external voltage!</p>
                <ul>
                    <li><strong>Independent Carrier Forces:</strong> $\mathcal{E}_n^* 
e \mathcal{E}_p^*$ (impossible in homojunction silicon!).</li><li><strong>Terahertz Transistors:</strong> Powers modern SiGe Heterojunction Bipolar Transistors (HBTs) exceeding 500 GHz.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Quasi-Electric Drift Field: } \mathcal{E}_n^* = -\frac{1}{q} \frac{d E_c}{dx} = -\frac{1}{q} \left( \frac{d E_v}{dx} + \frac{d E_g}{dx} \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Junction Lab 6</div>
            <div class="lab-title">Heterojunction Band Offset & 2DEG Density Solver</div>
            <div class="lab-subtitle">Simulate AlGaAs/GaAs and Si/SiGe heterojunctions, calculating $\Delta E_c$, $\Delta E_v$, 2DEG sheet density $n_s$, and quasi-electric field.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Alloy Fraction $x$ (% Ge or Al)</span><span class="ctrl-val" id="jnc6_alloy_val">25%</span></div>
                    <input type="range" class="ctrl-slider" id="jnc6_alloy" min="5" max="40" step="5" value="25" oninput="document.getElementById('jnc6_alloy_val').innerText = this.value + '%'; updateLab_junction_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Undoped Spacer Thickness $d_{sp}$ (nm)</span><span class="ctrl-val" id="jnc6_spacer_val">5 nm</span></div>
                    <input type="range" class="ctrl-slider" id="jnc6_spacer" min="2" max="20" step="1" value="5" oninput="document.getElementById('jnc6_spacer_val').innerText = this.value + ' nm'; updateLab_junction_6();">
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
                <div class="ro-label">Conduction Offset $\Delta E_c$</div>
                <div class="ro-val" id="jnc6_dec">187 meV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Valence Offset $\Delta E_v$</div>
                <div class="ro-val" id="jnc6_dev">125 meV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">2DEG Density $n_s$</div>
                <div class="ro-val" id="jnc6_ns">6.8 × 10¹¹ cm⁻²</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Knowledge Check: Heterojunctions & 2DEG</div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l6_q1">
            <div class="quiz-q-text">1. What is the fundamental mechanism behind modulation doping that allows 2D electron gas (2DEG) mobilities to exceed 1,000,000 cm²/V·s?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q1', 0)">A) Spatial separation of mobile conduction electrons from their parent ionized donor atoms via an undoped spacer layer, suppressing Coulomb scattering.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q1', 1)">B) Removing all electrons from the semiconductor entirely.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q1', 2)">C) Freezing the chip to absolute zero kelvin.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q1', 3)">D) Replacing silicon with plastic fibers.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l6_q2">
            <div class="quiz-q-text">2. According to Anderson's rule, what determines the conduction band discontinuity $\Delta E_c$ at an ideal heterojunction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q2', 0)">A) The difference in electron affinities between the two semiconductor materials: $\Delta E_c = \chi_1 - \chi_2$.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q2', 1)">B) The atomic weight of the heavier material.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q2', 2)">C) The thickness of the substrate wafer.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q2', 3)">D) The color of the laser used in photolithography.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l6_q3">
            <div class="quiz-q-text">3. What is a 'quasi-electric field' created by bandgap grading in a heterojunction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q3', 0)">A) An effective drift force that acts on electrons independently of holes due to the spatial gradient of the conduction band edge ($dE_c/dx$).</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q3', 1)">B) A magnetic field produced by rotating the crystal.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q3', 2)">C) Static electricity generated by walking across a carpet.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l6_q3', 3)">D) An electric field that only exists in computer software simulations.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Semiconductor Heterojunctions</h4>
            <p>Conferred for doctoral mastery of heterojunction band offset physics, modulation-doped 2DEG mechanics, and bandgap engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsjnc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-10NM ULTRA-SHALLOW & 2D VAN DER WAALS JUNCTIONS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Sub-10nm Ultra-Shallow & 2D van der Waals Junctions</div>
            <div class="level-subtitle">Examine sub-10nm ultra-shallow junction depth ($X_j$), millisecond laser spike annealing, 2D monolayer p-n junctions, and Tunnel FETs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Ultra-Shallow Junction Scaling Crisis</h3>
                <p>In sub-3nm GAA nanosheet transistors, source and drain junctions must be fabricated with junction depths under 8 nanometers ($X_j &lt; 8\ \text{nm}$) and abruptness steeper than $1.5\ \text{nm/decade}$.</p>
                <p>Standard furnace diffusion causes thermal dopant spreading that shorts out the sub-15nm channel. Foundries deploy Millisecond Laser Spike Annealing (LSA) and Flash Annealing to activate dopants above $1200^\circ\text{C}$ in microseconds without diffusion.</p>
                <ul>
                    <li><strong>Cluster Ion Implantation:</strong> Decaborane ($\text{B}_{10}\text{H}_{14}$) and carborane ions implanted at sub-keV energies.</li><li><strong>Transient Enhanced Diffusion (TED):</strong> Point defect engineering using carbon co-implants to trap interstitial silicon atoms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Diffusion Length Limit: } \sqrt{D t} < 1.0\ \text{nm} \implies t_{\text{anneal}} < 1\ \text{millisecond}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>2D van der Waals Heterojunctions ($\text{MoS}_2 / \text{WSe}_2$)</h3>
                <p>Traditional 3D semiconductors require rigorous atomic lattice matching; otherwise, interface misfit dislocations create catastrophic recombination traps.</p>
                <p>Two-dimensional Transition Metal Dichalcogenides (TMDs) bond via weak van der Waals forces. Pristine p-n junctions can be stacked between monolayer n-type $\text{MoS}_2$ and p-type $\text{WSe}_2$ with zero dangling bonds.</p>
                <ul>
                    <li><strong>Zero Dangling Bonds:</strong> Atomic smoothness eliminating surface recombination velocity.</li><li><strong>Atomically Thin:</strong> Total junction thickness is only two atomic layers ($\approx 1.3\ \text{nm}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{van der Waals Interface: } \text{Interface Defect Density } D_{it} < 10^{10}\ \text{cm}^{-2}\text{eV}^{-1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Tunneling Field-Effect Transistors (TFETs)</h3>
                <p>Standard P-N junctions rely on thermal thermionic emission over a barrier, imposing the fundamental thermodynamic 'Boltzmann Tyranny' of $60\ \text{mV/decade}$ subthreshold swing at room temperature.</p>
                <p>Tunneling FETs utilize Band-to-Band Tunneling (BTBT) across a reverse-biased staggered or broken-gap heterojunction, filtering out high-energy thermal tails and enabling steep sub-60 mV/dec switching.</p>
                <ul>
                    <li><strong>Beating 60 mV/dec:</strong> Enables aggressive supply voltage scaling down to $V_{DD} &lt; 0.3\ \text{V}$.</li><li><strong>Type-III Broken Gap:</strong> InAs/GaSb heterojunctions align the InAs conduction band below the GaSb valence band for ballistic tunneling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Sub-60 mV/dec TFET Limit: } S = \ln(10) \left( \frac{d \ln I_D}{d V_{GS}} \right)^{-1} < 60\ \text{mV/dec at 300K}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Junction Lab 7</div>
            <div class="lab-title">Ultra-Shallow Junction & TFET Band-to-Band Tunneling Lab</div>
            <div class="lab-subtitle">Model junction depth $X_j$, sheet resistance $R_s$, and band-to-band tunneling (BTBT) current across broken-gap heterojunction alignments.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Depth $X_j$ (nm)</span><span class="ctrl-val" id="jnc7_xj_val">8 nm</span></div>
                    <input type="range" class="ctrl-slider" id="jnc7_xj" min="3" max="25" step="1" value="8" oninput="document.getElementById('jnc7_xj_val').innerText = this.value + ' nm'; updateLab_junction_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Tunneling Bias $V_{DS}$ (V)</span><span class="ctrl-val" id="jnc7_vds_val">0.4 V</span></div>
                    <input type="range" class="ctrl-slider" id="jnc7_vds" min="0.1" max="0.8" step="0.05" value="0.4" oninput="document.getElementById('jnc7_vds_val').innerText = this.value + ' V'; updateLab_junction_7();">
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
                <div class="ro-label">Sheet Resistance $R_s$</div>
                <div class="ro-val" id="jnc7_rs">425 Ω/sq</div>
            </div>            <div class="readout-item">
                <div class="ro-label">BTBT Current Density</div>
                <div class="ro-val" id="jnc7_btbt">18.4 µA/µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Subthreshold Swing $S$</div>
                <div class="ro-val" id="jnc7_swing">42 mV/dec</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Knowledge Check: Sub-10nm & 2D Junction Fellow Mastery</div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l7_q1">
            <div class="quiz-q-text">1. How do Tunneling Field-Effect Transistors (TFETs) achieve subthreshold swings steeper than the fundamental 60 mV/decade Boltzmann limit at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q1', 0)">A) By replacing thermionic thermal barrier emission with Band-to-Band Tunneling (BTBT) through a staggered or broken-gap heterojunction, cutting off high-energy thermal electron tails.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q1', 1)">B) By lowering the cleanroom room temperature to absolute zero.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q1', 2)">C) By running current backwards through a copper coil.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q1', 3)">D) By coating the silicon with thick rubber.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l7_q2">
            <div class="quiz-q-text">2. Why are 2D Transition Metal Dichalcogenide (TMD) van der Waals heterojunctions ($\text{MoS}_2 / \text{WSe}_2$) free from misfit dislocation defects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q2', 0)">A) They bond via weak interlayer van der Waals forces without dangling bonds, eliminating lattice-matching constraints.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q2', 1)">B) They are made of diamond.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q2', 2)">C) They have no electrons.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q2', 3)">D) They are grown inside high-temperature blast furnaces.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-jnc_l7_q3">
            <div class="quiz-q-text">3. What thermal annealing technique is used in sub-3nm logic nodes to activate dopants at $&gt;1200^\circ\text{C}$ while keeping junction depth $X_j &lt; 8\text{ nm}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q3', 0)">A) Millisecond Laser Spike Annealing (LSA) and flash lamp annealing.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q3', 1)">B) 10-hour furnace tube baking.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q3', 2)">C) Ultrasonic sound waves.</button>                <button class="quiz-option" onclick="checkQuiz('jnc_l7_q3', 3)">D) Boiling water immersion.</button>
            </div>
            <div class="quiz-explanation" id="exp-jnc_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Semiconductor Junction Physics Fellow</h4>
            <p>Conferred for lifetime mastery of semiconductor junction physics across 7 tiers: from P-N depletion electrostatics to quantum heterojunctions, 2D van der Waals interfaces, and sub-60 mV/dec steep-slope switching.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsjnc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Semiconductor Junction Physics Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-JNC-L1-00000000-VERIFIED</div>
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
    "jnc_l1_q1": {
        "correct": 0,
        "exp": "Correct! Mobile carriers diffuse and recombine across the interface, uncovering fixed positively charged donor ions and negatively charged acceptor ions."
    },
    "jnc_l1_q2": {
        "correct": 0,
        "exp": "Correct! In silicon at room temperature, the built-in potential barrier $V_{bi}$ is approximately 0.65 to 0.75 Volts."
    },
    "jnc_l1_q3": {
        "correct": 0,
        "exp": "Correct! Reverse bias pulls electrons and holes away from the junction, widening the depletion region and preventing majority carrier conduction."
    },
    "jnc_l2_q1": {
        "correct": 0,
        "exp": "Correct! Detailed balance requires that for both electrons and holes, the diffusion current exactly cancels the drift current ($J_{drift} + J_{diff} = 0$)."
    },
    "jnc_l2_q2": {
        "correct": 0,
        "exp": "Correct! Thermodynamic equilibrium requires a uniform electrochemical potential, meaning the Fermi level is perfectly flat throughout the system."
    },
    "jnc_l2_q3": {
        "correct": 0,
        "exp": "Correct! The minority carrier diffusion length $L = \\sqrt{D \\tau}$ characterizes the exponential spatial decay of injected minority carriers due to recombination."
    },
    "jnc_l3_q1": {
        "correct": 0,
        "exp": "Correct! $k_B T / q = (1.38 \\times 10^{-23} \\times 300) / (1.602 \\times 10^{-19}) \\approx 0.02585\\ \\text{V} = 25.85\\ \\text{mV}$."
    },
    "jnc_l3_q2": {
        "correct": 0,
        "exp": "Correct! $r_d = \\eta V_T / I_D \\approx 26\\text{ mV} / 2.6\\text{ mA} = 10\\ \\Omega$."
    },
    "jnc_l3_q3": {
        "correct": 0,
        "exp": "Correct! Thermal generation of electron-hole pairs scales with $n_i^2$, causing reverse leakage to roughly double every 7\u201310 \u00b0C."
    },
    "jnc_l4_q1": {
        "correct": 0,
        "exp": "Correct! Charge neutrality $N_A x_p = N_D x_n$ requires that when $N_A \\gg N_D$, $x_n \\gg x_p$, so the depletion region penetrates deeply into the lightly doped side."
    },
    "jnc_l4_q2": {
        "correct": 0,
        "exp": "Correct! Because $W \\propto \\sqrt{V_{bi} + V_R}$ and $C_j = \\epsilon_s A / W$, junction capacitance drops as $1 / \\sqrt{V_{bi} + V_R}$."
    },
    "jnc_l4_q3": {
        "correct": 0,
        "exp": "Correct! Diffusion capacitance represents the rearrangement of injected minority carrier charge profiles stored in the neutral bulk regions under forward bias."
    },
    "jnc_l5_q1": {
        "correct": 0,
        "exp": "Correct! Higher temperatures increase lattice phonon scattering, reducing carrier mean free path and increasing Avalanche breakdown voltage (positive tempco). Meanwhile, bandgap narrows with temperature, increasing Zener tunneling (negative tempco)."
    },
    "jnc_l5_q2": {
        "correct": 0,
        "exp": "Correct! In the depletion region where $n \\approx p \\approx n_i e^{qV/2k_B T}$, SRH recombination current scales as $e^{qV/2k_B T}$, giving an ideality factor $\\eta \\approx 2$."
    },
    "jnc_l5_q3": {
        "correct": 0,
        "exp": "Correct! Near 5.6V, the positive temperature coefficient of avalanche multiplication exactly cancels the negative temperature coefficient of Zener tunneling."
    },
    "jnc_l6_q1": {
        "correct": 0,
        "exp": "Correct! Modulation doping confines electrons in an undoped channel while donor ions remain trapped across a spacer layer, virtually eliminating ionized impurity scattering."
    },
    "jnc_l6_q2": {
        "correct": 0,
        "exp": "Correct! Anderson's rule dictates that $\\Delta E_c = \\chi_1 - \\chi_2$, matching vacuum levels across the hetero-interface."
    },
    "jnc_l6_q3": {
        "correct": 0,
        "exp": "Correct! Spatial grading of alloy composition tilts band edges, creating internal quasi-fields that accelerate electrons without requiring net electrostatic charge."
    },
    "jnc_l7_q1": {
        "correct": 0,
        "exp": "Correct! BTBT acts as an energy filter, allowing cold electrons to tunnel directly across the bandgap window and bypassing the $k_B T/q$ thermionic thermal tail."
    },
    "jnc_l7_q2": {
        "correct": 0,
        "exp": "Correct! van der Waals layered crystals terminate with pristine, fully saturated chemical bonds, allowing disparate crystal structures to be stacked with atom-clean interfaces."
    },
    "jnc_l7_q3": {
        "correct": 0,
        "exp": "Correct! Laser spike annealing delivers localized sub-millisecond thermal pulses, fully activating dopants while suppressing Transient Enhanced Diffusion (TED)."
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
        "title": "Junior Junction Physics Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering atomic dopants, depletion space-charge formation, and forward/reverse bias one-way conduction."
    },
    "2": {
        "title": "Certified Junction Electrostatics Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrated mastery of diffusion-drift equilibrium, Fermi level alignment, and energy band bending physics."
    },
    "3": {
        "title": "Shockley Diode Equations Specialist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastery of the Shockley diode equation, reverse saturation current physics, and small-signal dynamic resistance."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Junction Physics",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for undergraduate mastery of Poisson electrostatics, depletion width derivations, and voltage-dependent capacitance modeling."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Junction Breakdown & Recombination",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for graduate mastery of avalanche impact ionization, Zener band-to-band tunneling, and Shockley-Read-Hall recombination kinetics."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Semiconductor Heterojunctions",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for doctoral mastery of heterojunction band offset physics, modulation-doped 2DEG mechanics, and bandgap engineering."
    },
    "7": {
        "title": "Distinguished Semiconductor Junction Physics Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery of semiconductor junction physics across 7 tiers: from P-N depletion electrostatics to quantum heterojunctions, 2D van der Waals interfaces, and sub-60 mV/dec steep-slope switching."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsjnc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-JNC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_junction_1() {

                    var v = parseFloat(document.getElementById('jnc1_vbias').value);
                    var t = parseFloat(document.getElementById('jnc1_temp').value) + 273.15;
                    var vt = 8.617e-5 * t; // eV
                    var I0 = 1e-12 * Math.pow(t / 300, 3);
                    var current = 0;
                    var state = "Equilibrium (Zero Bias)";
                    var wall = 0.5; // um
                    if (v > 0) {
                        current = I0 * (Math.exp(Math.min(v / vt, 28)) - 1);
                        wall = Math.max(0.05, 0.5 * Math.sqrt(Math.max(0.01, 0.7 - v) / 0.7));
                        state = v >= 0.7 ? "Strong Forward Conduction" : "Weak Forward Bias";
                    } else if (v < 0) {
                        current = -I0 * 1000;
                        wall = 0.5 * Math.sqrt((0.7 - v) / 0.7);
                        state = "Reverse Blocking (Depleted)";
                    }
                    var curStr = current > 1.0 ? current.toFixed(1) + " mA" : (current * 1000).toFixed(2) + " µA";
                    if (v < 0) curStr = (current * 1e6).toFixed(1) + " nA";
                    document.getElementById('jnc1_current').innerText = curStr;
                    document.getElementById('jnc1_wall').innerText = wall.toFixed(2) + " µm";
                    document.getElementById('jnc1_state').innerText = state;
                    
}
function updateLab_junction_2() {

                    var na = parseFloat(document.getElementById('jnc2_na').value) * 1e16;
                    var nd = parseFloat(document.getElementById('jnc2_nd').value) * 1e16;
                    var ni = 1.0e10; // cm-3 at 300K
                    var vt = 0.02585; // V at 300K
                    var vbi = (vt * Math.log((na * nd) / (ni * ni))).toFixed(3);
                    var Nv = 1.04e19;
                    var Nc = 2.8e19;
                    var efp = (vt * Math.log(Nv / na)).toFixed(3);
                    var efn = (vt * Math.log(Nc / nd)).toFixed(3);
                    document.getElementById('jnc2_vbi').innerText = vbi + " V";
                    document.getElementById('jnc2_efp').innerText = efp + " eV";
                    document.getElementById('jnc2_efn').innerText = efn + " eV";
                    
}
function updateLab_junction_3() {

                    var v = parseFloat(document.getElementById('jnc3_bias').value);
                    var eta = parseFloat(document.getElementById('jnc3_eta').value);
                    var T = parseFloat(document.getElementById('jnc3_temp').value);
                    var vt = (8.617e-5 * T); // V
                    var eg = 1.12; // eV
                    var I0 = 1.0e-14 * Math.pow(T / 300, 3) * Math.exp(-eg / (8.617e-5 * T) + eg / (8.617e-5 * 300));
                    var expTerm = Math.min(28, v / (eta * vt));
                    var id = I0 * (Math.exp(expTerm) - 1);
                    var rd = (eta * vt / Math.max(1e-12, id));
                    var idStr = id >= 1e-3 ? (id * 1000).toFixed(2) + " mA" : (id * 1e6).toFixed(2) + " µA";
                    document.getElementById('jnc3_id').innerText = idStr;
                    document.getElementById('jnc3_rd').innerText = rd < 1000 ? rd.toFixed(1) + " Ω" : (rd / 1000).toFixed(1) + " kΩ";
                    document.getElementById('jnc3_i0').innerText = (I0 * 1e12).toFixed(2) + " pA";
                    
}
function updateLab_junction_4() {

                    var v = parseFloat(document.getElementById('jnc4_v').value);
                    var nd = parseFloat(document.getElementById('jnc4_nd').value) * 1e16;
                    var area = parseFloat(document.getElementById('jnc4_area').value) * 1e-4; // cm2
                    var q = 1.602e-19;
                    var eps_s = 11.7 * 8.854e-14; // F/cm
                    var vbi = 0.75;
                    var v_eff = Math.max(0.01, vbi - v);
                    var W = Math.sqrt((2 * eps_s * v_eff) / (q * nd)); // cm
                    var Emax = (2 * v_eff) / W; // V/cm
                    var Cj = (eps_s * area) / W; // F
                    document.getElementById('jnc4_w').innerText = (W * 1e4).toFixed(2) + " µm";
                    document.getElementById('jnc4_emax').innerText = (Emax / 1000).toFixed(1) + " kV/cm";
                    document.getElementById('jnc4_cj').innerText = (Cj * 1e12).toFixed(2) + " pF";
                    
}
function updateLab_junction_5() {

                    var n = parseFloat(document.getElementById('jnc5_doping').value) * 1e17;
                    var T_c = parseFloat(document.getElementById('jnc5_temp').value);
                    var vbr = 60 * Math.pow(n / 1e16, -0.75);
                    var mech = "Avalanche Multiplication";
                    var tempco = "+" + (vbr * 0.0009 * 1000).toFixed(1) + " mV/°C";
                    if (vbr < 5.0) {
                        mech = "Zener Quantum Tunneling";
                        tempco = "-" + (Math.abs(vbr * 0.0006 * 1000)).toFixed(1) + " mV/°C";
                    } else if (vbr <= 6.5) {
                        mech = "Mixed Zener / Avalanche";
                        tempco = "±0.5 mV/°C (Zero-Tempco)";
                    }
                    document.getElementById('jnc5_vbr').innerText = vbr.toFixed(1) + " V";
                    document.getElementById('jnc5_mech').innerText = mech;
                    document.getElementById('jnc5_tempco').innerText = tempco;
                    
}
function updateLab_junction_6() {

                    var x = parseFloat(document.getElementById('jnc6_alloy').value) / 100;
                    var dsp = parseFloat(document.getElementById('jnc6_spacer').value) * 1e-7; // cm
                    // AlGaAs on GaAs model: delta Eg = 1.247 * x
                    var deg = 1.247 * x; // eV
                    var dec = (0.65 * deg * 1000).toFixed(1); // meV
                    var dev = (0.35 * deg * 1000).toFixed(1); // meV
                    var ns = ((0.65 * deg) / (dsp * 1.6e-19 / (12.5 * 8.854e-14)) / 1e11).toFixed(1);
                    document.getElementById('jnc6_dec').innerText = dec + " meV";
                    document.getElementById('jnc6_dev').innerText = dev + " meV";
                    document.getElementById('jnc6_ns').innerText = ns + " × 10¹¹ cm⁻²";
                    
}
function updateLab_junction_7() {

                    var xj = parseFloat(document.getElementById('jnc7_xj').value);
                    var vds = parseFloat(document.getElementById('jnc7_vds').value);
                    // Rs = 1 / (q * mu * N * Xj)
                    var rs = Math.round(3400 / xj);
                    var btbt = (Math.pow(vds, 1.8) * (200 / xj) * 1.2).toFixed(1);
                    var swing = Math.max(32, Math.min(58, 30 + xj * 1.1)).toFixed(0);
                    document.getElementById('jnc7_rs').innerText = rs + " Ω/sq";
                    document.getElementById('jnc7_btbt').innerText = btbt + " µA/µm";
                    document.getElementById('jnc7_swing').innerText = swing + " mV/dec";
                    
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
    updateLab_junction_1();
    updateLab_junction_2();
    updateLab_junction_3();
    updateLab_junction_4();
    updateLab_junction_5();
    updateLab_junction_6();
    updateLab_junction_7();
    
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
