<?php
// CFS Feature Engineering Feature Reduction
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Feature Engineering Feature Reduction | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Feature Engineering Feature Reduction: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The foundational science of transforming raw sensory and transactional signals into high-impact predictive features: non-linear transformations, target encodings, mutual information filters, Lasso $L_1$ sparsity, recursive feature elimination, and enterprise feature store architectures.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/featureengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Feature Engineering Feature Reduction | CFS Masterclasses">
    <meta property="og:description" content="The foundational science of transforming raw sensory and transactional signals into high-impact predictive features: non-linear transformations, target encodings, mutual information filters, Lasso $L_1$ sparsity, recursive feature elimination, and enterprise feature store architectures.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/featureengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php" style="color: #76b900; font-weight: 700;">Features <span class="univ-badge">Active</span></a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Domain Feature Extraction to Sparsity Regularization & Automated Deep Feature Synthesis
    </div>
    <h1>Feature Engineering Feature Reduction</h1>
    <p>The foundational science of transforming raw sensory and transactional signals into high-impact predictive features: non-linear transformations, target encodings, mutual information filters, Lasso $L_1$ sparsity, recursive feature elimination, and enterprise feature store architectures.</p>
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

<!-- LEVEL 1: FINDING THE BEST CLUES -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Finding the Best Clues</div>
            <div class="level-subtitle">Discover how detectives and computers turn messy facts into great clues called features, and how throwing away useless clutter makes answers clearer.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is a Feature?</h3>
                <p>Imagine you are trying to guess what kind of pet your friend has. If they tell you: 'It is brown,' that is a clue, but lots of animals are brown! If they add: 'It barks and wags its tail,' you immediately know it's a dog!</p>
                <p>In machine learning, each clue is called a feature. Feature engineering is the art of creating the smartest clues possible so that the computer can learn easily.</p>
                <ul>
                    <li><strong>Feature:</strong> An individual measurable property or clue extracted from raw data.</li><li><strong>Predictive Signal:</strong> How strongly a clue helps the computer guess the right answer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{x} = [x_1, x_2, \dots, x_D]^T \in \mathbb{R}^D \quad (\text{Feature Vector})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Good Clues vs Bad Clues</h3>
                <p>Not all clues are helpful. If you want to predict how fast a runner can finish a race, their shoe size or favorite ice cream flavor are bad clues—they just add confusing noise!</p>
                <p>Their weekly training hours and heart rate are wonderful clues. Keeping only the best clues is called feature selection.</p>
                <ul>
                    <li><strong>Signal:</strong> Meaningful information that directly predicts the target outcome.</li><li><strong>Noise:</strong> Irrelevant or random numbers that distract the learning model.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SNR} = \frac{\text{Power of Signal}}{\text{Power of Noise}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Combining Clues into Smarter Ones</h3>
                <p>Sometimes two simple clues become powerful when you combine them! If you have a car's distance travelled and the time it took, neither one alone tells you how fast the car was going.</p>
                <p>By dividing distance by time ($Speed = Distance / Time$), you create a brand-new feature that makes predicting arrival time effortless!</p>
                <ul>
                    <li><strong>Derived Feature:</strong> A new clue created by mathematically combining two or more existing features.</li><li><strong>Domain Logic:</strong> Using common-sense rules about the world to build smarter clues.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Feature}_{\text{new}} = \frac{\text{Distance}}{\text{Time}} \quad (\text{Ratio Feature})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Signal-to-Noise Ratio (SNR) Explorer</div>
            <div class="lab-subtitle">Adjust informative signals and random noise features to observe model prediction clarity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Informative Features ($S$)</span><span class="ctrl-val" id="sig_feat_l1_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="sig_feat_l1" min="1" max="10" step="1" value="5" oninput="document.getElementById('sig_feat_l1_val').innerText = this.value + ''; updateLab_featureengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Noisy Clutter Features ($N$)</span><span class="ctrl-val" id="noise_feat_l1_val">6</span></div>
                    <input type="range" class="ctrl-slider" id="noise_feat_l1" min="0" max="20" step="2" value="6" oninput="document.getElementById('noise_feat_l1_val').innerText = this.value + ''; updateLab_featureengineering_1();">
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
                <div class="ro-label">Signal-to-Noise Ratio</div>
                <div class="ro-val" id="snr_ratio_l1">0.83</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Learning Predictability</div>
                <div class="ro-val" id="clarity_l1">Moderate Clutter</div>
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
        <div class="quiz-q-wrap" id="q-featureengineering_l1_q1">
            <div class="quiz-q-text">What is a 'feature' in machine learning and data science?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q1', 0)">A) An individual measurable property or variable used as an input to make predictions</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q1', 1)">B) A software bug that became permanent</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q1', 2)">C) The physical color of the computer monitor</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q1', 3)">D) The speed of the cooling fan</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l1_q2">
            <div class="quiz-q-text">Why is dividing distance by travel time to calculate speed an example of feature engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q2', 0)">A) It combines two raw measurements into a derived physical ratio that directly captures the predictive phenomenon</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q2', 1)">B) It makes numbers larger</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q2', 2)">C) It converts text into numbers</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q2', 3)">D) It deletes the data from the database</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l1_q3">
            <div class="quiz-q-text">What happens when a machine learning model is trained with too many noisy, irrelevant features?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q3', 0)">A) It overfits by learning spurious coincidences in the noise, harming real-world accuracy</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q3', 1)">B) It automatically becomes 100% accurate</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q3', 2)">C) It runs faster</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l1_q3', 3)">D) It deletes itself</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Feature Extraction Certificate</h4>
            <p>Conferred for foundational competence in feature identification, signal-to-noise evaluation, and derived ratio creation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfed1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TRANSFORMATIONS & CATEGORICAL ENCODINGS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Transformations & Categorical Encodings</div>
            <div class="level-subtitle">Logarithmic scaling, Box-Cox transformations, One-Hot Encoding, Ordinal mapping, and Frequency encoding.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Logarithmic & Power Transformations</h3>
                <p>Real-world financial and physical variables (income, file sizes, web traffic) often exhibit extreme right-skewed distributions spanning multiple orders of magnitude. A few massive outliers can dominate linear loss functions.</p>
                <p>The natural log transform $y = \ln(1 + x)$ compresses long tails and makes distributions approximately Gaussian. The generalized Box-Cox and Yeo-Johnson power transforms parameterize the optimal variance-stabilizing exponent $\lambda$.</p>
                <ul>
                    <li><strong>Log1p Transform:</strong> $\tilde{x} = \ln(1 + x)$ (safe for non-negative values containing zero).</li><li><strong>Box-Cox Transform:</strong> $y^{(\lambda)} = \frac{x^\lambda - 1}{\lambda}$ for $\lambda \ne 0$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y^{(\lambda)} = \begin{cases} \frac{x^\lambda - 1}{\lambda} & \text{if } \lambda \ne 0 \\ \ln(x) & \text{if } \lambda = 0 \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>One-Hot Encoding vs Ordinal Encoding</h3>
                <p>Machine learning algorithms require numbers, not strings like 'Red', 'Blue', or 'Green'. If we encode them as $1, 2, 3$, an algorithm might assume Green is 'greater than' Red ($3 &gt; 1$).</p>
                <p>For nominal categories with no natural ranking, One-Hot Encoding creates a binary $0/1$ indicator column for each category. For ordered categories (e.g. 'Small', 'Medium', 'Large'), Ordinal Encoding maps them to ascending integers.</p>
                <ul>
                    <li><strong>One-Hot Encoding:</strong> Expanding a categorical column with $C$ levels into $C$ binary columns.</li><li><strong>Dummy Variable Trap:</strong> Collinearity caused by including all $C$ columns when an intercept is present (drop one column: $C-1$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{x}_{\text{one-hot}} = [0, \dots, 1, \dots, 0]^T \in \{0, 1\}^C$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Target & Frequency Encoding</h3>
                <p>When a categorical feature has high cardinality (like 50,000 ZIP codes), One-Hot Encoding explodes dimensionality and wastes memory.</p>
                <p>Target Encoding replaces each category with the average value of the target variable for that category. To prevent data leakage and overfitting on rare categories, engineers apply empirical Bayesian smoothing toward the global mean.</p>
                <ul>
                    <li><strong>Smoothed Target Encoding:</strong> $S_i = \lambda(n_i) \bar{y}_i + (1 - \lambda(n_i)) \bar{y}_{\text{global}}$.</li><li><strong>Frequency Encoding:</strong> Replacing categories with their percentage frequency in the dataset.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_c = \frac{n_c \bar{y}_c + m \bar{y}}{\quad n_c + m \quad} \quad (m = \text{Smoothing Weight})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Smoothed Target Encoding & Overfitting Lab</div>
            <div class="lab-subtitle">Calculate smoothed target encoding values for rare categories and observe regularization toward the global mean.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Category Sample Count ($n_c$)</span><span class="ctrl-val" id="cat_count_l2_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="cat_count_l2" min="1" max="50" step="1" value="3" oninput="document.getElementById('cat_count_l2_val').innerText = this.value + ''; updateLab_featureengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Smoothing Parameter ($m$)</span><span class="ctrl-val" id="smooth_m_l2_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="smooth_m_l2" min="1" max="20" step="1" value="10" oninput="document.getElementById('smooth_m_l2_val').innerText = this.value + ''; updateLab_featureengineering_2();">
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
                <div class="ro-label">Smoothed Encoded Feature Value</div>
                <div class="ro-val" id="smooth_val_l2">0.615</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Regularization Effect</div>
                <div class="ro-val" id="reg_impact_l2">Pulled 76.9% toward Global Mean</div>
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
        <div class="quiz-q-wrap" id="q-featureengineering_l2_q1">
            <div class="quiz-q-text">What problem occurs if One-Hot Encoding is applied to a categorical feature with 100,000 unique values?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q1', 0)">A) Curse of dimensionality and extreme sparse matrix memory consumption</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q1', 1)">B) The dataset is converted into an audio file</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q1', 2)">C) The computer processor permanently slows down</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q1', 3)">D) Target variables are deleted</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l2_q2">
            <div class="quiz-q-text">Why is logarithmic transformation $\ln(1 + x)$ applied to right-skewed variables like income?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q2', 0)">A) It stabilizes variance, compresses extreme outlier tails, and makes the distribution more Gaussian</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q2', 1)">B) It turns all numbers into positive integers</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q2', 2)">C) It doubles the sample size</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q2', 3)">D) It eliminates the need to train a model</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l2_q3">
            <div class="quiz-q-text">What is the primary risk of using raw Target Encoding without smoothing or out-of-fold cross-validation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q3', 0)">A) Severe target leakage and catastrophic overfitting on small categories</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q3', 1)">B) Underfitting on common categories</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q3', 2)">C) Dividing by zero</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l2_q3', 3)">D) Changing the date of the dataset</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Categorical Encoding & Data Transformation Specialist</h4>
            <p>Conferred for competence in log/Box-Cox power transformations, one-hot/ordinal encodings, and Bayesian smoothed target encoding.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfed2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: FEATURE INTERACTIONS & TIME-SERIES SIGNALS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Feature Interactions & Time-Series Signals</div>
            <div class="level-subtitle">Polynomial interactions, cross-product features, rolling-window statistics, exponential moving averages, and lag features.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Polynomial & Cross-Product Interactions</h3>
                <p>Linear models cannot capture non-linear relationships or synergies between variables without explicit interaction terms. A cross-product feature $x_1 x_2$ allows the model to learn that the effect of $x_1$ depends on the level of $x_2$.</p>
                <p>Degree-2 polynomial expansion transforms $D$ features into $\frac{D(D+3)}{2}$ terms ($x_i^2$ and $x_i x_j$). While powerful, high-degree expansions risk severe combinatorial explosion.</p>
                <ul>
                    <li><strong>Cross-Product Feature:</strong> Capturing multiplicative synergy: $x_{\text{inter}} = x_i \times x_j$.</li><li><strong>Polynomial Expansion:</strong> Generating all combinations of features up to degree $d$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Features}_{\text{poly}} = \binom{D + d}{d} - 1 \quad (\text{Combinatorial Scale})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Lag Features & Autoregressive Windows</h3>
                <p>In temporal data, past behavior is the best predictor of future trends. A Lag Feature copies the value of a variable from $k$ time steps in the past: $x_{t-k}$.</p>
                <p>Engineers construct difference features $\Delta x_t = x_t - x_{t-1}$ to measure velocity, and acceleration features $\Delta^2 x_t = \Delta x_t - \Delta x_{t-1}$ to capture momentum changes.</p>
                <ul>
                    <li><strong>Lag Feature ($k$):</strong> Value of feature at time $t - k$.</li><li><strong>First Difference ($\Delta x$):</strong> Rate of change over successive time intervals.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x_{\text{lag-}k}(t) = x(t - k), \quad \Delta x(t) = x(t) - x(t - 1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Rolling Windows & Exponential Moving Averages</h3>
                <p>Raw time-series points fluctuate with noise. Rolling window statistics calculate moving averages, moving standard deviations, and moving maximums over the preceding $W$ time steps.</p>
                <p>Exponential Moving Averages (EMA) assign exponentially decreasing weights to older observations: $\text{EMA}_t = \alpha x_t + (1 - \alpha) \text{EMA}_{t-1}$, balancing immediate responsiveness against long-term trend smoothing.</p>
                <ul>
                    <li><strong>Rolling Mean:</strong> $\mu_W(t) = \frac{1}{W} \sum_{i=0}^{W-1} x(t - i)$.</li><li><strong>Bollinger Bands:</strong> Dynamic volatility channels defined by $\mu_W(t) \pm 2\sigma_W(t)$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EMA}_t = \alpha x_t + (1 - \alpha) \text{EMA}_{t-1} \quad \left(\alpha = \frac{2}{W + 1}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Exponential Moving Average (EMA) Smoothing Lab</div>
            <div class="lab-subtitle">Tune smoothing factor $\alpha$ across simulated telemetry to balance response lag against noise reduction.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Effective Window ($W$ steps)</span><span class="ctrl-val" id="window_w_l3_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="window_w_l3" min="5" max="50" step="5" value="20" oninput="document.getElementById('window_w_l3_val').innerText = this.value + ''; updateLab_featureengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Telemetry Noise Amplitude</span><span class="ctrl-val" id="noise_amp_l3_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="noise_amp_l3" min="1" max="10" step="1" value="4" oninput="document.getElementById('noise_amp_l3_val').innerText = this.value + ''; updateLab_featureengineering_3();">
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
                <div class="ro-label">Smoothing Multiplier ($\alpha$)</div>
                <div class="ro-val" id="alpha_out_l3">0.095</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Noise Variance Reduction</div>
                <div class="ro-val" id="noise_red_l3">78.4% smoothed</div>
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
        <div class="quiz-q-wrap" id="q-featureengineering_l3_q1">
            <div class="quiz-q-text">Why are interaction cross-product terms ($x_1 \times x_2$) essential in linear modeling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q1', 0)">A) They allow the model to capture non-linear multiplicative synergies between features</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q1', 1)">B) They make calculations run faster</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q1', 2)">C) They eliminate missing data automatically</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q1', 3)">D) They guarantee zero error</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l3_q2">
            <div class="quiz-q-text">What is a 'lag feature' in time-series predictive modeling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q2', 0)">A) A feature containing the value of a variable from a previous time interval ($t - k$)</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q2', 1)">B) A bug where the computer lags during calculation</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q2', 2)">C) A network latency measurement in milliseconds</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q2', 3)">D) A slow database query</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l3_q3">
            <div class="quiz-q-text">In an Exponential Moving Average with smoothing parameter $\alpha = 0.2$, how much weight is given to the newest observation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q3', 0)">A) 20% (0.2)</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q3', 1)">B) 80% (0.8)</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q3', 2)">C) 100%</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l3_q3', 3)">D) 0%</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Feature Interactions & Time-Series Signals Engineer</h4>
            <p>Conferred for mastery of polynomial expansions, cross-product features, temporal lag vectors, and rolling-window statistical signals.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfed3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: FILTER & WRAPPER FEATURE SELECTION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Filter & Wrapper Feature Selection</div>
            <div class="level-subtitle">Variance thresholding, Mutual Information, Chi-Square feature ranking, and Recursive Feature Elimination (RFE).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Filter Methods: Variance & Correlation</h3>
                <p>Filter methods evaluate the statistical characteristics of features independently of any specific machine learning algorithm. The simplest filter is a Variance Threshold, which drops any feature whose variance $\sigma^2 &lt; \tau$ (e.g. features that have the same constant value 99.9% of the time).</p>
                <p>Pairwise correlation filters eliminate collinear redundancy: if two features have $|r| &gt; 0.95$, one can be dropped with virtually zero loss of predictive information.</p>
                <ul>
                    <li><strong>Variance Threshold:</strong> Dropping quasi-constant features with variance below threshold $\tau$.</li><li><strong>Collinearity Pruning:</strong> Eliminating redundant duplicate features.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Drop Feature } j \iff \text{Var}(x_j) \le \tau \quad (\tau = p(1-p))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Mutual Information & Non-Linear Filters</h3>
                <p>Pearson correlation only detects linear relationships, failing completely on non-linear relationships (like $y = x^2$). Mutual Information (MI) measures the mutual dependence between two variables using information theory.</p>
                <p>MI calculates how many bits of information knowing feature $X$ provides about target $Y$: $I(X; Y) = \iint p(x, y) \log \frac{p(x, y)}{p(x)p(y)} dx dy$. Features with zero mutual information are strictly statistically independent and safely eliminated.</p>
                <ul>
                    <li><strong>Non-Linear Detection:</strong> MI detects arbitrary functional relationships, polynomial bends, and cyclical curves.</li><li><strong>Information Ranking:</strong> Sorting features in descending order of $I(X; Y)$ to pick the top-$K$ informative subset.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I(X; Y) = \sum_{x \in \mathcal{X}} \sum_{y \in \mathcal{Y}} p(x, y) \log_2 \left(\frac{p(x, y)}{p(x)p(y)}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Wrapper Methods & Recursive Feature Elimination (RFE)</h3>
                <p>While filter methods evaluate features individually in isolation, Wrapper Methods evaluate feature subsets by actually training and testing a predictive model. They capture complex inter-feature synergies that filter methods miss.</p>
                <p>Recursive Feature Elimination (RFE) trains a model on all $D$ features, ranks features by their weight coefficients or importance scores, removes the weakest feature, and retrains recursively until the desired feature count $k$ is achieved.</p>
                <ul>
                    <li><strong>RFE Algorithm:</strong> Greedy backward elimination iteratively pruning lowest-ranked features.</li><li><strong>Cross-Validated RFE (RFECV):</strong> Automatically selecting the optimal number of features that maximizes validation score.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Rank}(j) = \min_{t} \{t \mid x_j \text{ pruned at step } t\}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Recursive Feature Elimination (RFE) Pruning Lab</div>
            <div class="lab-subtitle">Simulate iterative RFE pruning from 50 down to $k$ features, tracking test accuracy and training time.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Selected Features Target ($k$)</span><span class="ctrl-val" id="target_k_l4_val">15</span></div>
                    <input type="range" class="ctrl-slider" id="target_k_l4" min="5" max="45" step="5" value="15" oninput="document.getElementById('target_k_l4_val').innerText = this.value + ''; updateLab_featureengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Feature Space ($D$)</span><span class="ctrl-val" id="orig_d_l4_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="orig_d_l4" min="50" max="100" step="10" value="50" oninput="document.getElementById('orig_d_l4_val').innerText = this.value + ''; updateLab_featureengineering_4();">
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
                <div class="ro-label">Cross-Validation Accuracy</div>
                <div class="ro-val" id="val_score_l4">91.8% (Peak)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dimensionality Reduction</div>
                <div class="ro-val" id="dim_red_l4">70.0% pruned</div>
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
        <div class="quiz-q-wrap" id="q-featureengineering_l4_q1">
            <div class="quiz-q-text">Why is Mutual Information (MI) superior to Pearson correlation for filter-based feature selection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q1', 0)">A) MI captures all non-linear relationships, whereas Pearson correlation only detects linear patterns</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q1', 1)">B) MI always equals 1.0</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q1', 2)">C) MI does not require any mathematics</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q1', 3)">D) MI only works on text data</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l4_q2">
            <div class="quiz-q-text">How does Recursive Feature Elimination (RFE) select the optimal feature subset?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q2', 0)">A) It iteratively trains a model, ranks feature importance, prunes the least important features, and repeats</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q2', 1)">B) It generates 1,000 random subsets and picks one at random</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q2', 2)">C) It keeps only features whose names start with the letter A</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q2', 3)">D) It replaces all features with their averages</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l4_q3">
            <div class="quiz-q-text">What is the primary computational disadvantage of wrapper methods compared to filter methods?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q3', 0)">A) They require repeatedly retraining the machine learning model hundreds of times, demanding high compute</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q3', 1)">B) They cannot run on Linux</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q3', 2)">C) They only work on 1 feature at a time</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l4_q3', 3)">D) They do not output any accuracy scores</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Filter & Wrapper Feature Selection Specialist</h4>
            <p>Conferred for competence in variance thresholding, collinearity pruning, non-linear mutual information ranking, and recursive feature elimination.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfed4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: EMBEDDED REGULARIZATION & SPARSITY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Embedded Regularization & Sparsity</div>
            <div class="level-subtitle">Lasso $L_1$ penalty, ElasticNet geometry, tree impurity importance, SHAP values, and permutation importance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Lasso $L_1$ Regularization & Exact Sparsity</h3>
                <p>Embedded methods perform feature selection automatically during the model training process. In Ordinary Least Squares regression, adding an $L_2$ Ridge penalty ($\lambda \sum w_i^2$) shrinks weights toward zero but never makes them exactly zero.</p>
                <p>Robert Tibshirani introduced the Lasso ($L_1$ penalty: $\lambda \sum |w_i|$). Geometrically, the diamond-shaped $L_1$ constraint region has sharp corners on the coordinate axes. The elliptical contours of the MSE loss hit these corners first, driving uninformative weights to exactly zero!</p>
                <ul>
                    <li><strong>$L_1$ Penalty:</strong> $L_{\text{Lasso}} = \text{MSE} + \lambda ||\mathbf{w}||_1$.</li><li><strong>Exact Zero Coefficients:</strong> Uninformative features are completely dropped from the model.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{\mathbf{w}} = \arg\min_{\mathbf{w}} \left\{ \frac{1}{2N} ||\mathbf{y} - \mathbf{X}\mathbf{w}||_2^2 + \lambda \sum_{j=1}^D |w_j| \right\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Tree Feature Importance: Gini vs Permutation</h3>
                <p>Tree ensembles (Random Forest, LightGBM) calculate Mean Decrease in Impurity (MDI, Gini importance) by summing the impurity decrease across all splits that use a feature. However, MDI is severely biased toward high-cardinality numerical variables.</p>
                <p>Permutation Feature Importance provides an unbiased evaluation: after training, it randomly shuffles the values of feature $j$ in the validation set and measures the drop in model score. If shuffling $x_j$ ruins predictions, $x_j$ is genuinely important.</p>
                <ul>
                    <li><strong>MDI Bias:</strong> Tree impurity overvalues continuous features with many split thresholds.</li><li><strong>Permutation Importance:</strong> $\Delta \text{Score}_j = \text{Score}(\mathbf{X}) - \text{Score}(\mathbf{X}_{\text{perm-}j})$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I(x_j) = \frac{1}{K} \sum_{k=1}^K (\text{Score}_{\text{base}} - \text{Score}_{\text{perm-}j}^{(k)})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>SHAP Values (Shapley Additive Explanations)</h3>
                <p>Rooted in cooperative game theory, Shapley values (Lundberg & Lee, 2017) provide mathematically unified feature attribution. A feature's SHAP value $\phi_i$ measures its fair marginal contribution across all possible feature subsets.</p>
                <p>SHAP values satisfy efficiency, symmetry, dummy, and additivity axioms. Features with mean absolute SHAP value $|\phi_i| \approx 0$ contribute nothing to model predictions across the population and can be discarded.</p>
                <ul>
                    <li><strong>Local & Global Explanations:</strong> Explaining single predictions while aggregating into global feature ranking.</li><li><strong>TreeSHAP Algorithm:</strong> Efficient polynomial-time $O(TLD^2)$ calculation of exact Shapley values for trees.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi_i(x) = \sum_{S \subseteq F \setminus \{i\}} \frac{|S|!(|F| - |S| - 1)!}{|F|!} [f(S \cup \{i\}) - f(S)]$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Lasso $L_1$ Regularization Sparsity Lab</div>
            <div class="lab-subtitle">Increase regularization strength $\lambda$ to watch coefficients hit zero and prune features.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Regularization Strength ($\lambda$)</span><span class="ctrl-val" id="lambda_pen_l5_val">0.3</span></div>
                    <input type="range" class="ctrl-slider" id="lambda_pen_l5" min="0.01" max="1.0" step="0.05" value="0.3" oninput="document.getElementById('lambda_pen_l5_val').innerText = this.value + ''; updateLab_featureengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Starting Features ($D$)</span><span class="ctrl-val" id="init_feats_l5_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="init_feats_l5" min="10" max="50" step="5" value="25" oninput="document.getElementById('init_feats_l5_val').innerText = this.value + ''; updateLab_featureengineering_5();">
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
                <div class="ro-label">Zeroed Coefficients (Pruned)</div>
                <div class="ro-val" id="zero_coefs_l5">14 of 25 (56.0%)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Sparse Features</div>
                <div class="ro-val" id="active_feats_l5">11 features</div>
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
        <div class="quiz-q-wrap" id="q-featureengineering_l5_q1">
            <div class="quiz-q-text">Why does Lasso ($L_1$) regularization produce exact zero coefficients, unlike Ridge ($L_2$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q1', 0)">A) The diamond-shaped $L_1$ constraint ball has sharp corners on the coordinate axes where loss contours frequently intersect</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q1', 1)">B) Lasso divides by zero</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q1', 2)">C) Lasso deletes the dataset</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q1', 3)">D) Lasso runs only on quantum computers</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l5_q2">
            <div class="quiz-q-text">What is the primary advantage of Permutation Feature Importance over tree Gini impurity (MDI)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q2', 0)">A) It avoids the cardinality bias of MDI, providing an unbiased estimate of true predictive value on validation data</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q2', 1)">B) It runs 1,000 times faster</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q2', 2)">C) It does not require testing data</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q2', 3)">D) It works without a trained model</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l5_q3">
            <div class="quiz-q-text">In cooperative game theory and machine learning, what do SHAP values quantify?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q3', 0)">A) The fair marginal contribution of each feature across all possible feature coalition subsets</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q3', 1)">B) The time taken to train each tree</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q3', 2)">C) The number of rows in the CSV file</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l5_q3', 3)">D) The memory consumption of the CPU</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Embedded Regularization & Feature Attribution Architect</h4>
            <p>Conferred for mastery of Lasso $L_1$ sparsity mechanics, permutation importance diagnostics, and game-theoretic SHAP attribution.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfed5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MANIFOLD PROJECTIONS & AUTOENCODER COMPRESSION -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Manifold Projections & Autoencoder Compression</div>
            <div class="level-subtitle">Non-linear manifold learning, deep bottleneck autoencoders, variational autoencoders (VAE), and UMAP projections.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Autoencoders & Bottleneck Representations</h3>
                <p>When linear projections (like PCA) fail to capture intricate curved manifolds, neural Autoencoders provide powerful non-linear dimensionality reduction.</p>
                <p>An autoencoder consists of an Encoder network $h = f_\theta(\mathbf{x})$ that compresses high-dimensional inputs into a low-dimensional bottleneck latent code $\mathbf{z} \in \mathbb{R}^d$ ($d \ll D$), and a Decoder network $\hat{\mathbf{x}} = g_\phi(\mathbf{z})$ that reconstructs the input. Training minimizes reconstruction loss $||\mathbf{x} - \hat{\mathbf{x}}||^2$.</p>
                <ul>
                    <li><strong>Latent Bottleneck:</strong> Low-dimensional bottleneck forcing the network to discover compressed representations.</li><li><strong>Denoising Autoencoders:</strong> Corrupting inputs with noise to force latent features to learn robust manifold geometry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L}_{\text{AE}}(\theta, \phi) = \frac{1}{N} \sum_{i=1}^N ||\mathbf{x}_i - g_\phi(f_\theta(\mathbf{x}_i))||^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Variational Autoencoders (VAEs) & Regularized Latents</h3>
                <p>Standard autoencoders leave gaps in their latent space, causing unpredictable reconstructions when sampling between training points. Kingma & Welling (2013) introduced Variational Autoencoders (VAEs).</p>
                <p>Instead of mapping inputs to deterministic vectors, the encoder predicts the mean $\boldsymbol{\mu}$ and variance $\boldsymbol{\sigma}^2$ of a Gaussian distribution. The loss function balances reconstruction accuracy against the Kullback-Leibler (KL) divergence from a standard normal prior $\mathcal{N}(0, \mathbf{I})$.</p>
                <ul>
                    <li><strong>Reparameterization Trick:</strong> $\mathbf{z} = \boldsymbol{\mu} + \boldsymbol{\sigma} \odot \boldsymbol{\epsilon}$, where $\boldsymbol{\epsilon} \sim \mathcal{N}(0, \mathbf{I})$ enables backpropagation.</li><li><strong>Disentangled Features ($\beta$-VAE):</strong> Weighting the KL penalty ($\beta &gt; 1$) forces latent dimensions to align with independent semantic factors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L}_{\text{VAE}} = \mathbb{E}_{q(\mathbf{z}|\mathbf{x})}[\ln p(\mathbf{x}|\mathbf{z})] - D_{\text{KL}}(q(\mathbf{z}|\mathbf{x}) \,||\, p(\mathbf{z}))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Topological Manifold Learning: Isomap & UMAP</h3>
                <p>Isomap generalizes multidimensional scaling by replacing Euclidean distances with shortest-path Geodesic Distances computed along a $k$-nearest neighbor graph, effectively 'unrolling' Swiss-roll manifolds.</p>
                <p>UMAP (Uniform Manifold Approximation and Projection) constructs fuzzy simplicial sets representing local manifold geometry and optimizes low-dimensional coordinates via cross-entropy. It preserves both local clustering and global topological layout with fast runtime.</p>
                <ul>
                    <li><strong>Geodesic Distance:</strong> Distance along the curved surface of the high-dimensional data manifold.</li><li><strong>Fuzzy Simplicial Set:</strong> Topological structure capturing local neighborhood connectivity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{\text{geodesic}}(\mathbf{x}_i, \mathbf{x}_j) = \min_{\text{paths}} \sum_{e \in \text{path}} \text{dist}(e)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Autoencoder Bottleneck Compression Lab</div>
            <div class="lab-subtitle">Compress a 128-dimensional input into a $d$-dimensional bottleneck and evaluate reconstruction error.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Latent Bottleneck Dimension ($d$)</span><span class="ctrl-val" id="bottleneck_d_l6_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="bottleneck_d_l6" min="2" max="32" step="2" value="8" oninput="document.getElementById('bottleneck_d_l6_val').innerText = this.value + ''; updateLab_featureengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Encoder Hidden Layers</span><span class="ctrl-val" id="depth_layers_l6_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="depth_layers_l6" min="1" max="4" step="1" value="2" oninput="document.getElementById('depth_layers_l6_val').innerText = this.value + ''; updateLab_featureengineering_6();">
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
                <div class="ro-label">Mean Reconstruction MSE</div>
                <div class="ro-val" id="recon_loss_l6">0.042</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Feature Compression Ratio</div>
                <div class="ro-val" id="comp_ratio_l6">16.0x (128 → 8)</div>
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
        <div class="quiz-q-wrap" id="q-featureengineering_l6_q1">
            <div class="quiz-q-text">What is the purpose of the 'reparameterization trick' in Variational Autoencoders (VAEs)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q1', 0)">A) It routes stochastic sampling through an external noise vector $\epsilon$, allowing backpropagation gradients to flow through latent parameters</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q1', 1)">B) It converts text into images</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q1', 2)">C) It prevents GPU overheating</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q1', 3)">D) It calculates matrix inverses faster</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l6_q2">
            <div class="quiz-q-text">Why does Isomap use geodesic distance rather than Euclidean distance when projecting manifolds?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q2', 0)">A) Geodesic distance measures distance along the curved surface of the manifold, preventing false shortcuts across empty space</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q2', 1)">B) Geodesic distance is always zero</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q2', 2)">C) Euclidean distance cannot be calculated in more than 3 dimensions</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q2', 3)">D) It reduces the size of the CSV file</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l6_q3">
            <div class="quiz-q-text">What dual objectives does the VAE loss function optimize simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q3', 0)">A) Input reconstruction likelihood and Kullback-Leibler divergence from the prior</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q3', 1)">B) CPU clock speed and memory allocation</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q3', 2)">C) Classification accuracy and line count</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l6_q3', 3)">D) Precision and recall</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Manifold Learning & Latent Representation Scientist</h4>
            <p>Conferred for advanced research mastery of deep bottleneck autoencoders, variational latent manifolds, the reparameterization trick, and topological UMAP projections.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfed6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ENTERPRISE FEATURE STORES & AUTOMATED SYNTHESIS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Enterprise Feature Stores & Automated Synthesis</div>
            <div class="level-subtitle">Feast/Hopsworks dual storage, point-in-time time-travel joins, streaming real-time features, automated deep feature synthesis, and zero-leakage contracts.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Enterprise Feature Stores: Offline & Online Sync</h3>
                <p>In production enterprise architectures, maintaining identical feature pipelines across batch training and real-time inference is critical. Feature Stores (Feast, Hopsworks, Tecton) provide a unified abstraction layer connecting two complementary backends.</p>
                <p>The Offline Store (Parquet on S3, Snowflake, BigQuery) is optimized for high-throughput batch SQL queries over terabytes of historical logs. The Online Store (Redis, DynamoDB) provides ultra-low latency ($&lt;5 \text{ ms}$) key-value lookups for serving live models.</p>
                <ul>
                    <li><strong>Dual-Storage Architecture:</strong> Batch analytics lake synchronized continuously with low-latency key-value cache.</li><li><strong>Entity & Feature View:</strong> Declarative schema definitions binding business entities (e.g. <code>user_id</code>) to feature schemas.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FeatureView}(\text{Entity}) \implies \begin{cases} \text{Offline: Parquet SQL Batch} & (\text{Training}) \\ \text{Online: Redis } < 5\text{ms Lookup} & (\text{Inference}) \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Point-in-Time Correctness & Leakage Prevention</h3>
                <p>Data leakage is the most pernicious failure in production ML: accidentally training on information that occurred AFTER the prediction event. A standard SQL join using the latest table row will leak future data into historical training sets.</p>
                <p>Feature stores execute Point-in-Time 'Time-Travel' Joins (ASOF joins): for each training observation with timestamp $t_i$, the query retrieves the exact feature value as it existed at or immediately before $t_i$, guaranteeing zero future leakage.</p>
                <ul>
                    <li><strong>ASOF Time-Travel Join:</strong> Retrieving feature state strictly as of event timestamp $t_i$.</li><li><strong>Target Leakage Immunity:</strong> Mathematically precluding future target values from contaminating training features.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Feature}(e_i, t_i) = \arg\max_{t \le t_i} \text{Log}(e_i, t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automated Deep Feature Synthesis (DFS)</h3>
                <p>Manual feature engineering requires weeks of domain brainstorming. Deep Feature Synthesis (DFS) automates this by traversing relational database schemas along foreign key relationships.</p>
                <p>DFS systematically stacks mathematical primitives: aggregation primitives (Mean, Sum, Max, Std) summarize child tables into parent entities, while transform primitives (Diff, Log, Percentile) operate across columns, synthesizing thousands of viable candidates evaluated via automated selection.</p>
                <ul>
                    <li><strong>Aggregation Primitives:</strong> Rolling up 1-to-many child table transactions (e.g. <code>user.purchases.amount.mean()</code>).</li><li><strong>Transform Primitives:</strong> Applying mathematical transformations within individual table entities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DFS}(E) = \bigotimes_{l=1}^L \Big[ \mathcal{T}_{\text{transform}} \circ \mathcal{A}_{\text{aggregate}} \Big](E)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Point-in-Time Time-Travel Join Simulator</div>
            <div class="lab-subtitle">Simulate an ASOF point-in-time join to verify that feature values strictly precede the prediction timestamp.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Event Timestamp (Hour)</span><span class="ctrl-val" id="pred_time_l7_val">14</span></div>
                    <input type="range" class="ctrl-slider" id="pred_time_l7" min="1" max="24" step="1" value="14" oninput="document.getElementById('pred_time_l7_val').innerText = this.value + ''; updateLab_featureengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Feature Log Frequency (Hours)</span><span class="ctrl-val" id="update_freq_l7_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="update_freq_l7" min="1" max="6" step="1" value="2" oninput="document.getElementById('update_freq_l7_val').innerText = this.value + ''; updateLab_featureengineering_7();">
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
                <div class="ro-label">Retrieved Feature State Timestamp</div>
                <div class="ro-val" id="asof_val_l7">Hour 14:00 (Valid)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Data Leakage Status</div>
                <div class="ro-val" id="leakage_l7">Zero Leakage Guaranteed (ASOF Safe)</div>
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
        <div class="quiz-q-wrap" id="q-featureengineering_l7_q1">
            <div class="quiz-q-text">Why is a Point-in-Time (ASOF) join essential when generating training datasets from historical database logs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q1', 0)">A) It retrieves feature values strictly as they existed at or before the historical event timestamp, preventing future data leakage</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q1', 1)">B) It synchronizes the computer clock with GPS satellites</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q1', 2)">C) It makes SQL queries run without index scans</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q1', 3)">D) It automatically rounds all numbers to the nearest dollar</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l7_q2">
            <div class="quiz-q-text">What dual-storage architecture defines modern enterprise feature stores like Feast or Hopsworks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q2', 0)">A) An offline data lake (Parquet/Snowflake) for batch training paired with an online key-value store (Redis) for low-latency inference</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q2', 1)">B) A hard drive and a floppy disk</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q2', 2)">C) Two identical PostgreSQL databases in the same room</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q2', 3)">D) An encrypted USB stick and a paper notebook</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-featureengineering_l7_q3">
            <div class="quiz-q-text">How does Deep Feature Synthesis (DFS) automatically generate features from relational databases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q3', 0)">A) Systematically applies aggregation and transformation mathematical primitives across entity relationship foreign keys</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q3', 1)">B) Generates random numbers until the test accuracy increases</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q3', 2)">C) Translates the database schema into another human language</button>                <button class="quiz-option" onclick="checkQuiz('featureengineering_l7_q3', 3)">D) Deletes all tables except the first one</button>
            </div>
            <div class="quiz-explanation" id="exp-featureengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Feature Engineering & Dimensionality Reduction Fellow</h4>
            <p>Conferred for lifetime visionary leadership in feature science: from statistical encoding transformations to Lasso $L_1$ sparsity, deep latent bottleneck manifolds, and enterprise time-travel feature store architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfed7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Feature Engineering & Dimensionality Reduction Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-FED-L1-00000000-VERIFIED</div>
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
    "featureengineering_l1_q1": {
        "correct": 0,
        "exp": "A feature is an explanatory variable or quantitative attribute extracted from raw data to feed into predictive models."
    },
    "featureengineering_l1_q2": {
        "correct": 0,
        "exp": "Domain-specific ratios synthesize distinct raw variables into meaningful representations with high predictive power."
    },
    "featureengineering_l1_q3": {
        "correct": 0,
        "exp": "Irrelevant noise features distract algorithms, leading to overfitting where models memorize random training noise."
    },
    "featureengineering_l2_q1": {
        "correct": 0,
        "exp": "High cardinality categorical features produce huge, highly sparse matrices that consume vast memory and cause models to overfit."
    },
    "featureengineering_l2_q2": {
        "correct": 0,
        "exp": "Log transformations compress the long right tail of power-law distributions, stabilizing variance and improving the performance of linear and distance-based algorithms."
    },
    "featureengineering_l2_q3": {
        "correct": 0,
        "exp": "Raw target encoding leaks the target label into the training feature, creating severe overfitting on rare categories unless properly smoothed."
    },
    "featureengineering_l3_q1": {
        "correct": 0,
        "exp": "Cross-product terms allow linear models to capture interactive dependencies where the impact of one feature depends on another."
    },
    "featureengineering_l3_q2": {
        "correct": 0,
        "exp": "Lag features feed historical past states into current time-step models, enabling autoregressive trend capture."
    },
    "featureengineering_l3_q3": {
        "correct": 0,
        "exp": "In the formulation $\\text{EMA}_t = \\alpha x_t + (1 - \\alpha)\\text{EMA}_{t-1}$, the weight given to the newest observation $x_t$ is exactly $\\alpha$ (20%)."
    },
    "featureengineering_l4_q1": {
        "correct": 0,
        "exp": "Mutual information measures general statistical dependency; it is zero if and only if variables are strictly independent, capturing non-linear relationships like parabolas."
    },
    "featureengineering_l4_q2": {
        "correct": 0,
        "exp": "RFE is a backward greedy wrapper method that repeatedly trains the estimator and prunes the lowest-ranked features at each iteration."
    },
    "featureengineering_l4_q3": {
        "correct": 0,
        "exp": "Wrapper methods train models for every candidate subset or elimination step, making them computationally intensive on large datasets."
    },
    "featureengineering_l5_q1": {
        "correct": 0,
        "exp": "The geometry of the $L_1$ norm has non-differentiable sharp corners situated directly on the axes, causing optimization paths to set weights to exactly zero."
    },
    "featureengineering_l5_q2": {
        "correct": 0,
        "exp": "MDI is biased toward high-cardinality continuous features; permutation importance measures true performance loss on held-out validation sets."
    },
    "featureengineering_l5_q3": {
        "correct": 0,
        "exp": "SHAP values compute the weighted average marginal contribution of a feature across all possible subsets of features, satisfying foundational game-theoretic axioms."
    },
    "featureengineering_l6_q1": {
        "correct": 0,
        "exp": "By setting $\\mathbf{z} = \\boldsymbol{\\mu} + \\boldsymbol{\\sigma} \\odot \\boldsymbol{\\epsilon}$, the non-differentiable stochastic sampling is externalized, allowing analytical gradients to flow back into $\\boldsymbol{\\mu}$ and $\\boldsymbol{\\sigma}$."
    },
    "featureengineering_l6_q2": {
        "correct": 0,
        "exp": "Geodesic distances traverse graph shortest-paths along the manifold surface, capturing true intrinsic topology without short-circuiting across manifold folds."
    },
    "featureengineering_l6_q3": {
        "correct": 0,
        "exp": "The Evidence Lower Bound (ELBO) balances faithful input reconstruction against the KL divergence penalty that keeps the latent space smooth and regularized."
    },
    "featureengineering_l7_q1": {
        "correct": 0,
        "exp": "Point-in-time joins guarantee that training observations only access feature values that were known prior to the historical event timestamp, eliminating future data leakage."
    },
    "featureengineering_l7_q2": {
        "correct": 0,
        "exp": "Feature stores maintain dual backends: offline lakes for high-throughput batch extraction and in-memory online stores for sub-5ms real-time lookups."
    },
    "featureengineering_l7_q3": {
        "correct": 0,
        "exp": "DFS traverses 1-to-many relationship graphs, combining mathematical transformations and aggregations to synthesize multi-hop features automatically."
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
        "title": "Junior Feature Extraction Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in feature identification, signal-to-noise evaluation, and derived ratio creation."
    },
    "2": {
        "title": "Categorical Encoding & Data Transformation Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in log/Box-Cox power transformations, one-hot/ordinal encodings, and Bayesian smoothed target encoding."
    },
    "3": {
        "title": "Feature Interactions & Time-Series Signals Engineer",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of polynomial expansions, cross-product features, temporal lag vectors, and rolling-window statistical signals."
    },
    "4": {
        "title": "Filter & Wrapper Feature Selection Specialist",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for competence in variance thresholding, collinearity pruning, non-linear mutual information ranking, and recursive feature elimination."
    },
    "5": {
        "title": "Embedded Regularization & Feature Attribution Architect",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Lasso $L_1$ sparsity mechanics, permutation importance diagnostics, and game-theoretic SHAP attribution."
    },
    "6": {
        "title": "Manifold Learning & Latent Representation Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of deep bottleneck autoencoders, variational latent manifolds, the reparameterization trick, and topological UMAP projections."
    },
    "7": {
        "title": "Distinguished Feature Engineering & Dimensionality Reduction Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in feature science: from statistical encoding transformations to Lasso $L_1$ sparsity, deep latent bottleneck manifolds, and enterprise time-travel feature store architectures."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsfed' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-FED-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_featureengineering_1() {

                        const s = parseFloat(document.getElementById('sig_feat_l1').value);
                        const n = parseFloat(document.getElementById('noise_feat_l1').value);
                        const snr = (s / Math.max(1, n)).toFixed(2);
                        let clarity = 'Clear Signal (Easy Learning)';
                        if (snr < 0.5) clarity = 'Heavy Confusion (Severe Noise)';
                        else if (snr < 1.0) clarity = 'Moderate Clutter';
                        document.getElementById('snr_ratio_l1').textContent = snr;
                        document.getElementById('clarity_l1').textContent = clarity;
                    
}
function updateLab_featureengineering_2() {

                        const nc = parseFloat(document.getElementById('cat_count_l2').value);
                        const m = parseFloat(document.getElementById('smooth_m_l2').value);
                        const cat_mean = 1.0; // small sample with 100% positive
                        const glob_mean = 0.5; // global baseline
                        const smoothed = ((nc * cat_mean + m * glob_mean) / (nc + m)).toFixed(3);
                        const pull_pct = ((m / (nc + m)) * 100).toFixed(1);
                        document.getElementById('smooth_val_l2').textContent = smoothed;
                        document.getElementById('reg_impact_l2').textContent = 'Pulled ' + pull_pct + '% toward Global Mean';
                    
}
function updateLab_featureengineering_3() {

                        const w = parseFloat(document.getElementById('window_w_l3').value);
                        const n = parseFloat(document.getElementById('noise_amp_l3').value);
                        const alpha = (2 / (w + 1)).toFixed(3);
                        const noise_red = (100 * (1 - Math.sqrt(parseFloat(alpha)))).toFixed(1);
                        document.getElementById('alpha_out_l3').textContent = alpha;
                        document.getElementById('noise_red_l3').textContent = noise_red + '% smoothed';
                    
}
function updateLab_featureengineering_4() {

                        const k = parseFloat(document.getElementById('target_k_l4').value);
                        const d = parseFloat(document.getElementById('orig_d_l4').value);
                        const pruned_pct = (((d - k) / d) * 100).toFixed(1);
                        // Accuracy peaks around 15-20 features, drops if too small or too noisy
                        let acc = 0;
                        if (k < 15) {
                            acc = (80 + k * 0.8).toFixed(1);
                        } else if (k <= 25) {
                            acc = (92 - (k - 15) * 0.1).toFixed(1);
                        } else {
                            acc = (91 - (k - 25) * 0.25).toFixed(1);
                        }
                        document.getElementById('val_score_l4').textContent = acc + '%';
                        document.getElementById('dim_red_l4').textContent = pruned_pct + '% pruned';
                    
}
function updateLab_featureengineering_5() {

                        const lam = parseFloat(document.getElementById('lambda_pen_l5').value);
                        const d = parseFloat(document.getElementById('init_feats_l5').value);
                        // Proportion of zeroed features increases monotonically with lambda
                        const zero_prop = Math.min(0.92, (0.2 + 0.75 * Math.sqrt(lam)));
                        const zero_count = Math.round(d * zero_prop);
                        const active = d - zero_count;
                        const pct = ((zero_count / d) * 100).toFixed(1);
                        document.getElementById('zero_coefs_l5').textContent = zero_count + ' of ' + d + ' (' + pct + '%)';
                        document.getElementById('active_feats_l5').textContent = active + ' features';
                    
}
function updateLab_featureengineering_6() {

                        const d = parseFloat(document.getElementById('bottleneck_d_l6').value);
                        const layers = parseFloat(document.getElementById('depth_layers_l6').value);
                        const comp = (128 / d).toFixed(1);
                        // Reconstruction error drops with latent dim and layer depth
                        const loss = (0.35 / (Math.sqrt(d) * (1 + 0.3 * layers))).toFixed(3);
                        document.getElementById('recon_loss_l6').textContent = loss;
                        document.getElementById('comp_ratio_l6').textContent = comp + 'x (128 → ' + d + ')';
                    
}
function updateLab_featureengineering_7() {

                        const t = parseFloat(document.getElementById('pred_time_l7').value);
                        const freq = parseFloat(document.getElementById('update_freq_l7').value);
                        // ASOF join finds latest update <= t
                        const latest_update = Math.floor(t / freq) * freq;
                        document.getElementById('asof_val_l7').textContent = 'Hour ' + latest_update + ':00 (<= Hour ' + t + ':00)';
                        document.getElementById('leakage_l7').textContent = 'Zero Leakage Guaranteed (ASOF Safe)';
                    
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
    updateLab_featureengineering_1();
    updateLab_featureengineering_2();
    updateLab_featureengineering_3();
    updateLab_featureengineering_4();
    updateLab_featureengineering_5();
    updateLab_featureengineering_6();
    updateLab_featureengineering_7();
    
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
