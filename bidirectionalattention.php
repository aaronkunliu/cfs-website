<?php
// CFS Bidirectional Attention
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Bidirectional Attention | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Bidirectional Attention: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Tokens may attend to both earlier and later tokens, enabling deep semantic understanding of complete inputs.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/bidirectionalattention.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Bidirectional Attention | CFS Masterclasses">
    <meta property="og:description" content="Tokens may attend to both earlier and later tokens, enabling deep semantic understanding of complete inputs.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/bidirectionalattention.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/bidirectionalattention.php" style="color: #76b900; font-weight: 700;">Bidirectional Attention <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS Attention Masterclass • 7 Academic Tiers
    </div>
    <h1>Bidirectional Attention</h1>
    <p>Tokens may attend to both earlier and later tokens, enabling deep semantic understanding of complete inputs.</p>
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

<!-- LEVEL 1: UNMASKED ATTENTION & FULL CONTEXT RECEPTIVITY (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Unmasked Attention & Full Context Receptivity (Tier 1)</div>
            <div class="level-subtitle">Enabling every position to attend to all past, present, and future tokens simultaneously.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of Unmasked Attention & Full Context Receptivity</h3>
                <p>Bidirectional attention allows every token position to attend to every other position in the input sequence, both earlier and later, in contrast to the causal masking an autoregressive decoder applies to restrict each position to only its preceding context.</p>
                <p>This full receptivity directly benefits any task where understanding a token's meaning genuinely depends on later context, since a word's correct interpretation can hinge on a disambiguating phrase appearing after it in the sentence, information a causally-masked model would never be permitted to access when encoding that earlier token.</p>
                <ul>
                    <li><strong>Unrestricted Attention Scope:</strong> Every position attends to every other position regardless of order, unlike causal masking which restricts attention to only preceding context.</li><li><strong>Later-Context Disambiguation Benefit:</strong> Full receptivity directly helps tasks where a token's correct interpretation depends on a disambiguating phrase appearing later in the sequence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attention}(i,j) \text{ defined } \forall i,j, \quad \text{vs causal: Attention}(i,j) = 0 \text{ for } j > i$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Unmasked Attention & Full Context Receptivity</h3>
                <p>Implementing bidirectional attention requires omitting the triangular causal mask applied in the attention score computation, allowing the softmax normalization to distribute attention weight across the full sequence rather than only the causally valid subset of positions an autoregressive model would retain.</p>
                <p>This omission has a direct computational consequence: bidirectional attention cannot be computed incrementally token-by-token the way causal attention supports through key-value caching during generation, since every position's representation depends on the full sequence being available simultaneously, requiring the entire input to be processed in one pass rather than extended progressively.</p>
                <ul>
                    <li><strong>Mask Omission Mechanism:</strong> Bidirectional attention omits the triangular causal mask, letting softmax distribute weight across the full sequence rather than only the causally valid subset.</li><li><strong>Incompatibility With Incremental Generation:</strong> Unlike causal attention's key-value caching, bidirectional attention requires the full sequence simultaneously, since every position depends on the whole input at once.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\alpha_{ij} = \text{softmax}_j\left(\frac{q_i \cdot k_j}{\sqrt{d_k}}\right), \quad \text{no causal mask restricting } j$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Unmasked Attention & Full Context Receptivity</h3>
                <p>Production deployment of bidirectional attention models scales attention computation cost quadratically with sequence length just as causal attention does, but without the ability to cache and reuse previously computed key-value pairs across incremental generation steps that causal models exploit to amortize this cost during autoregressive decoding.</p>
                <p>Automotive and general production applications deploying bidirectional encoders for tasks like classification or extraction specifically benefit from this architecture's single-pass efficiency for fixed-length input processing, since the full-sequence requirement that prevents incremental generation caching is simply irrelevant for tasks that process a complete input once rather than generating output progressively token by token.</p>
                <ul>
                    <li><strong>Quadratic Cost Without Caching Benefit:</strong> Attention cost scales quadratically with sequence length like causal attention, but without the key-value caching benefit causal models exploit during incremental generation.</li><li><strong>Single-Pass Task Fit:</strong> Bidirectional encoders benefit production applications processing a complete fixed-length input once, since the caching limitation is irrelevant when no progressive token-by-token generation occurs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{bidirectional}} = O(n^2), \quad \text{no caching benefit, but irrelevant for single-pass fixed-input tasks}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Bidirectional MLM & [CLS] Pooling Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying unmasked full attention, BERT representations, and bidirectional contextualization workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Sequence Length (N)</span><span class="ctrl-val" id="bidirectionalattention_l1_c1_val">128tokens</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l1_c1" min="32" max="512" step="32" value="128" oninput="document.getElementById('bidirectionalattention_l1_c1_val').innerText = this.value + 'tokens'; updateLab_bidirectionalattention_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Masking Ratio (%)</span><span class="ctrl-val" id="bidirectionalattention_l1_c2_val">15%</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l1_c2" min="5" max="30" step="1" value="15" oninput="document.getElementById('bidirectionalattention_l1_c2_val').innerText = this.value + '%'; updateLab_bidirectionalattention_1();">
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
                <div class="ro-label">Bidirectional Context Receptivity</div>
                <div class="ro-val" id="bidirectionalattention_l1_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Masked Token Reconstruction Loss</div>
                <div class="ro-val" id="bidirectionalattention_l1_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l1_q1">
            <div class="quiz-q-text">Why does bidirectional attention specifically benefit tasks where a word's correct interpretation depends on a disambiguating phrase appearing later in the sentence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q1', 0)">A) Full receptivity lets every position attend to the entire sequence including later tokens, unlike causally-masked attention which cannot access that later context</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q1', 1)">B) Causally-masked attention always has equal access to later context as bidirectional attention does</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q1', 2)">C) Disambiguating phrases appearing later in a sentence never actually affect how an earlier word should be interpreted</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q1', 3)">D) Bidirectional attention restricts each position to only its preceding context, identical to causal masking</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l1_q2">
            <div class="quiz-q-text">Why can't bidirectional attention be computed incrementally token-by-token using key-value caching the way causal attention supports during generation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q2', 0)">A) Every position's representation depends on the full sequence being available simultaneously, requiring the entire input processed in one pass</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q2', 1)">B) Bidirectional attention always supports exactly the same incremental key-value caching that causal attention supports</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q2', 2)">C) Key-value caching has no relationship to whether an attention mechanism is causal or bidirectional</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q2', 3)">D) The full sequence being available simultaneously has no bearing on whether incremental computation is possible</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l1_q3">
            <div class="quiz-q-text">Why is the lack of incremental generation caching irrelevant for production tasks that process a complete fixed-length input once?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q3', 0)">A) The caching limitation only matters for progressive token-by-token generation, which simply does not occur in single-pass classification or extraction tasks</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q3', 1)">B) Incremental caching always matters equally regardless of whether a task generates text progressively or processes a fixed input</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q3', 2)">C) Fixed-input tasks like classification always require exactly the same incremental generation process text generation uses</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l1_q3', 3)">D) The caching limitation affects every type of production task equally, with no distinction based on task type</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Bidirectional Attention Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in unmasked attention & full context receptivity and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbidirattn1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MASKED LANGUAGE MODELING OBJECTIVES (MLM) (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Masked Language Modeling Objectives (MLM) (Tier 2)</div>
            <div class="level-subtitle">Training bidirectional encoders by predicting randomly masked tokens (BERT / RoBERTa).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Masked Language Modeling Objectives (MLM)</h3>
                <p>Masked language modeling trains a bidirectional model by randomly replacing a subset of input tokens with a special mask placeholder and training the model to predict the original token at each masked position using the surrounding bidirectional context.</p>
                <p>This objective specifically requires bidirectional attention to be meaningful, since predicting a masked token from context on both sides is precisely the task causal, left-to-right attention cannot support, making MLM and bidirectional architecture a co-dependent pairing rather than two independently chosen design decisions.</p>
                <ul>
                    <li><strong>Mask-and-Predict Training Mechanism:</strong> A subset of input tokens is replaced with a mask placeholder, and the model trains to predict the original token using surrounding bidirectional context.</li><li><strong>Co-Dependent Architecture-Objective Pairing:</strong> Predicting from context on both sides is precisely what causal attention cannot support, making MLM and bidirectional architecture mutually dependent, not independently chosen.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L}_{\text{MLM}} = -\sum_{i \in \text{masked}} \log P(x_i \mid x_{\setminus \text{masked}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Masked Language Modeling Objectives (MLM)</h3>
                <p>Implementing MLM requires selecting what fraction of tokens to mask during each training example, with this masking rate directly controlling the difficulty of the prediction task, since masking too few tokens makes the objective trivially easy while masking too many removes so much context that even genuinely informative surrounding tokens become unavailable.</p>
                <p>A commonly used masking rate near 15 percent represents an empirically validated balance point rather than a theoretically derived optimum, meaning implementations adapting MLM to new domains or languages should validate this rate specifically for their data rather than assuming the rate validated on one training corpus transfers unchanged to a different one.</p>
                <ul>
                    <li><strong>Masking-Rate Difficulty Control:</strong> Masking rate directly controls prediction task difficulty; too few masked tokens trivializes the task, too many removes context needed for genuinely informative prediction.</li><li><strong>Empirically-Validated, Not Theoretically-Derived Rate:</strong> The common ~15% rate is an empirical balance point, requiring re-validation for new domains or languages rather than assuming direct transfer from the original training corpus.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MaskRate}_{\text{optimal}} \text{ empirically validated per corpus}, \text{ not assumed to transfer at } \sim15\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Masked Language Modeling Objectives (MLM)</h3>
                <p>Production MLM pre-training at scale requires processing enormous volumes of unlabeled text, since the masking-and-prediction objective generates its own training signal from raw text without requiring human-annotated labels, making MLM pre-training compute-bound by available text volume and processing throughput rather than annotation availability.</p>
                <p>Domain-specific MLM applications, such as adapting a general-purpose bidirectional encoder to a specialized domain like legal or medical text, typically continue MLM pre-training on domain-specific text before fine-tuning on the actual downstream task, since this continued pre-training step lets the model's bidirectional representations absorb domain-specific vocabulary and phrasing patterns that the original general-domain pre-training corpus never exposed it to.</p>
                <ul>
                    <li><strong>Self-Supervised Scale Advantage:</strong> MLM generates its own training signal from raw text without human annotation, making pre-training compute-bound by text volume and throughput rather than annotation availability.</li><li><strong>Domain-Adaptation Continued Pre-Training:</strong> Continuing MLM pre-training on domain-specific text before fine-tuning lets representations absorb specialized vocabulary the original general-domain corpus never exposed the model to.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DomainAdaptation}: \text{Pre-train}_{\text{general}} \to \text{Continue MLM}_{\text{domain-specific}} \to \text{Fine-tune}_{\text{task}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Bidirectional MLM & [CLS] Pooling Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying unmasked full attention, BERT representations, and bidirectional contextualization workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Sequence Length (N)</span><span class="ctrl-val" id="bidirectionalattention_l2_c1_val">128tokens</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l2_c1" min="32" max="512" step="32" value="128" oninput="document.getElementById('bidirectionalattention_l2_c1_val').innerText = this.value + 'tokens'; updateLab_bidirectionalattention_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Masking Ratio (%)</span><span class="ctrl-val" id="bidirectionalattention_l2_c2_val">15%</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l2_c2" min="5" max="30" step="1" value="15" oninput="document.getElementById('bidirectionalattention_l2_c2_val').innerText = this.value + '%'; updateLab_bidirectionalattention_2();">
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
                <div class="ro-label">Bidirectional Context Receptivity</div>
                <div class="ro-val" id="bidirectionalattention_l2_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Masked Token Reconstruction Loss</div>
                <div class="ro-val" id="bidirectionalattention_l2_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l2_q1">
            <div class="quiz-q-text">Why is MLM and bidirectional architecture described as a co-dependent pairing rather than two independently chosen design decisions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q1', 0)">A) Predicting a masked token from context on both sides is precisely the task causal, left-to-right attention cannot support</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q1', 1)">B) MLM objectives work equally well with causal, left-to-right attention as they do with bidirectional attention</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q1', 2)">C) Bidirectional architecture and MLM objectives have no actual relationship to each other in model design</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q1', 3)">D) Causal attention is always better suited to masked token prediction than bidirectional attention is</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l2_q2">
            <div class="quiz-q-text">Why should implementations adapting MLM to a new domain or language validate the masking rate specifically rather than assuming the commonly-used ~15% rate transfers unchanged?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q2', 0)">A) The commonly used rate represents an empirically validated balance point for the original corpus, not a theoretically derived universal optimum</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q2', 1)">B) The 15% masking rate is mathematically proven to be optimal for any possible training corpus or language</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q2', 2)">C) Masking rate has no actual effect on the difficulty or effectiveness of the MLM prediction task</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q2', 3)">D) Every language and domain always produces identical optimal masking rates regardless of their specific characteristics</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l2_q3">
            <div class="quiz-q-text">Why does domain-specific MLM adaptation typically continue pre-training on domain text before fine-tuning on the downstream task?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q3', 0)">A) Continued pre-training lets representations absorb domain-specific vocabulary and phrasing the original general-domain corpus never exposed the model to</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q3', 1)">B) Fine-tuning alone on the downstream task always fully captures any domain-specific vocabulary without any additional pre-training step</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q3', 2)">C) Domain-specific vocabulary and phrasing patterns are always already fully present in any general-domain pre-training corpus</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l2_q3', 3)">D) Continued pre-training on domain text provides no additional benefit beyond what direct fine-tuning alone would achieve</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Bidirectional Attention Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in masked language modeling objectives (mlm) and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbidirattn2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: BIDIRECTIONAL VS AUTOREGRESSIVE INFORMATION BANDWIDTH (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Bidirectional vs Autoregressive Information Bandwidth (Tier 3)</div>
            <div class="level-subtitle">Why bidirectional encoders outperform unidirectional models on classification and parsing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of Bidirectional vs Autoregressive Information Bandwidth</h3>
                <p>Bidirectional models receive strictly more contextual information per token during both training and encoding than an autoregressive model restricted to leftward context alone, since every position can condition on the entire sequence rather than only the portion preceding it.</p>
                <p>This information bandwidth advantage comes with a corresponding limitation: bidirectional models cannot generate text autoregressively in the conventional sense, since generating the next token requires the model to not yet know what comes after it, a fundamental incompatibility between bidirectional context access and left-to-right sequential text generation.</p>
                <ul>
                    <li><strong>Strictly Greater Per-Token Context:</strong> Bidirectional models condition on the entire sequence per token, more contextual information than autoregressive models restricted to leftward context alone.</li><li><strong>Fundamental Generation Incompatibility:</strong> Bidirectional context access is fundamentally incompatible with left-to-right text generation, since generating the next token requires not yet knowing what comes after it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Context}_{\text{bidirectional}}(i) = \{1, \ldots, n\} \setminus \{i\} \supset \text{Context}_{\text{autoregressive}}(i) = \{1, \ldots, i-1\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Bidirectional vs Autoregressive Information Bandwidth</h3>
                <p>Quantifying the information bandwidth difference between architectures requires measuring downstream task performance on benchmarks specifically sensitive to bidirectional context, such as tasks requiring resolution of a pronoun's referent that appears later in the sentence, since this performance gap on context-sensitive tasks provides empirical evidence for the bandwidth advantage beyond the architectural argument alone.</p>
                <p>Implementing a fair comparison between bidirectional and autoregressive models on such benchmarks requires controlling for other confounding differences like parameter count and pre-training data volume, since a naive comparison attributing any performance gap entirely to architecture would conflate the genuine bidirectional-context benefit with unrelated differences in model scale or training data that happened to differ between the specific models being compared.</p>
                <ul>
                    <li><strong>Benchmark-Based Bandwidth Measurement:</strong> Downstream performance on tasks sensitive to bidirectional context, like later-appearing pronoun resolution, provides empirical evidence for the bandwidth advantage beyond architectural argument alone.</li><li><strong>Confound-Controlled Comparison Requirement:</strong> Fair comparison must control for parameter count and pre-training data volume, since a naive comparison would conflate genuine architectural benefit with unrelated scale or data differences.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\text{Performance}_{\text{attributed to architecture}} = \Delta\text{Performance}_{\text{observed}} - \Delta\text{Performance}_{\text{confounds}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Bidirectional vs Autoregressive Information Bandwidth</h3>
                <p>Production systems select between bidirectional and autoregressive architectures based on whether the deployed task requires generation, which only autoregressive models support directly, or benefits from maximal context understanding for a fixed-input task, which bidirectional models provide, making this choice task-driven rather than a universal preference for one architecture.</p>
                <p>Scalable production deployments increasingly combine both architectural families within a single system pipeline, using a bidirectional encoder for understanding-heavy subtasks like retrieval or classification and an autoregressive decoder for generation-heavy subtasks, exploiting each architecture's specific bandwidth-versus-generation tradeoff for the particular subtask it handles best rather than forcing one architecture to handle the entire pipeline.</p>
                <ul>
                    <li><strong>Task-Driven Architecture Selection:</strong> Generation needs favor autoregressive models; maximal fixed-input context understanding favors bidirectional models, making the choice task-driven, not a universal preference.</li><li><strong>Combined-Pipeline Scalability Pattern:</strong> Production systems increasingly combine bidirectional encoders for understanding subtasks with autoregressive decoders for generation subtasks within one pipeline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pipeline} = \text{BidirectionalEncoder}(\text{understanding subtask}) \to \text{AutoregressiveDecoder}(\text{generation subtask})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Bidirectional MLM & [CLS] Pooling Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying unmasked full attention, BERT representations, and bidirectional contextualization workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Sequence Length (N)</span><span class="ctrl-val" id="bidirectionalattention_l3_c1_val">128tokens</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l3_c1" min="32" max="512" step="32" value="128" oninput="document.getElementById('bidirectionalattention_l3_c1_val').innerText = this.value + 'tokens'; updateLab_bidirectionalattention_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Masking Ratio (%)</span><span class="ctrl-val" id="bidirectionalattention_l3_c2_val">15%</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l3_c2" min="5" max="30" step="1" value="15" oninput="document.getElementById('bidirectionalattention_l3_c2_val').innerText = this.value + '%'; updateLab_bidirectionalattention_3();">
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
                <div class="ro-label">Bidirectional Context Receptivity</div>
                <div class="ro-val" id="bidirectionalattention_l3_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Masked Token Reconstruction Loss</div>
                <div class="ro-val" id="bidirectionalattention_l3_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l3_q1">
            <div class="quiz-q-text">Why is bidirectional context access fundamentally incompatible with conventional left-to-right text generation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q1', 0)">A) Generating the next token requires the model to not yet know what comes after it, which bidirectional context access inherently violates</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q1', 1)">B) Bidirectional models can generate text autoregressively in exactly the same way causal models do with no restriction</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q1', 2)">C) Text generation and bidirectional context access have no actual relationship or tension between them</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q1', 3)">D) Autoregressive generation requires full bidirectional context access to function correctly at every step</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l3_q2">
            <div class="quiz-q-text">Why must a fair comparison between bidirectional and autoregressive models on context-sensitive benchmarks control for parameter count and pre-training data volume?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q2', 0)">A) A naive comparison attributing any performance gap entirely to architecture would conflate the genuine bidirectional-context benefit with unrelated scale or data differences</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q2', 1)">B) Parameter count and pre-training data volume never actually affect benchmark performance regardless of architecture</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q2', 2)">C) Any performance difference observed between two models is always purely attributable to architectural differences alone</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q2', 3)">D) Controlling for confounding factors like scale always produces exactly the same conclusion as not controlling for them</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l3_q3">
            <div class="quiz-q-text">Why do scalable production pipelines increasingly combine bidirectional encoders and autoregressive decoders within a single system rather than relying on just one architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q3', 0)">A) This combination exploits each architecture's specific bandwidth-versus-generation tradeoff for the particular subtask it handles best</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q3', 1)">B) Combining both architectures always produces strictly worse results than relying on either architecture exclusively</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q3', 2)">C) Bidirectional encoders and autoregressive decoders are always functionally interchangeable with no meaningful tradeoff</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l3_q3', 3)">D) A single architecture always handles every subtask in a pipeline equally well with no need for specialization</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Bidirectional Attention Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in bidirectional vs autoregressive information bandwidth and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbidirattn3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SPAN EXTRACTION & QUESTION ANSWERING HEADS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Span Extraction & Question Answering Heads (Tier 4)</div>
            <div class="level-subtitle">Predicting start and end token indices using bidirectional representation vectors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Span Extraction & Question Answering Heads</h3>
                <p>Span extraction tasks require identifying a contiguous substring within a passage that answers a given question, a task bidirectional encoders handle well by jointly encoding the question and passage together and letting every passage token attend to the full question context when determining whether it belongs to the answer span.</p>
                <p>A dedicated span extraction head typically predicts two separate probability distributions over passage token positions, one for the answer span's start position and one for its end position, converting the extraction task into two independent classification problems rather than a single combined prediction, a design choice that simplifies training at the cost of not directly modeling the joint start-end dependency.</p>
                <ul>
                    <li><strong>Joint Question-Passage Encoding:</strong> Bidirectional encoders handle span extraction well by jointly encoding question and passage, letting every passage token attend to the full question context.</li><li><strong>Start-End Independence Simplification:</strong> The span head predicts separate start and end position distributions as independent classification problems, simplifying training at the cost of not directly modeling their joint dependency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{start}=i) \text{ and } P(\text{end}=j) \text{ predicted independently}, \quad \text{span} = (i,j), i \le j$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Span Extraction & Question Answering Heads</h3>
                <p>Implementing the span extraction head adds two linear projection layers on top of the bidirectional encoder's token-level output representations, each producing one logit per passage token position, with softmax normalization across all valid positions converting these logits into the start and end position probability distributions.</p>
                <p>A production implementation detail requires masking out question tokens and special separator tokens from the start and end position candidates, since the answer span must come from the passage portion of the jointly-encoded input, and failing to apply this masking could allow the model to nonsensically predict an answer span located within the question text itself rather than the passage being questioned.</p>
                <ul>
                    <li><strong>Dual Linear Projection Heads:</strong> Two linear layers on the encoder's token output produce per-position logits, with softmax normalization converting them into start and end position probability distributions.</li><li><strong>Passage-Only Candidate Masking:</strong> Question tokens and separator tokens must be masked from start/end candidates, since failing to do so could let the model predict a nonsensical answer span located within the question itself.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{logit}_{\text{start}}(i) = -\infty \text{ for } i \in \text{question tokens}, \quad \text{masked before softmax}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Span Extraction & Question Answering Heads</h3>
                <p>Production question-answering systems deploying span extraction heads must handle the case where no valid answer exists within the given passage, a common real-world scenario that a naive span extraction head, which always produces some start and end position regardless of answer existence, cannot represent without an explicit mechanism for this possibility.</p>
                <p>Scalable domain-specific QA deployment, such as adapting a span extraction system to a specialized domain like technical documentation search, typically fine-tunes the span extraction head on domain-specific question-passage-answer triples, since the general-domain span extraction behavior learned during initial fine-tuning may not transfer directly to the different question phrasing patterns and passage structures a specialized domain's documents actually present.</p>
                <ul>
                    <li><strong>No-Answer Case Handling Requirement:</strong> A naive span head always produces some start/end position regardless of whether a valid answer exists, requiring an explicit mechanism to represent the no-answer case common in real deployments.</li><li><strong>Domain-Specific Fine-Tuning Necessity:</strong> General-domain span extraction behavior may not transfer to a specialized domain's different question phrasing and passage structures, requiring domain-specific fine-tuning on representative triples.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{no-answer}) \text{ explicitly modeled}, \quad \text{span prediction conditioned on } \lnot\text{no-answer}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Bidirectional MLM & [CLS] Pooling Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying unmasked full attention, BERT representations, and bidirectional contextualization workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Sequence Length (N)</span><span class="ctrl-val" id="bidirectionalattention_l4_c1_val">128tokens</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l4_c1" min="32" max="512" step="32" value="128" oninput="document.getElementById('bidirectionalattention_l4_c1_val').innerText = this.value + 'tokens'; updateLab_bidirectionalattention_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Masking Ratio (%)</span><span class="ctrl-val" id="bidirectionalattention_l4_c2_val">15%</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l4_c2" min="5" max="30" step="1" value="15" oninput="document.getElementById('bidirectionalattention_l4_c2_val').innerText = this.value + '%'; updateLab_bidirectionalattention_4();">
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
                <div class="ro-label">Bidirectional Context Receptivity</div>
                <div class="ro-val" id="bidirectionalattention_l4_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Masked Token Reconstruction Loss</div>
                <div class="ro-val" id="bidirectionalattention_l4_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l4_q1">
            <div class="quiz-q-text">Why does the span extraction head predicting start and end positions independently simplify training at a cost?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q1', 0)">A) This design simplifies training but does not directly model the joint dependency between the start and end positions</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q1', 1)">B) Independent start and end prediction always captures the joint dependency between the two positions perfectly</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q1', 2)">C) Predicting start and end positions jointly instead of independently always produces strictly worse results</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q1', 3)">D) There is no meaningful relationship between an answer span's start position and its end position</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l4_q2">
            <div class="quiz-q-text">Why must question tokens and separator tokens be explicitly masked from span extraction's start and end position candidates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q2', 0)">A) Failing to mask these tokens could allow the model to nonsensically predict an answer span located within the question text rather than the passage</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q2', 1)">B) Question tokens and separator tokens are always automatically excluded from consideration with no explicit masking needed</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q2', 2)">C) Masking question tokens has no effect on where the model might predict an answer span to be located</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q2', 3)">D) Answer spans are equally likely to be found within the question text as within the passage being questioned</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l4_q3">
            <div class="quiz-q-text">Why does a naive span extraction head require an explicit mechanism for the case where no valid answer exists in the passage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q3', 0)">A) A naive head always produces some start and end position regardless of whether a valid answer actually exists, requiring explicit representation of the no-answer case</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q3', 1)">B) Real-world question answering scenarios never actually encounter cases where no valid answer exists in the passage</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q3', 2)">C) A naive span extraction head automatically and correctly identifies when no answer is present without any additional mechanism</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l4_q3', 3)">D) The no-answer case has no practical relevance to production question-answering system deployment</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bidirectional Attention Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in span extraction & question answering heads and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbidirattn4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SENTENCE-LEVEL REPRESENTATIONS & [CLS] TOKEN POOLING (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Sentence-Level Representations & [CLS] Token Pooling (Tier 5)</div>
            <div class="level-subtitle">Aggregating global sequence semantics into dedicated classification tokens via all-to-all attention.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Sentence-Level Representations & [CLS] Token Pooling</h3>
                <p>A special classification token prepended to the input sequence accumulates a sentence-level representation through the same bidirectional attention mechanism that processes every other token, with this token's final-layer output vector serving as a pooled summary of the entire input for classification tasks.</p>
                <p>This pooling approach relies entirely on the training objective to shape what information the classification token's representation actually captures, since the token itself has no inherent special processing beyond its position in the sequence, meaning its usefulness as a sentence summary is a learned emergent property of training rather than an architecturally guaranteed outcome.</p>
                <ul>
                    <li><strong>Accumulated Summary Through Standard Attention:</strong> The classification token accumulates a sentence-level representation through the same bidirectional attention mechanism processing every other token, with no special architectural treatment.</li><li><strong>Training-Objective-Dependent Usefulness:</strong> The token's usefulness as a sentence summary is a learned emergent property of the training objective, not an architecturally guaranteed outcome from its special status alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$h_{\text{CLS}} = \text{BidirectionalEncoder}(\text{input})[\text{CLS position}], \quad \text{usefulness emergent from training, not architecture}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Sentence-Level Representations & [CLS] Token Pooling</h3>
                <p>Implementing effective classification-token pooling typically requires a dedicated pre-training objective, such as next-sentence prediction, that specifically trains the classification token's representation to capture sentence-pair relationship information, since the masked language modeling objective alone primarily trains token-level representations without specifically shaping what the classification token accumulates.</p>
                <p>Alternative pooling strategies, such as averaging all token representations rather than relying solely on the classification token, are sometimes implemented specifically because the classification token's representation quality depends heavily on whether an appropriate sentence-level pre-training objective was actually used, making average pooling a more robust fallback when that specific pre-training signal was not part of the original model's training.</p>
                <ul>
                    <li><strong>Dedicated Pre-Training Objective Requirement:</strong> Effective CLS pooling typically requires an objective like next-sentence prediction specifically shaping sentence-level information, since MLM alone trains token-level representations without this.</li><li><strong>Average Pooling as Robust Fallback:</strong> Average pooling across all tokens serves as a more robust alternative when the model's original pre-training lacked the specific sentence-level objective CLS pooling depends on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$h_{\text{CLS}} \text{ quality} \propto \mathbb{1}[\text{sentence-level pre-training objective used}], \quad \text{else prefer average pooling}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Sentence-Level Representations & [CLS] Token Pooling</h3>
                <p>Production semantic search and retrieval systems deploying pooled sentence representations at scale must validate that the specific pooling strategy chosen produces representations with a geometry suitable for efficient similarity search, since a representation space poorly separated by semantic similarity would undermine the retrieval system's core function regardless of how computationally efficient the pooling and search infrastructure itself is.</p>
                <p>Scalable deployment of pooled representations for large-scale retrieval typically requires an additional contrastive fine-tuning step specifically optimizing the pooled representation geometry for similarity search, since representations adequate for classification tasks the original pre-training targeted are not automatically well-suited for the different geometric requirements efficient nearest-neighbor retrieval at scale actually demands.</p>
                <ul>
                    <li><strong>Geometry-Suitability Validation for Retrieval:</strong> Pooled representations must have a geometry suitable for efficient similarity search, since poor semantic separation undermines retrieval regardless of infrastructure efficiency.</li><li><strong>Contrastive Fine-Tuning for Retrieval Geometry:</strong> Representations adequate for classification are not automatically suited to retrieval's different geometric requirements, requiring an additional contrastive fine-tuning step for large-scale deployment.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RetrievalQuality} = f(\text{representation geometry}), \quad \text{classification-adequate} \ne \text{retrieval-adequate geometry}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Bidirectional MLM & [CLS] Pooling Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying unmasked full attention, BERT representations, and bidirectional contextualization workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Sequence Length (N)</span><span class="ctrl-val" id="bidirectionalattention_l5_c1_val">128tokens</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l5_c1" min="32" max="512" step="32" value="128" oninput="document.getElementById('bidirectionalattention_l5_c1_val').innerText = this.value + 'tokens'; updateLab_bidirectionalattention_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Masking Ratio (%)</span><span class="ctrl-val" id="bidirectionalattention_l5_c2_val">15%</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l5_c2" min="5" max="30" step="1" value="15" oninput="document.getElementById('bidirectionalattention_l5_c2_val').innerText = this.value + '%'; updateLab_bidirectionalattention_5();">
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
                <div class="ro-label">Bidirectional Context Receptivity</div>
                <div class="ro-val" id="bidirectionalattention_l5_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Masked Token Reconstruction Loss</div>
                <div class="ro-val" id="bidirectionalattention_l5_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l5_q1">
            <div class="quiz-q-text">Why is the classification token's usefulness as a sentence summary considered a learned emergent property rather than an architecturally guaranteed outcome?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q1', 0)">A) The token has no inherent special processing beyond its position, so its usefulness depends entirely on what the training objective shapes it to capture</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q1', 1)">B) The classification token always automatically captures perfect sentence-level meaning regardless of training objective</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q1', 2)">C) Architectural position in the sequence alone always guarantees a token's representation quality with no dependence on training</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q1', 3)">D) Training objectives have no actual influence on what information a classification token's representation ends up capturing</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l5_q2">
            <div class="quiz-q-text">Why is average pooling across all tokens sometimes used as a more robust fallback compared to relying solely on the classification token?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q2', 0)">A) The classification token's representation quality depends heavily on whether an appropriate sentence-level pre-training objective was actually used</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q2', 1)">B) Average pooling always produces strictly worse representations than classification token pooling in every possible scenario</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q2', 2)">C) Classification token pooling quality is always independent of whatever pre-training objective the model happened to use</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q2', 3)">D) Average pooling and classification token pooling always produce exactly identical representation quality</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l5_q3">
            <div class="quiz-q-text">Why does large-scale retrieval deployment typically require an additional contrastive fine-tuning step beyond the original classification-oriented pre-training?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q3', 0)">A) Representations adequate for classification tasks are not automatically well-suited to the different geometric requirements efficient similarity search demands</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q3', 1)">B) Classification-adequate representations always automatically satisfy any retrieval system's geometric requirements with no further tuning</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q3', 2)">C) Contrastive fine-tuning provides no actual benefit beyond what the original pre-training already delivers for retrieval</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l5_q3', 3)">D) Retrieval and classification tasks always require exactly the same representation geometry with no meaningful difference</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Bidirectional Attention Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in sentence-level representations & [cls] token pooling and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbidirattn5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: PRE-TRAINING BOTTLENECKS & MASK REPLACEMENT STRATEGIES (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Pre-Training Bottlenecks & Mask Replacement Strategies (Tier 6)</div>
            <div class="level-subtitle">The 80-10-10 masking corruption rule and its impact on bidirectional representations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Pre-Training Bottlenecks & Mask Replacement Strategies</h3>
                <p>A pure masking strategy that always replaces selected tokens with the literal mask placeholder creates a train-test mismatch, since the mask token never actually appears during downstream fine-tuning or inference, meaning the model's representations are specifically trained around an artifact that will never recur after pre-training completes.</p>
                <p>Mixed replacement strategies address this mismatch by sometimes replacing a selected token with the mask placeholder, sometimes with a random different token, and sometimes leaving the original token unchanged while still training the model to predict the original identity at that position, exposing the model to a training distribution that more closely resembles the mask-free inputs it will actually encounter during real downstream use.</p>
                <ul>
                    <li><strong>Mask-Token Train-Test Mismatch:</strong> Pure masking trains representations around a mask artifact that never actually appears during downstream fine-tuning or inference, creating a distributional mismatch.</li><li><strong>Mixed-Replacement Distributional Alignment:</strong> Randomly replacing selected tokens with mask, random token, or unchanged original, while still predicting the true identity, exposes training to a distribution closer to real mask-free downstream inputs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{replacement} = \text{mask}) = 0.8, \quad P(\text{random token}) = 0.1, \quad P(\text{unchanged}) = 0.1 \quad \text{(typical mixed strategy)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Pre-Training Bottlenecks & Mask Replacement Strategies</h3>
                <p>Implementing mixed replacement strategies requires maintaining the prediction loss at every originally-selected position regardless of which specific replacement, mask, random, or unchanged, was actually applied, since the training signal comes from predicting the true original token identity, not from the mask token's presence specifically, a distinction that must be correctly implemented to realize the intended train-test alignment benefit.</p>
                <p>A specific implementation risk arises with the unchanged-original case, since the model receives no corrupted signal at that position yet is still asked to predict the token already visible to it, a trivial prediction task at that specific position that implementations must still correctly include in the loss computation to maintain the intended replacement probability distribution, even though it contributes comparatively little learning signal for that individual instance.</p>
                <ul>
                    <li><strong>Position-Invariant Loss Computation:</strong> Prediction loss is maintained at every selected position regardless of which replacement was applied, since the signal comes from predicting true identity, not from mask-token presence specifically.</li><li><strong>Unchanged-Case Trivial-Signal Risk:</strong> The unchanged-original case asks the model to predict an already-visible token, a trivial task that must still be correctly included in loss computation despite its limited individual learning signal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{L} = -\sum_{i \in \text{selected}} \log P(x_i^{\text{true}} \mid \text{replaced input}), \quad \text{regardless of replacement type applied}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Pre-Training Bottlenecks & Mask Replacement Strategies</h3>
                <p>Production pre-training pipelines at scale must implement mask replacement strategy sampling efficiently across massive token volumes, since the specific replacement probabilities applied at billions of training positions directly shape the final model's downstream behavior, making the sampling implementation itself a consequential engineering detail rather than an arbitrary implementation choice.</p>
                <p>Domain-specific pre-training applications adapting mask replacement strategies for specialized vocabularies, such as technical or scientific terminology, must validate that the random-token replacement component specifically samples from a vocabulary distribution appropriate to the target domain, since randomly substituting a technical term with an unrelated common word during replacement could introduce a training signal mismatched to the kind of corruption the model will actually need to handle in that specialized domain.</p>
                <ul>
                    <li><strong>Billions-of-Positions Sampling Consequentiality:</strong> Replacement probability sampling applied across massive token volumes directly shapes the final model's downstream behavior, making this implementation detail consequential, not arbitrary.</li><li><strong>Domain-Appropriate Random-Replacement Vocabulary:</strong> Random-token replacement must sample from a domain-appropriate vocabulary, since substituting specialized terms with unrelated common words mismatches the corruption signal to what the domain actually requires.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RandomReplacementVocab} = \text{VocabDistribution}(\text{target domain}), \text{ not generic vocabulary}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Bidirectional MLM & [CLS] Pooling Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying unmasked full attention, BERT representations, and bidirectional contextualization workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Sequence Length (N)</span><span class="ctrl-val" id="bidirectionalattention_l6_c1_val">128tokens</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l6_c1" min="32" max="512" step="32" value="128" oninput="document.getElementById('bidirectionalattention_l6_c1_val').innerText = this.value + 'tokens'; updateLab_bidirectionalattention_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Masking Ratio (%)</span><span class="ctrl-val" id="bidirectionalattention_l6_c2_val">15%</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l6_c2" min="5" max="30" step="1" value="15" oninput="document.getElementById('bidirectionalattention_l6_c2_val').innerText = this.value + '%'; updateLab_bidirectionalattention_6();">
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
                <div class="ro-label">Bidirectional Context Receptivity</div>
                <div class="ro-val" id="bidirectionalattention_l6_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Masked Token Reconstruction Loss</div>
                <div class="ro-val" id="bidirectionalattention_l6_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l6_q1">
            <div class="quiz-q-text">Why does a pure masking strategy that always uses the literal mask token create a train-test mismatch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q1', 0)">A) The mask token never actually appears during downstream fine-tuning or inference, so representations trained around it address an artifact that will not recur</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q1', 1)">B) The mask token always appears consistently during both pre-training and downstream fine-tuning or inference</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q1', 2)">C) Train-test mismatch has no relationship to whether a special mask token is used during pre-training</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q1', 3)">D) Downstream fine-tuning and inference always include the exact same mask token pre-training relied upon</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l6_q2">
            <div class="quiz-q-text">Why must prediction loss be maintained at every selected position regardless of which specific replacement, mask, random token, or unchanged, was actually applied?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q2', 0)">A) The training signal comes from predicting the true original token identity, not from the mask token's presence specifically</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q2', 1)">B) Prediction loss should only ever be computed when the mask token replacement was specifically used at that position</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q2', 2)">C) The unchanged-original replacement case should always be excluded entirely from any loss computation</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q2', 3)">D) Random token replacement and mask replacement always require fundamentally different loss computation approaches</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l6_q3">
            <div class="quiz-q-text">Why must random-token replacement for a specialized technical domain sample from a domain-appropriate vocabulary rather than a generic one?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q3', 0)">A) Substituting a technical term with an unrelated common word would introduce a training signal mismatched to the kind of corruption the model actually needs to handle in that domain</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q3', 1)">B) Random token replacement vocabulary choice has no effect on how well a model learns to handle domain-specific corruption</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q3', 2)">C) Generic vocabulary replacement always produces identical training signal quality to domain-appropriate vocabulary replacement</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l6_q3', 3)">D) Technical domains never actually require any different handling of random token replacement compared to general text</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Bidirectional Attention Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in pre-training bottlenecks & mask replacement strategies and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbidirattn6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: UNIVERSAL BIDIRECTIONAL SEMANTIC ENCODERS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Universal Bidirectional Semantic Encoders (Tier 7)</div>
            <div class="level-subtitle">Theoretical characterization of optimal semantic encoders for search, retrieval, and classification.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Universal Bidirectional Semantic Encoders</h3>
                <p>A universal bidirectional semantic encoder aims to produce representations useful across a broad range of downstream tasks and domains without task-specific architectural modification, relying on the richness of bidirectional context modeling learned during large-scale pre-training to generalize beyond whatever specific tasks were used during that pre-training phase.</p>
                <p>This universality goal faces an inherent tension between representation generality and task-specific optimality, since a representation space optimized to serve every possible downstream task reasonably well cannot simultaneously be optimized as precisely as a representation specifically fine-tuned for one particular task, meaning universal encoders trade some task-specific performance ceiling for broad applicability without per-task architectural redesign.</p>
                <ul>
                    <li><strong>Broad-Applicability Pre-Training Goal:</strong> Universal encoders aim for representations useful across many downstream tasks and domains without task-specific architectural modification, relying on bidirectional context richness from large-scale pre-training.</li><li><strong>Generality-vs-Optimality Tradeoff:</strong> A representation optimized to serve every task reasonably well cannot match a representation specifically fine-tuned for one task, trading task-specific performance ceiling for broad applicability.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Performance}_{\text{universal},\text{task}_i} \le \text{Performance}_{\text{task-specific},\text{task}_i} \quad \forall i, \text{ but broader applicability}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Universal Bidirectional Semantic Encoders</h3>
                <p>Implementing a universal encoder in practice requires pre-training on a sufficiently diverse text distribution that representative patterns from the full range of intended downstream domains and tasks are actually present during pre-training, since the encoder cannot generalize to representational needs genuinely absent from its pre-training exposure regardless of model scale or architectural sophistication.</p>
                <p>This diversity requirement means universal encoder quality is fundamentally bottlenecked by pre-training data curation decisions as much as by model architecture or scale, since a technically sophisticated large model trained on a narrow text distribution produces representations that are universal only within that narrow distribution's scope, not genuinely universal across the broader range the encoder's name implies.</p>
                <ul>
                    <li><strong>Diversity-Dependent Generalization Limit:</strong> The encoder cannot generalize to representational needs genuinely absent from pre-training exposure, regardless of model scale or architectural sophistication.</li><li><strong>Data-Curation as Fundamental Bottleneck:</strong> Universal encoder quality is bottlenecked by pre-training data curation as much as architecture or scale, since narrow-distribution training produces only narrowly-universal representations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Universality} = f(\text{pre-training data diversity}), \text{ not solely } f(\text{model scale or architecture})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Universal Bidirectional Semantic Encoders</h3>
                <p>Production deployment of universal bidirectional encoders across many downstream applications within a single organization amortizes the substantial pre-training cost across every application reusing the same base encoder, a significant operational efficiency compared to pre-training a separate specialized encoder for each individual application from scratch.</p>
                <p>Scalable multi-application deployment of a shared universal encoder requires governance over which applications can fine-tune or modify the shared base model, since an uncoordinated fine-tuning process applied by one application team could inadvertently degrade the base encoder's representation quality for other applications sharing that same underlying model, making shared-encoder governance a genuine operational requirement rather than an optional coordination nicety.</p>
                <ul>
                    <li><strong>Amortized Pre-Training Cost Efficiency:</strong> A shared universal encoder reused across many applications amortizes substantial pre-training cost, a significant efficiency versus pre-training a separate specialized encoder per application.</li><li><strong>Shared-Model Fine-Tuning Governance Requirement:</strong> Uncoordinated fine-tuning by one application team could degrade representation quality for other applications sharing the same base model, requiring genuine governance, not optional coordination.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{shared encoder}} = \text{Cost}_{\text{pre-training}} + \sum_i \text{Cost}_{\text{fine-tune}_i} \ll \sum_i \left(\text{Cost}_{\text{pre-training}_i} + \text{Cost}_{\text{fine-tune}_i}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Bidirectional MLM & [CLS] Pooling Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying unmasked full attention, BERT representations, and bidirectional contextualization workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Sequence Length (N)</span><span class="ctrl-val" id="bidirectionalattention_l7_c1_val">128tokens</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l7_c1" min="32" max="512" step="32" value="128" oninput="document.getElementById('bidirectionalattention_l7_c1_val').innerText = this.value + 'tokens'; updateLab_bidirectionalattention_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Masking Ratio (%)</span><span class="ctrl-val" id="bidirectionalattention_l7_c2_val">15%</span></div>
                    <input type="range" class="ctrl-slider" id="bidirectionalattention_l7_c2" min="5" max="30" step="1" value="15" oninput="document.getElementById('bidirectionalattention_l7_c2_val').innerText = this.value + '%'; updateLab_bidirectionalattention_7();">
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
                <div class="ro-label">Bidirectional Context Receptivity</div>
                <div class="ro-val" id="bidirectionalattention_l7_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Masked Token Reconstruction Loss</div>
                <div class="ro-val" id="bidirectionalattention_l7_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l7_q1">
            <div class="quiz-q-text">Why do universal bidirectional encoders trade some task-specific performance ceiling for broad applicability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q1', 0)">A) A representation space optimized to serve every possible downstream task reasonably well cannot simultaneously be optimized as precisely as one fine-tuned for a single specific task</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q1', 1)">B) Universal encoders always achieve exactly the same peak performance as task-specific encoders on every individual task</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q1', 2)">C) Broad applicability and task-specific optimization are always perfectly compatible with no inherent tradeoff between them</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q1', 3)">D) Task-specific fine-tuning never actually improves performance beyond what a universal encoder already achieves</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l7_q2">
            <div class="quiz-q-text">Why is universal encoder quality fundamentally bottlenecked by pre-training data curation as much as by model architecture or scale?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q2', 0)">A) The encoder cannot generalize to representational needs genuinely absent from its pre-training exposure, regardless of model scale or architectural sophistication</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q2', 1)">B) Model architecture and scale always fully determine universal encoder quality with no dependence on training data diversity</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q2', 2)">C) Pre-training data curation has no actual bearing on how broadly a universal encoder's representations ultimately generalize</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q2', 3)">D) A technically sophisticated large model trained on narrow data automatically becomes genuinely universal regardless of that narrowness</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-bidirectionalattention_l7_q3">
            <div class="quiz-q-text">Why does sharing a single universal encoder across many applications require governance over which teams can fine-tune or modify the shared base model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q3', 0)">A) Uncoordinated fine-tuning by one application team could inadvertently degrade the base encoder's representation quality for other applications sharing that same model</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q3', 1)">B) Fine-tuning a shared base model by any single application team always automatically benefits every other application sharing it</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q3', 2)">C) Shared-model governance provides no actual protection against any application team's fine-tuning modifications</button><button class="quiz-option" onclick="checkQuiz('bidirectionalattention_l7_q3', 3)">D) Multiple application teams fine-tuning the same shared base model independently never actually creates any conflict</button>
            </div>
            <div class="quiz-explanation" id="exp-bidirectionalattention_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Bidirectional Attention Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in universal bidirectional semantic encoders and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsbidirattn7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Bidirectional Attention & Masked Representation Learning</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-BIDIRATTN-L1-00000000-VERIFIED</div>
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
    "bidirectionalattention_l1_q1": {
        "correct": 0,
        "exp": "Because bidirectional attention lets every position see the full sequence including tokens that come after it, it can incorporate a later disambiguating phrase that a causally-masked model would never be permitted to access when encoding the earlier token."
    },
    "bidirectionalattention_l1_q2": {
        "correct": 0,
        "exp": "Because bidirectional attention requires every position to see the complete sequence, not just a prefix that could be incrementally extended, it cannot exploit the progressive key-value caching mechanism that causal attention's prefix-based structure enables."
    },
    "bidirectionalattention_l1_q3": {
        "correct": 0,
        "exp": "Because caching only provides benefit during progressive, step-by-step generation, a task that processes its complete input in a single pass, like classification, never needed that capability in the first place, making the limitation irrelevant for such tasks."
    },
    "bidirectionalattention_l2_q1": {
        "correct": 0,
        "exp": "Because the MLM task specifically requires predicting a masked token using context from both directions, and causal attention structurally cannot provide that bidirectional context, the objective and the architecture are inherently linked rather than independently selectable."
    },
    "bidirectionalattention_l2_q2": {
        "correct": 0,
        "exp": "Because the commonly cited masking rate reflects empirical validation on a specific original training corpus rather than a universal theoretical optimum, applying it unchanged to a different domain or language risks suboptimal difficulty calibration for that new data."
    },
    "bidirectionalattention_l2_q3": {
        "correct": 0,
        "exp": "Because the model's original pre-training corpus may lack exposure to specialized domain vocabulary and phrasing, continuing MLM pre-training on domain-specific text first lets the model absorb these patterns before the more targeted fine-tuning step."
    },
    "bidirectionalattention_l3_q1": {
        "correct": 0,
        "exp": "Because sequential generation depends on not yet knowing future tokens at the moment of generating the current one, and bidirectional context access requires exactly that future information, the two are fundamentally at odds."
    },
    "bidirectionalattention_l3_q2": {
        "correct": 0,
        "exp": "Because models being compared can differ in scale and training data as well as architecture, failing to control for these confounds risks misattributing a performance gap caused by scale or data differences entirely to the architectural distinction being studied."
    },
    "bidirectionalattention_l3_q3": {
        "correct": 0,
        "exp": "By assigning understanding-heavy subtasks to the bidirectional encoder's context advantage and generation-heavy subtasks to the autoregressive decoder's generation capability, the combined pipeline captures the best of both tradeoffs rather than compromising with a single architecture throughout."
    },
    "bidirectionalattention_l4_q1": {
        "correct": 0,
        "exp": "By treating start and end prediction as two separate classification problems, the implementation becomes simpler, but it sacrifices directly modeling how the two positions relate to each other as a coherent span."
    },
    "bidirectionalattention_l4_q2": {
        "correct": 0,
        "exp": "Because the answer must come from the passage, not the question, failing to mask question and separator tokens from the candidate positions could let the model incorrectly select a span from within the question itself, which is never a valid answer."
    },
    "bidirectionalattention_l4_q3": {
        "correct": 0,
        "exp": "Because a basic span head will always output some start and end position even when the passage genuinely lacks an answer, production QA systems need an explicit no-answer mechanism to correctly represent this common real-world scenario."
    },
    "bidirectionalattention_l5_q1": {
        "correct": 0,
        "exp": "Because the classification token is processed through the same mechanism as every other token with no special architectural treatment, whatever useful sentence-summary property it exhibits must emerge from the specific training objective applied, not from inherent design."
    },
    "bidirectionalattention_l5_q2": {
        "correct": 0,
        "exp": "Because the classification token's usefulness depends on whether the model's pre-training specifically targeted sentence-level information, average pooling provides a fallback less dependent on that specific pre-training signal having been present."
    },
    "bidirectionalattention_l5_q3": {
        "correct": 0,
        "exp": "Because efficient similarity-based retrieval depends on a specific representation geometry that classification-oriented training does not automatically produce, an additional contrastive fine-tuning step is needed to shape representations suited to retrieval's distinct requirements."
    },
    "bidirectionalattention_l6_q1": {
        "correct": 0,
        "exp": "Because the mask token is a pre-training-specific artifact absent from real downstream inputs, training representations specifically around its presence creates a distributional mismatch between pre-training and actual deployment conditions."
    },
    "bidirectionalattention_l6_q2": {
        "correct": 0,
        "exp": "Because the actual learning signal comes from predicting the true token identity at the selected position, not specifically from the presence of a mask placeholder, loss must be computed consistently regardless of which replacement type was applied."
    },
    "bidirectionalattention_l6_q3": {
        "correct": 0,
        "exp": "Because the random replacement should represent the kind of corruption the model will realistically need to recover from in that domain, sampling from a mismatched generic vocabulary introduces an unrealistic training signal relative to the domain's actual needs."
    },
    "bidirectionalattention_l7_q1": {
        "correct": 0,
        "exp": "Because optimizing a representation to generalize across many tasks inherently differs from optimizing it precisely for one task, universal encoders accept a somewhat lower peak performance ceiling on any individual task in exchange for not requiring per-task architectural redesign."
    },
    "bidirectionalattention_l7_q2": {
        "correct": 0,
        "exp": "Because a model can only generalize to representational needs actually present in its training exposure, no amount of scale or architectural sophistication compensates for narrow pre-training data, making data diversity a fundamental bottleneck on true universality."
    },
    "bidirectionalattention_l7_q3": {
        "correct": 0,
        "exp": "Because the same underlying model serves multiple applications, an uncoordinated fine-tuning change made for one application's benefit could unintentionally degrade representation quality for other applications relying on that same shared model, making coordinated governance necessary."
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
        "title": "Bidirectional Attention Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in unmasked attention & full context receptivity and verified attention mechanisms simulation performance."
    },
    "2": {
        "title": "Bidirectional Attention Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in masked language modeling objectives (mlm) and verified attention mechanisms simulation performance."
    },
    "3": {
        "title": "Bidirectional Attention Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in bidirectional vs autoregressive information bandwidth and verified attention mechanisms simulation performance."
    },
    "4": {
        "title": "Bidirectional Attention Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in span extraction & question answering heads and verified attention mechanisms simulation performance."
    },
    "5": {
        "title": "Bidirectional Attention Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in sentence-level representations & [cls] token pooling and verified attention mechanisms simulation performance."
    },
    "6": {
        "title": "Bidirectional Attention Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in pre-training bottlenecks & mask replacement strategies and verified attention mechanisms simulation performance."
    },
    "7": {
        "title": "Bidirectional Attention Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in universal bidirectional semantic encoders and verified attention mechanisms simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsbidirattn' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-BIDIRATTN-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_bidirectionalattention_1() {

                var v1 = parseFloat(document.getElementById('bidirectionalattention_l1_c1').value);
                var v2 = parseFloat(document.getElementById('bidirectionalattention_l1_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (1 * 0.92)).toFixed(1);
                document.getElementById('bidirectionalattention_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('bidirectionalattention_l1_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_bidirectionalattention_2() {

                var v1 = parseFloat(document.getElementById('bidirectionalattention_l2_c1').value);
                var v2 = parseFloat(document.getElementById('bidirectionalattention_l2_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (2 * 0.92)).toFixed(1);
                document.getElementById('bidirectionalattention_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('bidirectionalattention_l2_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_bidirectionalattention_3() {

                var v1 = parseFloat(document.getElementById('bidirectionalattention_l3_c1').value);
                var v2 = parseFloat(document.getElementById('bidirectionalattention_l3_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (3 * 0.92)).toFixed(1);
                document.getElementById('bidirectionalattention_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('bidirectionalattention_l3_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_bidirectionalattention_4() {

                var v1 = parseFloat(document.getElementById('bidirectionalattention_l4_c1').value);
                var v2 = parseFloat(document.getElementById('bidirectionalattention_l4_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (4 * 0.92)).toFixed(1);
                document.getElementById('bidirectionalattention_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('bidirectionalattention_l4_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_bidirectionalattention_5() {

                var v1 = parseFloat(document.getElementById('bidirectionalattention_l5_c1').value);
                var v2 = parseFloat(document.getElementById('bidirectionalattention_l5_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (5 * 0.92)).toFixed(1);
                document.getElementById('bidirectionalattention_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('bidirectionalattention_l5_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_bidirectionalattention_6() {

                var v1 = parseFloat(document.getElementById('bidirectionalattention_l6_c1').value);
                var v2 = parseFloat(document.getElementById('bidirectionalattention_l6_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (6 * 0.92)).toFixed(1);
                document.getElementById('bidirectionalattention_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('bidirectionalattention_l6_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_bidirectionalattention_7() {

                var v1 = parseFloat(document.getElementById('bidirectionalattention_l7_c1').value);
                var v2 = parseFloat(document.getElementById('bidirectionalattention_l7_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (7 * 0.92)).toFixed(1);
                document.getElementById('bidirectionalattention_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('bidirectionalattention_l7_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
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
    updateLab_bidirectionalattention_1();
    updateLab_bidirectionalattention_2();
    updateLab_bidirectionalattention_3();
    updateLab_bidirectionalattention_4();
    updateLab_bidirectionalattention_5();
    updateLab_bidirectionalattention_6();
    updateLab_bidirectionalattention_7();
    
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
