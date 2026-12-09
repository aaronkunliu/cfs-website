<?php
// CFS Sequences University
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Sequences | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Sequences University: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. A sequence is an ordered list: a_1, a_2, a_3, ... Calculus examines whether lim a_n exists. Sequences may be convergent, divergent, monotonic, bounded, oscillatory, or recursively defined.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculussequences.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Sequences | CFS Masterclasses">
    <meta property="og:description" content="A sequence is an ordered list: a_1, a_2, a_3, ... Calculus examines whether lim a_n exists. Sequences may be convergent, divergent, monotonic, bounded, oscillatory, or recursively defined.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculussequences.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculussequences.php" style="color: #76b900; font-weight: 700;">Sequences <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Ordered Lists, Bounds & Recurrence Limits
    </div>
    <h1>Sequences</h1>
    <p>A sequence is an ordered list: a_1, a_2, a_3, ... Calculus examines whether lim a_n exists. Sequences may be convergent, divergent, monotonic, bounded, oscillatory, or recursively defined.</p>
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

<!-- LEVEL 1: DEFINITION AND FORMAL LIMIT OF A SEQUENCE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Definition and Formal Limit of a Sequence (Tier 1)</div>
            <div class="level-subtitle">Mapping positive integers to real numbers and Weierstrass epsilon-N convergence definition.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Definition and Formal Limit of a Sequence</h3>
                <p>A sequence is a function from the positive integers to the real numbers, written $a_n$, so each index $n$ picks out exactly one term. Thinking of a sequence as a function, rather than as a list, is what lets us ask precise questions about its long-run behavior.</p>
                <p>The $\epsilon$-$N$ definition makes “$a_n$ approaches $L$” exact: for every tolerance $\epsilon &gt; 0$, there is a cutoff index $N$ beyond which every term stays within $\epsilon$ of $L$. The order of the quantifiers matters, because $N$ is allowed to depend on $\epsilon$ but never the other way around.</p>
                <ul>
                    <li>Sequence as a Function: Treating $a_n$ as a map from the positive integers to the reals, not as an informal list.</li><li>Tolerance First: Fixing $\epsilon$ before choosing $N$, so $N$ may depend on $\epsilon$.</li><li>Eventual Behavior: Requiring all terms past $N$ to stay inside the band, not just some of them.</li><li>Uniqueness of Limits: Showing a sequence cannot converge to two different values, since the bands around them would eventually separate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \lim_{n\to\infty} a_n = L \iff \forall \epsilon > 0\ \exists N \in \mathbb{N}: \\ n > N \implies |a_n - L| < \epsilon \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Definition and Formal Limit of a Sequence</h3>
                <p>Writing an $\epsilon$-$N$ proof means working backward from the inequality $|a_n - L| &lt; \epsilon$ to an explicit $N$. For $a_n = \frac{1}{n}$ with limit $0$, the inequality $\frac{1}{n} &lt; \epsilon$ holds whenever $n &gt; \frac{1}{\epsilon}$, so $N = \left\lceil \frac{1}{\epsilon} \right\rceil$ works.</p>
                <p>Messier sequences need bounding steps first. For $a_n = \frac{3n+1}{n+2}$, the distance to $3$ is $\frac{5}{n+2}$, which is less than $\frac{5}{n}$, so $N = \left\lceil \frac{5}{\epsilon} \right\rceil$ is enough. Replacing an exact expression with a simpler upper bound is the standard technique.</p>
                <ul>
                    <li>Working Backward: Solving $|a_n - L| &lt; \epsilon$ for $n$ to find a valid cutoff $N$.</li><li>Simplifying Bounds: Replacing the exact error with a larger, simpler expression that is easier to invert.</li><li>Explicit Cutoffs: Producing $N$ as a formula in $\epsilon$, such as $N = \left\lceil \frac{5}{\epsilon} \right\rceil$.</li><li>Proving Divergence: Negating the definition: exhibiting one $\epsilon$ for which no $N$ works, as for $(-1)^n$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \left|\frac{3n+1}{n+2} - 3\right| = \frac{5}{n+2} < \frac{5}{n} < \epsilon \\ \text{whenever } n > N = \left\lceil \tfrac{5}{\epsilon} \right\rceil \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Definition and Formal Limit of a Sequence</h3>
                <p>Every iterative engineering computation produces a sequence: successive estimates of a threshold voltage, a mesh refinement study, or a run-to-run controller's setpoints. Asking whether that sequence converges, and to what, is the same $\epsilon$-$N$ question in practical form.</p>
                <p>Stopping criteria in TCAD and SPICE solvers are an engineering version of the tolerance $\epsilon$. A solver that stops when successive updates fall below $10^{-6}\,\text{V}$ is choosing an $\epsilon$, and the iteration count it needs plays the role of $N$.</p>
                <ul>
                    <li>Iterates as Sequences: Viewing successive solver estimates as terms of a sequence with a target limit.</li><li>Tolerance as Epsilon: Mapping a solver's absolute error tolerance to the $\epsilon$ in the definition.</li><li>Iteration Count as $N$: Reading the number of iterations needed as the cutoff index $N$.</li><li>Mesh Refinement Studies: Checking that results from finer and finer meshes form a convergent sequence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \left| V_{th}^{(n)} - V_{th}^{*} \right| < \epsilon_{\text{tol}} = 10^{-6}\,\text{V} \\ \text{for all } n > N_{\text{iter}} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Sequence Convergence & Recurrence Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying sequence limits, epsilon-N proofs, monotonic sequence theorem, and recurrence relations conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iteration Steps n</span><span class="ctrl-val" id="calculussequences_l1_c1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l1_c1" min="1" max="100" step="1" value="20" oninput="document.getElementById('calculussequences_l1_c1_val').innerText = this.value + ''; updateLab_calculussequences_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contraction Ratio r</span><span class="ctrl-val" id="calculussequences_l1_c2_val">0.7</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l1_c2" min="0.1" max="1.5" step="0.05" value="0.7" oninput="document.getElementById('calculussequences_l1_c2_val').innerText = this.value + ''; updateLab_calculussequences_1();">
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
                <div class="ro-label">Sequence Element a_n</div>
                <div class="ro-val" id="calculussequences_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculussequences_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculussequences_l1_q1">
            <div class="quiz-q-text">Which statement correctly describes the role of $N$ in the $\epsilon$-$N$ definition of a sequence limit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q1', 0)">A) $N$ may depend on $\epsilon$, and every term with index greater than $N$ must lie within $\epsilon$ of the limit.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q1', 1)">B) $N$ is the index of the first term that equals the limit exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q1', 2)">C) $N$ counts how many terms of the sequence lie outside the $\epsilon$ band in total.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q1', 3)">D) $N$ is a fixed number chosen once, before $\epsilon$, that works for every tolerance.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l1_q2">
            <div class="quiz-q-text">For $a_n = \frac{3n+1}{n+2}$, which choice of $N$ guarantees $|a_n - 3| &lt; \epsilon$ for all $n &gt; N$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q2', 0)">A) $N = \left\lceil \frac{1}{\epsilon} \right\rceil - 2$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q2', 1)">B) $N = \left\lceil \frac{5}{\epsilon} \right\rceil$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q2', 2)">C) $N = 3$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q2', 3)">D) $N = \left\lceil \frac{\epsilon}{5} \right\rceil$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l1_q3">
            <div class="quiz-q-text">A TCAD solver stops iterating when successive threshold-voltage estimates differ by less than $10^{-6}\,\text{V}$. In $\epsilon$-$N$ terms, what does the $10^{-6}\,\text{V}$ tolerance correspond to?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q3', 0)">A) The cutoff index $N$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q3', 1)">B) The limit $L$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q3', 2)">C) The tolerance $\epsilon$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l1_q3', 3)">D) The first term $a_1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Sequences Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in definition and formal limit of a sequence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcseque1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: LIMIT LAWS AND SQUEEZE THEOREM FOR SEQUENCES (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Limit Laws and Squeeze Theorem for Sequences (Tier 2)</div>
            <div class="level-subtitle">Linearity, products, quotients, and squeezing absolute value bounds |a_n| <= b_n -> 0.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Limit Laws and Squeeze Theorem for Sequences</h3>
                <p>The limit laws say that limits respect arithmetic: if $a_n \to A$ and $b_n \to B$, then $a_n + b_n \to A + B$, $a_n b_n \to AB$, and $\frac{a_n}{b_n} \to \frac{A}{B}$ as long as $B \neq 0$. These laws let us evaluate complicated limits from simple ones.</p>
                <p>Each law needs its hypotheses. The quotient law fails when $B = 0$, and none of the laws apply if either sequence diverges. For example, $(-1)^n$ and $-(-1)^n$ both diverge, yet their sum is the constant $0$.</p>
                <ul>
                    <li>Sum and Product Laws: Passing limits through addition and multiplication of convergent sequences.</li><li>Quotient Condition: Requiring a nonzero limit in the denominator before dividing limits.</li><li>Convergence Hypothesis: Applying the laws only when each individual sequence converges.</li><li>Boundedness of Convergent Sequences: Using the fact that every convergent sequence is bounded, which the product law relies on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_n \to A,\ b_n \to B \implies a_n b_n \to AB \\ \frac{a_n}{b_n} \to \frac{A}{B} \quad (B \neq 0) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Limit Laws and Squeeze Theorem for Sequences</h3>
                <p>The squeeze theorem handles sequences that the limit laws cannot split apart. If $b_n \le a_n \le c_n$ for all large $n$, and both $b_n$ and $c_n$ converge to the same $L$, then $a_n$ is forced to converge to $L$ as well.</p>
                <p>A standard use is $a_n = \frac{\sin n}{n}$. Since $|\sin n| \le 1$, the term lies between $-\frac{1}{n}$ and $\frac{1}{n}$, and both bounds go to $0$, so $a_n \to 0$. The related absolute-value test, $|a_n| \to 0 \implies a_n \to 0$, is a special case.</p>
                <ul>
                    <li>Two-Sided Bounds: Trapping $a_n$ between a lower and an upper sequence.</li><li>Common Limit Requirement: Needing both bounding sequences to share the same limit.</li><li>Bounded Oscillation: Controlling oscillating factors like $\sin n$ by their absolute bound.</li><li>Absolute-Value Test: Concluding $a_n \to 0$ directly from $|a_n| \to 0$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} -\frac{1}{n} \le \frac{\sin n}{n} \le \frac{1}{n} \\ \implies \lim_{n\to\infty} \frac{\sin n}{n} = 0 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Limit Laws and Squeeze Theorem for Sequences</h3>
                <p>Measurement and simulation error budgets are often squeeze arguments. If a process model's error is bounded above and below by quantities that shrink with more data or finer meshes, the model's prediction is squeezed onto the true value.</p>
                <p>Rational sequences built from polynomial ratios appear in scaling studies, for example yield or delay estimates as die count $n$ grows. Dividing numerator and denominator by the highest power of $n$ and applying the limit laws gives the asymptotic value directly.</p>
                <ul>
                    <li>Error Envelopes: Bounding a simulation error between two sequences that both shrink to zero.</li><li>Asymptotic Scaling: Finding the large-n value of polynomial-ratio metrics by dividing by the leading power.</li><li>Noise Averaging: Showing averaged measurements converge by squeezing the averaging error.</li><li>Guarded Division: Checking the denominator limit is nonzero before trusting a ratio metric.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{n\to\infty} \frac{2n^2 + 5n}{7n^2 - 3} = \lim_{n\to\infty} \frac{2 + 5/n}{7 - 3/n^2} = \frac{2}{7}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Sequence Convergence & Recurrence Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying sequence limits, epsilon-N proofs, monotonic sequence theorem, and recurrence relations conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iteration Steps n</span><span class="ctrl-val" id="calculussequences_l2_c1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l2_c1" min="1" max="100" step="1" value="20" oninput="document.getElementById('calculussequences_l2_c1_val').innerText = this.value + ''; updateLab_calculussequences_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contraction Ratio r</span><span class="ctrl-val" id="calculussequences_l2_c2_val">0.7</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l2_c2" min="0.1" max="1.5" step="0.05" value="0.7" oninput="document.getElementById('calculussequences_l2_c2_val').innerText = this.value + ''; updateLab_calculussequences_2();">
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
                <div class="ro-label">Sequence Element a_n</div>
                <div class="ro-val" id="calculussequences_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculussequences_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculussequences_l2_q1">
            <div class="quiz-q-text">Which condition must hold before applying the quotient law $\lim \frac{a_n}{b_n} = \frac{\lim a_n}{\lim b_n}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q1', 0)">A) The limit of $a_n$ must be larger than the limit of $b_n$.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q1', 1)">B) The sequences only need to be bounded.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q1', 2)">C) Both sequences must be increasing.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q1', 3)">D) Both sequences converge and the limit of $b_n$ is not zero.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l2_q2">
            <div class="quiz-q-text">What is the limit of $\frac{\sin n}{n}$ as $n \to \infty$, and which result justifies it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q2', 0)">A) $0$, by the squeeze theorem with bounds $-\frac{1}{n}$ and $\frac{1}{n}$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q2', 1)">B) $\sin 1$, by continuity</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q2', 2)">C) $1$, by the quotient law</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q2', 3)">D) The limit does not exist because $\sin n$ oscillates</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l2_q3">
            <div class="quiz-q-text">A delay-scaling model predicts $D_n = \frac{2n^2 + 5n}{7n^2 - 3}$ for a design with $n$ stages. What value does $D_n$ approach for very large $n$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q3', 0)">A) It grows without bound</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q3', 1)">B) $\frac{2}{7}$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q3', 2)">C) $\frac{5}{7}$</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l2_q3', 3)">D) $0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Sequences Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in limit laws and squeeze theorem for sequences and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcseque2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE MONOTONIC SEQUENCE THEOREM (MST) (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Monotonic Sequence Theorem (MST) (Tier 3)</div>
            <div class="level-subtitle">Every bounded monotonic sequence converges: bridging ordering and completeness of real numbers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Monotonic Sequence Theorem (MST)</h3>
                <p>The Monotonic Sequence Theorem states that every bounded, monotonic sequence of real numbers converges. An increasing sequence that is bounded above converges to its supremum, and a decreasing sequence that is bounded below converges to its infimum.</p>
                <p>The theorem depends on the completeness axiom of the real numbers, which guarantees that every nonempty set bounded above has a least upper bound. Over the rationals the theorem fails: the increasing decimal truncations of $\sqrt{2}$ are bounded but have no rational limit.</p>
                <ul>
                    <li>Monotonicity: Requiring the terms to move in one direction only, always up or always down.</li><li>Boundedness: Requiring a ceiling for increasing sequences or a floor for decreasing ones.</li><li>Supremum as Limit: Identifying the limit of an increasing bounded sequence as its least upper bound.</li><li>Completeness Dependence: Relying on the least-upper-bound property, which the rationals lack.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_{n+1} \ge a_n,\quad a_n \le M \ \ \forall n \\ \implies \lim_{n\to\infty} a_n = \sup_{n} a_n \le M \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Monotonic Sequence Theorem (MST)</h3>
                <p>Using the theorem takes two separate proofs, usually by induction: one for monotonicity and one for the bound. Only after both are established may we name the limit $L$ and solve for it.</p>
                <p>For $a_1 = 1$ and $a_{n+1} = \sqrt{2 + a_n}$, induction shows $a_n &lt; 2$ and $a_{n+1} &gt; a_n$. The theorem gives a limit $L$, and passing to the limit in the recursion gives $L = \sqrt{2 + L}$, so $L = 2$. Solving for $L$ before proving convergence can give wrong answers.</p>
                <ul>
                    <li>Induction for the Bound: Proving $a_n &lt; M$ for every $n$ by induction.</li><li>Induction for Monotonicity: Proving $a_{n+1} \ge a_n$ for every $n$ by induction.</li><li>Limit Equation: Passing to the limit in the recurrence only after convergence is established.</li><li>Root Selection: Discarding roots of the limit equation that violate the proven bounds, such as $L = -1$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_{n+1} = \sqrt{2 + a_n},\quad a_1 = 1 \\ L = \sqrt{2 + L} \implies L^2 - L - 2 = 0 \implies L = 2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Monotonic Sequence Theorem (MST)</h3>
                <p>Monotone bounded sequences appear whenever a process approaches a physical limit from one side. Film thickness during a self-limiting ALD saturation step, or oxide growth approaching an equilibrium value, increases each cycle but cannot exceed a physical ceiling.</p>
                <p>Recognizing that a measured sequence is monotone and bounded tells an engineer that a limit exists even before a model identifies it. This justifies extrapolating a saturation value from a few cycles of data, provided the monotone trend and the ceiling are both verified.</p>
                <ul>
                    <li>Saturation Processes: Modeling self-limiting growth that increases toward a physical ceiling.</li><li>One-Sided Approach: Recognizing data that approaches its limit from only one direction.</li><li>Existence Before Identification: Knowing a limit exists before a model gives its value.</li><li>Extrapolation Check: Verifying both monotonicity and a bound before extrapolating saturation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} t_{k+1} = t_k + \gamma\,(t_{\text{sat}} - t_k),\quad 0 < \gamma < 1 \\ \implies t_k \uparrow t_{\text{sat}} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Sequence Convergence & Recurrence Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying sequence limits, epsilon-N proofs, monotonic sequence theorem, and recurrence relations conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iteration Steps n</span><span class="ctrl-val" id="calculussequences_l3_c1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l3_c1" min="1" max="100" step="1" value="20" oninput="document.getElementById('calculussequences_l3_c1_val').innerText = this.value + ''; updateLab_calculussequences_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contraction Ratio r</span><span class="ctrl-val" id="calculussequences_l3_c2_val">0.7</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l3_c2" min="0.1" max="1.5" step="0.05" value="0.7" oninput="document.getElementById('calculussequences_l3_c2_val').innerText = this.value + ''; updateLab_calculussequences_3();">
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
                <div class="ro-label">Sequence Element a_n</div>
                <div class="ro-val" id="calculussequences_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculussequences_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculussequences_l3_q1">
            <div class="quiz-q-text">Why does the Monotonic Sequence Theorem hold for the real numbers but fail for the rational numbers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q1', 0)">A) The theorem only applies to sequences of integers.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q1', 1)">B) Rational sequences cannot be monotonic.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q1', 2)">C) The real numbers satisfy the completeness (least-upper-bound) axiom, and the rationals do not.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q1', 3)">D) Rational sequences are never bounded.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l3_q2">
            <div class="quiz-q-text">For $a_1 = 1$ and $a_{n+1} = \sqrt{2 + a_n}$, what is the limit, and what must be shown before solving $L = \sqrt{2 + L}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q2', 0)">A) $L = 1$; that $a_1$ equals the limit.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q2', 1)">B) $L = 4$; that the sequence diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q2', 2)">C) $L = -1$; nothing needs to be shown first.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q2', 3)">D) $L = 2$; that the sequence is increasing and bounded above, so a limit exists.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l3_q3">
            <div class="quiz-q-text">Film thickness in a self-limiting deposition follows $t_{k+1} = t_k + \gamma\,(t_{\text{sat}} - t_k)$ with $0 &lt; \gamma &lt; 1$ and $t_0 &lt; t_{\text{sat}}$. What can be concluded?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q3', 0)">A) $t_k$ increases and converges to $t_{\text{sat}}$.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q3', 1)">B) $t_k$ exceeds $t_{\text{sat}}$ after a finite number of cycles.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q3', 2)">C) $t_k$ decreases to zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l3_q3', 3)">D) $t_k$ oscillates around $t_{\text{sat}}$ without settling.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Sequences Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the monotonic sequence theorem (mst) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcseque3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: RECURSIVE SEQUENCES AND FIXED-POINT ITERATION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Recursive Sequences and Fixed-Point Iteration (Tier 4)</div>
            <div class="level-subtitle">Sequences defined by a_{n+1} = f(a_n), contraction mappings, and Banach fixed point theorem.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Recursive Sequences and Fixed-Point Iteration</h3>
                <p>A recursive sequence defines each term from the previous one, $a_{n+1} = f(a_n)$. If the sequence converges to $L$ and $f$ is continuous, then $L$ must satisfy $L = f(L)$, so limits of recursions are fixed points of $f$.</p>
                <p>The Banach fixed-point theorem gives a convergence guarantee. If $f$ maps a closed interval into itself and is a contraction, meaning $|f(x) - f(y)| \le k|x - y|$ with $k &lt; 1$, then $f$ has exactly one fixed point there and the iteration converges to it from any starting value in the interval.</p>
                <ul>
                    <li>Recursion Definition: Generating each term from the previous one through a map $f$.</li><li>Fixed-Point Condition: Requiring any limit of the iteration to satisfy $L = f(L)$ when $f$ is continuous.</li><li>Contraction Constant: Bounding how much $f$ can stretch distances by a factor $k &lt; 1$.</li><li>Uniqueness and Convergence: Getting one fixed point and convergence from every start in the interval.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |f(x) - f(y)| \le k\,|x - y|,\quad 0 \le k < 1 \\ \implies \exists!\, x^* = f(x^*), \quad a_{n+1} = f(a_n) \to x^* \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Recursive Sequences and Fixed-Point Iteration</h3>
                <p>The contraction constant controls the speed of convergence. The error shrinks by at least a factor $k$ each step, so after $n$ steps it is at most $k^n$ times the initial error, which is linear convergence.</p>
                <p>For differentiable $f$, the local test is $|f'(x^*)| &lt; 1$ at the fixed point. If $|f'(x^*)| &gt; 1$ the fixed point repels nearby iterates, and if $f'(x^*) &lt; 0$ the iterates alternate sides of $x^*$ while converging. The a priori bound also tells us how many iterations a target accuracy needs.</p>
                <ul>
                    <li>Linear Error Decay: Shrinking the error by at least a factor $k$ at every step.</li><li>Derivative Test: Classifying a fixed point as attracting when $|f'(x^*)| &lt; 1$.</li><li>Repelling Points: Recognizing that $|f'(x^*)| &gt; 1$ drives nearby iterates away.</li><li>Iteration Budget: Using the $k^n$ bound to estimate the number of steps for a given accuracy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |a_n - x^*| \le \frac{k^n}{1 - k}\,|a_1 - a_0| \\ |f'(x^*)| < 1 \implies \text{attracting} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Recursive Sequences and Fixed-Point Iteration</h3>
                <p>Self-consistent loops in device simulation are fixed-point iterations. A Schrodinger-Poisson solver alternates between computing charge from the potential and the potential from the charge, and convergence depends on that combined map being a contraction.</p>
                <p>When the raw iteration fails to contract, engineers apply damping: the new estimate is a weighted mix of the old one and the update. A mixing factor $\beta &lt; 1$ shrinks the effective derivative of the map, turning a divergent loop into a convergent one at the cost of more iterations.</p>
                <ul>
                    <li>Self-Consistent Loops: Treating charge-potential coupling as one fixed-point map.</li><li>Contraction Diagnosis: Detecting non-convergence when successive updates stop shrinking.</li><li>Linear Mixing: Blending old and new estimates with a mixing factor $\beta$.</li><li>Speed-Stability Trade-off: Accepting more iterations in exchange for guaranteed contraction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \phi^{(n+1)} = (1 - \beta)\,\phi^{(n)} + \beta\, G\!\left(\phi^{(n)}\right) \\ 0 < \beta \le 1 \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Sequence Convergence & Recurrence Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying sequence limits, epsilon-N proofs, monotonic sequence theorem, and recurrence relations conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iteration Steps n</span><span class="ctrl-val" id="calculussequences_l4_c1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l4_c1" min="1" max="100" step="1" value="20" oninput="document.getElementById('calculussequences_l4_c1_val').innerText = this.value + ''; updateLab_calculussequences_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contraction Ratio r</span><span class="ctrl-val" id="calculussequences_l4_c2_val">0.7</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l4_c2" min="0.1" max="1.5" step="0.05" value="0.7" oninput="document.getElementById('calculussequences_l4_c2_val').innerText = this.value + ''; updateLab_calculussequences_4();">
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
                <div class="ro-label">Sequence Element a_n</div>
                <div class="ro-val" id="calculussequences_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculussequences_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculussequences_l4_q1">
            <div class="quiz-q-text">What does the Banach fixed-point theorem guarantee for a contraction $f$ mapping a closed interval into itself?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q1', 0)">A) Iteration converges only if the starting value equals the fixed point.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q1', 1)">B) $f$ has exactly one fixed point, and $a_{n+1} = f(a_n)$ converges to it from any starting value in the interval.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q1', 2)">C) The iteration converges quadratically.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q1', 3)">D) $f$ has at least two fixed points.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l4_q2">
            <div class="quiz-q-text">A fixed point $x^*$ of a differentiable map $f$ has $f'(x^*) = 1.8$. What happens to iterates that start close to $x^*$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q2', 0)">A) They stay exactly where they start.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q2', 1)">B) They converge linearly to $x^*$.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q2', 2)">C) They move away from $x^*$, because $|f'(x^*)| &gt; 1$ makes the fixed point repelling.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q2', 3)">D) They converge quadratically to $x^*$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l4_q3">
            <div class="quiz-q-text">A Schrodinger-Poisson loop oscillates and diverges. Which change most directly restores convergence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q3', 0)">A) Doubling the update step at every iteration.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q3', 1)">B) Starting from a random initial potential.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q3', 2)">C) Removing the convergence tolerance.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l4_q3', 3)">D) Linear mixing with a factor $\beta &lt; 1$, which reduces the effective contraction constant of the iteration.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Sequences Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in recursive sequences and fixed-point iteration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcseque4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CAUCHY SEQUENCES AND COMPLETENESS OF METRIC SPACES (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Cauchy Sequences and Completeness of Metric Spaces (Tier 5)</div>
            <div class="level-subtitle">Sequences whose terms become arbitrarily close to each other without referencing the limit value.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Cauchy Sequences and Completeness of Metric Spaces</h3>
                <p>A Cauchy sequence is one whose terms get arbitrarily close to each other: for every $\epsilon &gt; 0$ there is an $N$ such that $|a_m - a_n| &lt; \epsilon$ for all $m, n &gt; N$. The definition never mentions a limit, which makes it useful when the limit is unknown.</p>
                <p>In the real numbers, a sequence converges if and only if it is Cauchy. This equivalence is another form of completeness. In the rationals, Cauchy sequences can fail to converge, and the real numbers can be built precisely as the completion of the rationals under this definition.</p>
                <ul>
                    <li>Limit-Free Criterion: Testing convergence using only distances between terms.</li><li>Pairwise Closeness: Requiring every pair of late terms, not just consecutive ones, to be close.</li><li>Equivalence in $R$: Using the fact that Cauchy and convergent are the same for real sequences.</li><li>Completion Construction: Seeing the reals as the completion of the rationals by Cauchy sequences.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} (a_n) \text{ Cauchy} \iff \forall \epsilon > 0\ \exists N: \\ m, n > N \implies |a_m - a_n| < \epsilon \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Cauchy Sequences and Completeness of Metric Spaces</h3>
                <p>Consecutive terms getting close is not enough. The harmonic partial sums $H_n = 1 + \frac{1}{2} + \cdots + \frac{1}{n}$ have steps $\frac{1}{n+1}$ that shrink to zero, yet $H_{2n} - H_n \ge \frac{1}{2}$ for every $n$, so the sequence is not Cauchy and diverges.</p>
                <p>A common sufficient test is a geometric bound on steps. If $|a_{n+1} - a_n| \le C r^n$ with $r &lt; 1$, the triangle inequality bounds $|a_m - a_n|$ by a geometric tail $\frac{C r^n}{1 - r}$, which goes to zero, so the sequence is Cauchy.</p>
                <ul>
                    <li>Shrinking Steps Trap: Recognizing that small consecutive steps do not guarantee convergence.</li><li>Harmonic Counterexample: Showing $H_{2n} - H_n \ge \frac{1}{2}$, so harmonic sums are not Cauchy.</li><li>Telescoping Bound: Bounding $|a_m - a_n|$ by summing consecutive differences.</li><li>Geometric Tail Test: Proving the Cauchy property from steps bounded by $C r^n$ with $r &lt; 1$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{aligned} |a_m - a_n| &\le \sum_{k=n}^{m-1} |a_{k+1} - a_k| \\ &\le \sum_{k=n}^{\infty} C r^k = \frac{C\,r^n}{1 - r} \to 0 \end{aligned}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Cauchy Sequences and Completeness of Metric Spaces</h3>
                <p>Iterative solvers cannot test convergence against the true solution, because that solution is what they are computing. They check instead whether successive iterates are close, which is a Cauchy-style criterion in practical form.</p>
                <p>The harmonic counterexample warns why a small last step can mislead. Robust solvers combine the update-size check with a residual check, confirming that the equations are actually satisfied, before declaring convergence.</p>
                <ul>
                    <li>Update-Norm Stopping: Stopping when the norm of the latest update falls below a tolerance.</li><li>Unknown Limits: Testing convergence without access to the exact solution.</li><li>Stagnation Risk: Recognizing that slow, shrinking updates can mimic convergence.</li><li>Residual Cross-Check: Pairing the update check with a residual check on the equations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \|x^{(k+1)} - x^{(k)}\| < \epsilon_{\text{upd}} \\ \|F(x^{(k+1)})\| < \epsilon_{\text{res}} \implies \text{accept } x^{(k+1)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Sequence Convergence & Recurrence Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying sequence limits, epsilon-N proofs, monotonic sequence theorem, and recurrence relations conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iteration Steps n</span><span class="ctrl-val" id="calculussequences_l5_c1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l5_c1" min="1" max="100" step="1" value="20" oninput="document.getElementById('calculussequences_l5_c1_val').innerText = this.value + ''; updateLab_calculussequences_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contraction Ratio r</span><span class="ctrl-val" id="calculussequences_l5_c2_val">0.7</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l5_c2" min="0.1" max="1.5" step="0.05" value="0.7" oninput="document.getElementById('calculussequences_l5_c2_val').innerText = this.value + ''; updateLab_calculussequences_5();">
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
                <div class="ro-label">Sequence Element a_n</div>
                <div class="ro-val" id="calculussequences_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculussequences_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculussequences_l5_q1">
            <div class="quiz-q-text">What is the main practical advantage of the Cauchy criterion over the $\epsilon$-$N$ limit definition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q1', 0)">A) It proves convergence without needing to know the limit.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q1', 1)">B) It only applies to increasing sequences.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q1', 2)">C) It gives the exact value of the limit.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q1', 3)">D) It works in the rational numbers but not in the reals.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l5_q2">
            <div class="quiz-q-text">The harmonic partial sums $H_n$ have steps $\frac{1}{n+1}$ that go to zero. Why are they still not a Cauchy sequence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q2', 0)">A) Because the steps are negative.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q2', 1)">B) Because $H_{2n} - H_n \ge \frac{1}{2}$ for every $n$, so late terms are not all close to each other.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q2', 2)">C) Because $H_n$ is decreasing.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q2', 3)">D) Because the terms are irrational.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l5_q3">
            <div class="quiz-q-text">Why do robust nonlinear solvers check the residual $\|F(x)\|$ in addition to the size of the last update?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q3', 0)">A) Because residual checks remove the need for a tolerance.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q3', 1)">B) Because the residual is cheaper to compute than the update.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q3', 2)">C) Because small updates alone can occur during slow stagnation, so the residual confirms the equations are actually satisfied.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l5_q3', 3)">D) Because the update size is always zero at convergence.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Sequences Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in cauchy sequences and completeness of metric spaces and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcseque5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SUBSEQUENCES AND THE BOLZANO-WEIERSTRASS THEOREM (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Subsequences and the Bolzano-Weierstrass Theorem (Tier 6)</div>
            <div class="level-subtitle">Every bounded sequence contains a convergent subsequence: the pillar of compact analysis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Subsequences and the Bolzano-Weierstrass Theorem</h3>
                <p>A subsequence picks infinitely many terms of a sequence in their original order, $a_{n_1}, a_{n_2}, \dots$ with $n_1 &lt; n_2 &lt; \cdots$. If a sequence converges, every subsequence converges to the same limit. So finding two subsequences with different limits proves divergence.</p>
                <p>The Bolzano-Weierstrass theorem states that every bounded sequence of real numbers has a convergent subsequence. Even a wildly oscillating bounded sequence must cluster somewhere, and this is the basic compactness fact behind much of real analysis.</p>
                <ul>
                    <li>Order-Preserving Selection: Choosing infinitely many terms with strictly increasing indices.</li><li>Inherited Limits: Every subsequence of a convergent sequence has the same limit.</li><li>Divergence Test: Proving divergence with two subsequences that have different limits.</li><li>Bounded Implies Clustering: Guaranteeing a convergent subsequence for every bounded sequence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |a_n| \le M \ \ \forall n \implies \exists\, n_1 < n_2 < \cdots \\ \text{with } a_{n_k} \to L \in [-M, M] \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Subsequences and the Bolzano-Weierstrass Theorem</h3>
                <p>The proof uses repeated bisection. Split the bounding interval in half and keep a half that contains infinitely many terms. Repeating this gives nested intervals whose lengths $\frac{2M}{2^k}$ shrink to zero, and picking one term from each gives a convergent subsequence.</p>
                <p>Subsequential limits describe long-run behavior. The largest and smallest of them are the limit superior and limit inferior. A bounded sequence converges exactly when $\limsup a_n = \liminf a_n$. For $(-1)^n\left(1 + \frac{1}{n}\right)$, the even terms go to $1$ and the odd terms go to $-1$.</p>
                <ul>
                    <li>Bisection Argument: Halving the interval and keeping a half with infinitely many terms.</li><li>Nested Intervals: Shrinking interval lengths $\frac{2M}{2^k}$ to pin down a single limit point.</li><li>$\limsup$ and $\liminf$: Taking the largest and smallest subsequential limits.</li><li>Convergence Test: A bounded sequence converges if and only if $\limsup a_n = \liminf a_n$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_n = (-1)^n\left(1 + \tfrac{1}{n}\right):\ a_{2k} \to 1,\ a_{2k+1} \to -1 \\ \limsup a_n = 1 \neq -1 = \liminf a_n \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Subsequences and the Bolzano-Weierstrass Theorem</h3>
                <p>Optimization and fitting algorithms often produce bounded iterates that are not guaranteed to converge as a whole. Bolzano-Weierstrass guarantees that some subsequence converges, which is why convergence theorems for these methods are often stated in terms of limit points.</p>
                <p>In practice, a parameter sweep or Monte Carlo run that settles into two or more alternating values is showing distinct subsequential limits. Reporting $\limsup$ and $\liminf$, or the worst-case bound, is more honest than averaging values that never settle.</p>
                <ul>
                    <li>Bounded Iterates: Using physical bounds on parameters to guarantee limit points exist.</li><li>Limit-Point Guarantees: Reading algorithm convergence results stated for subsequences.</li><li>Oscillating Solutions: Recognizing period-2 behavior as two distinct subsequential limits.</li><li>Worst-Case Reporting: Reporting $\limsup$ values instead of averages for non-converging metrics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} p^{(k)} \in [p_{\min}, p_{\max}] \implies p^{(k_j)} \to p^{\dagger} \\ \text{report } \limsup_{k} J(p^{(k)}) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Sequence Convergence & Recurrence Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying sequence limits, epsilon-N proofs, monotonic sequence theorem, and recurrence relations conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iteration Steps n</span><span class="ctrl-val" id="calculussequences_l6_c1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l6_c1" min="1" max="100" step="1" value="20" oninput="document.getElementById('calculussequences_l6_c1_val').innerText = this.value + ''; updateLab_calculussequences_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contraction Ratio r</span><span class="ctrl-val" id="calculussequences_l6_c2_val">0.7</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l6_c2" min="0.1" max="1.5" step="0.05" value="0.7" oninput="document.getElementById('calculussequences_l6_c2_val').innerText = this.value + ''; updateLab_calculussequences_6();">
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
                <div class="ro-label">Sequence Element a_n</div>
                <div class="ro-val" id="calculussequences_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculussequences_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculussequences_l6_q1">
            <div class="quiz-q-text">What does the Bolzano-Weierstrass theorem guarantee?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q1', 0)">A) Every monotonic sequence is bounded.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q1', 1)">B) Every subsequence of a divergent sequence diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q1', 2)">C) Every sequence converges.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q1', 3)">D) Every bounded sequence of real numbers has a convergent subsequence.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l6_q2">
            <div class="quiz-q-text">For $a_n = (-1)^n\left(1 + \frac{1}{n}\right)$, what are $\limsup a_n$ and $\liminf a_n$, and does the sequence converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q2', 0)">A) $\limsup = 1$ and $\liminf = -1$; it diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q2', 1)">B) $\limsup = 2$ and $\liminf = -2$; it diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q2', 2)">C) $\limsup = \liminf = 1$; it converges to $1$.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q2', 3)">D) $\limsup = \liminf = 0$; it converges to $0$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l6_q3">
            <div class="quiz-q-text">An optimizer's bounded parameter iterates alternate between two values and never settle. What is the most accurate description?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q3', 0)">A) The iterates converge to the average of the two values.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q3', 1)">B) The iterates have two distinct subsequential limits, so the sequence diverges even though it is bounded.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q3', 2)">C) Bounded iterates must converge, so this cannot happen.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l6_q3', 3)">D) The iterates are a Cauchy sequence.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Sequences Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in subsequences and the bolzano-weierstrass theorem and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcseque6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: NEWTON-RAPHSON ITERATION IN TCAD NON-LINEAR POISSON SOLVERS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Newton-Raphson Iteration in TCAD Non-Linear Poisson Solvers (Tier 7)</div>
            <div class="level-subtitle">Iterative sequence convergence solving electrostatic potential in sub-2nm transistor channels.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Newton-Raphson Iteration in TCAD Non-Linear Poisson Solvers</h3>
                <p>The nonlinear Poisson equation for a transistor channel couples the electrostatic potential to carrier densities that depend exponentially on that potential. Discretized on a mesh, it becomes a large system $F(\phi) = 0$ that must be solved iteratively.</p>
                <p>Newton-Raphson generates the sequence $\phi^{(k+1)} = \phi^{(k)} - J^{-1} F(\phi^{(k)})$, where $J$ is the Jacobian. Each step solves a linearized system, and the solution is the limit of this sequence. So the convergence theory of sequences applies directly to whether the simulation finishes.</p>
                <ul>
                    <li>Exponential Coupling: Linking potential to carrier density through Boltzmann factors $e^{q\phi/kT}$.</li><li>Discrete System: Turning the PDE into $F(\phi) = 0$ on a device mesh.</li><li>Newton Sequence: Generating iterates by solving the linearized system $J\,\delta = -F$.</li><li>Solution as Limit: Identifying the simulated potential as the limit of the Newton sequence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \nabla \cdot (\varepsilon \nabla \phi) = -q\left(p - n + N_D^+ - N_A^-\right) \\ n = n_i\,e^{q(\phi - \phi_n)/kT} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Newton-Raphson Iteration in TCAD Non-Linear Poisson Solvers</h3>
                <p>Near a solution with a nonsingular Jacobian, Newton's method converges quadratically: the new error is roughly a constant times the square of the old one, so the number of correct digits about doubles each step. That is far faster than the linear rate of the fixed-point iterations in Level 4.</p>
                <p>Quadratic convergence is only local. Far from the solution, the exponential carrier terms can make a full Newton step overshoot by many thermal voltages. Damped Newton limits the step, and bias ramping walks the solution from an easy bias point to the target through a sequence of nearby problems.</p>
                <ul>
                    <li>Quadratic Rate: Squaring the error each step near a nonsingular solution.</li><li>Digit Doubling: Roughly doubling the number of correct digits per iteration.</li><li>Local Basin: Recognizing that quadratic convergence holds only close to the solution.</li><li>Damping and Ramping: Limiting step size and stepping the bias to stay inside the basin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \|e^{(k+1)}\| \le C\,\|e^{(k)}\|^2 \\ \phi^{(k+1)} = \phi^{(k)} - \lambda_k\, J^{-1} F(\phi^{(k)}),\ \ 0 < \lambda_k \le 1 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Newton-Raphson Iteration in TCAD Non-Linear Poisson Solvers</h3>
                <p>In production TCAD for sub-2nm gate-all-around devices, nonconvergence costs real compute time. Engineers monitor the Newton sequence directly: the potential update norm should shrink quadratically, and stalling or oscillation signals a bad initial guess, a poor mesh, or a bias step that is too large.</p>
                <p>Typical stopping rules require the potential update to fall below about $10^{-6}$ times the thermal voltage and the residual current to fall below a set fraction of the terminal current. Reaching both within a handful of iterations at each bias point confirms the solution before threshold voltage and leakage are extracted.</p>
                <ul>
                    <li>Update Monitoring: Tracking the update norm at each step to confirm quadratic decay.</li><li>Failure Signatures: Reading stalls and oscillations as signs of bad guesses, meshes, or bias steps.</li><li>Thermal-Voltage Tolerance: Scaling the potential tolerance to $kT/q$.</li><li>Qualified Extraction: Extracting threshold voltage and leakage only from converged solutions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \max_i |\delta\phi_i^{(k)}| < 10^{-6}\,\frac{kT}{q} \\ \frac{\|R_I^{(k)}\|}{|I_{\text{term}}|} < 10^{-8} \implies \text{converged} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Sequence Convergence & Recurrence Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying sequence limits, epsilon-N proofs, monotonic sequence theorem, and recurrence relations conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iteration Steps n</span><span class="ctrl-val" id="calculussequences_l7_c1_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l7_c1" min="1" max="100" step="1" value="20" oninput="document.getElementById('calculussequences_l7_c1_val').innerText = this.value + ''; updateLab_calculussequences_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contraction Ratio r</span><span class="ctrl-val" id="calculussequences_l7_c2_val">0.7</span></div>
                    <input type="range" class="ctrl-slider" id="calculussequences_l7_c2" min="0.1" max="1.5" step="0.05" value="0.7" oninput="document.getElementById('calculussequences_l7_c2_val').innerText = this.value + ''; updateLab_calculussequences_7();">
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
                <div class="ro-label">Sequence Element a_n</div>
                <div class="ro-val" id="calculussequences_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Convergence Status</div>
                <div class="ro-val" id="calculussequences_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculussequences_l7_q1">
            <div class="quiz-q-text">Near a solution with a nonsingular Jacobian, how fast does the Newton-Raphson sequence for the discretized Poisson equation converge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q1', 0)">A) It never converges, because the equation is nonlinear.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q1', 1)">B) Linearly, with the error shrinking by a fixed factor each step.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q1', 2)">C) Quadratically, with the error roughly squared and the correct digits about doubling each step.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q1', 3)">D) Sublinearly, like the harmonic partial sums.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l7_q2">
            <div class="quiz-q-text">Why do device simulators use damped Newton steps ($\lambda_k &lt; 1$) and bias ramping?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q2', 0)">A) To turn quadratic convergence into linear convergence on purpose.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q2', 1)">B) Because the Jacobian is always singular.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q2', 2)">C) To make each iteration cheaper.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q2', 3)">D) Because quadratic convergence is only local, and the exponential carrier terms can make full steps from a poor starting point overshoot and diverge.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculussequences_l7_q3">
            <div class="quiz-q-text">A TCAD run shows potential-update norms of $10^{-1}$, $10^{-2}$, $10^{-4}$, $10^{-8}$ over four Newton iterations at one bias point. What does this indicate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q3', 0)">A) The iteration has entered the quadratic convergence regime, since the error exponent roughly doubles each step.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q3', 1)">B) The iteration is converging linearly with ratio $0.1$.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q3', 2)">C) The mesh must be refined before continuing.</button>                <button class="quiz-option" onclick="checkQuiz('calculussequences_l7_q3', 3)">D) The iteration is diverging.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculussequences_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Sequences Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in newton-raphson iteration in tcad non-linear poisson solvers and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcseque7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Discrete Sequences & Asymptotics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-SEQUENCES-L1-00000000-VERIFIED</div>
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
    "calculussequences_l1_q1": {
        "correct": 0,
        "exp": "The definition fixes $\\epsilon$ first, then asks for a cutoff $N$ that may depend on it. Every term past $N$ must satisfy $|a_n - L| < \\epsilon$. No term ever has to equal $L$, and a single $N$ for all $\\epsilon$ would only work for eventually constant sequences."
    },
    "calculussequences_l1_q2": {
        "correct": 1,
        "exp": "The error is $|a_n - 3| = \\frac{5}{n+2}$, which is less than $\\frac{5}{n}$. Requiring $\\frac{5}{n} < \\epsilon$ gives $n > \\frac{5}{\\epsilon}$, so $N = \\left\\lceil \\frac{5}{\\epsilon} \\right\\rceil$ works. A constant $N$ such as $3$ cannot work for every $\\epsilon$."
    },
    "calculussequences_l1_q3": {
        "correct": 2,
        "exp": "The stopping tolerance is the engineering counterpart of $\\epsilon$. The number of iterations needed to meet it plays the role of $N$, and the converged threshold voltage is the limit $L$."
    },
    "calculussequences_l2_q1": {
        "correct": 3,
        "exp": "The quotient law requires $a_n$ and $b_n$ to converge and $\\lim b_n$ to be nonzero. Monotonicity and relative size are irrelevant, and boundedness alone does not give convergence."
    },
    "calculussequences_l2_q2": {
        "correct": 0,
        "exp": "Because $|\\sin n| \\le 1$, the term sits between $-\\frac{1}{n}$ and $\\frac{1}{n}$. Both bounds go to $0$, so the squeeze theorem gives a limit of $0$. The quotient law fails here because $\\sin n$ itself does not converge."
    },
    "calculussequences_l2_q3": {
        "correct": 1,
        "exp": "Dividing numerator and denominator by $n^2$ gives $\\frac{2 + 5/n}{7 - 3/n^2}$. The extra terms vanish, so the limit is $\\frac{2}{7}$."
    },
    "calculussequences_l3_q1": {
        "correct": 2,
        "exp": "The proof takes the supremum of the terms as the limit, which requires completeness. In the rationals, the decimal truncations of $\\sqrt{2}$ are increasing and bounded, but their supremum $\\sqrt{2}$ is not rational."
    },
    "calculussequences_l3_q2": {
        "correct": 3,
        "exp": "Induction shows the sequence is increasing and bounded by $2$, so a limit exists by the Monotonic Sequence Theorem. Then $L = \\sqrt{2 + L}$ gives $L^2 - L - 2 = 0$, with roots $2$ and $-1$. Only $L = 2$ is consistent with positive terms."
    },
    "calculussequences_l3_q3": {
        "correct": 0,
        "exp": "Each step closes a fraction $\\gamma$ of the remaining gap, so $t_k$ increases and stays below $t_{\\text{sat}}$. A monotone bounded sequence converges, and the fixed point of the recursion is $t_{\\text{sat}}$."
    },
    "calculussequences_l4_q1": {
        "correct": 1,
        "exp": "A contraction on a complete space, such as a closed interval it maps into itself, has a unique fixed point, and iteration converges to it from any starting point. The rate is linear with ratio $k$, not quadratic."
    },
    "calculussequences_l4_q2": {
        "correct": 2,
        "exp": "Near $x^*$, the error is multiplied by about $f'(x^*)$ each step. With $|f'(x^*)| = 1.8 > 1$ the error grows, so the fixed point repels nearby iterates."
    },
    "calculussequences_l4_q3": {
        "correct": 3,
        "exp": "Damped mixing replaces the update with $(1 - \\beta)\\,\\phi_n + \\beta\\, G(\\phi_n)$. For suitable $\\beta$ this makes the combined map a contraction, at the cost of slower convergence."
    },
    "calculussequences_l5_q1": {
        "correct": 0,
        "exp": "The Cauchy condition uses only distances between terms, so it can establish convergence when the limit is unknown. In the reals it is equivalent to convergence, while in the rationals Cauchy sequences may fail to converge."
    },
    "calculussequences_l5_q2": {
        "correct": 1,
        "exp": "$H_{2n} - H_n$ is a sum of $n$ terms, each at least $\\frac{1}{2n}$, so it is at least $\\frac{1}{2}$. The Cauchy condition needs all pairs of late terms to be close, and that fails here, so $H_n$ diverges."
    },
    "calculussequences_l5_q3": {
        "correct": 2,
        "exp": "Small steps resemble the Cauchy condition but do not prove convergence, as the harmonic sums show. Checking the residual confirms that the iterate actually solves $F(x) = 0$ to the required tolerance."
    },
    "calculussequences_l6_q1": {
        "correct": 3,
        "exp": "Bolzano-Weierstrass says boundedness alone guarantees a convergent subsequence. The full sequence may still diverge, and divergent sequences can have convergent subsequences, as $(-1)^n$ does."
    },
    "calculussequences_l6_q2": {
        "correct": 0,
        "exp": "The even-indexed terms $1 + \\frac{1}{2k}$ go to $1$ and the odd-indexed terms go to $-1$. These are the largest and smallest subsequential limits, and since they differ, the sequence diverges."
    },
    "calculussequences_l6_q3": {
        "correct": 1,
        "exp": "Bounded sequences need not converge. Bolzano-Weierstrass only promises convergent subsequences, and here the even and odd iterates approach different values, so the full sequence has no limit."
    },
    "calculussequences_l7_q1": {
        "correct": 2,
        "exp": "Newton's method satisfies $\\|e_{k+1}\\| \\le C\\,\\|e_k\\|^2$ close to a nonsingular solution. Squaring the error roughly doubles the correct digits per step, which is much faster than the linear rate of contraction mappings."
    },
    "calculussequences_l7_q2": {
        "correct": 3,
        "exp": "Newton converges quadratically only inside a basin around the solution. Damping limits step size, and bias ramping supplies good starting points from nearby solved problems, keeping the sequence inside that basin."
    },
    "calculussequences_l7_q3": {
        "correct": 0,
        "exp": "Going from $10^{-2}$ to $10^{-4}$ to $10^{-8}$ squares the error at each step, which is the quadratic signature of Newton's method near a solution. The bias point should meet its tolerance in about one more iteration."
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
        "title": "Sequences Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in definition and formal limit of a sequence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Sequences Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in limit laws and squeeze theorem for sequences and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Sequences Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the monotonic sequence theorem (mst) and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Sequences Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in recursive sequences and fixed-point iteration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Sequences Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in cauchy sequences and completeness of metric spaces and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Sequences Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in subsequences and the bolzano-weierstrass theorem and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Sequences Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in newton-raphson iteration in tcad non-linear poisson solvers and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcseque' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-SEQUENCES-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculussequences_1() {

                var v1 = parseFloat(document.getElementById('calculussequences_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculussequences_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculussequences_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculussequences_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculussequences_2() {

                var v1 = parseFloat(document.getElementById('calculussequences_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculussequences_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculussequences_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculussequences_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculussequences_3() {

                var v1 = parseFloat(document.getElementById('calculussequences_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculussequences_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculussequences_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculussequences_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculussequences_4() {

                var v1 = parseFloat(document.getElementById('calculussequences_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculussequences_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculussequences_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculussequences_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculussequences_5() {

                var v1 = parseFloat(document.getElementById('calculussequences_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculussequences_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculussequences_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculussequences_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculussequences_6() {

                var v1 = parseFloat(document.getElementById('calculussequences_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculussequences_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculussequences_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculussequences_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculussequences_7() {

                var v1 = parseFloat(document.getElementById('calculussequences_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculussequences_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculussequences_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculussequences_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculussequences_1();
    updateLab_calculussequences_2();
    updateLab_calculussequences_3();
    updateLab_calculussequences_4();
    updateLab_calculussequences_5();
    updateLab_calculussequences_6();
    updateLab_calculussequences_7();
    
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
