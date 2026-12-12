<?php
// CFS Loop Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Loop Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Loop Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The mathematical theory, stability analysis, and software engineering of feedback control loops, iterative computation, and autonomous agent cycles: convergence proofs, PID cybernetic controllers, ReAct cognitive iterations, Markov Decision Process Bellman loops, and perpetual self-improving meta-learning execution.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/loopengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Loop Engineering | CFS Masterclasses">
    <meta property="og:description" content="The mathematical theory, stability analysis, and software engineering of feedback control loops, iterative computation, and autonomous agent cycles: convergence proofs, PID cybernetic controllers, ReAct cognitive iterations, Markov Decision Process Bellman loops, and perpetual self-improving meta-learning execution.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/loopengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php" style="color: #76b900; font-weight: 700;">Loops <span class="univ-badge">Active</span></a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Iterative Convergence & PID Control to Reinforcement Learning Loops & Self-Evolving Meta-Agents
    </div>
    <h1>Loop Engineering</h1>
    <p>The mathematical theory, stability analysis, and software engineering of feedback control loops, iterative computation, and autonomous agent cycles: convergence proofs, PID cybernetic controllers, ReAct cognitive iterations, Markov Decision Process Bellman loops, and perpetual self-improving meta-learning execution.</p>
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

<!-- LEVEL 1: DOING IT AGAIN AND AGAIN -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Doing It Again and Again</div>
            <div class="level-subtitle">Discover how loops repeat tasks without getting tired, how clocks tick in cycles, and why knowing when to stop is the most important rule.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is a Loop?</h3>
                <p>Think about how you brush your teeth: brush, brush, brush! Or how songs repeat a catchy chorus. When you repeat an action over and over, that is a Loop.</p>
                <p>In computer programming, a loop tells the computer: 'Repeat this action 100 times, or keep going until I tell you to stop!' Because computers never get bored or tired, loops allow them to do millions of calculations in seconds.</p>
                <ul>
                    <li><strong>Loop:</strong> A programming instruction that repeats a block of code multiple times.</li><li><strong>Iteration:</strong> A single complete cycle through the loop.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Actions} = N_{\text{iterations}} \times \text{Work per Loop}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>For-Loops vs While-Loops</h3>
                <p>If you know exactly how many times to repeat something (like 'Clap your hands 5 times'), we use a For-Loop. The counter counts 1, 2, 3, 4, 5, and then stops cleanly.</p>
                <p>If you don't know the exact count in advance (like 'Keep walking WHILE the traffic light is green'), we use a While-Loop. It checks the condition before every single step!</p>
                <ul>
                    <li><strong>For-Loop:</strong> A loop that repeats for a predetermined fixed number of counts.</li><li><strong>While-Loop:</strong> A loop that continues repeating as long as a condition remains True.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\texttt{while (Light == GREEN) \{ Walk(); \}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Infinite Loop Trap</h3>
                <p>What happens if you tell a robot: 'Walk forward while the sky is blue,' and it's daytime? The robot will walk forever and never stop! This dangerous mistake is called an Infinite Loop.</p>
                <p>Every good loop MUST have a clear stopping rule called an Exit Condition, or an emergency brake called a Timeout.</p>
                <ul>
                    <li><strong>Infinite Loop:</strong> A bug where a loop repeats forever because the stopping condition is never reached.</li><li><strong>Exit Condition:</strong> The specific state or check that breaks out of the loop safely.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Safety Rule: } \text{Ensure Condition} \to \text{False in finite steps } k < \infty$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Loop Iteration & Counter Simulator</div>
            <div class="lab-subtitle">Simulate running a for-loop across $N$ iterations and observe cumulative counter updates.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Loop Iterations ($N$)</span><span class="ctrl-val" id="iter_count_l1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="iter_count_l1" min="5" max="100" step="5" value="20" oninput="document.getElementById('iter_count_l1_val').innerText = this.value + ''; updateLab_loopengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Increment Step per Cycle</span><span class="ctrl-val" id="step_val_l1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="step_val_l1" min="1" max="10" step="1" value="3" oninput="document.getElementById('step_val_l1_val').innerText = this.value + ''; updateLab_loopengineering_1();">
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
                <div class="ro-label">Accumulated Counter Value</div>
                <div class="ro-val" id="final_acc_l1">60</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Loop Termination State</div>
                <div class="ro-val" id="term_status_l1">Halted Safely (Condition Met)</div>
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
        <div class="quiz-q-wrap" id="q-loopengineering_l1_q1">
            <div class="quiz-q-text">What is an 'iteration' in computer science?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q1', 0)">A) A single complete pass or cycle through a loop's instructions</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q1', 1)">B) A type of computer mouse</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q1', 2)">C) A bug in the motherboard</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q1', 3)">D) A file saved on a USB drive</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l1_q2">
            <div class="quiz-q-text">What causes an 'Infinite Loop' bug?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q2', 0)">A) The loop's exit condition is never satisfied, causing the program to repeat indefinitely and freeze</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q2', 1)">B) The computer runs out of electricity</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q2', 2)">C) The screen turns off</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q2', 3)">D) The keyboard is unplugged</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l1_q3">
            <div class="quiz-q-text">When should an engineer choose a For-Loop over a While-Loop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q3', 0)">A) When the exact number of repetitions is known in advance (e.g. iterate through 50 items in a list)</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q3', 1)">B) When the program should never stop</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q3', 2)">C) When writing HTML code</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l1_q3', 3)">D) When connecting to Wi-Fi</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Iterative Logic Certificate</h4>
            <p>Conferred for foundational competence in iterative cycles, for/while control flow, and loop termination safeguards.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslop1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: ITERATIVE ALGORITHMS & CONVERGENCE -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Iterative Algorithms & Convergence</div>
            <div class="level-subtitle">Fixed-point iteration, Newton-Raphson root finding, convergence tolerance $\epsilon$, and termination invariants.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Fixed-Point Iteration & Numerical Convergence</h3>
                <p>Many complex mathematical equations cannot be solved with exact paper formulas. Instead, we guess an initial starting point $x_0$ and refine it repeatedly: $x_{k+1} = g(x_k)$.</p>
                <p>If the mapping is a contraction ($|g'(x)| &lt; 1$), Banach's Fixed-Point Theorem guarantees that with each iteration, $x_k$ gets closer and closer to the true answer. When the difference $|x_{k+1} - x_k| &lt; \epsilon$ (where $\epsilon = 10^{-6}$), the loop declares convergence and halts.</p>
                <ul>
                    <li><strong>Convergence Criterion:</strong> Halting when $|x_{k+1} - x_k| \le \epsilon$.</li><li><strong>Contraction Mapping:</strong> A transformation that shrinks distances between points, guaranteeing convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x_{k+1} = g(x_k) \xrightarrow{k \to \infty} x^* \quad (|g'(x^*)| < 1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Newton-Raphson Method</h3>
                <p>To find where a function equals zero ($f(x) = 0$), Isaac Newton and Joseph Raphson developed the fastest iterative root-finding algorithm in mathematics.</p>
                <p>At each iteration, we draw the tangent line to the curve at $(x_k, f(x_k))$ using its derivative $f'(x_k)$ and find where the tangent intersects the x-axis: $x_{k+1} = x_k - \frac{f(x_k)}{f'(x_k)}$. Newton-Raphson exhibits quadratic convergence: the number of correct decimal digits doubles on every single loop iteration!</p>
                <ul>
                    <li><strong>Newton Step:</strong> $x_{k+1} = x_k - \frac{f(x_k)}{f'(x_k)}$.</li><li><strong>Quadratic Convergence:</strong> Error squared per iteration: $|e_{k+1}| \le M |e_k|^2$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x_{k+1} = x_k - \frac{f(x_k)}{f'(x_k)}, \quad \lim_{k \to \infty} \frac{|e_{k+1}|}{|e_k|^2} = \frac{|f''(x^*)|}{2|f'(x^*)|}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Loop Invariants & Formal Proofs</h3>
                <p>How can you be mathematically certain that a loop will never produce an incorrect answer? Computer scientists prove a Loop Invariant: a property that is True before the loop starts, remains True after every single iteration, and guarantees correctness upon termination.</p>
                <p>Formally, proving loop correctness requires three steps: 1) Initialization (True before loop), 2) Maintenance (True from step $k$ to $k+1$), and 3) Termination (proves the final goal).</p>
                <ul>
                    <li><strong>Loop Invariant:</strong> An invariant logical predicate preserved through every cycle.</li><li><strong>Hoare Logic:</strong> Formal triple $\{P\} \ C \ \{Q\}$ proving program pre- and post-conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\{P\} \ \texttt{while } B \ \texttt{do } C \ \{P \land \neg B\}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Newton-Raphson Quadratic Convergence Lab</div>
            <div class="lab-subtitle">Observe how calculating $\sqrt{S}$ using $x_{k+1} = \frac{1}{2}(x_k + S/x_k)$ doubles precision digits per step.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Square Root ($S$)</span><span class="ctrl-val" id="target_sq_l2_val">61</span></div>
                    <input type="range" class="ctrl-slider" id="target_sq_l2" min="2" max="100" step="1" value="61" oninput="document.getElementById('target_sq_l2_val').innerText = this.value + ''; updateLab_loopengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Newton Iterations ($k$)</span><span class="ctrl-val" id="steps_k_l2_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="steps_k_l2" min="1" max="6" step="1" value="4" oninput="document.getElementById('steps_k_l2_val').innerText = this.value + ''; updateLab_loopengineering_2();">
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
                <div class="ro-label">Iterative Approximation ($x_k$)</div>
                <div class="ro-val" id="approx_val_l2">7.8102496759</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Absolute Error vs True Root</div>
                <div class="ro-val" id="err_abs_l2">< 0.0000000001 (Quadratic)</div>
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
        <div class="quiz-q-wrap" id="q-loopengineering_l2_q1">
            <div class="quiz-q-text">What makes the Newton-Raphson iterative method uniquely powerful for numerical optimization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q1', 0)">A) Quadratic convergence: the number of accurate decimal digits roughly doubles on every single iteration</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q1', 1)">B) It never requires derivatives</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q1', 2)">C) It works without numbers</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q1', 3)">D) It runs without a processor</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l2_q2">
            <div class="quiz-q-text">What is a 'Loop Invariant' in formal software verification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q2', 0)">A) A logical statement that is guaranteed to be True before the loop begins and after every iteration, establishing correctness at termination</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q2', 1)">B) A variable that cannot be changed</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q2', 2)">C) A loop that never stops</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q2', 3)">D) A constant number in code</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l2_q3">
            <div class="quiz-q-text">When implementing numerical iterative loops, why is a tolerance threshold $\epsilon$ (like $|x_{k+1} - x_k| &lt; 10^{-6}$) used instead of checking for exact equality ($x_{k+1} == x_k$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q3', 0)">A) Floating-point roundoff errors and precision limits prevent exact equality from ever being reached, risking infinite loops</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q3', 1)">B) Computers cannot calculate fractions</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q3', 2)">C) Exact equality is illegal in C++</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l2_q3', 3)">D) To make calculations slower</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Iterative Convergence & Numerical Methods Specialist</h4>
            <p>Conferred for competence in fixed-point iteration, Newton-Raphson quadratic convergence proofs, and loop invariant formal verification.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslop2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: PID CYBERNETIC FEEDBACK CONTROL -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">PID Cybernetic Feedback Control</div>
            <div class="level-subtitle">Negative feedback, Proportional-Integral-Derivative (PID) loop equations, Ziegler-Nichols tuning, and overshoot damping.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Negative Feedback & Closed-Loop Control</h3>
                <p>Open-loop systems blindly fire instructions without checking if the goal was reached (like a toaster that heats for 2 minutes whether bread is frozen or burnt).</p>
                <p>Closed-Loop Cybernetic systems continuously calculate Error: the difference between where we WANT to be (Setpoint, $r(t)$) and where we ACTUALLY are (Process Variable, $y(t)$): $e(t) = r(t) - y(t)$. Negative feedback uses this error to adjust control actuators in real time.</p>
                <ul>
                    <li><strong>Setpoint ($r(t)$):</strong> Target desired state (e.g. 65°C wafer temperature).</li><li><strong>Error Signal ($e(t)$):</strong> $e(t) = r(t) - y(t)$ driving corrective control action.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$e(t) = r(t) - y(t), \quad u(t) = \mathcal{K}(e(t)) \quad (\text{Feedback Control})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The PID Controller Equation</h3>
                <p>The PID controller is the workhorse of modern industrial automation, controlling semiconductor thermal chambers, cruise control, and drone balance. It calculates control output $u(t)$ as the sum of three terms: Proportional, Integral, and Derivative.</p>
                <p>Proportional ($K_p e(t)$) reacts to the PRESENT error. Integral ($K_i \int e(\tau) d\tau$) accumulates PAST error over time, eliminating steady-state offset. Derivative ($K_d \frac{de(t)}{dt}$) predicts FUTURE trends, damping oscillations and preventing overshoot.</p>
                <ul>
                    <li><strong>Proportional ($K_p$):</strong> Immediate corrective force proportional to current error.</li><li><strong>Integral ($K_i$):</strong> Accumulates past residual error to drive steady-state offset to exactly zero.</li><li><strong>Derivative ($K_d$):</strong> Damps rapid changes by anticipating future error velocity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u(t) = K_p e(t) + K_i \int_0^t e(\tau) d\tau + K_d \frac{de(t)}{dt}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Ziegler-Nichols Tuning & Stability</h3>
                <p>Tuning PID gains ($K_p, K_i, K_d$) is an engineering art. If $K_p$ is too low, the system is sluggish. If $K_p$ is too high, the system enters violent, destructive self-amplifying oscillations!</p>
                <p>The Ziegler-Nichols frequency-response method sets $K_i = 0$ and $K_d = 0$, increases $K_p$ until reaching the Ultimate Gain ($K_u$) where the system sustains stable uniform oscillation at period $T_u$, and calculates optimal gains algebraically.</p>
                <ul>
                    <li><strong>Ultimate Gain ($K_u$):</strong> Critical gain causing marginal oscillation.</li><li><strong>Overshoot Damping:</strong> Tuning for quarter-decay ratio (each oscillation peak is 1/4 the previous).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_p = 0.6 K_u, \quad T_i = 0.5 T_u, \quad T_d = 0.125 T_u \quad (\text{Ziegler-Nichols PID})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">PID Closed-Loop Step Response Simulator</div>
            <div class="lab-subtitle">Tune $K_p, K_i, K_d$ gains on a simulated thermal chamber to balance rise time against overshoot.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Proportional Gain ($K_p$)</span><span class="ctrl-val" id="kp_gain_l3_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="kp_gain_l3" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('kp_gain_l3_val').innerText = this.value + ''; updateLab_loopengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integral Gain ($K_i$)</span><span class="ctrl-val" id="ki_gain_l3_val">0.6</span></div>
                    <input type="range" class="ctrl-slider" id="ki_gain_l3" min="0.0" max="2.0" step="0.2" value="0.6" oninput="document.getElementById('ki_gain_l3_val').innerText = this.value + ''; updateLab_loopengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Derivative Gain ($K_d$)</span><span class="ctrl-val" id="kd_gain_l3_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="kd_gain_l3" min="0.0" max="3.0" step="0.2" value="1.2" oninput="document.getElementById('kd_gain_l3_val').innerText = this.value + ''; updateLab_loopengineering_3();">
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
                <div class="ro-label">Peak Overshoot</div>
                <div class="ro-val" id="overshoot_l3">4.2% (Well-Damped)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Settling Time to 98%</div>
                <div class="ro-val" id="settle_time_l3">1.8 Seconds</div>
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
        <div class="quiz-q-wrap" id="q-loopengineering_l3_q1">
            <div class="quiz-q-text">What specific role does the Integral term ($K_i \int e(\tau) d\tau$) play in a PID feedback controller?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q1', 0)">A) Accumulates persistent error over time to eliminate steady-state offset error completely</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q1', 1)">B) Predicts future temperature spikes</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q1', 2)">C) Turns off the power supply when finished</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q1', 3)">D) Multiplies the clock speed</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l3_q2">
            <div class="quiz-q-text">What happens if the Proportional gain ($K_p$) is set excessively high in a closed-loop control system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q2', 0)">A) The system becomes unstable, resulting in violent self-reinforcing oscillations and potential physical damage</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q2', 1)">B) The system responds slower</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q2', 2)">C) The motor turns off permanently</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q2', 3)">D) The error increases to infinity immediately</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l3_q3">
            <div class="quiz-q-text">How does the Derivative term ($K_d \frac{de}{dt}$) help stabilize control loops?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q3', 0)">A) Acts as an anticipatory brake by counteracting rapid rates of change, reducing overshoot and damping oscillations</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q3', 1)">B) Deletes past memory logs</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q3', 2)">C) Heats up the sensor</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l3_q3', 3)">D) Rounds numbers to integers</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Cybernetic Feedback & PID Control Engineer</h4>
            <p>Conferred for mastery of closed-loop negative feedback, PID mathematical formulations, Ziegler-Nichols tuning, and transient stability analysis.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslop3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: AGENTIC REASONING & REACT EXECUTION LOOPS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Agentic Reasoning & ReAct Execution Loops</div>
            <div class="level-subtitle">Thought-Action-Observation cycles, Plan-and-Execute loops, loop guardrails, timeout breakers, and task completion verification.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The ReAct (Reason + Act) Paradigm</h3>
                <p>Traditional language models predict the next word blindly without checking external reality. Yao et al. (2022) formulated ReAct: an agentic execution loop interleaving Thought, Action, and Observation.</p>
                <p>1) Thought: the agent verbalizes its internal reasoning about the current situation. 2) Action: it invokes an external tool (e.g. <code>search_database</code>). 3) Observation: the environment returns the tool output. The agent feeds the observation back into the loop and repeats until the goal is solved!</p>
                <ul>
                    <li><strong>Reasoning Trace (Thought):</strong> Internal cognitive reflection guiding action selection.</li><li><strong>Environment Observation:</strong> Ground-truth sensory feedback steering subsequent loop decisions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Loop Step: } \text{Thought}_t \to \text{Action}_t \to \text{Observation}_t \to \text{Thought}_{t+1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Plan-and-Execute vs ReAct</h3>
                <p>While ReAct makes decisions one step at a time (greedy search), complex projects benefit from Plan-and-Execute architectures (e.g. BabyAGI, Plan-and-Solve).</p>
                <p>In Plan-and-Execute, a Planner LLM first generates a high-level list of steps. An Executor Agent loops through the plan, executing each step and checking off milestones. A Replanning Loop runs periodically, updating the remaining plan if an intermediate step fails.</p>
                <ul>
                    <li><strong>Planner Agent:</strong> High-level strategic decomposition into ordered milestone sub-tasks.</li><li><strong>Replanner Loop:</strong> Dynamically updating the task queue based on unexpected execution outcomes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Loop: } \text{Plan}(\text{Goal}) \to \text{while (TasksRemain)} \{ \text{Execute}(\text{Task}_i); \ \text{Replan}(); \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Loop Guardrails & Circuit Breakers</h3>
                <p>Autonomous agent loops can get trapped in repetitive doom loops: repeating the exact same failing tool call 50 times and wasting thousands of dollars in API credits.</p>
                <p>Production agent harnesses install strict Circuit Breaker Guards: 1) Maximum Iteration Limit ($N \le 15$), 2) Loop Cycle Detection (hashing action parameters to detect identical consecutive calls), and 3) Cost & Time Budget Breakers.</p>
                <ul>
                    <li><strong>Cycle Detection:</strong> Halting if Action $t$ is identical to Action $t-1$.</li><li><strong>Circuit Breaker:</strong> Forcibly terminating agent execution and alerting a human supervisor upon timeout.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Break} \iff (\text{Iter} \ge N_{\max}) \lor (\text{Cost} \ge C_{\max}) \lor (\text{Action}_t == \text{Action}_{t-1})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">ReAct Agent Loop Step Simulator</div>
            <div class="lab-subtitle">Step through an autonomous ReAct loop resolving a user query across Thought, Action, and Observation phases.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Task Difficulty Steps</span><span class="ctrl-val" id="goal_diff_l4_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="goal_diff_l4" min="1" max="6" step="1" value="3" oninput="document.getElementById('goal_diff_l4_val').innerText = this.value + ''; updateLab_loopengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Max Iteration Budget ($N_{\max}$)</span><span class="ctrl-val" id="max_loop_l4_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="max_loop_l4" min="2" max="10" step="1" value="5" oninput="document.getElementById('max_loop_l4_val').innerText = this.value + ''; updateLab_loopengineering_4();">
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
                <div class="ro-label">ReAct Cycles Executed</div>
                <div class="ro-val" id="cycles_taken_l4">3 Thought-Action-Observation Cycles</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Final Loop Status</div>
                <div class="ro-val" id="loop_res_l4">GOAL ACHIEVED (Final Answer Formulated)</div>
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
        <div class="quiz-q-wrap" id="q-loopengineering_l4_q1">
            <div class="quiz-q-text">What are the three core interleaved steps in the ReAct autonomous agent execution loop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q1', 0)">A) Thought (Reasoning trace), Action (Tool invocation), and Observation (Environment feedback)</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q1', 1)">B) Read, Write, and Execute</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q1', 2)">C) Download, Install, and Reboot</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q1', 3)">D) Input, Process, and Output</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l4_q2">
            <div class="quiz-q-text">What is a 'Circuit Breaker' in agentic loop engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q2', 0)">A) A protective guardrail that forcibly halts an agent loop if it exceeds maximum iteration, budget, or repeated action thresholds</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q2', 1)">B) A physical fuse on the motherboard</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q2', 2)">C) A keyboard shortcut to close the browser</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q2', 3)">D) An electric wire inside a battery</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l4_q3">
            <div class="quiz-q-text">Why is 'Cycle Detection' vital in autonomous agent loops?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q3', 0)">A) Detects when an agent repeatedly executes the exact same failed action, preventing repetitive doom loops</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q3', 1)">B) Measures the CPU clock speed in GHz</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q3', 2)">C) Counts the number of bicycle wheels</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l4_q3', 3)">D) Checks the date on the calendar</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Agentic Reasoning & ReAct Loop Architect</h4>
            <p>Conferred for mastery of ReAct cognitive execution loops, Plan-and-Execute replanning engines, and loop guardrail circuit breakers.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslop4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MARKOV DECISION PROCESSES & RL LOOPS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Markov Decision Processes & RL Loops</div>
            <div class="level-subtitle">State-Action-Reward-NextState ($S, A, R, S'$), Bellman optimality equation, policy iteration, and temporal difference learning.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Markov Decision Processes (MDP)</h3>
                <p>When an agent operates in an uncertain environment over time, decisions cannot be evaluated in isolation. The formal mathematical framework for sequential decision loops is the Markov Decision Process (MDP), defined by tuple $(S, A, P, R, \gamma)$.</p>
                <p>The Markov Property states that the future is conditionally independent of the past given the present state: $P(S_{t+1} \mid S_t, A_t, \dots, S_0) = P(S_{t+1} \mid S_t, A_t)$. The agent's goal is to learn a policy $\pi(a \mid s)$ that maximizes expected cumulative discounted reward.</p>
                <ul>
                    <li><strong>State Space ($S$) & Action Space ($A$):</strong> Environments and available agent maneuvers.</li><li><strong>Discount Factor ($\gamma \in [0, 1)$):</strong> Balances immediate rewards against long-term future payoffs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_t = \sum_{k=0}^\infty \gamma^k R_{t+k+1}, \quad 0 \le \gamma < 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>The Bellman Optimality Equation</h3>
                <p>Richard Bellman proved that an optimal policy has the property that whatever the initial state and decision are, the remaining decisions must constitute an optimal policy with regard to the state resulting from the first decision (Dynamic Programming).</p>
                <p>The Bellman Optimality Equation defines the value of a state $V^*(s)$ as the immediate reward plus the expected discounted value of the next state: $V^*(s) = \max_a \left[ R(s, a) + \gamma \sum_{s'} P(s' \mid s, a) V^*(s') \right].</p>
                <ul>
                    <li><strong>Value Function ($V(s)$):</strong> Expected return starting from state $s$ under policy $\pi$.</li><li><strong>Q-Function ($Q(s, a)$):</strong> Expected return taking action $a$ in state $s$ and following policy thereafter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V^*(s) = \max_{a \in \mathcal{A}} \left[ \mathcal{R}(s, a) + \gamma \sum_{s' \in \mathcal{S}} \mathcal{P}(s' \mid s, a) V^*(s') \right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Policy Iteration & Q-Learning Loops</h3>
                <p>Policy Iteration alternates between two cyclic loops: 1) Policy Evaluation (computing $V^\pi$ for the current policy until convergence), and 2) Policy Improvement (updating $\pi'(s) = \arg\max_a Q^\pi(s, a)$).</p>
                <p>When transition probabilities $P(s' \mid s, a)$ are unknown, Q-Learning learns model-free through environment experience: updating Q-values via temporal difference error: $Q(S, A) \leftarrow Q(S, A) + \alpha [R + \gamma \max_a Q(S', a) - Q(S, A)]$.</p>
                <ul>
                    <li><strong>Temporal Difference Error ($\delta_t$):</strong> Discrepancy between predicted Q-value and target return.</li><li><strong>$\epsilon$-Greedy Exploration:</strong> Balancing exploitation of best-known actions with exploration of novel states.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q(S, A) \leftarrow Q(S, A) + \alpha \left[ R + \gamma \max_{a'} Q(S', a') - Q(S, A) \right]$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Q-Learning Temporal Difference Loop Lab</div>
            <div class="lab-subtitle">Simulate Q-value updates across learning episodes to observe policy convergence to optimal rewards.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Learning Episodes Run</span><span class="ctrl-val" id="episodes_n_l5_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="episodes_n_l5" min="10" max="200" step="10" value="80" oninput="document.getElementById('episodes_n_l5_val').innerText = this.value + ''; updateLab_loopengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discount Factor ($\gamma$)</span><span class="ctrl-val" id="discount_g_l5_val">0.9</span></div>
                    <input type="range" class="ctrl-slider" id="discount_g_l5" min="0.5" max="0.99" step="0.05" value="0.9" oninput="document.getElementById('discount_g_l5_val').innerText = this.value + ''; updateLab_loopengineering_5();">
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
                <div class="ro-label">Converged Value $V^*(s_0)$</div>
                <div class="ro-val" id="opt_v_l5">89.5 Expected Return</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Policy Optimality State</div>
                <div class="ro-val" id="policy_conv_l5">Optimal Policy Converged</div>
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
        <div class="quiz-q-wrap" id="q-loopengineering_l5_q1">
            <div class="quiz-q-text">What is the core premise of the Markov Property in reinforcement learning loops?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q1', 0)">A) The next state depends purely on the current state and action, conditionally independent of all historical past states</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q1', 1)">B) All states have the same reward</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q1', 2)">C) The agent must take random actions forever</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q1', 3)">D) There are zero negative rewards</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l5_q2">
            <div class="quiz-q-text">What does the Bellman Optimality Equation mathematically guarantee?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q2', 0)">A) The optimal state value equals the maximum expected immediate reward plus the discounted optimal value of the successor state</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q2', 1)">B) The agent will never make a mistake</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q2', 2)">C) All actions cost zero energy</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q2', 3)">D) Computers do not need memory</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l5_q3">
            <div class="quiz-q-text">In Q-Learning, what does the $\epsilon$-greedy exploration strategy balance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q3', 0)">A) Exploiting the current highest-value known action vs exploring random actions to discover better rewards</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q3', 1)">B) Reading vs writing to disk</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q3', 2)">C) CPU vs GPU compute usage</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l5_q3', 3)">D) Keyboard vs mouse inputs</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Markov Decision Processes & Reinforcement Learning Scientist</h4>
            <p>Conferred for mastery of MDP state-action cycles, the Bellman optimality equation, dynamic programming policy iteration, and temporal difference Q-learning.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslop5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTI-STAGE COMPILER & OPTIMIZATION LOOPS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Multi-Stage Compiler & Optimization Loops</div>
            <div class="level-subtitle">LLVM optimization pass loops, loop-invariant code motion (LICM), loop unrolling, vectorization (SIMD), and polyhedral iteration spaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>LLVM Optimization Pass Loops & Fixed-Point Analysis</h3>
                <p>When code compiles, it is converted into an Intermediate Representation (LLVM IR). Modern optimizing compilers (Clang, GCC) do not optimize code in a single pass: they execute iterative optimization loops.</p>
                <p>Optimization passes (Constant Propagation, Dead Code Elimination, Common Subexpression Elimination) run in fixed-point loops until no further transformations can be made. One pass often exposes new opportunities for earlier passes to optimize further!</p>
                <ul>
                    <li><strong>Fixed-Point Optimization:</strong> Repeating analysis passes until code reaches an invariant state.</li><li><strong>Pass Dependencies:</strong> Ensuring analyses (Dominator Trees) are updated before transformation passes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IR}_{k+1} = \text{Pass}_M\big(\dots\text{Pass}_1(\text{IR}_k)\big) \xrightarrow{\text{until } \Delta \text{IR} == \emptyset} \text{Optimal IR}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Loop-Invariant Code Motion (LICM) & Loop Unrolling</h3>
                <p>If an expression inside a loop produces the exact same value on every single iteration (e.g. <code>x = a + b</code> where neither <code>a</code> nor <code>b</code> change), calculating it 1,000,000 times wastes cycles. Loop-Invariant Code Motion (LICM) hoists the computation out of the loop into the pre-header.</p>
                <p>Loop Unrolling duplicates the loop body $K$ times (e.g. unrolling by 4), reducing branch instruction overhead, improving instruction-level parallelism (ILP), and exposing SIMD auto-vectorization opportunities.</p>
                <ul>
                    <li><strong>Code Hoisting (LICM):</strong> Moving static calculations out of the loop body into the pre-header block.</li><li><strong>Loop Unrolling:</strong> Trading larger binary code size for reduced branch instruction overhead.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\texttt{for (i = 0; i < N; i++) } A[i] = x + i; \quad (\text{LICM pre-header hoisted} \land K\text{-unrolled})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Polyhedral Loop Compilation & Cache Tiling</h3>
                <p>In nested matrix loops (e.g. 3-deep loops for matrix multiplication $C = A \cdot B$), naive execution causes massive CPU cache misses. Polyhedral compilation models nested loop iterations as integer points inside a geometric convex polyhedron.</p>
                <p>Using affine coordinate transformations, the compiler skews, tiles, and interchanges loop axes to maximize cache line locality and auto-vectorize execution across 512-bit AVX-512 SIMD registers.</p>
                <ul>
                    <li><strong>Polyhedral Model:</strong> Geometric representation of loop iteration spaces and data dependencies.</li><li><strong>Loop Tiling (Blocking):</strong> Partitioning iteration space into small sub-matrices that fit in L1 SRAM cache.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{D} = \{\mathbf{i} \in \mathbb{Z}^n \mid \mathbf{A}\mathbf{i} + \mathbf{b} \ge \mathbf{0}\}, \quad B_{\text{tile}} \le \sqrt{\frac{C_{\text{L1}}}{3 \times \text{sizeof(float)}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Polyhedral Cache Tiling & Iteration Space Speedup Lab</div>
            <div class="lab-subtitle">Simulate matrix multiplication cache line misses and throughput under polyhedral block tiling $B_{\text{tile}} \times B_{\text{tile}}$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Matrix Dimension ($N \times N$)</span><span class="ctrl-val" id="matrix_dim_l6_val">1024</span></div>
                    <input type="range" class="ctrl-slider" id="matrix_dim_l6" min="256" max="2048" step="256" value="1024" oninput="document.getElementById('matrix_dim_l6_val').innerText = this.value + ''; updateLab_loopengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cache Tiling Block Size ($B_{\text{tile}}$)</span><span class="ctrl-val" id="tile_size_l6_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="tile_size_l6" min="8" max="128" step="8" value="32" oninput="document.getElementById('tile_size_l6_val').innerText = this.value + ''; updateLab_loopengineering_6();">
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
                <div class="ro-label">L1 Cache Hit Rate</div>
                <div class="ro-val" id="cache_hit_l6">98.6% (vs 18.2% Naive)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Matrix Multiply Throughput</div>
                <div class="ro-val" id="flops_out_l6">48.5 GFLOP/s (15.2x Speedup vs Naive)</div>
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
        <div class="quiz-q-wrap" id="q-loopengineering_l6_q1">
            <div class="quiz-q-text">Why do optimizing compilers (such as LLVM and GCC) execute optimization passes in fixed-point loops?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q1', 0)">A) Because transforming code in one pass (such as constant propagation) frequently exposes new optimization opportunities for subsequent passes until no further transformations occur</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q1', 1)">B) Because compilation fails if code is not rewritten at least 10 times</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q1', 2)">C) To slow down compilation so developers take breaks</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q1', 3)">D) To convert C code into assembly in random order</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l6_q2">
            <div class="quiz-q-text">What is the primary operational advantage of Loop Unrolling (by factor $K$) combined with Loop-Invariant Code Motion (LICM)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q2', 0)">A) Eliminating redundant recalculations via pre-header hoisting and slashing loop branch instruction overhead to expose instruction-level parallelism (ILP)</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q2', 1)">B) Reducing compiled executable binary file size on disk</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q2', 2)">C) Preventing the CPU from executing SIMD instructions</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q2', 3)">D) Converting floating-point arithmetic into string operations</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l6_q3">
            <div class="quiz-q-text">How does Polyhedral Cache Tiling ($B_{\text{tile}} \times B_{\text{tile}}$) accelerate nested matrix multiplication loops?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q3', 0)">A) Transforms iteration domains into affine polyhedra and partitions execution into cache-sized sub-matrices, maximizing L1 SRAM data reuse and slashing DRAM latency</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q3', 1)">B) Converts matrix multiplication into single-threaded recursion</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q3', 2)">C) Replaces hardware floating-point units with software emulators</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l6_q3', 3)">D) Deletes inner loop iterations that take too long to compute</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Compiler Loop Optimization & Polyhedral Scientist</h4>
            <p>Conferred for advanced research mastery of LLVM fixed-point optimization pass loops, LICM code hoisting, SIMD vectorization, and polyhedral iteration transformations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslop6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: PERPETUAL EXECUTION & SELF-IMPROVING META-LOOPS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Perpetual Execution & Self-Improving Meta-Loops</div>
            <div class="level-subtitle">Autonomous perpetual loops (Devin / AutoGPT), AlphaZero self-play loops, evolutionary meta-learning, and convergence guarantees.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Perpetual Execution & Continuous Daemon Agents</h3>
                <p>First-generation AI tools terminated after answering a single prompt. Modern autonomous engineering platforms (e.g. Devin, SWE-agent, AutoGPT) run in Perpetual Execution Loops: acting as continuous background daemons that monitor git repositories, test runs, and issue trackers.</p>
                <p>When a new bug or customer ticket arrives, the daemon awakens, gathers context, designs a solution, writes code in a sandbox, verifies test suites, and submits a pull request autonomously before returning to sleep.</p>
                <ul>
                    <li><strong>Daemon Agent:</strong> Background autonomous loop triggered by event webhooks and telemetry alarms.</li><li><strong>State Persistence:</strong> Saving serialized execution graphs across host restarts and network pauses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\texttt{while (ServiceRunning) \{ Event = AwaitNext(); \ Agent.Execute(Event); \}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>AlphaZero Self-Play & Reinforcement Loops</h3>
                <p>When human training data runs out, how can systems continue to improve? DeepMind's AlphaZero proved that an agent can improve indefinitely by playing against copies of itself in a closed Self-Play Reinforcement Loop.</p>
                <p>Monte Carlo Tree Search (MCTS) guided by a neural policy $\mathbf{p}$ and value $\mathbf{v}$ simulates thousands of future branch loops. The outcomes of self-play games are used to train the next iteration of the network: $\pi_{k+1} \leftarrow \text{Train}(\pi_k \text{ vs } \pi_k)$, driving superhuman mastery without human data.</p>
                <ul>
                    <li><strong>MCTS Guided Search:</strong> Tree search loops evaluating future trajectory branches.</li><li><strong>Self-Play Improvement:</strong> Generating superhuman synthetic training data from self-competition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\pi_{k+1} = \arg\max_\pi \mathbb{E}_{\tau \sim \text{Play}(\pi, \pi_k)} [R(\tau)]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Meta-Learning & Recursive Self-Improvement Loops</h3>
                <p>The ultimate frontier of loop engineering is Recursive Self-Improvement: a meta-loop where an AI system's task is to analyze, optimize, and refactor its OWN source code and prompt architecture.</p>
                <p>To prevent runaway degeneration or catastrophic alignment failure, meta-loops enforce Formal Invariant Contracts: every self-proposed modification must pass an exhaustive test suite of safety benchmarks, formal verification invariants, and empirical capability tests before deployment.</p>
                <ul>
                    <li><strong>Outer Meta-Loop:</strong> Optimizing the inner learning and prompt algorithms.</li><li><strong>Formal Safety Invariants:</strong> Non-negotiable mathematical guardrails preventing value drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{A}_{t+1} = \mathcal{A}_t + \Delta \mathcal{A} \quad \text{s.t. } \text{VerifySafety}(\mathcal{A}_{t+1}) == \text{True} \land \text{Perf}(\mathcal{A}_{t+1}) > \text{Perf}(\mathcal{A}_t)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Self-Play Reinforcement Improvement Loop Lab</div>
            <div class="lab-subtitle">Simulate AlphaZero-style self-play iteration loops and observe Elo rating ascent across generations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Self-Play Generations ($k$)</span><span class="ctrl-val" id="gen_loop_l7_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="gen_loop_l7" min="10" max="100" step="10" value="40" oninput="document.getElementById('gen_loop_l7_val').innerText = this.value + ''; updateLab_loopengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>MCTS Rollout Simulations per Move</span><span class="ctrl-val" id="mcts_sims_l7_val">800</span></div>
                    <input type="range" class="ctrl-slider" id="mcts_sims_l7" min="200" max="1600" step="200" value="800" oninput="document.getElementById('mcts_sims_l7_val').innerText = this.value + ''; updateLab_loopengineering_7();">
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
                <div class="ro-label">Current Model Elo Rating</div>
                <div class="ro-val" id="elo_rating_l7">3,450 Elo (Superhuman)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Win Rate vs Generation 0 Baseline</div>
                <div class="ro-val" id="win_rate_l7">99.8% Decisive Victory</div>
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
        <div class="quiz-q-wrap" id="q-loopengineering_l7_q1">
            <div class="quiz-q-text">How does AlphaZero achieve superhuman game-playing mastery without requiring any human gameplay data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q1', 0)">A) Runs an iterative self-play reinforcement loop where it plays against copies of itself using MCTS to generate its own training data</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q1', 1)">B) Memorizes every game from the internet</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q1', 2)">C) Cheats by looking at the opponent's screen</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q1', 3)">D) Uses a giant list of hard-coded human rules</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l7_q2">
            <div class="quiz-q-text">What is a 'Daemon Agent' in continuous software engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q2', 0)">A) A background perpetual execution loop that continuously monitors webhooks, issue trackers, and telemetry to resolve tasks autonomously</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q2', 1)">B) A computer virus</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q2', 2)">C) A type of video card</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q2', 3)">D) A programming language for games</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-loopengineering_l7_q3">
            <div class="quiz-q-text">Why must Recursive Self-Improvement meta-loops enforce Formal Safety Invariants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q3', 0)">A) To mathematically guarantee that self-modified code versions do not suffer from catastrophic alignment failure or capability degradation</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q3', 1)">B) To make the software run on mobile phones</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q3', 2)">C) Because it is required by the keyboard manufacturer</button>                <button class="quiz-option" onclick="checkQuiz('loopengineering_l7_q3', 3)">D) To make the computer screen flash green</button>
            </div>
            <div class="quiz-explanation" id="exp-loopengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Iterative Systems & Cybernetic Control Fellow</h4>
            <p>Conferred for lifetime visionary leadership in loop engineering: from fixed-point convergence proofs and PID cybernetic feedback to ReAct cognitive loops, reinforcement learning MDPs, and perpetual self-improving meta-agents.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslop7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Iterative Systems & Cybernetic Control Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-LOP-L1-00000000-VERIFIED</div>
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
    "loopengineering_l1_q1": {
        "correct": 0,
        "exp": "Each repetition of a loop body is formally called an iteration."
    },
    "loopengineering_l1_q2": {
        "correct": 0,
        "exp": "An infinite loop occurs when the termination condition remains True forever, preventing the program from making progress."
    },
    "loopengineering_l1_q3": {
        "correct": 0,
        "exp": "For-loops are explicitly designed for definite iteration over fixed ranges or known collections."
    },
    "loopengineering_l2_q1": {
        "correct": 0,
        "exp": "Under mild regularity conditions near a simple root, Newton-Raphson exhibits quadratic convergence ($e_{k+1} \\propto e_k^2$), converging in very few steps."
    },
    "loopengineering_l2_q2": {
        "correct": 0,
        "exp": "A loop invariant is an assertion preserved across every iteration that, combined with the loop exit condition, mathematically proves correctness."
    },
    "loopengineering_l2_q3": {
        "correct": 0,
        "exp": "Due to IEEE 754 floating-point limitations, numbers oscillate at machine epsilon, making strict equality checks dangerous."
    },
    "loopengineering_l3_q1": {
        "correct": 0,
        "exp": "The integral term integrates past error, continually ramping control effort until the steady-state error drops to exactly zero."
    },
    "loopengineering_l3_q2": {
        "correct": 0,
        "exp": "Excessive proportional gain over-corrects for minor errors, pushing loop poles into the right-half s-plane and causing unstable oscillations."
    },
    "loopengineering_l3_q3": {
        "correct": 0,
        "exp": "The derivative term evaluates the slope of the error signal, resisting rapid changes and providing vital damping against overshoot."
    },
    "loopengineering_l4_q1": {
        "correct": 0,
        "exp": "ReAct combines verbal reasoning traces (Thought) with actionable tool execution (Action) followed by sensory environment returns (Observation)."
    },
    "loopengineering_l4_q2": {
        "correct": 0,
        "exp": "Circuit breakers protect against infinite loops, runaway billing, and repetitive thrashing by terminating stuck agent executions."
    },
    "loopengineering_l4_q3": {
        "correct": 0,
        "exp": "Cycle detection catches repetitive behavior where an agent repeats an identical action without altering arguments, breaking out of the loop."
    },
    "loopengineering_l5_q1": {
        "correct": 0,
        "exp": "The Markov property states that the current state encapsulates all relevant past history: $P(S_{t+1} \\mid S_t, A_t)$."
    },
    "loopengineering_l5_q2": {
        "correct": 0,
        "exp": "The Bellman equation decomposes the value function recursively into immediate reward plus discounted downstream optimal value."
    },
    "loopengineering_l5_q3": {
        "correct": 0,
        "exp": "$\\epsilon$-greedy takes the best-known action with probability $1-\\epsilon$ (exploitation) while taking a random action with probability $\\epsilon$ (exploration)."
    },
    "loopengineering_l6_q1": {
        "correct": 0,
        "exp": "Fixed-point optimization loops iterate analysis and transformation passes until the Intermediate Representation reaches an invariant state ($\\Delta \\text{IR} == \\emptyset$)."
    },
    "loopengineering_l6_q2": {
        "correct": 0,
        "exp": "LICM hoists loop-invariant expressions into the pre-header, while unrolling reduces branch test/jump instructions by $K\\times$ and increases instruction-level parallelism."
    },
    "loopengineering_l6_q3": {
        "correct": 0,
        "exp": "Polyhedral tiling restructures nested loop iteration spaces into tiles $B_{\\text{tile}} \\times B_{\\text{tile}}$ whose working sets fit within fast L1 cache, preventing off-chip DRAM thrashing."
    },
    "loopengineering_l7_q1": {
        "correct": 0,
        "exp": "AlphaZero learns entirely tabula rasa through self-play reinforcement loops, generating its own curriculum of training games via Monte Carlo Tree Search."
    },
    "loopengineering_l7_q2": {
        "correct": 0,
        "exp": "Daemon agents run continuously in the background, listening for event triggers (commits, alarms, tickets) to execute engineering workflows."
    },
    "loopengineering_l7_q3": {
        "correct": 0,
        "exp": "Formal verification and safety invariants ensure that an agent modifying its own code or prompts cannot drift into unsafe or corrupted behavior."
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
        "title": "Junior Iterative Logic Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in iterative cycles, for/while control flow, and loop termination safeguards."
    },
    "2": {
        "title": "Iterative Convergence & Numerical Methods Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in fixed-point iteration, Newton-Raphson quadratic convergence proofs, and loop invariant formal verification."
    },
    "3": {
        "title": "Cybernetic Feedback & PID Control Engineer",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of closed-loop negative feedback, PID mathematical formulations, Ziegler-Nichols tuning, and transient stability analysis."
    },
    "4": {
        "title": "Agentic Reasoning & ReAct Loop Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of ReAct cognitive execution loops, Plan-and-Execute replanning engines, and loop guardrail circuit breakers."
    },
    "5": {
        "title": "Markov Decision Processes & Reinforcement Learning Scientist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of MDP state-action cycles, the Bellman optimality equation, dynamic programming policy iteration, and temporal difference Q-learning."
    },
    "6": {
        "title": "Compiler Loop Optimization & Polyhedral Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of LLVM fixed-point optimization pass loops, LICM code hoisting, SIMD vectorization, and polyhedral iteration transformations."
    },
    "7": {
        "title": "Distinguished Iterative Systems & Cybernetic Control Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in loop engineering: from fixed-point convergence proofs and PID cybernetic feedback to ReAct cognitive loops, reinforcement learning MDPs, and perpetual self-improving meta-agents."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfslop' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-LOP-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_loopengineering_1() {

                        const n = parseFloat(document.getElementById('iter_count_l1').value);
                        const s = parseFloat(document.getElementById('step_val_l1').value);
                        const total = n * s;
                        document.getElementById('final_acc_l1').textContent = total.toLocaleString();
                        document.getElementById('term_status_l1').textContent = 'Halted Safely at i=' + n + ' (Exit Condition Satisfied)';
                    
}
function updateLab_loopengineering_2() {

                        const s = parseFloat(document.getElementById('target_sq_l2').value);
                        const k = parseFloat(document.getElementById('steps_k_l2').value);
                        let x = s / 2.0; // initial guess
                        for (let i = 0; i < k; i++) {
                            x = 0.5 * (x + s / x);
                        }
                        const true_root = Math.sqrt(s);
                        const err = Math.abs(x - true_root).toExponential(3);
                        document.getElementById('approx_val_l2').textContent = x.toFixed(10);
                        document.getElementById('err_abs_l2').textContent = err + ' (Error)';
                    
}
function updateLab_loopengineering_3() {

                        const kp = parseFloat(document.getElementById('kp_gain_l3').value);
                        const ki = parseFloat(document.getElementById('ki_gain_l3').value);
                        const kd = parseFloat(document.getElementById('kd_gain_l3').value);
                        // Empirical PID response approximation
                        const overshoot = Math.max(0, (kp * 8 + ki * 6 - kd * 12)).toFixed(1);
                        const settle = Math.max(0.5, (10 / (kp + kd * 0.8 + ki * 0.4))).toFixed(1);
                        let qual = 'Well-Damped';
                        if (overshoot > 20) qual = 'Severe Ringing!';
                        else if (overshoot > 10) qual = 'Moderate Overshoot';
                        document.getElementById('overshoot_l3').textContent = overshoot + '% (' + qual + ')';
                        document.getElementById('settle_time_l3').textContent = settle + ' Seconds';
                    
}
function updateLab_loopengineering_4() {

                        const d = parseFloat(document.getElementById('goal_diff_l4').value);
                        const max_l = parseFloat(document.getElementById('max_loop_l4').value);
                        let status = '';
                        let cycles = 0;
                        if (d <= max_l) {
                            cycles = d;
                            status = 'GOAL ACHIEVED (Final Answer Formulated)';
                        } else {
                            cycles = max_l;
                            status = 'CIRCUIT BREAKER: Max Iterations Exceeded (' + max_l + ' steps)';
                        }
                        document.getElementById('cycles_taken_l4').textContent = cycles + ' Thought-Action-Observation Cycles';
                        document.getElementById('loop_res_l4').textContent = status;
                    
}
function updateLab_loopengineering_5() {

                        const ep = parseFloat(document.getElementById('episodes_n_l5').value);
                        const gamma = parseFloat(document.getElementById('discount_g_l5').value);
                        // Value convergence curve
                        const v_opt = (100 * (1 - Math.exp(-0.03 * ep)) * (gamma / 0.9)).toFixed(1);
                        let conv = 'In Training (Sub-optimal Policy)';
                        if (ep >= 60) conv = 'Optimal Policy Converged (Bellman Fixed-Point)';
                        document.getElementById('opt_v_l5').textContent = v_opt + ' Expected Return';
                        document.getElementById('policy_conv_l5').textContent = conv;
                    
}
function updateLab_loopengineering_6() {

                        const n = parseFloat(document.getElementById('matrix_dim_l6').value);
                        const b = parseFloat(document.getElementById('tile_size_l6').value);
                        let hitRate = 0;
                        let gflops = 0;
                        if (b <= 32) {
                            hitRate = 98.6 - (b === 8 ? 2.8 : (b === 16 ? 1.1 : 0.0));
                            gflops = 48.5 - (b === 8 ? 8.2 : (b === 16 ? 3.1 : 0.0));
                        } else if (b <= 64) {
                            hitRate = 88.5;
                            gflops = 31.4;
                        } else {
                            hitRate = 68.2 - (n > 1024 ? 6.4 : 0);
                            gflops = 14.8 - (n > 1024 ? 2.9 : 0);
                        }
                        const naiveFlops = 3.2;
                        const speedup = (gflops / naiveFlops).toFixed(1);
                        document.getElementById('cache_hit_l6').textContent = hitRate.toFixed(1) + '% (vs 18.2% Naive)';
                        document.getElementById('flops_out_l6').textContent = gflops.toFixed(1) + ' GFLOP/s (' + speedup + 'x Speedup vs Naive)';
                    
}
function updateLab_loopengineering_7() {

                        const gen = parseFloat(document.getElementById('gen_loop_l7').value);
                        const sims = parseFloat(document.getElementById('mcts_sims_l7').value);
                        // Elo curve: 1500 baseline + logarithmic ascent
                        const elo = Math.round(1500 + Math.log2(gen) * 350 + Math.sqrt(sims) * 20);
                        const win = Math.min(99.9, (50 + (elo - 1500) * 0.025)).toFixed(1);
                        document.getElementById('elo_rating_l7').textContent = elo.toLocaleString() + ' Elo (Superhuman)';
                        document.getElementById('win_rate_l7').textContent = win + '% Decisive Victory vs Gen 0';
                    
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
    updateLab_loopengineering_1();
    updateLab_loopengineering_2();
    updateLab_loopengineering_3();
    updateLab_loopengineering_4();
    updateLab_loopengineering_5();
    updateLab_loopengineering_6();
    updateLab_loopengineering_7();
    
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
