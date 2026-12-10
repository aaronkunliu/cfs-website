<?php
// CFS Harness Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Harness Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Harness Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The rigorous science of building test environments, evaluation harnesses, simulation benches, and continuous verification pipelines: unit test assertions, hardware-in-the-loop (HIL) emulation, LLM benchmark scaffolds (pass@k), chaos fault injection, and coverage-guided fuzz testing.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/harnessengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Harness Engineering | CFS Masterclasses">
    <meta property="og:description" content="The rigorous science of building test environments, evaluation harnesses, simulation benches, and continuous verification pipelines: unit test assertions, hardware-in-the-loop (HIL) emulation, LLM benchmark scaffolds (pass@k), chaos fault injection, and coverage-guided fuzz testing.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/harnessengineering.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=2">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php" style="color: #76b900; font-weight: 700;">Harness <span class="univ-badge">Active</span></a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Test Fixtures & Assertions to Hardware-in-the-Loop Emulation & Coverage-Guided Fuzzing
    </div>
    <h1>Harness Engineering</h1>
    <p>The rigorous science of building test environments, evaluation harnesses, simulation benches, and continuous verification pipelines: unit test assertions, hardware-in-the-loop (HIL) emulation, LLM benchmark scaffolds (pass@k), chaos fault injection, and coverage-guided fuzz testing.</p>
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

