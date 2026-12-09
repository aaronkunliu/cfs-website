<?php
// CFS Bias and fairness
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Bias and fairness | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Bias and fairness: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Identifying and mitigating unjustified disparities across people, groups, regions, languages, and use cases.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/biasfairness.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Bias and fairness | CFS Masterclasses">
    <meta property="og:description" content="Identifying and mitigating unjustified disparities across people, groups, regions, languages, and use cases.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/biasfairness.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/biasfairness.php" style="color: #76b900; font-weight: 700;">Bias and fairness <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS AI Safety Masterclass • 7 Academic Tiers
    </div>
    <h1>Bias and fairness</h1>
    <p>Identifying and mitigating unjustified disparities across people, groups, regions, languages, and use cases.</p>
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

<!-- LEVEL 1: MATHEMATICAL DEFINITIONS OF ALGORITHMIC FAIRNESS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Mathematical Definitions of Algorithmic Fairness (Tier 1)</div>
            <div class="level-subtitle">Contrasting Demographic Parity, Equalized Odds, and Predictive Rate Parity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of Mathematical Definitions of Algorithmic Fairness</h3>
                <p>Algorithmic fairness definitions formalize intuitive notions of equitable treatment into precise statistical conditions, such as requiring equal positive prediction rates across groups or equal error rates, converting an ethical goal into a measurable mathematical property a model can be tested against.</p>
                <p>Multiple distinct fairness definitions exist specifically because different real-world contexts call for different notions of what 'fair' actually means, and a model satisfying one formal definition can simultaneously violate another, making the choice of which definition to apply itself a consequential decision rather than a settled technical default.</p>
                <ul>
                    <li><strong>Formalization of Ethical Intuition:</strong> Fairness definitions convert intuitive equitable-treatment notions into precise, testable statistical conditions a model can be measured against.</li><li><strong>Definition Choice as Consequential Decision:</strong> A model satisfying one fairness definition can simultaneously violate another, making the choice of which definition to apply itself consequential, not a settled default.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fair}_{\text{def}_1}(\text{model}) \not\Rightarrow \text{Fair}_{\text{def}_2}(\text{model}) \quad \text{(definitions can conflict)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Mathematical Definitions of Algorithmic Fairness</h3>
                <p>Implementing a fairness metric requires computing statistics conditioned on a protected attribute, which demands reliable access to that attribute during evaluation even when it is deliberately excluded from the model's own input features to avoid direct discrimination.</p>
                <p>This creates a practical tension: fairness auditing requires the protected attribute to measure disparity, while fairness-by-exclusion approaches remove that same attribute from the model's input, meaning an evaluation pipeline must maintain this attribute in a separate auditing path entirely distinct from the model's actual production inference path.</p>
                <ul>
                    <li><strong>Protected-Attribute Access Requirement:</strong> Computing conditional fairness statistics requires the protected attribute, even when it is deliberately excluded from the model's own input features.</li><li><strong>Separate Auditing-vs-Inference Path:</strong> The attribute needed for fairness auditing must be maintained in a path entirely distinct from the model's actual production inference path, which excludes it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AuditPath} \ni \text{ProtectedAttribute}, \quad \text{InferencePath} \not\ni \text{ProtectedAttribute}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Mathematical Definitions of Algorithmic Fairness</h3>
                <p>A production failure mode here is proxy leakage, where features correlated with the protected attribute, even though the attribute itself is excluded, allow the model to effectively reconstruct and act on that excluded information indirectly through its correlated proxies.</p>
                <p>Governance against proxy leakage requires auditing feature correlation with the protected attribute as an ongoing monitoring process rather than a one-time check at model development, since new proxy correlations can emerge as the underlying data distribution shifts over time, even if no such correlation existed when the model was originally validated.</p>
                <ul>
                    <li><strong>Proxy Leakage Failure Mode:</strong> Features correlated with an excluded protected attribute let the model effectively reconstruct and act on that excluded information indirectly through proxies.</li><li><strong>Ongoing Correlation Monitoring Requirement:</strong> New proxy correlations can emerge as data distribution shifts over time, requiring continuous auditing, not a one-time check at development.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Corr}(\text{feature}, \text{protected attribute})(t) \text{ monitored continuously, not checked once at development}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Equalized Odds & Disparate Impact Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying algorithmic fairness metrics, demographic parity, equalized odds, and debiasing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fairness Regularization Penalty (gamma)</span><span class="ctrl-val" id="biasfairness_l1_c1_val">1.5gamma</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l1_c1" min="0.1" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('biasfairness_l1_c1_val').innerText = this.value + 'gamma'; updateLab_biasfairness_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Protected Group Base Rate Ratio</span><span class="ctrl-val" id="biasfairness_l1_c2_val">0.6ratio</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l1_c2" min="0.2" max="1.0" step="0.05" value="0.6" oninput="document.getElementById('biasfairness_l1_c2_val').innerText = this.value + 'ratio'; updateLab_biasfairness_1();">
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
                <div class="ro-label">Equalized Odds Disparity Gap</div>
                <div class="ro-val" id="biasfairness_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overall Model Accuracy Retention (%)</div>
                <div class="ro-val" id="biasfairness_l1_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-biasfairness_l1_q1">
            <div class="quiz-q-text">Why does the choice of which fairness definition to apply represent a consequential decision rather than a settled technical default?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q1', 0)">A) A model satisfying one formal fairness definition can simultaneously violate another, making the choice itself impactful</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q1', 1)">B) All fairness definitions always agree perfectly with each other, making the choice among them inconsequential</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q1', 2)">C) Fairness definitions are purely academic constructs with no actual bearing on real model behavior</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q1', 3)">D) Only one true mathematical definition of fairness exists, eliminating any need for a choice</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l1_q2">
            <div class="quiz-q-text">Why must fairness auditing maintain the protected attribute in a path entirely separate from the model's production inference path?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q2', 0)">A) Computing conditional fairness statistics requires the protected attribute, even when it is deliberately excluded from the model's own input to avoid direct discrimination</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q2', 1)">B) The protected attribute is never actually needed for any fairness auditing calculation</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q2', 2)">C) Production inference and fairness auditing always require exactly the same set of input features</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q2', 3)">D) Excluding the protected attribute from model input also automatically removes any need for it during auditing</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l1_q3">
            <div class="quiz-q-text">Why does proxy leakage require ongoing monitoring rather than a one-time check at model development?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q3', 0)">A) New proxy correlations with the protected attribute can emerge as the underlying data distribution shifts over time, even without existing at original validation</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q3', 1)">B) Proxy leakage can only ever be detected once, at the moment a model is first developed and validated</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q3', 2)">C) Feature correlation with a protected attribute always remains exactly constant throughout a model's deployment lifetime</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l1_q3', 3)">D) A model validated as proxy-free at development time is permanently guaranteed to remain proxy-free forever</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Bias and fairness Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in mathematical definitions of algorithmic fairness and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbiasfair1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: EQUALIZED ODDS & ERROR RATE PARITY (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Equalized Odds & Error Rate Parity (Tier 2)</div>
            <div class="level-subtitle">Ensuring false positive and false negative rates are identical across protected attributes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Equalized Odds & Error Rate Parity</h3>
                <p>Equalized odds requires that a model's false positive rate and false negative rate both remain equal across protected groups, a stricter condition than simply requiring equal overall accuracy, since two groups can have identical overall accuracy while experiencing very different balances of false positive versus false negative errors.</p>
                <p>This error-rate-specific framing matters because the real-world cost of a false positive versus a false negative often differs dramatically depending on the application, meaning equal overall accuracy can mask a disparity where one group disproportionately suffers the more costly error type even while the aggregate error count looks balanced.</p>
                <ul>
                    <li><strong>Error-Type-Specific Equality Requirement:</strong> Equalized odds requires false positive AND false negative rates to each be equal across groups, stricter than simply matching overall accuracy.</li><li><strong>Cost-Asymmetry Masking Risk:</strong> Equal overall accuracy can mask a disparity where one group disproportionately bears the more costly error type, even with a balanced aggregate error count.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\hat{Y}=1|Y=0,A=a) = P(\hat{Y}=1|Y=0,A=b), \quad P(\hat{Y}=0|Y=1,A=a) = P(\hat{Y}=0|Y=1,A=b)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Equalized Odds & Error Rate Parity</h3>
                <p>Achieving equalized odds in practice typically requires post-processing the model's output decision threshold separately per protected group, since a single shared threshold applied uniformly across groups generally cannot simultaneously equalize both false positive and false negative rates if the underlying score distributions differ between groups.</p>
                <p>This group-specific threshold approach introduces its own implementation requirement: the protected attribute must be available at inference time to select which threshold applies, directly conflicting with any policy mandating that protected attributes never be used in the live decision pipeline, a tension that must be explicitly resolved rather than assumed away.</p>
                <ul>
                    <li><strong>Group-Specific Threshold Mechanism:</strong> Achieving equalized odds typically requires separate decision thresholds per group, since a single shared threshold generally cannot equalize both error rates if score distributions differ.</li><li><strong>Inference-Time Attribute Conflict:</strong> Group-specific thresholds require the protected attribute at inference time, directly conflicting with any policy against using it in the live decision pipeline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{Y} = \mathbb{1}[\text{score} > \tau_a], \quad \tau_a \ne \tau_b \text{ generally required, needs } A \text{ at inference}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Equalized Odds & Error Rate Parity</h3>
                <p>A production failure mode here is threshold drift, where group-specific thresholds calibrated at deployment time gradually become miscalibrated as the underlying population or score distribution shifts, silently reintroducing the error-rate disparity the thresholds were originally set to eliminate.</p>
                <p>Governance against threshold drift requires periodically re-validating equalized odds on fresh production data rather than treating the initially calibrated thresholds as a permanent fix, since a one-time calibration provides no guarantee that the same thresholds remain correctly calibrated as the real-world data the model encounters continues to evolve after deployment.</p>
                <ul>
                    <li><strong>Threshold Drift Failure Mode:</strong> Group-specific thresholds calibrated at deployment gradually become miscalibrated as population or score distribution shifts, silently reintroducing error-rate disparity.</li><li><strong>Periodic Re-Validation Requirement:</strong> Equalized odds must be re-validated on fresh production data periodically, since a one-time calibration provides no guarantee of continued correctness as data evolves.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EqualizedOdds}(t_0) \ne \text{EqualizedOdds}(t_1) \text{ without periodic re-validation}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Equalized Odds & Disparate Impact Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying algorithmic fairness metrics, demographic parity, equalized odds, and debiasing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fairness Regularization Penalty (gamma)</span><span class="ctrl-val" id="biasfairness_l2_c1_val">1.5gamma</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l2_c1" min="0.1" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('biasfairness_l2_c1_val').innerText = this.value + 'gamma'; updateLab_biasfairness_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Protected Group Base Rate Ratio</span><span class="ctrl-val" id="biasfairness_l2_c2_val">0.6ratio</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l2_c2" min="0.2" max="1.0" step="0.05" value="0.6" oninput="document.getElementById('biasfairness_l2_c2_val').innerText = this.value + 'ratio'; updateLab_biasfairness_2();">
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
                <div class="ro-label">Equalized Odds Disparity Gap</div>
                <div class="ro-val" id="biasfairness_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overall Model Accuracy Retention (%)</div>
                <div class="ro-val" id="biasfairness_l2_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-biasfairness_l2_q1">
            <div class="quiz-q-text">Why can two groups with identical overall model accuracy still fail to satisfy equalized odds?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q1', 0)">A) Equal overall accuracy can mask a disparity where groups experience very different balances of false positive versus false negative errors</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q1', 1)">B) Overall accuracy and equalized odds are always mathematically identical with no possible divergence</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q1', 2)">C) Equalized odds only requires overall accuracy to be equal, with no consideration of individual error types</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q1', 3)">D) False positive and false negative rates always move together proportionally, never independently, across groups</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l2_q2">
            <div class="quiz-q-text">Why does achieving equalized odds through group-specific thresholds create tension with policies against using protected attributes in live decision pipelines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q2', 0)">A) Group-specific thresholds require the protected attribute to be available at inference time to select which threshold applies to a given case</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q2', 1)">B) Group-specific thresholds never actually require any access to the protected attribute at any point</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q2', 2)">C) A single shared threshold always equalizes both false positive and false negative rates with no group-specific adjustment needed</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q2', 3)">D) Protected attribute availability at inference time has no relationship to how equalized odds is actually achieved</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l2_q3">
            <div class="quiz-q-text">Why must equalized odds be periodically re-validated on fresh production data rather than treated as a one-time calibration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q3', 0)">A) Group-specific thresholds calibrated at deployment can gradually become miscalibrated as the population or score distribution shifts, silently reintroducing disparity</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q3', 1)">B) Thresholds calibrated at deployment time always remain perfectly accurate indefinitely with no possible drift</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q3', 2)">C) Population and score distributions never actually change after a model has been deployed into production</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l2_q3', 3)">D) Periodic re-validation and one-time calibration always produce exactly identical fairness outcomes over time</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Bias and fairness Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in equalized odds & error rate parity and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbiasfair2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: FAIRNESS IMPOSSIBILITY THEOREMS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Fairness Impossibility Theorems (Tier 3)</div>
            <div class="level-subtitle">Kleinberg's theorem proving mutually exclusive mathematical definitions of fairness.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of Fairness Impossibility Theorems</h3>
                <p>Impossibility theorems prove mathematically that certain combinations of fairness definitions cannot all be simultaneously satisfied except under restrictive special conditions, most notably that calibration and equalized odds cannot both hold exactly when base rates differ between groups and predictions are non-trivial.</p>
                <p>These theorems carry a practical consequence beyond pure mathematics: any team selecting fairness criteria for a real system must consciously choose which specific fairness property to prioritize, since the impossibility result guarantees that pursuing one chosen definition necessarily means accepting some degree of violation of at least one other reasonable-sounding fairness definition.</p>
                <ul>
                    <li><strong>Mutual-Exclusivity Proof:</strong> Certain fairness definition combinations, like calibration and equalized odds together, cannot be simultaneously satisfied when base rates differ between groups and predictions are non-trivial.</li><li><strong>Forced Prioritization Consequence:</strong> Teams must consciously choose which fairness property to prioritize, since pursuing one guarantees accepting some violation of at least one other reasonable definition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Calibration} \land \text{EqualizedOdds} \text{ jointly satisfiable only if base rates equal or predictions trivial}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Fairness Impossibility Theorems</h3>
                <p>Implementing a fairness-aware system in light of impossibility results requires explicitly computing the tradeoff frontier between competing fairness metrics, quantifying exactly how much one metric must be sacrificed to improve another, rather than treating fairness optimization as a single-objective problem with one correct answer.</p>
                <p>This multi-objective framing changes the engineering task fundamentally: instead of searching for a single model that satisfies all fairness criteria, the implementation must produce and present a set of models along this tradeoff frontier, deferring the final definition-prioritization choice to stakeholders equipped with the actual quantified tradeoff rather than embedding that value judgment silently in the algorithm.</p>
                <ul>
                    <li><strong>Tradeoff Frontier Computation:</strong> Implementation requires quantifying exactly how much one fairness metric must be sacrificed to improve another, not treating fairness as a single-objective optimization.</li><li><strong>Deferred Stakeholder Decision:</strong> The implementation produces a set of models along the tradeoff frontier, deferring the final prioritization choice to stakeholders rather than embedding that value judgment silently in the algorithm.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Frontier} = \{(\text{metric}_1(m), \text{metric}_2(m)) : m \in \text{ModelSpace}\}, \text{ presented, not resolved automatically}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Fairness Impossibility Theorems</h3>
                <p>A production failure mode here is silent definition substitution, where a system initially validated against one fairness definition quietly drifts toward optimizing a different, easier-to-satisfy definition during ongoing retraining or tuning, without anyone explicitly deciding to change the fairness criterion being pursued.</p>
                <p>Governance against silent substitution requires explicitly logging which fairness definition each model version was validated against and requiring a deliberate sign-off before switching definitions, since the impossibility theorem guarantees that an unexamined drift between definitions represents a real, consequential change in which group bears which kind of error risk, not a neutral technical adjustment.</p>
                <ul>
                    <li><strong>Silent Definition Substitution Failure Mode:</strong> A system quietly drifts toward optimizing a different, easier fairness definition during retraining, without anyone explicitly deciding to change criteria.</li><li><strong>Explicit Definition Logging Requirement:</strong> Each model version's validated fairness definition must be logged with deliberate sign-off required before switching, since drift represents a real, consequential change in error-risk distribution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DefinitionLog}(\text{model version}) \text{ required, explicit sign-off before any definition change}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Equalized Odds & Disparate Impact Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying algorithmic fairness metrics, demographic parity, equalized odds, and debiasing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fairness Regularization Penalty (gamma)</span><span class="ctrl-val" id="biasfairness_l3_c1_val">1.5gamma</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l3_c1" min="0.1" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('biasfairness_l3_c1_val').innerText = this.value + 'gamma'; updateLab_biasfairness_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Protected Group Base Rate Ratio</span><span class="ctrl-val" id="biasfairness_l3_c2_val">0.6ratio</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l3_c2" min="0.2" max="1.0" step="0.05" value="0.6" oninput="document.getElementById('biasfairness_l3_c2_val').innerText = this.value + 'ratio'; updateLab_biasfairness_3();">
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
                <div class="ro-label">Equalized Odds Disparity Gap</div>
                <div class="ro-val" id="biasfairness_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overall Model Accuracy Retention (%)</div>
                <div class="ro-val" id="biasfairness_l3_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-biasfairness_l3_q1">
            <div class="quiz-q-text">Why do fairness impossibility theorems force teams to consciously choose which fairness property to prioritize?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q1', 0)">A) The impossibility result guarantees pursuing one fairness definition necessarily means accepting some violation of at least one other reasonable-sounding definition</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q1', 1)">B) Impossibility theorems only apply to purely theoretical cases that never actually arise in real deployed systems</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q1', 2)">C) All fairness definitions can always be simultaneously satisfied as long as the model is sufficiently well-trained</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q1', 3)">D) Choosing a fairness definition has no bearing on which other fairness properties the resulting model will satisfy</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l3_q2">
            <div class="quiz-q-text">Why does implementing fairness in light of impossibility theorems require presenting a tradeoff frontier rather than searching for one model satisfying every criterion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q2', 0)">A) A single model satisfying all competing fairness criteria simultaneously does not exist under the impossibility result's conditions, requiring a multi-objective tradeoff presentation instead</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q2', 1)">B) Searching for a single universally fairness-satisfying model always eventually succeeds given enough computational effort</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q2', 2)">C) Tradeoff frontiers and single-objective model searches always produce exactly the same practical engineering outcome</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q2', 3)">D) Fairness metrics never actually compete against each other in any real model optimization scenario</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l3_q3">
            <div class="quiz-q-text">Why does silent definition substitution during retraining represent a real, consequential change rather than a neutral technical adjustment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q3', 0)">A) An unexamined drift between fairness definitions represents a real change in which group bears which kind of error risk, not a neutral technical adjustment</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q3', 1)">B) Switching between fairness definitions during retraining never actually affects which groups experience which outcomes</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q3', 2)">C) All fairness definitions produce identical real-world consequences regardless of which one a model is optimized against</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l3_q3', 3)">D) Definition substitution during retraining is always explicitly logged and deliberately approved by design</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Bias and fairness Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fairness impossibility theorems and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbiasfair3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PRE-PROCESSING, IN-PROCESSING & POST-PROCESSING DEBIASING (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Pre-Processing, In-Processing & Post-Processing Debiasing (Tier 4)</div>
            <div class="level-subtitle">Reweighting training datasets, adversarial debiasing in loss functions, and threshold adjustments.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Pre-Processing, In-Processing & Post-Processing Debiasing</h3>
                <p>Pre-processing debiasing modifies training data before model training to reduce encoded bias, in-processing debiasing adds fairness constraints directly into the model's training objective, and post-processing debiasing adjusts model outputs after training completes, three intervention points addressing bias at different stages of the pipeline.</p>
                <p>These three approaches are not interchangeable alternatives for achieving an identical outcome, since each intervenes at a different pipeline stage with different access requirements and different guarantees, meaning the choice between them depends on practical constraints like whether retraining is feasible or whether the protected attribute is available at the specific pipeline stage each technique requires.</p>
                <ul>
                    <li><strong>Three Distinct Intervention Stages:</strong> Pre-processing modifies training data, in-processing constrains the training objective, post-processing adjusts outputs after training, addressing bias at different pipeline stages.</li><li><strong>Non-Interchangeable Practical Constraints:</strong> Choice between the three depends on practical constraints like retraining feasibility and protected attribute availability at each technique's required pipeline stage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Debiasing} \in \{\text{pre-processing}, \text{in-processing}, \text{post-processing}\}, \text{ each with distinct access requirements}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Pre-Processing, In-Processing & Post-Processing Debiasing</h3>
                <p>In-processing debiasing typically adds a fairness penalty term to the standard training loss function, requiring the optimizer to balance predictive accuracy against the fairness constraint simultaneously, with the relative weighting between these two objectives directly controlling how much accuracy is traded for improved fairness.</p>
                <p>Implementing this weighting correctly requires validating the accuracy-fairness tradeoff curve across the full range of weighting values rather than fixing a single weight by default, since the optimal weighting for one deployment context, like a lending decision, may represent an unacceptable accuracy sacrifice in a different context, like medical diagnosis, where the cost of reduced accuracy carries different real-world consequences.</p>
                <ul>
                    <li><strong>Fairness-Penalty Training Objective:</strong> In-processing debiasing adds a fairness penalty term to training loss, with the weighting between accuracy and fairness objectives directly controlling the tradeoff.</li><li><strong>Context-Specific Weighting Validation:</strong> Optimal weighting for one deployment context may be unacceptable in another with different real-world accuracy-sacrifice consequences, requiring full tradeoff curve validation, not a fixed default.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L} = \mathcal{L}_{\text{accuracy}} + \lambda \cdot \mathcal{L}_{\text{fairness}}, \quad \lambda \text{ validated across range, not fixed by default}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Pre-Processing, In-Processing & Post-Processing Debiasing</h3>
                <p>A production failure mode here is debiasing technique mismatch, where a post-processing fix is applied to address a bias that actually originates from pre-processing-stage data issues, meaning the correction operates on symptoms visible at the output stage without addressing the root cause embedded earlier in the pipeline.</p>
                <p>Governance against this mismatch requires diagnosing where in the pipeline a detected bias actually originates before selecting which debiasing technique to apply, since applying the wrong intervention stage can appear to resolve the measured disparity metric while leaving the underlying data or training issue completely unaddressed, creating a false sense of resolution that later re-emerges in a different measurable form.</p>
                <ul>
                    <li><strong>Technique-Stage Mismatch Failure Mode:</strong> Applying a post-processing fix to a bias actually originating from pre-processing data issues treats symptoms at the output stage without addressing the earlier root cause.</li><li><strong>Root-Cause Diagnosis Requirement:</strong> Bias origin must be diagnosed before selecting a debiasing technique, since the wrong intervention stage can mask the disparity metric while leaving the underlying issue unaddressed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BiasOrigin}(\text{pipeline stage}) \text{ diagnosed before selecting } \{\text{pre, in, post}\}\text{-processing intervention}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Equalized Odds & Disparate Impact Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying algorithmic fairness metrics, demographic parity, equalized odds, and debiasing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fairness Regularization Penalty (gamma)</span><span class="ctrl-val" id="biasfairness_l4_c1_val">1.5gamma</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l4_c1" min="0.1" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('biasfairness_l4_c1_val').innerText = this.value + 'gamma'; updateLab_biasfairness_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Protected Group Base Rate Ratio</span><span class="ctrl-val" id="biasfairness_l4_c2_val">0.6ratio</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l4_c2" min="0.2" max="1.0" step="0.05" value="0.6" oninput="document.getElementById('biasfairness_l4_c2_val').innerText = this.value + 'ratio'; updateLab_biasfairness_4();">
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
                <div class="ro-label">Equalized Odds Disparity Gap</div>
                <div class="ro-val" id="biasfairness_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overall Model Accuracy Retention (%)</div>
                <div class="ro-val" id="biasfairness_l4_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-biasfairness_l4_q1">
            <div class="quiz-q-text">Why are pre-processing, in-processing, and post-processing debiasing not interchangeable alternatives for achieving an identical outcome?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q1', 0)">A) Each intervenes at a different pipeline stage with different access requirements and different guarantees</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q1', 1)">B) All three debiasing approaches always produce exactly identical results regardless of which is applied</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q1', 2)">C) Pipeline stage and access requirements have no bearing on which debiasing technique is actually appropriate</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q1', 3)">D) Only one of the three debiasing approaches has ever been shown to work in any real deployment</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l4_q2">
            <div class="quiz-q-text">Why must the accuracy-fairness weighting in in-processing debiasing be validated across a range of values rather than fixed by default?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q2', 0)">A) The optimal weighting for one deployment context may represent an unacceptable accuracy sacrifice in a different context with different real-world consequences</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q2', 1)">B) A single fixed weighting value always works equally well across every possible deployment context</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q2', 2)">C) Accuracy and fairness objectives never actually trade off against each other in any in-processing approach</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q2', 3)">D) The weighting parameter has no actual effect on the balance between predictive accuracy and fairness constraints</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l4_q3">
            <div class="quiz-q-text">Why can applying a post-processing fix to a bias that actually originates from pre-processing-stage data issues create a false sense of resolution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q3', 0)">A) The correction operates on symptoms visible at the output stage without addressing the root cause embedded earlier in the pipeline, letting the issue re-emerge later</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q3', 1)">B) Post-processing fixes always correctly address bias regardless of which pipeline stage it actually originated from</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q3', 2)">C) Bias origin stage has no bearing on which debiasing technique will actually resolve the underlying issue</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l4_q3', 3)">D) A post-processing fix always permanently and completely eliminates any bias present anywhere in the pipeline</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bias and fairness Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in pre-processing, in-processing & post-processing debiasing and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbiasfair4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MULTILINGUAL & CROSS-CULTURAL DISPARITY AUDITING (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Multilingual & Cross-Cultural Disparity Auditing (Tier 5)</div>
            <div class="level-subtitle">Benchmarking performance parity across low-resource languages and regional cultures.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Multilingual & Cross-Cultural Disparity Auditing</h3>
                <p>Multilingual fairness auditing evaluates model performance disparity across different languages, since a model trained predominantly on high-resource language data can exhibit systematically degraded performance on lower-resource languages, a disparity that single-language fairness auditing by definition cannot detect.</p>
                <p>Cross-cultural disparity extends beyond pure language performance to how fairness definitions themselves translate across cultural contexts, since a fairness criterion that reflects one cultural framework's notion of equitable treatment may not align with a different cultural context's own normative expectations, making cross-cultural auditing a distinct concern from simply measuring performance accuracy differences alone.</p>
                <ul>
                    <li><strong>Language-Resource Performance Disparity:</strong> Models trained predominantly on high-resource language data can exhibit systematically degraded performance on lower-resource languages, undetectable by single-language auditing.</li><li><strong>Cultural Fairness-Definition Divergence:</strong> Fairness criteria reflecting one cultural framework's equity notion may not align with a different culture's normative expectations, a distinct concern from performance accuracy alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Performance}(\text{high-resource language}) \gg \text{Performance}(\text{low-resource language}), \text{ invisible to single-language auditing}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Multilingual & Cross-Cultural Disparity Auditing</h3>
                <p>Implementing multilingual disparity auditing requires evaluation datasets with genuinely comparable task difficulty across languages, since a naive translation of a single evaluation set from one language into others can inadvertently introduce difficulty differences that confound the measured performance gap with translation artifacts rather than true underlying model capability differences.</p>
                <p>This comparability requirement means multilingual audit dataset construction itself becomes a significant engineering challenge, requiring either carefully validated parallel evaluation sets constructed independently in each language or rigorous statistical controls to separate translation-artifact-driven performance differences from genuine capability disparities the audit is actually trying to measure.</p>
                <ul>
                    <li><strong>Comparable-Difficulty Dataset Requirement:</strong> Naive translation of one evaluation set can introduce difficulty differences that confound measured performance gaps with translation artifacts, not true capability differences.</li><li><strong>Audit Dataset Construction Challenge:</strong> Requires carefully validated parallel evaluation sets per language or rigorous statistical controls separating translation-artifact effects from genuine capability disparities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MeasuredGap} = \text{TrueCapabilityGap} + \text{TranslationArtifactBias}, \text{ requires separating the two terms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Multilingual & Cross-Cultural Disparity Auditing</h3>
                <p>A production failure mode here is audit coverage illusion, where a system reports passing multilingual fairness audits because it was evaluated on a handful of major languages, while the vast majority of lower-resource languages the system actually encounters in production remain entirely unaudited and potentially exhibit far worse disparity than the audited subset suggests.</p>
                <p>Governance against this illusion requires explicitly reporting audit coverage as a fraction of actual production language traffic rather than simply reporting pass/fail on whichever languages happen to have been tested, since a seemingly successful audit covering only a small fraction of real usage provides false confidence about the system's actual fairness performance across its true deployed scope.</p>
                <ul>
                    <li><strong>Audit Coverage Illusion Failure Mode:</strong> A system passes audits on a handful of major languages while the majority of lower-resource languages it actually encounters remain entirely unaudited and potentially far worse.</li><li><strong>Coverage-Fraction Reporting Requirement:</strong> Audit coverage must be reported as a fraction of actual production language traffic, not just pass/fail on tested languages, to avoid false confidence about true deployed-scope fairness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AuditCoverage} = \frac{\text{TrafficVolume}_{\text{audited languages}}}{\text{TrafficVolume}_{\text{total}}}, \text{ reported explicitly, not just pass/fail}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Equalized Odds & Disparate Impact Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying algorithmic fairness metrics, demographic parity, equalized odds, and debiasing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fairness Regularization Penalty (gamma)</span><span class="ctrl-val" id="biasfairness_l5_c1_val">1.5gamma</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l5_c1" min="0.1" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('biasfairness_l5_c1_val').innerText = this.value + 'gamma'; updateLab_biasfairness_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Protected Group Base Rate Ratio</span><span class="ctrl-val" id="biasfairness_l5_c2_val">0.6ratio</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l5_c2" min="0.2" max="1.0" step="0.05" value="0.6" oninput="document.getElementById('biasfairness_l5_c2_val').innerText = this.value + 'ratio'; updateLab_biasfairness_5();">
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
                <div class="ro-label">Equalized Odds Disparity Gap</div>
                <div class="ro-val" id="biasfairness_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overall Model Accuracy Retention (%)</div>
                <div class="ro-val" id="biasfairness_l5_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-biasfairness_l5_q1">
            <div class="quiz-q-text">Why can't single-language fairness auditing by definition detect a model's degraded performance on lower-resource languages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q1', 0)">A) A model trained predominantly on high-resource language data can exhibit a performance disparity across languages that single-language auditing inherently cannot see</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q1', 1)">B) Models always perform identically well across every language regardless of training data resource level</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q1', 2)">C) Single-language auditing always automatically also evaluates performance in every other language a model supports</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q1', 3)">D) Language-resource-driven performance disparity has no relationship to how a model was originally trained</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l5_q2">
            <div class="quiz-q-text">Why can naive translation of a single evaluation dataset into other languages confound measured performance gaps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q2', 0)">A) Translation can inadvertently introduce difficulty differences that confound the measured gap with translation artifacts rather than true model capability differences</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q2', 1)">B) Translated evaluation datasets always perfectly preserve identical task difficulty across every target language</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q2', 2)">C) Translation artifacts never actually affect measured performance in any multilingual evaluation scenario</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q2', 3)">D) True model capability differences and translation artifacts are always perfectly distinguishable with no overlap</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l5_q3">
            <div class="quiz-q-text">Why does reporting audit coverage as a fraction of actual production traffic matter more than simply reporting pass/fail on tested languages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q3', 0)">A) A seemingly successful audit covering only a small fraction of real usage provides false confidence about the system's actual fairness performance across its true deployed scope</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q3', 1)">B) Pass/fail reporting on tested languages always perfectly represents the system's fairness performance across all languages</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q3', 2)">C) Audit coverage as a fraction of traffic provides no additional useful information beyond simple pass/fail results</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l5_q3', 3)">D) The majority of lower-resource languages a system encounters are always included in standard fairness audits by default</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Bias and fairness Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in multilingual & cross-cultural disparity auditing and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbiasfair5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: INTERSECTIONAL BIAS EVALUATION (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Intersectional Bias Evaluation (Tier 6)</div>
            <div class="level-subtitle">Detecting compound disparities across multi-attribute intersectional subgroups ($A_1 \times A_2$).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Intersectional Bias Evaluation</h3>
                <p>Intersectional bias evaluation examines model performance for combinations of protected attributes simultaneously, such as the joint combination of a specific gender and a specific racial group, rather than only evaluating each protected attribute independently, since bias can concentrate specifically at an attribute intersection in a way neither single-attribute analysis would reveal on its own.</p>
                <p>This matters because a model can pass separate fairness audits for gender alone and for race alone while still exhibiting severe disparity for a specific intersectional subgroup, since the single-attribute audits each average across the other attribute's categories, a statistical averaging that can mathematically mask a concentrated intersectional disparity even when both marginal audits individually report acceptable results.</p>
                <ul>
                    <li><strong>Intersection-Specific Bias Concentration:</strong> Bias can concentrate specifically at a protected-attribute intersection in a way neither single-attribute analysis would reveal, requiring joint-combination evaluation.</li><li><strong>Marginal-Audit Averaging Masking:</strong> A model can pass separate gender and race audits individually while a specific intersectional subgroup suffers severe disparity, since each marginal audit averages across the other attribute's categories.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Disparity}(\text{gender} \cap \text{race}) \gg \max\left(\text{Disparity}(\text{gender}), \text{Disparity}(\text{race})\right) \text{ possible}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Intersectional Bias Evaluation</h3>
                <p>Implementing intersectional bias evaluation requires sufficient sample size within each specific intersectional subgroup to compute statistically reliable disparity metrics, a requirement that becomes increasingly difficult to satisfy as more protected attributes are combined, since the number of distinct intersectional subgroups grows multiplicatively while total available data stays fixed.</p>
                <p>This sample-size constraint forces a practical tradeoff in intersectional audit design: auditing every possible combination of protected attributes in full generality quickly becomes statistically infeasible, requiring the audit to prioritize specific intersections with plausible real-world relevance or historical evidence of disparity rather than attempting uniformly exhaustive coverage across every mathematically possible combination.</p>
                <ul>
                    <li><strong>Multiplicative Subgroup Growth Challenge:</strong> The number of distinct intersectional subgroups grows multiplicatively as more attributes combine, while total available data stays fixed, straining statistical reliability.</li><li><strong>Prioritized-Intersection Practical Tradeoff:</strong> Full exhaustive intersectional coverage becomes statistically infeasible, requiring prioritization of intersections with plausible real-world relevance or historical disparity evidence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{subgroups}} = \prod_{i} |\text{Categories}_i|, \quad \text{sample size per subgroup} = \frac{N_{\text{total}}}{N_{\text{subgroups}}} \downarrow \text{ rapidly}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Intersectional Bias Evaluation</h3>
                <p>A production failure mode here is intersectional blind spot persistence, where a specific intersectional subgroup's disparity remains undetected across multiple audit cycles simply because that particular intersection was never prioritized for evaluation, accumulating real-world harm for that subgroup without any audit ever flagging it.</p>
                <p>Governance against blind spot persistence requires periodically expanding the set of audited intersections based on emerging evidence, such as user complaint patterns or demographic shifts in the user base, rather than treating the initially prioritized intersection list as a permanently fixed audit scope, since the intersections most worth auditing can themselves change as the system's actual user population and usage patterns evolve over time.</p>
                <ul>
                    <li><strong>Blind Spot Persistence Failure Mode:</strong> A specific intersection's disparity remains undetected across multiple audit cycles simply because it was never prioritized, accumulating unflagged real-world harm.</li><li><strong>Evidence-Driven Scope Expansion Requirement:</strong> Audited intersections must periodically expand based on emerging evidence like complaint patterns, since which intersections matter most can change as the user population evolves.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AuditScope}(t) \text{ expanded based on emerging evidence, not fixed permanently from initial prioritization}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Equalized Odds & Disparate Impact Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying algorithmic fairness metrics, demographic parity, equalized odds, and debiasing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fairness Regularization Penalty (gamma)</span><span class="ctrl-val" id="biasfairness_l6_c1_val">1.5gamma</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l6_c1" min="0.1" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('biasfairness_l6_c1_val').innerText = this.value + 'gamma'; updateLab_biasfairness_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Protected Group Base Rate Ratio</span><span class="ctrl-val" id="biasfairness_l6_c2_val">0.6ratio</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l6_c2" min="0.2" max="1.0" step="0.05" value="0.6" oninput="document.getElementById('biasfairness_l6_c2_val').innerText = this.value + 'ratio'; updateLab_biasfairness_6();">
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
                <div class="ro-label">Equalized Odds Disparity Gap</div>
                <div class="ro-val" id="biasfairness_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overall Model Accuracy Retention (%)</div>
                <div class="ro-val" id="biasfairness_l6_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-biasfairness_l6_q1">
            <div class="quiz-q-text">Why can a model pass separate fairness audits for gender alone and race alone while still exhibiting severe disparity for a specific gender-and-race intersection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q1', 0)">A) Single-attribute audits each average across the other attribute's categories, a statistical averaging that can mathematically mask a concentrated intersectional disparity</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q1', 1)">B) Passing separate single-attribute audits always automatically guarantees passing every possible intersectional audit too</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q1', 2)">C) Intersectional disparity can only ever occur if both single-attribute audits have also already failed individually</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q1', 3)">D) Averaging across attribute categories always reveals rather than conceals any concentrated subgroup disparity</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l6_q2">
            <div class="quiz-q-text">Why does intersectional audit design require prioritizing specific attribute combinations rather than attempting uniformly exhaustive coverage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q2', 0)">A) The number of distinct intersectional subgroups grows multiplicatively as more attributes combine, while total available data stays fixed, straining statistical reliability</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q2', 1)">B) Sample size per intersectional subgroup always remains constant regardless of how many protected attributes are combined</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q2', 2)">C) Exhaustive coverage of every possible attribute combination is always statistically feasible with any dataset size</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q2', 3)">D) The number of intersectional subgroups has no relationship to how many protected attributes are being combined</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l6_q3">
            <div class="quiz-q-text">Why must the set of audited intersections be periodically expanded based on emerging evidence rather than treated as permanently fixed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q3', 0)">A) The intersections most worth auditing can themselves change as the system's actual user population and usage patterns evolve over time</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q3', 1)">B) The initially prioritized intersection list always remains the single most relevant set indefinitely with no need for updates</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q3', 2)">C) User population and usage pattern changes never actually affect which intersectional disparities matter most</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l6_q3', 3)">D) Expanding the audited intersection set over time provides no additional protection against undetected disparities</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Bias and fairness Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in intersectional bias evaluation and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbiasfair6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: UNIVERSAL ALGORITHMIC JUSTICE & EQUITABILITY STANDARDS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Universal Algorithmic Justice & Equitability Standards (Tier 7)</div>
            <div class="level-subtitle">Institutional architectures enforcing non-discrimination and procedural justice.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Universal Algorithmic Justice & Equitability Standards</h3>
                <p>Universal algorithmic justice standards attempt to establish fairness requirements that hold consistently across every deployment context and jurisdiction a system operates within, a significantly more demanding goal than satisfying any single context's locally appropriate fairness definition.</p>
                <p>This universality goal confronts a fundamental tension directly inherited from the impossibility theorems established at lower tiers, since if no single fairness definition can satisfy every mathematical fairness property simultaneously even within one context, a genuinely universal standard across many contexts with potentially different normative priorities faces an even more demanding version of that same fundamental tradeoff.</p>
                <ul>
                    <li><strong>Cross-Context Consistency Goal:</strong> Universal standards attempt fairness requirements holding consistently across every deployment context and jurisdiction, more demanding than any single context's locally appropriate definition.</li><li><strong>Inherited Impossibility Tension:</strong> If no single definition satisfies every fairness property even within one context, universality across many contexts with different priorities faces an even more demanding version of that tradeoff.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UniversalStandard} \supseteq \bigcap_{\text{contexts}} \text{LocallyAppropriateDefinition}(\text{context}), \text{ constrained by impossibility results}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Universal Algorithmic Justice & Equitability Standards</h3>
                <p>Implementing a universal equitability standard in practice requires a layered architecture separating an invariant core set of minimum fairness guarantees that apply everywhere from a context-adaptable layer that permits locally appropriate fairness definitions to supplement that core within each specific deployment's actual context.</p>
                <p>This layered approach specifically avoids the failure mode of either an overly rigid single global standard that ignores legitimate contextual variation or an overly permissive locally-defined-everything approach that provides no consistent floor, instead establishing the minimum invariant core through broad consensus while still allowing meaningful context-specific adaptation above that floor.</p>
                <ul>
                    <li><strong>Invariant-Core-Plus-Adaptable-Layer Architecture:</strong> A minimum fairness guarantee core applies everywhere, supplemented by a context-adaptable layer permitting locally appropriate definitions within each deployment's actual context.</li><li><strong>Avoiding Both Rigidity and Permissiveness Extremes:</strong> The layered approach avoids both an overly rigid single global standard ignoring legitimate variation and an overly permissive approach providing no consistent floor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Standard}_{\text{applied}} = \text{InvariantCore} \cup \text{ContextAdaptableLayer}(\text{deployment context})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Universal Algorithmic Justice & Equitability Standards</h3>
                <p>A production failure mode here is core erosion, where pressure to accommodate a specific context's business or operational constraints gradually weakens the supposedly invariant core fairness guarantees, each individual exception seeming locally reasonable while the cumulative effect hollows out the floor the universal standard was meant to guarantee everywhere.</p>
                <p>Governance against core erosion requires an independent review process specifically authorized to reject proposed context-specific exceptions that would weaken the invariant core, structurally separate from the teams proposing those exceptions, since a team with both the authority to grant exceptions and the operational incentive to accommodate business constraints faces an inherent conflict of interest in consistently protecting a floor that exists precisely to resist those same operational pressures.</p>
                <ul>
                    <li><strong>Core Erosion Failure Mode:</strong> Pressure to accommodate specific contextual constraints gradually weakens the invariant core, each exception seeming locally reasonable while cumulatively hollowing out the universal floor.</li><li><strong>Independent Review Structural Separation:</strong> An independent review process authorized to reject core-weakening exceptions, structurally separate from teams proposing them, resolves the inherent conflict of interest in self-policing operational pressure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ExceptionApproval} \perp \text{ExceptionProposingTeam} \quad \text{(structurally independent review authority)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Equalized Odds & Disparate Impact Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying algorithmic fairness metrics, demographic parity, equalized odds, and debiasing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fairness Regularization Penalty (gamma)</span><span class="ctrl-val" id="biasfairness_l7_c1_val">1.5gamma</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l7_c1" min="0.1" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('biasfairness_l7_c1_val').innerText = this.value + 'gamma'; updateLab_biasfairness_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Protected Group Base Rate Ratio</span><span class="ctrl-val" id="biasfairness_l7_c2_val">0.6ratio</span></div>
                    <input type="range" class="ctrl-slider" id="biasfairness_l7_c2" min="0.2" max="1.0" step="0.05" value="0.6" oninput="document.getElementById('biasfairness_l7_c2_val').innerText = this.value + 'ratio'; updateLab_biasfairness_7();">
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
                <div class="ro-label">Equalized Odds Disparity Gap</div>
                <div class="ro-val" id="biasfairness_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Overall Model Accuracy Retention (%)</div>
                <div class="ro-val" id="biasfairness_l7_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-biasfairness_l7_q1">
            <div class="quiz-q-text">Why does the goal of universal algorithmic justice face an even more demanding version of the tension established by fairness impossibility theorems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q1', 0)">A) If no single fairness definition satisfies every property even within one context, universality across many contexts with different priorities faces an amplified version of that same tradeoff</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q1', 1)">B) Impossibility theorems only apply within a single context and have no relevance to universal cross-context standards</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q1', 2)">C) Universal standards across many contexts always resolve the tensions that exist within any single individual context</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q1', 3)">D) Achieving universal fairness across contexts is always strictly easier than achieving fairness within just one context</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l7_q2">
            <div class="quiz-q-text">Why does a layered invariant-core-plus-adaptable-layer architecture avoid both an overly rigid and an overly permissive approach to universal fairness standards?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q2', 0)">A) A minimum guarantee core applies everywhere while a context-adaptable layer permits locally appropriate definitions above that floor, avoiding both extremes</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q2', 1)">B) A single rigid global standard with no contextual adaptation always produces the best universal fairness outcome</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q2', 2)">C) Allowing every context to define its own fairness criteria with no shared floor always produces acceptable universal results</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q2', 3)">D) Invariant cores and context-adaptable layers always produce identical fairness outcomes with no meaningful distinction</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-biasfairness_l7_q3">
            <div class="quiz-q-text">Why must the authority to approve exceptions to the invariant fairness core be structurally separate from teams proposing those exceptions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q3', 0)">A) A team with both the authority to grant exceptions and the operational incentive to accommodate business constraints faces an inherent conflict of interest in protecting the floor</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q3', 1)">B) Teams proposing business-driven exceptions never actually have any incentive to weaken fairness guarantees</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q3', 2)">C) Granting exception-approval authority to the same team proposing exceptions always produces equally protective outcomes</button><button class="quiz-option" onclick="checkQuiz('biasfairness_l7_q3', 3)">D) Conflict of interest has no relationship to whether an invariant fairness core is successfully protected over time</button>
            </div>
            <div class="quiz-explanation" id="exp-biasfairness_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Bias and fairness Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in universal algorithmic justice & equitability standards and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbiasfair7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Algorithmic Fairness & Disparity Mitigation</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-BIASFAIR-L1-00000000-VERIFIED</div>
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
    "biasfairness_l1_q1": {
        "correct": 0,
        "exp": "Because satisfying one fairness definition does not guarantee satisfying another, and the two can directly conflict, selecting which definition to pursue is itself a substantive decision with real consequences for which groups experience which outcomes."
    },
    "biasfairness_l1_q2": {
        "correct": 0,
        "exp": "Because fairness metrics are computed conditional on the protected attribute, auditing requires that attribute even though it's excluded from the model's actual decision-making input, necessitating two distinct data paths serving different purposes."
    },
    "biasfairness_l1_q3": {
        "correct": 0,
        "exp": "Because data distributions can shift after deployment, a feature correlation with the protected attribute that did not exist at validation time can emerge later, requiring continuous monitoring rather than a single development-time check."
    },
    "biasfairness_l2_q1": {
        "correct": 0,
        "exp": "Because equalized odds specifically requires both false positive and false negative rates to each be equal across groups, two groups could have the same overall accuracy while experiencing very different mixes of these two error types, violating equalized odds despite equal accuracy."
    },
    "biasfairness_l2_q2": {
        "correct": 0,
        "exp": "Because selecting the correct group-specific threshold for a given case requires knowing that case's protected attribute value at the moment of decision, this directly conflicts with any policy mandating the attribute never be used in the live pipeline."
    },
    "biasfairness_l2_q3": {
        "correct": 0,
        "exp": "Because the real-world data a deployed model encounters can shift over time, thresholds calibrated once at deployment can drift out of correct calibration, silently reintroducing the very disparity they were originally set to eliminate."
    },
    "biasfairness_l3_q1": {
        "correct": 0,
        "exp": "Because certain fairness definitions are mathematically proven incompatible under realistic conditions, pursuing one definition guarantees some degree of violation of another, forcing an explicit, conscious prioritization decision rather than a value-neutral technical choice."
    },
    "biasfairness_l3_q2": {
        "correct": 0,
        "exp": "Because the impossibility theorem rules out a single model satisfying every competing fairness criterion simultaneously, the practical implementation must instead quantify and present the tradeoff between metrics, letting stakeholders choose a point on that frontier."
    },
    "biasfairness_l3_q3": {
        "correct": 0,
        "exp": "Because different fairness definitions impose different tradeoffs on which groups bear which error risks, an unnoticed drift between definitions during retraining silently shifts this real-world risk distribution without anyone having deliberately decided to make that change."
    },
    "biasfairness_l4_q1": {
        "correct": 0,
        "exp": "Because each technique operates at a distinct stage of the pipeline with its own specific requirements, such as data access or retraining feasibility, the appropriate choice depends on practical constraints rather than the three being freely interchangeable."
    },
    "biasfairness_l4_q2": {
        "correct": 0,
        "exp": "Because the acceptable level of accuracy sacrifice varies by application, a weighting appropriate for one context like lending might be unacceptable in another like medical diagnosis, requiring the full tradeoff curve to be validated rather than fixing one default value."
    },
    "biasfairness_l4_q3": {
        "correct": 0,
        "exp": "Because the output-stage correction does not address the actual root cause in the data, it can appear to resolve the measured disparity while leaving the underlying issue intact, allowing it to resurface later in a different measurable form."
    },
    "biasfairness_l5_q1": {
        "correct": 0,
        "exp": "Because single-language auditing only examines performance within one language, it structurally cannot reveal a disparity that exists specifically between languages, such as degraded performance on lower-resource languages the model was less exposed to during training."
    },
    "biasfairness_l5_q2": {
        "correct": 0,
        "exp": "Because naive translation can shift task difficulty in ways unrelated to the model's actual capability, the resulting measured performance gap conflates genuine capability differences with translation-artifact-driven differences unless carefully controlled for."
    },
    "biasfairness_l5_q3": {
        "correct": 0,
        "exp": "Because passing audits on only a handful of major languages while most actual traffic languages remain unaudited creates false confidence, explicitly reporting coverage as a fraction of real traffic volume reveals how much of actual usage the audit genuinely represents."
    },
    "biasfairness_l6_q1": {
        "correct": 0,
        "exp": "Because each single-attribute audit averages performance across the other attribute's categories, a severe disparity concentrated at one specific intersection can be mathematically diluted into an acceptable-looking average in both marginal audits, masking the real problem."
    },
    "biasfairness_l6_q2": {
        "correct": 0,
        "exp": "Because combining more attributes multiplies the number of distinct subgroups while total data remains fixed, per-subgroup sample size shrinks rapidly, making full exhaustive coverage statistically infeasible and requiring prioritization of the most relevant intersections."
    },
    "biasfairness_l6_q3": {
        "correct": 0,
        "exp": "Because the user population and usage patterns a system serves can shift over time, the intersections most relevant to audit can also change, requiring periodic expansion of audit scope based on emerging evidence rather than relying on a fixed initial prioritization."
    },
    "biasfairness_l7_q1": {
        "correct": 0,
        "exp": "Because impossibility results already show no single definition satisfies every fairness property within one context, extending that goal universally across many contexts with potentially different normative priorities compounds rather than resolves this fundamental tension."
    },
    "biasfairness_l7_q2": {
        "correct": 0,
        "exp": "By establishing a minimum invariant core that applies everywhere while still permitting a context-adaptable layer above it, this architecture avoids both the rigidity of ignoring legitimate contextual variation and the permissiveness of providing no consistent fairness floor."
    },
    "biasfairness_l7_q3": {
        "correct": 0,
        "exp": "Because a team facing operational pressure to accommodate business constraints has an inherent incentive to approve exceptions, granting that same team exception-approval authority creates a structural conflict of interest that an independent review process specifically avoids."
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
        "title": "Bias and fairness Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in mathematical definitions of algorithmic fairness and verified AI safety simulation performance."
    },
    "2": {
        "title": "Bias and fairness Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in equalized odds & error rate parity and verified AI safety simulation performance."
    },
    "3": {
        "title": "Bias and fairness Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fairness impossibility theorems and verified AI safety simulation performance."
    },
    "4": {
        "title": "Bias and fairness Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in pre-processing, in-processing & post-processing debiasing and verified AI safety simulation performance."
    },
    "5": {
        "title": "Bias and fairness Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in multilingual & cross-cultural disparity auditing and verified AI safety simulation performance."
    },
    "6": {
        "title": "Bias and fairness Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in intersectional bias evaluation and verified AI safety simulation performance."
    },
    "7": {
        "title": "Bias and fairness Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in universal algorithmic justice & equitability standards and verified AI safety simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsbiasfair' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-BIASFAIR-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_biasfairness_1() {

                var v1 = parseFloat(document.getElementById('biasfairness_l1_c1').value);
                var v2 = parseFloat(document.getElementById('biasfairness_l1_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (1 * 0.88)).toFixed(1);
                document.getElementById('biasfairness_l1_r1').innerText = score + ' Units (Level 1)';
                document.getElementById('biasfairness_l1_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_biasfairness_2() {

                var v1 = parseFloat(document.getElementById('biasfairness_l2_c1').value);
                var v2 = parseFloat(document.getElementById('biasfairness_l2_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (2 * 0.88)).toFixed(1);
                document.getElementById('biasfairness_l2_r1').innerText = score + ' Units (Level 2)';
                document.getElementById('biasfairness_l2_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_biasfairness_3() {

                var v1 = parseFloat(document.getElementById('biasfairness_l3_c1').value);
                var v2 = parseFloat(document.getElementById('biasfairness_l3_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (3 * 0.88)).toFixed(1);
                document.getElementById('biasfairness_l3_r1').innerText = score + ' Units (Level 3)';
                document.getElementById('biasfairness_l3_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_biasfairness_4() {

                var v1 = parseFloat(document.getElementById('biasfairness_l4_c1').value);
                var v2 = parseFloat(document.getElementById('biasfairness_l4_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (4 * 0.88)).toFixed(1);
                document.getElementById('biasfairness_l4_r1').innerText = score + ' Units (Level 4)';
                document.getElementById('biasfairness_l4_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_biasfairness_5() {

                var v1 = parseFloat(document.getElementById('biasfairness_l5_c1').value);
                var v2 = parseFloat(document.getElementById('biasfairness_l5_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (5 * 0.88)).toFixed(1);
                document.getElementById('biasfairness_l5_r1').innerText = score + ' Units (Level 5)';
                document.getElementById('biasfairness_l5_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_biasfairness_6() {

                var v1 = parseFloat(document.getElementById('biasfairness_l6_c1').value);
                var v2 = parseFloat(document.getElementById('biasfairness_l6_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (6 * 0.88)).toFixed(1);
                document.getElementById('biasfairness_l6_r1').innerText = score + ' Units (Level 6)';
                document.getElementById('biasfairness_l6_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_biasfairness_7() {

                var v1 = parseFloat(document.getElementById('biasfairness_l7_c1').value);
                var v2 = parseFloat(document.getElementById('biasfairness_l7_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (7 * 0.88)).toFixed(1);
                document.getElementById('biasfairness_l7_r1').innerText = score + ' Units (Level 7)';
                document.getElementById('biasfairness_l7_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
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
    updateLab_biasfairness_1();
    updateLab_biasfairness_2();
    updateLab_biasfairness_3();
    updateLab_biasfairness_4();
    updateLab_biasfairness_5();
    updateLab_biasfairness_6();
    updateLab_biasfairness_7();
    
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
