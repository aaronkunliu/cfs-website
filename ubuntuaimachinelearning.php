<?php
// CFS AI and Machine Learning
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>AI and Machine Learning | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS AI and Machine Learning: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Ubuntu as the premier AI OS: NVIDIA CUDA, AMD ROCm, PyTorch, Triton, Hugging Face, distributed multi-GPU training (NCCL), and local LLMs.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/ubuntuaimachinelearning.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="AI and Machine Learning | CFS Masterclasses">
    <meta property="og:description" content="Ubuntu as the premier AI OS: NVIDIA CUDA, AMD ROCm, PyTorch, Triton, Hugging Face, distributed multi-GPU training (NCCL), and local LLMs.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/ubuntuaimachinelearning.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/ubuntuaimachinelearning.php" style="color: #76b900; font-weight: 700;">AI and Machine Learning <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS Ubuntu Masterclass • 7 Academic Tiers
    </div>
    <h1>AI and Machine Learning</h1>
    <p>Ubuntu as the premier AI OS: NVIDIA CUDA, AMD ROCm, PyTorch, Triton, Hugging Face, distributed multi-GPU training (NCCL), and local LLMs.</p>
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

<!-- LEVEL 1: THE LINUX AI SOFTWARE STACK HIERARCHY (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Linux AI Software Stack Hierarchy (Tier 1)</div>
            <div class="level-subtitle">Hardware → NVIDIA Kernel Driver → CUDA Toolkit → cuDNN/TensorRT → PyTorch → AI Application.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Architectural Foundations of The Linux AI Software Stack Hierarchy</h3>
                <p>At Academic Level 1, AI and Machine Learning establishes the foundational system architecture, kernel mechanisms, and computational principles governing the linux ai software stack hierarchy. Within modern Ubuntu Linux systems, high-density server clusters, and AI accelerator fabrics, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous POSIX separation of privileges across all user and daemon processes.</p>
                <p>Engineering robust AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment requires analyzing how Linux kernel primitives, systemd service graphs, VFS storage layers, and network namespaces interface under severe concurrent load. Without principled design at this layer, operating systems suffer from priority inversions, memory fragmentation, unhandled race conditions, or catastrophic system lockouts.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural formulations governing the linux ai software stack hierarchy and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AIStack} = \text{Application} \circ \text{PyTorch} \circ \text{CUDA Runtime} \circ \text{NVIDIA Driver} \circ \text{GPU Hardware}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of The Linux AI Software Stack Hierarchy</h3>
                <p>Delving into concrete kernel, userspace, and framework implementation, the linux ai software stack hierarchy relies on optimized data structures, atomic memory primitives, lockless queues, and hardware-accelerated drivers. Systems engineers evaluate cache residency, TLB hit rates, and asynchronous I/O scheduling (epoll/io_uring) to maximize throughput while maintaining low tail latencies.</p>
                <p>In high-concurrency production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying cgroups v2 resource accounting, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for the linux ai software stack hierarchy.</li><li><strong>Hardware-Software Interface:</strong> Exploiting NUMA topology, PCIe Gen 5 interconnects, and hardware acceleration coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AIStack} = \text{Application} \circ \text{PyTorch} \circ \text{CUDA Runtime} \circ \text{NVIDIA Driver} \circ \text{GPU Hardware}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for The Linux AI Software Stack Hierarchy</h3>
                <p>Real-world datacenter and cloud deployments demand deep integration with end-to-end enterprise configuration management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging (journald, Prometheus), security enforcement (AppArmor, UFW), and fleet-wide diagnostic observability under strict SLA mandates.</p>
                <p>From automated chip design verification to planetary-scale AI training fabrics, operationalizing AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable package signatures at Level 1.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AIStack} = \text{Application} \circ \text{PyTorch} \circ \text{CUDA Runtime} \circ \text{NVIDIA Driver} \circ \text{GPU Hardware}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive NVIDIA NCCL Multi-GPU Ring-AllReduce & vLLM Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count (NVIDIA H100/A100)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l1_c1_val">8GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l1_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('ubuntuaimachinelearning_l1_c1_val').innerText = this.value + 'GPUs'; updateLab_ubuntuaimachinelearning_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameter Size (Billions)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l1_c2_val">70B params</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l1_c2" min="7" max="70" step="7" value="70" oninput="document.getElementById('ubuntuaimachinelearning_l1_c2_val').innerText = this.value + 'B params'; updateLab_ubuntuaimachinelearning_1();">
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
                <div class="ro-label">Inter-GPU Ring Bandwidth (GB/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Local Inference Throughput (Tokens/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l1_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l1_q1">
            <div class="quiz-q-text">In AI and Machine Learning (Tier 1: The Linux AI Software Stack Hierarchy), which statement accurately defines the operational role and governing architectural invariant of hardware → nvidia kernel driver → cuda toolkit → cudnn/tensorrt → pytorch → ai application?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q1', 0)">A) It restricts developer environments to static non-upgradable chroot jails lacking network and compiler toolchain access.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q1', 1)">B) It prohibits CUDA or ROCm kernel driver execution on Ubuntu LTS production server installations.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q1', 2)">C) It executes machine learning pipelines exclusively on emulated CPU software interpreters without GPU tensor acceleration.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q1', 3)">D) It integrates low-level Linux hardware acceleration with modern toolchains and automated workflows to reliably support hardware → nvidia kernel driver → cuda toolkit → cudnn/tensorrt → pytorch → ai application.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l1_q2">
            <div class="quiz-q-text">Regarding The Linux AI Software Stack Hierarchy (Tier 1), how does the system evaluate or enforce the quantitative principle represented by $\text{AIStack} = \text{Application} \circ \text{PyTorch} \circ \text{CUDA Runtime} \circ \text{NVIDIA Driver} \circ \text{GPU Hardware}$ in the context of hardware → nvidia kernel driver → cuda toolkit → cudnn/tensorrt → pytorch → ai application?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q2', 0)">A) The system fixes all parameters in $\text{AIStack} = \text{Application} \circ \text{PyTorch} \circ \text{CUDA Runtime} \circ \text{NVIDIA Driver} \circ \text{GPU Hardware}$ to arbitrary hard-coded constants, disabling dynamic adaptation under changing workloads.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q2', 1)">B) The formula represents a deprecated sysctl setting that is ignored by modern Ubuntu kernels and userland managers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q2', 2)">C) The kernel or service manager evaluates $\text{AIStack} = \text{Application} \circ \text{PyTorch} \circ \text{CUDA Runtime} \circ \text{NVIDIA Driver} \circ \text{GPU Hardware}$ to dynamically schedule resources, calculate throughput boundaries, and maintain real-time responsiveness during hardware → nvidia kernel driver → cuda toolkit → cudnn/tensorrt → pytorch → ai application.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q2', 3)">D) The computation is deferred to remote NTP time servers, introducing indeterminate network delays into local CPU scheduling.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l1_q3">
            <div class="quiz-q-text">When deploying or operating The Linux AI Software Stack Hierarchy in high-reliability semiconductor engineering or Chip Foundry Services cluster environments, what is the critical operational best practice for hardware → nvidia kernel driver → cuda toolkit → cudnn/tensorrt → pytorch → ai application?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q3', 0)">A) Systems engineers must enforce automated declarative configuration, enable comprehensive health telemetry (journald, Prometheus), and test snapshot restoration to guarantee uninterrupted operation for hardware → nvidia kernel driver → cuda toolkit → cudnn/tensorrt → pytorch → ai application.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q3', 1)">B) Engineers should disable UFW and AppArmor on all production cluster nodes to avoid configuring network security rules.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q3', 2)">C) Operators should run unpinned package upgrades directly on live production foundry clusters without pre-testing in staging environments.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l1_q3', 3)">D) Administrators should disable system logging (/var/log) and journald persistence to minimize SSD write cycles on server nodes.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: AI and Machine Learning Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the linux ai software stack hierarchy and verified Ubuntu systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsubuntuai1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: NVIDIA CONTAINER TOOLKIT (NVIDIA-DOCKER) (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">NVIDIA Container Toolkit (nvidia-docker) (Tier 2)</div>
            <div class="level-subtitle">libnvidia-container, exposing physical GPU devices and CUDA libraries seamlessly into containers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Architectural Foundations of NVIDIA Container Toolkit (nvidia-docker)</h3>
                <p>At Academic Level 2, AI and Machine Learning establishes the foundational system architecture, kernel mechanisms, and computational principles governing nvidia container toolkit (nvidia-docker). Within modern Ubuntu Linux systems, high-density server clusters, and AI accelerator fabrics, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous POSIX separation of privileges across all user and daemon processes.</p>
                <p>Engineering robust AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment requires analyzing how Linux kernel primitives, systemd service graphs, VFS storage layers, and network namespaces interface under severe concurrent load. Without principled design at this layer, operating systems suffer from priority inversions, memory fragmentation, unhandled race conditions, or catastrophic system lockouts.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural formulations governing nvidia container toolkit (nvidia-docker) and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ContainerRun}: \text{docker run --gpus all} \implies \text{Mounts GPU Device Nodes and Driver Libraries}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of NVIDIA Container Toolkit (nvidia-docker)</h3>
                <p>Delving into concrete kernel, userspace, and framework implementation, nvidia container toolkit (nvidia-docker) relies on optimized data structures, atomic memory primitives, lockless queues, and hardware-accelerated drivers. Systems engineers evaluate cache residency, TLB hit rates, and asynchronous I/O scheduling (epoll/io_uring) to maximize throughput while maintaining low tail latencies.</p>
                <p>In high-concurrency production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying cgroups v2 resource accounting, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for nvidia container toolkit (nvidia-docker).</li><li><strong>Hardware-Software Interface:</strong> Exploiting NUMA topology, PCIe Gen 5 interconnects, and hardware acceleration coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ContainerRun}: \text{docker run --gpus all} \implies \text{Mounts GPU Device Nodes and Driver Libraries}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for NVIDIA Container Toolkit (nvidia-docker)</h3>
                <p>Real-world datacenter and cloud deployments demand deep integration with end-to-end enterprise configuration management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging (journald, Prometheus), security enforcement (AppArmor, UFW), and fleet-wide diagnostic observability under strict SLA mandates.</p>
                <p>From automated chip design verification to planetary-scale AI training fabrics, operationalizing AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable package signatures at Level 2.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ContainerRun}: \text{docker run --gpus all} \implies \text{Mounts GPU Device Nodes and Driver Libraries}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive NVIDIA NCCL Multi-GPU Ring-AllReduce & vLLM Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count (NVIDIA H100/A100)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l2_c1_val">8GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l2_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('ubuntuaimachinelearning_l2_c1_val').innerText = this.value + 'GPUs'; updateLab_ubuntuaimachinelearning_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameter Size (Billions)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l2_c2_val">70B params</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l2_c2" min="7" max="70" step="7" value="70" oninput="document.getElementById('ubuntuaimachinelearning_l2_c2_val').innerText = this.value + 'B params'; updateLab_ubuntuaimachinelearning_2();">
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
                <div class="ro-label">Inter-GPU Ring Bandwidth (GB/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Local Inference Throughput (Tokens/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l2_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l2_q1">
            <div class="quiz-q-text">In AI and Machine Learning (Tier 2: NVIDIA Container Toolkit (nvidia-docker)), which statement accurately defines the operational role and governing architectural invariant of libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q1', 0)">A) It prohibits CUDA or ROCm kernel driver execution on Ubuntu LTS production server installations.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q1', 1)">B) It integrates low-level Linux hardware acceleration with modern toolchains and automated workflows to reliably support libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q1', 2)">C) It executes machine learning pipelines exclusively on emulated CPU software interpreters without GPU tensor acceleration.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q1', 3)">D) It restricts developer environments to static non-upgradable chroot jails lacking network and compiler toolchain access.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l2_q2">
            <div class="quiz-q-text">Regarding NVIDIA Container Toolkit (nvidia-docker) (Tier 2), how does the system evaluate or enforce the quantitative principle represented by $\text{ContainerRun}: \text{docker run --gpus all} \implies \text{Mounts GPU Device Nodes and Driver Libraries}$ in the context of libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q2', 0)">A) The formula represents a deprecated sysctl setting that is ignored by modern Ubuntu kernels and userland managers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q2', 1)">B) The kernel or service manager evaluates $\text{ContainerRun}: \text{docker run --gpus all} \implies \text{Mounts GPU Device Nodes and Driver Libraries}$ to dynamically schedule resources, calculate throughput boundaries, and maintain real-time responsiveness during libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q2', 2)">C) The system fixes all parameters in $\text{ContainerRun}: \text{docker run --gpus all} \implies \text{Mounts GPU Device Nodes and Driver Libraries}$ to arbitrary hard-coded constants, disabling dynamic adaptation under changing workloads.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q2', 3)">D) The computation is deferred to remote NTP time servers, introducing indeterminate network delays into local CPU scheduling.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l2_q3">
            <div class="quiz-q-text">When deploying or operating NVIDIA Container Toolkit (nvidia-docker) in high-reliability semiconductor engineering or Chip Foundry Services cluster environments, what is the critical operational best practice for libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q3', 0)">A) Administrators should disable system logging (/var/log) and journald persistence to minimize SSD write cycles on server nodes.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q3', 1)">B) Engineers should disable UFW and AppArmor on all production cluster nodes to avoid configuring network security rules.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q3', 2)">C) Operators should run unpinned package upgrades directly on live production foundry clusters without pre-testing in staging environments.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l2_q3', 3)">D) Systems engineers must enforce automated declarative configuration, enable comprehensive health telemetry (journald, Prometheus), and test snapshot restoration to guarantee uninterrupted operation for libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: AI and Machine Learning Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in nvidia container toolkit (nvidia-docker) and verified Ubuntu systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsubuntuai2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: NVIDIA COLLECTIVE COMMUNICATIONS LIBRARY (NCCL) (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">NVIDIA Collective Communications Library (NCCL) (Tier 3)</div>
            <div class="level-subtitle">Ring-AllReduce, Tree-AllReduce, NVLink, and InfiniBand RDMA multi-node tensor synchronization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Architectural Foundations of NVIDIA Collective Communications Library (NCCL)</h3>
                <p>At Academic Level 3, AI and Machine Learning establishes the foundational system architecture, kernel mechanisms, and computational principles governing nvidia collective communications library (nccl). Within modern Ubuntu Linux systems, high-density server clusters, and AI accelerator fabrics, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous POSIX separation of privileges across all user and daemon processes.</p>
                <p>Engineering robust AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment requires analyzing how Linux kernel primitives, systemd service graphs, VFS storage layers, and network namespaces interface under severe concurrent load. Without principled design at this layer, operating systems suffer from priority inversions, memory fragmentation, unhandled race conditions, or catastrophic system lockouts.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural formulations governing nvidia collective communications library (nccl) and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{AllReduce}} = 2 \times \frac{N-1}{N} \times \frac{M}{B_{\text{bus}}} \quad (M \text{ bytes on } N \text{ GPUs})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of NVIDIA Collective Communications Library (NCCL)</h3>
                <p>Delving into concrete kernel, userspace, and framework implementation, nvidia collective communications library (nccl) relies on optimized data structures, atomic memory primitives, lockless queues, and hardware-accelerated drivers. Systems engineers evaluate cache residency, TLB hit rates, and asynchronous I/O scheduling (epoll/io_uring) to maximize throughput while maintaining low tail latencies.</p>
                <p>In high-concurrency production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying cgroups v2 resource accounting, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for nvidia collective communications library (nccl).</li><li><strong>Hardware-Software Interface:</strong> Exploiting NUMA topology, PCIe Gen 5 interconnects, and hardware acceleration coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{AllReduce}} = 2 \times \frac{N-1}{N} \times \frac{M}{B_{\text{bus}}} \quad (M \text{ bytes on } N \text{ GPUs})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for NVIDIA Collective Communications Library (NCCL)</h3>
                <p>Real-world datacenter and cloud deployments demand deep integration with end-to-end enterprise configuration management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging (journald, Prometheus), security enforcement (AppArmor, UFW), and fleet-wide diagnostic observability under strict SLA mandates.</p>
                <p>From automated chip design verification to planetary-scale AI training fabrics, operationalizing AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable package signatures at Level 3.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{AllReduce}} = 2 \times \frac{N-1}{N} \times \frac{M}{B_{\text{bus}}} \quad (M \text{ bytes on } N \text{ GPUs})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive NVIDIA NCCL Multi-GPU Ring-AllReduce & vLLM Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count (NVIDIA H100/A100)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l3_c1_val">8GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l3_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('ubuntuaimachinelearning_l3_c1_val').innerText = this.value + 'GPUs'; updateLab_ubuntuaimachinelearning_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameter Size (Billions)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l3_c2_val">70B params</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l3_c2" min="7" max="70" step="7" value="70" oninput="document.getElementById('ubuntuaimachinelearning_l3_c2_val').innerText = this.value + 'B params'; updateLab_ubuntuaimachinelearning_3();">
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
                <div class="ro-label">Inter-GPU Ring Bandwidth (GB/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Local Inference Throughput (Tokens/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l3_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l3_q1">
            <div class="quiz-q-text">In AI and Machine Learning (Tier 3: NVIDIA Collective Communications Library (NCCL)), which statement accurately defines the operational role and governing architectural invariant of ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q1', 0)">A) It executes machine learning pipelines exclusively on emulated CPU software interpreters without GPU tensor acceleration.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q1', 1)">B) It prohibits CUDA or ROCm kernel driver execution on Ubuntu LTS production server installations.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q1', 2)">C) It integrates low-level Linux hardware acceleration with modern toolchains and automated workflows to reliably support ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q1', 3)">D) It restricts developer environments to static non-upgradable chroot jails lacking network and compiler toolchain access.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l3_q2">
            <div class="quiz-q-text">Regarding NVIDIA Collective Communications Library (NCCL) (Tier 3), how does the system evaluate or enforce the quantitative principle represented by $T_{\text{AllReduce}} = 2 \times \frac{N-1}{N} \times \frac{M}{B_{\text{bus}}} \quad (M \text{ bytes on } N \text{ GPUs})$ in the context of ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q2', 0)">A) The system fixes all parameters in $T_{\text{AllReduce}} = 2 \times \frac{N-1}{N} \times \frac{M}{B_{\text{bus}}} \quad (M \text{ bytes on } N \text{ GPUs})$ to arbitrary hard-coded constants, disabling dynamic adaptation under changing workloads.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q2', 1)">B) The formula represents a deprecated sysctl setting that is ignored by modern Ubuntu kernels and userland managers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q2', 2)">C) The kernel or service manager evaluates $T_{\text{AllReduce}} = 2 \times \frac{N-1}{N} \times \frac{M}{B_{\text{bus}}} \quad (M \text{ bytes on } N \text{ GPUs})$ to dynamically schedule resources, calculate throughput boundaries, and maintain real-time responsiveness during ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q2', 3)">D) The computation is deferred to remote NTP time servers, introducing indeterminate network delays into local CPU scheduling.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l3_q3">
            <div class="quiz-q-text">When deploying or operating NVIDIA Collective Communications Library (NCCL) in high-reliability semiconductor engineering or Chip Foundry Services cluster environments, what is the critical operational best practice for ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q3', 0)">A) Operators should run unpinned package upgrades directly on live production foundry clusters without pre-testing in staging environments.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q3', 1)">B) Engineers should disable UFW and AppArmor on all production cluster nodes to avoid configuring network security rules.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q3', 2)">C) Systems engineers must enforce automated declarative configuration, enable comprehensive health telemetry (journald, Prometheus), and test snapshot restoration to guarantee uninterrupted operation for ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l3_q3', 3)">D) Administrators should disable system logging (/var/log) and journald persistence to minimize SSD write cycles on server nodes.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: AI and Machine Learning Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in nvidia collective communications library (nccl) and verified Ubuntu systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsubuntuai3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PYTORCH & TRITON JIT KERNEL COMPILATION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">PyTorch & Triton JIT Kernel Compilation (Tier 4)</div>
            <div class="level-subtitle">OpenAI Triton compiler targeting custom fused attention GPU kernels natively on Ubuntu.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Architectural Foundations of PyTorch & Triton JIT Kernel Compilation</h3>
                <p>At Academic Level 4, AI and Machine Learning establishes the foundational system architecture, kernel mechanisms, and computational principles governing pytorch & triton jit kernel compilation. Within modern Ubuntu Linux systems, high-density server clusters, and AI accelerator fabrics, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous POSIX separation of privileges across all user and daemon processes.</p>
                <p>Engineering robust AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment requires analyzing how Linux kernel primitives, systemd service graphs, VFS storage layers, and network namespaces interface under severe concurrent load. Without principled design at this layer, operating systems suffer from priority inversions, memory fragmentation, unhandled race conditions, or catastrophic system lockouts.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural formulations governing pytorch & triton jit kernel compilation and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput}_{\text{Triton}} \approx \text{Throughput}_{\text{HandWrittenCUDA}} \quad (\text{High Developer Velocity})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of PyTorch & Triton JIT Kernel Compilation</h3>
                <p>Delving into concrete kernel, userspace, and framework implementation, pytorch & triton jit kernel compilation relies on optimized data structures, atomic memory primitives, lockless queues, and hardware-accelerated drivers. Systems engineers evaluate cache residency, TLB hit rates, and asynchronous I/O scheduling (epoll/io_uring) to maximize throughput while maintaining low tail latencies.</p>
                <p>In high-concurrency production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying cgroups v2 resource accounting, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for pytorch & triton jit kernel compilation.</li><li><strong>Hardware-Software Interface:</strong> Exploiting NUMA topology, PCIe Gen 5 interconnects, and hardware acceleration coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput}_{\text{Triton}} \approx \text{Throughput}_{\text{HandWrittenCUDA}} \quad (\text{High Developer Velocity})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for PyTorch & Triton JIT Kernel Compilation</h3>
                <p>Real-world datacenter and cloud deployments demand deep integration with end-to-end enterprise configuration management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging (journald, Prometheus), security enforcement (AppArmor, UFW), and fleet-wide diagnostic observability under strict SLA mandates.</p>
                <p>From automated chip design verification to planetary-scale AI training fabrics, operationalizing AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable package signatures at Level 4.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput}_{\text{Triton}} \approx \text{Throughput}_{\text{HandWrittenCUDA}} \quad (\text{High Developer Velocity})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive NVIDIA NCCL Multi-GPU Ring-AllReduce & vLLM Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count (NVIDIA H100/A100)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l4_c1_val">8GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l4_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('ubuntuaimachinelearning_l4_c1_val').innerText = this.value + 'GPUs'; updateLab_ubuntuaimachinelearning_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameter Size (Billions)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l4_c2_val">70B params</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l4_c2" min="7" max="70" step="7" value="70" oninput="document.getElementById('ubuntuaimachinelearning_l4_c2_val').innerText = this.value + 'B params'; updateLab_ubuntuaimachinelearning_4();">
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
                <div class="ro-label">Inter-GPU Ring Bandwidth (GB/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Local Inference Throughput (Tokens/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l4_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l4_q1">
            <div class="quiz-q-text">In AI and Machine Learning (Tier 4: PyTorch & Triton JIT Kernel Compilation), which statement accurately defines the operational role and governing architectural invariant of openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q1', 0)">A) It executes machine learning pipelines exclusively on emulated CPU software interpreters without GPU tensor acceleration.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q1', 1)">B) It prohibits CUDA or ROCm kernel driver execution on Ubuntu LTS production server installations.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q1', 2)">C) It integrates low-level Linux hardware acceleration with modern toolchains and automated workflows to reliably support openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q1', 3)">D) It restricts developer environments to static non-upgradable chroot jails lacking network and compiler toolchain access.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l4_q2">
            <div class="quiz-q-text">Regarding PyTorch & Triton JIT Kernel Compilation (Tier 4), how does the system evaluate or enforce the quantitative principle represented by $\text{Throughput}_{\text{Triton}} \approx \text{Throughput}_{\text{HandWrittenCUDA}} \quad (\text{High Developer Velocity})$ in the context of openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q2', 0)">A) The system fixes all parameters in $\text{Throughput}_{\text{Triton}} \approx \text{Throughput}_{\text{HandWrittenCUDA}} \quad (\text{High Developer Velocity})$ to arbitrary hard-coded constants, disabling dynamic adaptation under changing workloads.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q2', 1)">B) The formula represents a deprecated sysctl setting that is ignored by modern Ubuntu kernels and userland managers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q2', 2)">C) The kernel or service manager evaluates $\text{Throughput}_{\text{Triton}} \approx \text{Throughput}_{\text{HandWrittenCUDA}} \quad (\text{High Developer Velocity})$ to dynamically schedule resources, calculate throughput boundaries, and maintain real-time responsiveness during openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q2', 3)">D) The computation is deferred to remote NTP time servers, introducing indeterminate network delays into local CPU scheduling.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l4_q3">
            <div class="quiz-q-text">When deploying or operating PyTorch & Triton JIT Kernel Compilation in high-reliability semiconductor engineering or Chip Foundry Services cluster environments, what is the critical operational best practice for openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q3', 0)">A) Engineers should disable UFW and AppArmor on all production cluster nodes to avoid configuring network security rules.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q3', 1)">B) Systems engineers must enforce automated declarative configuration, enable comprehensive health telemetry (journald, Prometheus), and test snapshot restoration to guarantee uninterrupted operation for openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q3', 2)">C) Operators should run unpinned package upgrades directly on live production foundry clusters without pre-testing in staging environments.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l4_q3', 3)">D) Administrators should disable system logging (/var/log) and journald persistence to minimize SSD write cycles on server nodes.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: AI and Machine Learning Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in pytorch & triton jit kernel compilation and verified Ubuntu systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsubuntuai4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: LOCAL LLM DEPLOYMENT (OLLAMA, VLLM & TGI) (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Local LLM Deployment (Ollama, vLLM & TGI) (Tier 5)</div>
            <div class="level-subtitle">High-throughput serving, continuous batching, PagedAttention, and INT4/FP8 quantization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Architectural Foundations of Local LLM Deployment (Ollama, vLLM & TGI)</h3>
                <p>At Academic Level 5, AI and Machine Learning establishes the foundational system architecture, kernel mechanisms, and computational principles governing local llm deployment (ollama, vllm & tgi). Within modern Ubuntu Linux systems, high-density server clusters, and AI accelerator fabrics, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous POSIX separation of privileges across all user and daemon processes.</p>
                <p>Engineering robust AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment requires analyzing how Linux kernel primitives, systemd service graphs, VFS storage layers, and network namespaces interface under severe concurrent load. Without principled design at this layer, operating systems suffer from priority inversions, memory fragmentation, unhandled race conditions, or catastrophic system lockouts.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural formulations governing local llm deployment (ollama, vllm & tgi) and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ServingThroughput} = \frac{\text{Tokens}_{\text{generated}}}{\text{Latency} \times \text{BatchSize}} \quad (\text{PagedAttention})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Local LLM Deployment (Ollama, vLLM & TGI)</h3>
                <p>Delving into concrete kernel, userspace, and framework implementation, local llm deployment (ollama, vllm & tgi) relies on optimized data structures, atomic memory primitives, lockless queues, and hardware-accelerated drivers. Systems engineers evaluate cache residency, TLB hit rates, and asynchronous I/O scheduling (epoll/io_uring) to maximize throughput while maintaining low tail latencies.</p>
                <p>In high-concurrency production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying cgroups v2 resource accounting, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for local llm deployment (ollama, vllm & tgi).</li><li><strong>Hardware-Software Interface:</strong> Exploiting NUMA topology, PCIe Gen 5 interconnects, and hardware acceleration coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ServingThroughput} = \frac{\text{Tokens}_{\text{generated}}}{\text{Latency} \times \text{BatchSize}} \quad (\text{PagedAttention})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Local LLM Deployment (Ollama, vLLM & TGI)</h3>
                <p>Real-world datacenter and cloud deployments demand deep integration with end-to-end enterprise configuration management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging (journald, Prometheus), security enforcement (AppArmor, UFW), and fleet-wide diagnostic observability under strict SLA mandates.</p>
                <p>From automated chip design verification to planetary-scale AI training fabrics, operationalizing AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable package signatures at Level 5.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ServingThroughput} = \frac{\text{Tokens}_{\text{generated}}}{\text{Latency} \times \text{BatchSize}} \quad (\text{PagedAttention})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive NVIDIA NCCL Multi-GPU Ring-AllReduce & vLLM Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count (NVIDIA H100/A100)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l5_c1_val">8GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l5_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('ubuntuaimachinelearning_l5_c1_val').innerText = this.value + 'GPUs'; updateLab_ubuntuaimachinelearning_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameter Size (Billions)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l5_c2_val">70B params</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l5_c2" min="7" max="70" step="7" value="70" oninput="document.getElementById('ubuntuaimachinelearning_l5_c2_val').innerText = this.value + 'B params'; updateLab_ubuntuaimachinelearning_5();">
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
                <div class="ro-label">Inter-GPU Ring Bandwidth (GB/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Local Inference Throughput (Tokens/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l5_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l5_q1">
            <div class="quiz-q-text">In AI and Machine Learning (Tier 5: Local LLM Deployment (Ollama, vLLM & TGI)), which statement accurately defines the operational role and governing architectural invariant of high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q1', 0)">A) It restricts developer environments to static non-upgradable chroot jails lacking network and compiler toolchain access.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q1', 1)">B) It prohibits CUDA or ROCm kernel driver execution on Ubuntu LTS production server installations.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q1', 2)">C) It executes machine learning pipelines exclusively on emulated CPU software interpreters without GPU tensor acceleration.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q1', 3)">D) It integrates low-level Linux hardware acceleration with modern toolchains and automated workflows to reliably support high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l5_q2">
            <div class="quiz-q-text">Regarding Local LLM Deployment (Ollama, vLLM & TGI) (Tier 5), how does the system evaluate or enforce the quantitative principle represented by $\text{ServingThroughput} = \frac{\text{Tokens}_{\text{generated}}}{\text{Latency} \times \text{BatchSize}} \quad (\text{PagedAttention})$ in the context of high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q2', 0)">A) The formula represents a deprecated sysctl setting that is ignored by modern Ubuntu kernels and userland managers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q2', 1)">B) The kernel or service manager evaluates $\text{ServingThroughput} = \frac{\text{Tokens}_{\text{generated}}}{\text{Latency} \times \text{BatchSize}} \quad (\text{PagedAttention})$ to dynamically schedule resources, calculate throughput boundaries, and maintain real-time responsiveness during high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q2', 2)">C) The system fixes all parameters in $\text{ServingThroughput} = \frac{\text{Tokens}_{\text{generated}}}{\text{Latency} \times \text{BatchSize}} \quad (\text{PagedAttention})$ to arbitrary hard-coded constants, disabling dynamic adaptation under changing workloads.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q2', 3)">D) The computation is deferred to remote NTP time servers, introducing indeterminate network delays into local CPU scheduling.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l5_q3">
            <div class="quiz-q-text">When deploying or operating Local LLM Deployment (Ollama, vLLM & TGI) in high-reliability semiconductor engineering or Chip Foundry Services cluster environments, what is the critical operational best practice for high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q3', 0)">A) Engineers should disable UFW and AppArmor on all production cluster nodes to avoid configuring network security rules.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q3', 1)">B) Systems engineers must enforce automated declarative configuration, enable comprehensive health telemetry (journald, Prometheus), and test snapshot restoration to guarantee uninterrupted operation for high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q3', 2)">C) Operators should run unpinned package upgrades directly on live production foundry clusters without pre-testing in staging environments.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l5_q3', 3)">D) Administrators should disable system logging (/var/log) and journald persistence to minimize SSD write cycles on server nodes.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: AI and Machine Learning Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in local llm deployment (ollama, vllm & tgi) and verified Ubuntu systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsubuntuai5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AMD ROCM OPEN ECOSYSTEM ON UBUNTU (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">AMD ROCm Open Ecosystem on Ubuntu (Tier 6)</div>
            <div class="level-subtitle">HIP compiler, rocBLAS, MIOpen, and running PyTorch on AMD Instinct accelerators.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Architectural Foundations of AMD ROCm Open Ecosystem on Ubuntu</h3>
                <p>At Academic Level 6, AI and Machine Learning establishes the foundational system architecture, kernel mechanisms, and computational principles governing amd rocm open ecosystem on ubuntu. Within modern Ubuntu Linux systems, high-density server clusters, and AI accelerator fabrics, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous POSIX separation of privileges across all user and daemon processes.</p>
                <p>Engineering robust AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment requires analyzing how Linux kernel primitives, systemd service graphs, VFS storage layers, and network namespaces interface under severe concurrent load. Without principled design at this layer, operating systems suffer from priority inversions, memory fragmentation, unhandled race conditions, or catastrophic system lockouts.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural formulations governing amd rocm open ecosystem on ubuntu and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HIP}: \text{Source}_{\text{CUDA}} \xrightarrow{\text{hipify}} \text{Source}_{\text{ROCm}} \to \text{Compiles on AMD Instinct}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of AMD ROCm Open Ecosystem on Ubuntu</h3>
                <p>Delving into concrete kernel, userspace, and framework implementation, amd rocm open ecosystem on ubuntu relies on optimized data structures, atomic memory primitives, lockless queues, and hardware-accelerated drivers. Systems engineers evaluate cache residency, TLB hit rates, and asynchronous I/O scheduling (epoll/io_uring) to maximize throughput while maintaining low tail latencies.</p>
                <p>In high-concurrency production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying cgroups v2 resource accounting, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for amd rocm open ecosystem on ubuntu.</li><li><strong>Hardware-Software Interface:</strong> Exploiting NUMA topology, PCIe Gen 5 interconnects, and hardware acceleration coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HIP}: \text{Source}_{\text{CUDA}} \xrightarrow{\text{hipify}} \text{Source}_{\text{ROCm}} \to \text{Compiles on AMD Instinct}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for AMD ROCm Open Ecosystem on Ubuntu</h3>
                <p>Real-world datacenter and cloud deployments demand deep integration with end-to-end enterprise configuration management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging (journald, Prometheus), security enforcement (AppArmor, UFW), and fleet-wide diagnostic observability under strict SLA mandates.</p>
                <p>From automated chip design verification to planetary-scale AI training fabrics, operationalizing AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable package signatures at Level 6.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HIP}: \text{Source}_{\text{CUDA}} \xrightarrow{\text{hipify}} \text{Source}_{\text{ROCm}} \to \text{Compiles on AMD Instinct}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive NVIDIA NCCL Multi-GPU Ring-AllReduce & vLLM Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count (NVIDIA H100/A100)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l6_c1_val">8GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l6_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('ubuntuaimachinelearning_l6_c1_val').innerText = this.value + 'GPUs'; updateLab_ubuntuaimachinelearning_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameter Size (Billions)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l6_c2_val">70B params</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l6_c2" min="7" max="70" step="7" value="70" oninput="document.getElementById('ubuntuaimachinelearning_l6_c2_val').innerText = this.value + 'B params'; updateLab_ubuntuaimachinelearning_6();">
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
                <div class="ro-label">Inter-GPU Ring Bandwidth (GB/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Local Inference Throughput (Tokens/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l6_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l6_q1">
            <div class="quiz-q-text">In AI and Machine Learning (Tier 6: AMD ROCm Open Ecosystem on Ubuntu), which statement accurately defines the operational role and governing architectural invariant of hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q1', 0)">A) It integrates low-level Linux hardware acceleration with modern toolchains and automated workflows to reliably support hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q1', 1)">B) It prohibits CUDA or ROCm kernel driver execution on Ubuntu LTS production server installations.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q1', 2)">C) It executes machine learning pipelines exclusively on emulated CPU software interpreters without GPU tensor acceleration.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q1', 3)">D) It restricts developer environments to static non-upgradable chroot jails lacking network and compiler toolchain access.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l6_q2">
            <div class="quiz-q-text">Regarding AMD ROCm Open Ecosystem on Ubuntu (Tier 6), how does the system evaluate or enforce the quantitative principle represented by $\text{HIP}: \text{Source}_{\text{CUDA}} \xrightarrow{\text{hipify}} \text{Source}_{\text{ROCm}} \to \text{Compiles on AMD Instinct}$ in the context of hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q2', 0)">A) The kernel or service manager evaluates $\text{HIP}: \text{Source}_{\text{CUDA}} \xrightarrow{\text{hipify}} \text{Source}_{\text{ROCm}} \to \text{Compiles on AMD Instinct}$ to dynamically schedule resources, calculate throughput boundaries, and maintain real-time responsiveness during hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q2', 1)">B) The formula represents a deprecated sysctl setting that is ignored by modern Ubuntu kernels and userland managers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q2', 2)">C) The system fixes all parameters in $\text{HIP}: \text{Source}_{\text{CUDA}} \xrightarrow{\text{hipify}} \text{Source}_{\text{ROCm}} \to \text{Compiles on AMD Instinct}$ to arbitrary hard-coded constants, disabling dynamic adaptation under changing workloads.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q2', 3)">D) The computation is deferred to remote NTP time servers, introducing indeterminate network delays into local CPU scheduling.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l6_q3">
            <div class="quiz-q-text">When deploying or operating AMD ROCm Open Ecosystem on Ubuntu in high-reliability semiconductor engineering or Chip Foundry Services cluster environments, what is the critical operational best practice for hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q3', 0)">A) Operators should run unpinned package upgrades directly on live production foundry clusters without pre-testing in staging environments.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q3', 1)">B) Engineers should disable UFW and AppArmor on all production cluster nodes to avoid configuring network security rules.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q3', 2)">C) Systems engineers must enforce automated declarative configuration, enable comprehensive health telemetry (journald, Prometheus), and test snapshot restoration to guarantee uninterrupted operation for hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l6_q3', 3)">D) Administrators should disable system logging (/var/log) and journald persistence to minimize SSD write cycles on server nodes.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: AI and Machine Learning Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in amd rocm open ecosystem on ubuntu and verified Ubuntu systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsubuntuai6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: VECTOR DATABASES ON UBUNTU (MILVUS, QDRANT) (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Vector Databases on Ubuntu (Milvus, Qdrant) (Tier 7)</div>
            <div class="level-subtitle">HNSW graph indexing, IVF-PQ quantization, SIMD AVX-512 acceleration, and RAG pipelines.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Architectural Foundations of Vector Databases on Ubuntu (Milvus, Qdrant)</h3>
                <p>At Academic Level 7, AI and Machine Learning establishes the foundational system architecture, kernel mechanisms, and computational principles governing vector databases on ubuntu (milvus, qdrant). Within modern Ubuntu Linux systems, high-density server clusters, and AI accelerator fabrics, mastering this subsystem ensures deterministic latency, bounded memory overhead, and rigorous POSIX separation of privileges across all user and daemon processes.</p>
                <p>Engineering robust AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment requires analyzing how Linux kernel primitives, systemd service graphs, VFS storage layers, and network namespaces interface under severe concurrent load. Without principled design at this layer, operating systems suffer from priority inversions, memory fragmentation, unhandled race conditions, or catastrophic system lockouts.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental architectural formulations governing vector databases on ubuntu (milvus, qdrant) and its system-level integrity criteria.</li><li><strong>Theoretical & Physical Bounds:</strong> Quantitative throughput limits, memory safety guarantees, and hardware abstraction boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{vector\_search}} = \mathcal{O}(\log N) \quad \text{via Hierarchical Navigable Small World graphs}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Vector Databases on Ubuntu (Milvus, Qdrant)</h3>
                <p>Delving into concrete kernel, userspace, and framework implementation, vector databases on ubuntu (milvus, qdrant) relies on optimized data structures, atomic memory primitives, lockless queues, and hardware-accelerated drivers. Systems engineers evaluate cache residency, TLB hit rates, and asynchronous I/O scheduling (epoll/io_uring) to maximize throughput while maintaining low tail latencies.</p>
                <p>In high-concurrency production deployments, scaling multi-core CPU and GPU pipelines while handling asynchronous interrupts, I/O dispatch, and memory pressure demands robust kernel algorithms. Applying cgroups v2 resource accounting, copy-on-write mappings, and hardware memory barrier primitives eliminates deadlocks and ensures real-time responsiveness.</p>
                <ul>
                    <li><strong>Subsystem Performance:</strong> Quantitative analysis of latency, IPC throughput, and memory bandwidth for vector databases on ubuntu (milvus, qdrant).</li><li><strong>Hardware-Software Interface:</strong> Exploiting NUMA topology, PCIe Gen 5 interconnects, and hardware acceleration coprocessors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{vector\_search}} = \mathcal{O}(\log N) \quad \text{via Hierarchical Navigable Small World graphs}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Enterprise Deployment & Scalability for Vector Databases on Ubuntu (Milvus, Qdrant)</h3>
                <p>Real-world datacenter and cloud deployments demand deep integration with end-to-end enterprise configuration management, automated CI/CD pipelines, and mission-critical engineering workflows. This module analyzes telemetry logging (journald, Prometheus), security enforcement (AppArmor, UFW), and fleet-wide diagnostic observability under strict SLA mandates.</p>
                <p>From automated chip design verification to planetary-scale AI training fabrics, operationalizing AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment guarantees 99.999% availability, zero-trust cryptographic validation, and instantaneous recovery under catastrophic hardware or process faults.</p>
                <ul>
                    <li><strong>Enterprise Reliability:</strong> Enforcing strict privilege boundaries, auditable telemetry, and verifiable package signatures at Level 7.</li><li><strong>Production Best Practices:</strong> Disaster recovery snapshots, zero-downtime updates, and automated incident triage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{vector\_search}} = \mathcal{O}(\log N) \quad \text{via Hierarchical Navigable Small World graphs}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive NVIDIA NCCL Multi-GPU Ring-AllReduce & vLLM Simulator</div>
            <div class="lab-subtitle">Adjust system parameters to evaluate kernel throughput, memory utilization, and latency characteristics under varying AI operating system, NVIDIA CUDA, PyTorch, NCCL distributed training, and local LLM deployment workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count (NVIDIA H100/A100)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l7_c1_val">8GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l7_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('ubuntuaimachinelearning_l7_c1_val').innerText = this.value + 'GPUs'; updateLab_ubuntuaimachinelearning_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameter Size (Billions)</span><span class="ctrl-val" id="ubuntuaimachinelearning_l7_c2_val">70B params</span></div>
                    <input type="range" class="ctrl-slider" id="ubuntuaimachinelearning_l7_c2" min="7" max="70" step="7" value="70" oninput="document.getElementById('ubuntuaimachinelearning_l7_c2_val').innerText = this.value + 'B params'; updateLab_ubuntuaimachinelearning_7();">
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
                <div class="ro-label">Inter-GPU Ring Bandwidth (GB/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Local Inference Throughput (Tokens/s)</div>
                <div class="ro-val" id="ubuntuaimachinelearning_l7_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l7_q1">
            <div class="quiz-q-text">In AI and Machine Learning (Tier 7: Vector Databases on Ubuntu (Milvus, Qdrant)), which statement accurately defines the operational role and governing architectural invariant of hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q1', 0)">A) It executes machine learning pipelines exclusively on emulated CPU software interpreters without GPU tensor acceleration.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q1', 1)">B) It prohibits CUDA or ROCm kernel driver execution on Ubuntu LTS production server installations.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q1', 2)">C) It integrates low-level Linux hardware acceleration with modern toolchains and automated workflows to reliably support hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q1', 3)">D) It restricts developer environments to static non-upgradable chroot jails lacking network and compiler toolchain access.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l7_q2">
            <div class="quiz-q-text">Regarding Vector Databases on Ubuntu (Milvus, Qdrant) (Tier 7), how does the system evaluate or enforce the quantitative principle represented by $T_{\text{vector\_search}} = \mathcal{O}(\log N) \quad \text{via Hierarchical Navigable Small World graphs}$ in the context of hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q2', 0)">A) The kernel or service manager evaluates $T_{\text{vector\_search}} = \mathcal{O}(\log N) \quad \text{via Hierarchical Navigable Small World graphs}$ to dynamically schedule resources, calculate throughput boundaries, and maintain real-time responsiveness during hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q2', 1)">B) The formula represents a deprecated sysctl setting that is ignored by modern Ubuntu kernels and userland managers.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q2', 2)">C) The system fixes all parameters in $T_{\text{vector\_search}} = \mathcal{O}(\log N) \quad \text{via Hierarchical Navigable Small World graphs}$ to arbitrary hard-coded constants, disabling dynamic adaptation under changing workloads.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q2', 3)">D) The computation is deferred to remote NTP time servers, introducing indeterminate network delays into local CPU scheduling.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-ubuntuaimachinelearning_l7_q3">
            <div class="quiz-q-text">When deploying or operating Vector Databases on Ubuntu (Milvus, Qdrant) in high-reliability semiconductor engineering or Chip Foundry Services cluster environments, what is the critical operational best practice for hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q3', 0)">A) Operators should run unpinned package upgrades directly on live production foundry clusters without pre-testing in staging environments.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q3', 1)">B) Engineers should disable UFW and AppArmor on all production cluster nodes to avoid configuring network security rules.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q3', 2)">C) Systems engineers must enforce automated declarative configuration, enable comprehensive health telemetry (journald, Prometheus), and test snapshot restoration to guarantee uninterrupted operation for hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines.</button>                <button class="quiz-option" onclick="checkQuiz('ubuntuaimachinelearning_l7_q3', 3)">D) Administrators should disable system logging (/var/log) and journald persistence to minimize SSD write cycles on server nodes.</button>
            </div>
            <div class="quiz-explanation" id="exp-ubuntuaimachinelearning_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: AI and Machine Learning Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in vector databases on ubuntu (milvus, qdrant) and verified Ubuntu systems engineering simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsubuntuai7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Linux GPU Acceleration & Distributed AI Systems</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-UBUNTUAI-L1-00000000-VERIFIED</div>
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
    "ubuntuaimachinelearning_l1_q1": {
        "correct": 3,
        "exp": "In The Linux AI Software Stack Hierarchy, Ubuntu pairs native GPU acceleration (CUDA, ROCm) with high-performance compilers and runtimes to accelerate hardware \u2192 nvidia kernel driver \u2192 cuda toolkit \u2192 cudnn/tensorrt \u2192 pytorch \u2192 ai application."
    },
    "ubuntuaimachinelearning_l1_q2": {
        "correct": 2,
        "exp": "In AI and Machine Learning, $\\text{AIStack} = \\text{Application} \\circ \\text{PyTorch} \\circ \\text{CUDA Runtime} \\circ \\text{NVIDIA Driver} \\circ \\text{GPU Hardware}$ mathematically models the resource dynamics and physical limits governing hardware \u2192 nvidia kernel driver \u2192 cuda toolkit \u2192 cudnn/tensorrt \u2192 pytorch \u2192 ai application, ensuring optimal CPU, memory, or network utilization."
    },
    "ubuntuaimachinelearning_l1_q3": {
        "correct": 0,
        "exp": "Enterprise semiconductor and foundry cluster operations require declarative infrastructure, strict security auditing, and validated disaster recovery procedures when managing hardware \u2192 nvidia kernel driver \u2192 cuda toolkit \u2192 cudnn/tensorrt \u2192 pytorch \u2192 ai application."
    },
    "ubuntuaimachinelearning_l2_q1": {
        "correct": 1,
        "exp": "In NVIDIA Container Toolkit (nvidia-docker), Ubuntu pairs native GPU acceleration (CUDA, ROCm) with high-performance compilers and runtimes to accelerate libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers."
    },
    "ubuntuaimachinelearning_l2_q2": {
        "correct": 1,
        "exp": "In AI and Machine Learning, $\\text{ContainerRun}: \\text{docker run --gpus all} \\implies \\text{Mounts GPU Device Nodes and Driver Libraries}$ mathematically models the resource dynamics and physical limits governing libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers, ensuring optimal CPU, memory, or network utilization."
    },
    "ubuntuaimachinelearning_l2_q3": {
        "correct": 3,
        "exp": "Enterprise semiconductor and foundry cluster operations require declarative infrastructure, strict security auditing, and validated disaster recovery procedures when managing libnvidia-container, exposing physical gpu devices and cuda libraries seamlessly into containers."
    },
    "ubuntuaimachinelearning_l3_q1": {
        "correct": 2,
        "exp": "In NVIDIA Collective Communications Library (NCCL), Ubuntu pairs native GPU acceleration (CUDA, ROCm) with high-performance compilers and runtimes to accelerate ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization."
    },
    "ubuntuaimachinelearning_l3_q2": {
        "correct": 2,
        "exp": "In AI and Machine Learning, $T_{\\text{AllReduce}} = 2 \\times \\frac{N-1}{N} \\times \\frac{M}{B_{\\text{bus}}} \\quad (M \\text{ bytes on } N \\text{ GPUs})$ mathematically models the resource dynamics and physical limits governing ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization, ensuring optimal CPU, memory, or network utilization."
    },
    "ubuntuaimachinelearning_l3_q3": {
        "correct": 2,
        "exp": "Enterprise semiconductor and foundry cluster operations require declarative infrastructure, strict security auditing, and validated disaster recovery procedures when managing ring-allreduce, tree-allreduce, nvlink, and infiniband rdma multi-node tensor synchronization."
    },
    "ubuntuaimachinelearning_l4_q1": {
        "correct": 2,
        "exp": "In PyTorch & Triton JIT Kernel Compilation, Ubuntu pairs native GPU acceleration (CUDA, ROCm) with high-performance compilers and runtimes to accelerate openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu."
    },
    "ubuntuaimachinelearning_l4_q2": {
        "correct": 2,
        "exp": "In AI and Machine Learning, $\\text{Throughput}_{\\text{Triton}} \\approx \\text{Throughput}_{\\text{HandWrittenCUDA}} \\quad (\\text{High Developer Velocity})$ mathematically models the resource dynamics and physical limits governing openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu, ensuring optimal CPU, memory, or network utilization."
    },
    "ubuntuaimachinelearning_l4_q3": {
        "correct": 1,
        "exp": "Enterprise semiconductor and foundry cluster operations require declarative infrastructure, strict security auditing, and validated disaster recovery procedures when managing openai triton compiler targeting custom fused attention gpu kernels natively on ubuntu."
    },
    "ubuntuaimachinelearning_l5_q1": {
        "correct": 3,
        "exp": "In Local LLM Deployment (Ollama, vLLM & TGI), Ubuntu pairs native GPU acceleration (CUDA, ROCm) with high-performance compilers and runtimes to accelerate high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization."
    },
    "ubuntuaimachinelearning_l5_q2": {
        "correct": 1,
        "exp": "In AI and Machine Learning, $\\text{ServingThroughput} = \\frac{\\text{Tokens}_{\\text{generated}}}{\\text{Latency} \\times \\text{BatchSize}} \\quad (\\text{PagedAttention})$ mathematically models the resource dynamics and physical limits governing high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization, ensuring optimal CPU, memory, or network utilization."
    },
    "ubuntuaimachinelearning_l5_q3": {
        "correct": 1,
        "exp": "Enterprise semiconductor and foundry cluster operations require declarative infrastructure, strict security auditing, and validated disaster recovery procedures when managing high-throughput serving, continuous batching, pagedattention, and int4/fp8 quantization."
    },
    "ubuntuaimachinelearning_l6_q1": {
        "correct": 0,
        "exp": "In AMD ROCm Open Ecosystem on Ubuntu, Ubuntu pairs native GPU acceleration (CUDA, ROCm) with high-performance compilers and runtimes to accelerate hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators."
    },
    "ubuntuaimachinelearning_l6_q2": {
        "correct": 0,
        "exp": "In AI and Machine Learning, $\\text{HIP}: \\text{Source}_{\\text{CUDA}} \\xrightarrow{\\text{hipify}} \\text{Source}_{\\text{ROCm}} \\to \\text{Compiles on AMD Instinct}$ mathematically models the resource dynamics and physical limits governing hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators, ensuring optimal CPU, memory, or network utilization."
    },
    "ubuntuaimachinelearning_l6_q3": {
        "correct": 2,
        "exp": "Enterprise semiconductor and foundry cluster operations require declarative infrastructure, strict security auditing, and validated disaster recovery procedures when managing hip compiler, rocblas, miopen, and running pytorch on amd instinct accelerators."
    },
    "ubuntuaimachinelearning_l7_q1": {
        "correct": 2,
        "exp": "In Vector Databases on Ubuntu (Milvus, Qdrant), Ubuntu pairs native GPU acceleration (CUDA, ROCm) with high-performance compilers and runtimes to accelerate hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines."
    },
    "ubuntuaimachinelearning_l7_q2": {
        "correct": 0,
        "exp": "In AI and Machine Learning, $T_{\\text{vector\\_search}} = \\mathcal{O}(\\log N) \\quad \\text{via Hierarchical Navigable Small World graphs}$ mathematically models the resource dynamics and physical limits governing hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines, ensuring optimal CPU, memory, or network utilization."
    },
    "ubuntuaimachinelearning_l7_q3": {
        "correct": 2,
        "exp": "Enterprise semiconductor and foundry cluster operations require declarative infrastructure, strict security auditing, and validated disaster recovery procedures when managing hnsw graph indexing, ivf-pq quantization, simd avx-512 acceleration, and rag pipelines."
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
        "title": "AI and Machine Learning Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the linux ai software stack hierarchy and verified Ubuntu systems engineering simulation performance."
    },
    "2": {
        "title": "AI and Machine Learning Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in nvidia container toolkit (nvidia-docker) and verified Ubuntu systems engineering simulation performance."
    },
    "3": {
        "title": "AI and Machine Learning Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in nvidia collective communications library (nccl) and verified Ubuntu systems engineering simulation performance."
    },
    "4": {
        "title": "AI and Machine Learning Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in pytorch & triton jit kernel compilation and verified Ubuntu systems engineering simulation performance."
    },
    "5": {
        "title": "AI and Machine Learning Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in local llm deployment (ollama, vllm & tgi) and verified Ubuntu systems engineering simulation performance."
    },
    "6": {
        "title": "AI and Machine Learning Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in amd rocm open ecosystem on ubuntu and verified Ubuntu systems engineering simulation performance."
    },
    "7": {
        "title": "AI and Machine Learning Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in vector databases on ubuntu (milvus, qdrant) and verified Ubuntu systems engineering simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsubuntuai' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-UBUNTUAI-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_ubuntuaimachinelearning_1() {

                var v1 = parseFloat(document.getElementById('ubuntuaimachinelearning_l1_c1').value);
                var v2 = parseFloat(document.getElementById('ubuntuaimachinelearning_l1_c2').value);
                var score = ((v1 * 0.91) + (v2 * 10.8) * (1 * 0.94)).toFixed(1);
                document.getElementById('ubuntuaimachinelearning_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('ubuntuaimachinelearning_l1_r2').innerText = score > 105 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_ubuntuaimachinelearning_2() {

                var v1 = parseFloat(document.getElementById('ubuntuaimachinelearning_l2_c1').value);
                var v2 = parseFloat(document.getElementById('ubuntuaimachinelearning_l2_c2').value);
                var score = ((v1 * 0.91) + (v2 * 10.8) * (2 * 0.94)).toFixed(1);
                document.getElementById('ubuntuaimachinelearning_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('ubuntuaimachinelearning_l2_r2').innerText = score > 105 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_ubuntuaimachinelearning_3() {

                var v1 = parseFloat(document.getElementById('ubuntuaimachinelearning_l3_c1').value);
                var v2 = parseFloat(document.getElementById('ubuntuaimachinelearning_l3_c2').value);
                var score = ((v1 * 0.91) + (v2 * 10.8) * (3 * 0.94)).toFixed(1);
                document.getElementById('ubuntuaimachinelearning_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('ubuntuaimachinelearning_l3_r2').innerText = score > 105 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_ubuntuaimachinelearning_4() {

                var v1 = parseFloat(document.getElementById('ubuntuaimachinelearning_l4_c1').value);
                var v2 = parseFloat(document.getElementById('ubuntuaimachinelearning_l4_c2').value);
                var score = ((v1 * 0.91) + (v2 * 10.8) * (4 * 0.94)).toFixed(1);
                document.getElementById('ubuntuaimachinelearning_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('ubuntuaimachinelearning_l4_r2').innerText = score > 105 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_ubuntuaimachinelearning_5() {

                var v1 = parseFloat(document.getElementById('ubuntuaimachinelearning_l5_c1').value);
                var v2 = parseFloat(document.getElementById('ubuntuaimachinelearning_l5_c2').value);
                var score = ((v1 * 0.91) + (v2 * 10.8) * (5 * 0.94)).toFixed(1);
                document.getElementById('ubuntuaimachinelearning_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('ubuntuaimachinelearning_l5_r2').innerText = score > 105 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_ubuntuaimachinelearning_6() {

                var v1 = parseFloat(document.getElementById('ubuntuaimachinelearning_l6_c1').value);
                var v2 = parseFloat(document.getElementById('ubuntuaimachinelearning_l6_c2').value);
                var score = ((v1 * 0.91) + (v2 * 10.8) * (6 * 0.94)).toFixed(1);
                document.getElementById('ubuntuaimachinelearning_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('ubuntuaimachinelearning_l6_r2').innerText = score > 105 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_ubuntuaimachinelearning_7() {

                var v1 = parseFloat(document.getElementById('ubuntuaimachinelearning_l7_c1').value);
                var v2 = parseFloat(document.getElementById('ubuntuaimachinelearning_l7_c2').value);
                var score = ((v1 * 0.91) + (v2 * 10.8) * (7 * 0.94)).toFixed(1);
                document.getElementById('ubuntuaimachinelearning_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('ubuntuaimachinelearning_l7_r2').innerText = score > 105 ? 'High Performance / Verified Stable' : 'Standard Operational Baseline';
            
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
    updateLab_ubuntuaimachinelearning_1();
    updateLab_ubuntuaimachinelearning_2();
    updateLab_ubuntuaimachinelearning_3();
    updateLab_ubuntuaimachinelearning_4();
    updateLab_ubuntuaimachinelearning_5();
    updateLab_ubuntuaimachinelearning_6();
    updateLab_ubuntuaimachinelearning_7();
    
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
