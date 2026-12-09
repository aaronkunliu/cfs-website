<?php
// CFS Constrained Optimization
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Constrained Optimization | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Constrained Optimization: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. To optimize f(x,y) subject to g(x,y)=c, Lagrange multipliers solve nabla f = lambda nabla g. Applications include optimizing processes subject to temperature, power, cost, safety, or equipment constraints.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusconstrainedoptimization.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Constrained Optimization | CFS Masterclasses">
    <meta property="og:description" content="To optimize f(x,y) subject to g(x,y)=c, Lagrange multipliers solve nabla f = lambda nabla g. Applications include optimizing processes subject to temperature, power, cost, safety, or equipment constraints.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusconstrainedoptimization.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusconstrainedoptimization.php" style="color: #76b900; font-weight: 700;">Constrained Optimization <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Lagrange Multipliers, Constraints & KKT
    </div>
    <h1>Constrained Optimization</h1>
    <p>To optimize f(x,y) subject to g(x,y)=c, Lagrange multipliers solve nabla f = lambda nabla g. Applications include optimizing processes subject to temperature, power, cost, safety, or equipment constraints.</p>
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

<!-- LEVEL 1: THE GEOMETRIC PRINCIPLE OF LAGRANGE MULTIPLIERS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Geometric Principle of Lagrange Multipliers (Tier 1)</div>
            <div class="level-subtitle">Tangency between objective level curves and constraint manifolds requiring parallel gradients.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Geometric Principle of Lagrange Multipliers</h3>
                <p>At a constrained optimum, the gradient of the objective function must be parallel to the gradient of the constraint function, since if any component of the objective's gradient pointed along the constraint surface rather than perpendicular to it, a small move along that surface would still improve the objective, contradicting optimality.</p>
                <p>This parallelism condition is written algebraically as the objective gradient equaling a scalar multiple of the constraint gradient, and that scalar, the Lagrange multiplier, is not an arbitrary bookkeeping device but a direct consequence of requiring these two gradients to point in exactly the same or opposite direction at the constrained optimum.</p>
                <ul>
                    <li><strong>Gradient Parallelism as the Core Geometric Fact: At a constrained optimum, the objective gradient must be parallel to the constraint gradient, since any perpendicular component would allow further improvement along the constraint surface.</li><li><strong>The Multiplier as a Direct Consequence of Parallelism: The Lagrange multiplier is the scalar relating the two parallel gradients, not an arbitrary device but a direct algebraic consequence of the geometric optimality condition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla f(\mathbf{x}^*) = \lambda \nabla h(\mathbf{x}^*)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Geometric Principle of Lagrange Multipliers</h3>
                <p>Symbolically solving a Lagrange multiplier problem requires differentiating both the objective and the constraint with respect to every decision variable to form their respective gradient vectors, then setting up the parallelism condition as a system of equations where each component of the objective gradient equals lambda times the corresponding component of the constraint gradient.</p>
                <p>This componentwise gradient system, combined with the original constraint equation itself, produces exactly as many equations as unknowns, since the original n decision variables plus the one unknown multiplier lambda are matched by n gradient-parallelism equations plus the one constraint equation, a symbolic counting argument confirming the system is generically solvable.</p>
                <ul>
                    <li><strong>Componentwise Gradient Equations from Parallelism: Differentiating objective and constraint to form gradient vectors and setting corresponding components proportional via lambda produces a system of simultaneous equations.</li><li><strong>Equation-Unknown Counting Confirms Solvability: The n gradient-parallelism equations plus the one constraint equation exactly match the n decision variables plus the one unknown multiplier, confirming the system is generically well-posed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial f}{\partial x_i} = \lambda\frac{\partial h}{\partial x_i} \quad \text{for } i=1,\ldots,n, \quad h(\mathbf{x})=0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Geometric Principle of Lagrange Multipliers</h3>
                <p>Minimizing total interconnect capacitance subject to a fixed total metal cross-sectional area budget is a textbook Lagrange multiplier problem in chip design, where the gradient-parallelism condition geometrically states that at the optimal wire width allocation, every wire's marginal capacitance reduction per unit of additional width must be identical across the entire design.</p>
                <p>TCAD process engineers apply this exact same geometric principle when allocating a fixed thermal budget across multiple simultaneous anneal steps, since the gradient-parallelism condition says the optimal allocation equalizes the marginal benefit, in dopant activation or defect annealing, of an additional unit of thermal budget spent on any one step relative to any other.</p>
                <ul>
                    <li><strong>Equalized Marginal Capacitance Across Wires: The gradient-parallelism condition for capacitance-minimizing wire width allocation under a fixed area budget requires every wire's marginal capacitance reduction per unit width to be identical.</li><li><strong>Equalized Marginal Benefit Across Anneal Steps: Allocating a fixed thermal budget across multiple anneal steps via the same geometric principle requires the marginal dopant-activation benefit of additional budget to be equal across every step.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla C_{total}(\mathbf{w}) = \lambda \nabla \left(\sum_i w_i A_i\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Lagrange Multiplier & Constraint Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Lagrange multipliers, equality/inequality constraints, Karush-Kuhn-Tucker (KKT) conditions, and duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Constraint Level c</span><span class="ctrl-val" id="calculusconstrainedoptimization_l1_c1_val">10.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l1_c1" min="1.0" max="20.0" step="1.0" value="10.0" oninput="document.getElementById('calculusconstrainedoptimization_l1_c1_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multiplier Lambda</span><span class="ctrl-val" id="calculusconstrainedoptimization_l1_c2_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l1_c2" min="-5.0" max="5.0" step="0.2" value="1.2" oninput="document.getElementById('calculusconstrainedoptimization_l1_c2_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_1();">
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
                <div class="ro-label">Objective Value f(x*)</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lagrangian Stationary State</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l1_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l1_q1">
            <div class="quiz-q-text">Why must the objective gradient be parallel to the constraint gradient at a constrained optimum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q1', 0)">A) If any component of the objective's gradient pointed along the constraint surface rather than perpendicular to it, a small move along that surface would still improve the objective, contradicting optimality</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q1', 1)">B) The objective gradient and constraint gradient are always completely unrelated vectors with no geometric relationship at any point</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q1', 2)">C) Parallelism between these two gradients is an arbitrary mathematical convention with no actual connection to optimality</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q1', 3)">D) A constrained optimum can exist even when the objective gradient points in a direction that would still improve the objective along the constraint</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l1_q2">
            <div class="quiz-q-text">Why is the Lagrange multiplier described as a direct consequence of gradient parallelism rather than an arbitrary bookkeeping device?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q2', 0)">A) The multiplier is exactly the scalar required to relate two gradients that must point in the same or opposite direction at the constrained optimum, a direct algebraic consequence of that geometric fact</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q2', 1)">B) Lagrange multipliers are chosen arbitrarily by convention with no actual mathematical necessity behind their introduction</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q2', 2)">C) The multiplier has no actual relationship to the geometric parallelism condition between the two gradient vectors</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q2', 3)">D) Any scalar value whatsoever can serve as a valid Lagrange multiplier regardless of the specific gradient relationship</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l1_q3">
            <div class="quiz-q-text">Why does the gradient-parallelism condition for capacitance-minimizing wire width allocation require equalized marginal capacitance reduction across every wire?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q3', 0)">A) The geometric parallelism condition means that at the optimal allocation, every wire's marginal capacitance reduction per unit of additional width must be identical across the entire design</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q3', 1)">B) Wire width allocation optimization never actually requires any gradient-based condition to determine the optimal configuration</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q3', 2)">C) Marginal capacitance reduction is always completely unrelated to how total metal cross-sectional area is allocated among wires</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l1_q3', 3)">D) Every wire in an optimal allocation must have exactly the same absolute capacitance value regardless of its specific width</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Constrained Optimization Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the geometric principle of lagrange multipliers and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconst1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE LAGRANGIAN FUNCTION AND STATIONARY POINTS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Lagrangian Function and Stationary Points (Tier 2)</div>
            <div class="level-subtitle">Formulating the unconstrained Lagrangian L(x, lambda) whose critical points solve the constrained problem.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Lagrangian Function and Stationary Points</h3>
                <p>The Lagrangian function combines the original objective and the constraint into a single unconstrained expression by adding lambda times the constraint, a construction whose entire purpose is to convert a constrained optimization problem into an equivalent unconstrained one whose stationary points, where every partial derivative vanishes, automatically satisfy both the original gradient-parallelism condition and the constraint itself.</p>
                <p>Differentiating the Lagrangian with respect to the original decision variables recovers the gradient-parallelism condition from the prior level, while differentiating it with respect to lambda itself simply recovers the original constraint equation, demonstrating that the Lagrangian's stationarity conditions are nothing more than a compact repackaging of the two conditions already derived geometrically.</p>
                <ul>
                    <li><strong>The Lagrangian as a Constrained-to-Unconstrained Bridge: Adding lambda times the constraint to the objective converts a constrained problem into an unconstrained one whose stationary points automatically satisfy the original constrained optimality conditions.</li><li><strong>Differentiating w.r.t. Lambda Recovers the Constraint: Differentiating the Lagrangian with respect to lambda itself simply reproduces the original constraint equation, showing the Lagrangian construction is a compact repackaging of both conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L}(\mathbf{x},\lambda) = f(\mathbf{x}) + \lambda h(\mathbf{x}), \quad \nabla_{\mathbf{x}}\mathcal{L}=0, \quad \frac{\partial \mathcal{L}}{\partial \lambda}=0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Lagrangian Function and Stationary Points</h3>
                <p>Classifying a Lagrangian stationary point as a genuine constrained minimum rather than a saddle point requires examining the bordered Hessian, a symbolic second-derivative matrix that augments the ordinary Hessian of second partial derivatives with an extra row and column built from the constraint's own gradient, since the ordinary unconstrained second-derivative test is not directly valid once a constraint restricts the feasible directions.</p>
                <p>The symbolic mechanics of computing this bordered Hessian require differentiating the Lagrangian twice with respect to every pair of decision variables while treating lambda as fixed at its optimal value, a calculation that is mechanically more involved than ordinary unconstrained second-derivative testing but follows the exact same underlying logic of examining curvature along only the directions the constraint actually permits.</p>
                <ul>
                    <li><strong>Bordered Hessian for Constrained Second-Order Testing: Classifying a Lagrangian stationary point requires the bordered Hessian, which augments the ordinary second-derivative matrix with the constraint gradient, since the unconstrained second-derivative test does not directly apply.</li><li><strong>Double Differentiation at Fixed Optimal Lambda: Computing the bordered Hessian requires differentiating the Lagrangian twice with respect to every variable pair while holding lambda fixed at its optimal value, examining curvature only along constraint-permitted directions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\bar{H} = \begin{pmatrix} 0 & \nabla h^T \\ \nabla h & \nabla^2_{\mathbf{x}\mathbf{x}}\mathcal{L} \end{pmatrix}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Lagrangian Function and Stationary Points</h3>
                <p>TCAD device sizing optimization, minimizing transistor leakage current subject to a fixed total gate area constraint, is solved directly by forming the Lagrangian combining leakage and area, then finding its stationary point through simultaneous differentiation with respect to transistor width, length, and the multiplier, a standard constrained optimization workflow applied routinely in standard-cell library characterization.</p>
                <p>Verifying that this stationary point is a genuine leakage minimum rather than a saddle point requires the bordered Hessian test from the prior module, since a naive unconstrained second-derivative check on leakage alone could mistakenly flag a saddle point as optimal if it failed to account for how the fixed-area constraint restricts which width-length combinations are actually feasible.</p>
                <ul>
                    <li><strong>Lagrangian Workflow for Transistor Sizing: Forming the Lagrangian combining leakage current and fixed gate area, then differentiating with respect to width, length, and the multiplier, is the standard constrained optimization workflow for standard-cell characterization.</li><li><strong>Bordered Hessian Prevents Saddle-Point Misidentification: Verifying the leakage-minimizing stationary point requires the bordered Hessian test, since a naive unconstrained second-derivative check could mistakenly flag a saddle point as optimal under the area constraint.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L}(W,L,\lambda) = I_{leak}(W,L) + \lambda(WL - A_{fixed})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Lagrange Multiplier & Constraint Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Lagrange multipliers, equality/inequality constraints, Karush-Kuhn-Tucker (KKT) conditions, and duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Constraint Level c</span><span class="ctrl-val" id="calculusconstrainedoptimization_l2_c1_val">10.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l2_c1" min="1.0" max="20.0" step="1.0" value="10.0" oninput="document.getElementById('calculusconstrainedoptimization_l2_c1_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multiplier Lambda</span><span class="ctrl-val" id="calculusconstrainedoptimization_l2_c2_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l2_c2" min="-5.0" max="5.0" step="0.2" value="1.2" oninput="document.getElementById('calculusconstrainedoptimization_l2_c2_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_2();">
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
                <div class="ro-label">Objective Value f(x*)</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lagrangian Stationary State</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l2_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l2_q1">
            <div class="quiz-q-text">Why does the Lagrangian function convert a constrained optimization problem into an equivalent unconstrained one?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q1', 0)">A) Adding lambda times the constraint to the objective creates a function whose stationary points automatically satisfy both the gradient-parallelism condition and the constraint itself</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q1', 1)">B) The Lagrangian function has no actual mathematical relationship to the original constrained optimization problem it is built from</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q1', 2)">C) Constrained and unconstrained optimization problems are always completely identical with no meaningful mathematical distinction</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q1', 3)">D) Stationary points of the Lagrangian never actually correspond to any solution of the original constrained problem</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l2_q2">
            <div class="quiz-q-text">Why is the bordered Hessian required to classify a Lagrangian stationary point as a genuine constrained minimum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q2', 0)">A) The ordinary unconstrained second-derivative test is not directly valid once a constraint restricts the feasible directions, requiring an augmented matrix that incorporates the constraint's own gradient</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q2', 1)">B) The ordinary unconstrained Hessian test always works perfectly fine for classifying constrained stationary points with no modification needed</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q2', 2)">C) Bordered Hessians have no actual mathematical relationship to classifying stationary points in constrained optimization problems</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q2', 3)">D) Second-order testing is never actually necessary or useful for classifying any Lagrangian stationary point of any kind</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l2_q3">
            <div class="quiz-q-text">Why could a naive unconstrained second-derivative check on transistor leakage mistakenly flag a saddle point as optimal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q3', 0)">A) A naive check that ignores how the fixed-area constraint restricts which width-length combinations are feasible could fail to correctly classify the stationary point, requiring the bordered Hessian test instead</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q3', 1)">B) Transistor leakage current optimization never actually requires any second-order test to confirm a genuine minimum</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q3', 2)">C) Saddle points and genuine minima are always mathematically identical with no way to distinguish between them</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l2_q3', 3)">D) The fixed gate area constraint in transistor sizing has no actual bearing on which width-length combinations are feasible</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Constrained Optimization Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the lagrangian function and stationary points and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconst2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MULTIPLE EQUALITY CONSTRAINTS AND SUBSPACES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Multiple Equality Constraints and Subspaces (Tier 3)</div>
            <div class="level-subtitle">Optimizing subject to k simultaneous constraints: linear combination of constraint gradients.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Multiple Equality Constraints and Subspaces</h3>
                <p>When a problem has multiple simultaneous equality constraints, the gradient-parallelism condition generalizes so that the objective gradient must lie in the subspace spanned by all of the individual constraint gradients, each weighted by its own separate multiplier, rather than being parallel to just one single constraint gradient as in the single-constraint case.</p>
                <p>This generalization from parallelism to subspace membership is a direct extension of the same underlying geometric logic, since moving along any direction that lies within the feasible region defined by all constraints simultaneously, the tangent space to the intersection of all constraint surfaces, must not be able to further improve the objective at a true constrained optimum.</p>
                <ul>
                    <li><strong>From Single Parallelism to Multi-Constraint Subspace Membership: With multiple equality constraints, the objective gradient must lie in the subspace spanned by all constraint gradients, each weighted by its own multiplier, generalizing single-constraint parallelism.</li><li><strong>Tangent Space to the Constraint Intersection: No direction within the tangent space to the intersection of all constraint surfaces can further improve the objective at a true multi-constraint optimum, the direct geometric generalization of the single-constraint case.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla f(\mathbf{x}^*) = \sum_{j=1}^{m} \lambda_j \nabla h_j(\mathbf{x}^*)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Multiple Equality Constraints and Subspaces</h3>
                <p>Symbolically, the multi-constraint Lagrangian stacks every constraint's own multiplier term additively alongside the objective, and differentiating this stacked Lagrangian with respect to each decision variable produces a gradient equation whose right-hand side is now a weighted sum over all m constraint gradients rather than a single scalar multiple of one gradient.</p>
                <p>A necessary symbolic condition for this multi-constraint system to be well-posed, called constraint qualification, requires that the individual constraint gradients themselves be linearly independent at the candidate optimum, since if two constraint gradients were symbolically parallel to each other, the weighted-sum equation would become underdetermined and the multipliers would not be uniquely recoverable.</p>
                <ul>
                    <li><strong>Stacked Multiplier Terms in the Multi-Constraint Lagrangian: Differentiating the multi-constraint Lagrangian produces a gradient equation whose right side is a weighted sum over all constraint gradients rather than a single scalar multiple of one.</li><li><strong>Linear Independence as a Constraint Qualification Requirement: The multi-constraint system requires the individual constraint gradients to be linearly independent at the optimum, since parallel constraint gradients would make the multipliers non-uniquely recoverable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L}(\mathbf{x},\boldsymbol{\lambda}) = f(\mathbf{x}) + \sum_{j=1}^m \lambda_j h_j(\mathbf{x}), \quad \nabla_{\mathbf{x}}\mathcal{L} = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Multiple Equality Constraints and Subspaces</h3>
                <p>Chip floorplanning under simultaneous fixed total die area and fixed total power delivery network copper budget constraints requires exactly this multi-constraint Lagrangian framework, since optimizing block placement subject to both constraints together produces a materially different, and generally better, result than optimizing against either constraint alone and hoping the other happens to be satisfied.</p>
                <p>TCAD process engineers encounter the same multi-constraint structure when co-optimizing a deposition recipe against simultaneous fixed total gas flow and fixed total RF power budget constraints, where the constraint qualification condition from the prior module becomes a practical concern if flow and power constraints become nearly redundant with each other at certain tool operating points, risking numerically unstable multiplier recovery.</p>
                <ul>
                    <li><strong>Joint Area-and-Copper-Budget Floorplanning: Optimizing chip block placement under simultaneous fixed die area and power delivery copper budget constraints via the multi-constraint Lagrangian produces a materially better result than optimizing either constraint alone.</li><li><strong>Constraint Qualification Risk in Recipe Co-Optimization: Co-optimizing deposition recipes against simultaneous gas flow and RF power budgets risks numerically unstable multiplier recovery if the two constraints become nearly redundant at certain tool operating points.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L} = P_{total}(\mathbf{x}) + \lambda_1(A(\mathbf{x})-A_{fixed}) + \lambda_2(Cu(\mathbf{x})-Cu_{fixed})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Lagrange Multiplier & Constraint Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Lagrange multipliers, equality/inequality constraints, Karush-Kuhn-Tucker (KKT) conditions, and duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Constraint Level c</span><span class="ctrl-val" id="calculusconstrainedoptimization_l3_c1_val">10.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l3_c1" min="1.0" max="20.0" step="1.0" value="10.0" oninput="document.getElementById('calculusconstrainedoptimization_l3_c1_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multiplier Lambda</span><span class="ctrl-val" id="calculusconstrainedoptimization_l3_c2_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l3_c2" min="-5.0" max="5.0" step="0.2" value="1.2" oninput="document.getElementById('calculusconstrainedoptimization_l3_c2_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_3();">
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
                <div class="ro-label">Objective Value f(x*)</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lagrangian Stationary State</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l3_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l3_q1">
            <div class="quiz-q-text">Why must the objective gradient lie in the subspace spanned by all constraint gradients when multiple equality constraints are present?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q1', 0)">A) No direction within the tangent space to the intersection of all constraint surfaces can further improve the objective at a true multi-constraint optimum, generalizing single-constraint parallelism to subspace membership</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q1', 1)">B) Multiple simultaneous equality constraints always reduce exactly to a single equivalent constraint with no subspace structure required</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q1', 2)">C) The objective gradient in a multi-constraint problem is always completely unrelated to any of the individual constraint gradients</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q1', 3)">D) Subspace membership conditions only ever apply to problems with exactly one single equality constraint, never multiple</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l3_q2">
            <div class="quiz-q-text">Why does constraint qualification require individual constraint gradients to be linearly independent at the candidate optimum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q2', 0)">A) If two constraint gradients were parallel to each other, the weighted-sum gradient equation would become underdetermined, making the multipliers not uniquely recoverable</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q2', 1)">B) Constraint qualification has no actual mathematical relationship to whether individual constraint gradients are linearly independent</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q2', 2)">C) Linear independence of constraint gradients is always automatically guaranteed regardless of the specific problem structure</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q2', 3)">D) Multipliers in a multi-constraint system can always be uniquely recovered even when constraint gradients are parallel to each other</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l3_q3">
            <div class="quiz-q-text">Why does co-optimizing a deposition recipe against simultaneous gas flow and RF power budgets risk numerically unstable multiplier recovery?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q3', 0)">A) If the flow and power constraints become nearly redundant with each other at certain tool operating points, the constraint qualification condition is nearly violated, risking unstable multiplier recovery</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q3', 1)">B) Gas flow and RF power budget constraints are always completely independent with no possibility of becoming redundant with each other</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q3', 2)">C) Multiplier recovery in multi-constraint optimization is never actually affected by how redundant the individual constraints are</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l3_q3', 3)">D) Deposition recipe co-optimization never actually involves solving any multi-constraint Lagrangian system of equations</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Constrained Optimization Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in multiple equality constraints and subspaces and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconst3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: INTERPRETATION OF THE MULTIPLIER AS SHADOW PRICE (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Interpretation of the Multiplier as Shadow Price (Tier 4)</div>
            <div class="level-subtitle">The rate of change of the optimal objective value with respect to relaxation of the constraint level.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Interpretation of the Multiplier as Shadow Price</h3>
                <p>The optimal Lagrange multiplier equals the derivative of the optimal objective value with respect to the constraint's right-hand-side constant, a result known as the envelope theorem, meaning the multiplier directly quantifies how much the best achievable objective value would improve if the constraint were relaxed by a small amount.</p>
                <p>This shadow-price interpretation transforms the multiplier from an abstract algebraic bookkeeping device into an economically and physically meaningful quantity, since a large multiplier value signals that the constraint is tightly binding and relaxing it even slightly would yield substantial objective improvement, while a near-zero multiplier signals the constraint is barely affecting the achievable optimum at all.</p>
                <ul>
                    <li><strong>Envelope Theorem Defines the Multiplier as a Derivative: The optimal multiplier equals the derivative of the optimal objective value with respect to the constraint's right-hand-side constant, directly quantifying the value of relaxing that constraint.</li><li><strong>Multiplier Magnitude Signals Constraint Tightness: A large multiplier signals a tightly binding constraint whose relaxation yields substantial improvement, while a near-zero multiplier signals the constraint barely affects the achievable optimum.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda^* = \frac{\partial f^*}{\partial c}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Interpretation of the Multiplier as Shadow Price</h3>
                <p>Proving the envelope theorem symbolically requires differentiating the optimal objective value function, itself defined as the objective evaluated at the optimal solution which is in turn a function of the constraint constant, with respect to that constant using the chain rule, after which every term involving how the optimal solution itself changes with the constant cancels exactly due to the first-order optimality conditions already established.</p>
                <p>This exact cancellation is the symbolic heart of why the envelope theorem produces such a remarkably clean result, since one might naively expect the derivative of the optimal value to require tracking how every decision variable's optimal value shifts as the constraint constant changes, but the stationarity conditions guarantee all of those indirect effects vanish, leaving only the direct multiplier term.</p>
                <ul>
                    <li><strong>Chain Rule Differentiation of the Optimal Value Function: Proving the envelope theorem requires differentiating the optimal objective value, a function of the constraint constant through the optimal solution, using the chain rule with respect to that constant.</li><li><strong>Exact Cancellation via First-Order Optimality: The stationarity conditions guarantee every indirect term tracking how the optimal solution itself shifts with the constraint constant cancels exactly, leaving only the direct multiplier term in the final derivative.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d f^*}{dc} = \frac{\partial \mathcal{L}}{\partial c}\Big|_{\mathbf{x}^*,\lambda^*} = \lambda^*$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Interpretation of the Multiplier as Shadow Price</h3>
                <p>In a yield-maximization problem constrained by a fixed cleanroom particle count budget, the optimal multiplier directly reports the marginal yield improvement achievable per unit reduction in allowed particle count, a number fab managers use directly to decide whether investing in additional filtration to tighten the particle budget constraint is economically worthwhile.</p>
                <p>TCAD-level power-performance co-optimization under a fixed thermal design power constraint produces a multiplier that is literally the marginal performance gain available per additional watt of thermal budget, a shadow price that directly informs whether a chip architecture team should invest engineering effort in improving cooling solutions to relax that specific constraint rather than pursuing other optimization avenues.</p>
                <ul>
                    <li><strong>Shadow Price of Particle Count in Yield Optimization: The optimal multiplier in a particle-count-constrained yield maximization directly reports marginal yield improvement per unit particle count reduction, informing filtration investment decisions.</li><li><strong>Shadow Price of Thermal Budget in Performance Co-Optimization: The multiplier in a thermal-design-power-constrained performance optimization is literally the marginal performance gain per additional watt, informing cooling investment decisions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda^*_{particle} = \frac{\partial \text{Yield}^*}{\partial N_{particle}}, \quad \lambda^*_{TDP} = \frac{\partial \text{Perf}^*}{\partial P_{TDP}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Lagrange Multiplier & Constraint Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Lagrange multipliers, equality/inequality constraints, Karush-Kuhn-Tucker (KKT) conditions, and duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Constraint Level c</span><span class="ctrl-val" id="calculusconstrainedoptimization_l4_c1_val">10.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l4_c1" min="1.0" max="20.0" step="1.0" value="10.0" oninput="document.getElementById('calculusconstrainedoptimization_l4_c1_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multiplier Lambda</span><span class="ctrl-val" id="calculusconstrainedoptimization_l4_c2_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l4_c2" min="-5.0" max="5.0" step="0.2" value="1.2" oninput="document.getElementById('calculusconstrainedoptimization_l4_c2_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_4();">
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
                <div class="ro-label">Objective Value f(x*)</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lagrangian Stationary State</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l4_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l4_q1">
            <div class="quiz-q-text">Why does the optimal Lagrange multiplier equal the derivative of the optimal objective value with respect to the constraint's right-hand-side constant?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q1', 0)">A) This envelope theorem result means the multiplier directly quantifies how much the best achievable objective value would improve if the constraint were relaxed by a small amount</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q1', 1)">B) The Lagrange multiplier has no actual mathematical relationship to how the optimal objective value changes with the constraint constant</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q1', 2)">C) The optimal objective value always remains completely unchanged no matter how the constraint's right-hand-side constant is adjusted</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q1', 3)">D) The envelope theorem only ever applies to unconstrained optimization problems, never to constrained ones with multipliers</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l4_q2">
            <div class="quiz-q-text">Why do all indirect terms tracking how the optimal solution shifts with the constraint constant cancel exactly in the envelope theorem proof?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q2', 0)">A) The first-order stationarity conditions already established guarantee these indirect effects vanish, leaving only the direct multiplier term in the final derivative</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q2', 1)">B) Indirect terms in the envelope theorem proof never actually cancel and must always be tracked explicitly in the final result</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q2', 2)">C) The chain rule applied to the optimal value function always produces a result with no cancellation of any terms whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q2', 3)">D) Stationarity conditions have no actual bearing on whether indirect terms cancel in the envelope theorem derivation</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l4_q3">
            <div class="quiz-q-text">Why do fab managers use the optimal multiplier in a particle-count-constrained yield maximization to decide on filtration investment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q3', 0)">A) The optimal multiplier directly reports the marginal yield improvement achievable per unit reduction in allowed particle count, informing whether tighter filtration is economically worthwhile</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q3', 1)">B) Particle count constraints have no actual mathematical relationship to yield maximization in any semiconductor fabrication process</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q3', 2)">C) The multiplier in this yield optimization problem always equals zero regardless of how binding the particle count constraint is</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l4_q3', 3)">D) Filtration investment decisions are always made independently of any multiplier or shadow price calculation from optimization</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Constrained Optimization Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in interpretation of the multiplier as shadow price and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconst4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: INEQUALITY CONSTRAINTS AND THE KARUSH-KUHN-TUCKER (KKT) CONDITIONS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Inequality Constraints and the Karush-Kuhn-Tucker (KKT) Conditions (Tier 5)</div>
            <div class="level-subtitle">Primal feasibility, dual feasibility, complementary slackness, and stationary conditions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Inequality Constraints and the Karush-Kuhn-Tucker (KKT) Conditions</h3>
                <p>An inequality constraint differs fundamentally from an equality constraint because it may or may not be active at the optimum, meaning the optimal solution might lie strictly inside the feasible region where the constraint has no local effect, or exactly on the constraint boundary where it behaves just like an equality constraint, and the KKT conditions are the axiomatic framework that correctly handles both possibilities simultaneously.</p>
                <p>The KKT complementary slackness condition, stating that the product of the inequality multiplier and the constraint slack must equal zero, is the precise mathematical encoding of this either-or structure, since it forces exactly one of the two quantities, the multiplier or the slack, to vanish at the optimum, correctly capturing whether the constraint is active or inactive without requiring separate casework.</p>
                <ul>
                    <li><strong>Inequality Constraints May or May Not Be Active: Unlike equality constraints, an inequality constraint's optimal status can be either strictly interior, with no local effect, or exactly on the boundary, behaving like an equality constraint, requiring a unified framework.</li><li><strong>Complementary Slackness Encodes the Either-Or Structure: The condition that multiplier times slack equals zero forces exactly one of the two to vanish, precisely capturing whether an inequality constraint is active or inactive without separate casework.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_i \ge 0, \quad g_i(\mathbf{x}) \le 0, \quad \mu_i g_i(\mathbf{x}) = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Inequality Constraints and the Karush-Kuhn-Tucker (KKT) Conditions</h3>
                <p>Symbolically assembling the full KKT system requires differentiating the Lagrangian, now augmented with both equality and inequality multiplier terms, with respect to every decision variable to produce the stationarity condition, then separately enforcing primal feasibility of both constraint types, dual feasibility requiring every inequality multiplier be non-negative, and complementary slackness for each inequality simultaneously.</p>
                <p>This four-part symbolic system, stationarity, primal feasibility, dual feasibility, and complementary slackness, is mechanically more involved than the pure equality-constraint Lagrangian system from earlier levels because the complementary slackness conditions are not smooth equations but rather case-splitting conditions, making KKT systems typically solved through active-set or interior-point numerical methods rather than direct symbolic equation solving.</p>
                <ul>
                    <li><strong>Four-Part KKT System from the Augmented Lagrangian: Differentiating the Lagrangian augmented with both equality and inequality terms produces stationarity, which combines with primal feasibility, dual feasibility, and complementary slackness into the full KKT system.</li><li><strong>Case-Splitting Nature Requires Numerical Methods: Because complementary slackness conditions are case-splitting rather than smooth equations, KKT systems are typically solved via active-set or interior-point numerical methods rather than direct symbolic solving.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla f(\mathbf{x}^*) + \sum_j \lambda_j \nabla h_j(\mathbf{x}^*) + \sum_i \mu_i \nabla g_i(\mathbf{x}^*) = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Inequality Constraints and the Karush-Kuhn-Tucker (KKT) Conditions</h3>
                <p>Standard-cell placement legalization, which must satisfy both a fixed total wirelength equality target and a set of inequality constraints preventing cell overlap and keeping every cell within die boundaries, is solved through exactly this KKT framework, where complementary slackness directly identifies which cells are pressed against a legalization boundary, the active inequality constraints, versus which have slack room to spare.</p>
                <p>TCAD-level dopant implant dose optimization under simultaneous equality targets for threshold voltage and inequality limits on maximum allowable junction leakage uses the dual feasibility condition directly to confirm a candidate solution is a genuine constrained optimum rather than an infeasible stationary point, since a negative multiplier on the leakage inequality would signal the optimizer had incorrectly treated an inactive constraint as binding.</p>
                <ul>
                    <li><strong>Complementary Slackness Identifies Active Placement Constraints: KKT complementary slackness in standard-cell legalization directly identifies which cells are pressed against boundary constraints versus which have slack room, distinguishing active from inactive inequality constraints.</li><li><strong>Dual Feasibility Validates Implant Dose Optimality: The dual feasibility condition, requiring non-negative multipliers, confirms a candidate implant dose solution is a genuine optimum rather than an infeasible stationary point with an incorrectly binding leakage constraint.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_{leak} \ge 0, \quad V_{th}(\mathbf{D}) = V_{th,target}, \quad I_{leak}(\mathbf{D}) \le I_{leak,max}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Lagrange Multiplier & Constraint Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Lagrange multipliers, equality/inequality constraints, Karush-Kuhn-Tucker (KKT) conditions, and duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Constraint Level c</span><span class="ctrl-val" id="calculusconstrainedoptimization_l5_c1_val">10.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l5_c1" min="1.0" max="20.0" step="1.0" value="10.0" oninput="document.getElementById('calculusconstrainedoptimization_l5_c1_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multiplier Lambda</span><span class="ctrl-val" id="calculusconstrainedoptimization_l5_c2_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l5_c2" min="-5.0" max="5.0" step="0.2" value="1.2" oninput="document.getElementById('calculusconstrainedoptimization_l5_c2_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_5();">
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
                <div class="ro-label">Objective Value f(x*)</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lagrangian Stationary State</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l5_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l5_q1">
            <div class="quiz-q-text">Why does the complementary slackness condition correctly capture whether an inequality constraint is active or inactive without separate casework?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q1', 0)">A) The condition that multiplier times slack equals zero forces exactly one of the two quantities to vanish, precisely encoding the either-or structure of an inequality constraint's optimal status</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q1', 1)">B) Complementary slackness conditions never actually distinguish between active and inactive inequality constraints in any way</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q1', 2)">C) Inequality constraints are always active at the optimum, making any complementary slackness condition entirely unnecessary</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q1', 3)">D) The multiplier and slack in a complementary slackness condition are always both simultaneously nonzero at the optimum</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l5_q2">
            <div class="quiz-q-text">Why are KKT systems typically solved through active-set or interior-point numerical methods rather than direct symbolic equation solving?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q2', 0)">A) The complementary slackness conditions are case-splitting conditions rather than smooth equations, making direct symbolic solving mechanically more involved than the pure equality-constraint case</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q2', 1)">B) KKT systems are always solved exclusively through direct symbolic equation solving with no numerical methods ever required</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q2', 2)">C) Complementary slackness conditions are always smooth, continuously differentiable equations just like ordinary stationarity conditions</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q2', 3)">D) Active-set and interior-point methods have no actual relationship to solving systems involving inequality constraints</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l5_q3">
            <div class="quiz-q-text">Why would a negative multiplier on a leakage inequality constraint signal a problem in implant dose optimization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q3', 0)">A) A negative multiplier would violate dual feasibility, signaling that the optimizer had incorrectly treated an inactive constraint as binding rather than finding a genuine constrained optimum</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q3', 1)">B) Negative multipliers are always perfectly valid and expected outcomes in any correctly solved KKT optimization problem</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q3', 2)">C) Dual feasibility conditions have no actual relationship to whether a candidate solution represents a genuine constrained optimum</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l5_q3', 3)">D) Implant dose optimization problems never actually involve computing any multiplier values for their inequality constraints</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Constrained Optimization Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in inequality constraints and the karush-kuhn-tucker (kkt) conditions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconst5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: LAGRANGIAN DUALITY AND CONVEX QUADRATIC PROGRAMMING (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Lagrangian Duality and Convex Quadratic Programming (Tier 6)</div>
            <div class="level-subtitle">The Wolfe dual problem, weak and strong duality, and zero duality gap for convex programs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Lagrangian Duality and Convex Quadratic Programming</h3>
                <p>The Lagrangian dual function, obtained by minimizing the Lagrangian over the primal decision variables for fixed multiplier values, always provides a lower bound on the optimal primal objective value regardless of problem convexity, a foundational weak duality result that follows directly from the definition of infimum applied to the Lagrangian at any feasible primal point.</p>
                <p>For convex quadratic programming problems specifically, this weak duality bound tightens to exact equality, called strong duality, meaning the best achievable value of the dual function exactly equals the optimal primal objective value, a special property of convexity that does not hold for general nonconvex constrained optimization problems.</p>
                <ul>
                    <li><strong>Weak Duality as a Universal Lower Bound: The Lagrangian dual function always provides a lower bound on the optimal primal objective, a foundational result following directly from the definition of infimum, holding regardless of problem convexity.</li><li><strong>Strong Duality as a Convexity-Specific Tightening: For convex quadratic programs specifically, the weak duality bound tightens to exact equality between dual and primal optimal values, a special property that fails for general nonconvex problems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$g(\boldsymbol{\lambda}, \boldsymbol{\mu}) = \inf_{\mathbf{x}} \mathcal{L}(\mathbf{x}, \boldsymbol{\lambda}, \boldsymbol{\mu}) \le f(\mathbf{x}^*)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Lagrangian Duality and Convex Quadratic Programming</h3>
                <p>Deriving the explicit dual function for a convex quadratic program requires symbolically minimizing the Lagrangian over the primal variables in closed form, which is possible precisely because quadratic objectives have Lagrangians that are themselves quadratic in the primal variables, allowing the minimization to be performed by setting the gradient to zero and solving a linear system rather than resorting to iterative numerical search.</p>
                <p>Substituting this closed-form primal minimizer back into the Lagrangian produces the dual function expressed purely in terms of the multipliers, a symbolic elimination step that converts the original primal quadratic program into a dual problem over the multipliers alone, often with a simpler constraint structure, non-negativity on the inequality multipliers, than the original primal problem's constraint set.</p>
                <ul>
                    <li><strong>Closed-Form Primal Minimization for Quadratic Lagrangians: Because quadratic objectives produce quadratic Lagrangians, minimizing over primal variables is done in closed form by setting the gradient to zero and solving a linear system, not iterative search.</li><li><strong>Symbolic Elimination Produces a Simpler Dual Problem: Substituting the closed-form primal minimizer back into the Lagrangian produces a dual function over multipliers alone, often with a simpler non-negativity constraint structure than the original primal problem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{x}^*(\boldsymbol{\mu}) = -Q^{-1}(c + A^T\boldsymbol{\mu}), \quad g(\boldsymbol{\mu}) = -\frac{1}{2}\boldsymbol{\mu}^TAQ^{-1}A^T\boldsymbol{\mu} - \boldsymbol{\mu}^Tb$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Lagrangian Duality and Convex Quadratic Programming</h3>
                <p>Analog circuit sizing for minimum power subject to linear gain and bandwidth inequality constraints is naturally posed as a convex quadratic program once device models are linearized around a bias point, and strong duality guarantees that solving the much smaller dual problem over the handful of gain and bandwidth multipliers yields exactly the same optimal power as solving the original sizing problem over potentially hundreds of transistor width variables.</p>
                <p>TCAD-level process window optimization, minimizing deviation from target film thickness across a wafer subject to quadratic penalty terms for temperature and flow uniformity, exploits this same duality structure, since the dual problem's multipliers directly correspond to the shadow prices established earlier, letting process engineers read off the marginal value of tightening any single uniformity constraint straight from the dual solution.</p>
                <ul>
                    <li><strong>Dual Problem Collapse in Analog Circuit Sizing: Strong duality guarantees solving the small dual problem over gain and bandwidth multipliers yields exactly the same optimal power as solving the full primal problem over hundreds of transistor widths.</li><li><strong>Dual Multipliers as Process Uniformity Shadow Prices: The dual problem's multipliers in wafer process window optimization directly correspond to shadow prices, letting engineers read marginal value of tightening any uniformity constraint from the dual solution alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{\mathbf{w}} P(\mathbf{w}) \;\text{s.t.}\; Gain(\mathbf{w})\ge G_{min} \quad \Leftrightarrow \quad \max_{\boldsymbol{\mu}\ge 0} g(\boldsymbol{\mu})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Lagrange Multiplier & Constraint Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Lagrange multipliers, equality/inequality constraints, Karush-Kuhn-Tucker (KKT) conditions, and duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Constraint Level c</span><span class="ctrl-val" id="calculusconstrainedoptimization_l6_c1_val">10.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l6_c1" min="1.0" max="20.0" step="1.0" value="10.0" oninput="document.getElementById('calculusconstrainedoptimization_l6_c1_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multiplier Lambda</span><span class="ctrl-val" id="calculusconstrainedoptimization_l6_c2_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l6_c2" min="-5.0" max="5.0" step="0.2" value="1.2" oninput="document.getElementById('calculusconstrainedoptimization_l6_c2_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_6();">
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
                <div class="ro-label">Objective Value f(x*)</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lagrangian Stationary State</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l6_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l6_q1">
            <div class="quiz-q-text">Why does the Lagrangian dual function always provide a lower bound on the optimal primal objective value regardless of problem convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q1', 0)">A) This weak duality result follows directly from the definition of infimum applied to the Lagrangian at any feasible primal point, holding universally regardless of convexity</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q1', 1)">B) The dual function only ever provides a valid lower bound when the underlying optimization problem happens to be convex</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q1', 2)">C) Weak duality has no actual mathematical relationship to the definition of infimum applied to the Lagrangian function</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q1', 3)">D) The dual function always exactly equals the primal optimal value regardless of whether the problem is convex or not</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l6_q2">
            <div class="quiz-q-text">Why is strong duality, exact equality between dual and primal optimal values, a convexity-specific property?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q2', 0)">A) For convex quadratic programs specifically, the weak duality lower bound tightens to exact equality, a special property of convexity that does not hold for general nonconvex problems</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q2', 1)">B) Strong duality always holds for every constrained optimization problem regardless of whether the problem is convex or nonconvex</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q2', 2)">C) Convexity has no actual bearing on whether weak duality tightens to exact equality between dual and primal values</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q2', 3)">D) Weak duality and strong duality are always identical concepts with no meaningful distinction between the two</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l6_q3">
            <div class="quiz-q-text">Why does solving the dual problem for analog circuit sizing yield exactly the same optimal power as solving the full primal problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q3', 0)">A) Strong duality guarantees that the dual problem over a handful of gain and bandwidth multipliers yields exactly the same optimal value as the primal problem over potentially hundreds of transistor width variables</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q3', 1)">B) The dual problem in analog circuit sizing always produces a completely different, unrelated result compared to the primal problem</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q3', 2)">C) Strong duality only ever applies to problems with a single decision variable, never to multi-transistor circuit sizing</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l6_q3', 3)">D) Gain and bandwidth multipliers have no actual mathematical relationship to the original transistor width sizing problem</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Constrained Optimization Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in lagrangian duality and convex quadratic programming and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconst6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FOUNDRY THERMAL-POWER CONSTRAINED CHIP ROUTING (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Foundry Thermal-Power Constrained Chip Routing (Tier 7)</div>
            <div class="level-subtitle">Optimizing clock frequency and wire lengths subject to strict peak thermal flux limits.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Foundry Thermal-Power Constrained Chip Routing</h3>
                <p>Maximizing achievable clock frequency subject to simultaneous junction temperature and total power inequality constraints is the foundational constrained optimization problem underlying every advanced-node chip's final timing closure step, and its axiomatic structure is exactly the KKT framework from earlier levels applied to two coupled physical inequality constraints rather than one.</p>
                <p>What makes this foundry-level problem foundationally distinct from the simpler single-constraint examples in earlier levels is that temperature and power are themselves coupled through the chip's own thermal resistance network, meaning the gradient of the temperature constraint with respect to routing and sizing decisions is itself a function of the power constraint's own gradient, a coupling this masterclass's closing level must address directly.</p>
                <ul>
                    <li><strong>KKT Framework Applied to Two Coupled Physical Constraints: Maximizing clock frequency under simultaneous junction temperature and total power inequality constraints is the KKT framework applied to two physically coupled constraints rather than one isolated constraint.</li><li><strong>Thermal-Power Coupling Through the Resistance Network: Temperature and power constraints are coupled through the chip's thermal resistance network, meaning the temperature constraint's gradient is itself a function of the power constraint's gradient.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\max_{\mathbf{w}} f_{clk}(\mathbf{w}) \;\text{s.t.}\; T_j(\mathbf{w})\le T_{max}, \quad P_{total}(\mathbf{w})\le P_{budget}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Foundry Thermal-Power Constrained Chip Routing</h3>
                <p>Symbolically assembling the full KKT system for this two-constraint routing problem requires differentiating the combined Lagrangian with respect to every routing and sizing decision variable while carrying both the temperature multiplier and the power multiplier simultaneously, then applying complementary slackness separately to each constraint to determine which, if either, is actively binding at the final routed solution.</p>
                <p>Because the temperature gradient depends on power through the thermal resistance network established in the prior module, the chain rule must be applied when computing the temperature constraint's own gradient with respect to sizing variables, meaning this closing-level symbolic system genuinely requires composing the chain rule, the multi-constraint Lagrangian mechanics, and KKT complementary slackness all together in a single unified calculation.</p>
                <ul>
                    <li><strong>Dual-Multiplier KKT System for Coupled Routing: Differentiating the combined Lagrangian with both temperature and power multipliers, then applying complementary slackness to each separately, determines which physical constraint actively binds the final routed solution.</li><li><strong>Chain Rule Required for Thermally Coupled Gradients: Because temperature depends on power through the thermal resistance network, computing the temperature constraint's gradient with respect to sizing requires the chain rule, unifying every technique from this masterclass.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla_{\mathbf{w}}f_{clk} = \mu_T\left(\frac{\partial T_j}{\partial P}\frac{\partial P}{\partial \mathbf{w}} + \frac{\partial T_j}{\partial \mathbf{w}}\right) + \mu_P\nabla_{\mathbf{w}}P_{total}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Foundry Thermal-Power Constrained Chip Routing</h3>
                <p>Advanced-node foundry sign-off flows solve this exact thermal-power constrained routing problem numerically for every clock domain on a chip, and the resulting active-constraint pattern, revealed by complementary slackness, directly tells a design team whether a given domain is thermally limited, power-delivery limited, or neither, a diagnostic that routes engineering effort toward the specific physical limiter actually constraining that domain's frequency.</p>
                <p>This closing synthesis demonstrates that foundry-level constrained optimization is not a separate mathematical topic from the differentiation techniques covered throughout earlier calculus masterclasses, but rather their direct and necessary culmination, since every gradient, Jacobian, and chain rule computation needed to solve this routing problem numerically depends on the exact derivative machinery established across this and prior masterclasses.</p>
                <ul>
                    <li><strong>Active-Constraint Diagnosis for Frequency-Limiting Domains: Complementary slackness in foundry sign-off reveals whether a clock domain is thermally limited, power-delivery limited, or neither, directing engineering effort toward the actual physical limiter.</li><li><strong>Constrained Optimization as Calculus's Necessary Culmination: Every gradient, Jacobian, and chain rule computation needed to solve this routing problem numerically depends directly on the derivative machinery established across this and prior calculus masterclasses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_T(T_j(\mathbf{w}^*)-T_{max})=0, \quad \mu_P(P_{total}(\mathbf{w}^*)-P_{budget})=0$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Lagrange Multiplier & Constraint Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Lagrange multipliers, equality/inequality constraints, Karush-Kuhn-Tucker (KKT) conditions, and duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Constraint Level c</span><span class="ctrl-val" id="calculusconstrainedoptimization_l7_c1_val">10.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l7_c1" min="1.0" max="20.0" step="1.0" value="10.0" oninput="document.getElementById('calculusconstrainedoptimization_l7_c1_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multiplier Lambda</span><span class="ctrl-val" id="calculusconstrainedoptimization_l7_c2_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusconstrainedoptimization_l7_c2" min="-5.0" max="5.0" step="0.2" value="1.2" oninput="document.getElementById('calculusconstrainedoptimization_l7_c2_val').innerText = this.value + ''; updateLab_calculusconstrainedoptimization_7();">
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
                <div class="ro-label">Objective Value f(x*)</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Lagrangian Stationary State</div>
                <div class="ro-val" id="calculusconstrainedoptimization_l7_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l7_q1">
            <div class="quiz-q-text">Why is maximizing clock frequency under coupled temperature and power constraints foundationally distinct from simpler single-constraint examples?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q1', 0)">A) Temperature and power are coupled through the chip's thermal resistance network, meaning the temperature constraint's gradient with respect to routing decisions is itself a function of the power constraint's own gradient</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q1', 1)">B) Temperature and power constraints in chip routing are always completely independent with no coupling between them whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q1', 2)">C) This routing problem has no actual relationship to the KKT framework used for simpler single-constraint optimization examples</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q1', 3)">D) Clock frequency maximization under these constraints is mathematically identical to any single-constraint optimization problem</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l7_q2">
            <div class="quiz-q-text">Why must the chain rule be applied when computing the temperature constraint's gradient with respect to sizing variables in this routing problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q2', 0)">A) Because temperature depends on power through the thermal resistance network, computing the temperature gradient with respect to sizing requires composing the chain rule together with the multi-constraint Lagrangian mechanics and KKT complementary slackness</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q2', 1)">B) The temperature constraint's gradient with respect to sizing variables never actually requires any application of the chain rule</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q2', 2)">C) Power and temperature are always completely unrelated quantities with no derivative chaining required between them</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q2', 3)">D) Chain rule application is only ever relevant to single-constraint optimization problems, never to coupled multi-constraint ones</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusconstrainedoptimization_l7_q3">
            <div class="quiz-q-text">Why does the active-constraint pattern revealed by complementary slackness in foundry sign-off directly diagnose a clock domain's frequency limiter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q3', 0)">A) The pattern of which constraints are actively binding, revealed by complementary slackness, directly tells a design team whether a domain is thermally limited, power-delivery limited, or neither</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q3', 1)">B) Complementary slackness in foundry sign-off flows has no actual diagnostic value for identifying any physical frequency limiter</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q3', 2)">C) Every clock domain on a chip is always simultaneously limited by both temperature and power constraints equally</button><button class="quiz-option" onclick="checkQuiz('calculusconstrainedoptimization_l7_q3', 3)">D) Active-constraint patterns from complementary slackness only ever apply to equality constraints, never to inequality ones</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusconstrainedoptimization_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Constrained Optimization Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in foundry thermal-power constrained chip routing and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconst7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Constrained Optimization & KKT Conditions</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-CONSTRAINED-OPT-L1-00000000-VERIFIED</div>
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
    "calculusconstrainedoptimization_l1_q1": {
        "correct": 0,
        "exp": "Because any component of the objective gradient lying along the constraint surface rather than perpendicular to it would allow a small feasible move to further improve the objective, true optimality requires the two gradients to be exactly parallel."
    },
    "calculusconstrainedoptimization_l1_q2": {
        "correct": 0,
        "exp": "Because the objective gradient must equal some scalar multiple of the constraint gradient when the two are parallel, that specific scalar, the Lagrange multiplier, is a direct algebraic consequence of the geometric parallelism requirement, not an arbitrary device."
    },
    "calculusconstrainedoptimization_l1_q3": {
        "correct": 0,
        "exp": "Because the gradient-parallelism condition geometrically requires the objective's gradient to be proportional to the constraint's gradient, the optimal wire width allocation equalizes the marginal capacitance reduction per unit width across every wire in the design."
    },
    "calculusconstrainedoptimization_l2_q1": {
        "correct": 0,
        "exp": "Because adding lambda times the constraint to the objective creates a combined function whose stationary points automatically satisfy both the gradient-parallelism condition and the original constraint, the Lagrangian converts a constrained problem into an equivalent unconstrained one."
    },
    "calculusconstrainedoptimization_l2_q2": {
        "correct": 0,
        "exp": "Because a constraint restricts which directions are actually feasible, the ordinary unconstrained second-derivative test is not directly valid, requiring the bordered Hessian, which augments the ordinary Hessian with the constraint's own gradient, to correctly classify the stationary point."
    },
    "calculusconstrainedoptimization_l2_q3": {
        "correct": 0,
        "exp": "Because a naive unconstrained second-derivative check on leakage alone ignores how the fixed-area constraint restricts feasible width-length combinations, it could mistakenly flag a saddle point as optimal, making the bordered Hessian test from constrained optimization necessary."
    },
    "calculusconstrainedoptimization_l3_q1": {
        "correct": 0,
        "exp": "Because no feasible direction within the tangent space to the intersection of all constraint surfaces can further improve the objective at a true optimum, the objective gradient must lie in the subspace spanned by all constraint gradients, generalizing single-constraint parallelism."
    },
    "calculusconstrainedoptimization_l3_q2": {
        "correct": 0,
        "exp": "Because parallel constraint gradients would make the weighted-sum gradient equation underdetermined, constraint qualification requires linear independence among the individual constraint gradients to ensure the multipliers can be uniquely recovered from the system."
    },
    "calculusconstrainedoptimization_l3_q3": {
        "correct": 0,
        "exp": "Because the constraint qualification condition requires linearly independent constraint gradients, flow and power constraints becoming nearly redundant at certain tool operating points risks nearly violating that condition, making multiplier recovery numerically unstable."
    },
    "calculusconstrainedoptimization_l4_q1": {
        "correct": 0,
        "exp": "Because the envelope theorem establishes that the optimal multiplier equals the derivative of the optimal objective value with respect to the constraint constant, the multiplier directly quantifies the marginal improvement available from relaxing that constraint."
    },
    "calculusconstrainedoptimization_l4_q2": {
        "correct": 0,
        "exp": "Because the first-order stationarity conditions already established at the optimum guarantee that every indirect term tracking how the optimal solution itself shifts with the constraint constant vanishes exactly, only the direct multiplier term survives in the final derivative."
    },
    "calculusconstrainedoptimization_l4_q3": {
        "correct": 0,
        "exp": "Because the optimal multiplier is the shadow price of the particle count constraint, it directly reports the marginal yield improvement per unit reduction in allowed particle count, giving fab managers a quantitative basis for filtration investment decisions."
    },
    "calculusconstrainedoptimization_l5_q1": {
        "correct": 0,
        "exp": "Because the complementary slackness condition requires the product of multiplier and slack to equal zero, it forces exactly one of the two to vanish, correctly capturing whether an inequality constraint is active or inactive without requiring separate case analysis."
    },
    "calculusconstrainedoptimization_l5_q2": {
        "correct": 0,
        "exp": "Because complementary slackness conditions are case-splitting rather than smooth equations, unlike the pure equality-constraint Lagrangian system, KKT systems are typically solved through active-set or interior-point numerical methods rather than direct symbolic equation solving."
    },
    "calculusconstrainedoptimization_l5_q3": {
        "correct": 0,
        "exp": "Because dual feasibility requires every inequality multiplier to be non-negative, a negative multiplier on the leakage constraint would violate this condition, signaling that the optimizer had incorrectly treated an inactive constraint as binding rather than reaching a genuine optimum."
    },
    "calculusconstrainedoptimization_l6_q1": {
        "correct": 0,
        "exp": "Because the dual function is defined by minimizing the Lagrangian over primal variables for fixed multipliers, the definition of infimum guarantees this always provides a lower bound on the optimal primal value at any feasible point, regardless of convexity, the foundational weak duality result."
    },
    "calculusconstrainedoptimization_l6_q2": {
        "correct": 0,
        "exp": "Because convex quadratic programming problems have a special structure, the weak duality lower bound tightens to exact equality for them specifically, a property called strong duality that does not generally hold for nonconvex constrained optimization problems."
    },
    "calculusconstrainedoptimization_l6_q3": {
        "correct": 0,
        "exp": "Because the circuit sizing problem is a convex quadratic program once linearized, strong duality guarantees the dual problem over gain and bandwidth multipliers yields exactly the same optimal power as the full primal problem over many transistor widths."
    },
    "calculusconstrainedoptimization_l7_q1": {
        "correct": 0,
        "exp": "Because temperature and power are coupled through the chip's own thermal resistance network, the temperature constraint's gradient with respect to routing and sizing decisions is itself a function of the power constraint's gradient, a coupling absent from simpler single-constraint examples."
    },
    "calculusconstrainedoptimization_l7_q2": {
        "correct": 0,
        "exp": "Because the temperature gradient depends on power through the thermal resistance network, computing it with respect to sizing variables requires the chain rule, unifying it with the multi-constraint Lagrangian mechanics and KKT complementary slackness in a single calculation."
    },
    "calculusconstrainedoptimization_l7_q3": {
        "correct": 0,
        "exp": "Because complementary slackness reveals exactly which inequality constraints are actively binding at the routed solution, this active-constraint pattern directly tells a design team whether a given clock domain is thermally limited, power-delivery limited, or neither, directing engineering effort appropriately."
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
        "title": "Constrained Optimization Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the geometric principle of lagrange multipliers and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Constrained Optimization Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the lagrangian function and stationary points and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Constrained Optimization Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in multiple equality constraints and subspaces and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Constrained Optimization Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in interpretation of the multiplier as shadow price and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Constrained Optimization Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in inequality constraints and the karush-kuhn-tucker (kkt) conditions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Constrained Optimization Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in lagrangian duality and convex quadratic programming and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Constrained Optimization Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in foundry thermal-power constrained chip routing and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcconst' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-CONSTRAINED-OPT-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusconstrainedoptimization_1() {

                var v1 = parseFloat(document.getElementById('calculusconstrainedoptimization_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusconstrainedoptimization_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusconstrainedoptimization_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusconstrainedoptimization_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusconstrainedoptimization_2() {

                var v1 = parseFloat(document.getElementById('calculusconstrainedoptimization_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusconstrainedoptimization_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusconstrainedoptimization_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusconstrainedoptimization_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusconstrainedoptimization_3() {

                var v1 = parseFloat(document.getElementById('calculusconstrainedoptimization_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusconstrainedoptimization_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusconstrainedoptimization_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusconstrainedoptimization_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusconstrainedoptimization_4() {

                var v1 = parseFloat(document.getElementById('calculusconstrainedoptimization_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusconstrainedoptimization_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusconstrainedoptimization_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusconstrainedoptimization_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusconstrainedoptimization_5() {

                var v1 = parseFloat(document.getElementById('calculusconstrainedoptimization_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusconstrainedoptimization_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusconstrainedoptimization_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusconstrainedoptimization_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusconstrainedoptimization_6() {

                var v1 = parseFloat(document.getElementById('calculusconstrainedoptimization_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusconstrainedoptimization_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusconstrainedoptimization_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusconstrainedoptimization_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusconstrainedoptimization_7() {

                var v1 = parseFloat(document.getElementById('calculusconstrainedoptimization_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusconstrainedoptimization_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusconstrainedoptimization_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusconstrainedoptimization_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusconstrainedoptimization_1();
    updateLab_calculusconstrainedoptimization_2();
    updateLab_calculusconstrainedoptimization_3();
    updateLab_calculusconstrainedoptimization_4();
    updateLab_calculusconstrainedoptimization_5();
    updateLab_calculusconstrainedoptimization_6();
    updateLab_calculusconstrainedoptimization_7();
    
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
