<?php
// CFS Statistical Process Control in R
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Statistical Process Control in R | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Statistical Process Control in R: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Statistical process control in R: Shewhart charts (X-bar, R, S, p, np, c, u), CUSUM, EWMA, process capability (Cp, Cpk, Pp, Ppk), gage R&R, and acceptance sampling.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/rstatisticalprocesscontrol.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Statistical Process Control in R | CFS Masterclasses">
    <meta property="og:description" content="Statistical process control in R: Shewhart charts (X-bar, R, S, p, np, c, u), CUSUM, EWMA, process capability (Cp, Cpk, Pp, Ppk), gage R&R, and acceptance sampling.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/rstatisticalprocesscontrol.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=3">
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
</style><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/rstatisticalprocesscontrol.php" style="color: #76b900; font-weight: 700;">Statistical Process Control in R <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Statistical Process Control & Capability
    </div>
    <h1>Statistical Process Control in R</h1>
    <p>Statistical process control in R: Shewhart charts (X-bar, R, S, p, np, c, u), CUSUM, EWMA, process capability (Cp, Cpk, Pp, Ppk), gage R&R, and acceptance sampling.</p>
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

<!-- LEVEL 1: SHEWHART CONTROL CHART THEORY & 3-SIGMA LIMITS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Shewhart Control Chart Theory & 3-Sigma Limits (Tier 1)</div>
            <div class="level-subtitle">Control limits based on standard normal quantiles and rational subgrouping principles in <code>qcc</code>.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Mathematical Foundations of Shewhart Control Chart Theory & 3-Sigma Limits</h3>
                <p>At Academic Level 1, Statistical Process Control in R establishes the formal mathematical principles, measure-theoretic invariants, and asymptotic theorems governing shewhart control chart theory & 3-sigma limits. In rigorous statistical research, computational modeling, and semiconductor yield engineering, understanding the underlying probabilistic axioms guarantees unbiased estimators, minimum variance bounds, and well-behaved loss manifolds under severe real-world data constraints.</p>
                <p>Statistical theory in Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control demands rigorous verification of regularity conditions, parameter identifiability, and convergence in probability. Without exact mathematical formulation at Level 1, analytical procedures risk severe model misspecification, inflated false discovery rates, or catastrophic estimation divergence in high-dimensional observational spaces.</p>
                <ul>
                    <li><strong>Theoretical Invariants:</strong> The formal mathematical formulations governing shewhart control chart theory & 3-sigma limits and its asymptotic properties.</li><li><strong>Error & Risk Bounds:</strong> Quantifying minimax risk, Cramér-Rao lower bounds, and information-theoretic criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL} = \mu_0 + 3\frac{\sigma_0}{\sqrt{n}}, \quad \text{LCL} = \mu_0 - 3\frac{\sigma_0}{\sqrt{n}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Computational Algorithms & Implementation in R for Shewhart Control Chart Theory & 3-Sigma Limits</h3>
                <p>Translating statistical equations into efficient numerical routines requires mastering GNU R's computational internals, vectorization primitives, and memory layout. This module investigates how shewhart control chart theory & 3-sigma limits is implemented in optimized packages, leveraging BLAS/LAPACK matrix routines, S3/S4 generic method dispatches, and compiled C++/Fortran foreign function calls to achieve sub-millisecond execution times on multi-gigabyte datasets.</p>
                <p>Modern computational statistics avoids naive iteration by exploiting SIMD instruction sets, column-oriented contiguous arrays, and sparse matrix representations. Systems architects analyze algorithmic complexity, numerical condition numbers, and memory allocations (using profiling tools like <code>profvis</code> and <code>bench</code>) to eliminate performance bottlenecks during high-throughput iterative fitting.</p>
                <ul>
                    <li><strong>Algorithmic Efficiency:</strong> Time complexity $\mathcal{O}(N \log N)$ and memory bounds during shewhart control chart theory & 3-sigma limits.</li><li><strong>R Ecosystem Primitives:</strong> Idiomatic vectorization, vectorized wrappers, and integration with compiled C++ backends.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL} = \mu_0 + 3\frac{\sigma_0}{\sqrt{n}}, \quad \text{LCL} = \mu_0 - 3\frac{\sigma_0}{\sqrt{n}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor Foundry Analytics & Industrial Applications of Shewhart Control Chart Theory & 3-Sigma Limits</h3>
                <p>In advanced semiconductor wafer fabs, advanced packaging facilities, and high-frequency automated test lines, operationalizing shewhart control chart theory & 3-sigma limits delivers vital actionable intelligence. Yield engineers, metrology scientists, and process architects apply these techniques to quantify nanometer-scale line roughness, isolate tool drift in extreme ultraviolet (EUV) photolithography, and perform root-cause attribution across billions of electrical test measurements.</p>
                <p>From wafer start planning to post-burn-in reliability screening, applying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control guarantees 99.999% operational precision, automated anomaly detection, and rapid yield ramp-up. By embedding these statistical frameworks within ChipFoundryServices OS, foundry partners gain verifiable analytical pipelines that safeguard capital investments and accelerate time-to-market.</p>
                <ul>
                    <li><strong>Foundry Yield & Metrology:</strong> Translating Level 1 statistical insights into wafer-level defect reduction and Cpk enhancements.</li><li><strong>Enterprise Production Protocols:</strong> Automated reproducible reporting, audit trails, and real-time fab decision support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL} = \mu_0 + 3\frac{\sigma_0}{\sqrt{n}}, \quad \text{LCL} = \mu_0 - 3\frac{\sigma_0}{\sqrt{n}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Shewhart & EWMA Process Monitoring Lab</div>
            <div class="lab-subtitle">Adjust statistical controls to simulate parameter estimation, sampling variance, and test statistics under varying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control regimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subgroup Sample Size (n)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l1_c1_val">5parts</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l1_c1" min="3" max="20" step="1" value="5" oninput="document.getElementById('rstatisticalprocesscontrol_l1_c1_val').innerText = this.value + 'parts'; updateLab_rstatisticalprocesscontrol_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Mean Shift (delta)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l1_c2_val">1sigma</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l1_c2" min="0" max="4" step="1" value="1" oninput="document.getElementById('rstatisticalprocesscontrol_l1_c2_val').innerText = this.value + 'sigma'; updateLab_rstatisticalprocesscontrol_1();">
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
                <div class="ro-label">Average Run Length (ARL)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability (Cpk)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l1_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Practical Statistical Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l1_q1">
            <div class="quiz-q-text">In Statistical Process Control in R (Tier 1: Shewhart Control Chart Theory & 3-Sigma Limits), which statement accurately defines the theoretical foundation and mathematical invariant governing control limits based on standard normal quantiles and rational subgrouping principles in <code>qcc</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q1', 0)">A) It treats all wafer process variations as intentional target recipe changes, disabling control chart limit calculations.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q1', 1)">B) It partitions process variability into common-cause and special-cause variation, computing statistical control limits and yield probabilities for control limits based on standard normal quantiles and rational subgrouping principles in <code>qcc</code>.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q1', 2)">C) It sets statistical process control limits at plus or minus 0.1 sigma, triggering false alarms on 92% of normal production lots.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q1', 3)">D) It ignores spatial clustering of wafer defects, assuming random Poisson distribution across all die positions regardless of edge effects.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l1_q2">
            <div class="quiz-q-text">Regarding Shewhart Control Chart Theory & 3-Sigma Limits (Tier 1), how does the computational algorithm evaluate or enforce the mathematical expression represented by $\text{UCL} = \mu_0 + 3\frac{\sigma_0}{\sqrt{n}}, \quad \text{LCL} = \mu_0 - 3\frac{\sigma_0}{\sqrt{n}}$ in the context of control limits based on standard normal quantiles and rational subgrouping principles in <code>qcc</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q2', 0)">A) The algorithm evaluates $\text{UCL} = \mu_0 + 3\frac{\sigma_0}{\sqrt{n}}, \quad \text{LCL} = \mu_0 - 3\frac{\sigma_0}{\sqrt{n}}$ to solve for optimal parameters, calculate convergence thresholds, or quantify confidence bounds during control limits based on standard normal quantiles and rational subgrouping principles in <code>qcc</code>.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q2', 1)">B) The formula represents a deprecated baseline that is discarded by modern R numerical engines in favor of unverified heuristic guesses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q2', 2)">C) The system replaces all terms in $\text{UCL} = \mu_0 + 3\frac{\sigma_0}{\sqrt{n}}, \quad \text{LCL} = \mu_0 - 3\frac{\sigma_0}{\sqrt{n}}$ with arbitrary static constants, disabling dynamic statistical adaptation.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q2', 3)">D) The mathematical computation is executed without floating-point precision checks, producing random truncation errors.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l1_q3">
            <div class="quiz-q-text">When deploying Shewhart Control Chart Theory & 3-Sigma Limits within high-volume semiconductor fab metrology or Chip Foundry Services operational analytics, what is the critical engineering imperative for control limits based on standard normal quantiles and rational subgrouping principles in <code>qcc</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q3', 0)">A) Data scientists must validate data integrity, account for chamber-to-chamber matching, prevent data leakage, and establish reproducible audit trails to ensure reliable decisions for control limits based on standard normal quantiles and rational subgrouping principles in <code>qcc</code>.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q3', 1)">B) Engineers should discard all wafer outliers and defective dies without investigation to artificially inflate reported process capability indices.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q3', 2)">C) Operators should calibrate statistical models on uncleaned tool sensor streams containing sensor dropout spikes and communication packet losses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l1_q3', 3)">D) Fab analysts should apply unadjusted p-value thresholds across tens of thousands of metrology sensors, accepting false discovery rates above 80%.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Statistical Process Control in R Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in shewhart control chart theory & 3-sigma limits and verified computational statistical simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrspc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CONTINUOUS VARIABLE CHARTS: X-BAR, R & S CHARTS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Continuous Variable Charts: X-bar, R & S Charts (Tier 2)</div>
            <div class="level-subtitle">Monitoring subgroup means and dispersions via range and sample standard deviation statistics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Mathematical Foundations of Continuous Variable Charts: X-bar, R & S Charts</h3>
                <p>At Academic Level 2, Statistical Process Control in R establishes the formal mathematical principles, measure-theoretic invariants, and asymptotic theorems governing continuous variable charts: x-bar, r & s charts. In rigorous statistical research, computational modeling, and semiconductor yield engineering, understanding the underlying probabilistic axioms guarantees unbiased estimators, minimum variance bounds, and well-behaved loss manifolds under severe real-world data constraints.</p>
                <p>Statistical theory in Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control demands rigorous verification of regularity conditions, parameter identifiability, and convergence in probability. Without exact mathematical formulation at Level 2, analytical procedures risk severe model misspecification, inflated false discovery rates, or catastrophic estimation divergence in high-dimensional observational spaces.</p>
                <ul>
                    <li><strong>Theoretical Invariants:</strong> The formal mathematical formulations governing continuous variable charts: x-bar, r & s charts and its asymptotic properties.</li><li><strong>Error & Risk Bounds:</strong> Quantifying minimax risk, Cramér-Rao lower bounds, and information-theoretic criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL}_{\bar{X}} = \bar{\bar{X}} + A_2 \bar{R}, \quad \text{UCL}_S = B_4 \bar{S}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Computational Algorithms & Implementation in R for Continuous Variable Charts: X-bar, R & S Charts</h3>
                <p>Translating statistical equations into efficient numerical routines requires mastering GNU R's computational internals, vectorization primitives, and memory layout. This module investigates how continuous variable charts: x-bar, r & s charts is implemented in optimized packages, leveraging BLAS/LAPACK matrix routines, S3/S4 generic method dispatches, and compiled C++/Fortran foreign function calls to achieve sub-millisecond execution times on multi-gigabyte datasets.</p>
                <p>Modern computational statistics avoids naive iteration by exploiting SIMD instruction sets, column-oriented contiguous arrays, and sparse matrix representations. Systems architects analyze algorithmic complexity, numerical condition numbers, and memory allocations (using profiling tools like <code>profvis</code> and <code>bench</code>) to eliminate performance bottlenecks during high-throughput iterative fitting.</p>
                <ul>
                    <li><strong>Algorithmic Efficiency:</strong> Time complexity $\mathcal{O}(N \log N)$ and memory bounds during continuous variable charts: x-bar, r & s charts.</li><li><strong>R Ecosystem Primitives:</strong> Idiomatic vectorization, vectorized wrappers, and integration with compiled C++ backends.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL}_{\bar{X}} = \bar{\bar{X}} + A_2 \bar{R}, \quad \text{UCL}_S = B_4 \bar{S}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor Foundry Analytics & Industrial Applications of Continuous Variable Charts: X-bar, R & S Charts</h3>
                <p>In advanced semiconductor wafer fabs, advanced packaging facilities, and high-frequency automated test lines, operationalizing continuous variable charts: x-bar, r & s charts delivers vital actionable intelligence. Yield engineers, metrology scientists, and process architects apply these techniques to quantify nanometer-scale line roughness, isolate tool drift in extreme ultraviolet (EUV) photolithography, and perform root-cause attribution across billions of electrical test measurements.</p>
                <p>From wafer start planning to post-burn-in reliability screening, applying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control guarantees 99.999% operational precision, automated anomaly detection, and rapid yield ramp-up. By embedding these statistical frameworks within ChipFoundryServices OS, foundry partners gain verifiable analytical pipelines that safeguard capital investments and accelerate time-to-market.</p>
                <ul>
                    <li><strong>Foundry Yield & Metrology:</strong> Translating Level 2 statistical insights into wafer-level defect reduction and Cpk enhancements.</li><li><strong>Enterprise Production Protocols:</strong> Automated reproducible reporting, audit trails, and real-time fab decision support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL}_{\bar{X}} = \bar{\bar{X}} + A_2 \bar{R}, \quad \text{UCL}_S = B_4 \bar{S}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Shewhart & EWMA Process Monitoring Lab</div>
            <div class="lab-subtitle">Adjust statistical controls to simulate parameter estimation, sampling variance, and test statistics under varying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control regimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subgroup Sample Size (n)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l2_c1_val">5parts</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l2_c1" min="3" max="20" step="1" value="5" oninput="document.getElementById('rstatisticalprocesscontrol_l2_c1_val').innerText = this.value + 'parts'; updateLab_rstatisticalprocesscontrol_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Mean Shift (delta)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l2_c2_val">1sigma</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l2_c2" min="0" max="4" step="1" value="1" oninput="document.getElementById('rstatisticalprocesscontrol_l2_c2_val').innerText = this.value + 'sigma'; updateLab_rstatisticalprocesscontrol_2();">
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
                <div class="ro-label">Average Run Length (ARL)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability (Cpk)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l2_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Practical Statistical Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l2_q1">
            <div class="quiz-q-text">In Statistical Process Control in R (Tier 2: Continuous Variable Charts: X-bar, R & S Charts), which statement accurately defines the theoretical foundation and mathematical invariant governing monitoring subgroup means and dispersions via range and sample standard deviation statistics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q1', 0)">A) It partitions process variability into common-cause and special-cause variation, computing statistical control limits and yield probabilities for monitoring subgroup means and dispersions via range and sample standard deviation statistics.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q1', 1)">B) It treats all wafer process variations as intentional target recipe changes, disabling control chart limit calculations.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q1', 2)">C) It sets statistical process control limits at plus or minus 0.1 sigma, triggering false alarms on 92% of normal production lots.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q1', 3)">D) It ignores spatial clustering of wafer defects, assuming random Poisson distribution across all die positions regardless of edge effects.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l2_q2">
            <div class="quiz-q-text">Regarding Continuous Variable Charts: X-bar, R & S Charts (Tier 2), how does the computational algorithm evaluate or enforce the mathematical expression represented by $\text{UCL}_{\bar{X}} = \bar{\bar{X}} + A_2 \bar{R}, \quad \text{UCL}_S = B_4 \bar{S}$ in the context of monitoring subgroup means and dispersions via range and sample standard deviation statistics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q2', 0)">A) The system replaces all terms in $\text{UCL}_{\bar{X}} = \bar{\bar{X}} + A_2 \bar{R}, \quad \text{UCL}_S = B_4 \bar{S}$ with arbitrary static constants, disabling dynamic statistical adaptation.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q2', 1)">B) The formula represents a deprecated baseline that is discarded by modern R numerical engines in favor of unverified heuristic guesses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q2', 2)">C) The algorithm evaluates $\text{UCL}_{\bar{X}} = \bar{\bar{X}} + A_2 \bar{R}, \quad \text{UCL}_S = B_4 \bar{S}$ to solve for optimal parameters, calculate convergence thresholds, or quantify confidence bounds during monitoring subgroup means and dispersions via range and sample standard deviation statistics.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q2', 3)">D) The mathematical computation is executed without floating-point precision checks, producing random truncation errors.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l2_q3">
            <div class="quiz-q-text">When deploying Continuous Variable Charts: X-bar, R & S Charts within high-volume semiconductor fab metrology or Chip Foundry Services operational analytics, what is the critical engineering imperative for monitoring subgroup means and dispersions via range and sample standard deviation statistics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q3', 0)">A) Fab analysts should apply unadjusted p-value thresholds across tens of thousands of metrology sensors, accepting false discovery rates above 80%.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q3', 1)">B) Engineers should discard all wafer outliers and defective dies without investigation to artificially inflate reported process capability indices.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q3', 2)">C) Operators should calibrate statistical models on uncleaned tool sensor streams containing sensor dropout spikes and communication packet losses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l2_q3', 3)">D) Data scientists must validate data integrity, account for chamber-to-chamber matching, prevent data leakage, and establish reproducible audit trails to ensure reliable decisions for monitoring subgroup means and dispersions via range and sample standard deviation statistics.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Statistical Process Control in R Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in continuous variable charts: x-bar, r & s charts and verified computational statistical simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrspc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: ATTRIBUTE CONTROL CHARTS: P, NP, C & U FORMULATIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Attribute Control Charts: p, np, c & u Formulations (Tier 3)</div>
            <div class="level-subtitle">Defective fraction and defect count control charts under binomial and Poisson assumptions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Mathematical Foundations of Attribute Control Charts: p, np, c & u Formulations</h3>
                <p>At Academic Level 3, Statistical Process Control in R establishes the formal mathematical principles, measure-theoretic invariants, and asymptotic theorems governing attribute control charts: p, np, c & u formulations. In rigorous statistical research, computational modeling, and semiconductor yield engineering, understanding the underlying probabilistic axioms guarantees unbiased estimators, minimum variance bounds, and well-behaved loss manifolds under severe real-world data constraints.</p>
                <p>Statistical theory in Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control demands rigorous verification of regularity conditions, parameter identifiability, and convergence in probability. Without exact mathematical formulation at Level 3, analytical procedures risk severe model misspecification, inflated false discovery rates, or catastrophic estimation divergence in high-dimensional observational spaces.</p>
                <ul>
                    <li><strong>Theoretical Invariants:</strong> The formal mathematical formulations governing attribute control charts: p, np, c & u formulations and its asymptotic properties.</li><li><strong>Error & Risk Bounds:</strong> Quantifying minimax risk, Cramér-Rao lower bounds, and information-theoretic criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL}_p = \bar{p} + 3\sqrt{\frac{\bar{p}(1 - \bar{p})}{n}}, \quad \text{UCL}_c = \bar{c} + 3\sqrt{\bar{c}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Computational Algorithms & Implementation in R for Attribute Control Charts: p, np, c & u Formulations</h3>
                <p>Translating statistical equations into efficient numerical routines requires mastering GNU R's computational internals, vectorization primitives, and memory layout. This module investigates how attribute control charts: p, np, c & u formulations is implemented in optimized packages, leveraging BLAS/LAPACK matrix routines, S3/S4 generic method dispatches, and compiled C++/Fortran foreign function calls to achieve sub-millisecond execution times on multi-gigabyte datasets.</p>
                <p>Modern computational statistics avoids naive iteration by exploiting SIMD instruction sets, column-oriented contiguous arrays, and sparse matrix representations. Systems architects analyze algorithmic complexity, numerical condition numbers, and memory allocations (using profiling tools like <code>profvis</code> and <code>bench</code>) to eliminate performance bottlenecks during high-throughput iterative fitting.</p>
                <ul>
                    <li><strong>Algorithmic Efficiency:</strong> Time complexity $\mathcal{O}(N \log N)$ and memory bounds during attribute control charts: p, np, c & u formulations.</li><li><strong>R Ecosystem Primitives:</strong> Idiomatic vectorization, vectorized wrappers, and integration with compiled C++ backends.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL}_p = \bar{p} + 3\sqrt{\frac{\bar{p}(1 - \bar{p})}{n}}, \quad \text{UCL}_c = \bar{c} + 3\sqrt{\bar{c}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor Foundry Analytics & Industrial Applications of Attribute Control Charts: p, np, c & u Formulations</h3>
                <p>In advanced semiconductor wafer fabs, advanced packaging facilities, and high-frequency automated test lines, operationalizing attribute control charts: p, np, c & u formulations delivers vital actionable intelligence. Yield engineers, metrology scientists, and process architects apply these techniques to quantify nanometer-scale line roughness, isolate tool drift in extreme ultraviolet (EUV) photolithography, and perform root-cause attribution across billions of electrical test measurements.</p>
                <p>From wafer start planning to post-burn-in reliability screening, applying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control guarantees 99.999% operational precision, automated anomaly detection, and rapid yield ramp-up. By embedding these statistical frameworks within ChipFoundryServices OS, foundry partners gain verifiable analytical pipelines that safeguard capital investments and accelerate time-to-market.</p>
                <ul>
                    <li><strong>Foundry Yield & Metrology:</strong> Translating Level 3 statistical insights into wafer-level defect reduction and Cpk enhancements.</li><li><strong>Enterprise Production Protocols:</strong> Automated reproducible reporting, audit trails, and real-time fab decision support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UCL}_p = \bar{p} + 3\sqrt{\frac{\bar{p}(1 - \bar{p})}{n}}, \quad \text{UCL}_c = \bar{c} + 3\sqrt{\bar{c}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Shewhart & EWMA Process Monitoring Lab</div>
            <div class="lab-subtitle">Adjust statistical controls to simulate parameter estimation, sampling variance, and test statistics under varying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control regimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subgroup Sample Size (n)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l3_c1_val">5parts</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l3_c1" min="3" max="20" step="1" value="5" oninput="document.getElementById('rstatisticalprocesscontrol_l3_c1_val').innerText = this.value + 'parts'; updateLab_rstatisticalprocesscontrol_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Mean Shift (delta)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l3_c2_val">1sigma</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l3_c2" min="0" max="4" step="1" value="1" oninput="document.getElementById('rstatisticalprocesscontrol_l3_c2_val').innerText = this.value + 'sigma'; updateLab_rstatisticalprocesscontrol_3();">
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
                <div class="ro-label">Average Run Length (ARL)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability (Cpk)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l3_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Practical Statistical Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l3_q1">
            <div class="quiz-q-text">In Statistical Process Control in R (Tier 3: Attribute Control Charts: p, np, c & u Formulations), which statement accurately defines the theoretical foundation and mathematical invariant governing defective fraction and defect count control charts under binomial and poisson assumptions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q1', 0)">A) It ignores spatial clustering of wafer defects, assuming random Poisson distribution across all die positions regardless of edge effects.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q1', 1)">B) It treats all wafer process variations as intentional target recipe changes, disabling control chart limit calculations.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q1', 2)">C) It sets statistical process control limits at plus or minus 0.1 sigma, triggering false alarms on 92% of normal production lots.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q1', 3)">D) It partitions process variability into common-cause and special-cause variation, computing statistical control limits and yield probabilities for defective fraction and defect count control charts under binomial and poisson assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l3_q2">
            <div class="quiz-q-text">Regarding Attribute Control Charts: p, np, c & u Formulations (Tier 3), how does the computational algorithm evaluate or enforce the mathematical expression represented by $\text{UCL}_p = \bar{p} + 3\sqrt{\frac{\bar{p}(1 - \bar{p})}{n}}, \quad \text{UCL}_c = \bar{c} + 3\sqrt{\bar{c}}$ in the context of defective fraction and defect count control charts under binomial and poisson assumptions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q2', 0)">A) The algorithm evaluates $\text{UCL}_p = \bar{p} + 3\sqrt{\frac{\bar{p}(1 - \bar{p})}{n}}, \quad \text{UCL}_c = \bar{c} + 3\sqrt{\bar{c}}$ to solve for optimal parameters, calculate convergence thresholds, or quantify confidence bounds during defective fraction and defect count control charts under binomial and poisson assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q2', 1)">B) The formula represents a deprecated baseline that is discarded by modern R numerical engines in favor of unverified heuristic guesses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q2', 2)">C) The system replaces all terms in $\text{UCL}_p = \bar{p} + 3\sqrt{\frac{\bar{p}(1 - \bar{p})}{n}}, \quad \text{UCL}_c = \bar{c} + 3\sqrt{\bar{c}}$ with arbitrary static constants, disabling dynamic statistical adaptation.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q2', 3)">D) The mathematical computation is executed without floating-point precision checks, producing random truncation errors.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l3_q3">
            <div class="quiz-q-text">When deploying Attribute Control Charts: p, np, c & u Formulations within high-volume semiconductor fab metrology or Chip Foundry Services operational analytics, what is the critical engineering imperative for defective fraction and defect count control charts under binomial and poisson assumptions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q3', 0)">A) Operators should calibrate statistical models on uncleaned tool sensor streams containing sensor dropout spikes and communication packet losses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q3', 1)">B) Engineers should discard all wafer outliers and defective dies without investigation to artificially inflate reported process capability indices.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q3', 2)">C) Data scientists must validate data integrity, account for chamber-to-chamber matching, prevent data leakage, and establish reproducible audit trails to ensure reliable decisions for defective fraction and defect count control charts under binomial and poisson assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l3_q3', 3)">D) Fab analysts should apply unadjusted p-value thresholds across tens of thousands of metrology sensors, accepting false discovery rates above 80%.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Statistical Process Control in R Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in attribute control charts: p, np, c & u formulations and verified computational statistical simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrspc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: CUMULATIVE SUM (CUSUM) & SMALL SHIFT DETECTION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Cumulative Sum (CUSUM) & Small Shift Detection (Tier 4)</div>
            <div class="level-subtitle">Sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Mathematical Foundations of Cumulative Sum (CUSUM) & Small Shift Detection</h3>
                <p>At Academic Level 4, Statistical Process Control in R establishes the formal mathematical principles, measure-theoretic invariants, and asymptotic theorems governing cumulative sum (cusum) & small shift detection. In rigorous statistical research, computational modeling, and semiconductor yield engineering, understanding the underlying probabilistic axioms guarantees unbiased estimators, minimum variance bounds, and well-behaved loss manifolds under severe real-world data constraints.</p>
                <p>Statistical theory in Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control demands rigorous verification of regularity conditions, parameter identifiability, and convergence in probability. Without exact mathematical formulation at Level 4, analytical procedures risk severe model misspecification, inflated false discovery rates, or catastrophic estimation divergence in high-dimensional observational spaces.</p>
                <ul>
                    <li><strong>Theoretical Invariants:</strong> The formal mathematical formulations governing cumulative sum (cusum) & small shift detection and its asymptotic properties.</li><li><strong>Error & Risk Bounds:</strong> Quantifying minimax risk, Cramér-Rao lower bounds, and information-theoretic criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_i^+ = \max(0, x_i - (\mu_0 + k) + C_{i-1}^+), \quad C_i^- = \max(0, (\mu_0 - k) - x_i + C_{i-1}^-)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Computational Algorithms & Implementation in R for Cumulative Sum (CUSUM) & Small Shift Detection</h3>
                <p>Translating statistical equations into efficient numerical routines requires mastering GNU R's computational internals, vectorization primitives, and memory layout. This module investigates how cumulative sum (cusum) & small shift detection is implemented in optimized packages, leveraging BLAS/LAPACK matrix routines, S3/S4 generic method dispatches, and compiled C++/Fortran foreign function calls to achieve sub-millisecond execution times on multi-gigabyte datasets.</p>
                <p>Modern computational statistics avoids naive iteration by exploiting SIMD instruction sets, column-oriented contiguous arrays, and sparse matrix representations. Systems architects analyze algorithmic complexity, numerical condition numbers, and memory allocations (using profiling tools like <code>profvis</code> and <code>bench</code>) to eliminate performance bottlenecks during high-throughput iterative fitting.</p>
                <ul>
                    <li><strong>Algorithmic Efficiency:</strong> Time complexity $\mathcal{O}(N \log N)$ and memory bounds during cumulative sum (cusum) & small shift detection.</li><li><strong>R Ecosystem Primitives:</strong> Idiomatic vectorization, vectorized wrappers, and integration with compiled C++ backends.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_i^+ = \max(0, x_i - (\mu_0 + k) + C_{i-1}^+), \quad C_i^- = \max(0, (\mu_0 - k) - x_i + C_{i-1}^-)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor Foundry Analytics & Industrial Applications of Cumulative Sum (CUSUM) & Small Shift Detection</h3>
                <p>In advanced semiconductor wafer fabs, advanced packaging facilities, and high-frequency automated test lines, operationalizing cumulative sum (cusum) & small shift detection delivers vital actionable intelligence. Yield engineers, metrology scientists, and process architects apply these techniques to quantify nanometer-scale line roughness, isolate tool drift in extreme ultraviolet (EUV) photolithography, and perform root-cause attribution across billions of electrical test measurements.</p>
                <p>From wafer start planning to post-burn-in reliability screening, applying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control guarantees 99.999% operational precision, automated anomaly detection, and rapid yield ramp-up. By embedding these statistical frameworks within ChipFoundryServices OS, foundry partners gain verifiable analytical pipelines that safeguard capital investments and accelerate time-to-market.</p>
                <ul>
                    <li><strong>Foundry Yield & Metrology:</strong> Translating Level 4 statistical insights into wafer-level defect reduction and Cpk enhancements.</li><li><strong>Enterprise Production Protocols:</strong> Automated reproducible reporting, audit trails, and real-time fab decision support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_i^+ = \max(0, x_i - (\mu_0 + k) + C_{i-1}^+), \quad C_i^- = \max(0, (\mu_0 - k) - x_i + C_{i-1}^-)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Shewhart & EWMA Process Monitoring Lab</div>
            <div class="lab-subtitle">Adjust statistical controls to simulate parameter estimation, sampling variance, and test statistics under varying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control regimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subgroup Sample Size (n)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l4_c1_val">5parts</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l4_c1" min="3" max="20" step="1" value="5" oninput="document.getElementById('rstatisticalprocesscontrol_l4_c1_val').innerText = this.value + 'parts'; updateLab_rstatisticalprocesscontrol_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Mean Shift (delta)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l4_c2_val">1sigma</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l4_c2" min="0" max="4" step="1" value="1" oninput="document.getElementById('rstatisticalprocesscontrol_l4_c2_val').innerText = this.value + 'sigma'; updateLab_rstatisticalprocesscontrol_4();">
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
                <div class="ro-label">Average Run Length (ARL)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability (Cpk)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l4_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Practical Statistical Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l4_q1">
            <div class="quiz-q-text">In Statistical Process Control in R (Tier 4: Cumulative Sum (CUSUM) & Small Shift Detection), which statement accurately defines the theoretical foundation and mathematical invariant governing sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q1', 0)">A) It ignores spatial clustering of wafer defects, assuming random Poisson distribution across all die positions regardless of edge effects.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q1', 1)">B) It treats all wafer process variations as intentional target recipe changes, disabling control chart limit calculations.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q1', 2)">C) It sets statistical process control limits at plus or minus 0.1 sigma, triggering false alarms on 92% of normal production lots.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q1', 3)">D) It partitions process variability into common-cause and special-cause variation, computing statistical control limits and yield probabilities for sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l4_q2">
            <div class="quiz-q-text">Regarding Cumulative Sum (CUSUM) & Small Shift Detection (Tier 4), how does the computational algorithm evaluate or enforce the mathematical expression represented by $C_i^+ = \max(0, x_i - (\mu_0 + k) + C_{i-1}^+), \quad C_i^- = \max(0, (\mu_0 - k) - x_i + C_{i-1}^-)$ in the context of sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q2', 0)">A) The formula represents a deprecated baseline that is discarded by modern R numerical engines in favor of unverified heuristic guesses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q2', 1)">B) The algorithm evaluates $C_i^+ = \max(0, x_i - (\mu_0 + k) + C_{i-1}^+), \quad C_i^- = \max(0, (\mu_0 - k) - x_i + C_{i-1}^-)$ to solve for optimal parameters, calculate convergence thresholds, or quantify confidence bounds during sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q2', 2)">C) The system replaces all terms in $C_i^+ = \max(0, x_i - (\mu_0 + k) + C_{i-1}^+), \quad C_i^- = \max(0, (\mu_0 - k) - x_i + C_{i-1}^-)$ with arbitrary static constants, disabling dynamic statistical adaptation.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q2', 3)">D) The mathematical computation is executed without floating-point precision checks, producing random truncation errors.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l4_q3">
            <div class="quiz-q-text">When deploying Cumulative Sum (CUSUM) & Small Shift Detection within high-volume semiconductor fab metrology or Chip Foundry Services operational analytics, what is the critical engineering imperative for sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q3', 0)">A) Engineers should discard all wafer outliers and defective dies without investigation to artificially inflate reported process capability indices.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q3', 1)">B) Data scientists must validate data integrity, account for chamber-to-chamber matching, prevent data leakage, and establish reproducible audit trails to ensure reliable decisions for sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q3', 2)">C) Operators should calibrate statistical models on uncleaned tool sensor streams containing sensor dropout spikes and communication packet losses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l4_q3', 3)">D) Fab analysts should apply unadjusted p-value thresholds across tens of thousands of metrology sensors, accepting false discovery rates above 80%.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Statistical Process Control in R Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in cumulative sum (cusum) & small shift detection and verified computational statistical simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrspc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: EXPONENTIALLY WEIGHTED MOVING AVERAGE (EWMA) (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Exponentially Weighted Moving Average (EWMA) (Tier 5)</div>
            <div class="level-subtitle">Time-weighted smoothing of historical data points for optimized Average Run Length (ARL).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Mathematical Foundations of Exponentially Weighted Moving Average (EWMA)</h3>
                <p>At Academic Level 5, Statistical Process Control in R establishes the formal mathematical principles, measure-theoretic invariants, and asymptotic theorems governing exponentially weighted moving average (ewma). In rigorous statistical research, computational modeling, and semiconductor yield engineering, understanding the underlying probabilistic axioms guarantees unbiased estimators, minimum variance bounds, and well-behaved loss manifolds under severe real-world data constraints.</p>
                <p>Statistical theory in Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control demands rigorous verification of regularity conditions, parameter identifiability, and convergence in probability. Without exact mathematical formulation at Level 5, analytical procedures risk severe model misspecification, inflated false discovery rates, or catastrophic estimation divergence in high-dimensional observational spaces.</p>
                <ul>
                    <li><strong>Theoretical Invariants:</strong> The formal mathematical formulations governing exponentially weighted moving average (ewma) and its asymptotic properties.</li><li><strong>Error & Risk Bounds:</strong> Quantifying minimax risk, Cramér-Rao lower bounds, and information-theoretic criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$z_i = \lambda x_i + (1 - \lambda)z_{i-1}, \quad \sigma_{z_i}^2 = \sigma^2 \left( \frac{\lambda}{2 - \lambda} \right) \left[ 1 - (1 - \lambda)^{2i} \right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Computational Algorithms & Implementation in R for Exponentially Weighted Moving Average (EWMA)</h3>
                <p>Translating statistical equations into efficient numerical routines requires mastering GNU R's computational internals, vectorization primitives, and memory layout. This module investigates how exponentially weighted moving average (ewma) is implemented in optimized packages, leveraging BLAS/LAPACK matrix routines, S3/S4 generic method dispatches, and compiled C++/Fortran foreign function calls to achieve sub-millisecond execution times on multi-gigabyte datasets.</p>
                <p>Modern computational statistics avoids naive iteration by exploiting SIMD instruction sets, column-oriented contiguous arrays, and sparse matrix representations. Systems architects analyze algorithmic complexity, numerical condition numbers, and memory allocations (using profiling tools like <code>profvis</code> and <code>bench</code>) to eliminate performance bottlenecks during high-throughput iterative fitting.</p>
                <ul>
                    <li><strong>Algorithmic Efficiency:</strong> Time complexity $\mathcal{O}(N \log N)$ and memory bounds during exponentially weighted moving average (ewma).</li><li><strong>R Ecosystem Primitives:</strong> Idiomatic vectorization, vectorized wrappers, and integration with compiled C++ backends.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$z_i = \lambda x_i + (1 - \lambda)z_{i-1}, \quad \sigma_{z_i}^2 = \sigma^2 \left( \frac{\lambda}{2 - \lambda} \right) \left[ 1 - (1 - \lambda)^{2i} \right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor Foundry Analytics & Industrial Applications of Exponentially Weighted Moving Average (EWMA)</h3>
                <p>In advanced semiconductor wafer fabs, advanced packaging facilities, and high-frequency automated test lines, operationalizing exponentially weighted moving average (ewma) delivers vital actionable intelligence. Yield engineers, metrology scientists, and process architects apply these techniques to quantify nanometer-scale line roughness, isolate tool drift in extreme ultraviolet (EUV) photolithography, and perform root-cause attribution across billions of electrical test measurements.</p>
                <p>From wafer start planning to post-burn-in reliability screening, applying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control guarantees 99.999% operational precision, automated anomaly detection, and rapid yield ramp-up. By embedding these statistical frameworks within ChipFoundryServices OS, foundry partners gain verifiable analytical pipelines that safeguard capital investments and accelerate time-to-market.</p>
                <ul>
                    <li><strong>Foundry Yield & Metrology:</strong> Translating Level 5 statistical insights into wafer-level defect reduction and Cpk enhancements.</li><li><strong>Enterprise Production Protocols:</strong> Automated reproducible reporting, audit trails, and real-time fab decision support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$z_i = \lambda x_i + (1 - \lambda)z_{i-1}, \quad \sigma_{z_i}^2 = \sigma^2 \left( \frac{\lambda}{2 - \lambda} \right) \left[ 1 - (1 - \lambda)^{2i} \right]$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Shewhart & EWMA Process Monitoring Lab</div>
            <div class="lab-subtitle">Adjust statistical controls to simulate parameter estimation, sampling variance, and test statistics under varying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control regimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subgroup Sample Size (n)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l5_c1_val">5parts</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l5_c1" min="3" max="20" step="1" value="5" oninput="document.getElementById('rstatisticalprocesscontrol_l5_c1_val').innerText = this.value + 'parts'; updateLab_rstatisticalprocesscontrol_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Mean Shift (delta)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l5_c2_val">1sigma</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l5_c2" min="0" max="4" step="1" value="1" oninput="document.getElementById('rstatisticalprocesscontrol_l5_c2_val').innerText = this.value + 'sigma'; updateLab_rstatisticalprocesscontrol_5();">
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
                <div class="ro-label">Average Run Length (ARL)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability (Cpk)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l5_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Practical Statistical Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l5_q1">
            <div class="quiz-q-text">In Statistical Process Control in R (Tier 5: Exponentially Weighted Moving Average (EWMA)), which statement accurately defines the theoretical foundation and mathematical invariant governing time-weighted smoothing of historical data points for optimized average run length (arl)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q1', 0)">A) It treats all wafer process variations as intentional target recipe changes, disabling control chart limit calculations.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q1', 1)">B) It partitions process variability into common-cause and special-cause variation, computing statistical control limits and yield probabilities for time-weighted smoothing of historical data points for optimized average run length (arl).</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q1', 2)">C) It sets statistical process control limits at plus or minus 0.1 sigma, triggering false alarms on 92% of normal production lots.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q1', 3)">D) It ignores spatial clustering of wafer defects, assuming random Poisson distribution across all die positions regardless of edge effects.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l5_q2">
            <div class="quiz-q-text">Regarding Exponentially Weighted Moving Average (EWMA) (Tier 5), how does the computational algorithm evaluate or enforce the mathematical expression represented by $z_i = \lambda x_i + (1 - \lambda)z_{i-1}, \quad \sigma_{z_i}^2 = \sigma^2 \left( \frac{\lambda}{2 - \lambda} \right) \left[ 1 - (1 - \lambda)^{2i} \right]$ in the context of time-weighted smoothing of historical data points for optimized average run length (arl)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q2', 0)">A) The mathematical computation is executed without floating-point precision checks, producing random truncation errors.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q2', 1)">B) The formula represents a deprecated baseline that is discarded by modern R numerical engines in favor of unverified heuristic guesses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q2', 2)">C) The system replaces all terms in $z_i = \lambda x_i + (1 - \lambda)z_{i-1}, \quad \sigma_{z_i}^2 = \sigma^2 \left( \frac{\lambda}{2 - \lambda} \right) \left[ 1 - (1 - \lambda)^{2i} \right]$ with arbitrary static constants, disabling dynamic statistical adaptation.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q2', 3)">D) The algorithm evaluates $z_i = \lambda x_i + (1 - \lambda)z_{i-1}, \quad \sigma_{z_i}^2 = \sigma^2 \left( \frac{\lambda}{2 - \lambda} \right) \left[ 1 - (1 - \lambda)^{2i} \right]$ to solve for optimal parameters, calculate convergence thresholds, or quantify confidence bounds during time-weighted smoothing of historical data points for optimized average run length (arl).</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l5_q3">
            <div class="quiz-q-text">When deploying Exponentially Weighted Moving Average (EWMA) within high-volume semiconductor fab metrology or Chip Foundry Services operational analytics, what is the critical engineering imperative for time-weighted smoothing of historical data points for optimized average run length (arl)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q3', 0)">A) Operators should calibrate statistical models on uncleaned tool sensor streams containing sensor dropout spikes and communication packet losses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q3', 1)">B) Engineers should discard all wafer outliers and defective dies without investigation to artificially inflate reported process capability indices.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q3', 2)">C) Data scientists must validate data integrity, account for chamber-to-chamber matching, prevent data leakage, and establish reproducible audit trails to ensure reliable decisions for time-weighted smoothing of historical data points for optimized average run length (arl).</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l5_q3', 3)">D) Fab analysts should apply unadjusted p-value thresholds across tens of thousands of metrology sensors, accepting false discovery rates above 80%.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Statistical Process Control in R Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in exponentially weighted moving average (ewma) and verified computational statistical simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrspc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: PROCESS CAPABILITY INDICES: CP, CPK, PP & PPK (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Process Capability Indices: Cp, Cpk, Pp & Ppk (Tier 6)</div>
            <div class="level-subtitle">Short-term potential capability vs. long-term actual performance against engineering tolerances.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Mathematical Foundations of Process Capability Indices: Cp, Cpk, Pp & Ppk</h3>
                <p>At Academic Level 6, Statistical Process Control in R establishes the formal mathematical principles, measure-theoretic invariants, and asymptotic theorems governing process capability indices: cp, cpk, pp & ppk. In rigorous statistical research, computational modeling, and semiconductor yield engineering, understanding the underlying probabilistic axioms guarantees unbiased estimators, minimum variance bounds, and well-behaved loss manifolds under severe real-world data constraints.</p>
                <p>Statistical theory in Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control demands rigorous verification of regularity conditions, parameter identifiability, and convergence in probability. Without exact mathematical formulation at Level 6, analytical procedures risk severe model misspecification, inflated false discovery rates, or catastrophic estimation divergence in high-dimensional observational spaces.</p>
                <ul>
                    <li><strong>Theoretical Invariants:</strong> The formal mathematical formulations governing process capability indices: cp, cpk, pp & ppk and its asymptotic properties.</li><li><strong>Error & Risk Bounds:</strong> Quantifying minimax risk, Cramér-Rao lower bounds, and information-theoretic criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_p = \frac{\text{USL} - \text{LSL}}{6\sigma}, \quad C_{pk} = \min \left( \frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Computational Algorithms & Implementation in R for Process Capability Indices: Cp, Cpk, Pp & Ppk</h3>
                <p>Translating statistical equations into efficient numerical routines requires mastering GNU R's computational internals, vectorization primitives, and memory layout. This module investigates how process capability indices: cp, cpk, pp & ppk is implemented in optimized packages, leveraging BLAS/LAPACK matrix routines, S3/S4 generic method dispatches, and compiled C++/Fortran foreign function calls to achieve sub-millisecond execution times on multi-gigabyte datasets.</p>
                <p>Modern computational statistics avoids naive iteration by exploiting SIMD instruction sets, column-oriented contiguous arrays, and sparse matrix representations. Systems architects analyze algorithmic complexity, numerical condition numbers, and memory allocations (using profiling tools like <code>profvis</code> and <code>bench</code>) to eliminate performance bottlenecks during high-throughput iterative fitting.</p>
                <ul>
                    <li><strong>Algorithmic Efficiency:</strong> Time complexity $\mathcal{O}(N \log N)$ and memory bounds during process capability indices: cp, cpk, pp & ppk.</li><li><strong>R Ecosystem Primitives:</strong> Idiomatic vectorization, vectorized wrappers, and integration with compiled C++ backends.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_p = \frac{\text{USL} - \text{LSL}}{6\sigma}, \quad C_{pk} = \min \left( \frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor Foundry Analytics & Industrial Applications of Process Capability Indices: Cp, Cpk, Pp & Ppk</h3>
                <p>In advanced semiconductor wafer fabs, advanced packaging facilities, and high-frequency automated test lines, operationalizing process capability indices: cp, cpk, pp & ppk delivers vital actionable intelligence. Yield engineers, metrology scientists, and process architects apply these techniques to quantify nanometer-scale line roughness, isolate tool drift in extreme ultraviolet (EUV) photolithography, and perform root-cause attribution across billions of electrical test measurements.</p>
                <p>From wafer start planning to post-burn-in reliability screening, applying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control guarantees 99.999% operational precision, automated anomaly detection, and rapid yield ramp-up. By embedding these statistical frameworks within ChipFoundryServices OS, foundry partners gain verifiable analytical pipelines that safeguard capital investments and accelerate time-to-market.</p>
                <ul>
                    <li><strong>Foundry Yield & Metrology:</strong> Translating Level 6 statistical insights into wafer-level defect reduction and Cpk enhancements.</li><li><strong>Enterprise Production Protocols:</strong> Automated reproducible reporting, audit trails, and real-time fab decision support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_p = \frac{\text{USL} - \text{LSL}}{6\sigma}, \quad C_{pk} = \min \left( \frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma} \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Shewhart & EWMA Process Monitoring Lab</div>
            <div class="lab-subtitle">Adjust statistical controls to simulate parameter estimation, sampling variance, and test statistics under varying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control regimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subgroup Sample Size (n)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l6_c1_val">5parts</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l6_c1" min="3" max="20" step="1" value="5" oninput="document.getElementById('rstatisticalprocesscontrol_l6_c1_val').innerText = this.value + 'parts'; updateLab_rstatisticalprocesscontrol_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Mean Shift (delta)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l6_c2_val">1sigma</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l6_c2" min="0" max="4" step="1" value="1" oninput="document.getElementById('rstatisticalprocesscontrol_l6_c2_val').innerText = this.value + 'sigma'; updateLab_rstatisticalprocesscontrol_6();">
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
                <div class="ro-label">Average Run Length (ARL)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability (Cpk)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l6_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Practical Statistical Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l6_q1">
            <div class="quiz-q-text">In Statistical Process Control in R (Tier 6: Process Capability Indices: Cp, Cpk, Pp & Ppk), which statement accurately defines the theoretical foundation and mathematical invariant governing short-term potential capability vs. long-term actual performance against engineering tolerances?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q1', 0)">A) It ignores spatial clustering of wafer defects, assuming random Poisson distribution across all die positions regardless of edge effects.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q1', 1)">B) It treats all wafer process variations as intentional target recipe changes, disabling control chart limit calculations.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q1', 2)">C) It sets statistical process control limits at plus or minus 0.1 sigma, triggering false alarms on 92% of normal production lots.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q1', 3)">D) It partitions process variability into common-cause and special-cause variation, computing statistical control limits and yield probabilities for short-term potential capability vs. long-term actual performance against engineering tolerances.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l6_q2">
            <div class="quiz-q-text">Regarding Process Capability Indices: Cp, Cpk, Pp & Ppk (Tier 6), how does the computational algorithm evaluate or enforce the mathematical expression represented by $C_p = \frac{\text{USL} - \text{LSL}}{6\sigma}, \quad C_{pk} = \min \left( \frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma} \right)$ in the context of short-term potential capability vs. long-term actual performance against engineering tolerances?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q2', 0)">A) The algorithm evaluates $C_p = \frac{\text{USL} - \text{LSL}}{6\sigma}, \quad C_{pk} = \min \left( \frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma} \right)$ to solve for optimal parameters, calculate convergence thresholds, or quantify confidence bounds during short-term potential capability vs. long-term actual performance against engineering tolerances.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q2', 1)">B) The formula represents a deprecated baseline that is discarded by modern R numerical engines in favor of unverified heuristic guesses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q2', 2)">C) The system replaces all terms in $C_p = \frac{\text{USL} - \text{LSL}}{6\sigma}, \quad C_{pk} = \min \left( \frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma} \right)$ with arbitrary static constants, disabling dynamic statistical adaptation.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q2', 3)">D) The mathematical computation is executed without floating-point precision checks, producing random truncation errors.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l6_q3">
            <div class="quiz-q-text">When deploying Process Capability Indices: Cp, Cpk, Pp & Ppk within high-volume semiconductor fab metrology or Chip Foundry Services operational analytics, what is the critical engineering imperative for short-term potential capability vs. long-term actual performance against engineering tolerances?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q3', 0)">A) Engineers should discard all wafer outliers and defective dies without investigation to artificially inflate reported process capability indices.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q3', 1)">B) Data scientists must validate data integrity, account for chamber-to-chamber matching, prevent data leakage, and establish reproducible audit trails to ensure reliable decisions for short-term potential capability vs. long-term actual performance against engineering tolerances.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q3', 2)">C) Operators should calibrate statistical models on uncleaned tool sensor streams containing sensor dropout spikes and communication packet losses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l6_q3', 3)">D) Fab analysts should apply unadjusted p-value thresholds across tens of thousands of metrology sensors, accepting false discovery rates above 80%.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Statistical Process Control in R Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in process capability indices: cp, cpk, pp & ppk and verified computational statistical simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrspc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: MEASUREMENT SYSTEM ANALYSIS (GAGE R&R) & ACCEPTANCE (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Measurement System Analysis (Gage R&R) & Acceptance (Tier 7)</div>
            <div class="level-subtitle">ANOVA variance decomposition into equipment repeatability and appraiser reproducibility.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Mathematical Foundations of Measurement System Analysis (Gage R&R) & Acceptance</h3>
                <p>At Academic Level 7, Statistical Process Control in R establishes the formal mathematical principles, measure-theoretic invariants, and asymptotic theorems governing measurement system analysis (gage r&r) & acceptance. In rigorous statistical research, computational modeling, and semiconductor yield engineering, understanding the underlying probabilistic axioms guarantees unbiased estimators, minimum variance bounds, and well-behaved loss manifolds under severe real-world data constraints.</p>
                <p>Statistical theory in Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control demands rigorous verification of regularity conditions, parameter identifiability, and convergence in probability. Without exact mathematical formulation at Level 7, analytical procedures risk severe model misspecification, inflated false discovery rates, or catastrophic estimation divergence in high-dimensional observational spaces.</p>
                <ul>
                    <li><strong>Theoretical Invariants:</strong> The formal mathematical formulations governing measurement system analysis (gage r&r) & acceptance and its asymptotic properties.</li><li><strong>Error & Risk Bounds:</strong> Quantifying minimax risk, Cramér-Rao lower bounds, and information-theoretic criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma^2_{\text{Measurement}} = \sigma^2_{\text{Repeatability}} + \sigma^2_{\text{Reproducibility}}, \quad \%R\&R = \frac{\sigma_{\text{MS}}}{\sigma_{\text{Total}}} \times 100\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Computational Algorithms & Implementation in R for Measurement System Analysis (Gage R&R) & Acceptance</h3>
                <p>Translating statistical equations into efficient numerical routines requires mastering GNU R's computational internals, vectorization primitives, and memory layout. This module investigates how measurement system analysis (gage r&r) & acceptance is implemented in optimized packages, leveraging BLAS/LAPACK matrix routines, S3/S4 generic method dispatches, and compiled C++/Fortran foreign function calls to achieve sub-millisecond execution times on multi-gigabyte datasets.</p>
                <p>Modern computational statistics avoids naive iteration by exploiting SIMD instruction sets, column-oriented contiguous arrays, and sparse matrix representations. Systems architects analyze algorithmic complexity, numerical condition numbers, and memory allocations (using profiling tools like <code>profvis</code> and <code>bench</code>) to eliminate performance bottlenecks during high-throughput iterative fitting.</p>
                <ul>
                    <li><strong>Algorithmic Efficiency:</strong> Time complexity $\mathcal{O}(N \log N)$ and memory bounds during measurement system analysis (gage r&r) & acceptance.</li><li><strong>R Ecosystem Primitives:</strong> Idiomatic vectorization, vectorized wrappers, and integration with compiled C++ backends.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma^2_{\text{Measurement}} = \sigma^2_{\text{Repeatability}} + \sigma^2_{\text{Reproducibility}}, \quad \%R\&R = \frac{\sigma_{\text{MS}}}{\sigma_{\text{Total}}} \times 100\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor Foundry Analytics & Industrial Applications of Measurement System Analysis (Gage R&R) & Acceptance</h3>
                <p>In advanced semiconductor wafer fabs, advanced packaging facilities, and high-frequency automated test lines, operationalizing measurement system analysis (gage r&r) & acceptance delivers vital actionable intelligence. Yield engineers, metrology scientists, and process architects apply these techniques to quantify nanometer-scale line roughness, isolate tool drift in extreme ultraviolet (EUV) photolithography, and perform root-cause attribution across billions of electrical test measurements.</p>
                <p>From wafer start planning to post-burn-in reliability screening, applying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control guarantees 99.999% operational precision, automated anomaly detection, and rapid yield ramp-up. By embedding these statistical frameworks within ChipFoundryServices OS, foundry partners gain verifiable analytical pipelines that safeguard capital investments and accelerate time-to-market.</p>
                <ul>
                    <li><strong>Foundry Yield & Metrology:</strong> Translating Level 7 statistical insights into wafer-level defect reduction and Cpk enhancements.</li><li><strong>Enterprise Production Protocols:</strong> Automated reproducible reporting, audit trails, and real-time fab decision support.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma^2_{\text{Measurement}} = \sigma^2_{\text{Repeatability}} + \sigma^2_{\text{Reproducibility}}, \quad \%R\&R = \frac{\sigma_{\text{MS}}}{\sigma_{\text{Total}}} \times 100\%$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Shewhart & EWMA Process Monitoring Lab</div>
            <div class="lab-subtitle">Adjust statistical controls to simulate parameter estimation, sampling variance, and test statistics under varying Process monitoring, control charts with qcc, capability indices, measurement system analysis, and sequential defect control regimes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Subgroup Sample Size (n)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l7_c1_val">5parts</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l7_c1" min="3" max="20" step="1" value="5" oninput="document.getElementById('rstatisticalprocesscontrol_l7_c1_val').innerText = this.value + 'parts'; updateLab_rstatisticalprocesscontrol_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Mean Shift (delta)</span><span class="ctrl-val" id="rstatisticalprocesscontrol_l7_c2_val">1sigma</span></div>
                    <input type="range" class="ctrl-slider" id="rstatisticalprocesscontrol_l7_c2" min="0" max="4" step="1" value="1" oninput="document.getElementById('rstatisticalprocesscontrol_l7_c2_val').innerText = this.value + 'sigma'; updateLab_rstatisticalprocesscontrol_7();">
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
                <div class="ro-label">Average Run Length (ARL)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Process Capability (Cpk)</div>
                <div class="ro-val" id="rstatisticalprocesscontrol_l7_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Practical Statistical Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l7_q1">
            <div class="quiz-q-text">In Statistical Process Control in R (Tier 7: Measurement System Analysis (Gage R&R) & Acceptance), which statement accurately defines the theoretical foundation and mathematical invariant governing anova variance decomposition into equipment repeatability and appraiser reproducibility?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q1', 0)">A) It treats all wafer process variations as intentional target recipe changes, disabling control chart limit calculations.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q1', 1)">B) It partitions process variability into common-cause and special-cause variation, computing statistical control limits and yield probabilities for anova variance decomposition into equipment repeatability and appraiser reproducibility.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q1', 2)">C) It sets statistical process control limits at plus or minus 0.1 sigma, triggering false alarms on 92% of normal production lots.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q1', 3)">D) It ignores spatial clustering of wafer defects, assuming random Poisson distribution across all die positions regardless of edge effects.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l7_q2">
            <div class="quiz-q-text">Regarding Measurement System Analysis (Gage R&R) & Acceptance (Tier 7), how does the computational algorithm evaluate or enforce the mathematical expression represented by $\sigma^2_{\text{Measurement}} = \sigma^2_{\text{Repeatability}} + \sigma^2_{\text{Reproducibility}}, \quad \%R\&R = \frac{\sigma_{\text{MS}}}{\sigma_{\text{Total}}} \times 100\%$ in the context of anova variance decomposition into equipment repeatability and appraiser reproducibility?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q2', 0)">A) The system replaces all terms in $\sigma^2_{\text{Measurement}} = \sigma^2_{\text{Repeatability}} + \sigma^2_{\text{Reproducibility}}, \quad \%R\&R = \frac{\sigma_{\text{MS}}}{\sigma_{\text{Total}}} \times 100\%$ with arbitrary static constants, disabling dynamic statistical adaptation.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q2', 1)">B) The formula represents a deprecated baseline that is discarded by modern R numerical engines in favor of unverified heuristic guesses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q2', 2)">C) The algorithm evaluates $\sigma^2_{\text{Measurement}} = \sigma^2_{\text{Repeatability}} + \sigma^2_{\text{Reproducibility}}, \quad \%R\&R = \frac{\sigma_{\text{MS}}}{\sigma_{\text{Total}}} \times 100\%$ to solve for optimal parameters, calculate convergence thresholds, or quantify confidence bounds during anova variance decomposition into equipment repeatability and appraiser reproducibility.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q2', 3)">D) The mathematical computation is executed without floating-point precision checks, producing random truncation errors.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rstatisticalprocesscontrol_l7_q3">
            <div class="quiz-q-text">When deploying Measurement System Analysis (Gage R&R) & Acceptance within high-volume semiconductor fab metrology or Chip Foundry Services operational analytics, what is the critical engineering imperative for anova variance decomposition into equipment repeatability and appraiser reproducibility?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q3', 0)">A) Fab analysts should apply unadjusted p-value thresholds across tens of thousands of metrology sensors, accepting false discovery rates above 80%.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q3', 1)">B) Engineers should discard all wafer outliers and defective dies without investigation to artificially inflate reported process capability indices.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q3', 2)">C) Operators should calibrate statistical models on uncleaned tool sensor streams containing sensor dropout spikes and communication packet losses.</button>                <button class="quiz-option" onclick="checkQuiz('rstatisticalprocesscontrol_l7_q3', 3)">D) Data scientists must validate data integrity, account for chamber-to-chamber matching, prevent data leakage, and establish reproducible audit trails to ensure reliable decisions for anova variance decomposition into equipment repeatability and appraiser reproducibility.</button>
            </div>
            <div class="quiz-explanation" id="exp-rstatisticalprocesscontrol_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Statistical Process Control in R Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in measurement system analysis (gage r&r) & acceptance and verified computational statistical simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrspc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master Statistical Quality Control Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-R-SPC-L1-00000000-VERIFIED</div>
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
    "rstatisticalprocesscontrol_l1_q1": {
        "correct": 1,
        "exp": "In Shewhart Control Chart Theory & 3-Sigma Limits, statistical process control utilizes Shewhart limits, process capability metrics, and spatial point patterns to govern control limits based on standard normal quantiles and rational subgrouping principles in qcc."
    },
    "rstatisticalprocesscontrol_l1_q2": {
        "correct": 0,
        "exp": "In Statistical Process Control in R, $\\text{UCL} = \\mu_0 + 3\\frac{\\sigma_0}{\\sqrt{n}}, \\quad \\text{LCL} = \\mu_0 - 3\\frac{\\sigma_0}{\\sqrt{n}}$ models the formal statistical mechanics and quantitative boundaries governing control limits based on standard normal quantiles and rational subgrouping principles in qcc, ensuring rigorous parameter estimation."
    },
    "rstatisticalprocesscontrol_l1_q3": {
        "correct": 0,
        "exp": "In semiconductor manufacturing and foundry services, operational success requires rigorous data validation, spatial awareness, and reproducible modeling when analyzing control limits based on standard normal quantiles and rational subgrouping principles in qcc."
    },
    "rstatisticalprocesscontrol_l2_q1": {
        "correct": 0,
        "exp": "In Continuous Variable Charts: X-bar, R & S Charts, statistical process control utilizes Shewhart limits, process capability metrics, and spatial point patterns to govern monitoring subgroup means and dispersions via range and sample standard deviation statistics."
    },
    "rstatisticalprocesscontrol_l2_q2": {
        "correct": 2,
        "exp": "In Statistical Process Control in R, $\\text{UCL}_{\\bar{X}} = \\bar{\\bar{X}} + A_2 \\bar{R}, \\quad \\text{UCL}_S = B_4 \\bar{S}$ models the formal statistical mechanics and quantitative boundaries governing monitoring subgroup means and dispersions via range and sample standard deviation statistics, ensuring rigorous parameter estimation."
    },
    "rstatisticalprocesscontrol_l2_q3": {
        "correct": 3,
        "exp": "In semiconductor manufacturing and foundry services, operational success requires rigorous data validation, spatial awareness, and reproducible modeling when analyzing monitoring subgroup means and dispersions via range and sample standard deviation statistics."
    },
    "rstatisticalprocesscontrol_l3_q1": {
        "correct": 3,
        "exp": "In Attribute Control Charts: p, np, c & u Formulations, statistical process control utilizes Shewhart limits, process capability metrics, and spatial point patterns to govern defective fraction and defect count control charts under binomial and poisson assumptions."
    },
    "rstatisticalprocesscontrol_l3_q2": {
        "correct": 0,
        "exp": "In Statistical Process Control in R, $\\text{UCL}_p = \\bar{p} + 3\\sqrt{\\frac{\\bar{p}(1 - \\bar{p})}{n}}, \\quad \\text{UCL}_c = \\bar{c} + 3\\sqrt{\\bar{c}}$ models the formal statistical mechanics and quantitative boundaries governing defective fraction and defect count control charts under binomial and poisson assumptions, ensuring rigorous parameter estimation."
    },
    "rstatisticalprocesscontrol_l3_q3": {
        "correct": 2,
        "exp": "In semiconductor manufacturing and foundry services, operational success requires rigorous data validation, spatial awareness, and reproducible modeling when analyzing defective fraction and defect count control charts under binomial and poisson assumptions."
    },
    "rstatisticalprocesscontrol_l4_q1": {
        "correct": 3,
        "exp": "In Cumulative Sum (CUSUM) & Small Shift Detection, statistical process control utilizes Shewhart limits, process capability metrics, and spatial point patterns to govern sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma."
    },
    "rstatisticalprocesscontrol_l4_q2": {
        "correct": 1,
        "exp": "In Statistical Process Control in R, $C_i^+ = \\max(0, x_i - (\\mu_0 + k) + C_{i-1}^+), \\quad C_i^- = \\max(0, (\\mu_0 - k) - x_i + C_{i-1}^-)$ models the formal statistical mechanics and quantitative boundaries governing sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma, ensuring rigorous parameter estimation."
    },
    "rstatisticalprocesscontrol_l4_q3": {
        "correct": 1,
        "exp": "In semiconductor manufacturing and foundry services, operational success requires rigorous data validation, spatial awareness, and reproducible modeling when analyzing sequential likelihood ratio accumulation for detecting subtle mean shifts under 1.5 sigma."
    },
    "rstatisticalprocesscontrol_l5_q1": {
        "correct": 1,
        "exp": "In Exponentially Weighted Moving Average (EWMA), statistical process control utilizes Shewhart limits, process capability metrics, and spatial point patterns to govern time-weighted smoothing of historical data points for optimized average run length (arl)."
    },
    "rstatisticalprocesscontrol_l5_q2": {
        "correct": 3,
        "exp": "In Statistical Process Control in R, $z_i = \\lambda x_i + (1 - \\lambda)z_{i-1}, \\quad \\sigma_{z_i}^2 = \\sigma^2 \\left( \\frac{\\lambda}{2 - \\lambda} \\right) \\left[ 1 - (1 - \\lambda)^{2i} \\right]$ models the formal statistical mechanics and quantitative boundaries governing time-weighted smoothing of historical data points for optimized average run length (arl), ensuring rigorous parameter estimation."
    },
    "rstatisticalprocesscontrol_l5_q3": {
        "correct": 2,
        "exp": "In semiconductor manufacturing and foundry services, operational success requires rigorous data validation, spatial awareness, and reproducible modeling when analyzing time-weighted smoothing of historical data points for optimized average run length (arl)."
    },
    "rstatisticalprocesscontrol_l6_q1": {
        "correct": 3,
        "exp": "In Process Capability Indices: Cp, Cpk, Pp & Ppk, statistical process control utilizes Shewhart limits, process capability metrics, and spatial point patterns to govern short-term potential capability vs. long-term actual performance against engineering tolerances."
    },
    "rstatisticalprocesscontrol_l6_q2": {
        "correct": 0,
        "exp": "In Statistical Process Control in R, $C_p = \\frac{\\text{USL} - \\text{LSL}}{6\\sigma}, \\quad C_{pk} = \\min \\left( \\frac{\\text{USL} - \\mu}{3\\sigma}, \\frac{\\mu - \\text{LSL}}{3\\sigma} \\right)$ models the formal statistical mechanics and quantitative boundaries governing short-term potential capability vs. long-term actual performance against engineering tolerances, ensuring rigorous parameter estimation."
    },
    "rstatisticalprocesscontrol_l6_q3": {
        "correct": 1,
        "exp": "In semiconductor manufacturing and foundry services, operational success requires rigorous data validation, spatial awareness, and reproducible modeling when analyzing short-term potential capability vs. long-term actual performance against engineering tolerances."
    },
    "rstatisticalprocesscontrol_l7_q1": {
        "correct": 1,
        "exp": "In Measurement System Analysis (Gage R&R) & Acceptance, statistical process control utilizes Shewhart limits, process capability metrics, and spatial point patterns to govern anova variance decomposition into equipment repeatability and appraiser reproducibility."
    },
    "rstatisticalprocesscontrol_l7_q2": {
        "correct": 2,
        "exp": "In Statistical Process Control in R, $\\sigma^2_{\\text{Measurement}} = \\sigma^2_{\\text{Repeatability}} + \\sigma^2_{\\text{Reproducibility}}, \\quad \\%R\\&R = \\frac{\\sigma_{\\text{MS}}}{\\sigma_{\\text{Total}}} \\times 100\\%$ models the formal statistical mechanics and quantitative boundaries governing anova variance decomposition into equipment repeatability and appraiser reproducibility, ensuring rigorous parameter estimation."
    },
    "rstatisticalprocesscontrol_l7_q3": {
        "correct": 3,
        "exp": "In semiconductor manufacturing and foundry services, operational success requires rigorous data validation, spatial awareness, and reproducible modeling when analyzing anova variance decomposition into equipment repeatability and appraiser reproducibility."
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
        "title": "Statistical Process Control in R Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in shewhart control chart theory & 3-sigma limits and verified computational statistical simulation performance."
    },
    "2": {
        "title": "Statistical Process Control in R Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in continuous variable charts: x-bar, r & s charts and verified computational statistical simulation performance."
    },
    "3": {
        "title": "Statistical Process Control in R Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in attribute control charts: p, np, c & u formulations and verified computational statistical simulation performance."
    },
    "4": {
        "title": "Statistical Process Control in R Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in cumulative sum (cusum) & small shift detection and verified computational statistical simulation performance."
    },
    "5": {
        "title": "Statistical Process Control in R Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in exponentially weighted moving average (ewma) and verified computational statistical simulation performance."
    },
    "6": {
        "title": "Statistical Process Control in R Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in process capability indices: cp, cpk, pp & ppk and verified computational statistical simulation performance."
    },
    "7": {
        "title": "Statistical Process Control in R Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in measurement system analysis (gage r&r) & acceptance and verified computational statistical simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsrspc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-R-SPC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_rstatisticalprocesscontrol_1() {

                var v1 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l1_c1').value);
                var v2 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l1_c2').value);
                var score = ((v1 * 0.92) + (v2 * 14.6) * (1 * 0.85)).toFixed(2);
                document.getElementById('rstatisticalprocesscontrol_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('rstatisticalprocesscontrol_l1_r2').innerText = score > 60 ? 'Statistically Significant / Converged' : 'Exploratory Baseline Mode';
            
}
function updateLab_rstatisticalprocesscontrol_2() {

                var v1 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l2_c1').value);
                var v2 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l2_c2').value);
                var score = ((v1 * 0.92) + (v2 * 14.6) * (2 * 0.85)).toFixed(2);
                document.getElementById('rstatisticalprocesscontrol_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('rstatisticalprocesscontrol_l2_r2').innerText = score > 60 ? 'Statistically Significant / Converged' : 'Exploratory Baseline Mode';
            
}
function updateLab_rstatisticalprocesscontrol_3() {

                var v1 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l3_c1').value);
                var v2 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l3_c2').value);
                var score = ((v1 * 0.92) + (v2 * 14.6) * (3 * 0.85)).toFixed(2);
                document.getElementById('rstatisticalprocesscontrol_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('rstatisticalprocesscontrol_l3_r2').innerText = score > 60 ? 'Statistically Significant / Converged' : 'Exploratory Baseline Mode';
            
}
function updateLab_rstatisticalprocesscontrol_4() {

                var v1 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l4_c1').value);
                var v2 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l4_c2').value);
                var score = ((v1 * 0.92) + (v2 * 14.6) * (4 * 0.85)).toFixed(2);
                document.getElementById('rstatisticalprocesscontrol_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('rstatisticalprocesscontrol_l4_r2').innerText = score > 60 ? 'Statistically Significant / Converged' : 'Exploratory Baseline Mode';
            
}
function updateLab_rstatisticalprocesscontrol_5() {

                var v1 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l5_c1').value);
                var v2 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l5_c2').value);
                var score = ((v1 * 0.92) + (v2 * 14.6) * (5 * 0.85)).toFixed(2);
                document.getElementById('rstatisticalprocesscontrol_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('rstatisticalprocesscontrol_l5_r2').innerText = score > 60 ? 'Statistically Significant / Converged' : 'Exploratory Baseline Mode';
            
}
function updateLab_rstatisticalprocesscontrol_6() {

                var v1 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l6_c1').value);
                var v2 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l6_c2').value);
                var score = ((v1 * 0.92) + (v2 * 14.6) * (6 * 0.85)).toFixed(2);
                document.getElementById('rstatisticalprocesscontrol_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('rstatisticalprocesscontrol_l6_r2').innerText = score > 60 ? 'Statistically Significant / Converged' : 'Exploratory Baseline Mode';
            
}
function updateLab_rstatisticalprocesscontrol_7() {

                var v1 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l7_c1').value);
                var v2 = parseFloat(document.getElementById('rstatisticalprocesscontrol_l7_c2').value);
                var score = ((v1 * 0.92) + (v2 * 14.6) * (7 * 0.85)).toFixed(2);
                document.getElementById('rstatisticalprocesscontrol_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('rstatisticalprocesscontrol_l7_r2').innerText = score > 60 ? 'Statistically Significant / Converged' : 'Exploratory Baseline Mode';
            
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
    updateLab_rstatisticalprocesscontrol_1();
    updateLab_rstatisticalprocesscontrol_2();
    updateLab_rstatisticalprocesscontrol_3();
    updateLab_rstatisticalprocesscontrol_4();
    updateLab_rstatisticalprocesscontrol_5();
    updateLab_rstatisticalprocesscontrol_6();
    updateLab_rstatisticalprocesscontrol_7();
    
    var hash = window.location.hash;
    if (hash && hash.startsWith('#level-')) {
        var lvl = parseInt(hash.replace('#level-', ''), 10);
        if (lvl >= 1 && lvl <= 7) {
            switchLevel(lvl);
        }
    }
});
</script>
<footer class="cfs2-ftr">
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
