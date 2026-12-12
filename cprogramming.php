<?php
// CFS C Programming
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>C Programming | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS C Programming: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The rigorous low-level engineering of the C language: pointers and indirection, stack vs heap memory layouts, struct alignment and padding, custom malloc/free buddy allocators, bitwise hardware manipulation, undefined behavior sanitization, and lock-free atomic concurrency.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/cprogramming.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="C Programming | CFS Masterclasses">
    <meta property="og:description" content="The rigorous low-level engineering of the C language: pointers and indirection, stack vs heap memory layouts, struct alignment and padding, custom malloc/free buddy allocators, bitwise hardware manipulation, undefined behavior sanitization, and lock-free atomic concurrency.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/cprogramming.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php" style="color: #76b900; font-weight: 700;">C <span class="univ-badge">Active</span></a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Variables & Memory Layout to Pointer Arithmetic, Struct Padding, Heap Allocators & Cache-Line Alignment
    </div>
    <h1>C Programming</h1>
    <p>The rigorous low-level engineering of the C language: pointers and indirection, stack vs heap memory layouts, struct alignment and padding, custom malloc/free buddy allocators, bitwise hardware manipulation, undefined behavior sanitization, and lock-free atomic concurrency.</p>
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

<!-- LEVEL 1: COMPUTERS AND THE C ALPHABET -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Computers and the C Alphabet</div>
            <div class="level-subtitle">Discover the mother of all modern programming languages, numbers, variables, and printing text on screen.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is C and Why Does It Rule the World?</h3>
                <p>Almost every major software system in the world—Windows, Linux, macOS, Android, the firmware in your car, and the software running inside silicon fabs—is written in C! Created by Dennis Ritchie in 1972, C is fast, lean, and speaks directly to computer hardware.</p>
                <p>Unlike languages that have heavy safety nets, C gives you raw control over every byte and bit of the computer's memory.</p>
                <ul>
                    <li><strong>Dennis Ritchie:</strong> Computing pioneer at Bell Labs who created C and Unix.</li><li><strong>Hardware Access:</strong> C translates almost 1-to-1 into raw CPU machine instructions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{C Code (.c)} \xrightarrow{\text{Compiler (gcc/clang)}} \text{Machine Code (0s and 1s)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The main() Function and Printing Text</h3>
                <p>Every C program begins running at a special door called <code>int main(void)</code>. Inside, we tell the computer what to do step-by-step between curly braces <code>{ ... }</code>.</p>
                <p>To show text on the screen, we call the standard library function <code>printf("Hello, World!\n");</code>. The <code>\n</code> is a secret symbol that tells the terminal to jump to a new line!</p>
                <ul>
                    <li><strong>main():</strong> The mandatory starting entry point of every C executable.</li><li><strong>printf:</strong> Function from <code>&lt;stdio.h&gt;</code> that formats and displays text on the screen.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{int main(void) } \{ \quad \text{printf}(\dots); \quad \text{return } 0; \quad \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Variables: Boxes in Memory</h3>
                <p>In C, a variable is like a labeled physical box inside the computer's memory chips. Before you put anything inside, you must tell the compiler what kind of data it will hold!</p>
                <p>We use <code>int</code> for whole numbers (like 42), <code>float</code> or <code>double</code> for decimal numbers (like 3.1415), and <code>char</code> for single letters (like 'A').</p>
                <ul>
                    <li><strong>int:</strong> Stores integers, typically occupying 4 bytes (32 bits) of memory.</li><li><strong>char:</strong> Stores a single ASCII character, occupying exactly 1 byte (8 bits).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Memory Box: } \text{int count} = 10 \implies [\text{0x0000000A}] \text{ at address } 0x7FFF$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">C Variable Memory Size & Range Lab</div>
            <div class="lab-subtitle">Select integer and floating-point primitive types to calculate their byte footprint in memory and maximum representable range.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Data Type (0=char, 1=short, 2=int, 3=long long)</span><span class="ctrl-val" id="cpr_type_choice_l1_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_type_choice_l1" min="0" max="3" step="1" value="2" oninput="document.getElementById('cpr_type_choice_l1_val').innerText = this.value + ''; updateLab_cprogramming_1();">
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
                <div class="ro-label">Size in Physical Memory</div>
                <div class="ro-val" id="cpr_size_bytes_l1">4 Bytes (32 Bits)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Signed Value Range</div>
                <div class="ro-val" id="cpr_val_range_l1">-2,147,483,648 to +2,147,483,647</div>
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
        <div class="quiz-q-wrap" id="q-cprogramming_l1_q1">
            <div class="quiz-q-text">What is the mandatory entry point function where every C program begins execution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q1', 0)">A) int main(void)</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q1', 1)">B) void start_computer()</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q1', 2)">C) run_program()</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q1', 3)">D) begin()</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l1_q2">
            <div class="quiz-q-text">How many bits of memory does a standard 1-byte <code>char</code> occupy in C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q2', 0)">A) 8 bits</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q2', 1)">B) 16 bits</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q2', 2)">C) 32 bits</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q2', 3)">D) 64 bits</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l1_q3">
            <div class="quiz-q-text">What header file must be included to use <code>printf()</code> and <code>scanf()</code> in C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q3', 0)">A) &lt;stdio.h&gt;</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q3', 1)">B) &lt;math.h&gt;</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q3', 2)">C) &lt;stdlib.h&gt;</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l1_q3', 3)">D) &lt;string.h&gt;</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: C Syntax Apprentice</h4>
            <p>Demonstrates foundational comprehension of C compilation stages, primitive data types, memory sizes, and standard I/O.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpr1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CONTROL FLOW, ARRAYS, AND NULL-TERMINATED STRINGS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Control Flow, Arrays, and Null-Terminated Strings</div>
            <div class="level-subtitle">Master conditional branching, loops, contiguous memory arrays, and null-terminated string buffers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Conditional Branching and Loops</h3>
                <p>Computers make decisions using <code>if</code>, <code>else if</code>, and <code>else</code>. In C, any non-zero integer is treated as TRUE, while 0 is treated as FALSE.</p>
                <p>To repeat tasks, C provides <code>for</code> loops, <code>while</code> loops, and <code>do-while</code> loops. The <code>for (int i = 0; i &lt; N; i++)</code> pattern is the foundation for iterating through arrays and processing silicon sensor streams.</p>
                <ul>
                    <li><strong>Boolean Truth:</strong> $0 = \text{False}, \quad \ne 0 = \text{True}$.</li><li><strong>Loop Primitives:</strong> <code>for</code>, <code>while</code>, and <code>do...while</code> control structures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Condition Evaluation: } \text{if } (x) \iff \text{if } (x \ne 0)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Arrays: Contiguous Memory Blocks</h3>
                <p>An array in C is a sequential block of memory holding items of the exact same type side-by-side. If you declare <code>int wafers[5]</code>, the computer reserves 20 consecutive bytes (5 elements $\times$ 4 bytes each).</p>
                <p>Arrays in C are 0-indexed: <code>wafers[0]</code> is the first element. The computer finds <code>wafers[i]</code> using lightning-fast arithmetic: <code>address = base_address + (i * sizeof(element))</code>.</p>
                <ul>
                    <li><strong>Contiguous Memory:</strong> Elements stored in adjacent memory addresses without gaps.</li><li><strong>Zero-Indexed:</strong> First element offset is zero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Address}(\text{arr}[i]) = \text{arr} + i \times \text{sizeof}(\text{type})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>C Strings and the Null Terminator (<code>\0</code>)</h3>
                <p>Unlike modern languages that store strings with an explicit length field, C strings are simply character arrays ending with a special sentinel byte: the Null Terminator <code>\0</code> (ASCII 0).</p>
                <p>Functions like <code>strlen()</code> scan byte-by-byte until they hit <code>\0</code>. If you forget the null terminator, functions will keep reading through memory until they crash with a segmentation fault!</p>
                <ul>
                    <li><strong>Null Terminator (<code>\0</code>):</strong> Byte value 0 marking the end of a character sequence.</li><li><strong>Buffer Overflow:</strong> Writing more characters than an array can hold, corrupting adjacent memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{'FAB'} \implies ['F', 'A', 'B', '\backslash 0'] \quad (\text{Length } 3, \text{ Memory Allocated } 4 \text{ Bytes})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Array Memory Address & String Layout Lab</div>
            <div class="lab-subtitle">Inspect how integers and null-terminated strings are laid out in contiguous memory bytes and calculate byte offsets.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integer Array Length (Elements)</span><span class="ctrl-val" id="cpr_arr_len_l2_val">6</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_arr_len_l2" min="2" max="16" step="1" value="6" oninput="document.getElementById('cpr_arr_len_l2_val').innerText = this.value + ''; updateLab_cprogramming_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>String Character Count</span><span class="ctrl-val" id="cpr_str_chars_l2_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_str_chars_l2" min="1" max="12" step="1" value="5" oninput="document.getElementById('cpr_str_chars_l2_val').innerText = this.value + ''; updateLab_cprogramming_2();">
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
                <div class="ro-label">Array Memory Footprint</div>
                <div class="ro-val" id="cpr_arr_mem_l2">24 Bytes (Hex Range: 0x00 to 0x18)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">String Total Bytes (with \0)</div>
                <div class="ro-val" id="cpr_str_mem_l2">6 Bytes (5 Chars + 1 Sentinel)</div>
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
        <div class="quiz-q-wrap" id="q-cprogramming_l2_q1">
            <div class="quiz-q-text">How does C mark the end of a character string in memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q1', 0)">A) With a null terminator byte <code>\0</code> (ASCII value 0)</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q1', 1)">B) With a dollar sign <code>$</code></button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q1', 2)">C) By storing the string length in the first byte</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q1', 3)">D) By changing the font color to black</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l2_q2">
            <div class="quiz-q-text">If <code>int arr[10]</code> starts at memory address <code>0x1000</code>, what is the address of <code>arr[3]</code> on a system with 4-byte integers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q2', 0)">A) 0x100C (0x1000 + 3 * 4 = 12 bytes)</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q2', 1)">B) 0x1003</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q2', 2)">C) 0x1010</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q2', 3)">D) 0x1030</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l2_q3">
            <div class="quiz-q-text">In C conditionals, which of the following expressions evaluates to FALSE?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q3', 0)">A) 0</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q3', 1)">B) 1</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q3', 2)">C) -42</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l2_q3', 3)">D) 100</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Array & String Memory Practitioner</h4>
            <p>Certifies proficiency in array memory offsets, iterative control loops, and null-terminated string buffer architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpr2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: POINTERS AND MEMORY ADDRESSES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Pointers and Memory Addresses</div>
            <div class="level-subtitle">Demystify pointer variables, address-of (<code>&</code>), dereferencing (<code>*</code>), pointer arithmetic, and <code>void*</code> generic buffers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Memory Addresses and the Address-Of Operator (<code>&amp;</code>)</h3>
                <p>Every byte of RAM in your computer has a physical numerical address, just like houses on a street. If an integer variable <code>x</code> lives at address <code>0x7ffee4</code>, we use the address-of operator <code>&amp;x</code> to get that location.</p>
                <p>A 'pointer' is simply a variable that stores another variable's memory address! We declare pointers with an asterisk: <code>int *ptr = &amp;x;</code>.</p>
                <ul>
                    <li><strong>Address-Of (<code>&amp;</code>):</strong> Yields the memory address where a variable resides.</li><li><strong>Pointer Variable:</strong> A variable whose value is the address of another object in memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{int x} = 42; \quad \text{int *p} = \&x; \implies p \equiv \text{AddressOf}(x)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Dereferencing Pointers (<code>*</code>) and Pass-By-Reference</h3>
                <p>Once a pointer holds an address, we can use the dereference operator <code>*</code> to read or modify the value living at that location: <code>*ptr = 99;</code> changes the original variable <code>x</code> to 99!</p>
                <p>C functions normally pass arguments by value (making a copy). To let a function modify the caller's variables, we pass pointers. This is known as 'pass-by-reference' via pointers.</p>
                <ul>
                    <li><strong>Dereferencing (<code>*</code>):</strong> Accessing the value residing at the address stored in the pointer.</li><li><strong>Swap Function:</strong> Classic pattern <code>void swap(int *a, int *b)</code> exchanging memory values.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$*p = 100 \iff \text{Write } 100 \text{ directly to the RAM cell pointed to by } p$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Pointer Arithmetic and <code>void*</code> Buffers</h3>
                <p>Adding 1 to a pointer doesn't just add 1 byte! In C, <code>ptr + 1</code> advances the address by <code>1 * sizeof(*ptr)</code>. If <code>ptr</code> is an <code>int*</code> (4 bytes), <code>ptr + 1</code> moves forward 4 bytes to the next element.</p>
                <p>A <code>void*</code> is a generic pointer pointing to raw memory without type information. It is the backbone of memory allocators (<code>malloc</code>) and low-level packet processing.</p>
                <ul>
                    <li><strong>Pointer Arithmetic:</strong> Scaling pointer additions by the byte size of the underlying type.</li><li><strong>void*:</strong> Generic raw pointer that can hold any object address but cannot be directly dereferenced.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$p + k = \text{(uintptr\_t)}p + k \times \text{sizeof}(*p)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Pointer Arithmetic & Memory Step Lab</div>
            <div class="lab-subtitle">Step pointers forward and backward across different primitive data types and observe scaled memory address increments in hexadecimal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pointer Type (0=char*, 1=short*, 2=int*, 3=double*)</span><span class="ctrl-val" id="cpr_step_type_l3_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_step_type_l3" min="0" max="3" step="1" value="2" oninput="document.getElementById('cpr_step_type_l3_val').innerText = this.value + ''; updateLab_cprogramming_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pointer Increment Step Count ($k$)</span><span class="ctrl-val" id="cpr_step_count_l3_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_step_count_l3" min="1" max="8" step="1" value="3" oninput="document.getElementById('cpr_step_count_l3_val').innerText = this.value + ''; updateLab_cprogramming_3();">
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
                <div class="ro-label">Total Byte Advance</div>
                <div class="ro-val" id="cpr_step_bytes_l3">+12 Bytes</div>
            </div>            <div class="readout-item">
                <div class="ro-label">New Pointer Address (Hex)</div>
                <div class="ro-val" id="cpr_target_addr_l3">0x7FFE000C</div>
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
        <div class="quiz-q-wrap" id="q-cprogramming_l3_q1">
            <div class="quiz-q-text">If <code>int *p</code> points to address <code>0x2000</code>, what address does <code>p + 2</code> point to on a 32-bit integer system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q1', 0)">A) 0x2008 (0x2000 + 2 * 4 bytes)</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q1', 1)">B) 0x2002</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q1', 2)">C) 0x2004</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q1', 3)">D) 0x2016</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l3_q2">
            <div class="quiz-q-text">What operator in C is used to obtain the physical memory address of a variable?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q2', 0)">A) The address-of operator <code>&amp;</code></button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q2', 1)">B) The dereference operator <code>*</code></button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q2', 2)">C) The sizeof operator</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q2', 3)">D) The arrow operator <code>-&gt;</code></button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l3_q3">
            <div class="quiz-q-text">Why can a <code>void*</code> generic pointer NOT be dereferenced directly using <code>*ptr</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q3', 0)">A) Because <code>void</code> has an incomplete type with no defined byte size, so the compiler does not know how many bytes to read</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q3', 1)">B) Because <code>void*</code> is illegal in the C language</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q3', 2)">C) Because it deletes the variable from memory</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l3_q3', 3)">D) Because it only points to sound cards</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Pointers & Memory Addressing Specialist</h4>
            <p>Demonstrates mastery of memory addresses, pointer arithmetic scaling, dereferencing, and generic buffer pointer manipulations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpr3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: STRUCTS, UNIONS, BYTE PADDING & ALIGNMENT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Structs, Unions, Byte Padding & Alignment</div>
            <div class="level-subtitle">Engineer composite data structures, understand natural CPU alignment, calculate padding bytes, and manipulate unions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Composite Structures and Struct Memory Layout</h3>
                <p>A <code>struct</code> in C groups heterogeneous variables together into a single composite type: <code>struct WaferBatch { int id; float thickness; char status; };</code>. Struct fields are accessed using the dot operator <code>batch.id</code> or arrow operator <code>ptr-&gt;id</code>.</p>
                <p>Struct fields are laid out in memory in the exact order they are declared in source code, but the compiler inserts invisible 'padding bytes' to satisfy CPU memory alignment requirements.</p>
                <ul>
                    <li><strong>Dot Operator (<code>.</code>):</strong> Accessing members of a direct struct instance.</li><li><strong>Arrow Operator (<code>-&gt;</code>):</strong> Syntactic sugar for dereferencing a pointer and accessing a member: <code>p-&gt;x \equiv (*p).x</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{struct Node } \{ \text{int data}; \; \text{struct Node *next}; \}; \implies \text{ptr->next} \equiv (*\text{ptr}).\text{next}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Hardware Alignment Rules and Padding Holes</h3>
                <p>CPUs fetch data from memory most efficiently when $k$-byte primitives are aligned at memory addresses that are multiples of $k$ (e.g. 4-byte integers at multiples of 4, 8-byte doubles at multiples of 8).</p>
                <p>Consider <code>struct Bad { char a; int b; char c; };</code>. Field <code>a</code> takes 1 byte, followed by 3 wasted padding bytes so <code>b</code> aligns at 4! Then <code>c</code> takes 1 byte, followed by 3 tail padding bytes—wasting 6 bytes out of 12! Reordering fields saves 33% RAM!</p>
                <ul>
                    <li><strong>Natural Alignment:</strong> Memory address must be divisible by member size ($Addr \pmod k == 0$).</li><li><strong>Tail Padding:</strong> Added to make total struct size a multiple of its largest member's alignment.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{sizeof}(\text{struct}) = \text{Offset}(\text{last}) + \text{sizeof}(\text{last}) + \text{Padding}_{\text{tail}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Unions and Bit-Fields</h3>
                <p>A <code>union</code> shares the exact same memory location among all its members! Its total size is equal to its largest single member. Writing to one member overwrites the others, enabling type punning and low-level protocol parsing.</p>
                <p>Bit-fields allow packing integer variables into specific bit widths: <code>struct Flags { unsigned int is_ready : 1; unsigned int error_code : 3; };</code>—packing multiple status flags into a single byte!</p>
                <ul>
                    <li><strong>Union:</strong> Mutually exclusive member storage sharing the same base memory address.</li><li><strong>Bit-Field:</strong> Specifying explicit bit allocations for hardware register mapping.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{sizeof}(\text{union}) = \max_{m} \text{sizeof}(m) \quad (\text{Shared Base Address})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Struct Padding & Field Reordering Lab</div>
            <div class="lab-subtitle">Compare memory layout and padding bytes between naive field ordering and optimal descending size ordering to eliminate wasted RAM.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Struct Ordering Mode (0=Naive Char-Int-Char-Double, 1=Optimized Double-Int-Char-Char)</span><span class="ctrl-val" id="cpr_field_order_l4_val">0</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_field_order_l4" min="0" max="1" step="1" value="0" oninput="document.getElementById('cpr_field_order_l4_val').innerText = this.value + ''; updateLab_cprogramming_4();">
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
                <div class="ro-label">Total Struct Size (sizeof)</div>
                <div class="ro-val" id="cpr_struct_size_l4">24 Bytes (8 Bytes Wasted Padding)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Packing Efficiency</div>
                <div class="ro-val" id="cpr_mem_eff_l4">58.3% (Sub-optimal)</div>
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
        <div class="quiz-q-wrap" id="q-cprogramming_l4_q1">
            <div class="quiz-q-text">Why do modern C compilers insert padding bytes between struct members?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q1', 0)">A) To ensure data types are aligned to memory addresses that match hardware bus boundaries for optimal CPU access</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q1', 1)">B) To make the compiled binary larger to fill up the hard drive</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q1', 2)">C) To encrypt the data against hackers</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q1', 3)">D) To slow down the program execution</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l4_q2">
            <div class="quiz-q-text">What is the memory size of a <code>union</code> in C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q2', 0)">A) At least the size of its largest member, with members sharing the same base address</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q2', 1)">B) The sum of the sizes of all its members</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q2', 2)">C) Always 4 bytes</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q2', 3)">D) Zero bytes</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l4_q3">
            <div class="quiz-q-text">If a struct contains <code>char c; int i; char d; double x;</code> on a 64-bit architecture, what is the best way to minimize its size?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q3', 0)">A) Reorder fields in descending order of size: <code>double x; int i; char c; char d;</code></button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q3', 1)">B) Convert all variables to strings</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q3', 2)">C) Delete the struct definition</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l4_q3', 3)">D) Change the compiler to Python</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Data Layout & Alignment Engineer</h4>
            <p>Certifies competence in composite struct memory layout, natural CPU alignment, padding elimination, and bit-field manipulation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpr4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: DYNAMIC MEMORY ALLOCATION & UNDEFINED BEHAVIOR -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate</div>
            <div class="level-title">Dynamic Memory Allocation & Undefined Behavior</div>
            <div class="level-subtitle">Master heap allocators (malloc, calloc, realloc, free), memory leak prevention, AddressSanitizer (ASan), and Undefined Behavior.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Heap and Dynamic Allocation (<code>malloc</code>, <code>free</code>)</h3>
                <p>Stack memory is fast and automatically freed, but stack frames have fixed sizes and disappear when functions return. For dynamic datasets whose size is only known at runtime, we allocate heap memory using <code>malloc(size_t bytes)</code>.</p>
                <p><code>malloc()</code> returns a <code>void*</code> pointing to the allocated block (or <code>NULL</code> if memory is exhausted). When finished, you MUST invoke <code>free(ptr)</code>. Forgetting to free memory creates a 'Memory Leak', which exhausts server RAM over time.</p>
                <ul>
                    <li><strong>malloc:</strong> Allocates uninitialized memory on the heap.</li><li><strong>calloc:</strong> Allocates and zeroes out memory.</li><li><strong>realloc:</strong> Resizes an existing heap allocation, copying data if necessary.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{int *arr} = (\text{int*})\text{malloc}(N \times \text{sizeof}(\text{int})); \quad \text{free}(\text{arr});$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>The Perils of Undefined Behavior (UB)</h3>
                <p>In C, 'Undefined Behavior' (UB) means the C standard places no requirements on what the program does: it may crash, output nonsense, or appear to work while silently corrupting memory. The compiler assumes UB never happens and optimizes code aggressively!</p>
                <p>Common UB includes: Buffer Overflow, Use-After-Free (dereferencing a freed pointer), Double Free, Signed Integer Overflow, and Dereferencing a NULL pointer.</p>
                <ul>
                    <li><strong>Use-After-Free:</strong> Reading or writing to memory after calling <code>free(ptr)</code>.</li><li><strong>Double Free:</strong> Calling <code>free(ptr)</code> twice on the same memory address.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UB: } \text{free}(p); \quad *p = 10; \implies \text{Silent Heap Corruption / Security Exploit}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Sanitizers: AddressSanitizer (ASan) & Valgrind</h3>
                <p>Debugging C memory bugs manually is notoriously difficult. Modern engineering relies on compiler-integrated sanitizers like AddressSanitizer (<code>-fsanitize=address</code>) and UndefinedBehaviorSanitizer (<code>-fsanitize=undefined</code>).</p>
                <p>ASan instruments memory accesses with 'shadow memory', surrounding heap allocations with poison redzones. If your code reads even 1 byte out-of-bounds, ASan immediately crashes the program with a detailed stack trace pinpointing the line!</p>
                <ul>
                    <li><strong>AddressSanitizer (ASan):</strong> Fast memory error detector catching overflows and use-after-free.</li><li><strong>Shadow Memory:</strong> 1 byte of shadow memory tracking the validity of 8 bytes of application RAM.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Shadow Address} = (\text{App Address} \gg 3) + \text{Offset}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Heap Allocation & ASan Redzone Simulator</div>
            <div class="lab-subtitle">Simulate dynamic buffer allocation and test how AddressSanitizer intercepts out-of-bounds index reads inside poisoned shadow redzones.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Allocated Buffer Size (Ints)</span><span class="ctrl-val" id="cpr_buf_alloc_l5_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_buf_alloc_l5" min="4" max="32" step="4" value="8" oninput="document.getElementById('cpr_buf_alloc_l5_val').innerText = this.value + ''; updateLab_cprogramming_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Buffer Access Target Index</span><span class="ctrl-val" id="cpr_access_idx_l5_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_access_idx_l5" min="0" max="15" step="1" value="8" oninput="document.getElementById('cpr_access_idx_l5_val').innerText = this.value + ''; updateLab_cprogramming_5();">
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
                <div class="ro-label">Memory Access Status</div>
                <div class="ro-val" id="cpr_access_status_l5">HEAP-BUFFER-OVERFLOW (ASan Caught)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Shadow Memory State</div>
                <div class="ro-val" id="cpr_shadow_byte_l5">0xFA (AddressSanitizer Redzone)</div>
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
        <div class="quiz-q-wrap" id="q-cprogramming_l5_q1">
            <div class="quiz-q-text">What happens when you call <code>free(ptr)</code> twice on the same heap pointer (Double Free)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q1', 0)">A) It triggers Undefined Behavior and corrupts the internal free-list metadata of the heap allocator</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q1', 1)">B) It frees the memory twice as fast</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q1', 2)">C) It creates a second heap block</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q1', 3)">D) The compiler ignores it completely</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l5_q2">
            <div class="quiz-q-text">How does AddressSanitizer (ASan) detect out-of-bounds heap accesses with minimal overhead?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q2', 0)">A) By surrounding allocations with poisoned redzones and tracking valid bytes using shadow memory</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q2', 1)">B) By running code inside a slow Python virtual machine</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q2', 2)">C) By reading log files on disk</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q2', 3)">D) By asking the user for confirmation on every pointer read</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l5_q3">
            <div class="quiz-q-text">What is the key difference between <code>malloc()</code> and <code>calloc()</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q3', 0)">A) <code>calloc()</code> initializes all allocated bytes to zero, whereas <code>malloc()</code> leaves memory uninitialized with garbage values</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q3', 1)">B) <code>malloc()</code> can only allocate 10 bytes</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q3', 2)">C) <code>calloc()</code> allocates memory in the CPU cache instead of RAM</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l5_q3', 3)">D) There is no difference</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Heap Architecture & Memory Safety Master</h4>
            <p>Certifies mastery of dynamic heap management, leak detection, AddressSanitizer instrumentation, and undefined behavior elimination.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpr5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: CUSTOM MEMORY ALLOCATORS & CACHE-LINE ALIGNMENT -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Post-Graduate</div>
            <div class="level-title">Custom Memory Allocators & Cache-Line Alignment</div>
            <div class="level-subtitle">Engineer high-performance memory allocators: Arena bump allocators, slab/pool allocators, buddy systems, and cache-line false sharing mitigation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Arena (Bump) Allocators for Game Engines & Fabs</h3>
                <p>Standard <code>malloc()</code> has overhead: it maintains metadata headers per block and uses mutex locks for thread safety. In high-frequency telemetry and frame loops, calling <code>malloc()</code> thousands of times per second degrades performance.</p>
                <p>An Arena Allocator pre-reserves a large contiguous memory block (e.g. 64 MB). Allocating memory simply advances an offset integer pointer ('bumping the pointer'). Freeing everything takes $O(1)$ time: simply resetting the offset pointer back to zero!</p>
                <ul>
                    <li><strong>Bump Pointer:</strong> <code>offset += size; return base + offset;</code> executed in single-digit nanoseconds.</li><li><strong>Zero Fragmentation:</strong> All allocations reside in a single contiguous block freed simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{void *p} = \text{arena.curr}; \quad \text{arena.curr} += \text{Align}(\text{size}); \quad \text{FreeAll}() \implies \text{arena.curr} = \text{arena.base}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Fixed-Size Slab and Pool Allocators</h3>
                <p>When software repeatedly creates and destroys millions of identical objects (like wafer defect records or network packets), general-purpose allocators suffer from heap fragmentation.</p>
                <p>A Pool Allocator pre-allocates an array of fixed-size slots and threads an embedded singly linked list ('freelist') through the empty slots. Allocating pops the head of the freelist ($O(1)$), and freeing pushes the slot back onto the head ($O(1)$) with zero fragmentation!</p>
                <ul>
                    <li><strong>Freelist:</strong> Pointers embedded inside inactive slots pointing to the next available block.</li><li><strong>O(1) Determinism:</strong> Predictable allocation and deallocation latency essential for hard real-time systems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Alloc: } p = \text{freelist}; \; \text{freelist} = p\text{->next}; \quad \text{Free: } p\text{->next} = \text{freelist}; \; \text{freelist} = p;$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Cache-Line Alignment and False Sharing</h3>
                <p>Modern CPU architectures load data into L1/L2/L3 caches in chunks of 64 bytes called 'Cache Lines'. If two separate threads on different CPU cores write to independent variables that happen to share the same 64-byte cache line, performance collapses.</p>
                <p>The CPU cache coherence hardware (MESI protocol) constantly invalidates the cache line across cores, causing 'False Sharing'. We use <code>_Alignas(64)</code> to align thread-local state onto private cache lines.</p>
                <ul>
                    <li><strong>Cache Line:</strong> The 64-byte atomic transfer granularity between CPU caches and main memory.</li><li><strong>False Sharing:</strong> Cache line bouncing between cores caused by concurrent independent writes to adjacent memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{struct ThreadWorker } \{ \text{alignas}(64) \quad \text{uint64\_t ops\_counter}; \};$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Arena vs Malloc Allocation Speed Lab</div>
            <div class="lab-subtitle">Benchmark 1,000,000 object allocations comparing standard <code>malloc()</code> free-list traversal against Arena bump allocation latency.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Allocation Count ($N$ objects)</span><span class="ctrl-val" id="cpr_alloc_count_l6_val">1000000</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_alloc_count_l6" min="100000" max="2000000" step="100000" value="1000000" oninput="document.getElementById('cpr_alloc_count_l6_val').innerText = this.value + ''; updateLab_cprogramming_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Engine (0=libc malloc, 1=Arena Bump Allocator)</span><span class="ctrl-val" id="cpr_allocator_l6_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_allocator_l6" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpr_allocator_l6_val').innerText = this.value + ''; updateLab_cprogramming_6();">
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
                <div class="ro-label">Total Execution Time</div>
                <div class="ro-val" id="cpr_bench_time_l6">2.8 ms (Arena Bump)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Allocation Throughput</div>
                <div class="ro-val" id="cpr_throughput_l6">357 Million Allocations/Sec</div>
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
        <div class="quiz-q-wrap" id="q-cprogramming_l6_q1">
            <div class="quiz-q-text">Why is an Arena (Bump) allocator dramatically faster than <code>malloc()</code> for temporary batch allocations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q1', 0)">A) It allocates by incrementing an offset pointer in a pre-allocated buffer without locks or individual metadata headers</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q1', 1)">B) It uses quantum computing algorithms</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q1', 2)">C) It converts C into assembly language automatically</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q1', 3)">D) It saves all allocations to a database</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l6_q2">
            <div class="quiz-q-text">What causes 'False Sharing' in multi-threaded C applications running on multi-core CPUs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q2', 0)">A) Independent variables modified by different threads reside on the same 64-byte cache line, causing constant cache invalidations</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q2', 1)">B) Threads share passwords over the local network</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q2', 2)">C) Two threads try to read the same read-only variable</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q2', 3)">D) The operating system runs out of file descriptors</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l6_q3">
            <div class="quiz-q-text">How does a Pool (Slab) allocator achieve deterministic $O(1)$ deallocation without memory fragmentation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q3', 0)">A) It manages identical fixed-size slots using an embedded singly linked freelist threaded through vacant slots</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q3', 1)">B) It invokes the Linux kernel <code>reboot</code> system call</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q3', 2)">C) It shifts all memory down to fill gaps</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l6_q3', 3)">D) It compresses all data using zip format</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Custom Allocator & Cache Architecture Principal</h4>
            <p>Certifies advanced competence in arena allocators, fixed-size slab managers, cache-line alignment, and false-sharing mitigation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpr6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: LOCK-FREE CONCURRENCY, MEMORY MODELS & STRICT ALIASING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Lock-Free Concurrency, Memory Models & Strict Aliasing</div>
            <div class="level-subtitle">Master C11 atomics (<code>stdatomic.h</code>), acquire/release memory fences, strict aliasing optimization, and Link-Time Optimization (LTO).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>C11 Atomics & Hardware Memory Ordering</h3>
                <p>Traditional mutex locks put threads to sleep via kernel futexes, incurring microsecond context switch penalties. Lock-free programming uses CPU atomic instructions (<code>atomic_compare_exchange_strong</code>) operating directly on memory bus hardware.</p>
                <p>Modern out-of-order CPUs and compilers reorder instructions for performance. C11 <code>&lt;stdatomic.h&gt;</code> provides explicit memory models: <code>memory_order_relaxed</code>, <code>memory_order_acquire</code>, <code>memory_order_release</code>, and <code>memory_order_seq_cst</code>.</p>
                <ul>
                    <li><strong>Acquire-Release Semantics:</strong> Guarantees preceding writes are visible to other threads acquiring the atomic variable.</li><li><strong>Compare-and-Swap (CAS):</strong> Hardware primitive atomically updating a memory value only if it matches an expected value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{atomic\_compare\_exchange\_weak}(\&var, \&expected, desired) \implies \text{Hardware CAS Primitive}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>The Strict Aliasing Rule and Pointer Casting</h3>
                <p>Can the compiler assume that <code>int *a</code> and <code>float *b</code> point to different memory locations? Under ISO C's Strict Aliasing Rule, two pointers of incompatible types are assumed NEVER to alias the same memory address.</p>
                <p>This allows compilers to keep values in CPU registers without constantly reloading from RAM. Casting pointers across incompatible types (e.g. <code>*(int*)&amp;my_float</code>) violates strict aliasing, leading to disastrous miscompilations. The standard-compliant solution is <code>memcpy()</code>!</p>
                <ul>
                    <li><strong>Strict Aliasing:</strong> Optimization rule assuming pointers of distinct types do not point to the same memory.</li><li><strong>Type Punning:</strong> Reading memory as a different type; safe via <code>memcpy()</code> or unions in C99/C11.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Safe Reinterpretation: } \text{memcpy}(\&dest\_int, \&src\_float, \text{sizeof}(\text{int})); \quad (\text{Zero UB, Optimized Away})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Link-Time Optimization (LTO) and Whole-Program Analysis</h3>
                <p>Historically, C compilers compiled each <code>.c</code> translation unit in complete isolation, unable to inline functions across separate files. Link-Time Optimization (<code>-flto</code>) preserves intermediate representation (GIMPLE/LLVM IR) until link time.</p>
                <p>The linker analyzes the entire application graph, performing whole-program dead code elimination, devirtualization, and cross-file function inlining, yielding up to 25% throughput speedups in production foundry firmware.</p>
                <ul>
                    <li><strong>LTO (-flto):</strong> Cross-module inlining and dead-code pruning performed at link time.</li><li><strong>Whole-Program Devirtualization:</strong> Converting indirect function pointer calls into direct inline calls.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TU}_1\text{.o} + \text{TU}_2\text{.o} \xrightarrow{\text{LTO Linker}} \text{Inter-procedural Inlining} \to \text{Maximized Machine Binary}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Lock-Free Ring Buffer & CAS Contention Lab</div>
            <div class="lab-subtitle">Simulate lock-free single-producer single-consumer (SPSC) vs multi-producer CAS queues under varying core thread contention.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent Worker Threads</span><span class="ctrl-val" id="cpr_threads_l7_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_threads_l7" min="2" max="32" step="2" value="8" oninput="document.getElementById('cpr_threads_l7_val').innerText = this.value + ''; updateLab_cprogramming_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Ordering Model (0=seq_cst, 1=acquire/release)</span><span class="ctrl-val" id="cpr_mem_model_l7_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpr_mem_model_l7" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpr_mem_model_l7_val').innerText = this.value + ''; updateLab_cprogramming_7();">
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
                <div class="ro-label">Lock-Free Queue Throughput</div>
                <div class="ro-val" id="cpr_q_throughput_l7">48.5 Million Ops/Sec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Average CAS Contention Retries</div>
                <div class="ro-val" id="cpr_cas_retries_l7">1.2 Retries/Op</div>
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
        <div class="quiz-q-wrap" id="q-cprogramming_l7_q1">
            <div class="quiz-q-text">What is the key performance benefit of <code>memory_order_acquire</code> and <code>memory_order_release</code> over <code>memory_order_seq_cst</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q1', 0)">A) Acquire/release synchronizes only relevant read/write dependencies without enforcing expensive total global memory bus serialization</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q1', 1)">B) It turns off memory encryption</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q1', 2)">C) It doubles the size of RAM</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q1', 3)">D) It prevents programs from running on multiple cores</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l7_q2">
            <div class="quiz-q-text">Under the ISO C Strict Aliasing Rule, what is the standard-compliant, portable way to renumber a float's bits as an integer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q2', 0)">A) Use <code>memcpy(&amp;my_int, &amp;my_float, sizeof(int));</code> which compilers optimize to a single register move</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q2', 1)">B) Use <code>*(int*)&amp;my_float;</code> directly</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q2', 2)">C) Print the float to a text file and read it back</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q2', 3)">D) Cast the pointer to <code>void***</code></button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cprogramming_l7_q3">
            <div class="quiz-q-text">What optimization does Link-Time Optimization (LTO) enable that traditional compilation cannot do?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q3', 0)">A) Inlining functions and pruning dead code across separate <code>.c</code> source files during the linking stage</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q3', 1)">B) Translating C directly into HTML</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q3', 2)">C) Downloading code from GitHub at runtime</button>                <button class="quiz-option" onclick="checkQuiz('cprogramming_l7_q3', 3)">D) Running C binaries without an operating system</button>
            </div>
            <div class="quiz-explanation" id="exp-cprogramming_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fellow of C Systems & Concurrency Architecture</h4>
            <p>The highest distinction in low-level systems engineering, recognizing mastery of atomic memory models, lock-free queues, and whole-program optimizations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpr7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Low-Level Systems & C Architecture Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CPR-L1-00000000-VERIFIED</div>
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
    "cprogramming_l1_q1": {
        "correct": 0,
        "exp": "In the ISO C standard, program execution commences at the main() function."
    },
    "cprogramming_l1_q2": {
        "correct": 0,
        "exp": "By definition in C, sizeof(char) is always 1 byte, which on modern systems consists of exactly 8 bits (CHAR_BIT)."
    },
    "cprogramming_l1_q3": {
        "correct": 0,
        "exp": "`<stdio.h> stands for Standard Input/Output and declares input/output functions including printf`."
    },
    "cprogramming_l2_q1": {
        "correct": 0,
        "exp": "C strings are null-terminated (\\0). Library functions scan memory sequentially until encountering the null byte."
    },
    "cprogramming_l2_q2": {
        "correct": 0,
        "exp": "Element address is Base + (Index * sizeof(type)). $0x1000 + (3 \\times 4) = 0x1000 + 12 = 0x100C$."
    },
    "cprogramming_l2_q3": {
        "correct": 0,
        "exp": "In C, exactly zero (0) evaluates to False; any non-zero integer evaluates to True."
    },
    "cprogramming_l3_q1": {
        "correct": 0,
        "exp": "Pointer arithmetic scales increments by the size of the referenced type: $2 \\times \\text{sizeof}(int) = 2 \\times 4 = 8$ bytes, yielding 0x2008."
    },
    "cprogramming_l3_q2": {
        "correct": 0,
        "exp": "The unary ampersand & operator returns a pointer representing the memory address of its operand."
    },
    "cprogramming_l3_q3": {
        "correct": 0,
        "exp": "Dereferencing requires knowing the type and byte width of the target data; since void has no size, it must be cast to a concrete type (e.g. int*) first."
    },
    "cprogramming_l4_q1": {
        "correct": 0,
        "exp": "CPUs access memory in word-sized chunks; unaligned memory accesses cause hardware performance penalties or bus errors, so compilers insert padding bytes."
    },
    "cprogramming_l4_q2": {
        "correct": 0,
        "exp": "A union overlays all its members at the same base memory address; its total size is dictated by its largest member (plus alignment requirements)."
    },
    "cprogramming_l4_q3": {
        "correct": 0,
        "exp": "Ordering fields by descending alignment (8-byte double, 4-byte int, followed by 1-byte chars) eliminates interior padding holes and minimizes struct size."
    },
    "cprogramming_l5_q1": {
        "correct": 0,
        "exp": "Freeing an already-freed pointer corrupts the allocator's internal tracking lists, causing crashes or dangerous security vulnerabilities."
    },
    "cprogramming_l5_q2": {
        "correct": 0,
        "exp": "ASan maps application memory to shadow memory; accessing a byte whose shadow bits mark it as a redzone triggers an immediate fatal exception."
    },
    "cprogramming_l5_q3": {
        "correct": 0,
        "exp": "malloc() returns raw uninitialized memory containing whatever data was previously there; calloc() zeroes out all allocated memory bytes."
    },
    "cprogramming_l6_q1": {
        "correct": 0,
        "exp": "Arena allocators advance a single bump pointer in nanoseconds with zero metadata per object, freeing the entire block in $O(1)$ time."
    },
    "cprogramming_l6_q2": {
        "correct": 0,
        "exp": "When two cores modify distinct variables within the same 64-byte cache line, the MESI cache coherence protocol repeatedly invalidates and reloads the line across cores."
    },
    "cprogramming_l6_q3": {
        "correct": 0,
        "exp": "Pool allocators carve memory into uniform slots; freeing an object simply links the slot back onto the freelist head in constant $O(1)$ time."
    },
    "cprogramming_l7_q1": {
        "correct": 0,
        "exp": "Sequentially consistent (seq_cst) requires full hardware memory barriers across all cores; acquire-release only enforces ordering between participating reader and writer threads."
    },
    "cprogramming_l7_q2": {
        "correct": 0,
        "exp": "memcpy() does not violate strict aliasing and modern optimizing compilers (GCC/Clang) recognize the pattern and compile it down to a zero-cost register move."
    },
    "cprogramming_l7_q3": {
        "correct": 0,
        "exp": "LTO defers code generation to the linker, allowing whole-program inter-procedural analysis and cross-translation-unit function inlining."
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
        "title": "C Syntax Apprentice",
        "sub": "CPR-L1",
        "desc": "Demonstrates foundational comprehension of C compilation stages, primitive data types, memory sizes, and standard I/O."
    },
    "2": {
        "title": "Array & String Memory Practitioner",
        "sub": "CPR-L2",
        "desc": "Certifies proficiency in array memory offsets, iterative control loops, and null-terminated string buffer architectures."
    },
    "3": {
        "title": "Pointers & Memory Addressing Specialist",
        "sub": "CPR-L3",
        "desc": "Demonstrates mastery of memory addresses, pointer arithmetic scaling, dereferencing, and generic buffer pointer manipulations."
    },
    "4": {
        "title": "Data Layout & Alignment Engineer",
        "sub": "CPR-L4",
        "desc": "Certifies competence in composite struct memory layout, natural CPU alignment, padding elimination, and bit-field manipulation."
    },
    "5": {
        "title": "Heap Architecture & Memory Safety Master",
        "sub": "CPR-L5",
        "desc": "Certifies mastery of dynamic heap management, leak detection, AddressSanitizer instrumentation, and undefined behavior elimination."
    },
    "6": {
        "title": "Custom Allocator & Cache Architecture Principal",
        "sub": "CPR-L6",
        "desc": "Certifies advanced competence in arena allocators, fixed-size slab managers, cache-line alignment, and false-sharing mitigation."
    },
    "7": {
        "title": "Fellow of C Systems & Concurrency Architecture",
        "sub": "CPR-L7",
        "desc": "The highest distinction in low-level systems engineering, recognizing mastery of atomic memory models, lock-free queues, and whole-program optimizations."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscpr' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CPR-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_cprogramming_1() {

                        const t = parseInt(document.getElementById('cpr_type_choice_l1').value);
                        const sizes = ['1 Byte (8 Bits)', '2 Bytes (16 Bits)', '4 Bytes (32 Bits)', '8 Bytes (64 Bits)'];
                        const ranges = [
                            '-128 to +127',
                            '-32,768 to +32,767',
                            '-2,147,483,648 to +2,147,483,647',
                            '-9.22 × 10¹⁸ to +9.22 × 10¹⁸'
                        ];
                        document.getElementById('cpr_size_bytes_l1').textContent = sizes[t];
                        document.getElementById('cpr_val_range_l1').textContent = ranges[t];
                    
}
function updateLab_cprogramming_2() {

                        const n = parseInt(document.getElementById('cpr_arr_len_l2').value);
                        const s = parseInt(document.getElementById('cpr_str_chars_l2').value);
                        const arrBytes = n * 4;
                        const strBytes = s + 1;
                        document.getElementById('cpr_arr_mem_l2').textContent = arrBytes + ' Bytes (Hex: 0x00 to 0x' + arrBytes.toString(16).toUpperCase() + ')';
                        document.getElementById('cpr_str_mem_l2').textContent = strBytes + ' Bytes (' + s + ' Chars + 1 Null \0)';
                    
}
function updateLab_cprogramming_3() {

                        const t = parseInt(document.getElementById('cpr_step_type_l3').value);
                        const k = parseInt(document.getElementById('cpr_step_count_l3').value);
                        const sizes = [1, 2, 4, 8];
                        const advance = k * sizes[t];
                        const base = 0x7FFE0000;
                        const target = (base + advance).toString(16).toUpperCase();
                        document.getElementById('cpr_step_bytes_l3').textContent = '+' + advance + ' Bytes (' + k + ' × ' + sizes[t] + 'B)';
                        document.getElementById('cpr_target_addr_l3').textContent = '0x' + target;
                    
}
function updateLab_cprogramming_4() {

                        const mode = parseInt(document.getElementById('cpr_field_order_l4').value);
                        let sz = 24;
                        let pad = 8;
                        let eff = '58.3% (Sub-optimal - 8B Padding)';
                        if (mode === 1) {
                            sz = 16;
                            pad = 2;
                            eff = '87.5% (Optimized - 2B Tail Padding)';
                        }
                        document.getElementById('cpr_struct_size_l4').textContent = sz + ' Bytes (' + pad + ' Bytes Padding)';
                        document.getElementById('cpr_mem_eff_l4').textContent = eff;
                    
}
function updateLab_cprogramming_5() {

                        const alloc = parseInt(document.getElementById('cpr_buf_alloc_l5').value);
                        const idx = parseInt(document.getElementById('cpr_access_idx_l5').value);
                        let status = 'Valid Heap Access (Safe)';
                        let shadow = '0x00 (Addressable RAM)';
                        if (idx >= alloc) {
                            status = 'CRASH: heap-buffer-overflow (ASan Intercepted)';
                            shadow = '0xFA (Poisoned Heap Right Redzone)';
                        }
                        document.getElementById('cpr_access_status_l5').textContent = status;
                        document.getElementById('cpr_shadow_byte_l5').textContent = shadow;
                    
}
function updateLab_cprogramming_6() {

                        const n = parseInt(document.getElementById('cpr_alloc_count_l6').value);
                        const eng = parseInt(document.getElementById('cpr_allocator_l6').value);
                        let ms = 0;
                        if (eng === 0) {
                            ms = (n * 0.000075).toFixed(1);
                        } else {
                            ms = (n * 0.0000028).toFixed(1);
                        }
                        const tp = Math.round((n / (parseFloat(ms) / 1000.0)) / 1000000);
                        document.getElementById('cpr_bench_time_l6').textContent = ms + ' ms (' + (eng === 1 ? 'Arena Bump' : 'libc malloc') + ')';
                        document.getElementById('cpr_throughput_l6').textContent = tp + ' Million Allocs/Sec';
                    
}
function updateLab_cprogramming_7() {

                        const threads = parseInt(document.getElementById('cpr_threads_l7').value);
                        const model = parseInt(document.getElementById('cpr_mem_model_l7').value);
                        let tp = (60.0 - threads * 1.2 + (model === 1 ? 12.0 : 0)).toFixed(1);
                        let retries = (0.2 + threads * 0.15).toFixed(1);
                        document.getElementById('cpr_q_throughput_l7').textContent = tp + ' Million Ops/Sec';
                        document.getElementById('cpr_cas_retries_l7').textContent = retries + ' Retries/Op';
                    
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
    updateLab_cprogramming_1();
    updateLab_cprogramming_2();
    updateLab_cprogramming_3();
    updateLab_cprogramming_4();
    updateLab_cprogramming_5();
    updateLab_cprogramming_6();
    updateLab_cprogramming_7();
    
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
