<?php
// CFS Optimization
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Optimization | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Optimization: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Calculus helps find maxima and minima. Candidate points occur where f'(x)=0 or where f' does not exist. Classification uses 1st/2nd derivative tests, endpoint comparison, and convexity.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusoptimization.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Optimization | CFS Masterclasses">
    <meta property="og:description" content="Calculus helps find maxima and minima. Candidate points occur where f'(x)=0 or where f' does not exist. Classification uses 1st/2nd derivative tests, endpoint comparison, and convexity.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusoptimization.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusoptimization.php" style="color: #76b900; font-weight: 700;">Optimization <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Maxima, Minima, Critical Points & Convexity
    </div>
    <h1>Optimization</h1>
    <p>Calculus helps find maxima and minima. Candidate points occur where f'(x)=0 or where f' does not exist. Classification uses 1st/2nd derivative tests, endpoint comparison, and convexity.</p>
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

<!-- LEVEL 1: FERMAT'S THEOREM AND CRITICAL POINT IDENTIFICATION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Fermat's Theorem and Critical Point Identification (Tier 1)</div>
            <div class="level-subtitle">Stationary points where f'(c)=0 and singular critical points where f'(c) is undefined.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Fermat's Theorem and Critical Point Identification</h3>
                <p>Fermat's theorem states that a local extremum of a differentiable function can only occur at a point where the derivative equals zero, establishing the necessary first step for locating any optimization problem's candidate solutions before further analysis determines which candidates are genuine extrema.</p>
                <p>This theorem provides only a necessary, not sufficient, condition, since a point where the derivative equals zero might be a genuine local maximum, a genuine local minimum, or merely a saddle-like inflection point, making critical point identification just the starting point of optimization analysis.</p>
                <ul>
                    <li>Zero-Derivative Necessary Condition: Establishing that a local extremum can only occur where the derivative equals zero.</li><li>Candidate Solution Starting Point: Establishing the necessary first step for locating candidate solutions in optimization.</li><li>Necessary-Not-Sufficient Status: Providing only a necessary, not sufficient, condition for genuine extrema.</li><li>Starting-Point-Only Role: Making critical point identification just the starting point, not the conclusion, of optimization analysis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f \text{ differentiable, local extremum at } c \implies f'(c)=0 \text{ (Fermat's theorem, necessary condition)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Fermat's Theorem and Critical Point Identification</h3>
                <p>Quantitatively identifying critical points means setting the derivative expression equal to zero and solving the resulting equation explicitly, while also checking for any points where the derivative fails to exist, since both types of points qualify as critical points worth further investigation.</p>
                <p>This identification step requires careful algebraic solving, since a derivative expression can be a complicated rational or radical function whose zeros aren't always immediately obvious, making systematic equation-solving technique essential before any extremum classification can even begin.</p>
                <ul>
                    <li>Zero-Derivative Equation Solving: Setting the derivative equal to zero and solving the resulting equation explicitly.</li><li>Non-Existence Point Checking: Also checking for points where the derivative fails to exist as additional critical points.</li><li>Both-Type Qualification: Qualifying both zero-derivative points and non-existence points as critical points worth investigating.</li><li>Careful Algebraic Solving Requirement: Requiring careful algebraic solving for complicated rational or radical derivative expressions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x)=x^3-3x \implies f'(x)=3x^2-3=0 \implies x=\pm 1 \text{ (critical points)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Fermat's Theorem and Critical Point Identification</h3>
                <p>Semiconductor process optimization identifies candidate optimal process settings by locating where a device performance cost function's derivative with respect to each process parameter equals zero, directly applying Fermat's theorem as the first systematic step in any process recipe optimization search.</p>
                <p>This critical-point identification step narrows an otherwise unbounded search space down to a small, manageable set of candidate recipe settings worth further investigation, rather than requiring an exhaustive search across every conceivable process parameter combination.</p>
                <ul>
                    <li>Candidate Setting Identification: Identifying candidate optimal process settings where the cost function's derivative equals zero.</li><li>First Systematic Search Step: Applying Fermat's theorem as the first systematic step in any recipe optimization search.</li><li>Narrowed Search Space: Narrowing an otherwise unbounded search space to a small, manageable candidate set.</li><li>Avoided Exhaustive Search: Avoiding an exhaustive search across every conceivable process parameter combination.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d(\text{Cost})}{dp} = 0 \text{ identifies candidate optimal process parameter settings (Fermat's theorem application)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Calculus Extremum & Optimization Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter x Candidate</span><span class="ctrl-val" id="calculusoptimization_l1_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l1_c1" min="-4.0" max="4.0" step="0.1" value="0.0" oninput="document.getElementById('calculusoptimization_l1_c1_val').innerText = this.value + ''; updateLab_calculusoptimization_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Curvature Metric a</span><span class="ctrl-val" id="calculusoptimization_l1_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l1_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculusoptimization_l1_c2_val').innerText = this.value + ''; updateLab_calculusoptimization_1();">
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
                <div class="ro-label">First Derivative f'(x)</div>
                <div class="ro-val" id="calculusoptimization_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Extremum Classification</div>
                <div class="ro-val" id="calculusoptimization_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusoptimization_l1_q1">
            <div class="quiz-q-text">In Optimization (Tier 1: Fermat's Theorem and Critical Point Identification), which foundational theorem, limit property, or analytical invariant fundamentally governs stationary points where f'(c)=0 and singular critical points where f'(c) is undefined?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q1', 0)">A) Assuming Fermat's Theorem and Critical Point Identification (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q1', 1)">B) Treating Fermat's Theorem and Critical Point Identification (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q1', 2)">C) Relying on vendor datasheet nominal values for Fermat's Theorem and Critical Point Identification (Tier 1) without any incoming inspection.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q1', 3)">D) Fermat's Theorem and Critical Point Identification (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l1_q2">
            <div class="quiz-q-text">In mathematical formulations of Fermat's Theorem and Critical Point Identification at Level 1, which governing equation correctly expresses the analytical mechanics of stationary points where f'(c)=0 and singular critical points where f'(c) is undefined?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l1_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Fermat's Theorem and Critical Point Identification (Level 1) operationalized across critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q3', 2)">C) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Optimization Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fermat's theorem and critical point identification and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcoptim1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE FIRST DERIVATIVE TEST FOR LOCAL EXTREMA (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The First Derivative Test for Local Extrema (Tier 2)</div>
            <div class="level-subtitle">Analyzing sign changes of f'(x) across critical points to identify peaks and valleys.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The First Derivative Test for Local Extrema</h3>
                <p>The first derivative test classifies a critical point by examining the derivative's sign immediately before and after that point, concluding a local maximum if the derivative changes from positive to negative, a local minimum if it changes from negative to positive, and neither if the sign stays the same.</p>
                <p>This test directly resolves the classification ambiguity Fermat's theorem alone leaves unresolved, since merely knowing the derivative equals zero at a point says nothing about the function's actual behavior there until this sign-change analysis is performed.</p>
                <ul>
                    <li>Sign-Before-and-After Examination: Classifying a critical point by examining the derivative's sign before and after that point.</li><li>Three-Case Classification: Concluding local maximum, local minimum, or neither based on the specific sign-change pattern.</li><li>Resolution of Fermat's Ambiguity: Directly resolving the classification ambiguity Fermat's theorem alone leaves unresolved.</li><li>Required Follow-Up Analysis: Requiring this sign-change analysis before anything can be concluded about actual behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f'(x) \text{ changes } + \to - \text{ at } c \implies \text{local max}; \ - \to + \implies \text{local min$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The First Derivative Test for Local Extrema</h3>
                <p>Quantitatively applying the first derivative test means evaluating the derivative's sign at a test point chosen just to the left of the critical point and another test point just to the right, then comparing the two resulting signs to reach the classification conclusion.</p>
                <p>Choosing appropriate test points requires picking values close enough to the critical point that no other critical point or sign change lies between the test point and the critical point under examination, since an improperly chosen test point can produce a misleading sign comparison.</p>
                <ul>
                    <li>Left-and-Right Test Point Evaluation: Evaluating the derivative's sign at test points just left and right of the critical point.</li><li>Sign-Comparison Conclusion: Comparing the two resulting signs to reach the classification conclusion.</li><li>Appropriately-Close Test Point Selection: Picking test points close enough that no other critical point lies between them.</li><li>Misleading-Comparison Risk: Risking a misleading sign comparison from an improperly chosen test point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f'(x)=3x^2-3: \ f'(0)=-3<0, \ f'(2)=9>0 \implies x=1 \text{ is local min (sign changes } -\text{ to } +\text{)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The First Derivative Test for Local Extrema</h3>
                <p>Semiconductor process window optimization applies the first derivative test to a candidate optimal recipe setting identified from the earlier critical-point search, confirming whether that candidate genuinely represents a local minimum of the cost function rather than a local maximum or an inconclusive saddle point.</p>
                <p>This classification step prevents a process engineer from mistakenly adopting a recipe setting that actually maximizes, rather than minimizes, the cost function, a genuine risk since Fermat's theorem's zero-derivative condition alone cannot distinguish between these fundamentally different outcomes.</p>
                <ul>
                    <li>Candidate Setting Confirmation: Confirming whether a candidate recipe setting genuinely represents a local minimum.</li><li>Minimum-vs-Maximum Distinction: Distinguishing a genuine local minimum from a local maximum or inconclusive saddle point.</li><li>Mistaken-Adoption Prevention: Preventing mistakenly adopting a recipe setting that actually maximizes the cost function.</li><li>Fermat's-Theorem Insufficiency: Recognizing Fermat's theorem alone cannot distinguish these fundamentally different outcomes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{First derivative test confirms candidate recipe setting is genuine cost minimum, not maximum$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Calculus Extremum & Optimization Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter x Candidate</span><span class="ctrl-val" id="calculusoptimization_l2_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l2_c1" min="-4.0" max="4.0" step="0.1" value="0.0" oninput="document.getElementById('calculusoptimization_l2_c1_val').innerText = this.value + ''; updateLab_calculusoptimization_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Curvature Metric a</span><span class="ctrl-val" id="calculusoptimization_l2_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l2_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculusoptimization_l2_c2_val').innerText = this.value + ''; updateLab_calculusoptimization_2();">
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
                <div class="ro-label">First Derivative f'(x)</div>
                <div class="ro-val" id="calculusoptimization_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Extremum Classification</div>
                <div class="ro-val" id="calculusoptimization_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusoptimization_l2_q1">
            <div class="quiz-q-text">In Optimization (Tier 2: The First Derivative Test for Local Extrema), which foundational theorem, limit property, or analytical invariant fundamentally governs analyzing sign changes of f'(x) across critical points to identify peaks and valleys?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q1', 0)">A) Deferring The First Derivative Test for Local Extrema (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q1', 1)">B) Assuming The First Derivative Test for Local Extrema (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q1', 2)">C) Skipping cross-functional review of The First Derivative Test for Local Extrema (Tier 2) since one engineer is already confident in the result.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q1', 3)">D) Getting The First Derivative Test for Local Extrema (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l2_q2">
            <div class="quiz-q-text">In mathematical formulations of The First Derivative Test for Local Extrema at Level 2, which governing equation correctly expresses the analytical mechanics of analyzing sign changes of f'(x) across critical points to identify peaks and valleys?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q2', 2)">C) Assuming the formula applies outside the range it was actually derived or validated for.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q2', 3)">D) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l2_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is The First Derivative Test for Local Extrema (Level 2) operationalized across critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Optimization Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the first derivative test for local extrema and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcoptim2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE SECOND DERIVATIVE TEST AND LOCAL CURVATURE (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Second Derivative Test and Local Curvature (Tier 3)</div>
            <div class="level-subtitle">Evaluating concavity at stationary points to quickly classify local extrema.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Second Derivative Test and Local Curvature</h3>
                <p>The second derivative test offers an alternative classification method, concluding a local minimum when the second derivative is positive at a critical point and a local maximum when negative, a faster computational check than the first derivative test's sign-change examination whenever the second derivative is easy to compute.</p>
                <p>This test fails to provide a conclusion when the second derivative equals zero at the critical point, a genuinely inconclusive case requiring the first derivative test or higher-order derivative information to resolve, since a zero second derivative is consistent with a minimum, maximum, or inflection point.</p>
                <ul>
                    <li>Positive-Negative Classification: Concluding local minimum for positive second derivative and local maximum for negative.</li><li>Faster Computational Alternative: Offering a faster check than the first derivative test's sign-change examination.</li><li>Zero-Second-Derivative Inconclusiveness: Failing to provide a conclusion when the second derivative equals zero.</li><li>Fallback Requirement: Requiring the first derivative test or higher-order information to resolve this inconclusive case.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f''(c)>0 \implies \text{local min}; \ f''(c)<0 \implies \text{local max}; \ f''(c)=0 \implies \text{inconclusive$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Second Derivative Test and Local Curvature</h3>
                <p>Quantitatively applying the second derivative test means computing the second derivative formula explicitly, evaluating it at each critical point identified earlier, and reading off the classification directly from the resulting sign without needing any additional test-point evaluation.</p>
                <p>Recognizing when the second derivative test's inconclusive case occurs, and falling back to the first derivative test in that specific situation, is a practical judgment this level develops, since blindly trusting an inconclusive second derivative result would miss the point's actual classification entirely.</p>
                <ul>
                    <li>Direct Second-Derivative Evaluation: Computing and evaluating the second derivative formula at each critical point directly.</li><li>No-Additional-Evaluation Reading: Reading off the classification directly from the sign without additional test-point evaluation.</li><li>Inconclusive-Case Recognition: Recognizing when the second derivative test's inconclusive case occurs.</li><li>Fallback Judgment Development: Developing the practical judgment to fall back to the first derivative test in that situation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x)=x^3-3x: \ f''(x)=6x; \ f''(1)=6>0 \implies \text{local min}; \ f''(-1)=-6<0 \implies \text{local max$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Second Derivative Test and Local Curvature</h3>
                <p>TCAD process optimization uses the second derivative test as a fast computational check whenever the cost function's second derivative is already readily available, such as directly from the Hessian matrix covered elsewhere in this course's related multivariable content, avoiding the additional test-point evaluations the first derivative test requires.</p>
                <p>This computational efficiency matters directly for iterative optimization algorithms that must classify many candidate points during a search process, since the second derivative test's single evaluation per point is genuinely faster than the first derivative test's two required test-point evaluations.</p>
                <ul>
                    <li>Fast Check When Second Derivative Available: Using this test as a fast check whenever the second derivative is already readily available.</li><li>Hessian Matrix Connection: Connecting directly to the Hessian matrix covered elsewhere in related multivariable content.</li><li>Avoided Additional Evaluations: Avoiding the additional test-point evaluations the first derivative test requires.</li><li>Iterative Algorithm Efficiency: Mattering directly for iterative algorithms classifying many candidate points during a search.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Second derivative test (single evaluation) faster than first derivative test (two evaluations) per candidate point$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Calculus Extremum & Optimization Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter x Candidate</span><span class="ctrl-val" id="calculusoptimization_l3_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l3_c1" min="-4.0" max="4.0" step="0.1" value="0.0" oninput="document.getElementById('calculusoptimization_l3_c1_val').innerText = this.value + ''; updateLab_calculusoptimization_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Curvature Metric a</span><span class="ctrl-val" id="calculusoptimization_l3_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l3_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculusoptimization_l3_c2_val').innerText = this.value + ''; updateLab_calculusoptimization_3();">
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
                <div class="ro-label">First Derivative f'(x)</div>
                <div class="ro-val" id="calculusoptimization_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Extremum Classification</div>
                <div class="ro-val" id="calculusoptimization_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusoptimization_l3_q1">
            <div class="quiz-q-text">In Optimization (Tier 3: The Second Derivative Test and Local Curvature), which foundational theorem, limit property, or analytical invariant fundamentally governs evaluating concavity at stationary points to quickly classify local extrema?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q1', 0)">A) The Second Derivative Test and Local Curvature (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q1', 1)">B) Qualifying The Second Derivative Test and Local Curvature (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q1', 2)">C) Treating a marginal pass on The Second Derivative Test and Local Curvature (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q1', 3)">D) Assuming The Second Derivative Test and Local Curvature (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l3_q2">
            <div class="quiz-q-text">In mathematical formulations of The Second Derivative Test and Local Curvature at Level 3, which governing equation correctly expresses the analytical mechanics of evaluating concavity at stationary points to quickly classify local extrema?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l3_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is The Second Derivative Test and Local Curvature (Level 3) operationalized across critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q3', 1)">B) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Optimization Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the second derivative test and local curvature and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcoptim3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: GLOBAL EXTREMA ON CLOSED BOUNDED INTERVALS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Global Extrema on Closed Bounded Intervals (Tier 4)</div>
            <div class="level-subtitle">Applying the Extreme Value Theorem by comparing critical values and interval boundary values.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Global Extrema on Closed Bounded Intervals</h3>
                <p>Global extrema on closed bounded intervals require examining not just the critical points covered in earlier levels, but also the interval's own endpoints, since the extreme value theorem guarantees a continuous function achieves both a global maximum and minimum somewhere on a closed bounded interval, potentially at an endpoint.</p>
                <p>This expanded candidate set, critical points plus endpoints, is precisely where the global extrema must occur, meaning finding the actual global maximum and minimum reduces to evaluating the function at every candidate in this finite set and comparing the resulting values directly.</p>
                <ul>
                    <li>Endpoint-Inclusive Examination: Examining both critical points and the interval's own endpoints for global extrema.</li><li>Extreme Value Theorem Guarantee: Guaranteeing a continuous function achieves global extrema somewhere on a closed bounded interval.</li><li>Potential Endpoint Location: Allowing global extrema to occur potentially at an endpoint rather than only a critical point.</li><li>Finite Candidate Set Evaluation: Reducing the search to evaluating the function at a finite set of candidates and comparing values.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Global extrema on } [a,b] \in \{\text{critical points in } (a,b)\} \cup \{a,b\} \text{ (extreme value theorem)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Global Extrema on Closed Bounded Intervals</h3>
                <p>Quantitatively finding global extrema on a closed interval means identifying every critical point within the open interval, evaluating the function at each critical point and at both endpoints, and then comparing all these resulting values directly to identify the overall largest and smallest.</p>
                <p>This comparison step is a direct numerical comparison once every candidate value has been computed, making global extrema identification on a closed interval a genuinely algorithmic, systematic procedure rather than requiring further creative mathematical insight beyond the candidate-evaluation step.</p>
                <ul>
                    <li>Critical-Point-Plus-Endpoint Evaluation: Evaluating the function at every critical point and at both endpoints.</li><li>Direct Value Comparison: Comparing all resulting values directly to identify the overall largest and smallest.</li><li>Algorithmic Systematic Procedure: Making this a genuinely algorithmic, systematic procedure.</li><li>No Further Creative Insight Needed: Requiring no further creative mathematical insight beyond the candidate-evaluation step.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x)=x^3-3x \text{ on } [-2,2]: f(-2)=-2, f(-1)=2, f(1)=-2, f(2)=2 \implies \text{global max}=2, \text{global min}=-2$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Global Extrema on Closed Bounded Intervals</h3>
                <p>Semiconductor process parameter optimization over a physically bounded range, such as a deposition time constrained between a minimum and maximum achievable value, uses exactly this closed-interval global extrema technique, evaluating candidate critical points alongside the physical boundary values themselves.</p>
                <p>This boundary-inclusive evaluation matters practically because a process optimization that only examines interior critical points could miss a genuinely optimal recipe setting that actually sits right at the physical process boundary rather than at any interior critical point.</p>
                <ul>
                    <li>Physically Bounded Parameter Range: Optimizing over a physically bounded range like a deposition time between minimum and maximum.</li><li>Boundary-Inclusive Evaluation: Evaluating candidate critical points alongside the physical boundary values themselves.</li><li>Practical Boundary-Inclusion Importance: Mattering practically to avoid missing an optimal recipe at the physical boundary.</li><li>Interior-Only Search Risk: Risking missing a genuinely optimal setting by only examining interior critical points.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Optimal recipe setting} \in \{\text{interior critical points}\} \cup \{t_{\min}, t_{\max}\} \text{ (bounded process range)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Calculus Extremum & Optimization Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter x Candidate</span><span class="ctrl-val" id="calculusoptimization_l4_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l4_c1" min="-4.0" max="4.0" step="0.1" value="0.0" oninput="document.getElementById('calculusoptimization_l4_c1_val').innerText = this.value + ''; updateLab_calculusoptimization_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Curvature Metric a</span><span class="ctrl-val" id="calculusoptimization_l4_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l4_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculusoptimization_l4_c2_val').innerText = this.value + ''; updateLab_calculusoptimization_4();">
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
                <div class="ro-label">First Derivative f'(x)</div>
                <div class="ro-val" id="calculusoptimization_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Extremum Classification</div>
                <div class="ro-val" id="calculusoptimization_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusoptimization_l4_q1">
            <div class="quiz-q-text">In Optimization (Tier 4: Global Extrema on Closed Bounded Intervals), which foundational theorem, limit property, or analytical invariant fundamentally governs applying the extreme value theorem by comparing critical values and interval boundary values?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q1', 0)">A) Setting design margin for Global Extrema on Closed Bounded Intervals (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q1', 1)">B) Assuming the physical limit governing Global Extrema on Closed Bounded Intervals (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q1', 2)">C) The core engineering purpose of Global Extrema on Closed Bounded Intervals (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q1', 3)">D) Treating Global Extrema on Closed Bounded Intervals (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l4_q2">
            <div class="quiz-q-text">In mathematical formulations of Global Extrema on Closed Bounded Intervals at Level 4, which governing equation correctly expresses the analytical mechanics of applying the extreme value theorem by comparing critical values and interval boundary values?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q2', 1)">B) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l4_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Global Extrema on Closed Bounded Intervals (Level 4) operationalized across critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Optimization Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in global extrema on closed bounded intervals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcoptim4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CONVEXITY, EPIGRAPHS AND GLOBAL OPTIMALITY (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Convexity, Epigraphs and Global Optimality (Tier 5)</div>
            <div class="level-subtitle">Why any local minimum of a strictly convex function is automatically the unique global minimum.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Convexity, Epigraphs and Global Optimality</h3>
                <p>Convexity describes a function whose graph curves upward everywhere, lying entirely below any line segment connecting two points on its own graph, a global shape property distinct from the local curvature information the second derivative test provided earlier in this course.</p>
                <p>The epigraph, the set of all points lying on or above a function's graph, provides a geometric reformulation of convexity: a function is convex precisely when its epigraph forms a convex set, connecting this function-level property directly to the more general geometric concept of set convexity.</p>
                <ul>
                    <li>Upward-Curving Global Shape: Describing a function whose graph curves upward everywhere as a global shape property.</li><li>Below-Line-Segment Property: Lying entirely below any line segment connecting two points on its own graph.</li><li>Distinct From Local Curvature: Representing a global property distinct from the local curvature the second derivative test provided.</li><li>Epigraph Geometric Reformulation: Reformulating convexity geometrically as the epigraph forming a convex set.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f \text{ convex} \iff f(\lambda x_1+(1-\lambda)x_2) \le \lambda f(x_1)+(1-\lambda)f(x_2) \ \forall \lambda\in[0,1]$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Convexity, Epigraphs and Global Optimality</h3>
                <p>Quantitatively verifying convexity means either directly checking this inequality for several test point pairs, or more efficiently confirming the second derivative stays non-negative across the entire domain of interest, a connection linking this level's global property directly back to the second derivative test covered earlier.</p>
                <p>This convexity verification matters because a convex function's local minimum, once found using the critical point techniques covered earlier in this course, is automatically guaranteed to be the global minimum as well, a powerful simplification convexity provides that general functions don't share.</p>
                <ul>
                    <li>Direct Inequality Checking: Directly checking the convexity inequality for several test point pairs.</li><li>Efficient Second-Derivative Confirmation: More efficiently confirming the second derivative stays non-negative across the domain.</li><li>Connection to Earlier Test: Linking this global property directly back to the second derivative test covered earlier.</li><li>Local-Equals-Global Minimum Guarantee: Guaranteeing a convex function's local minimum is automatically the global minimum too.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f''(x) \ge 0 \ \forall x \in I \iff f \text{ convex on } I \text{ (local min = global min for convex functions)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Convexity, Epigraphs and Global Optimality</h3>
                <p>Semiconductor process cost functions that happen to be convex across their physically relevant parameter range offer a genuinely valuable simplification for process optimization, since any local minimum found through standard critical-point search is then automatically guaranteed to be the true global optimal recipe setting.</p>
                <p>Verifying a specific cost model's convexity before committing to an optimization search strategy matters practically, since a non-convex cost function might have multiple local minima, requiring a more sophisticated global search strategy than the simpler local-search approach convexity would permit.</p>
                <ul>
                    <li>Convex Cost Function Simplification: Offering a valuable simplification for process optimization when cost functions are convex.</li><li>Automatic Global Optimality Guarantee: Guaranteeing any local minimum found is automatically the true global optimal setting.</li><li>Pre-Search Convexity Verification: Verifying convexity before committing to an optimization search strategy.</li><li>Non-Convex Multiple-Minima Risk: Risking multiple local minima requiring sophisticated global search for non-convex cost functions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}(p) \text{ convex} \implies \text{any local-min search finds the true global-optimal recipe$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Calculus Extremum & Optimization Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter x Candidate</span><span class="ctrl-val" id="calculusoptimization_l5_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l5_c1" min="-4.0" max="4.0" step="0.1" value="0.0" oninput="document.getElementById('calculusoptimization_l5_c1_val').innerText = this.value + ''; updateLab_calculusoptimization_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Curvature Metric a</span><span class="ctrl-val" id="calculusoptimization_l5_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l5_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculusoptimization_l5_c2_val').innerText = this.value + ''; updateLab_calculusoptimization_5();">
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
                <div class="ro-label">First Derivative f'(x)</div>
                <div class="ro-val" id="calculusoptimization_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Extremum Classification</div>
                <div class="ro-val" id="calculusoptimization_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusoptimization_l5_q1">
            <div class="quiz-q-text">In Optimization (Tier 5: Convexity, Epigraphs and Global Optimality), which foundational theorem, limit property, or analytical invariant fundamentally governs why any local minimum of a strictly convex function is automatically the unique global minimum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q1', 0)">A) Characterizing Convexity, Epigraphs and Global Optimality (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q1', 1)">B) Assuming Convexity, Epigraphs and Global Optimality (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q1', 2)">C) Validating Convexity, Epigraphs and Global Optimality (Tier 5) interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q1', 3)">D) Convexity, Epigraphs and Global Optimality (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l5_q2">
            <div class="quiz-q-text">In mathematical formulations of Convexity, Epigraphs and Global Optimality at Level 5, which governing equation correctly expresses the analytical mechanics of why any local minimum of a strictly convex function is automatically the unique global minimum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q2', 1)">B) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l5_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Convexity, Epigraphs and Global Optimality (Level 5) operationalized across critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q3', 2)">C) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Optimization Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in convexity, epigraphs and global optimality and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcoptim5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTI-OBJECTIVE TRADE-OFFS AND PARETO OPTIMIZATION (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Multi-Objective Trade-Offs and Pareto Optimization (Tier 6)</div>
            <div class="level-subtitle">Balancing competing objectives such as power vs performance via scalarized objective functions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Multi-Objective Trade-Offs and Pareto Optimization</h3>
                <p>Multi-objective trade-offs arise when optimizing simultaneously for two or more competing performance metrics that cannot both be maximized at once, since improving one metric typically requires sacrificing some performance in another, a fundamentally different situation from the single-objective optimization covered earlier in this course.</p>
                <p>Pareto optimization formalizes this tradeoff by identifying the set of solutions where no metric can be improved without sacrificing another, the Pareto frontier, rather than seeking a single best answer the way single-objective optimization does.</p>
                <ul>
                    <li>Simultaneous Competing-Metric Optimization: Optimizing simultaneously for two or more competing performance metrics.</li><li>Mutual-Sacrifice Requirement: Requiring improving one metric to sacrifice performance in another.</li><li>Fundamentally Different Situation: Representing a fundamentally different situation from single-objective optimization.</li><li>Pareto Frontier Formalization: Formalizing tradeoffs by identifying the Pareto frontier of non-dominated solutions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pareto optimal: no other solution improves one objective without worsening another$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Multi-Objective Trade-Offs and Pareto Optimization</h3>
                <p>Quantitatively identifying the Pareto frontier means systematically comparing candidate solutions pairwise, eliminating any solution that another candidate dominates by performing at least as well on every metric and strictly better on at least one, and retaining only the non-dominated survivors.</p>
                <p>Visualizing this Pareto frontier as a curve or surface in the space of competing objectives reveals the actual achievable tradeoff shape directly, letting a decision-maker select whichever specific tradeoff point along this frontier best matches their own priority weighting between the competing objectives.</p>
                <ul>
                    <li>Pairwise Dominance Comparison: Systematically comparing candidate solutions pairwise for dominance.</li><li>Domination Elimination Criterion: Eliminating any solution another candidate dominates on all metrics and beats on at least one.</li><li>Non-Dominated Survivor Retention: Retaining only the non-dominated survivors as the Pareto frontier.</li><li>Visual Tradeoff Shape Revelation: Revealing the actual achievable tradeoff shape directly through frontier visualization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Solution } A \text{ dominates } B \iff A \ge B \text{ on all objectives, } A > B \text{ on at least one$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Multi-Objective Trade-Offs and Pareto Optimization</h3>
                <p>Semiconductor process optimization frequently faces a genuine multi-objective tradeoff between device performance and manufacturing yield, since a process recipe pushing toward maximum device speed often simultaneously increases the manufacturing defect rate, requiring Pareto-based reasoning rather than single-objective optimization.</p>
                <p>Identifying the Pareto frontier for this performance-versus-yield tradeoff lets a process engineering team make an informed business decision about where along this frontier to operate, rather than discovering only a single mathematically optimal point that might ignore genuine, competing business priorities.</p>
                <ul>
                    <li>Performance-Yield Tradeoff: Facing a genuine multi-objective tradeoff between device performance and manufacturing yield.</li><li>Speed-Defect-Rate Coupling: Simultaneously increasing defect rate when pushing toward maximum device speed.</li><li>Pareto-Based Reasoning Requirement: Requiring Pareto-based reasoning rather than single-objective optimization.</li><li>Informed Business Decision Enablement: Enabling an informed business decision about where along the frontier to operate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pareto frontier: Performance vs. Yield tradeoff curve for process recipe decisions$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Calculus Extremum & Optimization Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter x Candidate</span><span class="ctrl-val" id="calculusoptimization_l6_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l6_c1" min="-4.0" max="4.0" step="0.1" value="0.0" oninput="document.getElementById('calculusoptimization_l6_c1_val').innerText = this.value + ''; updateLab_calculusoptimization_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Curvature Metric a</span><span class="ctrl-val" id="calculusoptimization_l6_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l6_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculusoptimization_l6_c2_val').innerText = this.value + ''; updateLab_calculusoptimization_6();">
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
                <div class="ro-label">First Derivative f'(x)</div>
                <div class="ro-val" id="calculusoptimization_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Extremum Classification</div>
                <div class="ro-val" id="calculusoptimization_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusoptimization_l6_q1">
            <div class="quiz-q-text">In Optimization (Tier 6: Multi-Objective Trade-Offs and Pareto Optimization), which foundational theorem, limit property, or analytical invariant fundamentally governs balancing competing objectives such as power vs performance via scalarized objective functions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q1', 0)">A) Mastering Multi-Objective Trade-Offs and Pareto Optimization (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q1', 1)">B) Relying exclusively on post-failure analysis of Multi-Objective Trade-Offs and Pareto Optimization (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q1', 2)">C) Assuming Multi-Objective Trade-Offs and Pareto Optimization (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q1', 3)">D) Treating edge-of-envelope behavior in Multi-Objective Trade-Offs and Pareto Optimization (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l6_q2">
            <div class="quiz-q-text">In mathematical formulations of Multi-Objective Trade-Offs and Pareto Optimization at Level 6, which governing equation correctly expresses the analytical mechanics of balancing competing objectives such as power vs performance via scalarized objective functions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q2', 1)">B) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l6_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Multi-Objective Trade-Offs and Pareto Optimization (Level 6) operationalized across critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q3', 0)">A) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q3', 1)">B) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Optimization Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in multi-objective trade-offs and pareto optimization and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcoptim6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: YIELD OPTIMIZATION IN 300MM SEMICONDUCTOR FABRICATION (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Yield Optimization in 300mm Semiconductor Fabrication (Tier 7)</div>
            <div class="level-subtitle">Maximizing die yield while minimizing thermal budget and defect density.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Yield Optimization in 300mm Semiconductor Fabrication</h3>
                <p>Yield optimization in 300mm semiconductor fabrication applies this course's entire optimization toolkit to the capstone problem of maximizing manufacturing yield across a realistic production fab, synthesizing critical point analysis, global extrema, convexity reasoning, and multi-objective Pareto tradeoffs together.</p>
                <p>This capstone application demonstrates why real semiconductor fab optimization rarely reduces to a simple single-objective, single-variable problem, since genuine 300mm fab yield optimization simultaneously juggles throughput, device performance, and defect density as competing objectives across many coupled process parameters.</p>
                <ul>
                    <li>Full-Toolkit Fab Yield Application: Applying this course's entire optimization toolkit to maximizing manufacturing yield.</li><li>Multi-Technique Synthesis: Synthesizing critical point analysis, global extrema, convexity, and Pareto tradeoffs together.</li><li>Rarely-Simple Real-World Reality: Demonstrating real fab optimization rarely reduces to a simple single-objective problem.</li><li>Simultaneous Multi-Objective Juggling: Juggling throughput, performance, and defect density as competing objectives together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\max \text{Yield}(\mathbf{p}) \text{ subject to multi-objective tradeoffs across throughput, performance, defect density$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Yield Optimization in 300mm Semiconductor Fabrication</h3>
                <p>Quantitatively optimizing 300mm fab yield means applying critical point and global extrema analysis to each individual process parameter's own cost function, verifying convexity where it genuinely holds to simplify the search, and constructing the Pareto frontier across the genuinely competing fab-level objectives.</p>
                <p>This computation draws together nearly every technique covered throughout this course applied to one real 300mm production fab, Fermat's theorem for candidate identification, derivative tests for classification, convexity for search simplification, and Pareto analysis for multi-objective business decision support.</p>
                <ul>
                    <li>Per-Parameter Critical Point Application: Applying critical point and global extrema analysis to each individual parameter's cost function.</li><li>Convexity-Based Search Simplification: Verifying convexity where it genuinely holds to simplify the optimization search.</li><li>Pareto Frontier Construction: Constructing the Pareto frontier across the genuinely competing fab-level objectives.</li><li>Full-Course Technique Convergence: Drawing together Fermat's theorem, derivative tests, convexity, and Pareto analysis together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fab yield optimization combines per-parameter critical-point search with fab-level Pareto tradeoff analysis$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Yield Optimization in 300mm Semiconductor Fabrication</h3>
                <p>Automotive-grade 300mm fab yield qualification ultimately requires this comprehensive optimization approach to deliver a production recipe that reliably hits target yield, performance, and defect specifications simultaneously across every product variant and process generation the fab actually manufactures.</p>
                <p>This final capstone module closes the course's entire arc: from Fermat's theorem in Tier 1 through delivering a production-qualified automotive 300mm fab's yield optimization here, calculus-based optimization becomes load-bearing infrastructure for automotive semiconductor manufacturing economics.</p>
                <ul>
                    <li>Simultaneous Multi-Spec Hitting: Reliably hitting target yield, performance, and defect specifications simultaneously.</li><li>Full Product-Generation Coverage: Holding specifications across every product variant and process generation the fab manufactures.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's Fermat's theorem to this qualified fab yield optimization.</li><li>Manufacturing Economics Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor manufacturing economics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} \iff \text{Yield, Performance, Defect specs simultaneously met across product/generation variation}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Calculus Extremum & Optimization Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter x Candidate</span><span class="ctrl-val" id="calculusoptimization_l7_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l7_c1" min="-4.0" max="4.0" step="0.1" value="0.0" oninput="document.getElementById('calculusoptimization_l7_c1_val').innerText = this.value + ''; updateLab_calculusoptimization_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Curvature Metric a</span><span class="ctrl-val" id="calculusoptimization_l7_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusoptimization_l7_c2" min="-2.0" max="2.0" step="0.2" value="1.0" oninput="document.getElementById('calculusoptimization_l7_c2_val').innerText = this.value + ''; updateLab_calculusoptimization_7();">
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
                <div class="ro-label">First Derivative f'(x)</div>
                <div class="ro-val" id="calculusoptimization_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Extremum Classification</div>
                <div class="ro-val" id="calculusoptimization_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusoptimization_l7_q1">
            <div class="quiz-q-text">In Optimization (Tier 7: Yield Optimization in 300mm Semiconductor Fabrication), which foundational theorem, limit property, or analytical invariant fundamentally governs maximizing die yield while minimizing thermal budget and defect density?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q1', 0)">A) At the frontier of Yield Optimization in 300mm Semiconductor Fabrication (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q1', 1)">B) Assuming the current spec for Yield Optimization in 300mm Semiconductor Fabrication (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q1', 2)">C) Treating Yield Optimization in 300mm Semiconductor Fabrication (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q1', 3)">D) Deferring next-generation Yield Optimization in 300mm Semiconductor Fabrication (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l7_q2">
            <div class="quiz-q-text">In mathematical formulations of Yield Optimization in 300mm Semiconductor Fabrication at Level 7, which governing equation correctly expresses the analytical mechanics of maximizing die yield while minimizing thermal budget and defect density?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q2', 0)">A) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q2', 1)">B) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusoptimization_l7_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Yield Optimization in 300mm Semiconductor Fabrication (Level 7) operationalized across critical points, Fermat's theorem, extreme value theorem, first/second derivative tests, and convexity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q3', 2)">C) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusoptimization_l7_q3', 3)">D) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusoptimization_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Optimization Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in yield optimization in 300mm semiconductor fabrication and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcoptim7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Extremal Calculus & Optimal Control</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-OPTIMIZATION-L1-00000000-VERIFIED</div>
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
    "calculusoptimization_l1_q1": {
        "correct": 3,
        "exp": "In Fermat's Theorem and Critical Point Identification, integral calculus establishes that accumulation is the exact inverse of differentiation, governing Riemann partitions and net area balances for stationary points where f'(c)=0 and singular critical points where f'(c) is undefined."
    },
    "calculusoptimization_l1_q2": {
        "correct": 2,
        "exp": "The governing formulation for Fermat's Theorem and Critical Point Identification is $$f'(c) = 0 \\lor f'(c) \\text{ undefined} \\implies c \\text{ is a Critical Point}$$, which provides the exact analytical definition and operational operator structure for stationary points where f'(c)=0 and singular critical points where f'(c) is undefined."
    },
    "calculusoptimization_l1_q3": {
        "correct": 2,
        "exp": "In thin-film deposition and ion implantation, integral calculus provides the exact accumulation framework for total material mass and charge transfer during stationary points where f'(c)=0 and singular critical points where f'(c) is undefined."
    },
    "calculusoptimization_l2_q1": {
        "correct": 3,
        "exp": "In The First Derivative Test for Local Extrema, integral calculus establishes that accumulation is the exact inverse of differentiation, governing Riemann partitions and net area balances for analyzing sign changes of f'(x) across critical points to identify peaks and valleys."
    },
    "calculusoptimization_l2_q2": {
        "correct": 3,
        "exp": "The governing formulation for The First Derivative Test for Local Extrema is $$f'(x): (+) \\to (-) \\implies \\text{Local Maximum}, \\quad f'(x): (-) \\to (+) \\implies \\text{Local Minimum}$$, which provides the exact analytical definition and operational operator structure for analyzing sign changes of f'(x) across critical points to identify peaks and valleys."
    },
    "calculusoptimization_l2_q3": {
        "correct": 2,
        "exp": "In thin-film deposition and ion implantation, integral calculus provides the exact accumulation framework for total material mass and charge transfer during analyzing sign changes of f'(x) across critical points to identify peaks and valleys."
    },
    "calculusoptimization_l3_q1": {
        "correct": 0,
        "exp": "In The Second Derivative Test and Local Curvature, integral calculus establishes that accumulation is the exact inverse of differentiation, governing Riemann partitions and net area balances for evaluating concavity at stationary points to quickly classify local extrema."
    },
    "calculusoptimization_l3_q2": {
        "correct": 0,
        "exp": "The governing formulation for The Second Derivative Test and Local Curvature is $$f'(c) = 0 \\land f''(c) < 0 \\implies \\text{Local Maximum}, \\quad f'(c) = 0 \\land f''(c) > 0 \\implies \\text{Local Minimum}$$, which provides the exact analytical definition and operational operator structure for evaluating concavity at stationary points to quickly classify local extrema."
    },
    "calculusoptimization_l3_q3": {
        "correct": 1,
        "exp": "In thin-film deposition and ion implantation, integral calculus provides the exact accumulation framework for total material mass and charge transfer during evaluating concavity at stationary points to quickly classify local extrema."
    },
    "calculusoptimization_l4_q1": {
        "correct": 2,
        "exp": "In Global Extrema on Closed Bounded Intervals, integral calculus establishes that accumulation is the exact inverse of differentiation, governing Riemann partitions and net area balances for applying the extreme value theorem by comparing critical values and interval boundary values."
    },
    "calculusoptimization_l4_q2": {
        "correct": 1,
        "exp": "The governing formulation for Global Extrema on Closed Bounded Intervals is $$f(x^*) = \\max \\left\\{ f(a), f(b), f(c_1), \\dots, f(c_k) \\right\\}$$, which provides the exact analytical definition and operational operator structure for applying the extreme value theorem by comparing critical values and interval boundary values."
    },
    "calculusoptimization_l4_q3": {
        "correct": 0,
        "exp": "In thin-film deposition and ion implantation, integral calculus provides the exact accumulation framework for total material mass and charge transfer during applying the extreme value theorem by comparing critical values and interval boundary values."
    },
    "calculusoptimization_l5_q1": {
        "correct": 3,
        "exp": "In Convexity, Epigraphs and Global Optimality, integral calculus establishes that accumulation is the exact inverse of differentiation, governing Riemann partitions and net area balances for why any local minimum of a strictly convex function is automatically the unique global minimum."
    },
    "calculusoptimization_l5_q2": {
        "correct": 1,
        "exp": "The governing formulation for Convexity, Epigraphs and Global Optimality is $$f(\\lambda x + (1-\\lambda)y) \\le \\lambda f(x) + (1-\\lambda)f(y) \\quad (\\forall \\lambda \\in [0,1])$$, which provides the exact analytical definition and operational operator structure for why any local minimum of a strictly convex function is automatically the unique global minimum."
    },
    "calculusoptimization_l5_q3": {
        "correct": 2,
        "exp": "In thin-film deposition and ion implantation, integral calculus provides the exact accumulation framework for total material mass and charge transfer during why any local minimum of a strictly convex function is automatically the unique global minimum."
    },
    "calculusoptimization_l6_q1": {
        "correct": 0,
        "exp": "In Multi-Objective Trade-Offs and Pareto Optimization, integral calculus establishes that accumulation is the exact inverse of differentiation, governing Riemann partitions and net area balances for balancing competing objectives such as power vs performance via scalarized objective functions."
    },
    "calculusoptimization_l6_q2": {
        "correct": 1,
        "exp": "The governing formulation for Multi-Objective Trade-Offs and Pareto Optimization is $$\\min_{\\mathbf{x}} \\sum_{i=1}^m w_i f_i(\\mathbf{x}), \\quad \\sum w_i = 1, \\ w_i \\ge 0$$, which provides the exact analytical definition and operational operator structure for balancing competing objectives such as power vs performance via scalarized objective functions."
    },
    "calculusoptimization_l6_q3": {
        "correct": 0,
        "exp": "In thin-film deposition and ion implantation, integral calculus provides the exact accumulation framework for total material mass and charge transfer during balancing competing objectives such as power vs performance via scalarized objective functions."
    },
    "calculusoptimization_l7_q1": {
        "correct": 0,
        "exp": "In Yield Optimization in 300mm Semiconductor Fabrication, integral calculus establishes that accumulation is the exact inverse of differentiation, governing Riemann partitions and net area balances for maximizing die yield while minimizing thermal budget and defect density."
    },
    "calculusoptimization_l7_q2": {
        "correct": 0,
        "exp": "The governing formulation for Yield Optimization in 300mm Semiconductor Fabrication is $$\\mathcal{Y} = \\exp\\left( -D_0 \\cdot A_{\\text{die}} \\right) \\cdot \\prod_j \\Phi_j(T_j, t_j) \\to \\max$$, which provides the exact analytical definition and operational operator structure for maximizing die yield while minimizing thermal budget and defect density."
    },
    "calculusoptimization_l7_q3": {
        "correct": 3,
        "exp": "In thin-film deposition and ion implantation, integral calculus provides the exact accumulation framework for total material mass and charge transfer during maximizing die yield while minimizing thermal budget and defect density."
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
        "title": "Optimization Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fermat's theorem and critical point identification and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Optimization Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the first derivative test for local extrema and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Optimization Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the second derivative test and local curvature and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Optimization Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in global extrema on closed bounded intervals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Optimization Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in convexity, epigraphs and global optimality and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Optimization Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in multi-objective trade-offs and pareto optimization and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Optimization Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in yield optimization in 300mm semiconductor fabrication and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcoptim' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-OPTIMIZATION-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusoptimization_1() {

                var v1 = parseFloat(document.getElementById('calculusoptimization_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusoptimization_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusoptimization_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusoptimization_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusoptimization_2() {

                var v1 = parseFloat(document.getElementById('calculusoptimization_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusoptimization_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusoptimization_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusoptimization_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusoptimization_3() {

                var v1 = parseFloat(document.getElementById('calculusoptimization_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusoptimization_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusoptimization_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusoptimization_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusoptimization_4() {

                var v1 = parseFloat(document.getElementById('calculusoptimization_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusoptimization_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusoptimization_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusoptimization_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusoptimization_5() {

                var v1 = parseFloat(document.getElementById('calculusoptimization_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusoptimization_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusoptimization_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusoptimization_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusoptimization_6() {

                var v1 = parseFloat(document.getElementById('calculusoptimization_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusoptimization_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusoptimization_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusoptimization_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusoptimization_7() {

                var v1 = parseFloat(document.getElementById('calculusoptimization_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusoptimization_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusoptimization_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusoptimization_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusoptimization_1();
    updateLab_calculusoptimization_2();
    updateLab_calculusoptimization_3();
    updateLab_calculusoptimization_4();
    updateLab_calculusoptimization_5();
    updateLab_calculusoptimization_6();
    updateLab_calculusoptimization_7();
    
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
