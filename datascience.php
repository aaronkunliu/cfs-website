<?php
// CFS Data Science
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Data Science | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Data Science: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete end-to-end discipline of turning raw signals into predictive models and actionable insight: exploratory data analysis, hypothesis testing, supervised and unsupervised learning, deep neural representations, and scalable production machine learning pipelines.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/datascience.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Data Science | CFS Masterclasses">
    <meta property="og:description" content="The complete end-to-end discipline of turning raw signals into predictive models and actionable insight: exploratory data analysis, hypothesis testing, supervised and unsupervised learning, deep neural representations, and scalable production machine learning pipelines.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/datascience.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php" style="color: #76b900; font-weight: 700;">Data Science <span class="univ-badge">Active</span></a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Exploratory Data Analysis to Deep Representation Learning & Distributed MLOps
    </div>
    <h1>Data Science</h1>
    <p>The complete end-to-end discipline of turning raw signals into predictive models and actionable insight: exploratory data analysis, hypothesis testing, supervised and unsupervised learning, deep neural representations, and scalable production machine learning pipelines.</p>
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

<!-- LEVEL 1: FINDING CLUES IN NUMBERS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Finding Clues in Numbers</div>
            <div class="level-subtitle">Discover how scientists collect observations, organize tables, draw charts, and find patterns hidden inside data.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is Data?</h3>
                <p>Every time you measure your height, count the birds in your backyard, or record the temperature, you are collecting data! Data is simply information about the world collected in an orderly way.</p>
                <p>Data scientists arrange these clues in tables of rows and columns. Each row is one observation (like one student), and each column is a feature (like their age, height, or favorite color).</p>
                <ul>
                    <li><strong>Observation:</strong> A single recorded event, person, or measurement.</li><li><strong>Feature:</strong> A specific measurable property (e.g. weight, temperature, count).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dataset} = \{(\mathbf{x}_i, y_i)\}_{i=1}^N$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Visualizing with Charts and Histograms</h3>
                <p>A huge list of numbers can be impossible for human eyes to understand. By drawing pictures called charts, patterns jump out instantly! Bar charts compare categories, and scatter plots reveal relationships between two measurements.</p>
                <p>A histogram shows how often numbers occur. When scores bunch up in the middle with fewer very high or very low numbers, it forms the famous bell curve.</p>
                <ul>
                    <li><strong>Bar Chart:</strong> Compares discrete categories (e.g. apple vs orange sales).</li><li><strong>Histogram:</strong> Displays the distribution of continuous numerical values into bins.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bin Width} = \frac{\text{Max} - \text{Min}}{k \text{ bins}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Average and the Spread</h3>
                <p>The most common way to summarize a dataset is with its average (or mean). You add up all the numbers and divide by how many numbers there are.</p>
                <p>The spread tells us whether all the numbers are close to the average or scattered far and wide.</p>
                <ul>
                    <li><strong>Mean ($\mu$):</strong> The arithmetic balance point of all numbers.</li><li><strong>Range:</strong> The difference between the highest and lowest observation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu = \frac{1}{N} \sum_{i=1}^N x_i$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Interactive Sample Mean & Variance Explorer</div>
            <div class="lab-subtitle">Adjust sample points to see how the arithmetic mean shifts in real time.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Observation 1</span><span class="ctrl-val" id="s1_l1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="s1_l1" min="1" max="100" step="1" value="20" oninput="document.getElementById('s1_l1_val').innerText = this.value + ''; updateLab_datascience_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Observation 2</span><span class="ctrl-val" id="s2_l1_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="s2_l1" min="1" max="100" step="1" value="50" oninput="document.getElementById('s2_l1_val').innerText = this.value + ''; updateLab_datascience_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Observation 3</span><span class="ctrl-val" id="s3_l1_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="s3_l1" min="1" max="100" step="1" value="80" oninput="document.getElementById('s3_l1_val').innerText = this.value + ''; updateLab_datascience_1();">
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
                <div class="ro-label">Calculated Sample Mean ($\mu$)</div>
                <div class="ro-val" id="mean_out_l1">50.0</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Data Range (Max - Min)</div>
                <div class="ro-val" id="range_out_l1">60</div>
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
        <div class="quiz-q-wrap" id="q-datascience_l1_q1">
            <div class="quiz-q-text">What is the arithmetic mean of the numbers 10, 20, and 30?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q1', 0)">A) 20</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q1', 1)">B) 15</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q1', 2)">C) 25</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q1', 3)">D) 30</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l1_q2">
            <div class="quiz-q-text">In a data science table, what does each row typically represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q2', 0)">A) A single observation or instance</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q2', 1)">B) A mathematical equation</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q2', 2)">C) A column title</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q2', 3)">D) A software library</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l1_q3">
            <div class="quiz-q-text">Which type of chart is best suited to display how continuous numbers are distributed into frequency bins?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q3', 0)">A) Histogram</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q3', 1)">B) Pie chart</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q3', 2)">C) Flowchart</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l1_q3', 3)">D) Venn diagram</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Data Explorer Certificate</h4>
            <p>Conferred for foundational skills in data collection, tabular organization, chart visualization, and arithmetic summaries.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdsc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: DATA WRANGLING & EXPLORATORY ANALYSIS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Data Wrangling & Exploratory Analysis</div>
            <div class="level-subtitle">Cleaning messy data, handling missing values, standardizing scales, detecting outliers, and calculating correlation coefficients.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Cleaning Messy Datasets</h3>
                <p>Real-world data is rarely clean. Sensors glitch, users skip form questions, and duplicate records appear. Data scientists spend up to 70% of their time wrangling and cleaning data before training any model.</p>
                <p>We must choose strategies for handling missing values: dropping incomplete rows, imputing with the median or mean, or using predictive imputation models.</p>
                <ul>
                    <li><strong>Imputation:</strong> Replacing missing data points with statistically reasoned estimates.</li><li><strong>Data Deduplication:</strong> Identifying and merging redundant records.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tilde{x} = \text{median}(X_{\text{observed}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Feature Scaling & Standardization</h3>
                <p>If one feature is measured in millimeters (0 to 10,000) and another in kilograms (0.1 to 2.0), machine learning algorithms can mistakenly believe the larger number is much more important.</p>
                <p>Standardization (Z-score normalization) transforms features to have a mean of 0 and a standard deviation of 1. Min-Max normalization rescales all values to lie between 0 and 1.</p>
                <ul>
                    <li><strong>Z-score Normalization:</strong> $z = \frac{x - \mu}{\sigma}$.</li><li><strong>Min-Max Scaling:</strong> $x' = \frac{x - x_{\min}}{x_{\max} - x_{\min}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$z = \frac{x - \mu}{\sigma}, \quad x_{\text{norm}} = \frac{x - x_{\min}}{x_{\max} - x_{\min}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Correlation & Linear Relationships</h3>
                <p>The Pearson correlation coefficient ($r$) measures the strength and direction of a linear relationship between two variables. Values range from -1 (perfect negative correlation) to +1 (perfect positive correlation).</p>
                <p>A critical mantra in science: Correlation does not imply causation! Just because ice cream sales and sunburns both rise in July does not mean eating ice cream causes sunburns—both are driven by the hot summer sun.</p>
                <ul>
                    <li><strong>Pearson $r$:</strong> Normalized covariance between two continuous features.</li><li><strong>Confounding Variable:</strong> An unseen third factor influencing both measured variables.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$r = \frac{\sum (x_i - \bar{x})(y_i - \bar{y})}{\sqrt{\sum (x_i - \bar{x})^2 \sum (y_i - \bar{y})^2}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Z-Score Standardization Lab</div>
            <div class="lab-subtitle">Transform raw values into standardized Z-scores based on variable mean and standard deviation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Raw Feature Value ($x$)</span><span class="ctrl-val" id="raw_val_l2_val">130</span></div>
                    <input type="range" class="ctrl-slider" id="raw_val_l2" min="0" max="200" step="5" value="130" oninput="document.getElementById('raw_val_l2_val').innerText = this.value + ''; updateLab_datascience_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Feature Mean ($\mu$)</span><span class="ctrl-val" id="feat_mean_l2_val">100</span></div>
                    <input type="range" class="ctrl-slider" id="feat_mean_l2" min="50" max="150" step="5" value="100" oninput="document.getElementById('feat_mean_l2_val').innerText = this.value + ''; updateLab_datascience_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation ($\sigma$)</span><span class="ctrl-val" id="feat_std_l2_val">15</span></div>
                    <input type="range" class="ctrl-slider" id="feat_std_l2" min="5" max="30" step="1" value="15" oninput="document.getElementById('feat_std_l2_val').innerText = this.value + ''; updateLab_datascience_2();">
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
                <div class="ro-label">Standardized Z-Score ($z$)</div>
                <div class="ro-val" id="zscore_out_l2">+2.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Statistical Interpretation</div>
                <div class="ro-val" id="interp_out_l2">Above Average (+2σ)</div>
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
        <div class="quiz-q-wrap" id="q-datascience_l2_q1">
            <div class="quiz-q-text">What is the formula for Z-score normalization of an observation $x$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q1', 0)">A) $z = \frac{x - \mu}{\sigma}$</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q1', 1)">B) $z = x \times \mu \times \sigma$</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q1', 2)">C) $z = \frac{\mu}{\sigma}$</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q1', 3)">D) $z = x - \text{min}(X)$</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l2_q2">
            <div class="quiz-q-text">What does a Pearson correlation coefficient of $r = -0.92$ indicate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q2', 0)">A) A strong negative linear relationship</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q2', 1)">B) No relationship whatsoever</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q2', 2)">C) A weak positive relationship</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q2', 3)">D) Calculation error (correlation cannot be negative)</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l2_q3">
            <div class="quiz-q-text">Why is 'correlation does not imply causation' a core rule in data science?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q3', 0)">A) Two variables can be correlated due to an unmeasured confounding factor without one causing the other</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q3', 1)">B) Computers cannot calculate causation</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q3', 2)">C) Correlation is only defined for numbers greater than 100</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l2_q3', 3)">D) Causation requires an infinite number of data points</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Data Wrangling & Exploratory Analysis Certificate</h4>
            <p>Conferred for competence in missing value imputation, outlier detection, feature standardization, and bivariate correlation analysis.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdsc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: STATISTICAL INFERENCE & HYPOTHESIS TESTING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Statistical Inference & Hypothesis Testing</div>
            <div class="level-subtitle">Null hypotheses, p-values, Type I/II errors, Student's t-test, ANOVA, and bootstrap confidence intervals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Null Hypothesis & P-Values</h3>
                <p>When testing a new website layout, drug, or silicon fabrication recipe, we must verify that observed improvements aren't just random luck. We start with the Null Hypothesis ($H_0$): there is no true difference.</p>
                <p>The p-value is the probability of observing results at least as extreme as ours assuming $H_0$ is true. If $p &lt; 0.05$, we reject the null hypothesis and claim statistical significance at the 95% confidence level.</p>
                <ul>
                    <li><strong>Null Hypothesis ($H_0$):</strong> Default assumption of no effect or equivalence.</li><li><strong>Significance Threshold ($\alpha$):</strong> Risk threshold for Type I false positives (conventionally 0.05 or 0.01).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$p = P(\text{Data} \mid H_0) \le \alpha \implies \text{Reject } H_0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Two-Sample T-Tests & ANOVA</h3>
                <p>Student's two-sample t-test compares the means of two independent groups to determine if they originate from the same underlying population.</p>
                <p>When comparing three or more groups simultaneously, running multiple t-tests inflates the overall false positive rate. Analysis of Variance (ANOVA) computes the F-statistic by comparing between-group variance to within-group variance.</p>
                <ul>
                    <li><strong>t-Statistic:</strong> Difference in group means divided by pooled standard error.</li><li><strong>F-Statistic:</strong> Ratio of explained variance between groups to unexplained error variance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t = \frac{\bar{x}_1 - \bar{x}_2}{\sqrt{\frac{s_1^2}{n_1} + \frac{s_2^2}{n_2}}}, \quad F = \frac{\text{MS}_{\text{between}}}{\text{MS}_{\text{within}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Confidence Intervals & Bootstrapping</h3>
                <p>A point estimate alone is incomplete without an interval quantifying uncertainty. A 95% Confidence Interval (CI) means that 95% of such intervals constructed from repeated sampling will contain the true population parameter.</p>
                <p>Bootstrapping is a powerful non-parametric technique: by resampling with replacement thousands of times from our existing data, we construct empirical sampling distributions without assuming a Gaussian shape.</p>
                <ul>
                    <li><strong>Standard Error ($SE$):</strong> Standard deviation of the sample estimate distribution ($SE = s / \sqrt{n}$).</li><li><strong>Resampling with Replacement:</strong> Drawing $N$ items from $N$ samples where each item can be selected multiple times.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CI}_{95\%} = \bar{x} \pm 1.96 \times \frac{s}{\sqrt{n}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Two-Sample T-Test Significance Lab</div>
            <div class="lab-subtitle">Evaluate whether an A/B test conversion uplift is statistically significant under varying sample sizes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size per Group ($n$)</span><span class="ctrl-val" id="sample_n_l3_val">400</span></div>
                    <input type="range" class="ctrl-slider" id="sample_n_l3" min="50" max="2000" step="50" value="400" oninput="document.getElementById('sample_n_l3_val').innerText = this.value + ''; updateLab_datascience_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Observed Mean Difference ($\Delta$)</span><span class="ctrl-val" id="delta_l3_val">2.5</span></div>
                    <input type="range" class="ctrl-slider" id="delta_l3" min="0.5" max="10.0" step="0.5" value="2.5" oninput="document.getElementById('delta_l3_val').innerText = this.value + ''; updateLab_datascience_3();">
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
                <div class="ro-label">Computed t-Statistic</div>
                <div class="ro-val" id="tstat_out_l3">2.89</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conclusion ($\alpha=0.05$)</div>
                <div class="ro-val" id="sig_out_l3">Statistically Significant (p < 0.01)</div>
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
        <div class="quiz-q-wrap" id="q-datascience_l3_q1">
            <div class="quiz-q-text">What is a Type I error in statistical hypothesis testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q1', 0)">A) Rejecting the null hypothesis when it is actually true (False Positive)</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q1', 1)">B) Failing to reject the null hypothesis when it is false (False Negative)</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q1', 2)">C) Calculating the mean incorrectly</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q1', 3)">D) Having too small of a sample size</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l3_q2">
            <div class="quiz-q-text">What happens to the standard error of the mean ($SE$) as sample size $n$ quadruples ($4\times$)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q2', 0)">A) It is cut in half ($1/2$)</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q2', 1)">B) It doubles ($2\times$)</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q2', 2)">C) It is reduced to one fourth ($1/4$)</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q2', 3)">D) It remains unchanged</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l3_q3">
            <div class="quiz-q-text">Why is ANOVA preferred over multiple pairwise t-tests when comparing 4 groups?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q3', 0)">A) It prevents alpha-inflation (compounding false positive error rate)</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q3', 1)">B) t-tests only work on letters, not numbers</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q3', 2)">C) ANOVA requires zero data points</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l3_q3', 3)">D) ANOVA guarantees 100% accuracy</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Statistical Inference & Hypothesis Testing Certificate</h4>
            <p>Conferred for mastery of hypothesis formulation, p-value calculation, parametric t-tests, ANOVA, and bootstrap confidence intervals.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdsc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SUPERVISED LEARNING: REGRESSION & CLASSIFICATION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Supervised Learning: Regression & Classification</div>
            <div class="level-subtitle">Cost functions, gradient descent, regularized linear models (Lasso/Ridge), decision trees, random forests, and cross-validation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Linear & Logistic Regression</h3>
                <p>Supervised learning trains models on labeled input-output pairs. In Ordinary Least Squares (OLS) regression, we find weights $\mathbf{w}$ that minimize Mean Squared Error ($MSE$). In classification, logistic regression maps logits through the sigmoid activation $\sigma(z) = \frac{1}{1 + e^{-z}}$ to predict event probabilities.</p>
                <p>Batch gradient descent iteratively updates weights in the opposite direction of the loss gradient: $\mathbf{w} \leftarrow \mathbf{w} - \eta \nabla_w L$.</p>
                <ul>
                    <li><strong>Loss Function:</strong> Mean Squared Error for regression, Binary Cross-Entropy for classification.</li><li><strong>Learning Rate ($\eta$):</strong> Hyperparameter controlling weight update step size per iteration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma(z) = \frac{1}{1 + e^{-z}}, \quad L_{\text{BCE}} = -\frac{1}{N}\sum [y \ln \hat{y} + (1-y)\ln(1-\hat{y})]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Tree Models & Ensemble Methods</h3>
                <p>Decision trees recursively partition feature space into axis-aligned hyperrectangles by choosing splits that maximize information gain or minimize Gini impurity. While single trees easily overfit, ensemble methods combine hundreds of trees into robust predictors.</p>
                <p>Random Forests use bagging (bootstrap aggregating) and random feature subsets to decorrelate individual trees. Gradient Boosted Trees (XGBoost, LightGBM) train trees sequentially, where each new tree fits the residual errors of the existing ensemble.</p>
                <ul>
                    <li><strong>Gini Impurity:</strong> $I_G(p) = 1 - \sum_{k=1}^K p_k^2$.</li><li><strong>Gradient Boosting:</strong> Sequentially fitting weak learners to pseudo-residuals of the loss function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$F_m(x) = F_{m-1}(x) + \gamma_m h_m(x), \quad r_{im} = -\left[\frac{\partial L(y_i, F(x_i))}{\partial F(x_i)}\right]_{F=F_{m-1}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Bias-Variance Tradeoff & Cross-Validation</h3>
                <p>Expected test error consists of three additive components: $\text{Error} = \text{Bias}^2 + \text{Variance} + \text{Irreducible Noise}$. High bias leads to underfitting (model is too simple); high variance leads to overfitting (model memorizes training noise).</p>
                <p>K-fold cross-validation divides data into $K$ equal subsets, training on $K-1$ folds and evaluating on the held-out fold $K$ times to obtain an unbiased estimate of generalization performance.</p>
                <ul>
                    <li><strong>Regularization ($L_1/L_2$):</strong> Penalty terms added to loss to shrink weights and prevent overfitting.</li><li><strong>ROC-AUC Score:</strong> Area Under the Receiver Operating Characteristic curve measuring ranking discrimination across all thresholds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbb{E}[(y - \hat{f})^2] = \text{Bias}[\hat{f}]^2 + \text{Var}[\hat{f}] + \sigma_\epsilon^2$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Bias-Variance Tradeoff & Model Complexity Lab</div>
            <div class="lab-subtitle">Observe the U-shaped validation error curve as polynomial degree increases.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Degree (Model Complexity)</span><span class="ctrl-val" id="poly_deg_l4_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="poly_deg_l4" min="1" max="10" step="1" value="3" oninput="document.getElementById('poly_deg_l4_val').innerText = this.value + ''; updateLab_datascience_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dataset Noise Level ($\sigma$)</span><span class="ctrl-val" id="train_noise_l4_val">0.3</span></div>
                    <input type="range" class="ctrl-slider" id="train_noise_l4" min="0.1" max="1.0" step="0.1" value="0.3" oninput="document.getElementById('train_noise_l4_val').innerText = this.value + ''; updateLab_datascience_4();">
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
                <div class="ro-label">Training MSE Loss</div>
                <div class="ro-val" id="train_err_l4">0.14</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cross-Validation MSE Loss</div>
                <div class="ro-val" id="val_err_l4">0.19</div>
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
        <div class="quiz-q-wrap" id="q-datascience_l4_q1">
            <div class="quiz-q-text">What happens to bias and variance as model complexity increases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q1', 0)">A) Bias decreases and variance increases</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q1', 1)">B) Bias increases and variance decreases</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q1', 2)">C) Both bias and variance decrease to zero</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q1', 3)">D) Both bias and variance increase infinitely</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l4_q2">
            <div class="quiz-q-text">In gradient boosting algorithms like XGBoost, how are subsequent trees constructed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q2', 0)">A) Sequentially, where each tree fits the negative gradient residuals of the previous ensemble</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q2', 1)">B) Independently in parallel using completely separate datasets</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q2', 2)">C) By inverting the decision rules of the first tree</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q2', 3)">D) By averaging random weights without evaluating error</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l4_q3">
            <div class="quiz-q-text">What is the primary advantage of 5-fold cross-validation over a single train/test split?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q3', 0)">A) Provides a more reliable, lower-variance estimate of model generalization performance</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q3', 1)">B) Guarantees that training accuracy reaches 100%</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q3', 2)">C) Reduces model training compute time by 5x</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l4_q3', 3)">D) Eliminates the need to clean messy data</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Supervised Learning & Predictive Modeling Engineer</h4>
            <p>Conferred for proficiency in regression, logistic classification, decision forest ensembles, gradient boosting, and cross-validation pipelines.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdsc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNSUPERVISED LEARNING & CLUSTERING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Unsupervised Learning & Clustering</div>
            <div class="level-subtitle">K-means, Gaussian Mixture Models (EM algorithm), DBSCAN density clustering, t-SNE, UMAP, and autoencoders.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>K-Means & The EM Algorithm</h3>
                <p>When datasets lack ground-truth labels, unsupervised learning discovers inherent groupings. Lloyd's K-Means algorithm partitions $N$ observations into $K$ clusters by alternating between assigning points to the nearest centroid and recalculating centroids.</p>
                <p>Gaussian Mixture Models (GMM) extend this to soft, probabilistic clustering. The Expectation-Maximization (EM) algorithm computes the posterior probability of each point belonging to each Gaussian distribution (E-step) and updates Gaussian means and covariances (M-step).</p>
                <ul>
                    <li><strong>K-Means Inertia:</strong> Within-cluster sum-of-squares: $J = \sum_{k=1}^K \sum_{x \in C_k} ||x - \mu_k||^2$.</li><li><strong>Expectation-Maximization:</strong> Iterative convergence guarantee for latent-variable maximum likelihood.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\gamma_{ik} = \frac{\pi_k \mathcal{N}(x_i \mid \mu_k, \Sigma_k)}{\sum_{j=1}^K \pi_j \mathcal{N}(x_i \mid \mu_j, \Sigma_j)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Density-Based Clustering (DBSCAN)</h3>
                <p>K-Means fails when clusters are non-spherical, have varying densities, or contain severe background noise. DBSCAN (Density-Based Spatial Clustering of Applications with Noise) groups points that are closely packed together within radius $\epsilon$.</p>
                <p>Points are categorized as Core points (having $\ge \text{MinPts}$ neighbors within $\epsilon$), Border points, or Noise points. DBSCAN discovers arbitrary cluster shapes and isolates noise automatically without requiring $K$ to be specified.</p>
                <ul>
                    <li><strong>Core Point:</strong> $|N_\epsilon(p)| \ge \text{MinPts}$.</li><li><strong>Density-Reachable:</strong> Chain of core points connecting point $p$ to point $q$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_\epsilon(p) = \{q \in D \mid \text{dist}(p, q) \le \epsilon\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Non-Linear Dimensionality Reduction</h3>
                <p>Linear projections like PCA can fail to preserve complex manifold geometries. t-SNE (t-Distributed Stochastic Neighbor Embedding) minimizes the Kullback-Leibler (KL) divergence between high-dimensional Gaussian affinities and low-dimensional Student-t affinities.</p>
                <p>UMAP (Uniform Manifold Approximation and Projection) uses Riemannian geometry and fuzzy simplicial sets to preserve both local clustering and global topological relationships with significantly faster runtime.</p>
                <ul>
                    <li><strong>KL Divergence in t-SNE:</strong> $KL(P || Q) = \sum_i \sum_j p_{j|i} \log \frac{p_{j|i}}{q_{j|i}}$.</li><li><strong>UMAP:</strong> High-performance manifold projection preserving local and semi-global neighborhood topology.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$q_{ij} = \frac{(1 + ||y_i - y_j||^2)^{-1}}{\sum_{k} \sum_{l \ne k} (1 + ||y_k - y_l||^2)^{-1}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">K-Means Clustering & Silhouette Score Lab</div>
            <div class="lab-subtitle">Simulate cluster quality across varying number of clusters $K$ using the Silhouette Coefficient.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of Clusters ($K$)</span><span class="ctrl-val" id="k_clusters_l5_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="k_clusters_l5" min="2" max="8" step="1" value="3" oninput="document.getElementById('k_clusters_l5_val').innerText = this.value + ''; updateLab_datascience_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster Separation Distance</span><span class="ctrl-val" id="cluster_sep_l5_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="cluster_sep_l5" min="1.0" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('cluster_sep_l5_val').innerText = this.value + ''; updateLab_datascience_5();">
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
                <div class="ro-label">Mean Silhouette Coefficient</div>
                <div class="ro-val" id="sil_score_l5">0.74</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Clustering Assessment</div>
                <div class="ro-val" id="cluster_qual_l5">Well-Separated Clusters</div>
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
        <div class="quiz-q-wrap" id="q-datascience_l5_q1">
            <div class="quiz-q-text">Why does DBSCAN outperform K-Means on complex arbitrary-shaped data distributions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q1', 0)">A) It clusters based on continuous density connectivity rather than distance to spherical centroids</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q1', 1)">B) It converts all numbers to integers before clustering</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q1', 2)">C) It runs 100 times faster on all datasets</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q1', 3)">D) It forces every single point into exactly one cluster</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l5_q2">
            <div class="quiz-q-text">What loss metric does t-SNE minimize to align low-dimensional coordinates with high-dimensional pairwise affinities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q2', 0)">A) Kullback-Leibler (KL) divergence</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q2', 1)">B) Mean Squared Error</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q2', 2)">C) Gini Impurity</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q2', 3)">D) L1 Manhattan Distance</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l5_q3">
            <div class="quiz-q-text">In Gaussian Mixture Models, what occurs during the M-step of the Expectation-Maximization algorithm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q3', 0)">A) Parameters (means, covariances, mixing coefficients) are re-estimated to maximize expected log-likelihood</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q3', 1)">B) Data points are randomly assigned to clusters</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q3', 2)">C) Features are dropped if they correlate with each other</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l5_q3', 3)">D) The algorithm halts and outputs the labels</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Unsupervised Learning & Manifold Analysis Specialist</h4>
            <p>Conferred for advanced knowledge of K-Means, Expectation-Maximization Gaussian mixtures, DBSCAN density segmentation, and non-linear manifold projections.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdsc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DEEP LEARNING & NEURAL ARCHITECTURES -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Deep Learning & Neural Architectures</div>
            <div class="level-subtitle">Multilayer perceptrons, backpropagation calculus, convolutional filters, transformers, and adaptive optimizers (Adam).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Universal Approximation & Backpropagation</h3>
                <p>The Universal Approximation Theorem proves that a feedforward network with a single non-linear hidden layer can approximate any continuous function on compact subsets of $\mathbb{R}^n$ to arbitrary precision.</p>
                <p>Backpropagation computes the gradient of the scalar loss with respect to every weight parameter by systematically applying the multivariable calculus chain rule backward from output to input.</p>
                <ul>
                    <li><strong>Chain Rule:</strong> $\frac{\partial L}{\partial w_{ij}} = \frac{\partial L}{\partial a_j} \frac{\partial a_j}{\partial z_j} \frac{\partial z_j}{\partial w_{ij}}$.</li><li><strong>Vanishing/Exploding Gradients:</strong> Numerical instability where gradients shrink to zero or blow up over deep layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\delta_j^l = \frac{\partial L}{\partial z_j^l} = \sum_k \delta_k^{l+1} w_{kj}^{l+1} \sigma'(z_j^l)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>CNNs & Shift-Invariant Representations</h3>
                <p>Fully connected layers fail on spatial grid data because parameter counts explode. Convolutional Neural Networks (CNNs) enforce parameter sharing and local receptive fields via 2D spatial cross-correlation kernels.</p>
                <p>Pooling layers and strided convolutions downsample spatial dimensions while increasing channel depth, building hierarchical representations: from Gabor-like edge detectors in early layers to semantic object parts in deep layers.</p>
                <ul>
                    <li><strong>Convolution Operator:</strong> $(I * K)(i, j) = \sum_m \sum_n I(i-m, j-n) K(m, n)$.</li><li><strong>Residual Connections (ResNet):</strong> Skipping layers ($y = F(x) + x$) to enable gradient flow through 1,000+ layers without degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{y} = \mathcal{F}(\mathbf{x}, \{W_i\}) + \mathbf{x} \quad (\text{Residual Block})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Attention Mechanisms & Transformers</h3>
                <p>Recurrent neural networks (RNNs) suffer from sequential computation bottlenecks. Vaswani et al. (2017) introduced the Transformer, replacing recurrence entirely with Scaled Dot-Product Attention.</p>
                <p>Input tokens are projected into Query ($Q$), Key ($K$), and Value ($V$) matrices. Attention scores compute the pairwise similarity between all token pairs simultaneously, allowing constant $O(1)$ path length between any two tokens.</p>
                <ul>
                    <li><strong>Self-Attention Equation:</strong> $\text{Softmax}\left(\frac{QK^T}{\sqrt{d_k}}\right)V$.</li><li><strong>Multi-Head Attention:</strong> Allows the model to jointly attend to information from different representation subspaces.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attention}(Q, K, V) = \text{softmax}\left(\frac{QK^T}{\sqrt{d_k}}\right)V$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Transformer Attention & Memory Footprint Lab</div>
            <div class="lab-subtitle">Calculate the quadratic $O(N^2)$ memory footprint of the attention matrix across context lengths.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sequence Context Length ($N$ tokens)</span><span class="ctrl-val" id="seq_len_l6_val">4096</span></div>
                    <input type="range" class="ctrl-slider" id="seq_len_l6" min="512" max="32768" step="512" value="4096" oninput="document.getElementById('seq_len_l6_val').innerText = this.value + ''; updateLab_datascience_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Heads ($H$)</span><span class="ctrl-val" id="heads_l6_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="heads_l6" min="8" max="64" step="8" value="32" oninput="document.getElementById('heads_l6_val').innerText = this.value + ''; updateLab_datascience_6();">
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
                <div class="ro-val" id="attn_mem_l6">1.00 GB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Attention FLOPs per Layer</div>
                <div class="ro-val" id="flops_l6">1.07 GFLOPs</div>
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
        <div class="quiz-q-wrap" id="q-datascience_l6_q1">
            <div class="quiz-q-text">Why is the dot-product divided by $\sqrt{d_k}$ in the scaled dot-product attention formula?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q1', 0)">A) To prevent dot-products from growing extremely large in magnitude, which pushes softmax into vanishing gradient regions</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q1', 1)">B) To convert floating point numbers into integers</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q1', 2)">C) To make the transformer compute in $O(N)$ time</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q1', 3)">D) To remove negative numbers from the tensor</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l6_q2">
            <div class="quiz-q-text">What fundamental problem do Residual Connections ($y = F(x) + x$) solve in deep networks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q2', 0)">A) Vanishing gradient problem, allowing gradients to propagate directly through the identity shortcut</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q2', 1)">B) Slow CPU clock frequencies</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q2', 2)">C) Underfitting on small linear datasets</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q2', 3)">D) High disk storage consumption</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l6_q3">
            <div class="quiz-q-text">What mathematical operation serves as the core spatial transformation in Convolutional Neural Networks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q3', 0)">A) 2D cross-correlation with shared weight kernels</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q3', 1)">B) Matrix inversion of the input image</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q3', 2)">C) Fast Fourier Transform phase angle shift</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l6_q3', 3)">D) K-Means clustering on pixel coordinates</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Deep Learning & Neural Architectures Scientist</h4>
            <p>Conferred for advanced research mastery of backpropagation calculus, convolutional representation learning, and self-attention transformer mechanisms.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdsc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: PRODUCTION MLOPS & DISTRIBUTED LARGE-SCALE AI -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Production MLOps & Distributed Large-Scale AI</div>
            <div class="level-subtitle">Feature stores, model lineage, concept drift detection, distributed data/tensor parallelism, and vector database retrieval.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Production Feature Stores & Lineage</h3>
                <p>In enterprise production, the biggest source of ML failure is train-serve skew: computing features differently during offline training than during real-time online inference. Feature stores (Feast, Hopsworks) guarantee dual-storage consistency with offline Parquet lakes and online low-latency Redis caches.</p>
                <p>Automated data versioning (DVC) and model registries (MLflow) record immutable lineage: matching exact git commit hashes, dataset hashes, hyperparameters, and resulting model artifact binaries.</p>
                <ul>
                    <li><strong>Train-Serve Skew:</strong> Inconsistencies between training feature definitions and production runtime feature pipelines.</li><li><strong>Point-in-Time Joins:</strong> Time-travel queries preventing future data leakage during feature generation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Feature}(\mathbf{x}, t) = \arg\max_{t' \le t} \text{Record}(\mathbf{x}, t')$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Distributed Training: Data, Tensor & Pipeline Parallelism</h3>
                <p>Foundation models exceeding 100 billion parameters cannot fit on a single GPU's 80 GB VRAM. Distributed training combines three orthogonal strategies: Data Parallelism (DDP, ZeRO memory stages), Tensor Parallelism (splitting weight matrices across NVLink), and Pipeline Parallelism (partitioning layers across nodes).</p>
                <p>ZeRO-3 (Zero Redundancy Optimizer) partitions optimizer states, gradients, and model parameters across all GPUs, eliminating memory redundancy and enabling trillion-parameter training runs.</p>
                <ul>
                    <li><strong>ZeRO-3 Partitioning:</strong> Shrinks per-device memory footprint by $1/N_{\text{GPUs}}$ across all model states.</li><li><strong>All-Reduce Communication:</strong> Ring all-reduce synchronizing gradient tensors across cluster nodes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Memory}_{\text{ZeRO-3}} = \frac{16 \times \Phi}{N_{\text{GPUs}}} \quad (\Phi = \text{Model Parameters})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Model Drift & Vector Retrieval Systems</h3>
                <p>Once deployed, models decay as the real world shifts. Concept drift occurs when $P(Y \mid X)$ changes; data drift occurs when input distribution $P(X)$ shifts. Continuous monitoring evaluates Kolmogorov-Smirnov statistics and Population Stability Index (PSI).</p>
                <p>To ground modern LLMs in external enterprise knowledge, vector databases (Pinecone, Milvus, Qdrant) index dense high-dimensional embeddings using Hierarchical Navigable Small World (HNSW) graphs, returning sub-millisecond approximate nearest neighbors.</p>
                <ul>
                    <li><strong>Population Stability Index (PSI):</strong> $\text{PSI} = \sum (A_i - E_i) \times \ln(A_i / E_i)$ (PSI $&gt; 0.2$ indicates significant drift).</li><li><strong>HNSW Indexing:</strong> Multi-layer graph structure achieving $O(\log N)$ nearest neighbor search latency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PSI} = \sum_{b=1}^B (P_b - Q_b) \ln\left(\frac{P_b}{Q_b}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">ZeRO-3 Distributed VRAM & Cluster Scaling Lab</div>
            <div class="lab-subtitle">Calculate per-GPU memory requirements for training frontier LLMs with standard DDP vs DeepSpeed ZeRO-3.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameters ($\Phi$ Billions)</span><span class="ctrl-val" id="params_l7_val">70</span></div>
                    <input type="range" class="ctrl-slider" id="params_l7" min="7" max="70" step="7" value="70" oninput="document.getElementById('params_l7_val').innerText = this.value + ''; updateLab_datascience_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster GPU Count ($N$)</span><span class="ctrl-val" id="gpus_l7_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="gpus_l7" min="8" max="128" step="8" value="32" oninput="document.getElementById('gpus_l7_val').innerText = this.value + ''; updateLab_datascience_7();">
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
                <div class="ro-label">Standard DDP Memory per GPU</div>
                <div class="ro-val" id="ddp_mem_l7">1,120 GB (OOM)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">ZeRO-3 Memory per GPU</div>
                <div class="ro-val" id="zero3_mem_l7">35.0 GB (Fits on 80GB H100)</div>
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
        <div class="quiz-q-wrap" id="q-datascience_l7_q1">
            <div class="quiz-q-text">What is train-serve skew in enterprise machine learning systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q1', 0)">A) Discrepancies in data definitions, processing logic, or pipeline code between offline training and online serving</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q1', 1)">B) Training a model on a computer with a different color case than the server</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q1', 2)">C) A compiler error when running Python scripts</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q1', 3)">D) When an algorithm finishes training faster than expected</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l7_q2">
            <div class="quiz-q-text">How does DeepSpeed ZeRO-3 enable training models that exceed the physical VRAM of a single GPU?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q2', 0)">A) It partitions optimizer states, gradients, and model parameters evenly across all GPUs in the cluster</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q2', 1)">B) It quantizes all numbers to 1-bit integers</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q2', 2)">C) It saves all model weights to magnetic tape during training</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q2', 3)">D) It eliminates backpropagation and uses random guessing</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datascience_l7_q3">
            <div class="quiz-q-text">What indexing algorithm allows modern vector databases to perform sub-millisecond approximate nearest neighbor retrieval over millions of embeddings?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q3', 0)">A) Hierarchical Navigable Small World (HNSW) graphs</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q3', 1)">B) Bubble Sort</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q3', 2)">C) Linear Brute-Force Scan</button>                <button class="quiz-option" onclick="checkQuiz('datascience_l7_q3', 3)">D) Depth-First Search</button>
            </div>
            <div class="quiz-explanation" id="exp-datascience_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Data Science & Machine Learning Fellow</h4>
            <p>Conferred for lifetime visionary leadership across data science, foundational deep representation learning, distributed training infrastructures, and enterprise MLOps architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdsc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Data Science & Machine Learning Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-DSC-L1-00000000-VERIFIED</div>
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
    "datascience_l1_q1": {
        "correct": 0,
        "exp": "Mean = (10 + 20 + 30) / 3 = 60 / 3 = 20."
    },
    "datascience_l1_q2": {
        "correct": 0,
        "exp": "Rows represent individual entities or observations; columns represent attributes (features)."
    },
    "datascience_l1_q3": {
        "correct": 0,
        "exp": "Histograms group continuous data into bins to show their frequency distribution."
    },
    "datascience_l2_q1": {
        "correct": 0,
        "exp": "Z-score subtracts the mean and divides by standard deviation, giving a distribution with mean 0 and variance 1."
    },
    "datascience_l2_q2": {
        "correct": 0,
        "exp": "$r = -0.92$ is close to -1, indicating that as one variable increases, the other predictably decreases."
    },
    "datascience_l2_q3": {
        "correct": 0,
        "exp": "Confounding factors can create strong statistical correlations between completely independent events."
    },
    "datascience_l3_q1": {
        "correct": 0,
        "exp": "A Type I error is a false alarm: rejecting $H_0$ when there is actually no real effect."
    },
    "datascience_l3_q2": {
        "correct": 0,
        "exp": "Because $SE = s / \\sqrt{n}$, multiplying $n$ by 4 divides $SE$ by $\\sqrt{4} = 2$."
    },
    "datascience_l3_q3": {
        "correct": 0,
        "exp": "Running $\\binom{4}{2} = 6$ individual t-tests inflates the overall false positive rate to $1 - (0.95)^6 \\approx 26.5%$. ANOVA tests all groups in one unified step."
    },
    "datascience_l4_q1": {
        "correct": 0,
        "exp": "As models become more flexible, they fit the training data better (lower bias) but become more sensitive to random sample fluctuations (higher variance)."
    },
    "datascience_l4_q2": {
        "correct": 0,
        "exp": "Gradient boosting fits each new base learner directly to the pseudo-residuals of the existing ensemble."
    },
    "datascience_l4_q3": {
        "correct": 0,
        "exp": "Cross-validation averages validation scores across 5 distinct held-out folds, mitigating test set selection bias."
    },
    "datascience_l5_q1": {
        "correct": 0,
        "exp": "DBSCAN identifies clusters as high-density regions separated by low-density regions, finding arbitrary shapes and rejecting noise."
    },
    "datascience_l5_q2": {
        "correct": 0,
        "exp": "t-SNE optimizes the positions of points in low-dimensional space by minimizing the KL divergence between probability distributions $P$ and $Q$."
    },
    "datascience_l5_q3": {
        "correct": 0,
        "exp": "The M-step updates the Gaussian parameters (means, covariances, weights) given the soft responsibilities calculated in the E-step."
    },
    "datascience_l6_q1": {
        "correct": 0,
        "exp": "For large $d_k$, dot products grow large, pushing the softmax function into regions with extremely small gradients. Dividing by $\\sqrt{d_k}$ stabilizes gradients."
    },
    "datascience_l6_q2": {
        "correct": 0,
        "exp": "Residual connections allow gradients to flow backward through the additive identity shortcut without attenuation."
    },
    "datascience_l6_q3": {
        "correct": 0,
        "exp": "CNNs apply 2D cross-correlation (commonly referred to as convolution) using shared learnable filter kernels across local receptive fields."
    },
    "datascience_l7_q1": {
        "correct": 0,
        "exp": "Train-serve skew occurs when feature generation logic differs between training and runtime serving, causing model degradation."
    },
    "datascience_l7_q2": {
        "correct": 0,
        "exp": "ZeRO-3 eliminates memory redundancy by sharding all 16 bytes/parameter of training state across all cluster devices."
    },
    "datascience_l7_q3": {
        "correct": 0,
        "exp": "HNSW builds multi-layer proximity graphs that achieve logarithmic $O(\\log N)$ nearest-neighbor search complexity."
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
        "title": "Junior Data Explorer Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational skills in data collection, tabular organization, chart visualization, and arithmetic summaries."
    },
    "2": {
        "title": "Data Wrangling & Exploratory Analysis Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in missing value imputation, outlier detection, feature standardization, and bivariate correlation analysis."
    },
    "3": {
        "title": "Statistical Inference & Hypothesis Testing Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of hypothesis formulation, p-value calculation, parametric t-tests, ANOVA, and bootstrap confidence intervals."
    },
    "4": {
        "title": "Supervised Learning & Predictive Modeling Engineer",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for proficiency in regression, logistic classification, decision forest ensembles, gradient boosting, and cross-validation pipelines."
    },
    "5": {
        "title": "Unsupervised Learning & Manifold Analysis Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for advanced knowledge of K-Means, Expectation-Maximization Gaussian mixtures, DBSCAN density segmentation, and non-linear manifold projections."
    },
    "6": {
        "title": "Deep Learning & Neural Architectures Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of backpropagation calculus, convolutional representation learning, and self-attention transformer mechanisms."
    },
    "7": {
        "title": "Distinguished Data Science & Machine Learning Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership across data science, foundational deep representation learning, distributed training infrastructures, and enterprise MLOps architectures."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsdsc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-DSC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_datascience_1() {

                        const a = parseFloat(document.getElementById('s1_l1').value);
                        const b = parseFloat(document.getElementById('s2_l1').value);
                        const c = parseFloat(document.getElementById('s3_l1').value);
                        const mean = ((a + b + c) / 3).toFixed(1);
                        const min = Math.min(a, b, c);
                        const max = Math.max(a, b, c);
                        document.getElementById('mean_out_l1').textContent = mean;
                        document.getElementById('range_out_l1').textContent = (max - min).toString();
                    
}
function updateLab_datascience_2() {

                        const x = parseFloat(document.getElementById('raw_val_l2').value);
                        const m = parseFloat(document.getElementById('feat_mean_l2').value);
                        const s = parseFloat(document.getElementById('feat_std_l2').value);
                        const z = ((x - m) / s).toFixed(2);
                        let interp = 'Near Average';
                        if (z >= 2) interp = 'Significant Outlier (> +2σ)';
                        else if (z <= -2) interp = 'Significant Low Outlier (< -2σ)';
                        else if (z > 0) interp = 'Above Average';
                        else if (z < 0) interp = 'Below Average';
                        document.getElementById('zscore_out_l2').textContent = (z > 0 ? '+' : '') + z;
                        document.getElementById('interp_out_l2').textContent = interp;
                    
}
function updateLab_datascience_3() {

                        const n = parseFloat(document.getElementById('sample_n_l3').value);
                        const delta = parseFloat(document.getElementById('delta_l3').value);
                        const pooled_sd = 12.0;
                        const se = Math.sqrt((2 * pooled_sd * pooled_sd) / n);
                        const t = (delta / se).toFixed(2);
                        let conclusion = 'Not Significant (p >= 0.05)';
                        if (t >= 2.58) conclusion = 'Highly Significant (p < 0.01)';
                        else if (t >= 1.96) conclusion = 'Statistically Significant (p < 0.05)';
                        document.getElementById('tstat_out_l3').textContent = t;
                        document.getElementById('sig_out_l3').textContent = conclusion;
                    
}
function updateLab_datascience_4() {

                        const d = parseFloat(document.getElementById('poly_deg_l4').value);
                        const n = parseFloat(document.getElementById('train_noise_l4').value);
                        const train_mse = Math.max(0.02, (n * 0.8) / (1 + 0.5 * d)).toFixed(2);
                        let val_mse = 0;
                        if (d <= 3) {
                            val_mse = (parseFloat(train_mse) + 0.05).toFixed(2);
                        } else {
                            val_mse = (parseFloat(train_mse) + Math.pow(1.5, d - 3) * 0.08).toFixed(2);
                        }
                        document.getElementById('train_err_l4').textContent = train_mse;
                        document.getElementById('val_err_l4').textContent = val_mse;
                    
}
function updateLab_datascience_5() {

                        const k = parseFloat(document.getElementById('k_clusters_l5').value);
                        const sep = parseFloat(document.getElementById('cluster_sep_l5').value);
                        let base_sil = 0.5 + (sep * 0.1);
                        if (k === 3) base_sil += 0.15; // optimal k=3
                        else base_sil -= Math.abs(k - 3) * 0.08;
                        base_sil = Math.max(0.1, Math.min(0.95, base_sil)).toFixed(2);
                        let qual = 'Moderate Structure';
                        if (base_sil >= 0.7) qual = 'Well-Separated Clusters (Optimal)';
                        else if (base_sil < 0.4) qual = 'Weak/Overlapping Clusters';
                        document.getElementById('sil_score_l5').textContent = base_sil;
                        document.getElementById('cluster_qual_l5').textContent = qual;
                    
}
function updateLab_datascience_6() {

                        const n = parseFloat(document.getElementById('seq_len_l6').value);
                        const h = parseFloat(document.getElementById('heads_l6').value);
                        // Attention matrix: Batch(1) * Heads * N * N * 2 bytes (FP16)
                        const bytes = 1 * h * n * n * 2;
                        const mem_gb = (bytes / (1024 * 1024 * 1024)).toFixed(2);
                        const flops = (4 * n * n * 128 / 1e9).toFixed(2); // assuming d_head=128
                        document.getElementById('attn_mem_l6').textContent = mem_gb + ' GB';
                        document.getElementById('flops_l6').textContent = flops + ' GFLOPs';
                    
}
function updateLab_datascience_7() {

                        const phi = parseFloat(document.getElementById('params_l7').value);
                        const g = parseFloat(document.getElementById('gpus_l7').value);
                        // In 16-bit training, model + grad + opt states = 16 bytes per parameter
                        const total_mem_gb = phi * 16;
                        const zero3_mem = (total_mem_gb / g).toFixed(1);
                        document.getElementById('ddp_mem_l7').textContent = total_mem_gb.toFixed(0) + ' GB (OOM)';
                        document.getElementById('zero3_mem_l7').textContent = zero3_mem + ' GB (Fits in 80GB H100)';
                    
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
    updateLab_datascience_1();
    updateLab_datascience_2();
    updateLab_datascience_3();
    updateLab_datascience_4();
    updateLab_datascience_5();
    updateLab_datascience_6();
    updateLab_datascience_7();
    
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
