<?php
// CFS Prompt Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Prompt Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Prompt Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The scientific discipline of programming large language models through structured natural language, in-context demonstrations, reasoning scaffolds, schema-constrained grammars, and programmatic DSPy teleprompter optimization.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/promptengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Prompt Engineering | CFS Masterclasses">
    <meta property="og:description" content="The scientific discipline of programming large language models through structured natural language, in-context demonstrations, reasoning scaffolds, schema-constrained grammars, and programmatic DSPy teleprompter optimization.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/promptengineering.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=3">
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
<style id="cfs-code-pill">.module-card code,.lab-subtitle code,.level-subtitle code,.hero code,.quiz-box code{background:#1b1f1a;color:#b8e66b;border:1px solid #2e382a;border-radius:4px;padding:1px 5px;font-size:.88em;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}</style>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php" style="color: #76b900; font-weight: 700;">Prompt <span class="univ-badge">Active</span></a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From In-Context Learning Primitives to Self-Refining Multi-Agent Cognitive Orchestration
    </div>
    <h1>Prompt Engineering</h1>
    <p>The scientific discipline of programming large language models through structured natural language, in-context demonstrations, reasoning scaffolds, schema-constrained grammars, and programmatic DSPy teleprompter optimization.</p>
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

<!-- LEVEL 1: TALKING TO SMART MACHINES -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Talking to Smart Machines</div>
            <div class="level-subtitle">Discover how words become computer code, how to give crystal-clear instructions to AI, and how small word choices change everything.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is a Prompt?</h3>
                <p>When you talk to an Artificial Intelligence like ChatGPT or Claude, the message you type is called a prompt. Think of a prompt as a special recipe: if you forget to list the ingredients or steps, the cake won't taste right!</p>
                <p>A great prompt has three main parts: 1) Who the AI should act like (its role), 2) What task it must accomplish, and 3) How you want the final answer formatted.</p>
                <ul>
                    <li><strong>Prompt:</strong> The text instruction given to an AI model to guide its response.</li><li><strong>Context:</strong> Background information provided to help the AI understand the situation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Prompt} = \text{Role} + \text{Context} + \text{Instruction} + \text{Output Format}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Being Clear and Specific</h3>
                <p>If you ask an AI: 'Write about cars,' it might write a poem, a history report, or a repair manual. But if you ask: 'Write 3 bullet points explaining how an electric car motor works for an 8-year-old,' it knows exactly what to do!</p>
                <p>The clearer and more detailed your constraints are, the better the AI can help you.</p>
                <ul>
                    <li><strong>Constraint:</strong> A rule or limit you set (e.g., 'under 50 words', 'in Spanish', 'rhyming').</li><li><strong>Ambiguity:</strong> Vague instructions that leave the AI guessing your true intent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Output Quality} \propto \frac{\text{Clarity} \times \text{Constraints}}{\text{Ambiguity}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Roles and Personas</h3>
                <p>You can tell the AI to wear different 'hats'! Asking it to 'Act as a NASA astronaut' will make its answers sound adventurous and scientific, while 'Act as a pirate' will make it talk about treasure maps.</p>
                <p>Setting a persona primes the AI's vast vocabulary to pick words and knowledge appropriate for that exact subject.</p>
                <ul>
                    <li><strong>System Persona:</strong> Assigning a domain identity to focus the AI's style and reasoning.</li><li><strong>Tone Setting:</strong> Instructing the AI to be formal, friendly, humorous, or analytical.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{Words} \mid \text{Persona = Expert}) \gg P(\text{Words} \mid \text{Generic Prompt})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Prompt Specificity & Constraint Simulator</div>
            <div class="lab-subtitle">Observe how adding role, constraints, and format boosts the estimated prompt clarity score.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Define Expert Persona</span><span class="ctrl-val" id="has_role_l1_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="has_role_l1" min="0" max="1" step="1" value="1" oninput="document.getElementById('has_role_l1_val').innerText = this.value + ''; updateLab_promptengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Specify Output Format</span><span class="ctrl-val" id="has_format_l1_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="has_format_l1" min="0" max="1" step="1" value="1" oninput="document.getElementById('has_format_l1_val').innerText = this.value + ''; updateLab_promptengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Add Length/Style Constraints</span><span class="ctrl-val" id="has_constraint_l1_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="has_constraint_l1" min="0" max="1" step="1" value="1" oninput="document.getElementById('has_constraint_l1_val').innerText = this.value + ''; updateLab_promptengineering_1();">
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
                <div class="ro-label">Prompt Quality Score</div>
                <div class="ro-val" id="clarity_score_l1">95/100</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Expected AI Response Behavior</div>
                <div class="ro-val" id="ai_behavior_l1">Highly Deterministic & Precise</div>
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
        <div class="quiz-q-wrap" id="q-promptengineering_l1_q1">
            <div class="quiz-q-text">What are the four essential building blocks of an effective prompt?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q1', 0)">A) Role, Context, Instruction, and Output Format</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q1', 1)">B) Nouns, Verbs, Adjectives, and Punctuation</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q1', 2)">C) Username, Password, URL, and Date</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q1', 3)">D) HTML, CSS, JavaScript, and PHP</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l1_q2">
            <div class="quiz-q-text">Why does setting a persona like 'Act as a Senior Semiconductor Physicist' improve technical answers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q2', 0)">A) It steers the LLM probability distribution toward specialized technical vocabulary and rigorous concepts</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q2', 1)">B) It unlocks secret private files on the internet</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q2', 2)">C) It speeds up the user's internet connection</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q2', 3)">D) It makes the computer consume less electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l1_q3">
            <div class="quiz-q-text">Which of the following is an example of a negative constraint in prompting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q3', 0)">A) 'Do not include any conversational filler or introductory remarks'</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q3', 1)">B) 'Please write a long essay'</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q3', 2)">C) 'Use lots of exclamation marks!'</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l1_q3', 3)">D) 'Tell me your favorite color'</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Prompt Crafting Certificate</h4>
            <p>Conferred for foundational competence in prompt decomposition, persona assignment, constraint specification, and clarity optimization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspte1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: FEW-SHOT IN-CONTEXT LEARNING -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Few-Shot In-Context Learning</div>
            <div class="level-subtitle">Zero-shot vs few-shot prompting, demonstration selection, format imitation, and delimiter tagging.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Zero-Shot vs Few-Shot Prompting</h3>
                <p>When you ask a model to solve a problem with no examples, that is Zero-Shot prompting. The model relies entirely on pre-trained parametric memory.</p>
                <p>Few-Shot prompting provides 2 to 5 exemplary input-output pairs inside the prompt. Rather than updating weights via gradient descent, the model adapts in real time through In-Context Learning, dramatically improving accuracy on tricky classification or formatting tasks.</p>
                <ul>
                    <li><strong>Zero-Shot:</strong> Asking a model to execute a task purely from textual descriptions.</li><li><strong>Few-Shot ($k$-shot):</strong> Prepending $k$ concrete demonstration examples before the final query.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{D}_{k\text{-shot}} = \{(x_1, y_1), (x_2, y_2), \dots, (x_k, y_k)\}, \quad \text{Query: } x_{k+1} \to \hat{y}_{k+1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Demonstration Selection & Ordering Bias</h3>
                <p>Research demonstrates that LLMs are surprisingly sensitive to the order and balance of few-shot examples. If all examples show 'Positive' sentiment, the model exhibits a strong positive class bias on ambiguous inputs.</p>
                <p>Recency bias also occurs: the model tends to imitate the format and classification of the final demonstration. Practicing prompt engineers balance classes and order examples logically from simple to edge-case.</p>
                <ul>
                    <li><strong>Class Imbalance Bias:</strong> Skewing outputs toward the most frequent demonstration label.</li><li><strong>Recency Bias:</strong> Over-weighting characteristics of the final example in the prompt.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(y = c \mid \mathbf{x}) \propto \frac{k_c}{k} \quad (\text{Demonstration Prior Bias})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Delimiters and Structural Isolation</h3>
                <p>To prevent the model from getting confused between instructions, user input, and examples, engineers use distinct Delimiters: triple backticks (```), XML tags (<code>&lt;context&gt;</code>, <code>&lt;query&gt;</code>), or markdown headings.</p>
                <p>XML tags are especially powerful in modern frontier models (Claude, GPT-4), allowing the model to parse nested hierarchical data with near-zero confusion.</p>
                <ul>
                    <li><strong>Delimiters:</strong> Visual characters or tags isolating distinct sections of the prompt payload.</li><li><strong>Prompt Injection Defense:</strong> Isolating untrusted user input inside <code>&lt;user_input&gt;</code> tags.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Prompt} = \texttt{<system>} \dots \texttt{</system><examples>} \dots \texttt{</examples><query>} \mathbf{x} \texttt{</query>}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Few-Shot Accuracy & Demonstration Scale Lab</div>
            <div class="lab-subtitle">Simulate task accuracy improvement as few-shot demonstration count $k$ increases from 0 to 8.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Few-Shot Examples ($k$)</span><span class="ctrl-val" id="k_shots_l2_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="k_shots_l2" min="0" max="8" step="1" value="3" oninput="document.getElementById('k_shots_l2_val').innerText = this.value + ''; updateLab_promptengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Task Ambiguity Level</span><span class="ctrl-val" id="task_diff_l2_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="task_diff_l2" min="1" max="3" step="1" value="2" oninput="document.getElementById('task_diff_l2_val').innerText = this.value + ''; updateLab_promptengineering_2();">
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
                <div class="ro-label">Simulated Task Accuracy</div>
                <div class="ro-val" id="acc_out_l2">86.5%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Prompt Token Overhead</div>
                <div class="ro-val" id="token_cost_l2">+450 tokens</div>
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
        <div class="quiz-q-wrap" id="q-promptengineering_l2_q1">
            <div class="quiz-q-text">What is the primary benefit of Few-Shot prompting over Zero-Shot prompting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q1', 0)">A) It demonstrates the exact formatting, reasoning tone, and edge-case handling through concrete examples</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q1', 1)">B) It permanently trains the model's neural weights on GPU clusters</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q1', 2)">C) It reduces the cost of API calls to zero</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q1', 3)">D) It makes the LLM run without internet access</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l2_q2">
            <div class="quiz-q-text">Why are XML tags like <code>&lt;context&gt;</code> and <code>&lt;instructions&gt;</code> widely recommended in prompt engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q2', 0)">A) They clearly demarcate semantic boundaries, preventing the model from confusing instructions with payload data</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q2', 1)">B) They make prompts render in bright colors</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q2', 2)">C) They convert the prompt into a web browser page</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q2', 3)">D) They are required by the Python programming language</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l2_q3">
            <div class="quiz-q-text">What is 'recency bias' in few-shot prompting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q3', 0)">A) The tendency of LLMs to disproportionately copy the format or label of the very last example in the prompt</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q3', 1)">B) The model refusing to answer questions about the year 2026</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q3', 2)">C) When the model's API server was rebooted recently</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l2_q3', 3)">D) Forgetting what was trained during pre-training</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Few-Shot & In-Context Learning Specialist</h4>
            <p>Conferred for competence in zero/few-shot architectures, demonstration curation, class balance optimization, and XML delimiter isolation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspte2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CHAIN-OF-THOUGHT & REASONING SCAFFOLDS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Chain-of-Thought & Reasoning Scaffolds</div>
            <div class="level-subtitle">Step-by-step reasoning, zero-shot CoT ('Let's think step by step'), self-consistency sampling, and scratchpad methods.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Chain-of-Thought (CoT) Revolution</h3>
                <p>When prompted to answer complex math or logic puzzles directly, LLMs frequently fail because they must generate the final token in a single forward pass with fixed compute per token.</p>
                <p>Wei et al. (2022) discovered Chain-of-Thought (CoT) prompting: by instructing the model to verbalize its intermediate reasoning steps before giving the answer, performance on arithmetic and symbolic reasoning skyrockets. The model uses its own generated reasoning tokens as an external computational working memory!</p>
                <ul>
                    <li><strong>Zero-Shot CoT:</strong> Simply appending 'Let\'s think step by step.' triggers emergent multi-step deduction.</li><li><strong>Working Memory Tokens:</strong> Intermediate tokens expand effective test-time compute.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{P}(\text{Answer} \mid \text{Prompt}, \text{Reasoning Steps}) \gg \text{P}(\text{Answer} \mid \text{Prompt})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Self-Consistency & Majority Voting</h3>
                <p>A single Chain-of-Thought path can still derail due to a small arithmetic slip. Wang et al. (2022) introduced Self-Consistency: instead of taking a single greedy decode (temperature $T = 0$), sample multiple diverse reasoning paths at $T = 0.7$.</p>
                <p>The final answer is selected via majority vote across all sampled reasoning chains: $\hat{y} = \arg\max_c \sum_{i=1}^M \mathbb{I}(y_i = c)$. Correct reasoning paths typically converge on the same answer, while hallucinated errors disperse randomly.</p>
                <ul>
                    <li><strong>Temperature Sampling:</strong> Introducing token diversity to explore alternative reasoning branches.</li><li><strong>Majority Quorum:</strong> Selecting the modal consensus answer across $M$ parallel generations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{y}_{\text{SC}} = \arg\max_{c \in \mathcal{C}} \sum_{m=1}^M \mathbb{I}(\text{ExtractAnswer}(\text{Chain}_m) == c)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Least-to-Most & Decomposition Prompting</h3>
                <p>For multi-stage problems that overwhelm standard CoT, Least-to-Most prompting first prompts the model to decompose the problem into an ordered list of smaller sub-questions.</p>
                <p>The model then solves each sub-question sequentially, passing the answers of earlier sub-problems as context into subsequent prompts until the master challenge is resolved.</p>
                <ul>
                    <li><strong>Sub-Problem Decomposition:</strong> Breaking complex monolithic queries into ordered DAG sub-tasks.</li><li><strong>Contextual Chaining:</strong> Feeding sub-task solutions forward into subsequent query prompts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q \to \{q_1, q_2, \dots, q_k\}, \quad a_i = \text{LLM}(q_i \mid q_1, a_1, \dots, q_{i-1}, a_{i-1})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Self-Consistency Majority Vote Simulator</div>
            <div class="lab-subtitle">Observe how ensemble majority voting across $M$ reasoning chains suppresses random arithmetic mistakes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reasoning Chains Sampled ($M$)</span><span class="ctrl-val" id="chain_count_l3_val">7</span></div>
                    <input type="range" class="ctrl-slider" id="chain_count_l3" min="1" max="15" step="2" value="7" oninput="document.getElementById('chain_count_l3_val').innerText = this.value + ''; updateLab_promptengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Individual Chain Accuracy (%)</span><span class="ctrl-val" id="chain_acc_l3_val">65</span></div>
                    <input type="range" class="ctrl-slider" id="chain_acc_l3" min="50" max="85" step="5" value="65" oninput="document.getElementById('chain_acc_l3_val').innerText = this.value + ''; updateLab_promptengineering_3();">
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
                <div class="ro-label">Consensus Answer Accuracy</div>
                <div class="ro-val" id="ensemble_acc_l3">82.5%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Expected Winning Margin</div>
                <div class="ro-val" id="vote_margin_l3">5 vs 2 votes</div>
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
        <div class="quiz-q-wrap" id="q-promptengineering_l3_q1">
            <div class="quiz-q-text">Why does Chain-of-Thought (CoT) prompting drastically boost performance on multi-step reasoning tasks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q1', 0)">A) It allocates test-time computation by allowing the model to generate intermediate working-memory tokens before committing to an answer</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q1', 1)">B) It downloads a calculator plugin automatically</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q1', 2)">C) It increases GPU clock speeds</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q1', 3)">D) It compresses the prompt into fewer bits</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l3_q2">
            <div class="quiz-q-text">How does Self-Consistency improve on standard greedy Chain-of-Thought decoding?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q2', 0)">A) Samples multiple diverse reasoning chains and selects the final answer via majority consensus voting</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q2', 1)">B) Checks grammar using a spelling dictionary</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q2', 2)">C) Translates the prompt into French and back into English</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q2', 3)">D) Forces the output length to be exactly 100 tokens</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l3_q3">
            <div class="quiz-q-text">What famous 6-word phrase was discovered to trigger emergent Zero-Shot Chain-of-Thought reasoning in LLMs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q3', 0)">A) 'Let\'s think step by step.'</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q3', 1)">B) 'Give me the final answer immediately.'</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q3', 2)">C) 'Do not make any mistakes.'</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l3_q3', 3)">D) 'Answer as fast as possible.'</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Chain-of-Thought & Cognitive Scaffolding Specialist</h4>
            <p>Conferred for mastery of zero-shot CoT activation, self-consistency majority quorum sampling, and least-to-most hierarchical query decomposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspte3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: STRUCTURED OUTPUT & GRAMMAR-CONSTRAINED DECODING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Structured Output & Grammar-Constrained Decoding</div>
            <div class="level-subtitle">JSON Schema enforcement, Pydantic validation, context-free grammars (GBNF), tool call prompt syntax, and regex steering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>JSON Mode & Schema Contracts</h3>
                <p>When integrating LLMs into software pipelines, natural language output is unusable: a single misplaced word breaks downstream JSON parsers. Engineers enforce strict schema contracts using JSON Schema definitions.</p>
                <p>Modern APIs allow developers to pass explicit JSON Schemas (e.g. generated via Python Pydantic models). The prompt instructs the model to conform strictly to the target keys, types, and required fields.</p>
                <ul>
                    <li><strong>Schema Enforcement:</strong> Defining allowed object keys, data types (integer, string, boolean), and enum constraints.</li><li><strong>Pydantic BaseModel:</strong> Generating JSON schemas programmatically and validating model response payloads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Response} \in \mathcal{L}(\text{Schema}) \implies \text{Valid JSON Parse Guaranteed}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Grammar-Constrained Decoding (CFG)</h3>
                <p>Prompting alone cannot guarantee 100.00% syntactically valid JSON. Constrained decoding operates at the token logit level: before each token is sampled, a Context-Free Grammar (CFG) or regex mask sets the logits of all illegal tokens to $-\infty$.</p>
                <p>Frameworks like llama.cpp (GBNF grammars), Outlines, and Guidance guarantee that the generated text is mathematically guaranteed to adhere to JSON or SQL syntax with zero parse errors.</p>
                <ul>
                    <li><strong>Logit Masking:</strong> Setting $z_i = -\infty$ for tokens that violate grammar rules at current parse state.</li><li><strong>Zero Parse Errors:</strong> Guarantees 100% syntactic validity without post-hoc regex fixing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$z_i' = \begin{cases} z_i & \text{if token } i \in \text{ValidTokens}(\text{State}) \\ -\infty & \text{otherwise} \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Tool Calling & Function Signatures</h3>
                <p>Tool calling (function calling) transforms LLMs from passive text generators into active agent controllers. Tools are described in prompts with standard JSON schema specifications including function name, description, and parameter signatures.</p>
                <p>When the model determines external data or action is needed (e.g. <code>get_weather(city='Tokyo')</code> or <code>search_database(query='...')</code>), it outputs a structured tool invocation object, pauses generation, and waits for the environment return value.</p>
                <ul>
                    <li><strong>Tool Declaration:</strong> Providing parameter descriptions and types in the system prompt.</li><li><strong>ReAct Pattern:</strong> Interleaving Thought $\rightarrow$ Action (Tool Call) $\rightarrow$ Observation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Agent Step} = \text{Thought} \to \text{ToolCall}(f, \mathbf{args}) \to \text{Observation}(y) \to \text{Thought}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Logit Masking & Constrained Grammar Simulator</div>
            <div class="lab-subtitle">Simulate logit masking during JSON decoding to observe how illegal syntactic tokens are filtered.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Current Parse State</span><span class="ctrl-val" id="parse_state_l4_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="parse_state_l4" min="0" max="2" step="1" value="1" oninput="document.getElementById('parse_state_l4_val').innerText = this.value + ''; updateLab_promptengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Grammar Constraint Active</span><span class="ctrl-val" id="strict_mode_l4_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="strict_mode_l4" min="0" max="1" step="1" value="1" oninput="document.getElementById('strict_mode_l4_val').innerText = this.value + ''; updateLab_promptengineering_4();">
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
                <div class="ro-label">Allowed Next Tokens</div>
                <div class="ro-val" id="valid_tokens_l4">[":", "Whitespace"]</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Parse Failure Rate</div>
                <div class="ro-val" id="parse_fail_l4">0.00% (Guaranteed Valid)</div>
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
        <div class="quiz-q-wrap" id="q-promptengineering_l4_q1">
            <div class="quiz-q-text">How does Grammar-Constrained Decoding (such as Outlines or GBNF) guarantee 100% syntactically valid JSON?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q1', 0)">A) It masks the logits of all tokens that would violate the grammar state machine to $-\infty$ prior to sampling</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q1', 1)">B) It asks the user to retype incorrect characters</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q1', 2)">C) It runs the prompt through Google Translate</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q1', 3)">D) It trains the model for 10 additional epochs</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l4_q2">
            <div class="quiz-q-text">What is the ReAct paradigm in agentic prompting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q2', 0)">A) Interleaving Reasoning ('Thought'), Execution ('Action' tool call), and Feedback ('Observation')</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q2', 1)">B) Reacting emotionally to user questions</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q2', 2)">C) Using Facebook's React web development framework</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q2', 3)">D) Rerunning the prompt until the user is happy</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l4_q3">
            <div class="quiz-q-text">Why is Pydantic widely utilized for defining tool call schemas and structured outputs in Python LLM systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q3', 0)">A) It auto-generates compliant JSON Schemas and provides runtime type validation and serialization</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q3', 1)">B) It translates Python into C++ code</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q3', 2)">C) It speeds up internet download bandwidth</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l4_q3', 3)">D) It makes neural networks run on the CPU without GPU</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Structured Output & Grammar Engineering Architect</h4>
            <p>Conferred for expertise in JSON Schema design, grammar-constrained CFG logit masking, Pydantic type validation, and ReAct tool-calling frameworks.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspte4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: RETRIEVAL-AUGMENTED GENERATION (RAG) PROMPTING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Retrieval-Augmented Generation (RAG) Prompting</div>
            <div class="level-subtitle">Query transformation, contextual compression, re-ranking prompts, lost-in-the-middle mitigation, and citation grounding.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The RAG Prompt Pipeline</h3>
                <p>Parametric knowledge in LLMs is static, expensive to update, and prone to hallucinations. Retrieval-Augmented Generation (RAG) dynamically retrieves external, authoritative documents from vector databases or web search and injects them directly into the context window.</p>
                <p>The RAG prompt instructs the model: 'Answer the question SOLELY based on the provided context documents. If the answer cannot be deduced from the context, state that you do not know.'</p>
                <ul>
                    <li><strong>Hallucination Suppression:</strong> Constraining the model to cite retrieved passages rather than guessing.</li><li><strong>Temporal Freshness:</strong> Providing real-time documents without retraining or fine-tuning weights.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(y \mid x) = \sum_{d \in \text{Top-}k} P(y \mid x, d) P(d \mid x) \quad (\text{RAG Formulation})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>The 'Lost in the Middle' Phenomenon</h3>
                <p>Liu et al. (2023) discovered a critical vulnerability in transformer attention: models are excellent at retrieving facts located at the very beginning or very end of long context windows, but their recall plummets when relevant facts reside in the middle.</p>
                <p>RAG prompt architects structure context defensively: retrieved chunks are re-ordered so that the most relevant documents appear at the absolute start or end of the context prompt, never buried in the center.</p>
                <ul>
                    <li><strong>U-Shaped Attention Curve:</strong> Higher retrieval recall at document boundaries ($k=1$ and $k=N$).</li><li><strong>Context Re-Ordering:</strong> Placing highest-scoring re-ranked chunks at the periphery of the prompt.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Recall}(d_i) \propto \begin{cases} \text{High} & \text{if } i \in \{1, 2\} \text{ or } i \in \{N-1, N\} \\ \text{Low} & \text{if } i \approx N/2 \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Query Transformation & Hypothetical Document Embeddings</h3>
                <p>Raw user queries are often terse, ambiguous, or poorly phrased for semantic vector search. Query transformation prompts rewrite user queries into multiple keyword variations or decompose compound questions.</p>
                <p>Hypothetical Document Embeddings (HyDE) prompts the LLM to generate a hypothetical answer first. Even if the answer has factual inaccuracies, its semantic embedding vector matches the vector space of true answering documents far better than a short query.</p>
                <ul>
                    <li><strong>HyDE Technique:</strong> Query $\to$ Generate Fake Answer $\to$ Embed Fake Answer $\to$ Retrieve True Documents.</li><li><strong>Sub-Query Decomposition:</strong> Breaking multi-hop questions into independent single-hop vector lookups.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{v}_{\text{search}} = \text{Embed}(\text{LLM}_{\text{hypothetical}}(q)) \xrightarrow{\text{kNN}} \text{True Chunk } d^*$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Context Chunk Re-ordering & Recall Lab</div>
            <div class="lab-subtitle">Observe how chunk placement in a 32K context window alters factual extraction accuracy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Key Fact Position in Context</span><span class="ctrl-val" id="chunk_pos_l5_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="chunk_pos_l5" min="0" max="100" step="10" value="50" oninput="document.getElementById('chunk_pos_l5_val').innerText = this.value + ''; updateLab_promptengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Total Context Size (k tokens)</span><span class="ctrl-val" id="ctx_size_l5_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="ctx_size_l5" min="4" max="64" step="4" value="32" oninput="document.getElementById('ctx_size_l5_val').innerText = this.value + ''; updateLab_promptengineering_5();">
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
                <div class="ro-label">Factual Extraction Recall</div>
                <div class="ro-val" id="recall_out_l5">54.2% (Lost in Middle)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Recommended Prompt Layout</div>
                <div class="ro-val" id="opt_strategy_l5">Shift chunk to Top 5% or Bottom 5%</div>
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
        <div class="quiz-q-wrap" id="q-promptengineering_l5_q1">
            <div class="quiz-q-text">What is the 'Lost in the Middle' phenomenon in LLM context processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q1', 0)">A) Models exhibit significantly lower factual recall for information situated in the middle of long prompts compared to the beginning or end</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q1', 1)">B) The middle layers of a neural network are accidentally pruned</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q1', 2)">C) The model stops generating text midway through a sentence</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q1', 3)">D) Database connections time out halfway through a query</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l5_q2">
            <div class="quiz-q-text">How does Hypothetical Document Embeddings (HyDE) improve semantic search retrieval?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q2', 0)">A) It generates a hypothetical answering document whose embedding is semantically closer to real document chunks than a raw query</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q2', 1)">B) It translates the document into hypothetical alien languages</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q2', 2)">C) It deletes all words that are not nouns</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q2', 3)">D) It searches through the database twice as many times</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l5_q3">
            <div class="quiz-q-text">Why is strict citation grounding important in enterprise RAG systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q3', 0)">A) It ensures the model attributes facts to verifiable source chunk IDs, enabling rapid auditability and suppressing hallucinations</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q3', 1)">B) It increases the price of API calls</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q3', 2)">C) It is required by the copyright office</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l5_q3', 3)">D) It makes text generate twice as fast</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: RAG Prompt Architecture & Knowledge Retrieval Specialist</h4>
            <p>Conferred for mastery of RAG prompt pipelines, 'lost-in-the-middle' re-ordering strategies, HyDE query expansion, and citation grounding protocols.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspte5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: PROGRAMMATIC PROMPT OPTIMIZATION & DSPY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Programmatic Prompt Optimization & DSPy</div>
            <div class="level-subtitle">DSPy signatures, MIPRO teleprompters, evolutionary prompt search, self-refining reflection, and automated metric evaluation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>From Manual Prompting to DSPy Programming</h3>
                <p>Manual prompt engineering is brittle: change the model from Claude to GPT-4, or modify the dataset, and hand-crafted prompts break. Stanford's DSPy (Demonstrate-Search-Predict) replaces string manipulation with declarative programming.</p>
                <p>In DSPy, developers define modular Signatures (<code>input -&gt; output</code>) and computational pipelines. Teleprompter optimizers then automatically synthesize instructions, select optimal few-shot demonstrations, and tune prefixes to maximize a downstream validation metric.</p>
                <ul>
                    <li><strong>DSPy Signature:</strong> Declarative input/output specification (e.g. <code>question, context -&gt; answer</code>).</li><li><strong>Teleprompter:</strong> Optimization algorithm that compiles and optimizes prompts programmatically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pipeline}(x) = \text{Module}_2(\text{Module}_1(x, \theta_{\text{prompt}_1}), \theta_{\text{prompt}_2})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>MIPRO & Multi-Prompt Optimization</h3>
                <p>MIPRO (Multi-Prompt Instruction Proposal and Bootstrap) uses a teacher LLM to generate diverse candidate instruction variants, generates few-shot candidate traces across the training set, and executes Bayesian optimization (TPE) over the joint space of instructions and demonstrations.</p>
                <p>This consistently beats human-engineered prompts by 10–25% accuracy across complex multi-hop reasoning tasks.</p>
                <ul>
                    <li><strong>Instruction Proposal:</strong> Teacher LLM generating diverse behavioral task descriptions.</li><li><strong>Bayesian Hyperparameter Search:</strong> Jointly searching combinatorial space of instructions and demonstrations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\theta^* = \arg\max_{\theta \in \Theta} \sum_{(x, y) \in \mathcal{D}_{\text{val}}} \text{Metric}(\text{Pipeline}(x; \theta), y)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Self-Reflection & Reflexion Loops</h3>
                <p>Reflexion (Shinn et al., 2023) equips agents with dynamic memory and self-reflection capability. When an agent fails an evaluation test or tool execution, it generates a verbal reflection analyzing why it failed.</p>
                <p>This reflection is appended into the agent's working memory buffer. On subsequent attempts, the prompt includes past reflections, allowing the agent to self-correct mistakes without weight fine-tuning.</p>
                <ul>
                    <li><strong>Verbal Self-Reflection:</strong> Textual analysis diagnosing failure modes and proposing corrective plans.</li><li><strong>Episodic Reflection Buffer:</strong> In-context memory accumulating lessons learned across multiple trajectory trials.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{t+1} = \text{Reflect}(Traj_t, \text{Score}_t), \quad \text{Prompt}_{t+1} = \{\text{Task}, R_1, \dots, R_t\}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">DSPy Teleprompter Optimization Simulator</div>
            <div class="lab-subtitle">Simulate metric gain as MIPRO Bayesian optimization evaluates candidate instructions and few-shot traces.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Optimization Trials (Candidates)</span><span class="ctrl-val" id="opt_trials_l6_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="opt_trials_l6" min="10" max="100" step="10" value="40" oninput="document.getElementById('opt_trials_l6_val').innerText = this.value + ''; updateLab_promptengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Baseline Manual Prompt Score (%)</span><span class="ctrl-val" id="base_metric_l6_val">65</span></div>
                    <input type="range" class="ctrl-slider" id="base_metric_l6" min="50" max="80" step="5" value="65" oninput="document.getElementById('base_metric_l6_val').innerText = this.value + ''; updateLab_promptengineering_6();">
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
                <div class="ro-label">Compiled DSPy Pipeline Metric</div>
                <div class="ro-val" id="opt_metric_l6">83.2%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Automated Performance Uplift</div>
                <div class="ro-val" id="metric_gain_l6">+18.2% vs Manual Prompt</div>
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
        <div class="quiz-q-wrap" id="q-promptengineering_l6_q1">
            <div class="quiz-q-text">What fundamental paradigm shift does Stanford's DSPy framework introduce to prompt engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q1', 0)">A) Replaces fragile manual prompt string hacking with declarative signatures and programmatic optimizer teleprompters</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q1', 1)">B) Replaces all LLMs with classical SQL databases</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q1', 2)">C) Eliminates the need for Python code</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q1', 3)">D) Converts natural language into Morse code</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l6_q2">
            <div class="quiz-q-text">How does the Reflexion framework enable agents to self-correct reasoning failures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q2', 0)">A) Generates verbal reflections diagnosing errors and appends them to episodic working memory for subsequent trials</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q2', 1)">B) Reboots the server whenever an error occurs</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q2', 2)">C) Deletes the user's account</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q2', 3)">D) Runs an antivirus scan on the hard drive</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l6_q3">
            <div class="quiz-q-text">What does MIPRO optimize simultaneously in a multi-stage DSPy pipeline?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q3', 0)">A) Both the natural language instructions and the selection of few-shot demonstration traces via Bayesian optimization</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q3', 1)">B) The physical voltage of the GPU cores</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q3', 2)">C) The screen brightness of the user's laptop</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l6_q3', 3)">D) The length of the ethernet cable</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Programmatic Prompt Optimization & DSPy Scientist</h4>
            <p>Conferred for advanced research mastery of DSPy signature pipelines, MIPRO Bayesian teleprompters, verbal self-reflection, and automated prompt compilation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspte6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS MULTI-AGENT COGNITIVE ORCHESTRATION -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Autonomous Multi-Agent Cognitive Orchestration</div>
            <div class="level-subtitle">Multi-agent debate protocols, adversarial red-teaming, prompt injection firewalls, meta-prompting, and self-evolving agent loops.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Multi-Agent Debate & Society of Mind</h3>
                <p>Single models are prone to cognitive blind spots and confirmation bias. Multi-Agent Debate protocols instantiate multiple independent model personas (e.g. Proponent, Skeptic, Domain Specialist, Referee) that critique each other's reasoning over multiple synchronized rounds.</p>
                <p>Du et al. (2023) showed that multi-agent debate reaches consensus on complex reasoning problems where individual models consistently fail, effectively mitigating hallucinations and groupthink through dialectical scrutiny.</p>
                <ul>
                    <li><strong>Dialectical Scrutiny:</strong> Forcing competing models to challenge premises and highlight hidden logical fallacies.</li><li><strong>Arbiter / Judge Model:</strong> Neutral model synthesizing debate rounds into an evidence-backed ruling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{M}_{\text{consensus}} = \text{Judge}\left(\bigoplus_{r=1}^R \big[\mathcal{M}_A^{(r)} \rightleftharpoons \mathcal{M}_B^{(r)}\big]\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Adversarial Robustness & Prompt Firewalls</h3>
                <p>Direct and indirect Prompt Injection attacks attempt to hijack agent control by embedding malicious instructions inside untrusted third-party data (emails, PDFs, webpages).</p>
                <p>Defense-in-depth requires architectural isolation: Dual-LLM architectures separate the untrusted data parser (Privilege Level 0) from the secure decision controller (Privilege Level 1). Input guardrails (NeMo Guardrails, Llama-Guard) scan tokens with vector classifiers before prompt assembly.</p>
                <ul>
                    <li><strong>Dual-LLM Architecture:</strong> Segregating untrusted data processing from privileged action execution.</li><li><strong>Indirect Prompt Injection:</strong> Exploiting data consumed by tools to overwrite system instructions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Trust}(\mathbf{x}) = \mathbb{I}(\text{GuardClassifier}(\mathbf{x}) == \text{Safe}) \land \text{PrivilegeLevel}(\text{Tool}) \le L$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Meta-Prompting & Self-Evolving Prompts</h3>
                <p>At the frontier of cognitive architecture, meta-prompts instruct an LLM to act as a system designer that observes execution logs, identifies edge-case failures, generates refined prompt architectures, and runs regression suites autonomously.</p>
                <p>This creates a closed-loop self-improving prompt foundry that operates continuously, refining its own cognitive instructions and safety guardrails without human intervention.</p>
                <ul>
                    <li><strong>Meta-Prompting:</strong> Prompting an LLM to design, test, and critique new prompt systems.</li><li><strong>Self-Evolving Loop:</strong> Autonomous cycle of failure discovery $\to$ prompt patch $\to$ benchmark verification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{P}_{t+1} = \text{MetaLLM}(\mathcal{P}_t, \text{ErrorLogs}_t, \text{BenchmarkSuite})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Multi-Agent Debate Convergence Simulator</div>
            <div class="lab-subtitle">Simulate hallucination suppression and truth convergence across multi-agent debate rounds.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Debating Agents Count</span><span class="ctrl-val" id="agents_l7_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="agents_l7" min="2" max="6" step="1" value="3" oninput="document.getElementById('agents_l7_val').innerText = this.value + ''; updateLab_promptengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Debate Rounds ($R$)</span><span class="ctrl-val" id="rounds_l7_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="rounds_l7" min="1" max="5" step="1" value="3" oninput="document.getElementById('rounds_l7_val').innerText = this.value + ''; updateLab_promptengineering_7();">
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
                <div class="ro-label">Residual Hallucination Probability</div>
                <div class="ro-val" id="halluc_out_l7">1.4%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Debate Consensus State</div>
                <div class="ro-val" id="consensus_l7">High-Confidence Dialectical Truth</div>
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
        <div class="quiz-q-wrap" id="q-promptengineering_l7_q1">
            <div class="quiz-q-text">Why does Multi-Agent Debate effectively suppress hallucinations compared to a single model generation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q1', 0)">A) Independent agent personas cross-examine arguments, highlight unsupported factual leaps, and reach dialectical consensus</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q1', 1)">B) It forces the GPU to run at a lower temperature</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q1', 2)">C) It converts all text into encrypted hashes</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q1', 3)">D) It requires human operators to approve each word</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l7_q2">
            <div class="quiz-q-text">What is an 'Indirect Prompt Injection' attack in an agentic LLM application?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q2', 0)">A) Malicious instructions embedded inside external third-party data (like web pages or emails) that hijack model behavior when retrieved</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q2', 1)">B) Unplugging the power cord of the server</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q2', 2)">C) Guessing the user's password</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q2', 3)">D) Typing with bad spelling</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-promptengineering_l7_q3">
            <div class="quiz-q-text">How does a Dual-LLM security architecture defend against prompt injection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q3', 0)">A) Separates untrusted data parsing (quarantined LLM) from privileged decision and tool execution (secure controller LLM)</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q3', 1)">B) Uses two monitors simultaneously</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q3', 2)">C) Requires two separate user accounts</button>                <button class="quiz-option" onclick="checkQuiz('promptengineering_l7_q3', 3)">D) Runs the same prompt twice and averages word lengths</button>
            </div>
            <div class="quiz-explanation" id="exp-promptengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Prompt Architecture & Cognitive In-Context Fellow</h4>
            <p>Conferred for lifetime visionary leadership in prompt engineering: from few-shot in-context learning to grammar-constrained decoding, DSPy teleprompter compilation, and autonomous multi-agent cognitive architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspte7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Prompt Architecture & Cognitive In-Context Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PTE-L1-00000000-VERIFIED</div>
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
    "promptengineering_l1_q1": {
        "correct": 0,
        "exp": "A robust prompt establishes who the model is (Role), the background situation (Context), the specific task (Instruction), and the target presentation (Output Format)."
    },
    "promptengineering_l1_q2": {
        "correct": 0,
        "exp": "Persona prompting conditions the model's conditional probabilities, prioritizing high-expertise tokens relevant to that domain."
    },
    "promptengineering_l1_q3": {
        "correct": 0,
        "exp": "Negative constraints explicitly forbid unwanted model behaviors or tokens, preventing conversational preamble."
    },
    "promptengineering_l2_q1": {
        "correct": 0,
        "exp": "Few-shot examples guide the model's in-context learning mechanism, establishing precise output formatting and boundary conditions."
    },
    "promptengineering_l2_q2": {
        "correct": 0,
        "exp": "XML tags provide structured hierarchical delimitation, significantly improving parsing accuracy and defending against prompt injection."
    },
    "promptengineering_l2_q3": {
        "correct": 0,
        "exp": "LLMs exhibit recency bias, showing higher probability of mimicking the structure, tone, or classification of the final demonstration."
    },
    "promptengineering_l3_q1": {
        "correct": 0,
        "exp": "Generating intermediate reasoning tokens expands computational depth per problem, allowing the autoregressive model to build upon its own verified intermediate conclusions."
    },
    "promptengineering_l3_q2": {
        "correct": 0,
        "exp": "Self-consistency generates multiple stochastic reasoning paths ($T > 0$) and aggregates the final answers via majority voting, filtering out idiosyncratic calculation slips."
    },
    "promptengineering_l3_q3": {
        "correct": 0,
        "exp": "Kojima et al. (2022) proved that adding 'Let\\'s think step by step.' immediately triggers step-by-step reasoning in zero-shot prompts."
    },
    "promptengineering_l4_q1": {
        "correct": 0,
        "exp": "Logit masking dynamically checks the current grammar state and sets the probability of all syntactically illegal candidate tokens to zero."
    },
    "promptengineering_l4_q2": {
        "correct": 0,
        "exp": "ReAct (Yao et al., 2022) combines reasoning traces ('Thought') and environment actions ('Action' tool call) followed by sensory input ('Observation')."
    },
    "promptengineering_l4_q3": {
        "correct": 0,
        "exp": "Pydantic generates standards-compliant JSON Schemas from Python class definitions and validates response objects against those strict typing rules."
    },
    "promptengineering_l5_q1": {
        "correct": 0,
        "exp": "Empirical evaluations prove that transformer attention prioritizes tokens near the prompt start and end, with dramatic drops in recall for middle tokens."
    },
    "promptengineering_l5_q2": {
        "correct": 0,
        "exp": "HyDE leverages the LLM to generate a speculative answer; embedding this document-length response matches actual knowledge base chunks better than short user questions."
    },
    "promptengineering_l5_q3": {
        "correct": 0,
        "exp": "Citation grounding forces the LLM to link every factual claim to a specific retrieved document chunk, facilitating human verification and audit trails."
    },
    "promptengineering_l6_q1": {
        "correct": 0,
        "exp": "DSPy treats prompting as an optimization problem, compiling high-level declarative module pipelines into optimal instructions and demonstrations."
    },
    "promptengineering_l6_q2": {
        "correct": 0,
        "exp": "Reflexion agents verbalize post-hoc self-critiques after failed trials, storing lessons in working memory to guide future actions."
    },
    "promptengineering_l6_q3": {
        "correct": 0,
        "exp": "MIPRO jointly explores the combinatorial space of task instructions and few-shot demonstration traces to maximize the target validation metric."
    },
    "promptengineering_l7_q1": {
        "correct": 0,
        "exp": "Multi-agent debate leverages adversarial scrutiny: errors and hallucinations made by one agent are scrutinized and challenged by opposing debaters before the final verdict."
    },
    "promptengineering_l7_q2": {
        "correct": 0,
        "exp": "Indirect prompt injection occurs when an agent ingests untrusted external data containing adversarial instructions intended to subvert the agent's core system prompt."
    },
    "promptengineering_l7_q3": {
        "correct": 0,
        "exp": "A Dual-LLM pattern establishes strict privilege boundaries, preventing untrusted input from directly executing privileged tool actions."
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
        "title": "Junior Prompt Crafting Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in prompt decomposition, persona assignment, constraint specification, and clarity optimization."
    },
    "2": {
        "title": "Few-Shot & In-Context Learning Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in zero/few-shot architectures, demonstration curation, class balance optimization, and XML delimiter isolation."
    },
    "3": {
        "title": "Chain-of-Thought & Cognitive Scaffolding Specialist",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of zero-shot CoT activation, self-consistency majority quorum sampling, and least-to-most hierarchical query decomposition."
    },
    "4": {
        "title": "Structured Output & Grammar Engineering Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for expertise in JSON Schema design, grammar-constrained CFG logit masking, Pydantic type validation, and ReAct tool-calling frameworks."
    },
    "5": {
        "title": "RAG Prompt Architecture & Knowledge Retrieval Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of RAG prompt pipelines, 'lost-in-the-middle' re-ordering strategies, HyDE query expansion, and citation grounding protocols."
    },
    "6": {
        "title": "Programmatic Prompt Optimization & DSPy Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of DSPy signature pipelines, MIPRO Bayesian teleprompters, verbal self-reflection, and automated prompt compilation."
    },
    "7": {
        "title": "Distinguished Prompt Architecture & Cognitive In-Context Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in prompt engineering: from few-shot in-context learning to grammar-constrained decoding, DSPy teleprompter compilation, and autonomous multi-agent cognitive architectures."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspte' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PTE-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_promptengineering_1() {

                        const r = parseFloat(document.getElementById('has_role_l1').value);
                        const f = parseFloat(document.getElementById('has_format_l1').value);
                        const c = parseFloat(document.getElementById('has_constraint_l1').value);
                        const score = 40 + (r * 20) + (f * 20) + (c * 20);
                        let behavior = 'Vague / Hallucination-Prone';
                        if (score >= 90) behavior = 'Highly Deterministic & Precise';
                        else if (score >= 70) behavior = 'Good with Minor Ambiguity';
                        else if (score >= 50) behavior = 'Moderate Variability';
                        document.getElementById('clarity_score_l1').textContent = score + '/100';
                        document.getElementById('ai_behavior_l1').textContent = behavior;
                    
}
function updateLab_promptengineering_2() {

                        const k = parseFloat(document.getElementById('k_shots_l2').value);
                        const diff = parseFloat(document.getElementById('task_diff_l2').value);
                        // Base zero-shot accuracy depends on difficulty
                        let base = 75 - (diff * 15);
                        // Diminishing returns logarithmic curve for k-shot
                        const uplift = 32 * (1 - Math.exp(-0.6 * k));
                        const acc = Math.min(98.5, (base + uplift)).toFixed(1);
                        const tokens = k * 150;
                        document.getElementById('acc_out_l2').textContent = acc + '%';
                        document.getElementById('token_cost_l2').textContent = '+' + tokens + ' tokens';
                    
}
function updateLab_promptengineering_3() {

                        const m = parseFloat(document.getElementById('chain_count_l3').value);
                        const p = parseFloat(document.getElementById('chain_acc_l3').value) / 100;
                        // Binomial cumulative majority probability sum from k = ceil(m/2) to m
                        const k_min = Math.ceil(m / 2);
                        function fact(n) { return n <= 1 ? 1 : n * fact(n - 1); }
                        function comb(n, k) { return fact(n) / (fact(k) * fact(n - k)); }
                        let p_maj = 0;
                        for (let k = k_min; k <= m; k++) {
                            p_maj += comb(m, k) * Math.pow(p, k) * Math.pow(1 - p, m - k);
                        }
                        const acc_str = (p_maj * 100).toFixed(1);
                        const win_votes = Math.round(m * p);
                        document.getElementById('ensemble_acc_l3').textContent = acc_str + '%';
                        document.getElementById('vote_margin_l3').textContent = win_votes + ' vs ' + (m - win_votes) + ' votes';
                    
}
function updateLab_promptengineering_4() {

                        const state = parseFloat(document.getElementById('parse_state_l4').value);
                        const strict = parseFloat(document.getElementById('strict_mode_l4').value);
                        let tokens = '';
                        if (state === 0) tokens = '["{", "Whitespace"] (Expect Object Open)';
                        else if (state === 1) tokens = '[":", "Whitespace"] (Expect Key-Value Colon)';
                        else tokens = '["}", ",", "Whitespace"] (Expect Comma or Close)';
                        let fail = '12.4% (Unconstrained Halting Risk)';
                        if (strict === 1) fail = '0.00% (Mathematically Guaranteed Valid)';
                        document.getElementById('valid_tokens_l4').textContent = tokens;
                        document.getElementById('parse_fail_l4').textContent = fail;
                    
}
function updateLab_promptengineering_5() {

                        const pos = parseFloat(document.getElementById('chunk_pos_l5').value);
                        const ctx = parseFloat(document.getElementById('ctx_size_l5').value);
                        // U-shaped curve centered at 50%
                        const dist_from_center = Math.abs(pos - 50); // 0 to 50
                        const base_recall = 50 + (dist_from_center * 0.95);
                        const penalty = (ctx / 64) * 15;
                        const recall = Math.max(30, Math.min(99, base_recall - penalty)).toFixed(1);
                        let strat = 'Optimal Placement';
                        if (pos >= 30 && pos <= 70) strat = 'Vulnerable: Shift chunk to Top 5% or Bottom 5%';
                        document.getElementById('recall_out_l5').textContent = recall + '%';
                        document.getElementById('opt_strategy_l5').textContent = strat;
                    
}
function updateLab_promptengineering_6() {

                        const trials = parseFloat(document.getElementById('opt_trials_l6').value);
                        const base = parseFloat(document.getElementById('base_metric_l6').value);
                        // Logarithmic improvement with trial count
                        const gain = (18 * (1 - Math.exp(-0.04 * trials))).toFixed(1);
                        const final_metric = (base + parseFloat(gain)).toFixed(1);
                        document.getElementById('opt_metric_l6').textContent = final_metric + '%';
                        document.getElementById('metric_gain_l6').textContent = '+' + gain + '% vs Manual Prompt';
                    
}
function updateLab_promptengineering_7() {

                        const a = parseFloat(document.getElementById('agents_l7').value);
                        const r = parseFloat(document.getElementById('rounds_l7').value);
                        // Exponential hallucination decay with rounds and agents
                        const decay = Math.pow(0.5, r) * Math.pow(0.7, a - 1);
                        const halluc = (decay * 18).toFixed(1);
                        let state = 'Converging';
                        if (halluc <= 2.0) state = 'High-Confidence Dialectical Truth';
                        else if (halluc <= 6.0) state = 'Moderate Consensus';
                        else state = 'Active Disagreement';
                        document.getElementById('halluc_out_l7').textContent = halluc + '%';
                        document.getElementById('consensus_l7').textContent = state;
                    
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
    updateLab_promptengineering_1();
    updateLab_promptengineering_2();
    updateLab_promptengineering_3();
    updateLab_promptengineering_4();
    updateLab_promptengineering_5();
    updateLab_promptengineering_6();
    updateLab_promptengineering_7();
    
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
