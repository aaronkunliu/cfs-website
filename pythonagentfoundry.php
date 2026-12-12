<?php
// CFS Python Agent Foundry
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Python Agent Foundry | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Python Agent Foundry: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete engineering of autonomous agentic systems in Python: ReAct loops, tool calling protocols, Pydantic data validation, stateful graphs (LangGraph), memory checkpointing, human-in-the-loop approvals, and multi-agent coordination topologies.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/pythonagentfoundry.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Python Agent Foundry | CFS Masterclasses">
    <meta property="og:description" content="The complete engineering of autonomous agentic systems in Python: ReAct loops, tool calling protocols, Pydantic data validation, stateful graphs (LangGraph), memory checkpointing, human-in-the-loop approvals, and multi-agent coordination topologies.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/pythonagentfoundry.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php" style="color: #76b900; font-weight: 700;">Agent Foundry <span class="univ-badge">Active</span></a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Prompt Chaining & Tool Use to Multi-Agent Swarms, LangGraph State Machines & Production Harnesses
    </div>
    <h1>Python Agent Foundry</h1>
    <p>The complete engineering of autonomous agentic systems in Python: ReAct loops, tool calling protocols, Pydantic data validation, stateful graphs (LangGraph), memory checkpointing, human-in-the-loop approvals, and multi-agent coordination topologies.</p>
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

