<?php
// CFS Context Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Context Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Context Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The architectural engineering of information flow in attention-based language models: Byte-Pair Encoding limits, Rotary Position Embeddings (RoPE), KV cache memory optimization, prompt prefix caching, selective context distillation, and long-context needle-in-a-haystack retrieval.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/contextengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Context Engineering | CFS Masterclasses">
    <meta property="og:description" content="The architectural engineering of information flow in attention-based language models: Byte-Pair Encoding limits, Rotary Position Embeddings (RoPE), KV cache memory optimization, prompt prefix caching, selective context distillation, and long-context needle-in-a-haystack retrieval.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/contextengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php" style="color: #76b900; font-weight: 700;">Context <span class="univ-badge">Active</span></a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Token Window Budgets to PagedAttention KV Caching & Infinite-Horizon State-Space Hybridization
    </div>
    <h1>Context Engineering</h1>
    <p>The architectural engineering of information flow in attention-based language models: Byte-Pair Encoding limits, Rotary Position Embeddings (RoPE), KV cache memory optimization, prompt prefix caching, selective context distillation, and long-context needle-in-a-haystack retrieval.</p>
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

<!-- LEVEL 1: THE AI MEMORY DESKTOP -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The AI Memory Desktop</div>
            <div class="level-subtitle">Discover how AI reads a limited desk of papers called context, how words turn into tokens, and how keeping desks tidy helps AI answer questions accurately.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Desk of Words</h3>
                <p>Imagine sitting at a small study desk. You can only fit 5 open books on your desk at one time. If you want to read a sixth book, you must put one of the older books away! That desk is the AI's Context Window.</p>
                <p>Everything the AI knows about your current conversation must fit onto this desk. If the desk gets too crowded, earlier conversations fall off the back and are forgotten!</p>
                <ul>
                    <li><strong>Context Window:</strong> The maximum amount of text an AI can process and remember in a single interaction.</li><li><strong>Context Overflow:</strong> When conversations exceed window capacity, older text must be trimmed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Active Memory} \le \text{Context Window Limit } (W_{\max})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Tokens: The Word Legos</h3>
                <p>Computers don't read whole words the way humans do. Instead, they break words down into tiny building blocks called tokens. A token is often about 3 to 4 letters, or roughly 3/4 of an English word.</p>
                <p>For example, the word 'unbreakable' splits into three tokens: 'un', 'break', and 'able'. Learning to count tokens is how engineers measure memory size.</p>
                <ul>
                    <li><strong>Token:</strong> A sub-word numeric fragment used by transformer models.</li><li><strong>Token Conversion Rule:</strong> 1,000 English words $\approx$ 1,333 tokens.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{tokens}} \approx \frac{N_{\text{words}}}{0.75} = \frac{4}{3} N_{\text{words}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Keeping the Desk Clean</h3>
                <p>If you put junk mail and candy wrappers on your study desk, it is hard to find your homework! Similarly, stuffing irrelevant chatter into the AI prompt wastes precious memory space.</p>
                <p>Context engineering is the art of placing only the most helpful, organized information right where the AI can see it best.</p>
                <ul>
                    <li><strong>Relevance Filtering:</strong> Discarding unhelpful background text before querying.</li><li><strong>Prompt Cleanliness:</strong> Maximizing the signal-to-noise ratio in the active context.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Efficiency} = \frac{\text{Relevant Signal Tokens}}{\text{Total Tokens in Context}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Context Window Token Budget Calculator</div>
            <div class="lab-subtitle">Calculate token consumption and remaining context budget across chat history and documents.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Document Length (Words)</span><span class="ctrl-val" id="doc_words_l1_val">3000</span></div>
                    <input type="range" class="ctrl-slider" id="doc_words_l1" min="500" max="10000" step="500" value="3000" oninput="document.getElementById('doc_words_l1_val').innerText = this.value + ''; updateLab_contextengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Conversation Turns</span><span class="ctrl-val" id="chat_turns_l1_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="chat_turns_l1" min="2" max="30" step="2" value="10" oninput="document.getElementById('chat_turns_l1_val').innerText = this.value + ''; updateLab_contextengineering_1();">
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
                <div class="ro-label">Estimated Tokens Consumed</div>
                <div class="ro-val" id="tokens_used_l1">5,500 tokens</div>
            </div>            <div class="readout-item">
                <div class="ro-label">8K Window Utilization</div>
                <div class="ro-val" id="budget_pct_l1">68.8% used</div>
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
        <div class="quiz-q-wrap" id="q-contextengineering_l1_q1">
            <div class="quiz-q-text">What is the context window of a Large Language Model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q1', 0)">A) The maximum number of tokens the model can accept and process in a single inference call</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q1', 1)">B) A glass window in the computer server room</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q1', 2)">C) The amount of time before the screen turns off</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q1', 3)">D) The size of the hard drive</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l1_q2">
            <div class="quiz-q-text">Approximately how many tokens are in an English document of 750 words?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q2', 0)">A) Approximately 1,000 tokens</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q2', 1)">B) Exactly 75 tokens</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q2', 2)">C) 10,000 tokens</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q2', 3)">D) Zero tokens</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l1_q3">
            <div class="quiz-q-text">Why is keeping irrelevant text out of the prompt beneficial?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q3', 0)">A) It prevents wasting token budget and reduces attention distraction, improving reasoning accuracy</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q3', 1)">B) It turns the background of the screen green</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q3', 2)">C) It makes the font size larger</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l1_q3', 3)">D) It changes the language of the prompt</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Context Budgeting Certificate</h4>
            <p>Conferred for foundational competence in context window concepts, sub-word tokenization ratios, and prompt relevance hygiene.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsctx1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TOKENIZATION & ATTENTION COMPLEXITY -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Tokenization & Attention Complexity</div>
            <div class="level-subtitle">Byte-Pair Encoding (BPE), vocabulary dictionaries, the quadratic $O(N^2)$ attention bottleneck, and context cost scaling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Byte-Pair Encoding (BPE) Mechanics</h3>
                <p>Text must be converted into numerical arrays before entering neural network layers. Modern tokenizers (cl100k_base, Llama tokenizer) build vocabularies of 32,000 to 128,000 token IDs using Byte-Pair Encoding (BPE).</p>
                <p>BPE starts with single bytes as characters and iteratively merges the most frequently co-occurring pair of adjacent tokens into a new single token. Common words become a single token ID, while rare words are broken into sub-word chunks.</p>
                <ul>
                    <li><strong>Vocabulary Size ($V$):</strong> Fixed dictionary mapping token strings to integer indices.</li><li><strong>Byte Fallback:</strong> Any unknown character can always be decomposed into raw UTF-8 bytes, eliminating out-of-vocabulary (OOV) errors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TokenID} = \text{BPE\_Encode}(\text{Text}) \in [0, V - 1]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Quadratic $O(N^2)$ Attention Bottleneck</h3>
                <p>Why can't language models simply accept infinite context windows? In standard self-attention, every token must compute an attention dot-product with every other token in the sequence.</p>
                <p>For a sequence of $N$ tokens, the attention matrix size is $N \times N$. If you double the context from 4,000 to 8,000 tokens, the memory and computational requirement quadruples ($4\times$)! At 128,000 tokens, full attention requires astronomical FLOPs and VRAM without architectural innovations.</p>
                <ul>
                    <li><strong>Attention Matrix Size:</strong> $N \times N$ floating-point scores per attention head.</li><li><strong>Quadratic Scaling:</strong> Doubling context length quadruples compute cost: $\mathcal{O}(N^2)$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attention Memory} \propto H \times N^2 \times \text{sizeof(FP16)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Context Budget Allocation Strategies</h3>
                <p>Because tokens are finite and cost money per request, context architects divide the available window into strict budgeted zones: System Persona (10%), Retrieved Knowledge Chunks (60%), Conversation History (20%), and Generation Buffer (10%).</p>
                <p>When conversation turns grow, dynamic FIFO eviction or rolling summary compression prunes older turns while preserving the system instructions and user query.</p>
                <ul>
                    <li><strong>Sliding Conversation Buffer:</strong> Evicting oldest turns to maintain headroom for generation.</li><li><strong>Headroom Buffer:</strong> Reserving output token space so the model does not halt mid-sentence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$W_{\max} = T_{\text{system}} + T_{\text{RAG}} + T_{\text{history}} + T_{\text{output}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Quadratic $O(N^2)$ Attention Memory Simulator</div>
            <div class="lab-subtitle">Observe how attention matrix memory scales quadratically as context length expands.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Context Length ($N$ tokens)</span><span class="ctrl-val" id="seq_n_l2_val">8192</span></div>
                    <input type="range" class="ctrl-slider" id="seq_n_l2" min="2048" max="65536" step="2048" value="8192" oninput="document.getElementById('seq_n_l2_val').innerText = this.value + ''; updateLab_contextengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Heads ($H$)</span><span class="ctrl-val" id="heads_h_l2_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="heads_h_l2" min="16" max="64" step="16" value="32" oninput="document.getElementById('heads_h_l2_val').innerText = this.value + ''; updateLab_contextengineering_2();">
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
                <div class="ro-label">Attention Matrix VRAM Footprint</div>
                <div class="ro-val" id="attn_bytes_l2">4.29 GB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Compute Scaling vs 2K Context</div>
                <div class="ro-val" id="scale_factor_l2">16.0x higher compute</div>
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
        <div class="quiz-q-wrap" id="q-contextengineering_l2_q1">
            <div class="quiz-q-text">Why does doubling the sequence length $N$ in a standard transformer increase attention compute by four times?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q1', 0)">A) Every token must compute pairwise attention with every other token, scaling as $O(N^2)$</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q1', 1)">B) The model has twice as many layers</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q1', 2)">C) GPU clock speeds drop in half</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q1', 3)">D) Each token becomes four times larger in bytes</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l2_q2">
            <div class="quiz-q-text">What is the primary function of Byte-Pair Encoding (BPE) in LLMs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q2', 0)">A) To tokenize raw text into frequent sub-word units while preventing out-of-vocabulary errors via byte fallback</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q2', 1)">B) To encrypt user passwords</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q2', 2)">C) To compress files on a hard drive</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q2', 3)">D) To format text into HTML tags</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l2_q3">
            <div class="quiz-q-text">In a strict context allocation budget, why is a dedicated 'Generation Headroom Buffer' necessary?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q3', 0)">A) To ensure the model has sufficient remaining token quota to complete its answer without getting cut off</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q3', 1)">B) To store user cookies</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q3', 2)">C) To slow down the response time</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l2_q3', 3)">D) To download font files</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Tokenization & Quadratic Attention Analyst</h4>
            <p>Conferred for competence in Byte-Pair Encoding dictionaries, attention matrix $O(N^2)$ complexity scaling, and zone budget management.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsctx2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: POSITIONAL EMBEDDINGS & LONG-CONTEXT SCALING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Positional Embeddings & Long-Context Scaling</div>
            <div class="level-subtitle">Absolute vs relative positional embeddings, Rotary Position Embeddings (RoPE), ALiBi, and YaRN context scaling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Why Transformers Need Positional Encodings</h3>
                <p>Unlike recurrent neural networks that process text left-to-right, transformers are permutation-invariant: if you shuffle the tokens in a sentence, the standard self-attention operation outputs the exact same numbers!</p>
                <p>To distinguish 'dog bites man' from 'man bites dog', position information must be injected. Early models added sinusoidal absolute positional vectors $\mathbf{p}_i$ directly to token embeddings $\mathbf{x}_i + \mathbf{p}_i$.</p>
                <ul>
                    <li><strong>Permutation Invariance:</strong> Self-attention without positional encoding treats inputs as unordered bags of words.</li><li><strong>Absolute Positional Encodings:</strong> Fixed sinusoidal vectors $\sin(pos / 10000^{2i/d})$ added to input embeddings.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{z}_i = \mathbf{x}_i + \mathbf{p}_i, \quad p_{(pos, 2i)} = \sin\left(\frac{pos}{10000^{2i/d}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Rotary Position Embeddings (RoPE)</h3>
                <p>Su et al. (2021) introduced Rotary Position Embeddings (RoPE), the gold standard used in LLaMA, Mistral, and Claude. Rather than adding vectors, RoPE rotates 2D chunks of the Query and Key vectors in the complex plane by an angle proportional to token position $m\theta$.</p>
                <p>The inner product $\langle \mathbf{R}_m \mathbf{q}, \mathbf{R}_n \mathbf{k} \angle$ depends solely on relative distance $m - n$, encoding relative token distances naturally while preserving vector norms.</p>
                <ul>
                    <li><strong>Complex Rotation:</strong> Rotating 2D coordinate pairs by matrix $\mathbf{R}_{\Theta, m}^d$.</li><li><strong>Relative Decay:</strong> Inner product naturally decays as distance $|m - n|$ grows, mimicking natural language locality.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\langle \mathbf{R}_m \mathbf{q}, \mathbf{R}_n \mathbf{k} \rangle = g(\mathbf{q}, \mathbf{k}, m - n)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Context Extension: NTK-Aware Scaling & YaRN</h3>
                <p>When a model trained on 4K context is prompted at 32K, rotary angles exceed seen values during training, causing catastrophic perplexity explosion. Simply interpolating positions (Position Interpolation, PI) blurs high-frequency positional discrimination.</p>
                <p>Neural Tangent Kernel (NTK)-aware scaling and YaRN (Yet another RoPE extensioN) scale high-frequency components less and low-frequency components more, allowing models to expand context from 4K to 128K+ with minimal fine-tuning.</p>
                <ul>
                    <li><strong>Position Interpolation:</strong> Scaling position indices by $\alpha = L_{\text{new}} / L_{\text{old}}$.</li><li><strong>YaRN Scaling:</strong> Frequency-dependent temperature scaling preserving local order while extending long-range reach.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\theta'_i = \theta_i \times b^{-2i/d} \times \alpha \quad (\text{NTK Frequency Scaling})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">RoPE Rotary Position Angle Simulator</div>
            <div class="lab-subtitle">Observe relative distance angle $\Delta \theta = (m - n)\theta_0$ and inner-product decay between token pairs.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Token M Position</span><span class="ctrl-val" id="pos_m_l3_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="pos_m_l3" min="0" max="100" step="5" value="40" oninput="document.getElementById('pos_m_l3_val').innerText = this.value + ''; updateLab_contextengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Token N Position</span><span class="ctrl-val" id="pos_n_l3_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="pos_n_l3" min="0" max="100" step="5" value="10" oninput="document.getElementById('pos_n_l3_val').innerText = this.value + ''; updateLab_contextengineering_3();">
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
                <div class="ro-label">Relative Distance ($m - n$)</div>
                <div class="ro-val" id="rel_dist_l3">30 tokens</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Relative Attention Weight</div>
                <div class="ro-val" id="rope_atten_l3">0.45 (Natural Decay)</div>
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
        <div class="quiz-q-wrap" id="q-contextengineering_l3_q1">
            <div class="quiz-q-text">Why is Rotary Position Embedding (RoPE) superior to absolute sinusoidal positional encoding?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q1', 0)">A) It naturally encodes relative token distances $(m - n)$ directly in the Query-Key inner product through orthogonal rotation</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q1', 1)">B) It requires zero mathematical calculations</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q1', 2)">C) It permanently eliminates all vowels from the text</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q1', 3)">D) It makes tokens strictly identical</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l3_q2">
            <div class="quiz-q-text">What happens if an LLM trained with 4,000 token context is evaluated at 16,000 tokens without RoPE scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q2', 0)">A) Rotary angles exceed the trained domain, leading to attention failure and catastrophic perplexity explosion</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q2', 1)">B) The model runs 4 times faster</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q2', 2)">C) The text translates into binary code</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q2', 3)">D) The model produces identical outputs</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l3_q3">
            <div class="quiz-q-text">What is the core principle of YaRN context extension?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q3', 0)">A) Applies frequency-dependent interpolation that preserves high-frequency local details while stretching low-frequency long-range components</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q3', 1)">B) Translates the prompt into Japanese</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q3', 2)">C) Doubles the number of layers in the GPU</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l3_q3', 3)">D) Deletes every second token</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Positional Embeddings & Long-Context Architect</h4>
            <p>Conferred for mastery of transformer permutation invariance, Rotary Position Embeddings (RoPE), and NTK-aware/YaRN context scaling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsctx3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: KV CACHE ARCHITECTURE & PAGEDATTENTION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">KV Cache Architecture & PagedAttention</div>
            <div class="level-subtitle">Autoregressive generation latency, Key-Value cache VRAM footprint, memory fragmentation, and vLLM PagedAttention.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Autoregressive Generation Bottleneck</h3>
                <p>In generation mode, LLMs generate one token at a time. Without caching, generating token 1,000 would require recomputing Keys and Values for all preceding 999 tokens from scratch, resulting in $O(N^2)$ redundant computations.</p>
                <p>The Key-Value (KV) Cache stores previously computed Key and Value tensors in GPU high-bandwidth memory (HBM). For each new token, the model only computes Query for the current token and appends new Key and Value vectors to the cache.</p>
                <ul>
                    <li><strong>KV Cache Memory:</strong> $\text{Memory} = 2 \times 2 \times n_{\text{layers}} \times n_{\text{heads}} \times d_{\text{head}} \times N_{\text{tokens}} \times \text{sizeof(FP16)}$.</li><li><strong>Throughput Limit:</strong> In generation, GPU is memory-bandwidth bound, reading the vast KV cache for every single token.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{KV Cache Size (Bytes)} = 4 \times L \times H_{\text{kv}} \times D_{\text{head}} \times N_{\text{ctx}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Memory Fragmentation & PagedAttention</h3>
                <p>In naive inference servers, memory for the maximum possible sequence length (e.g. 8K tokens) is pre-allocated contiguously for each request. Because actual requests vary wildly in length, up to 60–80% of GPU VRAM was wasted due to internal and external memory fragmentation!</p>
                <p>Kwon et al. (2023) developed PagedAttention (the core of vLLM), inspired by virtual memory paging in operating systems. KV cache is divided into fixed-size physical blocks (e.g. 16 tokens). Blocks do not need to be contiguous in VRAM; a block table maps logical token positions to physical blocks, slashing memory waste to &lt;4%.</p>
                <ul>
                    <li><strong>Block Table:</strong> Virtual page table mapping logical sequence chunks to non-contiguous GPU memory blocks.</li><li><strong>Memory Utilization:</strong> Increases serving concurrency and throughput by 2x to 4x on the same hardware.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Waste}_{\text{PagedAttention}} < \frac{\text{Block Size}}{N_{\text{ctx}}} \approx 3\% - 4\% \quad (\text{vs } 60\% - 80\% \text{ Naive})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Grouped-Query Attention (GQA) & Multi-Query Attention</h3>
                <p>Multi-Head Attention (MHA) maintains independent Key and Value heads for every Query head ($H_{kv} = H_q$), causing massive KV cache bloat.</p>
                <p>Grouped-Query Attention (GQA, used in LLaMA-3) shares a single Key-Value head across a group of Query heads (e.g. 8 Query heads per 1 KV head). This slashes KV cache memory footprint by 8x with virtually zero degradation in model reasoning capability.</p>
                <ul>
                    <li><strong>Multi-Query Attention (MQA):</strong> 1 Key-Value head shared across all Query heads.</li><li><strong>Grouped-Query Attention (GQA):</strong> Balanced compromise grouping $G$ query heads per KV head ($8\times$ smaller cache).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{KV Memory Reduction} = \frac{H_q}{H_{kv}} \quad (\text{e.g. } 32/4 = 8\times \text{ Reduction in GQA})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">KV Cache VRAM Footprint & GQA Reduction Lab</div>
            <div class="lab-subtitle">Calculate KV cache memory consumption comparing Multi-Head Attention (MHA) to Grouped-Query Attention (GQA).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Context Length ($N$ tokens)</span><span class="ctrl-val" id="seq_kv_l4_val">16384</span></div>
                    <input type="range" class="ctrl-slider" id="seq_kv_l4" min="4096" max="65536" step="4096" value="16384" oninput="document.getElementById('seq_kv_l4_val').innerText = this.value + ''; updateLab_contextengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>GQA Sharing Ratio ($H_q / H_{kv}$)</span><span class="ctrl-val" id="gqa_ratio_l4_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="gqa_ratio_l4" min="1" max="8" step="1" value="8" oninput="document.getElementById('gqa_ratio_l4_val').innerText = this.value + ''; updateLab_contextengineering_4();">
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
                <div class="ro-label">Standard MHA KV Cache VRAM</div>
                <div class="ro-val" id="mha_mem_l4">16.0 GB (Per Stream)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">GQA Compressed KV Cache</div>
                <div class="ro-val" id="gqa_mem_l4">2.0 GB (8x Smaller)</div>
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
        <div class="quiz-q-wrap" id="q-contextengineering_l4_q1">
            <div class="quiz-q-text">What problem does PagedAttention solve in large language model inference engines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q1', 0)">A) Eliminates memory waste from external/internal fragmentation by storing KV cache in non-contiguous virtual memory blocks</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q1', 1)">B) Translates tokens into printable PDF pages</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q1', 2)">C) Overclocks the server power supply</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q1', 3)">D) Prevents users from typing long prompts</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l4_q2">
            <div class="quiz-q-text">How does Grouped-Query Attention (GQA) reduce KV cache memory consumption?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q2', 0)">A) Multiple Query heads share a single Key-Value head pair, reducing stored cache tensors by $H_q / H_{kv}$</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q2', 1)">B) It quantizes all tokens to 1-bit integers</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q2', 2)">C) It deletes the prompt after 3 seconds</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q2', 3)">D) It moves all computations to the client browser</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l4_q3">
            <div class="quiz-q-text">Why is autoregressive token generation primarily memory-bandwidth bound rather than compute bound?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q3', 0)">A) For each newly generated token, the entire multi-gigabyte KV cache must be read from GPU HBM into compute cores</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q3', 1)">B) CPUs do not have floating-point units</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q3', 2)">C) The internet connection is too slow</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l4_q3', 3)">D) Tokenizers require infinite memory</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: KV Cache Architecture & PagedAttention Engineer</h4>
            <p>Conferred for proficiency in autoregressive memory streaming, PagedAttention virtual block tables, and Grouped-Query Attention (GQA) compression.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsctx4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: PROMPT CACHING & PREFIX SHARING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Prompt Caching & Prefix Sharing</div>
            <div class="level-subtitle">Radix trees, prefix hash trees, Time-to-First-Token (TTFT) acceleration, shared system prompts, and multi-tenant cache reuse.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Prompt Caching & Radix Tree Lookups</h3>
                <p>In production multi-turn chat and agentic workflows, prompts often share identical starting text (system prompts, tool definitions, documentation). Recomputing attention over thousands of static tokens on every turn is wasteful.</p>
                <p>Prompt Caching retains the pre-computed KV cache states of frequent prompt prefixes in GPU memory. Incoming requests are tokenized and matched against a Radix Tree (trie) of cached KV states. Matching prefixes bypass prefill computation entirely!</p>
                <ul>
                    <li><strong>Radix Tree:</strong> Compact prefix tree indexing pre-computed KV cache tensor pointers.</li><li><strong>Cache Hit:</strong> Instantly reusing prefill states without executing transformer layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Prefill FLOPs} = \mathcal{O}((N_{\text{prompt}} - N_{\text{cached}})^2) \xrightarrow{N_{\text{cached}} \to N_{\text{prompt}}} \mathcal{O}(1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Time-to-First-Token (TTFT) Acceleration</h3>
                <p>User-perceived latency is dominated by Time-to-First-Token (TTFT)—the delay between clicking 'Send' and seeing the first streaming word appear. For a 10,000-token prompt, prefill can take 2 to 5 seconds.</p>
                <p>With a 95% prompt cache hit on the static documentation prefix, TTFT drops from 3,000 ms down to under 150 ms, providing an instantaneous interactive experience while cutting compute costs by up to 90%.</p>
                <ul>
                    <li><strong>Time-to-First-Token (TTFT):</strong> Latency required to process the input prompt and output the first token.</li><li><strong>Pre-fill vs Decode:</strong> Prefill is compute-bound (parallel GEMM); decode is memory-bound.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TTFT}_{\text{cached}} \approx \text{TTFT}_{\text{raw}} \times \left(1 - \frac{N_{\text{cached}}}{N_{\text{total}}}\right) + t_{\text{lookup}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Cache Eviction Policies (LRU vs LFU)</h3>
                <p>GPU VRAM cannot store infinite prefix caches. When memory reaches capacity, cache managers must evict older prefix blocks. Standard policies include Least Recently Used (LRU) and Least Frequently Used (LFU).</p>
                <p>Advanced hierarchical managers implement multi-tier caching: holding hot prefixes in ultra-fast GPU HBM, warm prefixes in host CPU DRAM via PCIe 5.0, and cold templates in NVMe SSDs.</p>
                <ul>
                    <li><strong>LRU Eviction:</strong> Discarding the prefix that has gone unqueried for the longest duration.</li><li><strong>Host-Offloaded Tier:</strong> Swapping warm KV cache blocks to CPU system memory over PCIe.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hit Rate} = \frac{\sum \text{Hits}_{\text{HBM}} + \text{Hits}_{\text{CPU DRAM}}}{\text{Total Requests}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Prefix Cache Hit Rate & TTFT Latency Lab</div>
            <div class="lab-subtitle">Simulate Time-to-First-Token (TTFT) acceleration as prompt prefix cache hit ratio scales.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prompt Length (Tokens)</span><span class="ctrl-val" id="raw_prompt_l5_val">16000</span></div>
                    <input type="range" class="ctrl-slider" id="raw_prompt_l5" min="2000" max="32000" step="2000" value="16000" oninput="document.getElementById('raw_prompt_l5_val').innerText = this.value + ''; updateLab_contextengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prefix Cache Hit (%)</span><span class="ctrl-val" id="cache_hit_pct_l5_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="cache_hit_pct_l5" min="0" max="95" step="5" value="80" oninput="document.getElementById('cache_hit_pct_l5_val').innerText = this.value + ''; updateLab_contextengineering_5();">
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
                <div class="ro-label">Time-to-First-Token (TTFT)</div>
                <div class="ro-val" id="ttft_out_l5">480 ms (80% faster)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Input Token Cost Savings</div>
                <div class="ro-val" id="cost_saved_l5">80.0% discounted</div>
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
        <div class="quiz-q-wrap" id="q-contextengineering_l5_q1">
            <div class="quiz-q-text">How does Prompt Caching drastically reduce Time-to-First-Token (TTFT)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q1', 0)">A) It reuses pre-computed KV cache tensors for identical prompt prefixes, bypassing transformer prefill computation</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q1', 1)">B) It translates the prompt into a faster language</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q1', 2)">C) It guesses what the user is going to type before they press enter</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q1', 3)">D) It runs the model on the user's phone instead</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l5_q2">
            <div class="quiz-q-text">What data structure is commonly utilized to index and match shared prompt prefix KV cache tensors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q2', 0)">A) A Radix Tree (Trie)</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q2', 1)">B) A Linked List</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q2', 2)">C) A Binary Search Tree</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q2', 3)">D) A Hash Table without collisions</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l5_q3">
            <div class="quiz-q-text">In multi-turn chat applications, why does prompt caching provide the greatest benefit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q3', 0)">A) Each subsequent turn shares the exact same historical prefix from earlier turns, yielding high cache hit rates</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q3', 1)">B) It clears the screen between messages</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q3', 2)">C) It allows the user to chat without an internet connection</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l5_q3', 3)">D) It reduces the size of the computer battery</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Prompt Caching & Low-Latency Systems Specialist</h4>
            <p>Conferred for mastery of radix tree prefix caching, TTFT acceleration pipelines, and multi-tier KV memory offload architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsctx5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: CONTEXT COMPRESSION & SELECTIVE DISTILLATION -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Context Compression & Selective Distillation</div>
            <div class="level-subtitle">Selective token pruning, LLMLingua information-entropy filtering, AutoCompressor summary tokens, and attention heatmaps.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Information Entropy & Selective Pruning</h3>
                <p>Natural language is notoriously redundant: up to 50–70% of words in a document (articles, filler, verbose syntax) contribute negligible semantic value to the reasoning task. Jiang et al. (2023) introduced LLMLingua.</p>
                <p>A lightweight small language model evaluates the conditional perplexity and information entropy of each token in the prompt. Low-perplexity tokens (predictable filler) are selectively pruned, compressing prompts by 2x to 5x while preserving reasoning fidelity.</p>
                <ul>
                    <li><strong>Token Perplexity Filtering:</strong> Dropping tokens with lowest surprise values (predictable filler).</li><li><strong>Budget Control:</strong> Adaptively allocating higher token retention to dense code and tables.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Prune Token } t_i \iff H(t_i \mid t_{<i}) \le \tau \quad (H = -\log_2 P(t_i \mid t_{<i}))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Soft Summary Tokens & AutoCompressors</h3>
                <p>Rather than dropping tokens, AutoCompressors train models to compress long text segments into a compact sequence of learnable 'Summary Tokens'.</p>
                <p>For every 512 tokens of raw text, the encoder outputs 8 dense summary tokens that carry the semantic and relational context forward into subsequent attention layers, reducing effective sequence length by 64x.</p>
                <ul>
                    <li><strong>Summary Tokens:</strong> Learned dense continuous vectors summarizing preceding token blocks.</li><li><strong>Segmented Attention:</strong> Bounding quadratic attention within local segments while passing summary tokens across segments.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{S}_{\text{summary}} = \text{Compress}(\mathbf{X}_{1:512}) \in \mathbb{R}^{8 \times d} \quad (64\times \text{ Compression})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Attention Heatmaps & Saliency Allocation</h3>
                <p>Post-hoc attention analysis reveals that models attend heavily to specific token types: punctuation anchors, named entities, and numerical values. Saliency maps compute the gradient of the output logits with respect to input token embeddings.</p>
                <p>Dynamic context allocators use these saliency scores to construct non-uniform attention masks (StreamingLLM, SnapKV), preserving initial 'attention sink' tokens and recent local tokens while discarding the inactive middle.</p>
                <ul>
                    <li><strong>Attention Sinks:</strong> Early prompt tokens (first 1–4 tokens) that absorb massive baseline attention softmax scores.</li><li><strong>StreamingLLM:</strong> Preserving initial sinks + rolling local window for infinite streaming without degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Active Tokens} = \{\text{Sink Tokens}_{1:4}\} \cup \{\text{Rolling Window}_{t-W:t}\}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">LLMLingua Token Entropy Compression Lab</div>
            <div class="lab-subtitle">Simulate information-entropy compression pruning across varying threshold levels $\tau$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Compression Ratio</span><span class="ctrl-val" id="comp_ratio_l6_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="comp_ratio_l6" min="1.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('comp_ratio_l6_val').innerText = this.value + ''; updateLab_contextengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Technical/Code Density (%)</span><span class="ctrl-val" id="code_density_l6_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="code_density_l6" min="10" max="90" step="10" value="40" oninput="document.getElementById('code_density_l6_val').innerText = this.value + ''; updateLab_contextengineering_6();">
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
                <div class="ro-label">Tokens Pruned</div>
                <div class="ro-val" id="tokens_saved_l6">66.7% pruned</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Downstream Reasoning Retention</div>
                <div class="ro-val" id="perf_retent_l6">98.2% accuracy retained</div>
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
        <div class="quiz-q-wrap" id="q-contextengineering_l6_q1">
            <div class="quiz-q-text">What is the role of 'Attention Sinks' discovered in StreamingLLM?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q1', 0)">A) Initial 1–4 tokens in the sequence absorb massive default attention scores; keeping them prevents model collapse during infinite generation</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q1', 1)">B) They drain heat from the GPU</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q1', 2)">C) They delete corrupted tokens</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q1', 3)">D) They encrypt the model weights</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l6_q2">
            <div class="quiz-q-text">How does LLMLingua compress long prompts without losing key facts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q2', 0)">A) Uses a small language model to calculate token perplexity and prunes low-information predictable filler words</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q2', 1)">B) Translates the prompt into emoji</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q2', 2)">C) Deletes every word longer than 5 letters</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q2', 3)">D) Zips the text into a .gz file</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l6_q3">
            <div class="quiz-q-text">What is the primary advantage of AutoCompressor summary tokens over hard token dropping?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q3', 0)">A) Continuous summary tokens condense dense multi-token relationships into compact vectors rather than discarding information completely</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q3', 1)">B) Summary tokens cost zero memory</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q3', 2)">C) They work without neural networks</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l6_q3', 3)">D) They make generation run backward</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Context Compression & Token Distillation Scientist</h4>
            <p>Conferred for advanced research mastery of LLMLingua entropy pruning, attention sink mechanics, and learned continuous summary token distillation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsctx6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: INFINITE CONTEXT & STATE-SPACE HYBRID FRONTIERS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Infinite Context & State-Space Hybrid Frontiers</div>
            <div class="level-subtitle">Mamba Selective State-Space Models (SSM), linear recurrent attention, Titans memory architectures, and million-token needle-in-a-haystack verification.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Linear Attention & State-Space Models (Mamba)</h3>
                <p>Quadratic attention will always face physical scaling limits at 10M+ tokens. State-Space Models (SSMs) like Mamba (Gu & Dao, 2023) replace the quadratic attention matrix with continuous-time linear differential state transitions.</p>
                <p>Mamba introduces input-dependent selection mechanisms ($\mathbf{B}(t), \mathbf{C}(t), \Delta(t)$), allowing the model to filter irrelevant information or remember key facts indefinitely with strict linear $O(N)$ computational complexity and constant $O(1)$ memory inference time.</p>
                <ul>
                    <li><strong>Linear Complexity:</strong> Training scales as $O(N)$; generation requires constant $O(1)$ memory per token.</li><li><strong>Hardware-Aware Scan:</strong> Fusing state-space recurrence into fast GPU SRAM to bypass HBM bandwidth limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$h'(t) = \mathbf{A} h(t) + \mathbf{B} x(t), \quad y(t) = \mathbf{C} h(t) + \mathbf{D} x(t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Hybrid Architectures & Long-Term Memory (Titans)</h3>
                <p>Pure SSMs excel at linear throughput but struggle with complex associative recall (e.g. tracking phone numbers across 100 pages). Frontier systems deploy Hybrid Architectures (e.g. Jamba, Samba), interleaving Transformer attention layers with Mamba SSM layers.</p>
                <p>Google's Titans architecture introduces a Neural Long-Term Memory module that learns to surprise-update its internal weights at test time, storing an effectively unbounded cognitive horizon.</p>
                <ul>
                    <li><strong>Hybrid Layers:</strong> 1 Transformer layer every 4 to 8 Mamba layers for peak associative recall + linear speed.</li><li><strong>Test-Time Weight Updating:</strong> Fast-weight memory updating weights dynamically during sequence traversal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{W}_{t+1} = (1 - \alpha_t) \mathbf{W}_t + \eta_t (\mathbf{v}_t - \mathbf{W}_t \mathbf{k}_t) \mathbf{k}_t^T \quad (\text{Titans Memory Update})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Needle-in-a-Haystack (NIAH) Empirical Verification</h3>
                <p>Claiming a 1,000,000-token context window is meaningless if the model cannot find a single critical sentence buried at 500,000 tokens. The Needle-in-a-Haystack (NIAH) benchmark evaluates multi-depth retrieval.</p>
                <p>A synthetic fact ('The secret password to the vault is BlueFalcon99') is randomly inserted at depth $d \in [0\%, 100\%]$ across sequence length $N \in [10\text{K}, 1\text{M}]$. High-performing context architectures achieve a green 100% retrieval grid across all depths and lengths.</p>
                <ul>
                    <li><strong>NIAH Stress Testing:</strong> Proving perfect retrieval across all context depths ($0\%$ to $100\%$).</li><li><strong>Multi-Needle Reasoning:</strong> Requiring the model to synthesize clues from 3 to 5 distinct needles scattered across 1 million tokens.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Recall Rate} = \frac{1}{|D| \times |L|} \sum_{d \in D} \sum_{l \in L} \mathbb{I}(\text{Retrieve}(\text{Needle}, d, l) == \text{ExactMatch})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Needle-in-a-Haystack (NIAH) Retrieval Simulator</div>
            <div class="lab-subtitle">Test synthetic fact retrieval across context lengths up to 1,000,000 tokens and varying needle depth percentages.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Haystack Length ($N$ tokens)</span><span class="ctrl-val" id="haystack_len_l7_val">500000</span></div>
                    <input type="range" class="ctrl-slider" id="haystack_len_l7" min="100000" max="1000000" step="100000" value="500000" oninput="document.getElementById('haystack_len_l7_val').innerText = this.value + ''; updateLab_contextengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Needle Insertion Depth (%)</span><span class="ctrl-val" id="needle_depth_l7_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="needle_depth_l7" min="5" max="95" step="5" value="50" oninput="document.getElementById('needle_depth_l7_val').innerText = this.value + ''; updateLab_contextengineering_7();">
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
                <div class="ro-label">Retrieval Accuracy Score</div>
                <div class="ro-val" id="niah_status_l7">100.0% (Perfect Retrieval)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mamba-Hybrid Search Time</div>
                <div class="ro-val" id="latency_niah_l7">340 ms (Linear O(N))</div>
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
        <div class="quiz-q-wrap" id="q-contextengineering_l7_q1">
            <div class="quiz-q-text">How does Mamba (Selective State-Space Model) achieve linear $O(N)$ computational complexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q1', 0)">A) It replaces pairwise attention matrices with continuous-time recurrent state-space transitions with input-dependent selection</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q1', 1)">B) It deletes all words that appear more than once</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q1', 2)">C) It uses only 1 CPU core</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q1', 3)">D) It runs on paper rather than silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l7_q2">
            <div class="quiz-q-text">What does the Needle-in-a-Haystack (NIAH) benchmark rigorously measure in long-context models?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q2', 0)">A) The model's ability to locate and retrieve a specific isolated fact placed at various depths across extreme sequence lengths</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q2', 1)">B) The physical weight of the server</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q2', 2)">C) The download speed of the model weights</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q2', 3)">D) The spelling accuracy of the prompt</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-contextengineering_l7_q3">
            <div class="quiz-q-text">Why are hybrid Transformer-Mamba architectures (like Jamba) widely adopted for frontier long-context systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q3', 0)">A) They combine the linear $O(N)$ inference speed and low memory of Mamba with the precise associative recall of Transformer attention</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q3', 1)">B) They require zero training data</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q3', 2)">C) They allow the model to run without electricity</button>                <button class="quiz-option" onclick="checkQuiz('contextengineering_l7_q3', 3)">D) They make all responses rhyme</button>
            </div>
            <div class="quiz-explanation" id="exp-contextengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Context Architecture & Attention Allocation Fellow</h4>
            <p>Conferred for lifetime visionary leadership in context engineering: from sub-word BPE tokenization and Rotary Position Embeddings to PagedAttention KV architectures, prefix caching, and million-token State-Space hybrid systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsctx7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Context Architecture & Attention Allocation Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CTX-L1-00000000-VERIFIED</div>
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
    "contextengineering_l1_q1": {
        "correct": 0,
        "exp": "The context window defines the maximum sequence length (in tokens) that the transformer attention mechanism can compute over at once."
    },
    "contextengineering_l1_q2": {
        "correct": 0,
        "exp": "As an empirical rule of thumb, 1 word is roughly 1.33 tokens; $750 \\times 1.333 \\approx 1,000$ tokens."
    },
    "contextengineering_l1_q3": {
        "correct": 0,
        "exp": "Trimming irrelevant text frees up window capacity and prevents the model's attention heads from being distracted by uninformative tokens."
    },
    "contextengineering_l2_q1": {
        "correct": 0,
        "exp": "Self-attention computes an $N \\times N$ pairwise similarity matrix, resulting in quadratic $O(N^2)$ scaling."
    },
    "contextengineering_l2_q2": {
        "correct": 0,
        "exp": "BPE compresses common sub-words into single token IDs while ensuring any character can be broken into individual UTF-8 bytes."
    },
    "contextengineering_l2_q3": {
        "correct": 0,
        "exp": "If the context window is completely saturated by input prompt tokens, the model has zero room left to generate output tokens."
    },
    "contextengineering_l3_q1": {
        "correct": 0,
        "exp": "RoPE applies 2D rotations such that the inner product of Query at position $m$ and Key at position $n$ depends purely on relative offset $m - n$."
    },
    "contextengineering_l3_q2": {
        "correct": 0,
        "exp": "Without positional scaling (like NTK or YaRN), unseen position angles create out-of-distribution rotational frequencies, causing model output to degrade into gibberish."
    },
    "contextengineering_l3_q3": {
        "correct": 0,
        "exp": "YaRN treats different RoPE frequency bands separately, avoiding the blurring of sharp local token positions while expanding global sequence boundaries."
    },
    "contextengineering_l4_q1": {
        "correct": 0,
        "exp": "PagedAttention treats KV cache like virtual memory pages, dynamically allocating small non-contiguous blocks to reduce memory waste from >60% to <4%."
    },
    "contextengineering_l4_q2": {
        "correct": 0,
        "exp": "GQA groups multiple query heads together to read from a shared Key-Value head, slashing KV cache memory footprint by 4x to 8x."
    },
    "contextengineering_l4_q3": {
        "correct": 0,
        "exp": "Generating a single token does very little arithmetic per byte read, forcing execution units to wait on memory bus bandwidth while streaming the KV cache."
    },
    "contextengineering_l5_q1": {
        "correct": 0,
        "exp": "Prompt caching matches incoming prompts against a prefix tree of stored KV cache blocks, eliminating redundant forward passes over static instructions."
    },
    "contextengineering_l5_q2": {
        "correct": 0,
        "exp": "Radix trees (compact prefix tries) efficiently match common token sequences and manage branching sub-prefixes."
    },
    "contextengineering_l5_q3": {
        "correct": 0,
        "exp": "Chat conversations append new messages onto existing histories; the entire previous conversation acts as a cached prefix for the next turn."
    },
    "contextengineering_l6_q1": {
        "correct": 0,
        "exp": "StreamingLLM proved that the initial tokens act as attention sinks absorbing baseline softmax mass; retaining them enables stable generation over millions of tokens."
    },
    "contextengineering_l6_q2": {
        "correct": 0,
        "exp": "LLMLingua calculates conditional entropy and perplexity, selectively stripping low-information filler while retaining high-entropy key entities and relations."
    },
    "contextengineering_l6_q3": {
        "correct": 0,
        "exp": "Summary tokens map entire paragraphs into compact learned vector embeddings, preserving distributed semantic nuance that hard token deletion loses."
    },
    "contextengineering_l7_q1": {
        "correct": 0,
        "exp": "Mamba formulates sequence processing as a selective linear state-space recurrence, scaling linearly with sequence length while maintaining constant generation memory."
    },
    "contextengineering_l7_q2": {
        "correct": 0,
        "exp": "NIAH evaluates factual recall fidelity across a 2D matrix of sequence lengths and insertion depths to ensure models don't suffer from attention blind spots."
    },
    "contextengineering_l7_q3": {
        "correct": 0,
        "exp": "Hybrids balance the strengths of both paradigms: Mamba layers handle massive context throughput with linear scaling, while sparse attention layers preserve pinpoint associative recall."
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
        "title": "Junior Context Budgeting Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in context window concepts, sub-word tokenization ratios, and prompt relevance hygiene."
    },
    "2": {
        "title": "Tokenization & Quadratic Attention Analyst",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in Byte-Pair Encoding dictionaries, attention matrix $O(N^2)$ complexity scaling, and zone budget management."
    },
    "3": {
        "title": "Positional Embeddings & Long-Context Architect",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of transformer permutation invariance, Rotary Position Embeddings (RoPE), and NTK-aware/YaRN context scaling."
    },
    "4": {
        "title": "KV Cache Architecture & PagedAttention Engineer",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for proficiency in autoregressive memory streaming, PagedAttention virtual block tables, and Grouped-Query Attention (GQA) compression."
    },
    "5": {
        "title": "Prompt Caching & Low-Latency Systems Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of radix tree prefix caching, TTFT acceleration pipelines, and multi-tier KV memory offload architectures."
    },
    "6": {
        "title": "Context Compression & Token Distillation Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of LLMLingua entropy pruning, attention sink mechanics, and learned continuous summary token distillation."
    },
    "7": {
        "title": "Distinguished Context Architecture & Attention Allocation Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in context engineering: from sub-word BPE tokenization and Rotary Position Embeddings to PagedAttention KV architectures, prefix caching, and million-token State-Space hybrid systems."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsctx' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CTX-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_contextengineering_1() {

                        const words = parseFloat(document.getElementById('doc_words_l1').value);
                        const turns = parseFloat(document.getElementById('chat_turns_l1').value);
                        // Document tokens + 150 tokens per turn
                        const doc_tokens = words * 1.333;
                        const chat_tokens = turns * 150;
                        const total = Math.round(doc_tokens + chat_tokens);
                        const pct = ((total / 8000) * 100).toFixed(1);
                        document.getElementById('tokens_used_l1').textContent = total.toLocaleString() + ' tokens';
                        document.getElementById('budget_pct_l1').textContent = pct + '% used (8K Window)';
                    
}
function updateLab_contextengineering_2() {

                        const n = parseFloat(document.getElementById('seq_n_l2').value);
                        const h = parseFloat(document.getElementById('heads_h_l2').value);
                        // Memory = H * N * N * 2 bytes (FP16)
                        const bytes = h * n * n * 2;
                        const gb = (bytes / (1024 * 1024 * 1024)).toFixed(2);
                        const scale = (Math.pow(n / 2048, 2)).toFixed(1);
                        document.getElementById('attn_bytes_l2').textContent = gb + ' GB';
                        document.getElementById('scale_factor_l2').textContent = scale + 'x higher compute';
                    
}
function updateLab_contextengineering_3() {

                        const m = parseFloat(document.getElementById('pos_m_l3').value);
                        const n = parseFloat(document.getElementById('pos_n_l3').value);
                        const dist = Math.abs(m - n);
                        // Empirical RoPE attention decay
                        const atten = Math.max(0.05, (1.0 / (1.0 + 0.04 * dist))).toFixed(2);
                        document.getElementById('rel_dist_l3').textContent = dist + ' tokens';
                        document.getElementById('rope_atten_l3').textContent = atten + ' (Natural Decay)';
                    
}
function updateLab_contextengineering_4() {

                        const n = parseFloat(document.getElementById('seq_kv_l4').value);
                        const gqa = parseFloat(document.getElementById('gqa_ratio_l4').value);
                        // Standard 70B model: 80 layers, 64 heads, 128 dim, FP16 (2 bytes)
                        // 2 * 2 * 80 * 64 * 128 * N * 2
                        const bytes_mha = 2 * 2 * 80 * 64 * 128 * n;
                        const gb_mha = (bytes_mha / (1024 * 1024 * 1024)).toFixed(1);
                        const gb_gqa = (parseFloat(gb_mha) / gqa).toFixed(1);
                        document.getElementById('mha_mem_l4').textContent = gb_mha + ' GB';
                        document.getElementById('gqa_mem_l4').textContent = gb_gqa + ' GB (' + gqa + 'x Smaller)';
                    
}
function updateLab_contextengineering_5() {

                        const tokens = parseFloat(document.getElementById('raw_prompt_l5').value);
                        const hit = parseFloat(document.getElementById('cache_hit_pct_l5').value) / 100;
                        // Base prefill: ~0.15ms per token on H100
                        const base_ttft = tokens * 0.15;
                        const cached_ttft = Math.max(80, base_ttft * (1 - hit) + 30).toFixed(0);
                        const speedup = (((base_ttft - cached_ttft) / base_ttft) * 100).toFixed(0);
                        document.getElementById('ttft_out_l5').textContent = cached_ttft + ' ms (' + speedup + '% faster)';
                        document.getElementById('cost_saved_l5').textContent = (hit * 100).toFixed(1) + '% discounted';
                    
}
function updateLab_contextengineering_6() {

                        const ratio = parseFloat(document.getElementById('comp_ratio_l6').value);
                        const code = parseFloat(document.getElementById('code_density_l6').value) / 100;
                        const pruned_pct = ((1 - (1 / ratio)) * 100).toFixed(1);
                        // Higher code density makes extreme compression slightly harder
                        const penalty = (ratio - 1) * (code * 1.5);
                        const retent = Math.max(88, Math.min(99.5, (100 - penalty))).toFixed(1);
                        document.getElementById('tokens_saved_l6').textContent = pruned_pct + '% pruned';
                        document.getElementById('perf_retent_l6').textContent = retent + '% accuracy retained';
                    
}
function updateLab_contextengineering_7() {

                        const n = parseFloat(document.getElementById('haystack_len_l7').value);
                        const d = parseFloat(document.getElementById('needle_depth_l7').value);
                        // Linear search time for hybrid
                        const time_ms = Math.round((n / 1000000) * 650 + 20);
                        let score = '100.0% (Perfect Retrieval)';
                        if (n >= 800000 && d >= 40 && d <= 60) score = '99.4% (Minor Attenuation)';
                        document.getElementById('niah_status_l7').textContent = score;
                        document.getElementById('latency_niah_l7').textContent = time_ms + ' ms (Linear O(N))';
                    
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
    updateLab_contextengineering_1();
    updateLab_contextengineering_2();
    updateLab_contextengineering_3();
    updateLab_contextengineering_4();
    updateLab_contextengineering_5();
    updateLab_contextengineering_6();
    updateLab_contextengineering_7();
    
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
