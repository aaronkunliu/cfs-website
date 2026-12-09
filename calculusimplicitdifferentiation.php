<?php
// CFS Implicit Differentiation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Implicit Differentiation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Implicit Differentiation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Some relationships define variables indirectly: F(x,y)=0. Implicit differentiation determines dy/dx without solving explicitly for y, supporting level sets and orthogonal trajectories.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusimplicitdifferentiation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Implicit Differentiation | CFS Masterclasses">
    <meta property="og:description" content="Some relationships define variables indirectly: F(x,y)=0. Implicit differentiation determines dy/dx without solving explicitly for y, supporting level sets and orthogonal trajectories.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusimplicitdifferentiation.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusimplicitdifferentiation.php" style="color: #76b900; font-weight: 700;">Implicit Differentiation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Level Curves, Implicit Slopes & Constraints
    </div>
    <h1>Implicit Differentiation</h1>
    <p>Some relationships define variables indirectly: F(x,y)=0. Implicit differentiation determines dy/dx without solving explicitly for y, supporting level sets and orthogonal trajectories.</p>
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

<!-- LEVEL 1: EXPLICIT VS IMPLICIT RELATIONSHIPS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Explicit vs Implicit Relationships (Tier 1)</div>
            <div class="level-subtitle">Contrasting y=f(x) with implicit equations F(x,y)=0 where y cannot be easily isolated.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Explicit vs Implicit Relationships</h3>
                <p>An explicit relationship directly expresses one variable, like y, as a formula entirely in terms of the other, while an implicit relationship instead states an equation both variables satisfy together, without ever isolating either one on its own side of the equation.</p>
                <p>Many implicit relationships genuinely cannot be converted into explicit form at all, since solving for y explicitly may require a formula too complicated to write down or may not exist as a single-valued function over the relationship's entire domain.</p>
                <ul>
                    <li>Direct Formula vs. Joint Equation: Expressing y directly as a formula versus stating an equation both variables satisfy together.</li><li>No-Isolation Structure: Never isolating either variable on its own side of the equation in implicit form.</li><li>Genuine Non-Convertibility: Recognizing many implicit relationships genuinely cannot be converted into explicit form at all.</li><li>Domain-Wide Single-Valuedness Failure: Failing to exist as a single-valued explicit function over the entire domain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} x^2 + y^2 = 25 \ \text{(implicit)} \\ y = \pm\sqrt{25 - x^2} \ \text{(two explicit branches)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Explicit vs Implicit Relationships</h3>
                <p>Quantitatively recognizing when a relationship is genuinely implicit versus merely written implicitly but easily solvable means attempting the algebraic isolation first, since some apparently implicit equations do admit a straightforward explicit form once properly rearranged.</p>
                <p>Distinguishing a relationship that defines a genuine function from one that defines a more general curve, like a full circle which fails the vertical line test, is the operator-mechanics skill that determines whether implicit differentiation's results describe one function or a family of function branches.</p>
                <ul>
                    <li>Algebraic Isolation Attempt: Attempting algebraic isolation first to check if a relationship is genuinely implicit or easily solvable.</li><li>Apparent-vs-Genuine Implicitness: Distinguishing apparently implicit equations that do admit a straightforward explicit form.</li><li>Function-vs-Curve Distinction: Distinguishing a relationship defining a genuine function from one defining a more general curve.</li><li>Branch-Family Interpretation: Determining whether results describe one function or a family of function branches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} x^3 + y = 5 \implies y = 5 - x^3 \\ x^5 + y^5 + xy = 3 \ \text{(no closed form for } y) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Explicit vs Implicit Relationships</h3>
                <p>Semiconductor device equations frequently relate current and voltage implicitly, since a transistor's full current-voltage relationship across all operating regimes often cannot be solved explicitly for current as a clean closed-form function of voltage alone.</p>
                <p>Recognizing when a device model is genuinely implicit, rather than merely complicated but explicit, directly determines whether a TCAD solver must use an iterative numerical technique or can instead evaluate a direct closed-form explicit formula, a choice with real computational performance consequences.</p>
                <ul>
                    <li>Implicit Current-Voltage Relations: Relating current and voltage implicitly in full transistor device equations.</li><li>Unsolvable-for-Current Reality: Failing to solve explicitly for current as a clean closed-form function of voltage alone.</li><li>Solver-Choice Determination: Determining whether a TCAD solver must use iterative numerical techniques or direct evaluation.</li><li>Real Performance Consequences: Carrying real computational performance consequences from this genuinely-implicit recognition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I_D = I_0\left(e^{(V_{GS} - I_D R_s)/nV_T} - 1\right) \\ \text{(} I_D \text{ appears on both sides)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Implicit Curve & Tangent Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying implicit function theorem, level curves, implicit derivatives, and orthogonal curves conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radius parameter r</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l1_c1_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l1_c1" min="1.0" max="10.0" step="0.5" value="5.0" oninput="document.getElementById('calculusimplicitdifferentiation_l1_c1_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coordinate x_0</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l1_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l1_c2" min="-4.0" max="4.0" step="0.2" value="3.0" oninput="document.getElementById('calculusimplicitdifferentiation_l1_c2_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_1();">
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
                <div class="ro-label">Implicit Slope dy/dx</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curve Geometry</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l1_q1">
            <div class="quiz-q-text">Why is $x^2 + y^2 = 25$ called an implicit relation rather than a function $y(x)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q1', 0)">A) Because for most $x$ it gives two values of $y$, so $y$ is not a single function of $x$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q1', 1)">B) Because it is linear.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q1', 2)">C) Because $x$ is not defined.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q1', 3)">D) Because it has no solutions.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l1_q2">
            <div class="quiz-q-text">Which equation cannot be solved for $y$ in closed form?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q2', 0)">A) $2x - y = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q2', 1)">B) $x^5 + y^5 + xy = 3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q2', 2)">C) $y - x^2 = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q2', 3)">D) $x^3 + y = 5$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l1_q3">
            <div class="quiz-q-text">Why is a diode or MOSFET model with series resistance an implicit equation for $I_D$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q3', 0)">A) Because voltage is unknown.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q3', 1)">B) Because current is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q3', 2)">C) Because $I_D$ appears both outside and inside the exponential through the $I_D R_s$ voltage drop.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l1_q3', 3)">D) Because resistance is zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Implicit Differentiation Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in explicit vs implicit relationships and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpli1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE CHAIN RULE APPLIED TO DEPENDENT VARIABLES (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Chain Rule Applied to Dependent Variables (Tier 2)</div>
            <div class="level-subtitle">Treating y as an implicit function of x and applying d/dx[g(y)] = g'(y) dy/dx.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Chain Rule Applied to Dependent Variables</h3>
                <p>Implicit differentiation applies the ordinary chain rule to every term containing the dependent variable y, treating y as an unspecified function of x and therefore multiplying by dy/dx every time the chain rule passes through a y-term during differentiation.</p>
                <p>This chain-rule bookkeeping is the single conceptual leap implicit differentiation requires beyond ordinary differentiation, since every other differentiation rule, power rule, product rule, remains exactly the same, only now applied while tracking this extra dy/dx factor through each y-containing term.</p>
                <ul>
                    <li>Chain Rule on Dependent Variable: Applying the chain rule to every term containing y, treating y as an unspecified function of x.</li><li>Automatic dy/dx Multiplication: Multiplying by dy/dx every time the chain rule passes through a y-term.</li><li>Single Conceptual Leap: Requiring this single conceptual leap beyond ordinary differentiation, nothing else fundamentally new.</li><li>Unchanged Other Rules: Keeping power rule and product rule exactly the same, just tracking the extra dy/dx factor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}\,y^2 = 2y\,\frac{dy}{dx}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Chain Rule Applied to Dependent Variables</h3>
                <p>Quantitatively solving for dy/dx after implicit differentiation means collecting every term containing dy/dx onto one side of the equation and every other term onto the opposite side, then factoring out dy/dx and dividing to isolate it explicitly.</p>
                <p>This algebraic isolation step is where most computational errors at this level actually occur, not in the differentiation itself, making careful term-by-term bookkeeping during the collection-and-factoring process the genuinely critical skill this level's quantitative practice builds.</p>
                <ul>
                    <li>Term Collection by Side: Collecting every dy/dx-containing term onto one side and every other term onto the opposite side.</li><li>Factor-and-Divide Isolation: Factoring out dy/dx and dividing to isolate it explicitly after collection.</li><li>Algebraic Step as Error Source: Identifying the algebraic isolation step, not the differentiation itself, as the main error source.</li><li>Critical Bookkeeping Skill: Building careful term-by-term bookkeeping during collection and factoring as the critical skill.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} x^2 + y^2 = 25 \implies 2x + 2y\,y' = 0 \\ \implies y' = -\frac{x}{y} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Chain Rule Applied to Dependent Variables</h3>
                <p>TCAD device equations relating current and voltage implicitly require implicit differentiation to compute small-signal parameters like transconductance, the rate of change of current with respect to gate voltage, without ever needing to first solve the device equation explicitly for current.</p>
                <p>This implicit-differentiation-based parameter extraction is computationally valuable specifically because it avoids the numerically expensive step of solving the full implicit device equation explicitly, instead extracting the needed derivative information directly from the equation's own implicit structure.</p>
                <ul>
                    <li>Small-Signal Parameter Computation: Computing parameters like transconductance via implicit differentiation of device equations.</li><li>No-Explicit-Solve Requirement: Avoiding the need to first solve the device equation explicitly for current.</li><li>Computational Value: Avoiding the numerically expensive step of solving the full implicit equation explicitly.</li><li>Direct Structural Extraction: Extracting needed derivative information directly from the equation's own implicit structure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} g_m = \frac{dI_D}{dV_{GS}} = -\frac{\partial F/\partial V_{GS}}{\partial F/\partial I_D} \\ \text{(from } F(I_D, V_{GS}) = 0) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Implicit Curve & Tangent Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying implicit function theorem, level curves, implicit derivatives, and orthogonal curves conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radius parameter r</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l2_c1_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l2_c1" min="1.0" max="10.0" step="0.5" value="5.0" oninput="document.getElementById('calculusimplicitdifferentiation_l2_c1_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coordinate x_0</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l2_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l2_c2" min="-4.0" max="4.0" step="0.2" value="3.0" oninput="document.getElementById('calculusimplicitdifferentiation_l2_c2_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_2();">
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
                <div class="ro-label">Implicit Slope dy/dx</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curve Geometry</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l2_q1">
            <div class="quiz-q-text">What is $\frac{d}{dx}(y^3)$ when $y$ depends on $x$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q1', 0)">A) $3x^2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q1', 1)">B) $y^3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q1', 2)">C) $3y^2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q1', 3)">D) $3y^2\,\frac{dy}{dx}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l2_q2">
            <div class="quiz-q-text">For $x^2 + y^2 = 25$, what is $\frac{dy}{dx}$ at $(3, -4)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q2', 0)">A) $\frac{3}{4}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q2', 1)">B) $\frac{4}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q2', 2)">C) $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q2', 3)">D) $-\frac{3}{4}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l2_q3">
            <div class="quiz-q-text">How can $g_m = \frac{dI_D}{dV_{GS}}$ be found from an implicit model $F(I_D, V_{GS}) = 0$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q3', 0)">A) It cannot.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q3', 1)">B) $g_m = -\frac{\partial F/\partial V_{GS}}{\partial F/\partial I_D}$, without solving for $I_D$ explicitly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q3', 2)">C) By setting $V_{GS} = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l2_q3', 3)">D) By integrating $F$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Implicit Differentiation Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the chain rule applied to dependent variables and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpli2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: HIGHER-ORDER IMPLICIT DERIVATIVES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Higher-Order Implicit Derivatives (Tier 3)</div>
            <div class="level-subtitle">Differentiating implicit first derivatives to find d^2y/dx^2 and concavity along implicit curves.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Higher-Order Implicit Derivatives</h3>
                <p>Higher-order implicit derivatives extend implicit differentiation to find the second derivative of y with respect to x, a process that requires differentiating the first implicit derivative result a second time, itself still an implicit expression containing both x, y, and dy/dx.</p>
                <p>This second differentiation pass requires substituting the already-known first-derivative expression back into the result at the appropriate step, since the second derivative's final formula typically still contains the first derivative as an intermediate quantity that must be resolved.</p>
                <ul>
                    <li>Second-Derivative Extension: Extending implicit differentiation to find the second derivative of y with respect to x.</li><li>Differentiating an Implicit Result: Differentiating the first implicit derivative result a second time, itself still implicit.</li><li>Back-Substitution Requirement: Requiring substitution of the already-known first-derivative expression back into the result.</li><li>Intermediate Quantity Resolution: Resolving the first derivative as an intermediate quantity still present in the final formula.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} y'' = \frac{d}{dx}\left(-\frac{x}{y}\right) = -\frac{y - x\,y'}{y^2} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Higher-Order Implicit Derivatives</h3>
                <p>Quantitatively computing the second implicit derivative means applying the quotient rule to the first derivative's own formula, since the first implicit derivative is typically itself a ratio of x and y terms, and then substituting the known first-derivative expression wherever it reappears.</p>
                <p>Simplifying the resulting second-derivative expression fully, often by clearing fractions and using the original implicit equation to eliminate remaining y-dependence, is the final operator-mechanics step that produces a clean, usable second-derivative formula.</p>
                <ul>
                    <li>Quotient Rule Application: Applying the quotient rule to the first derivative's own ratio-form formula.</li><li>Recurring Substitution: Substituting the known first-derivative expression wherever it reappears in the computation.</li><li>Full Simplification Step: Simplifying the resulting expression fully by clearing fractions.</li><li>Original-Equation Elimination: Using the original implicit equation to eliminate remaining y-dependence for a clean final formula.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} y'' = -\frac{y + x^2/y}{y^2} = -\frac{x^2 + y^2}{y^3} \\ = -\frac{25}{y^3} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Higher-Order Implicit Derivatives</h3>
                <p>Device curvature analysis in TCAD models, such as characterizing how sharply a device's implicit current-voltage relationship bends near a transition region, requires exactly this second implicit derivative technique applied directly to the device equation without first solving it explicitly.</p>
                <p>This capability matters because many physically important device characteristics, like identifying where a transition region's curvature is most extreme, depend on second-derivative information that would otherwise require an impractical explicit solve before any curvature analysis could even begin.</p>
                <ul>
                    <li>Device Curvature Characterization: Characterizing how sharply an implicit current-voltage relationship bends near a transition region.</li><li>Direct Equation Application: Applying second implicit differentiation directly to the device equation without an explicit solve.</li><li>Physically Important Dependency: Depending many important device characteristics on this second-derivative information.</li><li>Avoided Impractical Explicit Solve: Avoiding an otherwise impractical explicit solve before curvature analysis could begin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d^2 I_D}{dV_{GS}^2} \ \text{from differentiating } F = 0 \text{ twice} \\ \text{(no explicit } I_D(V_{GS}) \text{ needed)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Implicit Curve & Tangent Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying implicit function theorem, level curves, implicit derivatives, and orthogonal curves conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radius parameter r</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l3_c1_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l3_c1" min="1.0" max="10.0" step="0.5" value="5.0" oninput="document.getElementById('calculusimplicitdifferentiation_l3_c1_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coordinate x_0</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l3_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l3_c2" min="-4.0" max="4.0" step="0.2" value="3.0" oninput="document.getElementById('calculusimplicitdifferentiation_l3_c2_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_3();">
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
                <div class="ro-label">Implicit Slope dy/dx</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curve Geometry</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l3_q1">
            <div class="quiz-q-text">When finding $y''$ by implicit differentiation, what must be substituted after differentiating $y' = -\frac{x}{y}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q1', 0)">A) $x = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q1', 1)">B) Nothing</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q1', 2)">C) The expression for $y'$, and often the original equation, to simplify</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q1', 3)">D) $y = 0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l3_q2">
            <div class="quiz-q-text">For $x^2 + y^2 = 25$, what is $y''$ at $(0, 5)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q2', 0)">A) $\frac{1}{5}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q2', 1)">B) $-5$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q2', 2)">C) $0$, because the tangent is horizontal there</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q2', 3)">D) $-\frac{1}{5}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l3_q3">
            <div class="quiz-q-text">Why are higher derivatives of implicit device equations useful for circuit simulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q3', 0)">A) Second and third derivatives such as $\frac{d^2 I_D}{dV_{GS}^2}$ set distortion and are needed for linearity analysis.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q3', 1)">B) They replace the device equation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q3', 2)">C) They lower the current.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l3_q3', 3)">D) They are not useful.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Implicit Differentiation Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in higher-order implicit derivatives and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpli3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THE IMPLICIT FUNCTION THEOREM (IFT) (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">The Implicit Function Theorem (IFT) (Tier 4)</div>
            <div class="level-subtitle">Rigorous conditions ensuring local existence of unique smooth function y = g(x) near (x_0, y_0).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of The Implicit Function Theorem (IFT)</h3>
                <p>The implicit function theorem formally states the precise conditions under which an implicit equation genuinely defines y as a differentiable function of x locally near a given point, specifically requiring the partial derivative with respect to y to be nonzero at that point.</p>
                <p>This theorem is what rigorously justifies the entire implicit differentiation technique covered earlier in this course, since it guarantees that dy/dx, as computed through implicit differentiation, genuinely corresponds to a real, well-defined local function rather than to nothing meaningful at all.</p>
                <ul>
                    <li>Formal Local Differentiability Conditions: Stating the precise conditions under which an implicit equation defines y locally.</li><li>Nonzero Partial Derivative Requirement: Requiring the partial derivative with respect to y be nonzero at the given point.</li><li>Rigorous Justification Role: Rigorously justifying the entire implicit differentiation technique covered earlier in the course.</li><li>Meaningful-Correspondence Guarantee: Guaranteeing dy/dx corresponds to a real, well-defined local function, not nothing meaningful.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} F(x_0, y_0) = 0,\quad F_y(x_0, y_0) \neq 0 \\ \implies y = g(x) \text{ locally},\quad g' = -\frac{F_x}{F_y} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Implicit Function Theorem (IFT)</h3>
                <p>Quantitatively applying the implicit function theorem means verifying the nonzero-partial-derivative condition at a specific point of interest before trusting the implicit differentiation result there, since points where this condition fails, like vertical tangent points, are exactly where the earlier implicit differentiation formulas break down.</p>
                <p>Computing the implicit derivative formula the theorem provides, negative F-sub-x over F-sub-y, gives the same result ordinary implicit differentiation produces, but now with rigorous justification for exactly which points this formula validly applies to.</p>
                <ul>
                    <li>Pre-Trust Condition Verification: Verifying the nonzero-partial-derivative condition before trusting the result at a specific point.</li><li>Vertical Tangent Breakdown: Identifying points where this condition fails, like vertical tangent points, as breakdown locations.</li><li>Same Formula, Rigorous Justification: Producing the same result as ordinary implicit differentiation but now rigorously justified.</li><li>Validity Scope Clarification: Clarifying exactly which points this formula validly applies to through the theorem's condition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} F_y(x_0, y_0) = 0 \\ \implies \text{possible vertical tangent at } (x_0, y_0) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Implicit Function Theorem (IFT)</h3>
                <p>TCAD device models rely on the implicit function theorem to formally justify that a device's implicit current-voltage relationship genuinely defines current as a well-behaved local function of voltage, a justification essential before any numerical solver attempts to track that relationship reliably.</p>
                <p>Identifying where the implicit function theorem's conditions fail within a device's operating range pinpoints exactly where a numerical solver is likely to encounter convergence difficulty, since these are precisely the points where the underlying implicit relationship itself loses well-behaved local function structure.</p>
                <ul>
                    <li>Formal Device Relationship Justification: Justifying that an implicit current-voltage relationship genuinely defines a well-behaved function.</li><li>Pre-Solver Essential Justification: Serving as an essential justification before any numerical solver attempts tracking.</li><li>Condition-Failure Pinpointing: Pinpointing exactly where a numerical solver is likely to encounter convergence difficulty.</li><li>Lost Function Structure: Identifying points where the underlying implicit relationship loses well-behaved local function structure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\partial F}{\partial I_D} \approx 0 \\ \implies \text{ill-conditioned Newton step} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Implicit Curve & Tangent Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying implicit function theorem, level curves, implicit derivatives, and orthogonal curves conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radius parameter r</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l4_c1_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l4_c1" min="1.0" max="10.0" step="0.5" value="5.0" oninput="document.getElementById('calculusimplicitdifferentiation_l4_c1_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coordinate x_0</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l4_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l4_c2" min="-4.0" max="4.0" step="0.2" value="3.0" oninput="document.getElementById('calculusimplicitdifferentiation_l4_c2_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_4();">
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
                <div class="ro-label">Implicit Slope dy/dx</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curve Geometry</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l4_q1">
            <div class="quiz-q-text">What does the implicit function theorem require to guarantee a local function $y = g(x)$ near $(x_0, y_0)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q1', 0)">A) $F_x(x_0, y_0) = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q1', 1)">B) $F_y(x_0, y_0) \neq 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q1', 2)">C) $F(x_0, y_0) \neq 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q1', 3)">D) $F$ is linear</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l4_q2">
            <div class="quiz-q-text">On $x^2 + y^2 = 25$, where does $F_y = 2y$ vanish, and what happens there?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q2', 0)">A) At the origin</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q2', 1)">B) At $(0, \pm 5)$, where the tangent is horizontal</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q2', 2)">C) At $(\pm 5, 0)$, where the tangent is vertical and $y$ is not locally a function of $x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q2', 3)">D) Nowhere</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l4_q3">
            <div class="quiz-q-text">Why does $\frac{\partial F}{\partial I_D} \approx 0$ at an operating point warn of solver trouble?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q3', 0)">A) Because it speeds up convergence.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q3', 1)">B) Because the voltage is undefined.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q3', 2)">C) Because the current becomes zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l4_q3', 3)">D) Because Newton's method divides by this derivative, so steps become huge and unstable.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Implicit Differentiation Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the implicit function theorem (ift) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpli4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: TANGENT AND NORMAL LINES TO IMPLICIT ALGEBRAIC CURVES (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Tangent and Normal Lines to Implicit Algebraic Curves (Tier 5)</div>
            <div class="level-subtitle">Calculating tangent lines to foliums, lemniscates, ellipses, and Cassini ovals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Tangent and Normal Lines to Implicit Algebraic Curves</h3>
                <p>Finding the tangent line to an implicit algebraic curve at a given point means computing the implicit derivative at that point to obtain the tangent's slope directly, then applying the standard point-slope line formula using that slope and the given point's own coordinates.</p>
                <p>The normal line, perpendicular to the tangent at the same point, has a slope that's the negative reciprocal of the tangent's slope, a relationship that lets both the tangent and normal line be constructed from the single implicit derivative computation this level's technique provides.</p>
                <ul>
                    <li>Implicit Slope Computation: Computing the implicit derivative at a point to obtain the tangent line's slope directly.</li><li>Point-Slope Formula Application: Applying the standard point-slope line formula using the computed slope and given point.</li><li>Negative Reciprocal Normal Slope: Having the normal line's slope as the negative reciprocal of the tangent's slope.</li><li>Single-Computation Dual Construction: Constructing both tangent and normal lines from the single implicit derivative computation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{tangent: } y - y_0 = m(x - x_0) \\ \text{normal slope: } -\frac{1}{m} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Tangent and Normal Lines to Implicit Algebraic Curves</h3>
                <p>Quantitatively finding tangent and normal lines at a specific point on an implicit curve means evaluating the implicit derivative formula at that point's exact coordinates, a direct substitution that produces the numerical slope value both line equations then require.</p>
                <p>Verifying the resulting tangent line's reasonableness, such as checking it's actually tangent to the curve rather than crossing through it transversally, is a valuable sanity check this level's worked examples should build as a habit before more complex curve analysis is attempted.</p>
                <ul>
                    <li>Direct Coordinate Substitution: Evaluating the implicit derivative formula at the specific point's exact coordinates.</li><li>Numerical Slope Production: Producing the numerical slope value both tangent and normal line equations require.</li><li>Reasonableness Sanity Check: Checking the resulting tangent line is actually tangent rather than crossing through transversally.</li><li>Habit-Building for Complex Analysis: Building this sanity-check habit before more complex curve analysis is attempted.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} (3, 4) \text{ on } x^2 + y^2 = 25: \\ m = -\tfrac{3}{4},\quad y - 4 = -\tfrac{3}{4}(x - 3) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Tangent and Normal Lines to Implicit Algebraic Curves</h3>
                <p>Semiconductor mask and layout design computes tangent and normal lines to implicitly-defined curve boundaries, such as a rounded corner's boundary curve, to determine correct offset distances and edge placement rules a layout design-rule-check tool must enforce.</p>
                <p>Normal-line computation specifically matters for determining the correct perpendicular offset direction when generating a spacer or guard-ring structure that must maintain uniform distance from an implicitly-curved reference boundary throughout a layout's entire design.</p>
                <ul>
                    <li>Mask Boundary Curve Computation: Computing tangent and normal lines to implicitly-defined curve boundaries like rounded corners.</li><li>Offset and Placement Rule Determination: Determining correct offset distances and edge placement rules for design-rule-check tools.</li><li>Perpendicular Offset Direction: Mattering specifically for determining the correct perpendicular offset direction via normal lines.</li><li>Uniform Distance Maintenance: Maintaining uniform distance from an implicitly-curved reference boundary throughout a layout.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \hat{\mathbf{n}} = \frac{\nabla F}{|\nabla F|} \\ \text{(offset direction for a boundary } F = 0) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Implicit Curve & Tangent Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying implicit function theorem, level curves, implicit derivatives, and orthogonal curves conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radius parameter r</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l5_c1_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l5_c1" min="1.0" max="10.0" step="0.5" value="5.0" oninput="document.getElementById('calculusimplicitdifferentiation_l5_c1_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coordinate x_0</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l5_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l5_c2" min="-4.0" max="4.0" step="0.2" value="3.0" oninput="document.getElementById('calculusimplicitdifferentiation_l5_c2_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_5();">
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
                <div class="ro-label">Implicit Slope dy/dx</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curve Geometry</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l5_q1">
            <div class="quiz-q-text">If the tangent slope at a point is $m = 2$, what is the slope of the normal line?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q1', 0)">A) $-\frac{1}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q1', 1)">B) $\frac{1}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q1', 2)">C) $2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q1', 3)">D) $-2$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l5_q2">
            <div class="quiz-q-text">What is the tangent line to $x^2 + y^2 = 25$ at $(3, 4)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q2', 0)">A) $y - 4 = \frac{3}{4}(x - 3)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q2', 1)">B) $y - 4 = -\frac{3}{4}(x - 3)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q2', 2)">C) $y = 4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q2', 3)">D) $y - 4 = \frac{4}{3}(x - 3)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l5_q3">
            <div class="quiz-q-text">A mask boundary is given implicitly by $F(x, y) = 0$. Which direction gives the outward edge offset?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q3', 0)">A) Along the $y$-axis</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q3', 1)">B) Along the tangent</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q3', 2)">C) Along $\frac{\nabla F}{|\nabla F|}$, normal to the boundary</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l5_q3', 3)">D) Along the $x$-axis</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Implicit Differentiation Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in tangent and normal lines to implicit algebraic curves and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpli5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ORTHOGONAL TRAJECTORIES AND EQUIPOTENTIAL LINES (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Orthogonal Trajectories and Equipotential Lines (Tier 6)</div>
            <div class="level-subtitle">Constructing families of curves perpendicular to given implicit level sets F(x,y)=C.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Orthogonal Trajectories and Equipotential Lines</h3>
                <p>Orthogonal trajectories are curves that intersect every member of a given family of curves at a perfect right angle, constructed by taking the negative reciprocal of the original family's implicit derivative to obtain the differential equation the orthogonal family itself must satisfy.</p>
                <p>Equipotential lines in a physical field and the field's own flow lines are a classic physical example of orthogonal trajectories, since electric field lines always cross equipotential surfaces at exactly ninety degrees, a geometric fact directly derivable from this level's orthogonal-trajectory technique.</p>
                <ul>
                    <li>Perfect Right-Angle Intersection: Intersecting every member of a given curve family at a perfect right angle.</li><li>Negative-Reciprocal Construction: Taking the negative reciprocal of the original family's implicit derivative to find the orthogonal family.</li><li>Equipotential-Field-Line Example: Illustrating orthogonal trajectories through equipotential lines and field flow lines.</li><li>Ninety-Degree Crossing Fact: Deriving the fact that field lines always cross equipotential surfaces at ninety degrees.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$m_{\text{family}}\cdot m_{\perp} = -1$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Orthogonal Trajectories and Equipotential Lines</h3>
                <p>Quantitatively finding orthogonal trajectories means first deriving the original curve family's implicit differential equation, then replacing dy/dx with its negative reciprocal, and finally solving this new differential equation to obtain the orthogonal family's own equation.</p>
                <p>This three-step procedure, differentiate, invert, re-solve, applies systematically regardless of the specific curve family involved, making orthogonal trajectory construction a reliable, repeatable technique rather than a case-by-case geometric insight.</p>
                <ul>
                    <li>Three-Step Systematic Procedure: Differentiating, inverting, and re-solving as a systematic three-step procedure.</li><li>Differential Equation Derivation: Deriving the original family's implicit differential equation as the first step.</li><li>Reciprocal Replacement: Replacing dy/dx with its negative reciprocal as the second step.</li><li>Family-Independent Reliability: Applying systematically regardless of the specific curve family, a reliable repeatable technique.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} y = cx \implies y' = \frac{y}{x} \\ \text{orthogonal: } y' = -\frac{x}{y} \implies x^2 + y^2 = C \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Orthogonal Trajectories and Equipotential Lines</h3>
                <p>Semiconductor thermal and electric field simulations compute orthogonal trajectories directly to visualize heat flow lines crossing isotherm contours at right angles, or to visualize current flow lines crossing equipotential contours at right angles throughout a device's geometry.</p>
                <p>This orthogonal-trajectory visualization gives process engineers an intuitive, physically meaningful way to read a TCAD simulation's output field, since the flow direction at any point can be inferred immediately and perpendicular to whatever contour line passes through that specific point.</p>
                <ul>
                    <li>Heat/Current Flow Visualization: Computing orthogonal trajectories to visualize heat or current flow lines crossing contours.</li><li>Right-Angle Contour Crossing: Crossing isotherm or equipotential contours at right angles throughout a device's geometry.</li><li>Intuitive Field Reading: Giving process engineers an intuitive, physically meaningful way to read a TCAD simulation's output.</li><li>Immediate Perpendicular Inference: Inferring flow direction immediately and perpendicular to whatever contour line passes through.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{E} = -\nabla\phi \perp \{\phi = \text{const}\} \\ \text{(field lines cross equipotentials at } 90^\circ) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Implicit Curve & Tangent Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying implicit function theorem, level curves, implicit derivatives, and orthogonal curves conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radius parameter r</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l6_c1_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l6_c1" min="1.0" max="10.0" step="0.5" value="5.0" oninput="document.getElementById('calculusimplicitdifferentiation_l6_c1_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coordinate x_0</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l6_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l6_c2" min="-4.0" max="4.0" step="0.2" value="3.0" oninput="document.getElementById('calculusimplicitdifferentiation_l6_c2_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_6();">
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
                <div class="ro-label">Implicit Slope dy/dx</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curve Geometry</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l6_q1">
            <div class="quiz-q-text">What is the condition for two curves to cross at right angles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q1', 0)">A) Their slopes sum to $0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q1', 1)">B) Their slopes are both zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q1', 2)">C) Their slopes are equal.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q1', 3)">D) The product of their slopes is $-1$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l6_q2">
            <div class="quiz-q-text">What are the orthogonal trajectories of the lines $y = cx$ through the origin?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q2', 0)">A) Circles $x^2 + y^2 = C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q2', 1)">B) Parabolas</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q2', 2)">C) Hyperbolas $xy = C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q2', 3)">D) Parallel lines</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l6_q3">
            <div class="quiz-q-text">In a TCAD field plot, how do electric field lines relate to equipotential contours?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q3', 0)">A) They are parallel.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q3', 1)">B) They cross at right angles, since $\mathbf{E} = -\nabla\phi$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q3', 2)">C) They never meet.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l6_q3', 3)">D) They coincide.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Implicit Differentiation Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in orthogonal trajectories and equipotential lines and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpli6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: IMPLICIT BOUNDARY CONTOURS IN PHOTOLITHOGRAPHY PROXIMITY CORRECTION (OPC) (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Implicit Boundary Contours in Photolithography Proximity Correction (OPC) (Tier 7)</div>
            <div class="level-subtitle">Extracting optical intensity contours I(x,y) - I_{\text{threshold}} = 0 for mask synthesis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Implicit Boundary Contours in Photolithography Proximity Correction (OPC)</h3>
                <p>Implicit boundary contours in photolithography optical proximity correction describe a mask feature's corrected edge as an implicitly-defined curve, since the correction needed at any point along the edge depends on neighboring feature geometry in a way that resists a simple explicit formula.</p>
                <p>This capstone application synthesizes the course's entire implicit-curve toolkit, tangent and normal line computation, implicit function theorem validity checking, and orthogonal trajectory construction, into the concrete, production-critical task of correctly shaping a lithography mask.</p>
                <ul>
                    <li>Implicit Edge Description: Describing a mask feature's corrected edge as an implicitly-defined curve in OPC.</li><li>Neighbor-Dependent Correction: Depending the needed correction at any point on neighboring feature geometry resistant to explicit formula.</li><li>Capstone Toolkit Synthesis: Synthesizing the course's entire implicit-curve toolkit into this concrete OPC application.</li><li>Production-Critical Mask Shaping: Applying this synthesis to the concrete, production-critical task of correctly shaping a mask.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$F_{\text{OPC}}(x, y) = 0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Implicit Boundary Contours in Photolithography Proximity Correction (OPC)</h3>
                <p>Quantitatively computing OPC boundary corrections means applying tangent and normal line computation from this course to determine correct local edge offsets, while using the implicit function theorem's validity conditions to flag any boundary region where the correction calculation becomes numerically unstable.</p>
                <p>This computation draws together every implicit-curve technique covered throughout this course applied simultaneously to a single real mask layout, tangent/normal geometry, higher-order curvature for sharp corners, and orthogonal offset direction for maintaining correct feature spacing.</p>
                <ul>
                    <li>Tangent/Normal-Based Offset Determination: Applying tangent and normal line computation to determine correct local edge offsets.</li><li>Validity-Condition Instability Flagging: Using the implicit function theorem's conditions to flag numerically unstable regions.</li><li>Full-Course Technique Convergence: Drawing together every implicit-curve technique from the course applied to one real layout.</li><li>Multi-Purpose Simultaneous Application: Applying tangent/normal geometry, curvature, and orthogonal offset together simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{r}' = \mathbf{r} + d\,\frac{\nabla F}{|\nabla F|} \\ \text{(edge bias along the normal)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Implicit Boundary Contours in Photolithography Proximity Correction (OPC)</h3>
                <p>Automotive-grade lithography mask qualification ultimately requires this implicit boundary correction to produce critical dimension accuracy meeting automotive specification across every mask feature and every neighboring-pattern density variation the production layout actually contains.</p>
                <p>This final capstone module closes the course's entire arc: from distinguishing explicit and implicit relationships in Tier 1 through correcting a production-qualified lithography mask boundary here, implicit differentiation becomes load-bearing infrastructure for automotive semiconductor manufacturing precision.</p>
                <ul>
                    <li>Automotive CD Accuracy Requirement: Requiring critical dimension accuracy meeting automotive specification from this correction.</li><li>Full Pattern-Density Coverage: Meeting specification across every mask feature and neighboring-pattern density variation.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's explicit-implicit distinction to this production mask correction.</li><li>Load-Bearing Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor manufacturing precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |\text{CD}_{\text{wafer}} - \text{CD}_{\text{target}}| < \delta \\ \text{across pitch, density and focus} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Implicit Curve & Tangent Solver Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying implicit function theorem, level curves, implicit derivatives, and orthogonal curves conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radius parameter r</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l7_c1_val">5.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l7_c1" min="1.0" max="10.0" step="0.5" value="5.0" oninput="document.getElementById('calculusimplicitdifferentiation_l7_c1_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coordinate x_0</span><span class="ctrl-val" id="calculusimplicitdifferentiation_l7_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusimplicitdifferentiation_l7_c2" min="-4.0" max="4.0" step="0.2" value="3.0" oninput="document.getElementById('calculusimplicitdifferentiation_l7_c2_val').innerText = this.value + ''; updateLab_calculusimplicitdifferentiation_7();">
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
                <div class="ro-label">Implicit Slope dy/dx</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Curve Geometry</div>
                <div class="ro-val" id="calculusimplicitdifferentiation_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l7_q1">
            <div class="quiz-q-text">Why is an OPC-corrected mask boundary often represented implicitly as $F(x, y) = 0$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q1', 0)">A) Because masks are circular.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q1', 1)">B) Because masks have no boundaries.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q1', 2)">C) Because a level-set representation handles complex shapes, corners and topology changes easily.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q1', 3)">D) Because explicit curves are more accurate.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l7_q2">
            <div class="quiz-q-text">How is an edge bias of distance $d$ applied to an implicit boundary?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q2', 0)">A) By shifting in $x$ only.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q2', 1)">B) By rotating the mask.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q2', 2)">C) By scaling $F$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q2', 3)">D) By moving each boundary point along $\frac{\nabla F}{|\nabla F|}$ by $d$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusimplicitdifferentiation_l7_q3">
            <div class="quiz-q-text">What qualifies an OPC-corrected mask for production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q3', 0)">A) Printed CD within tolerance of target across all pitches, pattern densities and the focus-exposure window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q3', 1)">B) The smallest number of vertices.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q3', 2)">C) Matching the design layout exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusimplicitdifferentiation_l7_q3', 3)">D) A smooth boundary on the screen.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusimplicitdifferentiation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Implicit Differentiation Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in implicit boundary contours in photolithography proximity correction (opc) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcimpli7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Implicit Manifolds & Level Curves</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-IMPLICIT-L1-00000000-VERIFIED</div>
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
    "calculusimplicitdifferentiation_l1_q1": {
        "correct": 0,
        "exp": "Solving gives $y = \\pm\\sqrt{25 - x^2}$, two branches. Implicit differentiation handles both without choosing one."
    },
    "calculusimplicitdifferentiation_l1_q2": {
        "correct": 1,
        "exp": "A general quintic in $y$ has no formula in radicals. Implicit differentiation still gives $\\frac{dy}{dx}$ without solving for $y$."
    },
    "calculusimplicitdifferentiation_l1_q3": {
        "correct": 2,
        "exp": "With $I_D = I_0(e^{(V - I_D R_s)/nV_T} - 1)$ there is no elementary closed form. Simulators solve it numerically, and derivatives come from implicit differentiation."
    },
    "calculusimplicitdifferentiation_l2_q1": {
        "correct": 3,
        "exp": "By the chain rule, differentiate with respect to $y$ and multiply by $\\frac{dy}{dx}$."
    },
    "calculusimplicitdifferentiation_l2_q2": {
        "correct": 0,
        "exp": "$\\frac{dy}{dx} = -\\frac{x}{y} = -\\frac{3}{-4} = \\frac{3}{4}$. On the lower half of the circle the slope sign flips compared with $(3, 4)$."
    },
    "calculusimplicitdifferentiation_l2_q3": {
        "correct": 1,
        "exp": "Differentiating $F(I_D(V), V) = 0$ gives $F_{I_D} I_D' + F_V = 0$. Solving for $I_D'$ gives the transconductance."
    },
    "calculusimplicitdifferentiation_l3_q1": {
        "correct": 2,
        "exp": "Differentiating $-\\frac{x}{y}$ produces a $y'$ term. Replacing it with $-\\frac{x}{y}$ and using $x^2 + y^2 = 25$ gives a compact result."
    },
    "calculusimplicitdifferentiation_l3_q2": {
        "correct": 3,
        "exp": "$y'' = -\\frac{25}{y^3} = -\\frac{25}{125} = -\\frac{1}{5}$. The top of the circle is concave down, as expected."
    },
    "calculusimplicitdifferentiation_l3_q3": {
        "correct": 0,
        "exp": "Harmonic and intermodulation distortion depend on $g_{m2}$ and $g_{m3}$. Implicit differentiation provides them without an explicit $I_D(V)$."
    },
    "calculusimplicitdifferentiation_l4_q1": {
        "correct": 1,
        "exp": "If $F_y \\neq 0$, the level set can be written locally as $y = g(x)$ with $g' = -\\frac{F_x}{F_y}$."
    },
    "calculusimplicitdifferentiation_l4_q2": {
        "correct": 2,
        "exp": "At $(\\pm 5, 0)$ the circle turns back on itself. The formula $-\\frac{x}{y}$ blows up there."
    },
    "calculusimplicitdifferentiation_l4_q3": {
        "correct": 3,
        "exp": "Newton updates use $\\frac{F}{F_{I_D}}$. A near-zero denominator makes the Jacobian ill conditioned, so simulators damp steps or change variables near such points."
    },
    "calculusimplicitdifferentiation_l5_q1": {
        "correct": 0,
        "exp": "Perpendicular lines have slopes whose product is $-1$, so the normal slope is $-\\frac{1}{m} = -\\frac{1}{2}$."
    },
    "calculusimplicitdifferentiation_l5_q2": {
        "correct": 1,
        "exp": "$m = -\\frac{x}{y} = -\\frac{3}{4}$, so the tangent is $y - 4 = -\\frac{3}{4}(x - 3)$."
    },
    "calculusimplicitdifferentiation_l5_q3": {
        "correct": 2,
        "exp": "The gradient of $F$ is perpendicular to its level set, so it points straight out of the boundary, which is the direction edge biases are applied."
    },
    "calculusimplicitdifferentiation_l6_q1": {
        "correct": 3,
        "exp": "Perpendicular directions with slopes $m_1$ and $m_2$ satisfy $m_1 m_2 = -1$, except for horizontal and vertical lines."
    },
    "calculusimplicitdifferentiation_l6_q2": {
        "correct": 0,
        "exp": "The family has slope $\\frac{y}{x}$, so orthogonal curves satisfy $y' = -\\frac{x}{y}$. Separating gives $x^2 + y^2 = C$."
    },
    "calculusimplicitdifferentiation_l6_q3": {
        "correct": 1,
        "exp": "Field lines follow the gradient of the potential, which is perpendicular to its level sets. Field lines and equipotentials are orthogonal trajectories."
    },
    "calculusimplicitdifferentiation_l7_q1": {
        "correct": 2,
        "exp": "Level-set methods store a function on a grid and define the edge as its zero contour. Shapes can merge or split without special handling, which is useful in inverse lithography."
    },
    "calculusimplicitdifferentiation_l7_q2": {
        "correct": 3,
        "exp": "The unit normal gives the direction of fastest change of $F$. Moving along it by $d$ offsets the edge uniformly, which is what a bias does."
    },
    "calculusimplicitdifferentiation_l7_q3": {
        "correct": 0,
        "exp": "OPC exists to make wafer CDs match targets. Qualification uses wafer measurements over the full process window and pattern variety."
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
        "title": "Implicit Differentiation Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in explicit vs implicit relationships and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Implicit Differentiation Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the chain rule applied to dependent variables and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Implicit Differentiation Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in higher-order implicit derivatives and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Implicit Differentiation Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the implicit function theorem (ift) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Implicit Differentiation Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in tangent and normal lines to implicit algebraic curves and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Implicit Differentiation Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in orthogonal trajectories and equipotential lines and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Implicit Differentiation Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in implicit boundary contours in photolithography proximity correction (opc) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcimpli' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-IMPLICIT-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusimplicitdifferentiation_1() {

                var v1 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusimplicitdifferentiation_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusimplicitdifferentiation_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimplicitdifferentiation_2() {

                var v1 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusimplicitdifferentiation_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusimplicitdifferentiation_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimplicitdifferentiation_3() {

                var v1 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusimplicitdifferentiation_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusimplicitdifferentiation_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimplicitdifferentiation_4() {

                var v1 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusimplicitdifferentiation_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusimplicitdifferentiation_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimplicitdifferentiation_5() {

                var v1 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusimplicitdifferentiation_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusimplicitdifferentiation_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimplicitdifferentiation_6() {

                var v1 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusimplicitdifferentiation_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusimplicitdifferentiation_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusimplicitdifferentiation_7() {

                var v1 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusimplicitdifferentiation_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusimplicitdifferentiation_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusimplicitdifferentiation_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusimplicitdifferentiation_1();
    updateLab_calculusimplicitdifferentiation_2();
    updateLab_calculusimplicitdifferentiation_3();
    updateLab_calculusimplicitdifferentiation_4();
    updateLab_calculusimplicitdifferentiation_5();
    updateLab_calculusimplicitdifferentiation_6();
    updateLab_calculusimplicitdifferentiation_7();
    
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
<script id="cfs-formula-fit">
(function () {
  // Shrink a display formula just enough to fit its card (never below 62%), instead of clipping/scrolling.
  function fit() {
    document.querySelectorAll('.formula-box').forEach(function (el) {
      if (!el.offsetParent) return;
      el.style.fontSize = '';
      var base = parseFloat(getComputedStyle(el).fontSize), min = base * 0.62;
      for (var i = 0; i < 10 && el.scrollWidth > el.clientWidth + 1; i++) {
        var cur = parseFloat(getComputedStyle(el).fontSize);
        var s = Math.max(cur * 0.98 * (el.clientWidth - 32) / (el.scrollWidth - 32), min);
        el.style.fontSize = s + 'px';
        if (s <= min) break;
      }
    });
  }
  var orig = window.renderMath;
  if (typeof orig === 'function') {
    window.renderMath = function () { orig.apply(this, arguments); requestAnimationFrame(fit); setTimeout(fit, 400); };
  }
  window.addEventListener('load', function () { setTimeout(fit, 300); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { fit(); setTimeout(fit, 500); });
  window.addEventListener('resize', fit);
})();
</script>
</body>
</html>