<!-- LEVEL 1: CHECKING YOUR WORK -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Checking Your Work</div>
            <div class="level-subtitle">Discover how engineers build test benches to inspect machines before they fly, why testing saves lives, and how computers check their own answers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is a Test Harness?</h3>
                <p>Before a rocket launches into space or an airplane takes off, engineers don't just cross their fingers and hope it works. They attach the engine to a strong metal frame called a Test Stand or Harness!</p>
                <p>The harness holds the engine safely, measures temperatures and vibrations, and checks every part before it ever touches the sky. In software, a Test Harness is a program that runs code through tests to make sure there are zero bugs.</p>
                <ul>
                    <li><strong>Test Harness:</strong> A software and hardware frame designed to run tests and collect measurement results.</li><li><strong>System Under Test (SUT):</strong> The program, chip, or robot being inspected.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Reliability} = \frac{\text{Passed Tests}}{\text{Total Tests Run}} \times 100\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Passing and Failing Tests</h3>
                <p>A test asks a simple question: 'If I give you 2 + 2, do you give back 4?' If the computer answers 4, the test passes with a bright green checkmark!</p>
                <p>If the computer answers 5, a red warning flashes. Catching mistakes early in the test harness is fun and easy, but letting a bug escape into the real world can cause headaches.</p>
                <ul>
                    <li><strong>Assertion:</strong> A rule stating what the correct answer MUST be.</li><li><strong>Test Case:</strong> A specific set of inputs and expected correct outputs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{assert}(\text{Calculated} == \text{Expected}) \implies \text{Pass / Fail}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Testing Many Situations</h3>
                <p>If you only test a raincoat on a sunny day, you don't know if it actually works! You have to test it under heavy rain, freezing snow, and windy storms.</p>
                <p>A great test harness tests normal situations, strange edge cases, and unexpected emergencies so the software never crashes.</p>
                <ul>
                    <li><strong>Edge Case:</strong> An unusual or extreme input (like entering zero, negative numbers, or gigantic text).</li><li><strong>Test Suite:</strong> A collection of hundreds of tests running together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TestSuite} = \{\text{Normal Cases}\} \cup \{\text{Edge Cases}\} \cup \{\text{Stress Cases}\}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Test Harness Pass/Fail Assertion Simulator</div>
            <div class="lab-subtitle">Run automated assertion tests across math functions to evaluate pass rates and catch logic defects.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Cases Run</span><span class="ctrl-val" id="test_count_l1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="test_count_l1" min="5" max="50" step="5" value="20" oninput="document.getElementById('test_count_l1_val').innerText = this.value + ''; updateLab_harnessengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Simulated Code Bugs</span><span class="ctrl-val" id="defect_rate_l1_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="defect_rate_l1" min="0" max="5" step="1" value="1" oninput="document.getElementById('defect_rate_l1_val').innerText = this.value + ''; updateLab_harnessengineering_1();">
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
                <div class="ro-label">Tests Passed</div>
                <div class="ro-val" id="pass_count_l1">19 of 20 Passed</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Harness Verification Status</div>
                <div class="ro-val" id="harness_status_l1">FAILED: 1 Bug Detected (Red Light)</div>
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
        <div class="quiz-q-wrap" id="q-harnessengineering_l1_q1">
            <div class="quiz-q-text">What is a 'Test Harness' in software and systems engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q1', 0)">A) An automated testing framework that executes test cases, provides mock inputs, and records pass/fail metrics</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q1', 1)">B) A leather strap used for climbing trees</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q1', 2)">C) A cable that connects monitors</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q1', 3)">D) A tool that deletes code files</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l1_q2">
            <div class="quiz-q-text">What is an 'Assertion' in an automated test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q2', 0)">A) A programmatic statement verifying that an actual result matches the expected ground-truth condition</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q2', 1)">B) An opinion expressed in a chat room</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q2', 2)">C) A print statement displaying numbers</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q2', 3)">D) A comment in code</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l1_q3">
            <div class="quiz-q-text">Why is testing 'edge cases' critical in engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q3', 0)">A) Bugs frequently hide in unusual boundary conditions like zero values, empty files, or maximum limits</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q3', 1)">B) Edge cases are the only tests that matter</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q3', 2)">C) Edge cases make code run faster</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l1_q3', 3)">D) Computers only fail on simple numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Test Harness Certificate</h4>
            <p>Conferred for foundational competence in test harness frameworks, programmatic assertions, and boundary edge-case coverage.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfshar1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: UNIT TESTING & MOCKING FRAMEWORKS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Unit Testing & Mocking Frameworks</div>
            <div class="level-subtitle">Test fixtures, setup/teardown cycles, code coverage metrics (line/branch coverage), and mocking external dependencies.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Test Fixtures & Setup/Teardown</h3>
                <p>Tests must be completely independent: test B should never fail just because test A left garbage behind in a database. Test fixtures create clean, reproducible starting states.</p>
                <p>In frameworks like pytest, <code>setup()</code> runs before each test to initialize fresh objects or temporary directories, and <code>teardown()</code> runs afterward to clean up files and close connections.</p>
                <ul>
                    <li><strong>Test Isolation:</strong> Guaranteeing no state leaks between sequential test runs.</li><li><strong>Hermetic Tests:</strong> Self-contained tests that produce identical results anywhere.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Test Execution: } \text{Setup}() \to \text{Execute Test}() \to \text{Assert}() \to \text{Teardown}()$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Code Coverage Metrics</h3>
                <p>How do you know if your test suite is thorough? Code Coverage tools measure which lines and branches of your program were executed during testing.</p>
                <p>Line Coverage measures the percentage of code statements executed. Branch Coverage is more rigorous: it ensures that every <code>if/else</code> decision path has been traversed in both True and False directions.</p>
                <ul>
                    <li><strong>Line Coverage:</strong> $\text{Coverage} = \frac{\text{Lines Executed}}{\text{Total Executable Lines}} \times 100\%$.</li><li><strong>Branch Coverage:</strong> Verifying both branches of every conditional decision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Coverage}_{\text{branch}} = \frac{\text{Branches Evaluated (True + False)}}{2 \times \text{Total Conditions}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Mocking External Services</h3>
                <p>If your program sends a payment to a bank or calls an expensive cloud API, you cannot execute real financial transactions during automated testing! Mocking replaces real external services with simulated clones.</p>
                <p>A Mock Object mimics the real service's interface, returning pre-programmed responses (e.g. <code>mock_payment_api.return_value = {'status': 'SUCCESS'}</code>) and verifying that your code called the service with the right parameters.</p>
                <ul>
                    <li><strong>Mocking / Stubs:</strong> Simulated objects imitating real dependencies without external side effects.</li><li><strong>Call Verification:</strong> Checking <code>mock.assert_called_once_with(amount=100)</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{System} \to \text{Mock Service (In-Memory)} \xrightarrow{\text{Pre-configured Return}} \text{Fast Deterministic Test}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Code Coverage & Branch Analysis Lab</div>
            <div class="lab-subtitle">Observe line and branch coverage percentage as test cases are added to cover edge branches.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Happy Path Tests Added</span><span class="ctrl-val" id="happy_test_l2_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="happy_test_l2" min="1" max="5" step="1" value="3" oninput="document.getElementById('happy_test_l2_val').innerText = this.value + ''; updateLab_harnessengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Error/Exception Tests Added</span><span class="ctrl-val" id="error_test_l2_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="error_test_l2" min="0" max="5" step="1" value="2" oninput="document.getElementById('error_test_l2_val').innerText = this.value + ''; updateLab_harnessengineering_2();">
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
                <div class="ro-label">Line Code Coverage</div>
                <div class="ro-val" id="cov_line_l2">92.0%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Branch Decision Coverage</div>
                <div class="ro-val" id="cov_branch_l2">83.3% (All Paths Covered)</div>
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
        <div class="quiz-q-wrap" id="q-harnessengineering_l2_q1">
            <div class="quiz-q-text">Why is 'Mocking' used when testing code that interacts with external web APIs or databases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q1', 0)">A) Simulates external dependencies in-memory, making tests fast, deterministic, free of charge, and isolated from outages</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q1', 1)">B) Mocking makes fun of other programmers' mistakes</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q1', 2)">C) It slows down tests to make them more realistic</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q1', 3)">D) It replaces the computer with a virtual machine</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l2_q2">
            <div class="quiz-q-text">What is the difference between Line Coverage and Branch Coverage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q2', 0)">A) Line coverage measures executed statements; branch coverage ensures both True and False paths of every condition are tested</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q2', 1)">B) Branch coverage only applies to tree algorithms</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q2', 2)">C) Line coverage is always 100%</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q2', 3)">D) There is no difference</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l2_q3">
            <div class="quiz-q-text">What is the purpose of the <code>teardown()</code> function in a test fixture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q3', 0)">A) Cleans up created resources (temporary files, open sockets, database entries) to ensure subsequent tests run in a clean state</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q3', 1)">B) Deletes the source code of the project</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q3', 2)">C) Turns off the power to the server</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l2_q3', 3)">D) Prints the test results onto paper</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Unit Testing & Mocking Specialist</h4>
            <p>Conferred for competence in hermetic test fixtures, line/branch coverage analysis, and external service mocking architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfshar2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: HARDWARE-IN-THE-LOOP & RTL EMULATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Hardware-in-the-Loop & RTL Emulation</div>
            <div class="level-subtitle">Verilator cycle-accurate simulation, FPGA hardware emulation, Hardware-in-the-Loop (HIL) testbenches, and Universal Verification Methodology (UVM).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Cycle-Accurate RTL Simulation (Verilator)</h3>
                <p>Before manufacturing a physical microchip costing $50 million in foundry mask tooling, chip architects must verify the circuit down to the exact clock cycle. Register Transfer Level (RTL) code written in SystemVerilog describes the flip-flops and logic gates.</p>
                <p>Software simulators like Verilator compile Verilog directly into highly optimized multithreaded C++ models, simulating millions of clock cycles per second to verify logic correctness on standard x86 servers.</p>
                <ul>
                    <li><strong>RTL Compilation:</strong> Converting hardware description logic into cycle-accurate software models.</li><li><strong>Clock Cycle Accuracy:</strong> Tracking signal transitions at every rising and falling clock edge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Speed}_{\text{Verilator}} \approx 10^5 - 10^7 \text{ Cycles/Second on CPU}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>FPGA Hardware Emulation Harnesses</h3>
                <p>Even high-speed software simulation is too slow to boot a modern operating system (like Linux) on a simulated CPU, which takes months in software! Hardware Emulation synthesizes the RTL design onto massive arrays of FPGAs (Field-Programmable Gate Arrays, e.g. Cadence Palladium, Synopsys Zebu).</p>
                <p>FPGA emulation executes hardware logic at megahertz clock speeds ($1 - 50 \text{ MHz}$), booting Linux and running real software benchmarks in minutes while maintaining 100% hardware fidelity.</p>
                <ul>
                    <li><strong>FPGA Emulation:</strong> Mapping gate netlists to programmable hardware for MHz-speed pre-silicon verification.</li><li><strong>Speedup vs Software:</strong> Accelerates simulation speed by $1,000\times$ to $10,000\times$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Speedup} = \frac{f_{\text{FPGA}} (10 \text{ MHz})}{f_{\text{Sim}} (1 \text{ kHz})} \approx 10,000\times \text{ Faster}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Hardware-in-the-Loop (HIL) Testbenches</h3>
                <p>In automotive, aerospace, and medical robotics, software interacts with physical sensors, motors, and hydraulic actuators. In Hardware-in-the-Loop (HIL) testing, the real electronic control unit (ECU) is connected to a high-speed real-time computer that electrically simulates the physical world.</p>
                <p>The simulator generates sensor voltages (wheel speed, battery thermals) and absorbs actuator currents in real time ($\Delta t &lt; 1 \text{ ms}$), testing crash-avoidance and emergency braking safely in a lab.</p>
                <ul>
                    <li><strong>Physical Transducers:</strong> Generating real analog voltages and CAN/Ethernet bus traffic.</li><li><strong>Real-Time Simulation:</strong> Bounded sub-millisecond execution guaranteeing hard real-time synchronization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HIL Loop: } \text{Real ECU} \xrightarrow{\text{Actuator Signals}} \text{Real-Time Simulator} \xrightarrow{\text{Sensor Voltages}} \text{Real ECU}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">RTL Simulation vs FPGA Emulation Speedup Lab</div>
            <div class="lab-subtitle">Compare OS boot time on a new CPU design across Software RTL simulation vs FPGA Hardware Emulation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CPU Cycles to Boot Linux (Millions)</span><span class="ctrl-val" id="boot_cycles_l3_val">500</span></div>
                    <input type="range" class="ctrl-slider" id="boot_cycles_l3" min="100" max="1000" step="100" value="500" oninput="document.getElementById('boot_cycles_l3_val').innerText = this.value + ''; updateLab_harnessengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>FPGA Emulation Speed (MHz)</span><span class="ctrl-val" id="fpga_mhz_l3_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="fpga_mhz_l3" min="2" max="20" step="2" value="10" oninput="document.getElementById('fpga_mhz_l3_val').innerText = this.value + ''; updateLab_harnessengineering_3();">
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
                <div class="ro-val" id="sim_time_l3">13.9 Hours (Too Slow)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">FPGA Emulation Time</div>
                <div class="ro-val" id="fpga_time_l3">50.0 Seconds (1,000x faster)</div>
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
        <div class="quiz-q-wrap" id="q-harnessengineering_l3_q1">
            <div class="quiz-q-text">Why is Hardware-in-the-Loop (HIL) testing indispensable in automotive and aerospace development?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q1', 0)">A) Allows real physical electronic controllers to be tested against simulated physics environments without risking human life or destroying hardware</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q1', 1)">B) HIL makes car engines use less gasoline</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q1', 2)">C) It paints the car body automatically</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q1', 3)">D) It replaces all electronic chips with software</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l3_q2">
            <div class="quiz-q-text">What is the primary speed advantage of FPGA hardware emulation over software RTL simulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q2', 0)">A) FPGA emulation runs synthesized hardware logic at megahertz speeds, achieving $1,000\times$ to $10,000\times$ faster execution</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q2', 1)">B) FPGAs do not require electricity</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q2', 2)">C) Software simulators are illegal in most countries</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q2', 3)">D) FPGAs eliminate the need for circuit design</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l3_q3">
            <div class="quiz-q-text">What does Verilator compile SystemVerilog RTL code into?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q3', 0)">A) Optimized, multithreaded C++ cycle-accurate simulation code</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q3', 1)">B) A graphical video game</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q3', 2)">C) An HTML webpage</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l3_q3', 3)">D) A PDF document</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Hardware-in-the-Loop & RTL Emulation Engineer</h4>
            <p>Conferred for mastery of Verilator cycle-accurate compiling, FPGA hardware emulation architectures, and real-time HIL testbenches.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfshar3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: AI BENCHMARK SUITES & PASS@K METRICS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">AI Benchmark Suites & Pass@k Metrics</div>
            <div class="level-subtitle">HumanEval, SWE-bench, MMLU, GSM8K, unbiased pass@k estimation, deterministic seeding, and contamination prevention.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Industry Standard Benchmark Suites</h3>
                <p>To compare foundation models objectively, the AI community standardized benchmark evaluation harnesses. HumanEval (164 Python coding challenges) tests algorithmic code synthesis against functional unit tests.</p>
                <p>SWE-bench evaluates real-world software engineering: giving agents real GitHub issues from popular open-source repositories (Django, SymPy) and testing whether they can reproduce bugs, write patches, and pass unit tests.</p>
                <ul>
                    <li><strong>HumanEval:</strong> Functional Python coding evaluation with unit test suites.</li><li><strong>SWE-bench:</strong> End-to-end repository-level issue resolution in containerized git environments.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MMLU} \ (57\text{ subjects}), \quad \text{GSM8K} \ (8.5\text{K grade school math problems})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Pass@k Statistical Metric</h3>
                <p>Evaluating coding models with a single output ($k=1$) is noisy. Generating $n$ samples and counting how many pass is biased if $n$ is small. Kulman et al. (2021) derived the unbiased pass@k estimator.</p>
                <p>Instead of running $k$ samples, we generate $n$ samples ($n \ge k$) per problem, count how many pass unit tests ($c$), and calculate the probability that at least one of $k$ randomly chosen samples is correct using hypergeometric sampling.</p>
                <ul>
                    <li><strong>Unbiased Estimator:</strong> Eliminating sample selection bias across evaluation runs.</li><li><strong>Pass@1 vs Pass@10:</strong> Pass@1 measures zero-shot precision; Pass@10 measures sample efficiency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{pass@}k = \mathbb{E} \left[ 1 - \frac{\binom{n - c}{k}}{\binom{n}{k}} \right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Benchmark Contamination & Decontamination</h3>
                <p>If a foundation model pre-trains on web scrapes that contain the questions and answers from HumanEval, it achieves high scores by memorization rather than intelligence! This is Data Contamination.</p>
                <p>Evaluation harnesses enforce decontamination protocols: checking 13-gram string overlaps between pre-training corpora and evaluation sets, rotating synthetic benchmarks, and running private held-out test suites.</p>
                <ul>
                    <li><strong>N-Gram Overlap Filtering:</strong> Detecting memorized test strings in pre-training datasets.</li><li><strong>Dynamic Canaries:</strong> Unique cryptographic strings (GUIDs) embedded in benchmarks to detect web crawling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Contaminated} \iff \text{Overlap}_{13\text{-gram}}(\text{Corpus}, \text{Benchmark}) > \tau$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Unbiased Pass@k Evaluation Simulator</div>
            <div class="lab-subtitle">Calculate unbiased pass@k metrics given $n$ generated samples and $c$ passing unit tests.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Generated Samples ($n$)</span><span class="ctrl-val" id="samples_n_l4_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="samples_n_l4" min="10" max="50" step="5" value="20" oninput="document.getElementById('samples_n_l4_val').innerText = this.value + ''; updateLab_harnessengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Correct Solutions ($c$)</span><span class="ctrl-val" id="pass_c_l4_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="pass_c_l4" min="1" max="20" step="1" value="5" oninput="document.getElementById('pass_c_l4_val').innerText = this.value + ''; updateLab_harnessengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Budget ($k$)</span><span class="ctrl-val" id="target_k_l4_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="target_k_l4" min="1" max="10" step="1" value="5" oninput="document.getElementById('target_k_l4_val').innerText = this.value + ''; updateLab_harnessengineering_4();">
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
                <div class="ro-label">Unbiased Pass@k Probability</div>
                <div class="ro-val" id="pass_k_out_l4">77.5%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Baseline Pass@1 Precision</div>
                <div class="ro-val" id="pass1_out_l4">25.0% ($c/n$)</div>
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
        <div class="quiz-q-wrap" id="q-harnessengineering_l4_q1">
            <div class="quiz-q-text">What mathematical formula defines the unbiased pass@k metric for code evaluation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q1', 0)">A) $\text{pass@}k = \mathbb{E} \left[ 1 - \frac{\binom{n - c}{k}}{\binom{n}{k}} \right]$</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q1', 1)">B) $\text{pass@}k = k / n$</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q1', 2)">C) $\text{pass@}k = c^k$</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q1', 3)">D) $\text{pass@}k = n - c$</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l4_q2">
            <div class="quiz-q-text">What is 'data contamination' in AI foundation model evaluation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q2', 0)">A) When benchmark questions and solutions accidentally leak into the model's pre-training web training corpus, causing memorization</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q2', 1)">B) When a hard drive gets dusty</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q2', 2)">C) When a file has spelling errors</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q2', 3)">D) When a model outputs negative numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l4_q3">
            <div class="quiz-q-text">What makes SWE-bench a more realistic evaluation of AI agents than HumanEval?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q3', 0)">A) SWE-bench tests agents on real-world GitHub issues requiring navigation of multi-file repositories, reproduction of bugs, and unit-tested patches</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q3', 1)">B) SWE-bench is written in Latin</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q3', 2)">C) SWE-bench tests typing speed</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l4_q3', 3)">D) SWE-bench does not use computers</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: AI Benchmark & Evaluation Harness Architect</h4>
            <p>Conferred for competence in standardized AI benchmark suites (HumanEval/SWE-bench), unbiased pass@k statistical metrics, and decontamination auditing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfshar4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CHAOS FAULT INJECTION & SYNTHETIC TELEMETRY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Chaos Fault Injection & Synthetic Telemetry</div>
            <div class="level-subtitle">Chaos Engineering (Chaos Monkey), synthetic telemetry generators, network latency injection, Byzantine packet corruption, and resilience testing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Principles of Chaos Engineering</h3>
                <p>Complex distributed systems fail in unpredictable ways: disks fill up, cables get cut by backhoes, and memory leaks slowly crash nodes. Chaos Engineering (pioneered by Netflix with Chaos Monkey) introduces controlled turbulence in production.</p>
                <p>The harness systematically injects faults: terminating server instances, simulating network partitions, and killing databases to empirically verify that system failover, consensus, and circuit breakers operate flawlessly.</p>
                <ul>
                    <li><strong>Hypothesis-Driven Testing:</strong> Hypothesizing that system throughput will remain steady during server termination.</li><li><strong>Blast Radius Control:</strong> Confining injected turbulence to a small percentage of traffic before expanding.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Steady State}: \mathbb{P}(\text{Availability} \ge 99.99\% \mid \text{InjectFault}(\text{RandomNode})) == \text{True}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Synthetic Telemetry & Edge-Case Generators</h3>
                <p>Waiting for a real aerospace turbine or semiconductor lithography tool to fail in order to test an alert system is dangerous and slow. Synthetic Telemetry Harnesses simulate realistic sensor data streams.</p>
                <p>Using stochastic differential equations (SDEs) and Markov jump processes, the generator outputs synthetic gigahertz sensor streams mimicking thermal runaway, vibration harmonics, and sensor drift, validating monitoring pipelines under stress.</p>
                <ul>
                    <li><strong>Markov Jump Processes:</strong> Simulating abrupt operational state transitions and catastrophic failures.</li><li><strong>Sensor Drift Modeling:</strong> Gradual calibration decay simulating hardware aging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$dX_t = \mu(X_t, t)dt + \sigma(X_t, t)dW_t + J_t dN_t \quad (\text{Jump-Diffusion Telemetry})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Network Emulation & Byzantine Fault Injection</h3>
                <p>Network fault harnesses (e.g. Linux <code>tc-netem</code>, Chaos Mesh) sit between distributed nodes, programmatically injecting packet loss (1–20%), random packet reordering, latency jitter, and bandwidth choking.</p>
                <p>Byzantine fault injectors deliberately corrupt packet checksums and alter consensus votes to test whether Raft/Paxos clusters can survive malicious or corrupted nodes without state split-brain.</p>
                <ul>
                    <li><strong>Netem Latency Injection:</strong> Emulating cross-oceanic 150 ms delays with Gaussian jitter.</li><li><strong>Split-Brain Defense:</strong> Verifying that minority partitions cannot commit unauthorized transactions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Packet Delay}: T_{\text{net}} \sim \mathcal{N}(\mu_{\text{delay}}, \sigma_{\text{jitter}}^2)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Chaos Fault Injection & Cluster Availability Lab</div>
            <div class="lab-subtitle">Inject node failure and packet drop turbulence into a 5-node cluster and evaluate service availability.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Simulated Killed Nodes</span><span class="ctrl-val" id="dead_nodes_l5_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="dead_nodes_l5" min="0" max="3" step="1" value="1" oninput="document.getElementById('dead_nodes_l5_val').innerText = this.value + ''; updateLab_harnessengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Injected Packet Loss (%)</span><span class="ctrl-val" id="drop_rate_l5_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="drop_rate_l5" min="0" max="40" step="5" value="10" oninput="document.getElementById('drop_rate_l5_val').innerText = this.value + ''; updateLab_harnessengineering_5();">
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
                <div class="ro-label">Cluster Quorum State</div>
                <div class="ro-val" id="quorum_status_l5">4 of 5 Nodes Alive (Quorum Active)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">System Service Availability</div>
                <div class="ro-val" id="avail_out_l5">99.95% (Resilient)</div>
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
        <div class="quiz-q-wrap" id="q-harnessengineering_l5_q1">
            <div class="quiz-q-text">What is the primary objective of Chaos Engineering in cloud distributed systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q1', 0)">A) Proactively inject real-world faults in production to identify and fix architectural weaknesses before they cause outages</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q1', 1)">B) Destroy the company's servers permanently</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q1', 2)">C) Make the code look messy</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q1', 3)">D) Delete user databases without backup</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l5_q2">
            <div class="quiz-q-text">In a 5-node distributed consensus cluster (e.g. Raft), what happens if a chaos injector kills 2 nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q2', 0)">A) The remaining 3 nodes maintain a majority quorum ($3 &gt; 5/2$) and continue operating without data loss</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q2', 1)">B) The entire cluster crashes instantly</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q2', 2)">C) The database loses all records</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q2', 3)">D) The nodes begin deleting random files</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l5_q3">
            <div class="quiz-q-text">Why are synthetic jump-diffusion processes used in telemetry harnesses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q3', 0)">A) To simulate realistic physical sensor noise combined with sudden shock disruptions and hardware failures</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q3', 1)">B) To make graphs render faster</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q3', 2)">C) To compress telemetry logs</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l5_q3', 3)">D) To encrypt sensor readings</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Chaos Engineering & Fault Injection Specialist</h4>
            <p>Conferred for mastery of chaos fault injection harnesses, synthetic telemetry modeling, netem latency shaping, and quorum resilience validation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfshar5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: CONTINUOUS INTEGRATION & FLAKE DETECTION -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Continuous Integration & Flake Detection</div>
            <div class="level-subtitle">Parallel containerized test runners, distributed caching, probabilistic test flakiness detection, test impact analysis, and regression gates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Enterprise CI/CD Pipelines & Test Sharding</h3>
                <p>In enterprise codebases with 500,000 unit and integration tests, running tests sequentially would take 40 hours per commit! Continuous Integration (CI) harnesses shard test suites across hundreds of parallel container runners.</p>
                <p>Test Impact Analysis (TIA) inspects git commit diffs, traces code dependency graphs, and runs ONLY the subset of tests affected by the changed lines of code, slashing CI turnaround time from hours to 5 minutes.</p>
                <ul>
                    <li><strong>Test Sharding:</strong> Partitioning tests evenly across $N$ parallel cloud runner instances.</li><li><strong>Test Impact Analysis:</strong> Running regression tests solely for code paths modified in the commit diff.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{CI}} = \frac{\sum_{t \in \text{ImpactedTests}} \text{Duration}(t)}{N_{\text{shards}}} + T_{\text{coordination}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Probabilistic Flake Detection & Quarantine</h3>
                <p>Flaky tests—tests that pass or fail intermittently without any code change—are the bane of software engineering. Flakiness is caused by race conditions, non-deterministic orderings, timing delays, and unseeded random numbers.</p>
                <p>Automated flake detection harnesses run newly modified tests 100 times in parallel. If a test shows non-zero variance ($0 &lt; \text{PassRate} &lt; 100\%$), it is automatically quarantined from the main deployment gate and assigned a bug ticket.</p>
                <ul>
                    <li><strong>Flake Quarantine:</strong> Isolating non-deterministic tests so they don't block production pull requests.</li><li><strong>Stress-Run Detection:</strong> Running tests under artificial CPU and memory pressure to expose race conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flakiness Score} = 4 \times p \times (1 - p) \quad (p = \text{Empirical Pass Rate}, \ \max = 1.0 \text{ at } p=0.5)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Distributed Caching & Build Acceleration</h3>
                <p>Rebuilding compilers, dependencies, and test artifacts on every commit wastes vast compute. Distributed build caches (Bazel, Gradle, Turborepo) hash input files, compiler flags, and environment variables into cryptographic keys.</p>
                <p>If the exact same inputs have been compiled previously by any engineer or CI worker worldwide, the pre-built binary artifact is downloaded from S3 in milliseconds, achieving zero-rebuild continuous integration.</p>
                <ul>
                    <li><strong>Content-Addressable Cache:</strong> Keying build outputs to cryptographic hashes of exact input dependencies.</li><li><strong>Remote Build Execution:</strong> Offloading heavy compilation steps to massive parallel server farms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CacheKey} = \text{SHA256}(\text{SourceFiles} \parallel \text{CompilerVersion} \parallel \text{EnvFlags})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">CI Test Sharding & Flake Quarantine Simulator</div>
            <div class="lab-subtitle">Calculate CI pipeline turnaround time and identify quarantined flaky tests across parallel worker shards.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Impacted Tests Count</span><span class="ctrl-val" id="ci_tests_l6_val">3000</span></div>
                    <input type="range" class="ctrl-slider" id="ci_tests_l6" min="500" max="10000" step="500" value="3000" oninput="document.getElementById('ci_tests_l6_val').innerText = this.value + ''; updateLab_harnessengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parallel CI Shards ($N$)</span><span class="ctrl-val" id="ci_shards_l6_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="ci_shards_l6" min="4" max="64" step="4" value="16" oninput="document.getElementById('ci_shards_l6_val').innerText = this.value + ''; updateLab_harnessengineering_6();">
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
                <div class="ro-label">Total CI Pipeline Run Time</div>
                <div class="ro-val" id="ci_time_l6">4.8 Minutes (Fast)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quarantined Flaky Tests</div>
                <div class="ro-val" id="flake_status_l6">2 Flaky Tests Isolated</div>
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
        <div class="quiz-q-wrap" id="q-harnessengineering_l6_q1">
            <div class="quiz-q-text">What is a 'flaky test' in software engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q1', 0)">A) A test that intermittently passes or fails on the exact same commit without any code changes</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q1', 1)">B) A test that takes more than 10 seconds</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q1', 2)">C) A test written in a scripting language</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q1', 3)">D) A test with a misspelled name</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l6_q2">
            <div class="quiz-q-text">How does Test Impact Analysis (TIA) accelerate CI turnaround time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q2', 0)">A) Analyzes code diffs and dependency graphs to execute only the specific subset of tests impacted by the changes</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q2', 1)">B) Deletes all tests that failed previously</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q2', 2)">C) Runs tests on faster monitors</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q2', 3)">D) Skips all assertions</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l6_q3">
            <div class="quiz-q-text">What is the primary benefit of distributed build caching (e.g. Bazel) in continuous integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q3', 0)">A) Reuses pre-computed binary artifacts keyed by input hashes, avoiding redundant recompilation across the organization</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q3', 1)">B) Makes source code invisible to hackers</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q3', 2)">C) Automatically fixes syntax errors</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l6_q3', 3)">D) Replaces Git with zip files</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Continuous Integration & Flake Diagnostics Scientist</h4>
            <p>Conferred for advanced research mastery of parallel test sharding, Test Impact Analysis (TIA), probabilistic flake quarantine, and distributed build caching.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfshar6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: COVERAGE-GUIDED FUZZING & ADVERSARIAL RED-TEAMING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Coverage-Guided Fuzzing & Adversarial Red-Teaming</div>
            <div class="level-subtitle">American Fuzzy Lop (AFL), LLVM LibFuzzer, genetic mutation engines, sanitizers (ASan/MSan), LLM red-teaming, and formal verification harnesses.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Coverage-Guided Fuzz Testing (AFL / LibFuzzer)</h3>
                <p>Human engineers cannot imagine every malicious input that an attacker or malformed signal might provide. Fuzz testing feeds billions of randomly mutated inputs into software to trigger memory corruption, buffer overflows, and crashes.</p>
                <p>Coverage-Guided Fuzzing (AFL, LibFuzzer) instruments the binary at compile time with branch-tracing hooks. When a mutated input triggers execution of a previously unseen branch of code, the fuzzer saves that input into the evolutionary corpus and mutates it further!</p>
                <ul>
                    <li><strong>Compile-Time Instrumentation:</strong> Tracking edge transitions in a shared bitmap memory table.</li><li><strong>Genetic Mutation Engine:</strong> Bit flips, integer additions, and dictionary splices evolving toward edge cases.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Reward}(\text{Input}) \propto \text{New Branches Discovered in Instrumentation Bitmap}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Compiler Sanitizers: ASan, UBSan, and MSan</h3>
                <p>Subtle memory bugs (like reading 1 byte past an array boundary) do not always crash the program immediately: they silently corrupt memory, creating zero-day security exploits. Compiler Sanitizers instrument memory accesses with redzones.</p>
                <p>AddressSanitizer (ASan) surrounds allocated memory blocks with poisoned 'redzones' and maps memory to a Shadow Byte array. Any out-of-bounds read or use-after-free instantly trips an assertion, terminating the program with an exact memory diagnostic.</p>
                <ul>
                    <li><strong>Shadow Memory:</strong> 1 byte of shadow memory tracking the validity of 8 bytes of application memory.</li><li><strong>Use-After-Free Detection:</strong> Catching accesses to freed heap blocks before memory can be reused.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ShadowAddress} = (\text{AppAddress} \gg 3) + \text{Offset}_{\text{shadow}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automated LLM Red-Teaming & Formal Verification</h3>
                <p>For autonomous AI agents, fuzzing extends to semantic space: Automated Red-Teaming harnesses use adversarial attacker models to generate thousands of jailbreak permutations, prompt injections, and boundary subversions.</p>
                <p>At the ultimate verification frontier, Formal Verification Harnesses (Z3 SMT solver, Coq, Lean) mathematically prove that safety invariants hold across all possible inputs ($100\%$ mathematical proof), certifying safety-critical aerospace and crypto systems without empirical sampling.</p>
                <ul>
                    <li><strong>Automated Jailbreak Fuzzing:</strong> Genetic optimization of adversarial prompts to stress safety guardrails.</li><li><strong>SMT Formal Solvers:</strong> Proving safety invariants hold across the entire infinite input state space.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall x \in \text{Inputs}, \quad \text{SafetyInvariant}(\text{System}(x)) == \text{True} \quad (\text{SMT Solved via Z3})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Coverage-Guided Fuzzing Branch Discovery Lab</div>
            <div class="lab-subtitle">Simulate AFL genetic mutation iterations and observe new code branch coverage and discovered zero-day crashes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fuzzing Executions (Millions)</span><span class="ctrl-val" id="fuzz_iters_l7_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="fuzz_iters_l7" min="1" max="20" step="1" value="5" oninput="document.getElementById('fuzz_iters_l7_val').innerText = this.value + ''; updateLab_harnessengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Mutation Aggressiveness</span><span class="ctrl-val" id="mut_rate_l7_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="mut_rate_l7" min="1" max="5" step="1" value="3" oninput="document.getElementById('mut_rate_l7_val').innerText = this.value + ''; updateLab_harnessengineering_7();">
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
                <div class="ro-label">Code Branches Discovered</div>
                <div class="ro-val" id="branches_out_l7">1,420 of 1,500 Branches (94.7%)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Unique Crashes Found</div>
                <div class="ro-val" id="crashes_l7">3 Heap Overflow Vulnerabilities</div>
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
        <div class="quiz-q-wrap" id="q-harnessengineering_l7_q1">
            <div class="quiz-q-text">How does Coverage-Guided Fuzzing (e.g. AFL) discover security vulnerabilities more effectively than random brute-force testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q1', 0)">A) Tracks which code branches are executed and saves inputs that reach new branches to mutate them further in a genetic evolution loop</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q1', 1)">B) Asks human hackers to write code</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q1', 2)">C) Runs tests on supercomputers with gold cables</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q1', 3)">D) Deletes the source code</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l7_q2">
            <div class="quiz-q-text">What is the role of Shadow Memory in AddressSanitizer (ASan)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q2', 0)">A) Tracks the validity and addressability of application memory bytes to catch out-of-bounds reads and use-after-free errors instantly</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q2', 1)">B) Stores backup copies of user photos</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q2', 2)">C) Makes the screen darker to save power</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q2', 3)">D) Caches web pages</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-harnessengineering_l7_q3">
            <div class="quiz-q-text">What distinguishes Formal Verification (using SMT solvers like Z3) from empirical testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q3', 0)">A) Formal verification provides a rigorous mathematical proof that safety invariants hold across ALL possible inputs, not just sampled cases</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q3', 1)">B) Formal verification is 10 times cheaper</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q3', 2)">C) Formal verification only works on mobile phones</button>                <button class="quiz-option" onclick="checkQuiz('harnessengineering_l7_q3', 3)">D) Formal verification does not require mathematics</button>
            </div>
            <div class="quiz-explanation" id="exp-harnessengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Verification Harness & Benchmark Fellow</h4>
            <p>Conferred for lifetime visionary leadership in verification engineering: from hermetic unit testbenches and Hardware-in-the-Loop emulation to standardized AI benchmarks, chaos fault injection, and coverage-guided fuzz testing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfshar7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Verification Harness & Benchmark Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-HAR-L1-00000000-VERIFIED</div>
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
    "harnessengineering_l1_q1": {
        "correct": 0,
        "exp": "A test harness is a software framework that configures test fixtures, supplies inputs, and monitors execution outcomes."
    },
    "harnessengineering_l1_q2": {
        "correct": 0,
        "exp": "Assertions check boolean truth conditions (e.g. assert output == 42); failing an assertion halts the test with an error."
    },
    "harnessengineering_l1_q3": {
        "correct": 0,
        "exp": "Systems often handle typical inputs well but break on boundary limits, null states, or extreme inputs."
    },
    "harnessengineering_l2_q1": {
        "correct": 0,
        "exp": "Mocking intercepts external calls, returning predictable synthetic responses without hitting live networks or databases."
    },
    "harnessengineering_l2_q2": {
        "correct": 0,
        "exp": "Branch coverage is stricter than line coverage because it requires testing both branches of every conditional decision."
    },
    "harnessengineering_l2_q3": {
        "correct": 0,
        "exp": "Teardown ensures hermetic isolation by cleaning up any persistent artifacts or connections created during testing."
    },
    "harnessengineering_l3_q1": {
        "correct": 0,
        "exp": "HIL connects real physical control units to real-time physics simulators, testing extreme failure scenarios safely in laboratory environments."
    },
    "harnessengineering_l3_q2": {
        "correct": 0,
        "exp": "FPGA emulation executes hardware logic concurrently on silicon gates at MHz frequencies, allowing operating systems to boot in seconds rather than days."
    },
    "harnessengineering_l3_q3": {
        "correct": 0,
        "exp": "Verilator translates synthesizable Verilog/SystemVerilog into high-performance C++ classes that evaluate signal transitions cycle-by-cycle."
    },
    "harnessengineering_l4_q1": {
        "correct": 0,
        "exp": "The unbiased estimator calculates the probability of drawing at least one passing sample out of $k$ without replacement from $n$ samples with $c$ correct."
    },
    "harnessengineering_l4_q2": {
        "correct": 0,
        "exp": "Contamination occurs when test set data is included in training data, producing falsely inflated benchmark scores through memorization."
    },
    "harnessengineering_l4_q3": {
        "correct": 0,
        "exp": "SWE-bench presents genuine multi-file repository challenges from open-source projects, testing complex code comprehension, patch generation, and test execution."
    },
    "harnessengineering_l5_q1": {
        "correct": 0,
        "exp": "Chaos engineering empirically builds confidence in system resilience by testing how software withstands simulated failures in controlled environments."
    },
    "harnessengineering_l5_q2": {
        "correct": 0,
        "exp": "A 5-node cluster can tolerate up to 2 simultaneous node failures while retaining the required 3-node majority quorum."
    },
    "harnessengineering_l5_q3": {
        "correct": 0,
        "exp": "Jump-diffusion equations combine continuous Brownian noise with discrete Poisson jump events, accurately mimicking real physical anomalies."
    },
    "harnessengineering_l6_q1": {
        "correct": 0,
        "exp": "Flaky tests exhibit non-deterministic behavior due to race conditions, timing variations, or network dependencies, passing or failing unpredictably."
    },
    "harnessengineering_l6_q2": {
        "correct": 0,
        "exp": "TIA inspects the dependency call graph to identify which tests touch modified functions, bypassing unrelated tests to save compute."
    },
    "harnessengineering_l6_q3": {
        "correct": 0,
        "exp": "Content-addressable caching fetches existing build outputs for identical input hashes, eliminating redundant compilation steps across developers and CI."
    },
    "harnessengineering_l7_q1": {
        "correct": 0,
        "exp": "Coverage-guided fuzzers instrument code to detect whenever an input discovers a new path, using genetic feedback to explore deeper into the software."
    },
    "harnessengineering_l7_q2": {
        "correct": 0,
        "exp": "ASan maps every 8 bytes of application memory to 1 shadow byte that records whether that memory address is valid or poisoned."
    },
    "harnessengineering_l7_q3": {
        "correct": 0,
        "exp": "Unlike empirical testing which evaluates discrete samples, formal verification mathematically proves that a program satisfies its specification for all inputs."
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
        "title": "Junior Test Harness Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in test harness frameworks, programmatic assertions, and boundary edge-case coverage."
    },
    "2": {
        "title": "Unit Testing & Mocking Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in hermetic test fixtures, line/branch coverage analysis, and external service mocking architectures."
    },
    "3": {
        "title": "Hardware-in-the-Loop & RTL Emulation Engineer",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Verilator cycle-accurate compiling, FPGA hardware emulation architectures, and real-time HIL testbenches."
    },
    "4": {
        "title": "AI Benchmark & Evaluation Harness Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for competence in standardized AI benchmark suites (HumanEval/SWE-bench), unbiased pass@k statistical metrics, and decontamination auditing."
    },
    "5": {
        "title": "Chaos Engineering & Fault Injection Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of chaos fault injection harnesses, synthetic telemetry modeling, netem latency shaping, and quorum resilience validation."
    },
    "6": {
        "title": "Continuous Integration & Flake Diagnostics Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of parallel test sharding, Test Impact Analysis (TIA), probabilistic flake quarantine, and distributed build caching."
    },
    "7": {
        "title": "Distinguished Verification Harness & Benchmark Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in verification engineering: from hermetic unit testbenches and Hardware-in-the-Loop emulation to standardized AI benchmarks, chaos fault injection, and coverage-guided fuzz testing."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfshar' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-HAR-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_harnessengineering_1() {

                        const total = parseFloat(document.getElementById('test_count_l1').value);
                        const bugs = parseFloat(document.getElementById('defect_rate_l1').value);
                        const passed = Math.max(0, total - bugs);
                        let status = 'ALL TESTS PASSED (Green Light)';
                        if (bugs > 0) status = 'FAILED: ' + bugs + ' Bug Detected (Red Light)';
                        document.getElementById('pass_count_l1').textContent = passed + ' of ' + total + ' Passed';
                        document.getElementById('harness_status_l1').textContent = status;
                    
}
function updateLab_harnessengineering_2() {

                        const h = parseFloat(document.getElementById('happy_test_l2').value);
                        const e = parseFloat(document.getElementById('error_test_l2').value);
                        const lines = Math.min(100, Math.round(50 + (h * 10) + (e * 6)));
                        const branches = Math.min(100, Math.round(40 + (h * 8) + (e * 14)));
                        document.getElementById('cov_line_l2').textContent = lines + '%';
                        document.getElementById('cov_branch_l2').textContent = branches + '% (Decision Paths)';
                    
}
function updateLab_harnessengineering_3() {

                        const cycles = parseFloat(document.getElementById('boot_cycles_l3').value) * 1e6;
                        const mhz = parseFloat(document.getElementById('fpga_mhz_l3').value);
                        // Software simulation: ~10,000 cycles/sec
                        const sim_sec = cycles / 10000;
                        const sim_hrs = (sim_sec / 3600).toFixed(1);
                        // FPGA emulation: mhz * 1e6 cycles/sec
                        const fpga_sec = (cycles / (mhz * 1e6)).toFixed(1);
                        document.getElementById('sim_time_l3').textContent = sim_hrs + ' Hours (Too Slow)';
                        document.getElementById('fpga_time_l3').textContent = fpga_sec + ' Seconds (Interactive!)';
                    
}
function updateLab_harnessengineering_4() {

                        const n = parseFloat(document.getElementById('samples_n_l4').value);
                        const c = parseFloat(document.getElementById('pass_c_l4').value);
                        const k = Math.min(n, parseFloat(document.getElementById('target_k_l4').value));
                        function comb(n, r) {
                            if (r < 0 || r > n) return 0;
                            if (r === 0 || r === n) return 1;
                            let res = 1;
                            for (let i = 1; i <= r; i++) res = (res * (n - i + 1)) / i;
                            return res;
                        }
                        const num = comb(n - c, k);
                        const den = comb(n, k);
                        const pass_k = (1.0 - (num / den));
                        const pct_k = (pass_k * 100).toFixed(1);
                        const pct_1 = ((c / n) * 100).toFixed(1);
                        document.getElementById('pass_k_out_l4').textContent = pct_k + '% (Pass@' + k + ')';
                        document.getElementById('pass1_out_l4').textContent = pct_1 + '% (Pass@1: c/n)';
                    
}
function updateLab_harnessengineering_5() {

                        const dead = parseFloat(document.getElementById('dead_nodes_l5').value);
                        const drop = parseFloat(document.getElementById('drop_rate_l5').value);
                        const alive = 5 - dead;
                        let q_state = alive + ' of 5 Nodes Alive (Quorum Active)';
                        let avail = (100 - (drop * 0.05)).toFixed(2);
                        if (alive < 3) {
                            q_state = alive + ' of 5 Nodes Alive (QUORUM LOST)';
                            avail = '0.00% (Service Outage)';
                        }
                        document.getElementById('quorum_status_l5').textContent = q_state;
                        document.getElementById('avail_out_l5').textContent = avail + '%';
                    
}
function updateLab_harnessengineering_6() {

                        const tests = parseFloat(document.getElementById('ci_tests_l6').value);
                        const shards = parseFloat(document.getElementById('ci_shards_l6').value);
                        // 1.5s average test duration
                        const total_work_sec = tests * 1.5;
                        const run_sec = (total_work_sec / shards) + 60; // 60s container boot/cache sync
                        const run_min = (run_sec / 60).toFixed(1);
                        const flakes = Math.round(tests * 0.0008);
                        document.getElementById('ci_time_l6').textContent = run_min + ' Minutes (Fast)';
                        document.getElementById('flake_status_l6').textContent = flakes + ' Flaky Tests Isolated (Quarantine)';
                    
}
function updateLab_harnessengineering_7() {

                        const iters = parseFloat(document.getElementById('fuzz_iters_l7').value);
                        const mut = parseFloat(document.getElementById('mut_rate_l7').value);
                        // Logarithmic branch coverage
                        const branches = Math.min(1500, Math.round(800 + Math.log(iters * 1e6) * 45 * mut));
                        const pct = ((branches / 1500) * 100).toFixed(1);
                        const crashes = Math.max(0, Math.round((iters * mut) / 4));
                        document.getElementById('branches_out_l7').textContent = branches + ' of 1,500 Branches (' + pct + '%)';
                        document.getElementById('crashes_l7').textContent = crashes + ' Heap Overflow Vulnerabilities (ASan Tripped)';
                    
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
    updateLab_harnessengineering_1();
    updateLab_harnessengineering_2();
    updateLab_harnessengineering_3();
    updateLab_harnessengineering_4();
    updateLab_harnessengineering_5();
    updateLab_harnessengineering_6();
    updateLab_harnessengineering_7();
    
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