<!-- LEVEL 1: WHAT IS AN AI AGENT? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What is an AI Agent?</div>
            <div class="level-subtitle">Discover how software programs can read, think, make choices, and use tools to solve tasks all on their own.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>From Chatbot to Autonomous Agent</h3>
                <p>A regular chatbot simply answers your questions using words it already knows. But an AI Agent is much more like a digital assistant with hands and eyes: it can look up the live weather, calculate math, run code, or browse a website to get things done.</p>
                <p>In Python, we write code that gives a large language model access to special functions called 'tools'. When the model realizes it doesn't know something, it calls a tool and uses the result to finish its mission!</p>
                <ul>
                    <li><strong>Passive Chatbot:</strong> Only generates text response based on training data.</li><li><strong>Active AI Agent:</strong> Follows a plan, interacts with the environment, and invokes tools.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Agent} = \text{LLM Reasoning Core} + \text{Memory} + \text{Tool Invocation}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Reason-and-Act Cycle</h3>
                <p>How does an agent solve a mystery? It uses a loop: first it Thinks about the user's request, then it Acts by picking a tool, and then it Observes the answer from that tool.</p>
                <p>If you ask: 'What is 384 multiplied by 927?', the agent thinks 'I should use my calculator tool', acts by sending <code>multiply(384, 927)</code>, observes <code>355968</code>, and tells you the final answer!</p>
                <ul>
                    <li><strong>Thought:</strong> The reasoning step where the agent explains what it needs to do.</li><li><strong>Action:</strong> Executing a Python function to interact with the external world.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thought} \longrightarrow \text{Action} \longrightarrow \text{Observation} \longrightarrow \text{Final Answer}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Safe Guardrails for Digital Agents</h3>
                <p>Giving a computer program the ability to run actions sounds exciting, but what if it accidentally deletes important files or buys 100 pizzas? We must build guardrails!</p>
                <p>Guardrails are rules programmed in Python that inspect every tool call before it happens. If an agent tries an action marked as dangerous, the guardrail stops it and asks a human for permission.</p>
                <ul>
                    <li><strong>Guardrail:</strong> Automated software filters that check safety, policy, and budget constraints.</li><li><strong>Human-in-the-Loop (HITL):</strong> Requiring human approval before executing irreversible actions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Safety Policy: } P(\text{Action Executed}) = \begin{cases} 1 & \text{if Policy Verified} \\ 0 & \text{if Flagged by Guardrail} \end{cases}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Elementary ReAct Decision Simulator</div>
            <div class="lab-subtitle">Simulate how a simple agent selects between internal knowledge vs invoking a specialized calculator tool based on prompt complexity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Query Math Complexity (Operations)</span><span class="ctrl-val" id="paf_comp_l1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="paf_comp_l1" min="1" max="10" step="1" value="3" oninput="document.getElementById('paf_comp_l1_val').innerText = this.value + ''; updateLab_pythonagentfoundry_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base LLM Confidence Threshold (%)</span><span class="ctrl-val" id="paf_conf_l1_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="paf_conf_l1" min="50" max="99" step="5" value="80" oninput="document.getElementById('paf_conf_l1_val').innerText = this.value + ''; updateLab_pythonagentfoundry_1();">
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
                <div class="ro-label">Selected Execution Mode</div>
                <div class="ro-val" id="paf_action_l1">Tool Invocation (Calculator)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Estimated Task Accuracy</div>
                <div class="ro-val" id="paf_acc_l1">99.8%</div>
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
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l1_q1">
            <div class="quiz-q-text">What distinguishes an autonomous AI agent from a standard passive language model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q1', 0)">A) An agent has a reasoning loop and the ability to call external tools and observe results</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q1', 1)">B) An agent has more parameters in its transformer neural network</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q1', 2)">C) An agent only runs on mobile phones without internet access</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q1', 3)">D) An agent cannot read user text</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l1_q2">
            <div class="quiz-q-text">In the standard ReAct framework, what is the correct cycle order?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q2', 0)">A) Thought -&gt; Action -&gt; Observation</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q2', 1)">B) Action -&gt; Action -&gt; Sleep</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q2', 2)">C) Observation -&gt; Crash -&gt; Reboot</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q2', 3)">D) Delete -&gt; Format -&gt; Retry</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l1_q3">
            <div class="quiz-q-text">Why is Human-in-the-Loop (HITL) crucial for high-risk agentic workflows?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q3', 0)">A) To intercept irreversible actions like payments or database deletions and verify safety</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q3', 1)">B) Because Python cannot run loops without a human typing every iteration</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q3', 2)">C) Because LLMs cannot output strings longer than 5 words</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l1_q3', 3)">D) To turn off the computer monitor</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Agent Craftsman</h4>
            <p>Demonstrates foundational comprehension of agentic loops, tool calling concepts, and interactive ReAct steps.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspaf1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TOOL CALLING AND STRUCTURED OUTPUTS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Tool Calling and Structured Outputs</div>
            <div class="level-subtitle">Harness Python functions, JSON schemas, and Pydantic models to give your agent typed tools and reliable structured answers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Function Calling via JSON Schemas</h3>
                <p>When an LLM calls a Python function, it doesn't execute the bytecode directly. Instead, modern APIs use function signatures converted into JSON Schemas: parameter names, types, descriptions, and required fields.</p>
                <p>The model outputs a valid JSON object matching the schema: <code>{"tool": "query_database", "arguments": {"table": "wafers", "id": 42}}</code>. Python parses this JSON and executes the function safely.</p>
                <ul>
                    <li><strong>JSON Schema:</strong> A standardized format describing expected input parameters for tool execution.</li><li><strong>Function Signature:</strong> Typed docstring specifying parameter types and return values.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Prompt} + \text{Tool Schemas} \xrightarrow{\text{LLM}} \{\text{'name'}: f, \text{'args'}: \vec{x}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Validating Data with Pydantic Models</h3>
                <p>LLMs can occasionally hallucinate strings instead of integers or miss mandatory fields. In Python, Pydantic is the gold standard for data validation and parsing.</p>
                <p>By inheriting from <code>pydantic.BaseModel</code>, we define strict classes: <code>class WaferInspection(BaseModel): wafer_id: int, defect_count: int, pass_status: bool</code>. Pydantic automatically validates the JSON output.</p>
                <ul>
                    <li><strong>BaseModel:</strong> Core Pydantic class enabling runtime type coercion and validation.</li><li><strong>ValidationError:</strong> Exception raised when LLM tool arguments fail schema constraints.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{JSON Output} \xrightarrow{\text{Pydantic Parse}} \begin{cases} \text{Valid Instance } M & \text{if Valid} \\ \text{ValidationError} & \text{Trigger Self-Correction} \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Building a Real Python Tool Registry</h3>
                <p>An agent foundry organizes tools into a registry or dictionary where keys are function names and values are callable Python functions. A decorator like <code>@tool</code> inspects function docstrings and type annotations.</p>
                <p>This allows developers to write normal Python functions: <code>def search_fab(query: str) -&gt; str: ...</code> and automatically expose them to the agent without manual JSON schema writing!</p>
                <ul>
                    <li><strong>Tool Registry:</strong> A hash map mapping string identifiers to callable Python routines.</li><li><strong>Reflection/Inspection:</strong> Using <code>inspect.signature()</code> to extract argument names and types at runtime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{R} = \{s_i \mapsto f_i\}_{i=1}^N, \quad f_i(\vec{x}) \in \text{Python Runtime}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Pydantic Schema Validation & Retry Lab</div>
            <div class="lab-subtitle">Simulate schema validation on synthetic LLM outputs and observe how automatic retry loops repair corrupted JSON types.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Synthesized LLM Format Error Rate (%)</span><span class="ctrl-val" id="paf_err_rate_l2_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="paf_err_rate_l2" min="0" max="50" step="5" value="20" oninput="document.getElementById('paf_err_rate_l2_val').innerText = this.value + ''; updateLab_pythonagentfoundry_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Max Automatic Correction Retries</span><span class="ctrl-val" id="paf_retries_l2_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="paf_retries_l2" min="1" max="5" step="1" value="3" oninput="document.getElementById('paf_retries_l2_val').innerText = this.value + ''; updateLab_pythonagentfoundry_2();">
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
                <div class="ro-label">Final Parse Success Rate</div>
                <div class="ro-val" id="paf_val_success_l2">99.2%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Average Call Latency (ms)</div>
                <div class="ro-val" id="paf_avg_latency_l2">420 ms</div>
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
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l2_q1">
            <div class="quiz-q-text">Why is Pydantic widely utilized in Python agent frameworks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q1', 0)">A) It parses and validates unstructured JSON strings into strongly typed Python objects with automatic error detection</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q1', 1)">B) It runs Python scripts faster than C++ binaries</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q1', 2)">C) It replaces the need for a Python interpreter</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q1', 3)">D) It generates 3D graphics for wafer fabs</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l2_q2">
            <div class="quiz-q-text">How does an agent API discover what arguments a Python tool requires?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q2', 0)">A) Through a JSON Schema describing property names, types, descriptions, and required fields</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q2', 1)">B) By reading the physical hard drive sectors</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q2', 2)">C) By compiling the Python file to machine assembly</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q2', 3)">D) By guessing randomly</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l2_q3">
            <div class="quiz-q-text">What should an agent harness do when a tool returns a ValidationError from Pydantic?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q3', 0)">A) Feed the validation error back into the prompt so the model can self-correct its JSON format</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q3', 1)">B) Immediately crash the entire operating system</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q3', 2)">C) Ignore the error and execute arbitrary memory instructions</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l2_q3', 3)">D) Delete the database</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Tool Calling & Schema Specialist</h4>
            <p>Certifies capability in designing typed tool registries, JSON schemas, Pydantic schemas, and validation retries.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspaf2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE REACT LOOP & MEMORY BUFFERS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The ReAct Loop & Memory Buffers</div>
            <div class="level-subtitle">Master the autonomous execution loop, sliding conversation buffers, and tool error recovery in native Python.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Constructing the Autonomous Loop</h3>
                <p>At the core of an agent is a <code>while</code> loop with a maximum iteration guard. In each iteration, the agent inspects the message history, invokes the LLM API, checks if the model produced a final answer or a tool call, executes the tool, and appends the result.</p>
                <p>If the model requests a tool call, we look up the function in our registry, invoke it inside a <code>try...except</code> block, and serialize the response into a <code>ToolMessage</code>. The loop repeats until <code>is_finished</code> is true.</p>
                <ul>
                    <li><strong>Max Iterations Guard:</strong> Prevents infinite loops and runaway API token consumption.</li><li><strong>Message History:</strong> List of SystemMessage, HumanMessage, AIMessage, and ToolMessage objects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{History}_{t+1} = \text{History}_t \cup \{m_{\text{AI}}, m_{\text{Tool}}\}, \quad t < T_{\max}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Context Window Management & Buffers</h3>
                <p>LLMs have a finite context window (e.g. 128k tokens). In long multi-step agent runs, tool outputs (like full web pages or database tables) can quickly exhaust context and degrade attention quality.</p>
                <p>We implement memory strategies: Sliding Window Memory (keeping only the last $k$ messages), Summarization Memory (compressing past steps into an executive briefing), and Token Pruning.</p>
                <ul>
                    <li><strong>Sliding Window:</strong> Retains only recent $k$ interactions, discarding oldest context.</li><li><strong>Summary Buffer:</strong> An LLM summarizes early conversational turns into a concise state prompt.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|\text{Tokens}(\text{History})| \le C_{\max} \implies \text{History}' = \text{Summarize}(\text{Past}) + \text{Recent}_k$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Graceful Tool Exception Handling</h3>
                <p>External APIs fail: database connections drop, rate limits hit 429 Too Many Requests, and web scrapers encounter 404 Not Found errors. An agent must never crash on tool failure.</p>
                <p>We wrap tool executions in a comprehensive exception handler that captures standard errors and returns a helpful natural language explanation: <code>"Error: Wafer ID 993 not found in MES database. Please verify the ID."</code>. The agent adapts and tries another query.</p>
                <ul>
                    <li><strong>Soft Failure:</strong> Returning error descriptions as tool observations rather than raising unhandled exceptions.</li><li><strong>Exponential Backoff:</strong> Retrying transient network errors with increasing delays.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{backoff}} = \min(t_{\max}, t_{\text{base}} \times 2^{\text{attempt}}) + \mathcal{U}(0, \delta)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Agent Token & Iteration Budget Simulator</div>
            <div class="lab-subtitle">Tune maximum loop iterations and sliding window history size to optimize task completion rate versus total prompt token cost.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Max Allowed Iterations ($T_{\max}$)</span><span class="ctrl-val" id="paf_iter_l3_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="paf_iter_l3" min="3" max="20" step="1" value="8" oninput="document.getElementById('paf_iter_l3_val').innerText = this.value + ''; updateLab_pythonagentfoundry_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sliding Window Size (Messages)</span><span class="ctrl-val" id="paf_window_l3_val">6</span></div>
                    <input type="range" class="ctrl-slider" id="paf_window_l3" min="2" max="16" step="2" value="6" oninput="document.getElementById('paf_window_l3_val').innerText = this.value + ''; updateLab_pythonagentfoundry_3();">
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
                <div class="ro-label">Autonomous Task Resolution</div>
                <div class="ro-val" id="paf_success_rate_l3">94.5%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Average Token Consumption</div>
                <div class="ro-val" id="paf_total_tokens_l3">4,820 Tokens</div>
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
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l3_q1">
            <div class="quiz-q-text">What is the primary risk of running an agent loop without a maximum iteration guard?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q1', 0)">A) The agent can enter an infinite reasoning loop, burning thousands of dollars in API credits</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q1', 1)">B) The Python interpreter will delete itself</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q1', 2)">C) The computer's CPU will catch on fire</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q1', 3)">D) The LLM will refuse to answer questions permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l3_q2">
            <div class="quiz-q-text">When a tool raises a <code>requests.exceptions.ConnectionError</code>, how should a robust agent handle it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q2', 0)">A) Catch the exception and format it as a ToolMessage stating the network issue so the agent can retry or adjust</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q2', 1)">B) Allow the entire application to terminate immediately</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q2', 2)">C) Delete the user prompt from history</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q2', 3)">D) Pretend the tool succeeded and invent fake data</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l3_q3">
            <div class="quiz-q-text">How does a sliding window memory buffer preserve model reasoning quality?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q3', 0)">A) It keeps prompt token length within optimal attention bounds by dropping obsolete ancient turns</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q3', 1)">B) It accelerates GPU clock speeds</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q3', 2)">C) It trains a new neural network on every turn</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l3_q3', 3)">D) It converts text into audio files</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: ReAct Loop & Memory Architect</h4>
            <p>Demonstrates mastery of loop design, sliding window context managers, and exception handling protocols.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspaf3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: STATEFUL AGENT GRAPHS (LANGGRAPH CORE) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Stateful Agent Graphs (LangGraph Core)</div>
            <div class="level-subtitle">Transition from linear ReAct loops to deterministic cyclical state graphs, typed state reducers, and conditional routing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>StateGraph Architecture and State Reducers</h3>
                <p>Linear loops struggle with complex, multi-stage workflows. Modern agent engineering uses cyclical directed graphs (like LangGraph). An agent is modeled as a StateGraph where nodes are Python functions and edges define transitions.</p>
                <p>A central <code>AgentState</code> is defined as a <code>TypedDict</code>. State reducers (e.g. <code>Annotated[list, operator.add]</code>) specify how new node outputs merge into existing state without overwriting past history.</p>
                <ul>
                    <li><strong>StateGraph:</strong> A stateful computation graph supporting cycles, branching, and state persistence.</li><li><strong>Reducer:</strong> A binary function defining how new field updates combine with existing state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_{t+1} = \mathcal{R}(S_t, \Delta S), \quad \text{where } \mathcal{R} \text{ is the typed reducer}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Nodes, Edges, and Conditional Branching</h3>
                <p>Nodes are pure or side-effecting Python callables that receive current state and return state updates: <code>def call_model(state: AgentState) -&gt; dict: ...</code>. Edges connect nodes sequentially or conditionally.</p>
                <p>Conditional edges evaluate a router function: <code>def should_continue(state) -&gt; Literal['tools', '__end__']: ...</code>. If tool calls are present, the graph transitions to the <code>tools</code> node; otherwise it halts.</p>
                <ul>
                    <li><strong>Node Callable:</strong> <code>f: \text{State} \to \Delta \text{State}</code>.</li><li><strong>Conditional Edge:</strong> Dynamically routes to destination nodes based on inspectable state values.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Route}(S) = \begin{cases} \text{'tool\_node'} & \text{if } \text{has\_tools}(S) \\ \text{'\_\_end\_\_'} & \text{otherwise} \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Compiling and Executing Agent Graphs</h3>
                <p>Once nodes and edges are added, the graph is compiled: <code>app = workflow.compile()</code>. The compiled application is a runnable object supporting <code>.invoke()</code>, <code>.stream()</code>, and <code>.batch()</code>.</p>
                <p>Streaming mode (<code>app.stream(inputs)</code>) emits state snapshots after each node finishes execution, allowing live user interfaces to show real-time agent thoughts and tool progress.</p>
                <ul>
                    <li><strong>Compiled Graph:</strong> Validated runtime executable with cycle detection and type safety.</li><li><strong>Event Streaming:</strong> Real-time asynchronous emission of state deltas and LLM tokens.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{G}_{\text{compiled}} = \text{Compile}(\mathcal{V}_{\text{nodes}}, \mathcal{E}_{\text{edges}}, \mathcal{S}_{\text{schema}})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Graph Branching & Cycle Convergence Lab</div>
            <div class="lab-subtitle">Simulate state graph transitions across planner, executor, reviewer, and tool nodes to verify termination and cycle convergence.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Review Node Strictness Threshold (%)</span><span class="ctrl-val" id="paf_branches_l4_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="paf_branches_l4" min="60" max="95" step="5" value="80" oninput="document.getElementById('paf_branches_l4_val').innerText = this.value + ''; updateLab_pythonagentfoundry_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Max Graph Cycle Limit</span><span class="ctrl-val" id="paf_max_cycles_l4_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="paf_max_cycles_l4" min="2" max="8" step="1" value="4" oninput="document.getElementById('paf_max_cycles_l4_val').innerText = this.value + ''; updateLab_pythonagentfoundry_4();">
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
                <div class="ro-label">Average Graph Iterations</div>
                <div class="ro-val" id="paf_cycles_taken_l4">2.4 Cycles</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Graph Termination Outcome</div>
                <div class="ro-val" id="paf_conv_status_l4">Converged to __end__</div>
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
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l4_q1">
            <div class="quiz-q-text">What is the primary role of a state reducer in a LangGraph application?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q1', 0)">A) To define how new dictionary updates combine with existing state fields (e.g. appending messages instead of overwriting)</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q1', 1)">B) To reduce image resolution to save memory</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q1', 2)">C) To compile Python into WebAssembly</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q1', 3)">D) To delete unused Python libraries</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l4_q2">
            <div class="quiz-q-text">How does a conditional edge determine the next node in an agent graph?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q2', 0)">A) It executes a routing function that inspects current state and returns the string name of the target node</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q2', 1)">B) It generates a random floating point number between 0 and 1</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q2', 2)">C) It waits for the user to press a key on the keyboard</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q2', 3)">D) It checks the time of day on the local clock</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l4_q3">
            <div class="quiz-q-text">Why is graph compilation necessary before invoking an agent workflow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q3', 0)">A) It validates graph topology, verifies node connectivity, and binds checkpointing and execution runtimes</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q3', 1)">B) It transforms Python into C source code</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q3', 2)">C) It encrypts the model weights with RSA-4096</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l4_q3', 3)">D) It downloads external training data from Wikipedia</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Graph State Machine Engineer</h4>
            <p>Certifies professional proficiency in state graph topologies, custom state reducers, and conditional routing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspaf4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MEMORY CHECKPOINTING & TIME-TRAVEL DEBUGGING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate</div>
            <div class="level-title">Memory Checkpointing & Time-Travel Debugging</div>
            <div class="level-subtitle">Implement persistent checkpointers (Sqlite, Postgres), thread resumption, state rollbacks, and interactive human approvals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Persistent State Checkpointers</h3>
                <p>In production, an agent workflow must survive server restarts and span days or weeks. Checkpointers (like <code>MemorySaver</code>, <code>SqliteSaver</code>, or <code>PostgresSaver</code>) serialize state snapshots after every single node execution.</p>
                <p>Each conversation is tracked via a unique <code>thread_id</code>. When a request arrives with a known <code>thread_id</code>, the checkpointer restores the exact state snapshot, allowing seamless multi-turn conversations across distributed worker pools.</p>
                <ul>
                    <li><strong>Checkpointer:</strong> Persistence engine writing state diffs and snapshots to durable storage.</li><li><strong>Thread ID:</strong> Unique partition key isolating independent user or process state histories.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Storage} \ni \text{Snapshot}(t) = \langle \text{thread\_id}, \text{node\_id}, \text{state\_payload}, \tau \rangle$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Time-Travel and State Forking</h3>
                <p>Because every node step generates an immutable checkpoint with a checkpoint ID, developers can rewind time. If an agent made a bad tool choice at step 4, you don't have to restart from step 1!</p>
                <p>You can load the checkpoint from step 3, edit the state payload (e.g. modifying the prompt or user input), and resume execution along a new branch. This enables powerful replay debugging and synthetic test harnesses.</p>
                <ul>
                    <li><strong>Time-Travel:</strong> Loading historical state snapshots to inspect or fork execution trajectories.</li><li><strong>Branching:</strong> Resuming from a historical checkpoint with modified parameters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_{\text{forked}} = \text{Fork}(S_{t_k}, \Delta S_{\text{edit}}), \quad t_k < t_{\text{current}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Human-in-the-Loop Interrupts & Resumption</h3>
                <p>By adding <code>interrupt_before=['tools']</code> or using dynamic interrupt functions, the execution engine halts immediately before executing a node and commits state to storage.</p>
                <p>A human operator inspects the proposed tool call in a dashboard. The human can approve, reject, or edit the tool arguments directly in the checkpoint before sending a resume command to continue execution.</p>
                <ul>
                    <li><strong>Interrupt:</strong> Pauses graph execution right before or after specified nodes.</li><li><strong>State Injection:</strong> Modifying state payload while the graph is in interrupted state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Graph Flow}: N_{\text{plan}} \xrightarrow{\text{interrupt}} \text{HALT}(\text{await approval}) \xrightarrow{\text{Resume}(\Delta S)} N_{\text{exec}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Checkpoint Storage & Human Approval Latency Lab</div>
            <div class="lab-subtitle">Simulate database checkpoint write overhead and human-in-the-loop review queues to calculate end-to-end task turnaround time.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Postgres Checkpoint Commit Latency (ms)</span><span class="ctrl-val" id="paf_db_lat_l5_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="paf_db_lat_l5" min="5" max="80" step="5" value="25" oninput="document.getElementById('paf_db_lat_l5_val').innerText = this.value + ''; updateLab_pythonagentfoundry_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Human Approval Queue Wait Time (s)</span><span class="ctrl-val" id="paf_hitl_delay_l5_val">15</span></div>
                    <input type="range" class="ctrl-slider" id="paf_hitl_delay_l5" min="0" max="60" step="5" value="15" oninput="document.getElementById('paf_hitl_delay_l5_val').innerText = this.value + ''; updateLab_pythonagentfoundry_5();">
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
                <div class="ro-label">Total Workflow Turnaround</div>
                <div class="ro-val" id="paf_e2e_lat_l5">16.8 Seconds</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Checkpoint I/O Overhead</div>
                <div class="ro-val" id="paf_db_overhead_l5">1.2%</div>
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
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l5_q1">
            <div class="quiz-q-text">How does a thread ID enable long-running multi-turn conversations in checkpointer architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q1', 0)">A) It acts as a partition key to isolate and retrieve the state snapshot history for that specific conversation</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q1', 1)">B) It generates a new CPU core on the server</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q1', 2)">C) It translates English into Spanish</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q1', 3)">D) It encrypts the hard drive password</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l5_q2">
            <div class="quiz-q-text">What happens when an agent graph encounters an <code>interrupt_before=['tools']</code> configuration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q2', 0)">A) Execution pauses immediately prior to running the tools node, persisting state and waiting for an external resume signal</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q2', 1)">B) The tool node is deleted from the Python file</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q2', 2)">C) The process raises an unhandled KeyboardInterrupt exception</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q2', 3)">D) The database drops all tables</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l5_q3">
            <div class="quiz-q-text">What is time-travel debugging in stateful agent graphs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q3', 0)">A) Loading a past checkpoint snapshot, inspecting state variables, and optionally forking execution along an updated path</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q3', 1)">B) Traveling faster than the speed of light using quantum entanglement</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q3', 2)">C) Setting the computer system clock back to 1999</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l5_q3', 3)">D) Re-running the code on vintage hardware</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Persistent Checkpoint & HITL Architect</h4>
            <p>Certifies mastery of relational state checkpointers, thread persistence, time-travel debugging, and human approval gates.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspaf5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTI-AGENT SWARMS & HIERARCHICAL TOPOLOGIES -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Post-Graduate</div>
            <div class="level-title">Multi-Agent Swarms & Hierarchical Topologies</div>
            <div class="level-subtitle">Engineer supervisor-worker architectures, decentralized swarms, consensus voting, and cross-agent communication protocols.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Supervisor-Worker Hierarchical Patterns</h3>
                <p>Monolithic agents struggle when a task requires specialized domain expertise across multiple fields. In a supervisor architecture, a primary supervisor agent decomposes the high-level goal and delegates sub-tasks to specialized worker agents.</p>
                <p>Worker agents (e.g., Lithography Agent, Metrology Agent, Routing Agent) execute within their own sub-graphs, possess isolated toolsets, and report structured summaries back to the supervisor.</p>
                <ul>
                    <li><strong>Supervisor Router:</strong> An orchestration agent that dispatches tasks to worker agents based on intent.</li><li><strong>Sub-Graph Encapsulation:</strong> Isolated sub-agents with private state schemas and dedicated tool registries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Goal } G \xrightarrow{\text{Supervisor}} \{g_1, g_2, \dots, g_m\}, \quad W_j(g_j) \to r_j, \quad G_{\text{final}} = \text{Synthesize}(\vec{r})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Decentralized Swarms and Handoff Protocols</h3>
                <p>Unlike hierarchical supervisors, decentralized agent swarms operate via direct peer-to-peer handoffs. An agent can call a specialized handoff tool: <code>transfer_to_support(issue_id=12)</code>.</p>
                <p>The execution engine detects the transfer tool, transitions active context to the target agent, and updates the system prompt and available tools seamlessly without central coordinator bottleneck.</p>
                <ul>
                    <li><strong>Handoff Tool:</strong> A dedicated function whose execution transfers active control to another agent.</li><li><strong>Peer-to-Peer Protocol:</strong> Agents collaborate without a rigid parent-child hierarchy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$A_1 \xrightarrow{\text{handoff}(A_2, \text{context})} A_2 \quad (\text{Direct Agent Transfer})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Consensus Voting and Multi-Agent Verification</h3>
                <p>For mission-critical engineering decisions (like tape-out approval), single-agent outputs carry hallucination risk. We deploy multi-agent ensemble verification: three distinct agent personas analyze the design independently.</p>
                <p>A consensus node collects all evaluations, computes agreement metrics, and flags discrepancies. If majority consensus is achieved ($\ge 67\%$), the decision proceeds; otherwise, an arbitration agent is invoked.</p>
                <ul>
                    <li><strong>Multi-Agent Debate:</strong> Agents critique and refine each other's outputs across iterative rounds.</li><li><strong>Consensus Threshold:</strong> Mathematical agreement criteria required for automated action execution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Consensus}(\vec{v}) = \begin{cases} v^* & \text{if } \frac{\max_k \sum \mathbb{I}(v_i = k)}{N} \ge \theta \\ \text{Arbitrate} & \text{otherwise} \end{cases}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Multi-Agent Consensus & Token Scaling Lab</div>
            <div class="lab-subtitle">Simulate consensus voting across 3 to 7 specialized agent workers and measure accuracy gains versus linear token cost multiplication.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of Voting Agents ($N$)</span><span class="ctrl-val" id="paf_swarm_size_l6_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="paf_swarm_size_l6" min="3" max="7" step="2" value="3" oninput="document.getElementById('paf_swarm_size_l6_val').innerText = this.value + ''; updateLab_pythonagentfoundry_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Individual Worker Accuracy (%)</span><span class="ctrl-val" id="paf_worker_acc_l6_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="paf_worker_acc_l6" min="70" max="95" step="5" value="80" oninput="document.getElementById('paf_worker_acc_l6_val').innerText = this.value + ''; updateLab_pythonagentfoundry_6();">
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
                <div class="ro-label">Consensus Majority Accuracy</div>
                <div class="ro-val" id="paf_ensemble_acc_l6">89.6%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Token Cost Factor</div>
                <div class="ro-val" id="paf_cost_mult_l6">3.1x</div>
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
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l6_q1">
            <div class="quiz-q-text">What is the primary advantage of a Supervisor-Worker architecture over a single monolithic agent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q1', 0)">A) It modularizes complex tasks, limits tool exposure per agent to prevent confusion, and isolates domain reasoning</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q1', 1)">B) It guarantees 0 ms network latency</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q1', 2)">C) It eliminates the need for Python packages</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q1', 3)">D) It avoids paying for API tokens</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l6_q2">
            <div class="quiz-q-text">How does an agent-to-agent handoff work in modern swarm frameworks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q2', 0)">A) An agent executes a handoff tool that passes conversation state and assigns the next active agent without central routing</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q2', 1)">B) The server restarts and reads the hard drive</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q2', 2)">C) A human must copy and paste text between browser windows</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q2', 3)">D) The agent sends an email to the customer support department</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l6_q3">
            <div class="quiz-q-text">According to the Condorcet Jury Theorem, when does multi-agent consensus voting improve overall accuracy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q3', 0)">A) When individual agents have independent error modes and each agent has an individual probability of success $p &gt; 0.5$</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q3', 1)">B) Only when all agents are identical clones running on the same GPU</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q3', 2)">C) When agents intentionally vote against each other</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l6_q3', 3)">D) Only when $p &lt; 0.2$</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Multi-Agent Systems & Swarm Principal</h4>
            <p>Certifies advanced competence in supervisor-worker graphs, decentralized swarms, and ensemble consensus systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspaf6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS PRODUCTION AGENT FOUNDRY -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Autonomous Production Agent Foundry</div>
            <div class="level-subtitle">Architect industrial-grade agent pipelines: automated evaluation harnesses, LLM-as-a-Judge, OpenTelemetry tracing, and self-healing systems.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Autonomous Evaluation Harnesses (Evals)</h3>
                <p>You cannot improve what you cannot measure. In an industrial agent foundry, continuous integration pipelines evaluate agents against suites of hundreds of deterministic and synthetic test scenarios before any code deployment.</p>
                <p>We track key metrics: Task Completion Rate (TCR), Tool Calling Accuracy, Token Efficiency, Step Count Distribution, and Cost per Successful Resolution. Automated assertions verify whether the final state matches ground truth.</p>
                <ul>
                    <li><strong>Task Completion Rate (TCR):</strong> Percentage of benchmark tasks successfully solved without human intervention.</li><li><strong>Regression Testing:</strong> Running full agent evaluation test suites on every prompt or tool code commit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCR} = \frac{1}{M} \sum_{j=1}^M \mathbb{I}(\text{Evaluate}(S_{j, \text{final}}, G_j^*) == \text{PASS})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>LLM-as-a-Judge and Semantic Assertion</h3>
                <p>Not all agent outputs can be evaluated by simple string equality (e.g. detailed technical synthesis or design trade-off analyses). We deploy specialized 'Judge' LLMs programmed with strict grading rubrics.</p>
                <p>The Judge model evaluates agent trajectories against criteria: factual accuracy, tool utilization economy, tone adherence, and safety constraint compliance, assigning numeric scores and structured rationales.</p>
                <ul>
                    <li><strong>Grading Rubric:</strong> Detailed scoring guidelines with few-shot calibration examples for the judge model.</li><li><strong>Position & Verbosity Bias Mitigation:</strong> Swapping evaluation order to ensure objective grading.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Score} = \text{JudgeModel}(\text{Trajectory}, \text{GroundTruth}, \mathcal{R}_{\text{rubric}}) \in [0.0, 1.0]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>OpenTelemetry Distributed Tracing & Self-Healing</h3>
                <p>Production agents emit OpenTelemetry spans for every prompt, completion, tool call, and state transition. Observability platforms (Langfuse, Arize Phoenix, Datadog) record execution trees, latency breakdowns, and token costs.</p>
                <p>Self-healing architectures monitor runtimes: if an agent exhibits looping behavior or repeated tool failures, an automated meta-controller intercepts the trajectory, adjusts the prompt with corrective constraints, or falls back to an alternate model.</p>
                <ul>
                    <li><strong>Distributed Tracing:</strong> Hierarchical span trees tracking latency, tokens, and I/O across every node.</li><li><strong>Self-Healing Controller:</strong> Dynamic supervisor that detects anomalies and injects corrective guidance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Anomaly}(T) = \mathbb{I}\left(\text{UniqueTools}(T) < 2 \land \text{Length}(T) > 8\right) \implies \text{InjectCorrection}()$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Industrial Agent Foundry Telemetry & TCR Simulator</div>
            <div class="lab-subtitle">Tune self-healing intervention triggers and judge model thresholds to optimize Task Completion Rate and total operating cost per 1,000 tasks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Continuous Eval Batch Size</span><span class="ctrl-val" id="paf_eval_sample_l7_val">500</span></div>
                    <input type="range" class="ctrl-slider" id="paf_eval_sample_l7" min="100" max="1000" step="100" value="500" oninput="document.getElementById('paf_eval_sample_l7_val').innerText = this.value + ''; updateLab_pythonagentfoundry_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Self-Healing Loop Detection Sensitivity</span><span class="ctrl-val" id="paf_heal_thresh_l7_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="paf_heal_thresh_l7" min="2" max="6" step="1" value="3" oninput="document.getElementById('paf_heal_thresh_l7_val').innerText = this.value + ''; updateLab_pythonagentfoundry_7();">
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
                <div class="ro-label">Production Task Completion Rate</div>
                <div class="ro-val" id="paf_prod_tcr_l7">98.4%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cost per 1,000 Resolved Tasks</div>
                <div class="ro-val" id="paf_cost_per_k_l7">$42.50</div>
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
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l7_q1">
            <div class="quiz-q-text">What is the primary purpose of an automated evaluation harness in an agent foundry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q1', 0)">A) To systematically measure task completion rates and prevent regressions across prompt, tool, and model version updates</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q1', 1)">B) To replace all human software engineers with automated scripts</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q1', 2)">C) To format Python code according to PEP 8 standards</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q1', 3)">D) To mine cryptocurrency during idle GPU cycles</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l7_q2">
            <div class="quiz-q-text">How does OpenTelemetry distributed tracing benefit production agent architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q2', 0)">A) It captures detailed span trees of prompts, token counts, tool latencies, and state transitions for debugging and monitoring</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q2', 1)">B) It automatically accelerates LLM inference speed by 10x</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q2', 2)">C) It eliminates the cost of API tokens</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q2', 3)">D) It rewires the physical networking cables in the datacenter</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonagentfoundry_l7_q3">
            <div class="quiz-q-text">In a self-healing agent architecture, what triggers an automated corrective intervention?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q3', 0)">A) Detection of repetitive tool invocation loops, invariant violation, or persistent validation errors</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q3', 1)">B) A user closing their laptop lid</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q3', 2)">C) The server operating temperature dropping by 1 degree</button>                <button class="quiz-option" onclick="checkQuiz('pythonagentfoundry_l7_q3', 3)">D) Reaching 5:00 PM local time</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonagentfoundry_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fellow of the Python Agent Foundry</h4>
            <p>The pinnacle certification in autonomous agentic architecture, evaluation harnesses, and industrial-scale production foundries.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspaf7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Autonomous Systems & Multi-Agent Architecture Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PAF-L1-00000000-VERIFIED</div>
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
    "pythonagentfoundry_l1_q1": {
        "correct": 0,
        "exp": "An agent combines LLM reasoning with a loop that allows it to invoke external tools (APIs, databases, Python functions) and observe their outputs to accomplish goals."
    },
    "pythonagentfoundry_l1_q2": {
        "correct": 0,
        "exp": "ReAct stands for Reason + Act: the agent produces a Thought, executes an Action, and receives an Observation before synthesizing a final answer or next step."
    },
    "pythonagentfoundry_l1_q3": {
        "correct": 0,
        "exp": "HITL pauses execution when an agent proposes high-consequence actions, allowing human verification to prevent catastrophic failures."
    },
    "pythonagentfoundry_l2_q1": {
        "correct": 0,
        "exp": "Pydantic validates that the LLM's generated arguments match required data types and structural constraints, raising clear exceptions if validation fails."
    },
    "pythonagentfoundry_l2_q2": {
        "correct": 0,
        "exp": "JSON Schema provides a language-agnostic specification of function arguments that is injected into the LLM system prompt or API tools parameter."
    },
    "pythonagentfoundry_l2_q3": {
        "correct": 0,
        "exp": "Reflection and self-correction: feeding the Pydantic error message back into the model prompt allows it to fix missing fields or type mismatches on the next iteration."
    },
    "pythonagentfoundry_l3_q1": {
        "correct": 0,
        "exp": "Without a hard iteration ceiling ($T_{\\max}$), repetitive or unsolvable tool errors can trap the agent in an infinite loop consuming unbounded API tokens."
    },
    "pythonagentfoundry_l3_q2": {
        "correct": 0,
        "exp": "Soft error handling catches the exception and returns an informative string in the ToolMessage, allowing the LLM reasoning core to adapt or choose an alternate tool."
    },
    "pythonagentfoundry_l3_q3": {
        "correct": 0,
        "exp": "Excessively long context buffers introduce noise ('lost in the middle' phenomenon) and exceed context windows; sliding windows keep prompt lengths bounded."
    },
    "pythonagentfoundry_l4_q1": {
        "correct": 0,
        "exp": "State reducers specify how updates merge into state; for instance, operator.add appends new messages to a conversation list rather than replacing it."
    },
    "pythonagentfoundry_l4_q2": {
        "correct": 0,
        "exp": "Conditional edges evaluate a router function against current state (e.g. checking whether state['messages'][-1] contains tool calls) to select the next node."
    },
    "pythonagentfoundry_l4_q3": {
        "correct": 0,
        "exp": "Graph compilation builds a runnable engine, validating that start and end nodes are reachable and that reducers match type annotations."
    },
    "pythonagentfoundry_l5_q1": {
        "correct": 0,
        "exp": "The thread ID uniquely identifies a conversation thread, allowing the checkpointer to load historical snapshots whenever a new message arrives on that thread."
    },
    "pythonagentfoundry_l5_q2": {
        "correct": 0,
        "exp": "interrupt_before halts graph execution at that boundary, writing the current state to storage so an external system or human can inspect it before resuming."
    },
    "pythonagentfoundry_l5_q3": {
        "correct": 0,
        "exp": "Time-travel allows loading any historical checkpoint by ID, enabling engineers to inspect exact past states, modify variables, and re-execute from that historical node."
    },
    "pythonagentfoundry_l6_q1": {
        "correct": 0,
        "exp": "Breaking monolithic agents into supervisor-worker topologies keeps prompt sizes bounded and provides each worker with a tailored, concise tool registry."
    },
    "pythonagentfoundry_l6_q2": {
        "correct": 0,
        "exp": "Handoff tools return a special control instruction that switches the active agent entity and system prompt while preserving shared state."
    },
    "pythonagentfoundry_l6_q3": {
        "correct": 0,
        "exp": "Ensemble majority voting improves accuracy when individual voter probability $p > 0.5$ and their errors are largely uncorrelated."
    },
    "pythonagentfoundry_l7_q1": {
        "correct": 0,
        "exp": "Evals systematically benchmark agent performance against ground truth scenarios, quantifying accuracy, cost, and reliability across deployments."
    },
    "pythonagentfoundry_l7_q2": {
        "correct": 0,
        "exp": "OpenTelemetry provides observability into the internal execution graph, pinpointing tool bottlenecks, token consumption spikes, and failure points."
    },
    "pythonagentfoundry_l7_q3": {
        "correct": 0,
        "exp": "Self-healing monitors detect pathological patterns (like repeated identical tool errors or infinite loops) and inject guidance prompts or reroute execution."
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
        "title": "Junior Agent Craftsman",
        "sub": "PAF-L1",
        "desc": "Demonstrates foundational comprehension of agentic loops, tool calling concepts, and interactive ReAct steps."
    },
    "2": {
        "title": "Tool Calling & Schema Specialist",
        "sub": "PAF-L2",
        "desc": "Certifies capability in designing typed tool registries, JSON schemas, Pydantic schemas, and validation retries."
    },
    "3": {
        "title": "ReAct Loop & Memory Architect",
        "sub": "PAF-L3",
        "desc": "Demonstrates mastery of loop design, sliding window context managers, and exception handling protocols."
    },
    "4": {
        "title": "Graph State Machine Engineer",
        "sub": "PAF-L4",
        "desc": "Certifies professional proficiency in state graph topologies, custom state reducers, and conditional routing."
    },
    "5": {
        "title": "Persistent Checkpoint & HITL Architect",
        "sub": "PAF-L5",
        "desc": "Certifies mastery of relational state checkpointers, thread persistence, time-travel debugging, and human approval gates."
    },
    "6": {
        "title": "Multi-Agent Systems & Swarm Principal",
        "sub": "PAF-L6",
        "desc": "Certifies advanced competence in supervisor-worker graphs, decentralized swarms, and ensemble consensus systems."
    },
    "7": {
        "title": "Fellow of the Python Agent Foundry",
        "sub": "PAF-L7",
        "desc": "The pinnacle certification in autonomous agentic architecture, evaluation harnesses, and industrial-scale production foundries."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspaf' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PAF-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_pythonagentfoundry_1() {

                        const ops = parseInt(document.getElementById('paf_comp_l1').value);
                        const conf = parseInt(document.getElementById('paf_conf_l1').value);
                        let action = 'Direct Text Completion';
                        let acc = 85.0;
                        if (ops > 2 || conf > 85) {
                            action = 'Tool Invocation (Python Calculator)';
                            acc = 99.8;
                        } else {
                            acc = (95.0 - ops * 8.0).toFixed(1);
                        }
                        document.getElementById('paf_action_l1').textContent = action;
                        document.getElementById('paf_acc_l1').textContent = acc + '%';
                    
}
function updateLab_pythonagentfoundry_2() {

                        const err = parseFloat(document.getElementById('paf_err_rate_l2').value) / 100.0;
                        const retries = parseInt(document.getElementById('paf_retries_l2').value);
                        const failureRate = Math.pow(err, retries);
                        const success = ((1.0 - failureRate) * 100.0).toFixed(1);
                        const avgRetries = (1.0 + err).toFixed(1);
                        const latency = Math.round(350 * avgRetries);
                        document.getElementById('paf_val_success_l2').textContent = success + '%';
                        document.getElementById('paf_avg_latency_l2').textContent = latency + ' ms';
                    
}
function updateLab_pythonagentfoundry_3() {

                        const iters = parseInt(document.getElementById('paf_iter_l3').value);
                        const win = parseInt(document.getElementById('paf_window_l3').value);
                        let success = Math.min(99.5, 60 + iters * 3.8 + win * 1.2).toFixed(1);
                        let tokens = Math.round(iters * (450 + win * 85));
                        document.getElementById('paf_success_rate_l3').textContent = success + '%';
                        document.getElementById('paf_total_tokens_l3').textContent = tokens.toLocaleString() + ' Tokens';
                    
}
function updateLab_pythonagentfoundry_4() {

                        const strict = parseInt(document.getElementById('paf_branches_l4').value);
                        const maxC = parseInt(document.getElementById('paf_max_cycles_l4').value);
                        let avg = (1.2 + (strict - 50) / 25.0).toFixed(1);
                        let status = 'Converged to __end__';
                        if (parseFloat(avg) >= maxC) {
                            avg = maxC.toFixed(1);
                            status = 'FORCED EXIT: Hit Max Cycle Limit';
                        }
                        document.getElementById('paf_cycles_taken_l4').textContent = avg + ' Cycles';
                        document.getElementById('paf_conv_status_l4').textContent = status;
                    
}
function updateLab_pythonagentfoundry_5() {

                        const db = parseFloat(document.getElementById('paf_db_lat_l5').value);
                        const hitl = parseFloat(document.getElementById('paf_hitl_delay_l5').value);
                        const baseTime = 1.5;
                        const total = (baseTime + hitl + (db * 8) / 1000.0).toFixed(1);
                        const overhead = (((db * 8) / 1000.0) / (baseTime + (db * 8) / 1000.0) * 100.0).toFixed(1);
                        document.getElementById('paf_e2e_lat_l5').textContent = total + ' Seconds';
                        document.getElementById('paf_db_overhead_l5').textContent = overhead + '%';
                    
}
function updateLab_pythonagentfoundry_6() {

                        const n = parseInt(document.getElementById('paf_swarm_size_l6').value);
                        const p = parseFloat(document.getElementById('paf_worker_acc_l6').value) / 100.0;
                        // Condorcet Jury theorem binomial approximation
                        let majority = 0;
                        const k = Math.ceil((n + 1) / 2);
                        function fact(num) { let r = 1; for (let i = 2; i <= num; i++) r *= i; return r; }
                        function comb(total, choose) { return fact(total) / (fact(choose) * fact(total - choose)); }
                        for (let i = k; i <= n; i++) {
                            majority += comb(n, i) * Math.pow(p, i) * Math.pow(1 - p, n - i);
                        }
                        const ensAcc = (majority * 100.0).toFixed(1);
                        const cost = (n * 1.05).toFixed(1);
                        document.getElementById('paf_ensemble_acc_l6').textContent = ensAcc + '%';
                        document.getElementById('paf_cost_mult_l6').textContent = cost + 'x';
                    
}
function updateLab_pythonagentfoundry_7() {

                        const batch = parseInt(document.getElementById('paf_eval_sample_l7').value);
                        const sens = parseInt(document.getElementById('paf_heal_thresh_l7').value);
                        const tcr = (94.0 + sens * 1.1 + (batch > 300 ? 1.5 : 0)).toFixed(1);
                        const cost = (32.0 + sens * 2.8 + (batch / 200.0) * 1.2).toFixed(2);
                        document.getElementById('paf_prod_tcr_l7').textContent = tcr + '%';
                        document.getElementById('paf_cost_per_k_l7').textContent = '$' + cost;
                    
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
    updateLab_pythonagentfoundry_1();
    updateLab_pythonagentfoundry_2();
    updateLab_pythonagentfoundry_3();
    updateLab_pythonagentfoundry_4();
    updateLab_pythonagentfoundry_5();
    updateLab_pythonagentfoundry_6();
    updateLab_pythonagentfoundry_7();
    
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
