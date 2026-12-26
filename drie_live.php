<?php
// CFS Deep Silicon Micromachining
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Deep Silicon Micromachining | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Deep Silicon Micromachining: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring Bosch time-multiplexed etch/passivation cycles, cryogenic DRIE, scallop reduction <20nm, aspect ratios >50:1, ARDE lag compensation, and notching suppression.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/sensordeepmicromachining.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Deep Silicon Micromachining | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring Bosch time-multiplexed etch/passivation cycles, cryogenic DRIE, scallop reduction <20nm, aspect ratios >50:1, ARDE lag compensation, and notching suppression.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/sensordeepmicromachining.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=4">
    <script src="/assets/katex/katex.min.js"></script>
    <script src="/assets/katex/contrib/auto-render.min.js" onload="if(typeof renderMath==='function')renderMath();"></script>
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


        .topic-diagram { width:100%; max-width:760px; height:auto; display:block; margin:18px auto 8px; border:1px solid #2a2a2a; border-radius:12px; background:linear-gradient(180deg,#101010,#090909); box-shadow:0 12px 30px rgba(0,0,0,.35); }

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
</style><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/sensordeepmicromachining.php" style="color: #76b900; font-weight: 700;">Deep Silicon Micromachining <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Deep Reactive Ion Etching (Bosch DRIE)
    </div>
    <h1>Deep Silicon Micromachining</h1>
    <p>7-level masterclass exploring Bosch time-multiplexed etch/passivation cycles, cryogenic DRIE, scallop reduction <20nm, aspect ratios >50:1, ARDE lag compensation, and notching suppression.</p>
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

<!-- LEVEL 1: FOUNDATIONAL PRINCIPLES & SENSOR TRANSDUCTION INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Foundational Principles & Sensor Transduction Intuition</div>
            <div class="level-subtitle">Understand how physical signals—acceleration, pressure, light, sound, heat, and chemicals—are converted into clean electrical signals.</div>
        </div>
    </div>

    <figure class="topic-diagram" aria-label="Bosch DRIE process cycle"><svg viewBox="0 0 760 220" role="img"><defs><marker id="a1" markerWidth="8" markerHeight="8" refX="6" refY="3" orient="auto"><path d="M0,0 L6,3 L0,6 z" fill="#76b900"/></marker></defs><rect x="20" y="20" width="720" height="180" rx="16" fill="#111" stroke="#333"/><text x="50" y="55" fill="#fff" font-size="20" font-weight="700">Bosch Time-Multiplexed Cycle</text><rect x="60" y="85" width="170" height="70" rx="10" fill="#16250b" stroke="#76b900"/><text x="145" y="115" text-anchor="middle" fill="#fff" font-size="16">SF₆ Etch</text><text x="145" y="138" text-anchor="middle" fill="#9cdc5a" font-size="13">Vertical silicon removal</text><line x1="240" y1="120" x2="295" y2="120" stroke="#76b900" stroke-width="3" marker-end="url(#a1)"/><rect x="295" y="85" width="170" height="70" rx="10" fill="#251b10" stroke="#e6a64c"/><text x="380" y="115" text-anchor="middle" fill="#fff" font-size="16">C₄F₈ Passivation</text><text x="380" y="138" text-anchor="middle" fill="#e6c27a" font-size="13">Sidewall polymer</text><line x1="475" y1="120" x2="530" y2="120" stroke="#76b900" stroke-width="3" marker-end="url(#a1)"/><rect x="530" y="85" width="170" height="70" rx="10" fill="#111b25" stroke="#69a0d8"/><text x="615" y="115" text-anchor="middle" fill="#fff" font-size="16">Next Cycle</text><text x="615" y="138" text-anchor="middle" fill="#9bc3e8" font-size="13">Repeat and deepen</text></svg></figure>
    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Principles of Deep Reactive Ion Etching</h3>
                <p>Detailed exploration of principles of deep reactive ion etching covering core physical mechanics, sensing principles, and foundational transducer dynamics.</p>
                <p>Precision transducer design requires optimizing the interplay between physical sensitivity, mechanical resonance, thermal noise floor, and signal-to-noise ratio.</p>
                <ul>
                    <li><strong>Principles of Deep Reactive Ion Etching:</strong> Fundamental physical mechanism governing signal conversion in deep silicon micromachining.</li><li><strong>Transducer Sensitivity:</strong> Stringent performance bounds governing stimulus dynamic range, linearity, and bandwidth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$ER = ER_{\text{chem}}+ER_{\text{phys}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Bosch Process (SF6 Etch vs C4F8 Passivate)</h3>
                <p>In-depth engineering analysis of bosch process (sf6 etch vs c4f8 passivate) and its direct impact on transducer sensitivity, noise figure, and fabrication yield.</p>
                <p>Automated physical stimuli testing, interferometric surface profilers, and in-line metrology ensure sub-nanometer critical dimension control across volume sensor runs.</p>
                <ul>
                    <li><strong>Bosch Process (SF6 Etch vs C4F8 Passivate):</strong> Essential processing parameter determining transducer repeatability and offset stability.</li><li><strong>Noise Minimization:</strong> Mitigating thermo-mechanical Brownian noise, cross-axis sensitivity, and parasitic capacitive coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Si}+4\text{F}^*\to\text{SiF}_4\uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Scallop Formation & Cycle Timing</h3>
                <p>Comprehensive study of scallop formation & cycle timing supporting industrial, automotive, medical, and consumer sensor deployment.</p>
                <p>Integrating these principles into cleanroom manufacturing ensures drift-free zero-bias stability across extreme operating temperatures and mechanical shocks.</p>
                <ul>
                    <li><strong>Scallop Formation & Cycle Timing:</strong> Key packaging and calibration benchmark enabling robust multi-axis and multi-modal sensing.</li><li><strong>Reliability Standards:</strong> Validated through AEC-Q100, MIL-STD-883 hermeticity tests, and ISO 26262 functional safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{cycles}} = d_{\text{trench}}/d_{\text{scallop}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Deep Silicon Micromachining Simulator</div>
            <div class="lab-subtitle">Adjust mechanical, optical, or electrical input parameters to evaluate sensor response, dynamic range, and transduction linearity in deep silicon micromachining.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SF6 Etch Step Time (s)</span><span class="ctrl-val" id="sensordeepmicromachining_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('sensordeepmicromachining_l1_c1_val').innerText = this.value + ' %'; updateLab_sensordeepmicromachining_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias / Q-Factor / Gain</span><span class="ctrl-val" id="sensordeepmicromachining_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('sensordeepmicromachining_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_sensordeepmicromachining_1();">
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
                <div class="ro-label">Etch Rate (µm/min)</div>
                <div class="ro-val" id="sensordeepmicromachining_l1_r1">Nominal Calibration</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transducer System Health</div>
                <div class="ro-val" id="sensordeepmicromachining_l1_r2">Optimal Dynamic Range</div>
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
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l1_q1">
            <div class="quiz-q-text">In Deep Silicon Micromachining, what is the primary physical objective of Principles of Deep Reactive Ion Etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q1', 0)">A) Establishing precise physical dimensions, baseline material properties, and defect-free execution for principles of deep reactive ion etching</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q1', 1)">B) Thermally driven dopant deactivation exceeding solid solubility limits during baseline principles of deep reactive ion etching</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q1', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q1', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l1_q2">
            <div class="quiz-q-text">What cyclic gas sequence defines the Bosch Deep Reactive-Ion Etching (DRIE) process for MEMS microstructures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q2', 0)">A) Continuous immersion in wet potassium hydroxide (KOH) heated to 80°C</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q2', 1)">B) Alternating oxygen plasma ash with room-temperature hydrofluoric acid dip cycles</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q2', 2)">C) Alternating isotropic SF6 plasma etching cycles with conformal C4F8 fluorocarbon passivation cycles to produce vertical, high-aspect-ratio silicon sidewalls</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q2', 3)">D) High-energy laser ablation followed by pressurized cryogenic carbon dioxide jet cleans</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Scallop Formation & Cycle Timing essential to establishing baseline wafer functionality in Deep Silicon Micromachining?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline scallop formation & cycle timing</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q3', 1)">B) Establishing precise physical dimensions, baseline material properties, and defect-free execution for scallop formation & cycle timing</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q3', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l1_q3', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Deep Silicon Micromachining Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssnrdrie111_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TRANSDUCER ARCHITECTURES & SENSING MECHANISMS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Transducer Architectures & Sensing Mechanisms</div>
            <div class="level-subtitle">Explore capacitive comb drives, piezoresistive diaphragms, pinned photodiodes, Hall plates, and microfluidic channels.</div>
        </div>
    </div>

    <figure class="topic-diagram" aria-label="DRIE feature cross section"><svg viewBox="0 0 760 220" role="img"><rect x="20" y="20" width="720" height="180" rx="16" fill="#111" stroke="#333"/><text x="50" y="55" fill="#fff" font-size="20" font-weight="700">Feature Cross Section and Scallops</text><path d="M260 75 L260 175 Q290 165 320 175 Q350 165 380 175 Q410 165 440 175 L440 75" fill="#1a1a1a" stroke="#76b900" stroke-width="4"/><rect x="260" y="175" width="180" height="18" fill="#76b900" opacity=".25"/><text x="350" y="108" text-anchor="middle" fill="#9cdc5a" font-size="14">Deep vertical trench</text><line x1="470" y1="95" x2="610" y2="95" stroke="#e6a64c" stroke-width="2"/><text x="620" y="100" fill="#e6c27a" font-size="13">scallop</text><line x1="470" y1="145" x2="610" y2="145" stroke="#69a0d8" stroke-width="2"/><text x="620" y="150" fill="#9bc3e8" font-size="13">sidewall polymer</text></svg></figure>
    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Aspect-Ratio Dependent Etching (ARDE / RIE Lag)</h3>
                <p>Detailed exploration of aspect-ratio dependent etching (arde / rie lag) covering core physical mechanics, sensing principles, and foundational transducer dynamics.</p>
                <p>Precision transducer design requires optimizing the interplay between physical sensitivity, mechanical resonance, thermal noise floor, and signal-to-noise ratio.</p>
                <ul>
                    <li><strong>Aspect-Ratio Dependent Etching (ARDE / RIE Lag):</strong> Fundamental physical mechanism governing signal conversion in deep silicon micromachining.</li><li><strong>Transducer Sensitivity:</strong> Stringent performance bounds governing stimulus dynamic range, linearity, and bandwidth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$AR_{\text{critical}} = f(\text{neutral transport limit})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Profile Verticality (89.5° - 90.5°)</h3>
                <p>In-depth engineering analysis of profile verticality (89.5° - 90.5°) and its direct impact on transducer sensitivity, noise figure, and fabrication yield.</p>
                <p>Automated physical stimuli testing, interferometric surface profilers, and in-line metrology ensure sub-nanometer critical dimension control across volume sensor runs.</p>
                <ul>
                    <li><strong>Profile Verticality (89.5° - 90.5°):</strong> Essential processing parameter determining transducer repeatability and offset stability.</li><li><strong>Noise Minimization:</strong> Mitigating thermo-mechanical Brownian noise, cross-axis sensitivity, and parasitic capacitive coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\theta = |\theta_{\text{sidewall}}-90^{\circ}| \lt 0.5^{\circ}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Substrate Helium Backside Cooling</h3>
                <p>Comprehensive study of substrate helium backside cooling supporting industrial, automotive, medical, and consumer sensor deployment.</p>
                <p>Integrating these principles into cleanroom manufacturing ensures drift-free zero-bias stability across extreme operating temperatures and mechanical shocks.</p>
                <ul>
                    <li><strong>Substrate Helium Backside Cooling:</strong> Key packaging and calibration benchmark enabling robust multi-axis and multi-modal sensing.</li><li><strong>Reliability Standards:</strong> Validated through AEC-Q100, MIL-STD-883 hermeticity tests, and ISO 26262 functional safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{He} = f(T_{\text{wafer}}\ \text{setpoint})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Deep Silicon Micromachining Simulator</div>
            <div class="lab-subtitle">Adjust mechanical, optical, or electrical input parameters to evaluate sensor response, dynamic range, and transduction linearity in deep silicon micromachining.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>C4F8 Passivation Step Time</span><span class="ctrl-val" id="sensordeepmicromachining_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('sensordeepmicromachining_l2_c1_val').innerText = this.value + ' %'; updateLab_sensordeepmicromachining_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias / Q-Factor / Gain</span><span class="ctrl-val" id="sensordeepmicromachining_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('sensordeepmicromachining_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_sensordeepmicromachining_2();">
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
                <div class="ro-label">Sidewall Scallop Depth (nm)</div>
                <div class="ro-val" id="sensordeepmicromachining_l2_r1">Nominal Calibration</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transducer System Health</div>
                <div class="ro-val" id="sensordeepmicromachining_l2_r2">Optimal Dynamic Range</div>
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
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Deep Silicon Micromachining, which parameter window is critical when executing Aspect-Ratio Dependent Etching (ARDE / RIE Lag)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q1', 0)">A) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for aspect-ratio dependent etching (arde / rie lag)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q1', 1)">B) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q1', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Profile Verticality (89.5° - 90.5°)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q2', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q2', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q2', 2)">C) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for profile verticality (89.5° - 90.5°)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q2', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Substrate Helium Backside Cooling to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q3', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q3', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q3', 2)">C) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l2_q3', 3)">D) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for substrate helium backside cooling</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Deep Silicon Micromachining Transducer Architectures Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssnrdrie112_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE & MICRO-FABRICATION PLATFORMS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science & Micro-Fabrication Platforms</div>
            <div class="level-subtitle">Master Silicon-on-Insulator (SOI), piezoelectric AlN/PZT films, optical color filters, hermetic metals, and specialized substrates.</div>
        </div>
    </div>

    <figure class="topic-diagram" aria-label="DRIE material and mask stack"><svg viewBox="0 0 760 220" role="img"><rect x="20" y="20" width="720" height="180" rx="16" fill="#111" stroke="#333"/><text x="50" y="55" fill="#fff" font-size="20" font-weight="700">Mask, Interface, and Silicon Stack</text><rect x="210" y="75" width="340" height="28" rx="5" fill="#6b5b46"/><text x="380" y="94" text-anchor="middle" fill="#fff" font-size="14">Hard mask / photoresist</text><rect x="210" y="103" width="340" height="24" rx="3" fill="#76b900" opacity=".55"/><text x="380" y="120" text-anchor="middle" fill="#fff" font-size="13">Polymer passivation</text><rect x="210" y="127" width="340" height="48" rx="5" fill="#252525" stroke="#76b900"/><text x="380" y="156" text-anchor="middle" fill="#9cdc5a" font-size="14">Silicon substrate</text><line x1="570" y1="90" x2="650" y2="90" stroke="#e6a64c"/><text x="660" y="95" fill="#e6c27a" font-size="13">selectivity</text><line x1="570" y1="145" x2="650" y2="145" stroke="#69a0d8"/><text x="660" y="150" fill="#9bc3e8" font-size="13">etch depth</text></svg></figure>
    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Footing & Notching at Dielectric Interfaces</h3>
                <p>Detailed exploration of footing & notching at dielectric interfaces covering core physical mechanics, sensing principles, and foundational transducer dynamics.</p>
                <p>Precision transducer design requires optimizing the interplay between physical sensitivity, mechanical resonance, thermal noise floor, and signal-to-noise ratio.</p>
                <ul>
                    <li><strong>Footing & Notching at Dielectric Interfaces:</strong> Fundamental physical mechanism governing signal conversion in deep silicon micromachining.</li><li><strong>Transducer Sensitivity:</strong> Stringent performance bounds governing stimulus dynamic range, linearity, and bandwidth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$w_{\text{notch}} \propto Q_{\text{accumulated}}/C_{ox}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Cryogenic Deep Silicon Etching (-110°C)</h3>
                <p>In-depth engineering analysis of cryogenic deep silicon etching (-110°c) and its direct impact on transducer sensitivity, noise figure, and fabrication yield.</p>
                <p>Automated physical stimuli testing, interferometric surface profilers, and in-line metrology ensure sub-nanometer critical dimension control across volume sensor runs.</p>
                <ul>
                    <li><strong>Cryogenic Deep Silicon Etching (-110°C):</strong> Essential processing parameter determining transducer repeatability and offset stability.</li><li><strong>Noise Minimization:</strong> Mitigating thermo-mechanical Brownian noise, cross-axis sensitivity, and parasitic capacitive coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$ER_{\text{cryo}}(T) \propto e^{E_a/k_BT}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Trench Bottom Smoothness Optimization</h3>
                <p>Comprehensive study of trench bottom smoothness optimization supporting industrial, automotive, medical, and consumer sensor deployment.</p>
                <p>Integrating these principles into cleanroom manufacturing ensures drift-free zero-bias stability across extreme operating temperatures and mechanical shocks.</p>
                <ul>
                    <li><strong>Trench Bottom Smoothness Optimization:</strong> Key packaging and calibration benchmark enabling robust multi-axis and multi-modal sensing.</li><li><strong>Reliability Standards:</strong> Validated through AEC-Q100, MIL-STD-883 hermeticity tests, and ISO 26262 functional safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Ra_{\text{bottom,optimized}} \lt Ra_{\text{bottom,standard}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Deep Silicon Micromachining Simulator</div>
            <div class="lab-subtitle">Adjust mechanical, optical, or electrical input parameters to evaluate sensor response, dynamic range, and transduction linearity in deep silicon micromachining.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substrate Bias Power (W)</span><span class="ctrl-val" id="sensordeepmicromachining_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('sensordeepmicromachining_l3_c1_val').innerText = this.value + ' %'; updateLab_sensordeepmicromachining_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias / Q-Factor / Gain</span><span class="ctrl-val" id="sensordeepmicromachining_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('sensordeepmicromachining_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_sensordeepmicromachining_3();">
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
                <div class="ro-label">Notching Lateral Depth (µm)</div>
                <div class="ro-val" id="sensordeepmicromachining_l3_r1">Nominal Calibration</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transducer System Health</div>
                <div class="ro-val" id="sensordeepmicromachining_l3_r2">Optimal Dynamic Range</div>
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
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Footing & Notching at Dielectric Interfaces?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q1', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q1', 1)">B) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to footing & notching at dielectric interfaces</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q1', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q1', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Cryogenic Deep Silicon Etching (-110°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q2', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to cryogenic deep silicon etching (-110°c)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q2', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q2', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q2', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Trench Bottom Smoothness Optimization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q3', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to trench bottom smoothness optimization</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q3', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q3', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l3_q3', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Deep Silicon Micromachining Materials & Processing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssnrdrie113_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE TRANSDUCER PHYSICS & NOISE ANALYSIS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Transducer Physics & Noise Analysis</div>
            <div class="level-subtitle">Analyze Brownian mechanical noise, Johnson thermal noise, $1/f$ flicker noise, quantum efficiency, and electro-mechanical coupling factors.</div>
        </div>
    </div>

    <figure class="topic-diagram" aria-label="DRIE damage and charging sources"><svg viewBox="0 0 760 220" role="img"><rect x="20" y="20" width="720" height="180" rx="16" fill="#111" stroke="#333"/><text x="50" y="55" fill="#fff" font-size="20" font-weight="700">Defect and Damage Budget</text><circle cx="190" cy="130" r="55" fill="#16250b" stroke="#76b900" stroke-width="3"/><text x="190" y="125" text-anchor="middle" fill="#fff" font-size="15">Plasma</text><text x="190" y="145" text-anchor="middle" fill="#9cdc5a" font-size="12">ions + radicals</text><circle cx="380" cy="130" r="55" fill="#251b10" stroke="#e6a64c" stroke-width="3"/><text x="380" y="125" text-anchor="middle" fill="#fff" font-size="15">Wafer</text><text x="380" y="145" text-anchor="middle" fill="#e6c27a" font-size="12">charge + heat</text><circle cx="570" cy="130" r="55" fill="#111b25" stroke="#69a0d8" stroke-width="3"/><text x="570" y="125" text-anchor="middle" fill="#fff" font-size="15">Feature</text><text x="570" y="145" text-anchor="middle" fill="#9bc3e8" font-size="12">tilt + roughness</text><line x1="245" y1="130" x2="325" y2="130" stroke="#76b900" stroke-width="3"/><line x1="435" y1="130" x2="515" y2="130" stroke="#76b900" stroke-width="3"/></svg></figure>
    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Neutral Knudsen Diffusion in High-Aspect Trenches</h3>
                <p>Detailed exploration of neutral knudsen diffusion in high-aspect trenches covering core physical mechanics, sensing principles, and foundational transducer dynamics.</p>
                <p>Precision transducer design requires optimizing the interplay between physical sensitivity, mechanical resonance, thermal noise floor, and signal-to-noise ratio.</p>
                <ul>
                    <li><strong>Neutral Knudsen Diffusion in High-Aspect Trenches:</strong> Fundamental physical mechanism governing signal conversion in deep silicon micromachining.</li><li><strong>Transducer Sensitivity:</strong> Stringent performance bounds governing stimulus dynamic range, linearity, and bandwidth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{Kn} = \frac{2r}{3}\sqrt{\frac{8RT}{\pi M}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Fluorocarbon Polymer Deposition Kinetics</h3>
                <p>In-depth engineering analysis of fluorocarbon polymer deposition kinetics and its direct impact on transducer sensitivity, noise figure, and fabrication yield.</p>
                <p>Automated physical stimuli testing, interferometric surface profilers, and in-line metrology ensure sub-nanometer critical dimension control across volume sensor runs.</p>
                <ul>
                    <li><strong>Fluorocarbon Polymer Deposition Kinetics:</strong> Essential processing parameter determining transducer repeatability and offset stability.</li><li><strong>Noise Minimization:</strong> Mitigating thermo-mechanical Brownian noise, cross-axis sensitivity, and parasitic capacitive coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{polymer,sidewall}} \gg t_{\text{polymer,bottom}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Ion Scattering at Tapered Trench Sidewalls</h3>
                <p>Comprehensive study of ion scattering at tapered trench sidewalls supporting industrial, automotive, medical, and consumer sensor deployment.</p>
                <p>Integrating these principles into cleanroom manufacturing ensures drift-free zero-bias stability across extreme operating temperatures and mechanical shocks.</p>
                <ul>
                    <li><strong>Ion Scattering at Tapered Trench Sidewalls:</strong> Key packaging and calibration benchmark enabling robust multi-axis and multi-modal sensing.</li><li><strong>Reliability Standards:</strong> Validated through AEC-Q100, MIL-STD-883 hermeticity tests, and ISO 26262 functional safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{scatter}}(\theta) = f(\text{sidewall angle})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Deep Silicon Micromachining Simulator</div>
            <div class="lab-subtitle">Adjust mechanical, optical, or electrical input parameters to evaluate sensor response, dynamic range, and transduction linearity in deep silicon micromachining.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stimulus Magnitude / Deflection</span><span class="ctrl-val" id="sensordeepmicromachining_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('sensordeepmicromachining_l4_c1_val').innerText = this.value + ' %'; updateLab_sensordeepmicromachining_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias / Q-Factor / Gain</span><span class="ctrl-val" id="sensordeepmicromachining_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('sensordeepmicromachining_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_sensordeepmicromachining_4();">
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
                <div class="ro-label">Transducer Output / SNR</div>
                <div class="ro-val" id="sensordeepmicromachining_l4_r1">Nominal Calibration</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transducer System Health</div>
                <div class="ro-val" id="sensordeepmicromachining_l4_r2">Optimal Dynamic Range</div>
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
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Neutral Knudsen Diffusion in High-Aspect Trenches, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q1', 0)">A) Physical rate kinetics and boundary conditions represented by $R_{\text{etch}}(D, W) = R_0 \frac{1}{1 + \alpha \frac{D}{W}}, \quad \text{ARDE Lag} = \frac{R(W_1) - R(W_2)}{R(W_1)}$</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q1', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q1', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Fluorocarbon Polymer Deposition Kinetics, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q2', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q2', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q2', 2)">C) Physical rate kinetics and boundary conditions represented by $R_{\text{etch}}(D, W) = R_0 \frac{1}{1 + \alpha \frac{D}{W}}, \quad \text{ARDE Lag} = \frac{R(W_1) - R(W_2)}{R(W_1)}$</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Ion Scattering at Tapered Trench Sidewalls, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q3', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q3', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q3', 2)">C) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l4_q3', 3)">D) Physical rate kinetics and boundary conditions represented by $R_{\text{etch}}(D, W) = R_0 \frac{1}{1 + \alpha \frac{D}{W}}, \quad \text{ARDE Lag} = \frac{R(W_1) - R(W_2)}{R(W_1)}$</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Deep Silicon Micromachining Transducer Physics Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssnrdrie114_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNIT PROCESS INTEGRATION & MICROMACHINING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Unit Process Integration & Micromachining</div>
            <div class="level-subtitle">Examine Bosch deep reactive ion etching (DRIE), vapor HF sacrificial release, wafer bonding, cavity packaging, and CMOS-MEMS co-integration.</div>
        </div>
    </div>

    <figure class="topic-diagram" aria-label="ARDE aspect ratio dependent etching"><svg viewBox="0 0 760 220" role="img"><rect x="20" y="20" width="720" height="180" rx="16" fill="#111" stroke="#333"/><text x="50" y="55" fill="#fff" font-size="20" font-weight="700">Aspect-Ratio-Dependent Etch (ARDE)</text><rect x="180" y="80" width="70" height="100" rx="5" fill="#1d1d1d" stroke="#76b900"/><rect x="450" y="80" width="20" height="100" rx="3" fill="#1d1d1d" stroke="#e6a64c"/><line x1="215" y1="90" x2="215" y2="165" stroke="#76b900" stroke-width="5"/><line x1="460" y1="90" x2="460" y2="165" stroke="#e6a64c" stroke-width="5"/><text x="215" y="195" text-anchor="middle" fill="#9cdc5a" font-size="13">wide feature: faster</text><text x="460" y="195" text-anchor="middle" fill="#e6c27a" font-size="13">narrow: ion/starvation lag</text><path d="M540 165 C600 150,650 120,690 80" fill="none" stroke="#69a0d8" stroke-width="3"/><text x="660" y="70" fill="#9bc3e8" font-size="13">lag compensation</text></svg></figure>
    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Pulsed-Bias DRIE for Zero-Footing Release</h3>
                <p>Detailed exploration of pulsed-bias drie for zero-footing release covering core physical mechanics, sensing principles, and foundational transducer dynamics.</p>
                <p>Precision transducer design requires optimizing the interplay between physical sensitivity, mechanical resonance, thermal noise floor, and signal-to-noise ratio.</p>
                <ul>
                    <li><strong>Pulsed-Bias DRIE for Zero-Footing Release:</strong> Fundamental physical mechanism governing signal conversion in deep silicon micromachining.</li><li><strong>Transducer Sensitivity:</strong> Stringent performance bounds governing stimulus dynamic range, linearity, and bandwidth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{bias}}(t) = V_0\,\text{rect}(t/T_{\text{pulse}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Ultra-High Rate DRIE (&gt;30µm/min)</h3>
                <p>In-depth engineering analysis of ultra-high rate drie (&gt;30µm/min) and its direct impact on transducer sensitivity, noise figure, and fabrication yield.</p>
                <p>Automated physical stimuli testing, interferometric surface profilers, and in-line metrology ensure sub-nanometer critical dimension control across volume sensor runs.</p>
                <ul>
                    <li><strong>Ultra-High Rate DRIE (&gt;30µm/min):</strong> Essential processing parameter determining transducer repeatability and offset stability.</li><li><strong>Noise Minimization:</strong> Mitigating thermo-mechanical Brownian noise, cross-axis sensitivity, and parasitic capacitive coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$ER_{\max} \approx 30\text{-}50\ \mu\text{m/min}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Optical Emission Spectroscopy (OES) Endpoint Tracking</h3>
                <p>Comprehensive study of optical emission spectroscopy (oes) endpoint tracking supporting industrial, automotive, medical, and consumer sensor deployment.</p>
                <p>Integrating these principles into cleanroom manufacturing ensures drift-free zero-bias stability across extreme operating temperatures and mechanical shocks.</p>
                <ul>
                    <li><strong>Optical Emission Spectroscopy (OES) Endpoint Tracking:</strong> Key packaging and calibration benchmark enabling robust multi-axis and multi-modal sensing.</li><li><strong>Reliability Standards:</strong> Validated through AEC-Q100, MIL-STD-883 hermeticity tests, and ISO 26262 functional safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dI_\lambda}{dt} \to 0$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Deep Silicon Micromachining Simulator</div>
            <div class="lab-subtitle">Adjust mechanical, optical, or electrical input parameters to evaluate sensor response, dynamic range, and transduction linearity in deep silicon micromachining.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inductively Coupled Plasma (ICP) Power</span><span class="ctrl-val" id="sensordeepmicromachining_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('sensordeepmicromachining_l5_c1_val').innerText = this.value + ' %'; updateLab_sensordeepmicromachining_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias / Q-Factor / Gain</span><span class="ctrl-val" id="sensordeepmicromachining_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('sensordeepmicromachining_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_sensordeepmicromachining_5();">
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
                <div class="ro-label">Aspect Ratio Limit (Max Depth:Width)</div>
                <div class="ro-val" id="sensordeepmicromachining_l5_r1">Nominal Calibration</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transducer System Health</div>
                <div class="ro-val" id="sensordeepmicromachining_l5_r2">Optimal Dynamic Range</div>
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
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Pulsed-Bias DRIE for Zero-Footing Release?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q1', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during pulsed-bias drie for zero-footing release</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q1', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q1', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Ultra-High Rate DRIE (&gt;30µm/min)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q2', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during ultra-high rate drie (&gt;30µm/min)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q2', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Optical Emission Spectroscopy (OES) Endpoint Tracking?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q3', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q3', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q3', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l5_q3', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during optical emission spectroscopy (oes) endpoint tracking</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Deep Silicon Micromachining Unit Process Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssnrdrie115_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SENSOR-INTERFACE ASICS, VACUUM RELIABILITY & CALIBRATION -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">Sensor-Interface ASICs, Vacuum Reliability & Calibration</div>
            <div class="level-subtitle">Investigate switched-capacitor front-ends, $\Sigma\Delta$ digitizers, getter activation for ultra-high vacuum cavities, laser trimming, and AEC-Q100 qual.</div>
        </div>
    </div>

    <figure class="topic-diagram" aria-label="DRIE metrology and endpoint control"><svg viewBox="0 0 760 220" role="img"><rect x="20" y="20" width="720" height="180" rx="16" fill="#111" stroke="#333"/><text x="50" y="55" fill="#fff" font-size="20" font-weight="700">In-Line Metrology and Recipe Control</text><rect x="60" y="95" width="150" height="65" rx="10" fill="#16250b" stroke="#76b900"/><text x="135" y="125" text-anchor="middle" fill="#fff" font-size="15">Measure</text><text x="135" y="145" text-anchor="middle" fill="#9cdc5a" font-size="12">depth / CD / tilt</text><rect x="305" y="95" width="150" height="65" rx="10" fill="#251b10" stroke="#e6a64c"/><text x="380" y="125" text-anchor="middle" fill="#fff" font-size="15">Diagnose</text><text x="380" y="145" text-anchor="middle" fill="#e6c27a" font-size="12">lag / notching</text><rect x="550" y="95" width="150" height="65" rx="10" fill="#111b25" stroke="#69a0d8"/><text x="625" y="125" text-anchor="middle" fill="#fff" font-size="15">Correct</text><text x="625" y="145" text-anchor="middle" fill="#9bc3e8" font-size="12">recipe / bias</text><line x1="210" y1="127" x2="305" y2="127" stroke="#76b900" stroke-width="3"/><line x1="455" y1="127" x2="550" y2="127" stroke="#76b900" stroke-width="3"/></svg></figure>
    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Automated Scallop Elimination (Thermal Oxidation Smoothing)</h3>
                <p>Detailed exploration of automated scallop elimination (thermal oxidation smoothing) covering core physical mechanics, sensing principles, and foundational transducer dynamics.</p>
                <p>Precision transducer design requires optimizing the interplay between physical sensitivity, mechanical resonance, thermal noise floor, and signal-to-noise ratio.</p>
                <ul>
                    <li><strong>Automated Scallop Elimination (Thermal Oxidation Smoothing):</strong> Fundamental physical mechanism governing signal conversion in deep silicon micromachining.</li><li><strong>Transducer Sensitivity:</strong> Stringent performance bounds governing stimulus dynamic range, linearity, and bandwidth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{ox,sacrificial}} = f(\text{scallop depth})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Through-Silicon Via (TSV) 400µm Deep DRIE</h3>
                <p>In-depth engineering analysis of through-silicon via (tsv) 400µm deep drie and its direct impact on transducer sensitivity, noise figure, and fabrication yield.</p>
                <p>Automated physical stimuli testing, interferometric surface profilers, and in-line metrology ensure sub-nanometer critical dimension control across volume sensor runs.</p>
                <ul>
                    <li><strong>Through-Silicon Via (TSV) 400µm Deep DRIE:</strong> Essential processing parameter determining transducer repeatability and offset stability.</li><li><strong>Noise Minimization:</strong> Mitigating thermo-mechanical Brownian noise, cross-axis sensitivity, and parasitic capacitive coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$AR_{TSV} = 400\ \mu\text{m}/d_{\text{diameter}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>AEC-Q100 Mechanical Durability of Etched Sidewalls</h3>
                <p>Comprehensive study of aec-q100 mechanical durability of etched sidewalls supporting industrial, automotive, medical, and consumer sensor deployment.</p>
                <p>Integrating these principles into cleanroom manufacturing ensures drift-free zero-bias stability across extreme operating temperatures and mechanical shocks.</p>
                <ul>
                    <li><strong>AEC-Q100 Mechanical Durability of Etched Sidewalls:</strong> Key packaging and calibration benchmark enabling robust multi-axis and multi-modal sensing.</li><li><strong>Reliability Standards:</strong> Validated through AEC-Q100, MIL-STD-883 hermeticity tests, and ISO 26262 functional safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_f(\text{etched sidewall}) \gt \sigma_{\text{spec}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Deep Silicon Micromachining Simulator</div>
            <div class="lab-subtitle">Adjust mechanical, optical, or electrical input parameters to evaluate sensor response, dynamic range, and transduction linearity in deep silicon micromachining.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Pressure (mTorr)</span><span class="ctrl-val" id="sensordeepmicromachining_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('sensordeepmicromachining_l6_c1_val').innerText = this.value + ' %'; updateLab_sensordeepmicromachining_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias / Q-Factor / Gain</span><span class="ctrl-val" id="sensordeepmicromachining_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('sensordeepmicromachining_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_sensordeepmicromachining_6();">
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
                <div class="ro-label">Sidewall Roughness (nm Ra)</div>
                <div class="ro-val" id="sensordeepmicromachining_l6_r1">Nominal Calibration</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transducer System Health</div>
                <div class="ro-val" id="sensordeepmicromachining_l6_r2">Optimal Dynamic Range</div>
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
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Automated Scallop Elimination (Thermal Oxidation Smoothing)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q1', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q1', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q1', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Through-Silicon Via (TSV) 400µm Deep DRIE?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q2', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q2', 2)">C) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in AEC-Q100 Mechanical Durability of Etched Sidewalls?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q3', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q3', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q3', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l6_q3', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Deep Silicon Micromachining Sensor ASICs & Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssnrdrie116_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: NEXT-GENERATION SENSING FRONTIERS, QUANTUM SENSORS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Next-Generation Sensing Frontiers, Quantum Sensors & Fellow Honors</div>
            <div class="level-subtitle">Evaluate single-photon avalanche detectors, optomechanical resonators, monolithic 3D heterogeneous stacking, solid-state nanopores, and Fellow honors.</div>
        </div>
    </div>

    <figure class="topic-diagram" aria-label="DRIE qualification and yield roadmap"><svg viewBox="0 0 760 220" role="img"><rect x="20" y="20" width="720" height="180" rx="16" fill="#111" stroke="#333"/><text x="50" y="55" fill="#fff" font-size="20" font-weight="700">Qualification and Release Roadmap</text><line x1="100" y1="130" x2="660" y2="130" stroke="#444" stroke-width="4"/><circle cx="100" cy="130" r="18" fill="#16250b" stroke="#76b900"/><circle cx="210" cy="130" r="18" fill="#16250b" stroke="#76b900"/><circle cx="320" cy="130" r="18" fill="#251b10" stroke="#e6a64c"/><circle cx="430" cy="130" r="18" fill="#251b10" stroke="#e6a64c"/><circle cx="540" cy="130" r="18" fill="#111b25" stroke="#69a0d8"/><circle cx="650" cy="130" r="18" fill="#111b25" stroke="#69a0d8"/><text x="100" y="175" text-anchor="middle" fill="#9cdc5a" font-size="12">DOE</text><text x="210" y="175" text-anchor="middle" fill="#9cdc5a" font-size="12">establish</text><text x="320" y="175" text-anchor="middle" fill="#e6c27a" font-size="12">challenge</text><text x="430" y="175" text-anchor="middle" fill="#e6c27a" font-size="12">stabilize</text><text x="540" y="175" text-anchor="middle" fill="#9bc3e8" font-size="12">qualify</text><text x="650" y="175" text-anchor="middle" fill="#9bc3e8" font-size="12">release</text></svg></figure>
    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Atomic Layer Etching (ALE) for Nanoscale Resonators</h3>
                <p>Detailed exploration of atomic layer etching (ale) for nanoscale resonators covering core physical mechanics, sensing principles, and foundational transducer dynamics.</p>
                <p>Precision transducer design requires optimizing the interplay between physical sensitivity, mechanical resonance, thermal noise floor, and signal-to-noise ratio.</p>
                <ul>
                    <li><strong>Atomic Layer Etching (ALE) for Nanoscale Resonators:</strong> Fundamental physical mechanism governing signal conversion in deep silicon micromachining.</li><li><strong>Transducer Sensitivity:</strong> Stringent performance bounds governing stimulus dynamic range, linearity, and bandwidth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{mech,ALE}} \gt Q_{\text{mech,conventional}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Non-Silicon Deep Etching (Fused Silica, SiC)</h3>
                <p>In-depth engineering analysis of non-silicon deep etching (fused silica, sic) and its direct impact on transducer sensitivity, noise figure, and fabrication yield.</p>
                <p>Automated physical stimuli testing, interferometric surface profilers, and in-line metrology ensure sub-nanometer critical dimension control across volume sensor runs.</p>
                <ul>
                    <li><strong>Non-Silicon Deep Etching (Fused Silica, SiC):</strong> Essential processing parameter determining transducer repeatability and offset stability.</li><li><strong>Noise Minimization:</strong> Mitigating thermo-mechanical Brownian noise, cross-axis sensitivity, and parasitic capacitive coupling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$ER_{\text{fused silica}} \propto [\text{F}^*]/[\text{polymer}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Distinguished Fellow Honors in Deep Micromachining</h3>
                <p>Comprehensive study of distinguished fellow honors in deep micromachining supporting industrial, automotive, medical, and consumer sensor deployment.</p>
                <p>Integrating these principles into cleanroom manufacturing ensures drift-free zero-bias stability across extreme operating temperatures and mechanical shocks.</p>
                <ul>
                    <li><strong>Distinguished Fellow Honors in Deep Micromachining:</strong> Key packaging and calibration benchmark enabling robust multi-axis and multi-modal sensing.</li><li><strong>Reliability Standards:</strong> Validated through AEC-Q100, MIL-STD-883 hermeticity tests, and ISO 26262 functional safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FoM}_{\text{micromachining}} = \frac{\text{Throughput}}{\text{Scallop}\times\text{Notching}}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Deep Silicon Micromachining Simulator</div>
            <div class="lab-subtitle">Adjust mechanical, optical, or electrical input parameters to evaluate sensor response, dynamic range, and transduction linearity in deep silicon micromachining.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cryo Temperature (°C)</span><span class="ctrl-val" id="sensordeepmicromachining_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('sensordeepmicromachining_l7_c1_val').innerText = this.value + ' %'; updateLab_sensordeepmicromachining_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias / Q-Factor / Gain</span><span class="ctrl-val" id="sensordeepmicromachining_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="sensordeepmicromachining_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('sensordeepmicromachining_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_sensordeepmicromachining_7();">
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
                <div class="ro-label">Fellow DRIE Score</div>
                <div class="ro-val" id="sensordeepmicromachining_l7_r1">Nominal Calibration</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Transducer System Health</div>
                <div class="ro-val" id="sensordeepmicromachining_l7_r2">Optimal Dynamic Range</div>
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
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Atomic Layer Etching (ALE) for Nanoscale Resonators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q1', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q1', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q1', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q1', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in atomic layer etching (ale) for nanoscale resonators</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Non-Silicon Deep Etching (Fused Silica, SiC) beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q2', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in non-silicon deep etching (fused silica, sic)</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q2', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q2', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-sensordeepmicromachining_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Distinguished Fellow Honors in Deep Micromachining?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q3', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in distinguished fellow honors in deep micromachining</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q3', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('sensordeepmicromachining_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-sensordeepmicromachining_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Deep Silicon Micromachining Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssnrdrie117_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Deep Silicon Micromachining</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-SNR-DRIE-112-L1-00000000-VERIFIED</div>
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
    "sensordeepmicromachining_l1_q1": {
        "correct": 0,
        "exp": "Principles of Deep Reactive Ion Etching is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Deep Silicon Micromachining."
    },
    "sensordeepmicromachining_l1_q2": {
        "correct": 2,
        "exp": "The Bosch DRIE process cycles between SF6 silicon etching and C4F8 polymer passivation; directional ion bombardment clears the bottom polymer, achieving vertical aspect ratios > 30:1."
    },
    "sensordeepmicromachining_l1_q3": {
        "correct": 1,
        "exp": "Scallop Formation & Cycle Timing is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Deep Silicon Micromachining."
    },
    "sensordeepmicromachining_l2_q1": {
        "correct": 0,
        "exp": "Executing Aspect-Ratio Dependent Etching (ARDE / RIE Lag) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "sensordeepmicromachining_l2_q2": {
        "correct": 2,
        "exp": "Executing Profile Verticality (89.5\u00b0 - 90.5\u00b0) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "sensordeepmicromachining_l2_q3": {
        "correct": 3,
        "exp": "Executing Substrate Helium Backside Cooling requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "sensordeepmicromachining_l3_q1": {
        "correct": 1,
        "exp": "Materials science in Footing & Notching at Dielectric Interfaces is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "sensordeepmicromachining_l3_q2": {
        "correct": 0,
        "exp": "Materials science in Cryogenic Deep Silicon Etching (-110\u00b0C) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "sensordeepmicromachining_l3_q3": {
        "correct": 0,
        "exp": "Materials science in Trench Bottom Smoothness Optimization is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "sensordeepmicromachining_l4_q1": {
        "correct": 0,
        "exp": "Quantitative modeling of Neutral Knudsen Diffusion in High-Aspect Trenches relies on rigorous device physics described by the governing relationship $R_{\\text{etch}}(D, W) = R_0 \\frac{1}{1 + \\alpha \\frac{D}{W}}, \\quad \\text{ARDE Lag} = \\frac{R(W_1) - R(W_2)}{R(W_1)}$."
    },
    "sensordeepmicromachining_l4_q2": {
        "correct": 2,
        "exp": "Quantitative modeling of Fluorocarbon Polymer Deposition Kinetics relies on rigorous device physics described by the governing relationship $R_{\\text{etch}}(D, W) = R_0 \\frac{1}{1 + \\alpha \\frac{D}{W}}, \\quad \\text{ARDE Lag} = \\frac{R(W_1) - R(W_2)}{R(W_1)}$."
    },
    "sensordeepmicromachining_l4_q3": {
        "correct": 3,
        "exp": "Quantitative modeling of Ion Scattering at Tapered Trench Sidewalls relies on rigorous device physics described by the governing relationship $R_{\\text{etch}}(D, W) = R_0 \\frac{1}{1 + \\alpha \\frac{D}{W}}, \\quad \\text{ARDE Lag} = \\frac{R(W_1) - R(W_2)}{R(W_1)}$."
    },
    "sensordeepmicromachining_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Pulsed-Bias DRIE for Zero-Footing Release requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "sensordeepmicromachining_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Ultra-High Rate DRIE (>30\u00b5m/min) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "sensordeepmicromachining_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Optical Emission Spectroscopy (OES) Endpoint Tracking requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "sensordeepmicromachining_l6_q1": {
        "correct": 1,
        "exp": "Leading fabs qualify Automated Scallop Elimination (Thermal Oxidation Smoothing) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "sensordeepmicromachining_l6_q2": {
        "correct": 2,
        "exp": "Leading fabs qualify Through-Silicon Via (TSV) 400\u00b5m Deep DRIE using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "sensordeepmicromachining_l6_q3": {
        "correct": 1,
        "exp": "Leading fabs qualify AEC-Q100 Mechanical Durability of Etched Sidewalls using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "sensordeepmicromachining_l7_q1": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Atomic Layer Etching (ALE) for Nanoscale Resonators push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "sensordeepmicromachining_l7_q2": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Non-Silicon Deep Etching (Fused Silica, SiC) push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "sensordeepmicromachining_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in Distinguished Fellow Honors in Deep Micromachining push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Deep Silicon Micromachining Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 1."
    },
    "2": {
        "title": "Deep Silicon Micromachining Transducer Architectures Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 2."
    },
    "3": {
        "title": "Deep Silicon Micromachining Materials & Processing Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 3."
    },
    "4": {
        "title": "Deep Silicon Micromachining Transducer Physics Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 4."
    },
    "5": {
        "title": "Deep Silicon Micromachining Unit Process Integration Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 5."
    },
    "6": {
        "title": "Deep Silicon Micromachining Sensor ASICs & Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 6."
    },
    "7": {
        "title": "Deep Silicon Micromachining Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Deep Silicon Micromachining at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfssnrdrie11' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-SNR-DRIE-112-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_sensordeepmicromachining_1() {

                    var c1 = parseFloat(document.getElementById('sensordeepmicromachining_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('sensordeepmicromachining_l1_c2').value);
                    var res = (c1 * 0.92 + c2 * 2.4).toFixed(2);
                    document.getElementById('sensordeepmicromachining_l1_r1').innerText = res + ' Metric Units';
                    document.getElementById('sensordeepmicromachining_l1_r2').innerText = res > 50 ? 'High Sensitivity / Low Noise' : 'Standard Baseline Response';
                
}
function updateLab_sensordeepmicromachining_2() {

                    var c1 = parseFloat(document.getElementById('sensordeepmicromachining_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('sensordeepmicromachining_l2_c2').value);
                    var res = (c1 * 0.92 + c2 * 2.4).toFixed(2);
                    document.getElementById('sensordeepmicromachining_l2_r1').innerText = res + ' Metric Units';
                    document.getElementById('sensordeepmicromachining_l2_r2').innerText = res > 50 ? 'High Sensitivity / Low Noise' : 'Standard Baseline Response';
                
}
function updateLab_sensordeepmicromachining_3() {

                    var c1 = parseFloat(document.getElementById('sensordeepmicromachining_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('sensordeepmicromachining_l3_c2').value);
                    var res = (c1 * 0.92 + c2 * 2.4).toFixed(2);
                    document.getElementById('sensordeepmicromachining_l3_r1').innerText = res + ' Metric Units';
                    document.getElementById('sensordeepmicromachining_l3_r2').innerText = res > 50 ? 'High Sensitivity / Low Noise' : 'Standard Baseline Response';
                
}
function updateLab_sensordeepmicromachining_4() {

                    var c1 = parseFloat(document.getElementById('sensordeepmicromachining_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('sensordeepmicromachining_l4_c2').value);
                    var res = (c1 * 0.92 + c2 * 2.4).toFixed(2);
                    document.getElementById('sensordeepmicromachining_l4_r1').innerText = res + ' Metric Units';
                    document.getElementById('sensordeepmicromachining_l4_r2').innerText = res > 50 ? 'High Sensitivity / Low Noise' : 'Standard Baseline Response';
                
}
function updateLab_sensordeepmicromachining_5() {

                    var c1 = parseFloat(document.getElementById('sensordeepmicromachining_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('sensordeepmicromachining_l5_c2').value);
                    var res = (c1 * 0.92 + c2 * 2.4).toFixed(2);
                    document.getElementById('sensordeepmicromachining_l5_r1').innerText = res + ' Metric Units';
                    document.getElementById('sensordeepmicromachining_l5_r2').innerText = res > 50 ? 'High Sensitivity / Low Noise' : 'Standard Baseline Response';
                
}
function updateLab_sensordeepmicromachining_6() {

                    var c1 = parseFloat(document.getElementById('sensordeepmicromachining_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('sensordeepmicromachining_l6_c2').value);
                    var res = (c1 * 0.92 + c2 * 2.4).toFixed(2);
                    document.getElementById('sensordeepmicromachining_l6_r1').innerText = res + ' Metric Units';
                    document.getElementById('sensordeepmicromachining_l6_r2').innerText = res > 50 ? 'High Sensitivity / Low Noise' : 'Standard Baseline Response';
                
}
function updateLab_sensordeepmicromachining_7() {

                    var c1 = parseFloat(document.getElementById('sensordeepmicromachining_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('sensordeepmicromachining_l7_c2').value);
                    var res = (c1 * 0.92 + c2 * 2.4).toFixed(2);
                    document.getElementById('sensordeepmicromachining_l7_r1').innerText = res + ' Metric Units';
                    document.getElementById('sensordeepmicromachining_l7_r2').innerText = res > 50 ? 'High Sensitivity / Low Noise' : 'Standard Baseline Response';
                
}

// Initial setup on load
document.addEventListener('DOMContentLoaded', function() {
    renderMath();
    window.addEventListener('load', renderMath);
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 40) {
            renderMath();
            if (typeof katex !== 'undefined' || mathRetries > 40) {
                clearInterval(mathInterval);
            }
        }
    }, 150);
    updateLab_sensordeepmicromachining_1();
    updateLab_sensordeepmicromachining_2();
    updateLab_sensordeepmicromachining_3();
    updateLab_sensordeepmicromachining_4();
    updateLab_sensordeepmicromachining_5();
    updateLab_sensordeepmicromachining_6();
    updateLab_sensordeepmicromachining_7();
    
    var hash = window.location.hash;
    if (hash && hash.startsWith('#level-')) {
        var lvl = parseInt(hash.replace('#level-', ''), 10);
        if (lvl >= 1 && lvl <= 7) {
            switchLevel(lvl);
        }
    }
});
</script>
<footer class="cfs2-ftr">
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
