<?php
// CFS One-Sided and Infinite Limits
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>One-Sided and Infinite Limits | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS One-Sided and Infinite Limits: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. One-sided limits approach from only one direction. Infinite limits describe unbounded vertical behavior, and limits at infinity describe long-term horizontal asymptotic behavior.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusonesidedinfinitelimits.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="One-Sided and Infinite Limits | CFS Masterclasses">
    <meta property="og:description" content="One-sided limits approach from only one direction. Infinite limits describe unbounded vertical behavior, and limits at infinity describe long-term horizontal asymptotic behavior.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusonesidedinfinitelimits.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusonesidedinfinitelimits.php" style="color: #76b900; font-weight: 700;">One-Sided and Infinite Limits <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Directional Bounds & Asymptotes
    </div>
    <h1>One-Sided and Infinite Limits</h1>
    <p>One-sided limits approach from only one direction. Infinite limits describe unbounded vertical behavior, and limits at infinity describe long-term horizontal asymptotic behavior.</p>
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

<!-- LEVEL 1: LEFT-HAND AND RIGHT-HAND DIRECTIONAL LIMITS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Left-Hand and Right-Hand Directional Limits (Tier 1)</div>
            <div class="level-subtitle">Unilateral limits defining directional continuity and jump magnitudes across interfaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Left-Hand and Right-Hand Directional Limits</h3>
                <p>A left-hand limit examines a function's behavior as the input approaches a point exclusively from values smaller than that point, while a right-hand limit examines the same approach exclusively from values larger, with the two-sided limit existing only when both one-sided limits agree.</p>
                <p>This distinction matters specifically for functions with a genuine jump or a piecewise definition changing at the point of interest, since such functions can have perfectly well-defined one-sided limits that simply disagree with each other, making the overall two-sided limit fail to exist despite both sides individually behaving well.</p>
                <ul>
                    <li>Exclusive-Direction Approach: Examining a function's behavior approaching exclusively from smaller or larger values.</li><li>Two-Sided Agreement Requirement: Requiring both one-sided limits to agree for the two-sided limit to exist.</li><li>Jump/Piecewise Function Relevance: Mattering specifically for functions with a genuine jump or piecewise definition change.</li><li>Individually-Well-Behaved Disagreement: Allowing well-defined one-sided limits that simply disagree, failing the two-sided limit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{x\to c^-} f(x) \text{ and } \lim_{x\to c^+} f(x); \text{ two-sided limit exists} \iff \text{both agree}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Left-Hand and Right-Hand Directional Limits</h3>
                <p>Quantitatively computing a one-sided limit means evaluating the function's behavior using only input values approaching from the specified side, often requiring the piecewise definition's correct branch to be identified before any computation can proceed.</p>
                <p>Determining whether a two-sided limit exists means computing both one-sided limits independently and comparing them directly, concluding the two-sided limit exists and equals their common value only when both sides genuinely agree.</p>
                <ul>
                    <li>Specified-Side Evaluation: Evaluating the function's behavior using only input values approaching from the specified side.</li><li>Correct Branch Identification: Requiring the piecewise definition's correct branch be identified before computation.</li><li>Independent Computation and Comparison: Computing both one-sided limits independently and comparing them directly.</li><li>Agreement-Dependent Existence: Concluding existence and the common value only when both sides genuinely agree.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x) = \begin{cases} x+1 & x<0 \\ x^2 & x\ge 0 \end{cases}: \ \lim_{x\to 0^-}f=1, \ \lim_{x\to 0^+}f=0 \implies \text{DNE$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Left-Hand and Right-Hand Directional Limits</h3>
                <p>Semiconductor device current-voltage models with distinct piecewise conduction regimes, such as separate formulas below and above a threshold voltage, require checking one-sided limits at the threshold boundary to confirm the overall model behaves continuously rather than exhibiting an unphysical current jump.</p>
                <p>This one-sided limit check matters practically because a device model with mismatched one-sided limits at its regime boundary would predict a physically impossible instantaneous current jump at that exact voltage, a modeling artifact rather than genuine device physics.</p>
                <ul>
                    <li>Piecewise Conduction Regime Checking: Checking one-sided limits at the threshold boundary for distinct conduction regimes.</li><li>Continuity Confirmation Goal: Confirming the overall model behaves continuously rather than exhibiting an unphysical jump.</li><li>Mismatched-Limit Consequence: Predicting a physically impossible instantaneous current jump from mismatched one-sided limits.</li><li>Modeling Artifact Recognition: Recognizing such a jump as a modeling artifact, not genuine device physics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{V\to V_{th}^-} I_D(V) = \lim_{V\to V_{th}^+} I_D(V) \text{ required for physically continuous device model$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Asymptotic Limits & Boundary Explorer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Approach Coordinate x</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l1_c1_val">0.05</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l1_c1" min="-5.0" max="5.0" step="0.05" value="0.05" oninput="document.getElementById('calculusonesidedinfinitelimits_l1_c1_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Exponent k</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l1_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l1_c2" min="1" max="5" step="1" value="1" oninput="document.getElementById('calculusonesidedinfinitelimits_l1_c2_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_1();">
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
                <div class="ro-label">Limit Value L</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Class</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l1_q1">
            <div class="quiz-q-text">In One-Sided and Infinite Limits (Tier 1: Left-Hand and Right-Hand Directional Limits), which foundational theorem, limit property, or analytical invariant fundamentally governs unilateral limits defining directional continuity and jump magnitudes across interfaces?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q1', 0)">A) Assuming Left-Hand and Right-Hand Directional Limits (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q1', 1)">B) Left-Hand and Right-Hand Directional Limits (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q1', 2)">C) Treating Left-Hand and Right-Hand Directional Limits (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Left-Hand and Right-Hand Directional Limits (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l1_q2">
            <div class="quiz-q-text">In mathematical formulations of Left-Hand and Right-Hand Directional Limits at Level 1, which governing equation correctly expresses the analytical mechanics of unilateral limits defining directional continuity and jump magnitudes across interfaces?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l1_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Left-Hand and Right-Hand Directional Limits (Level 1) operationalized across directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q3', 2)">C) Deferring worst-case validation to a future hardware revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l1_q3', 3)">D) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: One-Sided and Infinite Limits Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in left-hand and right-hand directional limits and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalconesi1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: INFINITE LIMITS AND VERTICAL ASYMPTOTES (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Infinite Limits and Vertical Asymptotes (Tier 2)</div>
            <div class="level-subtitle">Unbounded divergence towards positive or negative infinity near pole singularities.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Infinite Limits and Vertical Asymptotes</h3>
                <p>An infinite limit occurs when a function's output grows without bound, either toward positive or negative infinity, as the input approaches a specific point, a behavior that indicates a vertical asymptote exists at that specific input value.</p>
                <p>A vertical asymptote is the vertical line the function's graph approaches but never actually crosses, typically occurring where a rational function's denominator approaches zero while the numerator remains nonzero at that same point.</p>
                <ul>
                    <li>Unbounded Growth Toward a Point: Growing without bound toward positive or negative infinity as the input approaches a specific point.</li><li>Vertical Asymptote Indication: Indicating a vertical asymptote exists at that specific input value.</li><li>Approached-Never-Crossed Line: Describing the vertical asymptote as a line the graph approaches but never actually crosses.</li><li>Rational Function Origin: Typically occurring where a rational function's denominator approaches zero with nonzero numerator.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{x\to c^+} f(x) = \pm\infty \implies \text{vertical asymptote at } x=c$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Infinite Limits and Vertical Asymptotes</h3>
                <p>Quantitatively identifying a vertical asymptote means finding where the denominator of a rational function equals zero while confirming the numerator remains nonzero at that same point, then determining the sign of the resulting infinite limit from each side separately.</p>
                <p>Determining whether the function approaches positive or negative infinity from each side requires examining the sign of both the numerator and denominator near the point of interest, since this sign combination determines the overall sign of the resulting infinite limit.</p>
                <ul>
                    <li>Zero-Denominator Nonzero-Numerator Identification: Finding where the denominator equals zero with a nonzero numerator at that point.</li><li>Per-Side Sign Determination: Determining the sign of the resulting infinite limit from each side separately.</li><li>Numerator-Denominator Sign Examination: Examining the sign of both numerator and denominator near the point of interest.</li><li>Sign-Combination-Determined Result: Determining the overall infinite limit sign from this numerator-denominator sign combination.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x)=\frac{1}{x-2}: \ \lim_{x\to 2^-}f=-\infty, \ \lim_{x\to 2^+}f=+\infty \text{ (vertical asymptote at } x=2\text{)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Infinite Limits and Vertical Asymptotes</h3>
                <p>Semiconductor device models occasionally exhibit a mathematical vertical asymptote at a specific voltage where a denominator term in the model's formula vanishes, a mathematical artifact that must be distinguished from genuine physical device breakdown behavior occurring at a different voltage.</p>
                <p>Recognizing this distinction correctly matters because a naive TCAD solver encountering this mathematical asymptote without special handling could report a spurious divergent current prediction at a voltage where the real device actually behaves perfectly normally.</p>
                <ul>
                    <li>Mathematical Vertical Asymptote in Models: Exhibiting a vertical asymptote where a denominator term in the model's formula vanishes.</li><li>Distinguishing Artifact From Physical Behavior: Distinguishing this mathematical artifact from genuine physical breakdown behavior.</li><li>Solver Handling Importance: Mattering because a naive solver without special handling could report a spurious divergence.</li><li>Normal-Behavior Misrepresentation Risk: Risking misrepresenting a voltage where the real device behaves perfectly normally.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_D(V) = \frac{N(V)}{D(V)}: D(V_0)=0, N(V_0)\ne 0 \implies \text{mathematical asymptote, not genuine device breakdown$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Asymptotic Limits & Boundary Explorer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Approach Coordinate x</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l2_c1_val">0.05</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l2_c1" min="-5.0" max="5.0" step="0.05" value="0.05" oninput="document.getElementById('calculusonesidedinfinitelimits_l2_c1_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Exponent k</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l2_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l2_c2" min="1" max="5" step="1" value="1" oninput="document.getElementById('calculusonesidedinfinitelimits_l2_c2_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_2();">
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
                <div class="ro-label">Limit Value L</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Class</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l2_q1">
            <div class="quiz-q-text">In One-Sided and Infinite Limits (Tier 2: Infinite Limits and Vertical Asymptotes), which foundational theorem, limit property, or analytical invariant fundamentally governs unbounded divergence towards positive or negative infinity near pole singularities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q1', 0)">A) Deferring Infinite Limits and Vertical Asymptotes (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q1', 1)">B) Assuming Infinite Limits and Vertical Asymptotes (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q1', 2)">C) Skipping cross-functional review of Infinite Limits and Vertical Asymptotes (Tier 2) since one engineer is already confident in the result.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q1', 3)">D) Getting Infinite Limits and Vertical Asymptotes (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l2_q2">
            <div class="quiz-q-text">In mathematical formulations of Infinite Limits and Vertical Asymptotes at Level 2, which governing equation correctly expresses the analytical mechanics of unbounded divergence towards positive or negative infinity near pole singularities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q2', 1)">B) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l2_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Infinite Limits and Vertical Asymptotes (Level 2) operationalized across directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q3', 1)">B) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: One-Sided and Infinite Limits Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in infinite limits and vertical asymptotes and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalconesi2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: LIMITS AT INFINITY AND HORIZONTAL ASYMPTOTES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Limits at Infinity and Horizontal Asymptotes (Tier 3)</div>
            <div class="level-subtitle">End-behavior of functions as input grows without bound towards positive or negative infinity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Limits at Infinity and Horizontal Asymptotes</h3>
                <p>A limit at infinity examines a function's behavior as the input itself grows without bound, either toward positive or negative infinity, a different question from an infinite limit, which examines the output growing without bound as input approaches a finite point.</p>
                <p>A horizontal asymptote is the horizontal line a function's output approaches as the input grows without bound in either direction, revealing the function's long-term, large-scale behavior rather than its local behavior near any specific finite point.</p>
                <ul>
                    <li>Unbounded-Input Behavior Examination: Examining a function's behavior as the input itself grows without bound.</li><li>Distinct From Infinite Limit: Representing a different question from an infinite limit, which examines unbounded output at a finite point.</li><li>Horizontal Asymptote Revelation: Revealing a horizontal line the output approaches as the input grows without bound.</li><li>Long-Term Large-Scale Behavior: Revealing long-term, large-scale behavior rather than local behavior near a finite point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{x\to\infty} f(x) = L \implies \text{horizontal asymptote } y=L$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Limits at Infinity and Horizontal Asymptotes</h3>
                <p>Quantitatively computing a limit at infinity for a rational function means dividing both the numerator and denominator by the highest power of x appearing in the denominator, letting every resulting term with x in the denominator vanish as x grows without bound.</p>
                <p>This division technique reveals the horizontal asymptote's exact value directly from the ratio of the leading coefficients whenever numerator and denominator share the same degree, a pattern worth recognizing immediately once the rational function's structure is identified.</p>
                <ul>
                    <li>Highest-Power Division Technique: Dividing both numerator and denominator by the highest power of x in the denominator.</li><li>Vanishing-Term Simplification: Letting every resulting term with x in the denominator vanish as x grows without bound.</li><li>Leading-Coefficient-Ratio Revelation: Revealing the horizontal asymptote directly from the ratio of leading coefficients.</li><li>Same-Degree Pattern Recognition: Applying specifically when numerator and denominator share the same degree.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{x\to\infty} \frac{3x^2+1}{2x^2-5} = \lim_{x\to\infty} \frac{3+1/x^2}{2-5/x^2} = \frac{3}{2}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Limits at Infinity and Horizontal Asymptotes</h3>
                <p>Semiconductor device saturation current models exhibit a horizontal asymptote as gate voltage grows large, representing the physical reality that current eventually saturates to a maximum value rather than continuing to grow indefinitely as voltage increases without bound.</p>
                <p>Identifying this saturation asymptote's exact value from the device model's mathematical formula lets engineers predict the device's maximum achievable current directly from the model structure, without needing to simulate the device at an impractically large, unrealistic voltage value.</p>
                <ul>
                    <li>Gate-Voltage Saturation Asymptote: Exhibiting a horizontal asymptote as gate voltage grows large in saturation current models.</li><li>Physical Saturation Reality: Representing the physical reality that current saturates rather than growing indefinitely.</li><li>Direct Maximum Current Prediction: Predicting maximum achievable current directly from the model's mathematical formula.</li><li>Avoided Impractical Simulation: Avoiding the need to simulate at an impractically large, unrealistic voltage value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{V_{GS}\to\infty} I_D(V_{GS}) = I_{D,\text{sat}} \text{ (saturation current, horizontal asymptote)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Asymptotic Limits & Boundary Explorer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Approach Coordinate x</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l3_c1_val">0.05</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l3_c1" min="-5.0" max="5.0" step="0.05" value="0.05" oninput="document.getElementById('calculusonesidedinfinitelimits_l3_c1_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Exponent k</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l3_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l3_c2" min="1" max="5" step="1" value="1" oninput="document.getElementById('calculusonesidedinfinitelimits_l3_c2_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_3();">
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
                <div class="ro-label">Limit Value L</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Class</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l3_q1">
            <div class="quiz-q-text">In One-Sided and Infinite Limits (Tier 3: Limits at Infinity and Horizontal Asymptotes), which foundational theorem, limit property, or analytical invariant fundamentally governs end-behavior of functions as input grows without bound towards positive or negative infinity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q1', 0)">A) Qualifying Limits at Infinity and Horizontal Asymptotes (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q1', 1)">B) Limits at Infinity and Horizontal Asymptotes (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q1', 2)">C) Treating a marginal pass on Limits at Infinity and Horizontal Asymptotes (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q1', 3)">D) Assuming Limits at Infinity and Horizontal Asymptotes (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l3_q2">
            <div class="quiz-q-text">In mathematical formulations of Limits at Infinity and Horizontal Asymptotes at Level 3, which governing equation correctly expresses the analytical mechanics of end-behavior of functions as input grows without bound towards positive or negative infinity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q2', 1)">B) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l3_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Limits at Infinity and Horizontal Asymptotes (Level 3) operationalized across directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q3', 1)">B) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: One-Sided and Infinite Limits Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in limits at infinity and horizontal asymptotes and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalconesi3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: OBLIQUE (SLANT) AND CURVILINEAR ASYMPTOTES (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Oblique (Slant) and Curvilinear Asymptotes (Tier 4)</div>
            <div class="level-subtitle">Polynomial division revealing linear slant asymptotes and higher-order asymptotic envelopes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Oblique (Slant) and Curvilinear Asymptotes</h3>
                <p>An oblique or slant asymptote occurs when a rational function's numerator degree exceeds its denominator degree by exactly one, producing a linear function that the original function approaches as x grows without bound, rather than the constant horizontal asymptote a lower numerator degree would produce.</p>
                <p>A curvilinear asymptote generalizes this concept further, describing cases where the function approaches some other non-constant, non-linear curve as its guiding asymptotic behavior, a broader category covering function behavior oblique asymptotes alone cannot capture.</p>
                <ul>
                    <li>Degree-Exceeds-By-One Condition: Occurring when numerator degree exceeds denominator degree by exactly one.</li><li>Linear Approached Function: Producing a linear function the original function approaches as x grows without bound.</li><li>Distinct From Horizontal Asymptote: Differing from the constant horizontal asymptote a lower numerator degree would produce.</li><li>Curvilinear Generalization: Generalizing further to describe approach toward other non-constant, non-linear curves.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x) = \frac{x^2+1}{x} = x + \frac{1}{x} \to x \text{ as } x\to\infty \text{ (oblique asymptote } y=x\text{)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Oblique (Slant) and Curvilinear Asymptotes</h3>
                <p>Quantitatively finding an oblique asymptote means performing polynomial long division on the rational function, discarding the resulting remainder term, which vanishes as x grows without bound, and keeping only the quotient as the asymptote's equation.</p>
                <p>Finding a curvilinear asymptote follows the same polynomial division logic but with a non-linear quotient, since the division's quotient term, whatever its own degree, is exactly what the original function asymptotically approaches as the remainder term fades away.</p>
                <ul>
                    <li>Polynomial Long Division Procedure: Performing polynomial long division on the rational function to find the oblique asymptote.</li><li>Vanishing Remainder Discard: Discarding the remainder term, which vanishes as x grows without bound.</li><li>Quotient as Asymptote Equation: Keeping only the quotient as the asymptote's equation.</li><li>Non-Linear Quotient Generalization: Following the same logic with a non-linear quotient for curvilinear asymptotes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x) = \frac{x^3+1}{x} = x^2 + \frac{1}{x} \to x^2 \text{ as } x\to\infty \text{ (curvilinear asymptote } y=x^2\text{)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Oblique (Slant) and Curvilinear Asymptotes</h3>
                <p>Semiconductor thermal runaway models occasionally exhibit an oblique or curvilinear asymptote describing how device temperature trends toward a specific growing trajectory under sustained fault conditions, information distinct from the simple saturation behavior a horizontal asymptote would represent.</p>
                <p>Identifying this asymptotic trajectory directly from the thermal model's governing equation lets engineers predict long-term fault behavior analytically, informing protective circuit design without requiring an impractically long simulation run to observe the trend directly.</p>
                <ul>
                    <li>Growing-Trajectory Thermal Behavior: Describing device temperature trending toward a specific growing trajectory under fault conditions.</li><li>Distinct From Simple Saturation: Representing information distinct from the simple saturation behavior a horizontal asymptote would show.</li><li>Direct Analytical Identification: Identifying this trajectory directly from the thermal model's governing equation.</li><li>Protective Design Informing: Informing protective circuit design without requiring an impractically long simulation run.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T(t) \to a\cdot t + b \text{ (oblique asymptote describing thermal runaway trajectory under sustained fault)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Asymptotic Limits & Boundary Explorer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Approach Coordinate x</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l4_c1_val">0.05</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l4_c1" min="-5.0" max="5.0" step="0.05" value="0.05" oninput="document.getElementById('calculusonesidedinfinitelimits_l4_c1_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Exponent k</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l4_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l4_c2" min="1" max="5" step="1" value="1" oninput="document.getElementById('calculusonesidedinfinitelimits_l4_c2_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_4();">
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
                <div class="ro-label">Limit Value L</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Class</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l4_q1">
            <div class="quiz-q-text">In One-Sided and Infinite Limits (Tier 4: Oblique (Slant) and Curvilinear Asymptotes), which foundational theorem, limit property, or analytical invariant fundamentally governs polynomial division revealing linear slant asymptotes and higher-order asymptotic envelopes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q1', 0)">A) Setting design margin for Oblique (Slant) and Curvilinear Asymptotes (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q1', 1)">B) Assuming the physical limit governing Oblique (Slant) and Curvilinear Asymptotes (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q1', 2)">C) Treating Oblique (Slant) and Curvilinear Asymptotes (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q1', 3)">D) The core engineering purpose of Oblique (Slant) and Curvilinear Asymptotes (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l4_q2">
            <div class="quiz-q-text">In mathematical formulations of Oblique (Slant) and Curvilinear Asymptotes at Level 4, which governing equation correctly expresses the analytical mechanics of polynomial division revealing linear slant asymptotes and higher-order asymptotic envelopes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q2', 0)">A) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q2', 1)">B) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l4_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Oblique (Slant) and Curvilinear Asymptotes (Level 4) operationalized across directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q3', 1)">B) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: One-Sided and Infinite Limits Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in oblique (slant) and curvilinear asymptotes and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalconesi4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: DOMINANCE, ASYMPTOTIC EQUIVALENCE AND LITTLE-O (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Dominance, Asymptotic Equivalence and Little-o (Tier 5)</div>
            <div class="level-subtitle">Order of growth notation comparing rates of divergence and convergence.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Dominance, Asymptotic Equivalence and Little-o</h3>
                <p>Dominance between two functions describes which function grows faster as the input grows without bound, with asymptotic equivalence describing the stronger condition that the ratio of two functions approaches exactly one, meaning the two functions become proportionally indistinguishable for large input values.</p>
                <p>Little-o notation describes an even weaker relationship, indicating one function becomes vanishingly small compared to another as the input grows, a precise way of saying one term is asymptotically negligible without requiring the exact proportional equivalence little-o's stronger relatives demand.</p>
                <ul>
                    <li>Faster-Growth Comparison: Describing which function grows faster as the input grows without bound via dominance.</li><li>Ratio-Approaches-One Equivalence: Describing asymptotic equivalence as the ratio of two functions approaching exactly one.</li><li>Proportionally Indistinguishable Functions: Becoming proportionally indistinguishable for large input values under asymptotic equivalence.</li><li>Vanishingly-Small Little-o Relationship: Indicating one function becomes vanishingly small compared to another via little-o notation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x) \sim g(x) \iff \lim_{x\to\infty} \frac{f(x)}{g(x)} = 1; \quad f(x) = o(g(x)) \iff \lim_{x\to\infty} \frac{f(x)}{g(x)} = 0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Dominance, Asymptotic Equivalence and Little-o</h3>
                <p>Quantitatively establishing asymptotic equivalence between two functions means computing the limit of their ratio as the input grows without bound and confirming this limit equals exactly one, a direct calculation once both functions' own growth behavior at infinity is understood.</p>
                <p>Quantitatively establishing a little-o relationship means computing the same ratio limit but confirming it equals zero instead, a weaker condition that holds for many more function pairs than the strict asymptotic equivalence condition requires.</p>
                <ul>
                    <li>Ratio-Limit Computation for Equivalence: Computing the limit of the ratio and confirming it equals exactly one for equivalence.</li><li>Direct Growth-Behavior Calculation: Requiring a direct calculation once both functions' growth behavior at infinity is understood.</li><li>Zero-Limit Little-o Establishment: Computing the same ratio limit but confirming it equals zero for the little-o relationship.</li><li>Weaker, More-Applicable Condition: Holding for many more function pairs than the strict asymptotic equivalence condition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x^2+x \sim x^2 \text{ as } x\to\infty \text{ (ratio} \to 1\text{)}; \quad x = o(x^2) \text{ (ratio} \to 0\text{)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Dominance, Asymptotic Equivalence and Little-o</h3>
                <p>Semiconductor algorithm complexity analysis for TCAD solvers uses dominance and little-o reasoning directly to classify how a solver's computational cost scales as device mesh size grows, identifying which cost terms dominate and which become negligible at large mesh sizes.</p>
                <p>This asymptotic classification matters practically for selecting between competing solver algorithms, since an algorithm whose dominant cost term scales favorably at large mesh sizes will eventually outperform an alternative algorithm even if that alternative performs better at small, impractical mesh sizes.</p>
                <ul>
                    <li>Solver Cost Scaling Classification: Classifying how a solver's computational cost scales as device mesh size grows.</li><li>Dominant-Negligible Term Identification: Identifying which cost terms dominate and which become negligible at large mesh sizes.</li><li>Algorithm Selection Relevance: Mattering practically for selecting between competing solver algorithms.</li><li>Favorable-Scaling Eventual Advantage: Eventually outperforming alternatives through favorable dominant-term scaling at large mesh sizes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{solver}}(n) \sim n^3 \text{ (dominant term determines eventual advantage over alternative algorithms)}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Asymptotic Limits & Boundary Explorer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Approach Coordinate x</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l5_c1_val">0.05</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l5_c1" min="-5.0" max="5.0" step="0.05" value="0.05" oninput="document.getElementById('calculusonesidedinfinitelimits_l5_c1_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Exponent k</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l5_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l5_c2" min="1" max="5" step="1" value="1" oninput="document.getElementById('calculusonesidedinfinitelimits_l5_c2_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_5();">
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
                <div class="ro-label">Limit Value L</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Class</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l5_q1">
            <div class="quiz-q-text">In One-Sided and Infinite Limits (Tier 5: Dominance, Asymptotic Equivalence and Little-o), which foundational theorem, limit property, or analytical invariant fundamentally governs order of growth notation comparing rates of divergence and convergence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q1', 0)">A) Characterizing Dominance, Asymptotic Equivalence and Little-o (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q1', 1)">B) Dominance, Asymptotic Equivalence and Little-o (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q1', 2)">C) Assuming Dominance, Asymptotic Equivalence and Little-o (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q1', 3)">D) Validating Dominance, Asymptotic Equivalence and Little-o (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l5_q2">
            <div class="quiz-q-text">In mathematical formulations of Dominance, Asymptotic Equivalence and Little-o at Level 5, which governing equation correctly expresses the analytical mechanics of order of growth notation comparing rates of divergence and convergence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q2', 1)">B) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l5_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Dominance, Asymptotic Equivalence and Little-o (Level 5) operationalized across directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: One-Sided and Infinite Limits Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in dominance, asymptotic equivalence and little-o and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalconesi5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DIRECTIONAL FIELD SINGULARITIES IN DIFFERENTIAL EQUATIONS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Directional Field Singularities in Differential Equations (Tier 6)</div>
            <div class="level-subtitle">Boundary layer asymptotics, singular perturbations, and inner/outer asymptotic matching.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Directional Field Singularities in Differential Equations</h3>
                <p>Directional field singularities in differential equations occur at points where the equation's slope field becomes undefined or infinite, points that require exactly the one-sided and infinite limit analysis covered throughout this course to characterize correctly.</p>
                <p>Characterizing the behavior of solution curves near such a singularity often requires examining the limit from each side separately, since solution trajectories can approach a singular point differently depending on which direction they approach from, exactly as a one-sided limit distinguishes approach direction.</p>
                <ul>
                    <li>Undefined/Infinite Slope Field Points: Occurring at points where the equation's slope field becomes undefined or infinite.</li><li>Course-Wide Technique Requirement: Requiring exactly the one-sided and infinite limit analysis covered throughout this course.</li><li>Direction-Dependent Trajectory Behavior: Approaching differently depending on the direction, requiring separate side examination.</li><li>Parallel to One-Sided Limit Distinction: Distinguishing approach direction exactly as a one-sided limit distinguishes direction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dy}{dx} = \frac{N(x,y)}{D(x,y)}, \ D=0 \text{ at singularity: one-sided analysis characterizes trajectory behavior$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Directional Field Singularities in Differential Equations</h3>
                <p>Quantitatively analyzing a directional field singularity means examining the slope field's behavior approaching the singular point from each relevant direction separately, applying the infinite limit and asymptotic techniques covered earlier in this course to each approach direction.</p>
                <p>Classifying a singularity's type, whether solution trajectories converge toward it, diverge away from it, or circulate around it, requires this directional limit analysis combined with dominance reasoning about which terms in the differential equation control behavior nearest the singular point.</p>
                <ul>
                    <li>Per-Direction Slope Field Examination: Examining the slope field's behavior approaching the singular point from each direction.</li><li>Applied Infinite Limit Techniques: Applying infinite limit and asymptotic techniques from earlier in the course to each direction.</li><li>Singularity Type Classification: Classifying whether trajectories converge, diverge, or circulate around the singularity.</li><li>Combined Directional-Dominance Analysis: Combining directional limit analysis with dominance reasoning about controlling terms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Near singularity, examine } \lim \frac{dy}{dx} \text{ along each approach direction to classify singularity type$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Directional Field Singularities in Differential Equations</h3>
                <p>Semiconductor device operating-point stability models frequently involve differential equations with genuine singular points at specific bias conditions, and correctly classifying these singularities using this level's directional analysis techniques determines whether a given operating point is a stable or unstable equilibrium.</p>
                <p>This classification directly informs automotive power management circuit design, since an operating point near an unstable singularity could cause the circuit to drift unpredictably away from its intended bias condition under small perturbations the circuit will inevitably experience in service.</p>
                <ul>
                    <li>Operating-Point Singularity Occurrence: Involving genuine singular points at specific bias conditions in stability models.</li><li>Stability Classification Determination: Determining whether an operating point is stable or unstable via directional analysis.</li><li>Power Management Design Relevance: Directly informing automotive power management circuit design.</li><li>Unpredictable Drift Risk: Risking unpredictable circuit drift away from the intended bias condition near unstable singularities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Operating point classified stable/unstable via directional singularity analysis, informing circuit design$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Asymptotic Limits & Boundary Explorer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Approach Coordinate x</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l6_c1_val">0.05</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l6_c1" min="-5.0" max="5.0" step="0.05" value="0.05" oninput="document.getElementById('calculusonesidedinfinitelimits_l6_c1_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Exponent k</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l6_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l6_c2" min="1" max="5" step="1" value="1" oninput="document.getElementById('calculusonesidedinfinitelimits_l6_c2_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_6();">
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
                <div class="ro-label">Limit Value L</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Class</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l6_q1">
            <div class="quiz-q-text">In One-Sided and Infinite Limits (Tier 6: Directional Field Singularities in Differential Equations), which foundational theorem, limit property, or analytical invariant fundamentally governs boundary layer asymptotics, singular perturbations, and inner/outer asymptotic matching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Directional Field Singularities in Differential Equations (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q1', 1)">B) Assuming Directional Field Singularities in Differential Equations (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q1', 2)">C) Mastering Directional Field Singularities in Differential Equations (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q1', 3)">D) Treating edge-of-envelope behavior in Directional Field Singularities in Differential Equations (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l6_q2">
            <div class="quiz-q-text">In mathematical formulations of Directional Field Singularities in Differential Equations at Level 6, which governing equation correctly expresses the analytical mechanics of boundary layer asymptotics, singular perturbations, and inner/outer asymptotic matching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q2', 2)">C) Skipping cross-method verification since the first method already gave a plausible number.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q2', 3)">D) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l6_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Directional Field Singularities in Differential Equations (Level 6) operationalized across directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q3', 1)">B) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: One-Sided and Infinite Limits Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in directional field singularities in differential equations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalconesi6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ASYMPTOTIC CONTROL IN PLASMA ETCH EXHAUST SYSTEMS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Asymptotic Control in Plasma Etch Exhaust Systems (Tier 7)</div>
            <div class="level-subtitle">Maintaining safe vacuum conductance under extreme choke flow limits.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Asymptotic Control in Plasma Etch Exhaust Systems</h3>
                <p>Asymptotic control in plasma etch exhaust systems applies this course's entire one-sided and infinite limit toolkit to the capstone problem of characterizing how exhaust gas flow rate and pressure behave near critical operating boundaries, including vertical asymptote conditions at valve closure limits.</p>
                <p>This capstone application synthesizes the course's complete arc, one-sided limits, vertical and horizontal asymptotes, oblique asymptotes, dominance and little-o relations, and directional singularity analysis, into the concrete, production-critical task of exhaust system control design.</p>
                <ul>
                    <li>Full-Toolkit Exhaust System Application: Applying this course's entire limit toolkit to characterizing exhaust gas flow behavior.</li><li>Critical Boundary Characterization: Characterizing behavior near critical operating boundaries including valve closure conditions.</li><li>Complete Course-Arc Synthesis: Synthesizing one-sided limits, asymptotes, dominance/little-o, and singularity analysis together.</li><li>Exhaust Control Design Application: Applying this synthesis to the concrete task of exhaust system control design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{V_{\text{valve}}\to V_{\text{closed}}^+} Q_{\text{flow}}(V_{\text{valve}}) \text{ (exhaust flow near valve closure limit)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Asymptotic Control in Plasma Etch Exhaust Systems</h3>
                <p>Quantitatively characterizing exhaust system behavior means computing one-sided limits approaching critical valve positions, identifying any vertical asymptote conditions representing flow restriction limits, and establishing the asymptotic flow-rate relationship as system pressure grows large.</p>
                <p>This computation draws together nearly every technique covered throughout this course applied to one real plasma etch exhaust system, one-sided limit analysis at valve boundaries, vertical asymptote identification for flow restriction limits, and dominance reasoning for large-pressure flow behavior.</p>
                <ul>
                    <li>Critical Valve-Position Limit Computation: Computing one-sided limits approaching critical valve positions.</li><li>Flow Restriction Asymptote Identification: Identifying vertical asymptote conditions representing flow restriction limits.</li><li>Large-Pressure Asymptotic Relationship: Establishing the asymptotic flow-rate relationship as system pressure grows large.</li><li>Full-Course Technique Convergence: Drawing together one-sided limits, vertical asymptotes, and dominance reasoning together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{flow}}(P) \sim P^{1/2} \text{ as } P\to\infty \text{ (asymptotic exhaust flow behavior at high pressure)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Asymptotic Control in Plasma Etch Exhaust Systems</h3>
                <p>Automotive-grade plasma etch tool qualification ultimately requires this exhaust system asymptotic characterization to confirm safe operation across every valve position and pressure condition the production tool's exhaust system actually encounters during continuous manufacturing operation.</p>
                <p>This final capstone module closes the course's entire arc: from left-hand and right-hand limits in Tier 1 through certifying a production-qualified automotive plasma etch exhaust system here, one-sided and infinite limit theory becomes load-bearing infrastructure for automotive semiconductor equipment safety.</p>
                <ul>
                    <li>Safe Operation Confirmation: Confirming safe operation across every valve position and pressure condition.</li><li>Full Production-Operation Coverage: Holding safety across the full production manufacturing operation encounter range.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's one-sided limits to this certified exhaust system characterization.</li><li>Equipment Safety Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor equipment safety.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} \iff \text{exhaust system verified safe across full valve position/pressure operating range}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Asymptotic Limits & Boundary Explorer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Approach Coordinate x</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l7_c1_val">0.05</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l7_c1" min="-5.0" max="5.0" step="0.05" value="0.05" oninput="document.getElementById('calculusonesidedinfinitelimits_l7_c1_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Exponent k</span><span class="ctrl-val" id="calculusonesidedinfinitelimits_l7_c2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusonesidedinfinitelimits_l7_c2" min="1" max="5" step="1" value="1" oninput="document.getElementById('calculusonesidedinfinitelimits_l7_c2_val').innerText = this.value + ''; updateLab_calculusonesidedinfinitelimits_7();">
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
                <div class="ro-label">Limit Value L</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Class</div>
                <div class="ro-val" id="calculusonesidedinfinitelimits_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l7_q1">
            <div class="quiz-q-text">In One-Sided and Infinite Limits (Tier 7: Asymptotic Control in Plasma Etch Exhaust Systems), which foundational theorem, limit property, or analytical invariant fundamentally governs maintaining safe vacuum conductance under extreme choke flow limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q1', 0)">A) Assuming the current spec for Asymptotic Control in Plasma Etch Exhaust Systems (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q1', 1)">B) At the frontier of Asymptotic Control in Plasma Etch Exhaust Systems (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q1', 2)">C) Treating Asymptotic Control in Plasma Etch Exhaust Systems (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q1', 3)">D) Deferring next-generation Asymptotic Control in Plasma Etch Exhaust Systems (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l7_q2">
            <div class="quiz-q-text">In mathematical formulations of Asymptotic Control in Plasma Etch Exhaust Systems at Level 7, which governing equation correctly expresses the analytical mechanics of maintaining safe vacuum conductance under extreme choke flow limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q2', 2)">C) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusonesidedinfinitelimits_l7_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Asymptotic Control in Plasma Etch Exhaust Systems (Level 7) operationalized across directional approaches, vertical/horizontal/oblique asymptotes, and growth dominance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q3', 2)">C) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusonesidedinfinitelimits_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusonesidedinfinitelimits_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: One-Sided and Infinite Limits Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in asymptotic control in plasma etch exhaust systems and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalconesi7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Asymptotic & Directional Analysis</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-ONESIDED-INFINITE-L1-00000000-VERIFIED</div>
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
    "calculusonesidedinfinitelimits_l1_q1": {
        "correct": 1,
        "exp": "In Left-Hand and Right-Hand Directional Limits, rigorous mathematical analysis dictates that differential rates and functional limits define continuous tangent slopes and local linear behavior for unilateral limits defining directional continuity and jump magnitudes across interfaces."
    },
    "calculusonesidedinfinitelimits_l1_q2": {
        "correct": 2,
        "exp": "The governing formulation for Left-Hand and Right-Hand Directional Limits is $$\\lim_{x\\to a^-} f(x) = L_1, \\quad \\lim_{x\\to a^+} f(x) = L_2, \\quad \\lim_{x\\to a} f(x) \\text{ exists} \\iff L_1 = L_2$$, which provides the exact analytical definition and operational operator structure for unilateral limits defining directional continuity and jump magnitudes across interfaces."
    },
    "calculusonesidedinfinitelimits_l1_q3": {
        "correct": 3,
        "exp": "In semiconductor process control, differential calculus provides the exact sensitivity derivatives and rate equations required to maintain nanometer critical dimensions during unilateral limits defining directional continuity and jump magnitudes across interfaces."
    },
    "calculusonesidedinfinitelimits_l2_q1": {
        "correct": 3,
        "exp": "In Infinite Limits and Vertical Asymptotes, rigorous mathematical analysis dictates that differential rates and functional limits define continuous tangent slopes and local linear behavior for unbounded divergence towards positive or negative infinity near pole singularities."
    },
    "calculusonesidedinfinitelimits_l2_q2": {
        "correct": 1,
        "exp": "The governing formulation for Infinite Limits and Vertical Asymptotes is $$\\lim_{x\\to c^\\pm} f(x) = \\pm\\infty \\iff \\text{Line } x = c \\text{ is a Vertical Asymptote}$$, which provides the exact analytical definition and operational operator structure for unbounded divergence towards positive or negative infinity near pole singularities."
    },
    "calculusonesidedinfinitelimits_l2_q3": {
        "correct": 1,
        "exp": "In semiconductor process control, differential calculus provides the exact sensitivity derivatives and rate equations required to maintain nanometer critical dimensions during unbounded divergence towards positive or negative infinity near pole singularities."
    },
    "calculusonesidedinfinitelimits_l3_q1": {
        "correct": 1,
        "exp": "In Limits at Infinity and Horizontal Asymptotes, rigorous mathematical analysis dictates that differential rates and functional limits define continuous tangent slopes and local linear behavior for end-behavior of functions as input grows without bound towards positive or negative infinity."
    },
    "calculusonesidedinfinitelimits_l3_q2": {
        "correct": 1,
        "exp": "The governing formulation for Limits at Infinity and Horizontal Asymptotes is $$\\lim_{x\\to\\pm\\infty} f(x) = L \\iff \\text{Line } y = L \\text{ is a Horizontal Asymptote}$$, which provides the exact analytical definition and operational operator structure for end-behavior of functions as input grows without bound towards positive or negative infinity."
    },
    "calculusonesidedinfinitelimits_l3_q3": {
        "correct": 1,
        "exp": "In semiconductor process control, differential calculus provides the exact sensitivity derivatives and rate equations required to maintain nanometer critical dimensions during end-behavior of functions as input grows without bound towards positive or negative infinity."
    },
    "calculusonesidedinfinitelimits_l4_q1": {
        "correct": 3,
        "exp": "In Oblique (Slant) and Curvilinear Asymptotes, rigorous mathematical analysis dictates that differential rates and functional limits define continuous tangent slopes and local linear behavior for polynomial division revealing linear slant asymptotes and higher-order asymptotic envelopes."
    },
    "calculusonesidedinfinitelimits_l4_q2": {
        "correct": 0,
        "exp": "The governing formulation for Oblique (Slant) and Curvilinear Asymptotes is $$f(x) = mx + b + \\frac{R(x)}{Q(x)}, \\quad \\lim_{x\\to\\pm\\infty} [f(x) - (mx + b)] = 0$$, which provides the exact analytical definition and operational operator structure for polynomial division revealing linear slant asymptotes and higher-order asymptotic envelopes."
    },
    "calculusonesidedinfinitelimits_l4_q3": {
        "correct": 1,
        "exp": "In semiconductor process control, differential calculus provides the exact sensitivity derivatives and rate equations required to maintain nanometer critical dimensions during polynomial division revealing linear slant asymptotes and higher-order asymptotic envelopes."
    },
    "calculusonesidedinfinitelimits_l5_q1": {
        "correct": 1,
        "exp": "In Dominance, Asymptotic Equivalence and Little-o, rigorous mathematical analysis dictates that differential rates and functional limits define continuous tangent slopes and local linear behavior for order of growth notation comparing rates of divergence and convergence."
    },
    "calculusonesidedinfinitelimits_l5_q2": {
        "correct": 1,
        "exp": "The governing formulation for Dominance, Asymptotic Equivalence and Little-o is $$f(x) \\sim g(x) \\iff \\lim_{x\\to\\infty} \\frac{f(x)}{g(x)} = 1, \\quad f(x) = o(g(x)) \\iff \\lim_{x\\to\\infty} \\frac{f(x)}{g(x)} = 0$$, which provides the exact analytical definition and operational operator structure for order of growth notation comparing rates of divergence and convergence."
    },
    "calculusonesidedinfinitelimits_l5_q3": {
        "correct": 0,
        "exp": "In semiconductor process control, differential calculus provides the exact sensitivity derivatives and rate equations required to maintain nanometer critical dimensions during order of growth notation comparing rates of divergence and convergence."
    },
    "calculusonesidedinfinitelimits_l6_q1": {
        "correct": 2,
        "exp": "In Directional Field Singularities in Differential Equations, rigorous mathematical analysis dictates that differential rates and functional limits define continuous tangent slopes and local linear behavior for boundary layer asymptotics, singular perturbations, and inner/outer asymptotic matching."
    },
    "calculusonesidedinfinitelimits_l6_q2": {
        "correct": 3,
        "exp": "The governing formulation for Directional Field Singularities in Differential Equations is $$\\epsilon \\frac{d^2y}{dx^2} + \\frac{dy}{dx} = f(x), \\quad \\epsilon \\to 0^+ \\implies \\text{Boundary Layer at } x=0$$, which provides the exact analytical definition and operational operator structure for boundary layer asymptotics, singular perturbations, and inner/outer asymptotic matching."
    },
    "calculusonesidedinfinitelimits_l6_q3": {
        "correct": 1,
        "exp": "In semiconductor process control, differential calculus provides the exact sensitivity derivatives and rate equations required to maintain nanometer critical dimensions during boundary layer asymptotics, singular perturbations, and inner/outer asymptotic matching."
    },
    "calculusonesidedinfinitelimits_l7_q1": {
        "correct": 1,
        "exp": "In Asymptotic Control in Plasma Etch Exhaust Systems, rigorous mathematical analysis dictates that differential rates and functional limits define continuous tangent slopes and local linear behavior for maintaining safe vacuum conductance under extreme choke flow limits."
    },
    "calculusonesidedinfinitelimits_l7_q2": {
        "correct": 2,
        "exp": "The governing formulation for Asymptotic Control in Plasma Etch Exhaust Systems is $$Q_{\\text{choke}} = \\lim_{P_{\\text{fore}} \\to 0} C \\cdot (P_{\\text{chamber}} - P_{\\text{fore}}) = C \\cdot P_{\\text{chamber}}$$, which provides the exact analytical definition and operational operator structure for maintaining safe vacuum conductance under extreme choke flow limits."
    },
    "calculusonesidedinfinitelimits_l7_q3": {
        "correct": 2,
        "exp": "In semiconductor process control, differential calculus provides the exact sensitivity derivatives and rate equations required to maintain nanometer critical dimensions during maintaining safe vacuum conductance under extreme choke flow limits."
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
        "title": "One-Sided and Infinite Limits Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in left-hand and right-hand directional limits and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "One-Sided and Infinite Limits Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in infinite limits and vertical asymptotes and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "One-Sided and Infinite Limits Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in limits at infinity and horizontal asymptotes and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "One-Sided and Infinite Limits Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in oblique (slant) and curvilinear asymptotes and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "One-Sided and Infinite Limits Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in dominance, asymptotic equivalence and little-o and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "One-Sided and Infinite Limits Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in directional field singularities in differential equations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "One-Sided and Infinite Limits Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in asymptotic control in plasma etch exhaust systems and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalconesi' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-ONESIDED-INFINITE-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusonesidedinfinitelimits_1() {

                var v1 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusonesidedinfinitelimits_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusonesidedinfinitelimits_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusonesidedinfinitelimits_2() {

                var v1 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusonesidedinfinitelimits_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusonesidedinfinitelimits_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusonesidedinfinitelimits_3() {

                var v1 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusonesidedinfinitelimits_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusonesidedinfinitelimits_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusonesidedinfinitelimits_4() {

                var v1 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusonesidedinfinitelimits_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusonesidedinfinitelimits_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusonesidedinfinitelimits_5() {

                var v1 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusonesidedinfinitelimits_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusonesidedinfinitelimits_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusonesidedinfinitelimits_6() {

                var v1 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusonesidedinfinitelimits_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusonesidedinfinitelimits_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusonesidedinfinitelimits_7() {

                var v1 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusonesidedinfinitelimits_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusonesidedinfinitelimits_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusonesidedinfinitelimits_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusonesidedinfinitelimits_1();
    updateLab_calculusonesidedinfinitelimits_2();
    updateLab_calculusonesidedinfinitelimits_3();
    updateLab_calculusonesidedinfinitelimits_4();
    updateLab_calculusonesidedinfinitelimits_5();
    updateLab_calculusonesidedinfinitelimits_6();
    updateLab_calculusonesidedinfinitelimits_7();
    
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
