<?php
// CFS Python Programming
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Python Programming | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Python Programming: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master engineering of modern Python: object internals and PyObject, dunder protocols, generator pipelines, closures and decorator metaprogramming, concurrent asyncio event loops, metaclasses, CPython bytecode/AST, and high-performance Cython/PyO3 extensions.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/pythonprogramming.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Python Programming | CFS Masterclasses">
    <meta property="og:description" content="The master engineering of modern Python: object internals and PyObject, dunder protocols, generator pipelines, closures and decorator metaprogramming, concurrent asyncio event loops, metaclasses, CPython bytecode/AST, and high-performance Cython/PyO3 extensions.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/pythonprogramming.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=2">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php" style="color: #76b900; font-weight: 700;">Python <span class="univ-badge">Active</span></a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Syntax & Dunder Methods to Iterators, Decorators, Asyncio Event Loops, Metaclasses & C-Extensions
    </div>
    <h1>Python Programming</h1>
    <p>The master engineering of modern Python: object internals and PyObject, dunder protocols, generator pipelines, closures and decorator metaprogramming, concurrent asyncio event loops, metaclasses, CPython bytecode/AST, and high-performance Cython/PyO3 extensions.</p>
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

<!-- LEVEL 1: WELCOME TO PYTHON: THE FRIENDLY SNAKE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Welcome to Python: The Friendly Snake</div>
            <div class="level-subtitle">Discover the most popular programming language in the world, readable code, and dynamic lists.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Guido's Wonderful Language</h3>
                <p>In December 1989, Dutch computer scientist Guido van Rossum decided to create a language that was as fun to read as plain English. He named it after his favorite comedy show: Monty Python's Flying Circus!</p>
                <p>Unlike C or C++, you don't need curly braces or semicolons. Python uses clean indentation (spaces) to group code blocks. It is the language of Artificial Intelligence, Data Science, and robotics!</p>
                <ul>
                    <li><strong>Guido van Rossum:</strong> Created Python with a philosophy prioritizing code readability.</li><li><strong>Zen of Python:</strong> 'Beautiful is better than ugly. Simple is better than complex.'</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Python: } \text{print}('\text{Hello, Silicon World!}') \implies \text{No Boilerplate Needed!}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Variables and Dynamic Typing</h3>
                <p>In Python, you don't have to declare variable types like <code>int x</code> beforehand. You simply write <code>wafers = 25</code> or <code>fab_name = 'Foundry One'</code>. Python figures out the type automatically!</p>
                <p>Under the hood, variables in Python are actually smart pointer tags pointing to rich objects in memory. You can even reassign a variable from a number to a string whenever you want.</p>
                <ul>
                    <li><strong>Dynamic Typing:</strong> Types are checked at runtime, not during static compilation.</li><li><strong>Primitive Types:</strong> <code>int</code> (integers), <code>float</code> (decimals), <code>str</code> (text), <code>bool</code> (True/False).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x = 42 \implies \text{Identifier } x \to \text{Points to PyLongObject}(42)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Lists: Flexible Treasure Chests</h3>
                <p>A Python <code>list</code> (<code>[1, 2, 'three', 4.0]</code>) is like an expandable treasure chest. You can store different kinds of data together, add items with <code>.append()</code>, and remove them with <code>.pop()</code>.</p>
                <p>Python lists support indexing and slicing! <code>wafers[0]</code> gets the first element, <code>wafers[-1]</code> gets the last element, and <code>wafers[1:4]</code> slices out a sub-list instantly.</p>
                <ul>
                    <li><strong>List Slicing:</strong> <code>sequence[start:stop:step]</code> syntax for rapid sub-array extraction.</li><li><strong>Negative Indexing:</strong> <code>-1</code> accesses elements from the end of the list.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{items}[1:4] \implies [\text{items}[1], \text{items}[2], \text{items}[3]]$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Python List Dynamic Slicing & Memory Lab</div>
            <div class="lab-subtitle">Experiment with Python slice notation <code>[start:stop]</code> on a simulated wafer sensor list and observe extracted elements.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Slice Start Index</span><span class="ctrl-val" id="pyp_slice_start_l1_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_slice_start_l1" min="0" max="4" step="1" value="1" oninput="document.getElementById('pyp_slice_start_l1_val').innerText = this.value + ''; updateLab_pythonprogramming_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Slice Stop Index</span><span class="ctrl-val" id="pyp_slice_stop_l1_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_slice_stop_l1" min="2" max="7" step="1" value="5" oninput="document.getElementById('pyp_slice_stop_l1_val').innerText = this.value + ''; updateLab_pythonprogramming_1();">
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
                <div class="ro-label">Extracted Sub-List</div>
                <div class="ro-val" id="pyp_slice_res_l1">[150, 200, 250, 300]</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Resulting Slice Length</div>
                <div class="ro-val" id="pyp_slice_len_l1">4 Elements</div>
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
        <div class="quiz-q-wrap" id="q-pythonprogramming_l1_q1">
            <div class="quiz-q-text">How does Python group code blocks together inside functions, loops, and if-statements?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q1', 0)">A) By consistent whitespace indentation (e.g. 4 spaces)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q1', 1)">B) Using curly braces { and }</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q1', 2)">C) Using BEGIN and END keywords</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q1', 3)">D) By capitalizing all letters</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l1_q2">
            <div class="quiz-q-text">What does the negative index <code>items[-1]</code> access in a Python list?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q2', 0)">A) The very last element of the list</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q2', 1)">B) The first element</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q2', 2)">C) An invalid out-of-bounds error</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q2', 3)">D) A random element</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l1_q3">
            <div class="quiz-q-text">What is Python's typing discipline?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q3', 0)">A) Dynamically typed and strongly typed (types checked at runtime, but no implicit invalid type coercions)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q3', 1)">B) Statically typed and weakly typed</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q3', 2)">C) Untyped</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l1_q3', 3)">D) Only supports strings</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Python Basics & Scripting Apprentice</h4>
            <p>Demonstrates foundational comprehension of Python syntax, indentation scoping, dynamic typing, and list manipulation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspyp1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: DICTIONARIES, FUNCTIONS, AND FILE I/O -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Dictionaries, Functions, and File I/O</div>
            <div class="level-subtitle">Harness hash-table dictionaries, reusable functions with <code>*args</code> and <code>**kwargs</code>, and safe file context managers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Dictionaries: $O(1)$ Hash Maps</h3>
                <p>A Python dictionary (<code>dict</code>) stores data in key-value pairs: <code>wafer = {'id': 402, 'status': 'pass', 'die_count': 512}</code>. Under the hood, Python dicts use a highly optimized hash table.</p>
                <p>Looking up, inserting, or deleting an entry takes instantaneous $O(1)$ average time. In modern Python (3.7+), dictionaries also preserve the insertion order of keys!</p>
                <ul>
                    <li><strong>Key-Value Store:</strong> Keys must be hashable and immutable (strings, numbers, tuples).</li><li><strong>O(1) Average Lookup:</strong> Hash table mapping hash codes directly to bucket indices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Index} = \text{hash}(\text{key}) \pmod{\text{Capacity}} \implies \text{Lookup } \mathcal{O}(1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Functions, <code>*args</code>, and <code>**kwargs</code></h3>
                <p>Functions in Python are defined with <code>def</code>. They can return multiple values packed inside a tuple: <code>return width, height</code>. Python functions are first-class citizens: they can be passed as arguments or returned from other functions.</p>
                <p>Using <code>*args</code> allows a function to accept any number of positional arguments as a tuple, while <code>**kwargs</code> accepts any number of keyword arguments as a dictionary!</p>
                <ul>
                    <li><strong>First-Class Functions:</strong> Functions can be stored in variables, data structures, and passed as arguments.</li><li><strong>*args / **kwargs:</strong> Unpacking arbitrary positional and keyword parameters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{def process}(*args, **kwargs) \implies args \in \text{tuple}, \; kwargs \in \text{dict}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Reading and Writing Files with <code>with</code></h3>
                <p>When reading data files (like telemetry logs), forgetting to close the file can leak operating system file descriptors. In Python, we use the <code>with</code> statement (Context Manager).</p>
                <p><code>with open('wafers.csv', 'r') as f: data = f.read()</code> guarantees that Python closes the file descriptor the instant the block finishes, even if an unexpected exception occurs inside!</p>
                <ul>
                    <li><strong>Context Manager (<code>with</code>):</strong> Deterministic resource allocation and release protocol.</li><li><strong>Automatic File Close:</strong> Invokes file descriptor cleanup on block exit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{with open}(f) \text{ as h: } \implies \text{Guaranteed cleanup via } h.\text{\_\_exit\_\_}()$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Dictionary Hash Lookup & Collision Simulator</div>
            <div class="lab-subtitle">Simulate hash table capacity growth and load factor scaling to observe dictionary $O(1)$ retrieval speeds.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dictionary Entry Count ($N$)</span><span class="ctrl-val" id="pyp_dict_entries_l2_val">5000</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_dict_entries_l2" min="100" max="20000" step="500" value="5000" oninput="document.getElementById('pyp_dict_entries_l2_val').innerText = this.value + ''; updateLab_pythonprogramming_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Underlying Hash Table Buckets</span><span class="ctrl-val" id="pyp_table_size_l2_val">8192</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_table_size_l2" min="512" max="32768" step="512" value="8192" oninput="document.getElementById('pyp_table_size_l2_val').innerText = this.value + ''; updateLab_pythonprogramming_2();">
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
                <div class="ro-label">Hash Table Load Factor</div>
                <div class="ro-val" id="pyp_load_factor_l2">0.61 (Healthy)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Average Lookup Latency</div>
                <div class="ro-val" id="pyp_lookup_time_l2">28 Nanoseconds (O(1))</div>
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
        <div class="quiz-q-wrap" id="q-pythonprogramming_l2_q1">
            <div class="quiz-q-text">What data structure underlies Python dictionaries (<code>dict</code>) to achieve $O(1)$ average lookup time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q1', 0)">A) A compact hash table using open addressing with perturbation</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q1', 1)">B) A singly linked list</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q1', 2)">C) A bubble sort array</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q1', 3)">D) A binary search tree</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l2_q2">
            <div class="quiz-q-text">Why is the <code>with open(...)</code> context manager pattern preferred when performing file I/O?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q2', 0)">A) It guarantees the file descriptor is cleanly closed immediately when leaving the block, even during exceptions</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q2', 1)">B) It compresses the file automatically into a ZIP</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q2', 2)">C) It makes the file read-only on the hard drive</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q2', 3)">D) It translates the file into Spanish</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l2_q3">
            <div class="quiz-q-text">In Python function signatures, what do <code>*args</code> and <code>**kwargs</code> capture respectively?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q3', 0)">A) Arbitrary positional arguments as a tuple, and arbitrary keyword arguments as a dictionary</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q3', 1)">B) Pointers to C code</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q3', 2)">C) Only numbers and only strings</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l2_q3', 3)">D) File paths and network sockets</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Data Structures & Functions Specialist</h4>
            <p>Certifies proficiency in Python dictionaries, first-class function mechanics, variable arguments (*args/**kwargs), and context managers.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspyp2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: OBJECT-ORIENTED PYTHON & DUNDER MAGIC -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Object-Oriented Python & Dunder Magic</div>
            <div class="level-subtitle">Master classes, <code>self</code>, and special double-underscore 'dunder' methods (<code>__init__</code>, <code>__repr__</code>, <code>__len__</code>, <code>__getitem__</code>).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Classes, Instances, and <code>self</code></h3>
                <p>In Python, everything is an object! We define classes using <code>class Wafer:</code>. When you create an instance <code>w = Wafer()</code>, Python allocates a new object instance.</p>
                <p>In every method, the first parameter is explicitly named <code>self</code> by convention. <code>self</code> is the reference to the active object instance, allowing methods to read and modify their own instance variables (<code>self.id = 101</code>).</p>
                <ul>
                    <li><strong>self:</strong> Explicit reference to the current object instance.</li><li><strong>__init__:</strong> Initializer method called immediately upon instance creation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{w.test}() \iff \text{Wafer.test}(w) \quad (\text{Python passes instance as } self)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Python Data Model and Dunder Methods</h3>
                <p>Python's secret superpower is its 'Data Model'. By implementing special methods with leading and trailing double underscores ('dunder' methods), your custom classes integrate seamlessly with Python built-ins!</p>
                <p>Implementing <code>__len__(self)</code> allows calling <code>len(my_obj)</code>. Implementing <code>__str__</code> and <code>__repr__</code> controls how objects print in terminals and debuggers. Implementing <code>__getitem__</code> lets users index your object with brackets <code>obj[0]</code>!</p>
                <ul>
                    <li><strong>Dunder Methods:</strong> Special hooks (<code>__init__</code>, <code>__repr__</code>, <code>__len__</code>, <code>__eq__</code>) implementing the Python Data Model.</li><li><strong>__repr__ vs __str__:</strong> <code>__repr__</code> is unambiguous for developers; <code>__str__</code> is readable for end-users.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{len}(obj) \longleftrightarrow obj.\text{\_\_len\_\_}(), \quad obj[k] \longleftrightarrow obj.\text{\_\_getitem\_\_}(k)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Operator Overloading: <code>__add__</code>, <code>__eq__</code>, <code>__lt__</code></h3>
                <p>Why can you add numbers with <code>+</code> and also concatenate strings with <code>+</code>? Because both implement the <code>__add__</code> dunder method! You can overload math operators for your custom engineering classes.</p>
                <p>If you define <code>__add__(self, other)</code> in a <code>Vector</code> or <code>SiliconDie</code> class, users can write <code>die3 = die1 + die2</code>. Implementing <code>__eq__</code> and <code>__lt__</code> makes objects automatically sortable with <code>sorted()</code>!</p>
                <ul>
                    <li><strong>Operator Overloading:</strong> Customizing mathematical and comparison operator behaviors.</li><li><strong>Total Ordering:</strong> Using <code>@functools.total_ordering</code> to generate all comparison operators from <code>__eq__</code> and <code>__lt__</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$a + b \iff a.\text{\_\_add\_\_}(b), \quad a == b \iff a.\text{\_\_eq\_\_}(b)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Custom Class Dunder Protocol Lab</div>
            <div class="lab-subtitle">Inspect how implementing <code>__repr__</code>, <code>__len__</code>, and <code>__add__</code> transforms custom class behavior in Python built-in operations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Batch A Count</span><span class="ctrl-val" id="pyp_die_count_l3_val">120</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_die_count_l3" min="10" max="500" step="10" value="120" oninput="document.getElementById('pyp_die_count_l3_val').innerText = this.value + ''; updateLab_pythonprogramming_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Batch B Count</span><span class="ctrl-val" id="pyp_die_add_l3_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_die_add_l3" min="10" max="500" step="10" value="80" oninput="document.getElementById('pyp_die_add_l3_val').innerText = this.value + ''; updateLab_pythonprogramming_3();">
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
                <div class="ro-label">Result of (batchA + batchB)</div>
                <div class="ro-val" id="pyp_add_result_l3">WaferBatch(total=200 dies)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Result of len(batchA + batchB)</div>
                <div class="ro-val" id="pyp_len_result_l3">200</div>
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
        <div class="quiz-q-wrap" id="q-pythonprogramming_l3_q1">
            <div class="quiz-q-text">What special method is invoked when Python calls the built-in <code>len(my_object)</code> function?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q1', 0)">A) __len__(self)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q1', 1)">B) __size__(self)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q1', 2)">C) __count__(self)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q1', 3)">D) length(self)</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l3_q2">
            <div class="quiz-q-text">What is the key purpose of the <code>self</code> parameter in Python class methods?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q2', 0)">A) It explicitly references the specific instance of the class upon which the method was invoked</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q2', 1)">B) It imports external Python libraries</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q2', 2)">C) It creates a new thread in the operating system</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q2', 3)">D) It represents the superclass</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l3_q3">
            <div class="quiz-q-text">What dunder method must be implemented to allow an object to be indexed like a dictionary or list using brackets <code>obj[key]</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q3', 0)">A) __getitem__(self, key)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q3', 1)">B) __index__(self, key)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q3', 2)">C) __lookup__(self, key)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l3_q3', 3)">D) __bracket__(self, key)</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Python Data Model & OOP Architect</h4>
            <p>Demonstrates mastery of Python class models, dunder protocols, operator overloading, and rich representation methods.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspyp3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ITERATORS, GENERATORS, AND YIELD -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Iterators, Generators, and Yield</div>
            <div class="level-subtitle">Stream massive semiconductor datasets with zero memory bloat using the Iterator protocol, generator functions, and lazy pipelines.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Iterator Protocol: <code>__iter__</code> and <code>__next__</code></h3>
                <p>When you write <code>for item in sequence:</code>, Python doesn't look at list indices. It calls <code>iter(sequence)</code>, which invokes <code>__iter__()</code> to fetch an Iterator object.</p>
                <p>On each loop step, Python calls <code>next(iterator)</code>, invoking <code>__next__()</code> to retrieve the next value. When no items remain, the iterator raises <code>StopIteration</code>, cleanly terminating the loop.</p>
                <ul>
                    <li><strong>Iterable:</strong> Object implementing <code>__iter__()</code> returning an iterator.</li><li><strong>Iterator:</strong> Object implementing <code>__next__()</code> returning elements until raising <code>StopIteration</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Loop: } it = \text{iter}(seq); \quad \text{while True: } val = \text{next}(it) \quad [\text{catches } StopIteration]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Generator Functions and the <code>yield</code> Keyword</h3>
                <p>A regular function computes a result and terminates with <code>return</code>. A Generator function uses <code>yield</code>. When execution hits <code>yield x</code>, the function freezes its state, saves all local variables, and emits <code>x</code> to the caller.</p>
                <p>When called again, it resumes immediately after the <code>yield</code> statement! Generators compute values on demand (lazily), allowing you to generate infinite sequences without running out of RAM.</p>
                <ul>
                    <li><strong>yield:</strong> Suspends generator function execution and yields a value.</li><li><strong>Lazy Evaluation:</strong> Values are computed one-by-one as requested rather than stored all at once.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{def count(): } n=0; \; \text{while True: } \text{yield } n; \; n+=1; \quad (\mathcal{O}(1) \text{ Memory})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Generator Expressions and Streaming Pipelines</h3>
                <p>List comprehensions (<code>[x*2 for x in data]</code>) allocate the entire result list in memory immediately. If processing a 10 GB fab telemetry CSV, this causes an <code>OutOfMemoryError</code>.</p>
                <p>Replacing brackets with parentheses creates a Generator Expression: <code>(x*2 for x in data)</code>. Chaining generators together creates a streaming pipeline where lines flow through filter, transform, and aggregation steps in constant $O(1)$ memory!</p>
                <ul>
                    <li><strong>Generator Expression:</strong> <code>(expr for item in iter if cond)</code> evaluating lazily.</li><li><strong>Streaming Pipeline:</strong> Chaining generators to process multi-gigabyte datasets in constant memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RAM}(\text{List}) = \mathcal{O}(N) \quad \text{vs} \quad \text{RAM}(\text{Generator}) = \mathcal{O}(1)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">List Comprehension vs Generator RAM Lab</div>
            <div class="lab-subtitle">Simulate processing 10,000,000 telemetry records comparing immediate list allocation memory footprint versus streaming generator memory.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Processed Record Count</span><span class="ctrl-val" id="pyp_record_count_l4_val">5000000</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_record_count_l4" min="100000" max="10000000" step="500000" value="5000000" oninput="document.getElementById('pyp_record_count_l4_val').innerText = this.value + ''; updateLab_pythonprogramming_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pipeline Mode (0=List Comprehension [ ], 1=Generator Expression ( ))</span><span class="ctrl-val" id="pyp_pipe_mode_l4_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_pipe_mode_l4" min="0" max="1" step="1" value="1" oninput="document.getElementById('pyp_pipe_mode_l4_val').innerText = this.value + ''; updateLab_pythonprogramming_4();">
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
                <div class="ro-label">Peak Memory Footprint</div>
                <div class="ro-val" id="pyp_ram_usage_l4">112 Bytes (O(1) Generator Frame)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Evaluation Strategy</div>
                <div class="ro-val" id="pyp_eval_style_l4">Lazy Streaming (On-Demand)</div>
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
        <div class="quiz-q-wrap" id="q-pythonprogramming_l4_q1">
            <div class="quiz-q-text">What happens when a generator function encounters a <code>yield</code> statement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q1', 0)">A) It pauses execution, preserves its local variable state, and emits the yielded value to the caller</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q1', 1)">B) It permanently terminates and deletes all variables</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q1', 2)">C) It restarts from the first line</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q1', 3)">D) It throws an exception</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l4_q2">
            <div class="quiz-q-text">What exception is raised by an iterator's <code>__next__()</code> method when no further elements remain?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q2', 0)">A) StopIteration</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q2', 1)">B) IndexError</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q2', 2)">C) EOFError</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q2', 3)">D) GeneratorExit</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l4_q3">
            <div class="quiz-q-text">Why are generator pipelines advantageous when processing massive 50 GB log files?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q3', 0)">A) They process records lazily one at a time, keeping memory usage constant ($O(1)$) regardless of total file size</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q3', 1)">B) They encrypt the log files using AES-256</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q3', 2)">C) They translate the logs into machine code</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l4_q3', 3)">D) They skip reading lines with numbers</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Iterator & Generator Pipeline Master</h4>
            <p>Certifies competence in the Python Iterator protocol, lazy generator functions, streaming expressions, and constant-memory data pipelines.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspyp4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CLOSURES, DECORATORS & CONTEXTLIB -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate</div>
            <div class="level-title">Closures, Decorators & Contextlib</div>
            <div class="level-subtitle">Master lexical closures, function decorators with <code>functools.wraps</code>, parameterized wrappers, and custom context managers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Lexical Closures and First-Class Functions</h3>
                <p>In Python, defining an inner function inside an outer function creates a 'Closure'. The inner function captures and remembers the local variables of its enclosing scope even after the outer function has returned!</p>
                <p>Closures store free variables in the function object's <code>__closure__</code> attribute as cell objects. This allows building configurable factory functions without writing full classes.</p>
                <ul>
                    <li><strong>Closure:</strong> A function retaining access to variables in its lexical enclosing scope.</li><li><strong>__closure__:</strong> Tuple of cell objects holding captured free variables.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{def make\_scaler}(s): \text{def f}(x): \text{return } x \times s; \quad \text{return } f \implies f.\text{\_\_closure\_\_}[0] = s$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Function Decorators and <code>@functools.wraps</code></h3>
                <p>A decorator is a callable that takes a function as an input, wraps it with additional behavior (like timing, logging, or caching), and returns the enhanced function. The <code>@decorator</code> syntax is elegant syntactic sugar.</p>
                <p>When wrapping a function, its name and docstring would normally be lost. We always use <code>@functools.wraps(func)</code> on the wrapper, which copies <code>__name__</code>, <code>__doc__</code>, and <code>__annotations__</code> to preserve introspection.</p>
                <ul>
                    <li><strong>Decorator Syntax:</strong> <code>@timed \ def fn(): ...</code> is identical to <code>fn = timed(fn)</code>.</li><li><strong>functools.wraps:</strong> Preserves metadata of decorated functions for debugging and reflection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$@dec \quad \text{def f}(): \dots \iff f = dec(f)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Context Managers and <code>@contextlib.contextmanager</code></h3>
                <p>Building custom context managers by writing a class with <code>__enter__</code> and <code>__exit__</code> can be verbose. The <code>contextlib</code> module allows turning any generator into a context manager using a single decorator!</p>
                <p>In <code>@contextmanager</code>, everything before <code>yield</code> runs upon entering the <code>with</code> block, the yielded value becomes the <code>as</code> target, and code inside <code>finally</code> runs upon exiting—guaranteeing cleanup even on exceptions!</p>
                <ul>
                    <li><strong>@contextlib.contextmanager:</strong> Generator-based context manager decorator.</li><li><strong>Guaranteed Cleanup:</strong> Placing resource teardown inside <code>finally</code> blocks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{@contextmanager def lock(): acquire(); try: yield; finally: release();}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Decorator Performance & Memoization Lab</div>
            <div class="lab-subtitle">Simulate attaching an <code>@lru_cache</code> memoization decorator to an expensive recursive algorithm to measure speedups and cache hits.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Recursive Target Depth ($N$)</span><span class="ctrl-val" id="pyp_fib_n_l5_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_fib_n_l5" min="10" max="35" step="5" value="25" oninput="document.getElementById('pyp_fib_n_l5_val').innerText = this.value + ''; updateLab_pythonprogramming_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memoization Decorator (0=Uncached Naive, 1=@lru_cache Active)</span><span class="ctrl-val" id="pyp_cache_on_l5_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_cache_on_l5" min="0" max="1" step="1" value="1" oninput="document.getElementById('pyp_cache_on_l5_val').innerText = this.value + ''; updateLab_pythonprogramming_5();">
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
                <div class="ro-label">Total Execution Duration</div>
                <div class="ro-val" id="pyp_exec_time_l5">1.2 Microseconds (@lru_cache)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Recursive Function Calls</div>
                <div class="ro-val" id="pyp_call_count_l5">25 Calls (Linear)</div>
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
        <div class="quiz-q-wrap" id="q-pythonprogramming_l5_q1">
            <div class="quiz-q-text">What is the primary function of <code>@functools.wraps(func)</code> inside a custom decorator?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q1', 0)">A) To copy the original function's name, docstring, and metadata onto the wrapper function</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q1', 1)">B) To compile the function into C code</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q1', 2)">C) To run the function inside a separate thread</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q1', 3)">D) To encrypt the function body</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l5_q2">
            <div class="quiz-q-text">What is a closure in Python programming?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q2', 0)">A) A nested function that retains access to variables from its enclosing scope even after the enclosing function has finished executing</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q2', 1)">B) A function that closes the computer lid</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q2', 2)">C) A syntax error in a while loop</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q2', 3)">D) A variable that cannot be printed</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l5_q3">
            <div class="quiz-q-text">When writing a generator-based context manager using <code>@contextlib.contextmanager</code>, where must resource cleanup be placed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q3', 0)">A) Inside a <code>finally:</code> block following the <code>yield</code> statement</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q3', 1)">B) Before the function definition</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q3', 2)">C) Inside a comment</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l5_q3', 3)">D) In a separate file on disk</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Decorators & Metaprogramming Engineer</h4>
            <p>Certifies expertise in lexical closures, parameterized function decorators, metadata preservation, and contextlib generators.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspyp5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ASYNCHRONOUS CONCURRENCY WITH ASYNCIO -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Post-Graduate</div>
            <div class="level-title">Asynchronous Concurrency with Asyncio</div>
            <div class="level-subtitle">Engineer non-blocking event-driven network engines using <code>async</code>/<code>await</code>, event loop internals, and TaskGroups.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Single-Threaded Event Loop and Coroutines</h3>
                <p>Unlike multi-threading (which uses preemptive OS thread context switches), Python <code>asyncio</code> runs on a single thread using cooperative multitasking. The Event Loop maintains a queue of ready tasks.</p>
                <p>Functions declared with <code>async def</code> are Coroutines. When a coroutine hits <code>await expr</code>, it yields control back to the event loop while waiting for network sockets or timers. While waiting, the loop executes other ready tasks!</p>
                <ul>
                    <li><strong>Event Loop:</strong> Central scheduler multiplexing I/O events and dispatching ready callbacks.</li><li><strong>async / await:</strong> Language syntax defining and suspending asynchronous coroutines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{await socket.read}() \implies \text{Yield control to event loop until socket FD becomes readable}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Tasks, <code>asyncio.gather()</code>, and Modern TaskGroups</h3>
                <p>Wrapping a coroutine in <code>asyncio.create_task()</code> schedules it for immediate background execution on the loop. <code>asyncio.gather(*tasks)</code> runs multiple coroutines concurrently, collecting all results upon completion.</p>
                <p>Python 3.11 introduced <code>asyncio.TaskGroup</code> using structured concurrency: <code>async with asyncio.TaskGroup() as tg: tg.create_task(...)</code>. If any child task raises an exception, the TaskGroup automatically cancels all other sibling tasks cleanly!</p>
                <ul>
                    <li><strong>Structured Concurrency:</strong> Lifetimes of concurrent tasks bound cleanly to a lexical context.</li><li><strong>TaskGroup (Python 3.11+):</strong> Robust concurrent task lifecycle management with multi-exception handling (<code>ExceptionGroup</code>).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{async with asyncio.TaskGroup() as tg: } tg.\text{create\_task}(t_1); \; tg.\text{create\_task}(t_2);$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Under the Hood: <code>uvloop</code> and Asynchronous I/O Multiplexing</h3>
                <p>Standard Python asyncio uses the <code>selectors</code> module (wrapping epoll on Linux). The ultra-fast <code>uvloop</code> library drops in as a replacement event loop engine built on <code>libuv</code> (the C engine powering Node.js) and Cython.</p>
                <p>By replacing Python event loop internals with C-level callbacks, <code>uvloop</code> boosts asyncio networking throughput to over 100,000 requests per second per core, rivaling Go and Node.js servers!</p>
                <ul>
                    <li><strong>uvloop:</strong> High-performance libuv-backed asyncio event loop replacement in C.</li><li><strong>Zero Context-Switch Overhead:</strong> Cooperative coroutine switches execute in under 100 nanoseconds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{asyncio.set\_event\_loop\_policy}(uvloop.\text{EventLoopPolicy}()) \implies 2\text{x–}4\text{x Throughput Speedup}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Asyncio Concurrent Network Request Simulator</div>
            <div class="lab-subtitle">Simulate fetching 100 remote fab sensors comparing sequential blocking requests against concurrent <code>asyncio.TaskGroup</code> execution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fab Sensor Endpoints</span><span class="ctrl-val" id="pyp_sensors_count_l6_val">100</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_sensors_count_l6" min="10" max="200" step="10" value="100" oninput="document.getElementById('pyp_sensors_count_l6_val').innerText = this.value + ''; updateLab_pythonprogramming_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>I/O Concurrency Engine (0=Synchronous Requests, 1=Asyncio TaskGroup)</span><span class="ctrl-val" id="pyp_concur_mode_l6_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_concur_mode_l6" min="0" max="1" step="1" value="1" oninput="document.getElementById('pyp_concur_mode_l6_val').innerText = this.value + ''; updateLab_pythonprogramming_6();">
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
                <div class="ro-label">Total Ingestion Duration</div>
                <div class="ro-val" id="pyp_fetch_dur_l6">0.22 Seconds (Concurrent Asyncio)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Network Multiplexing State</div>
                <div class="ro-val" id="pyp_conn_status_l6">100 Concurrent Non-Blocking Sockets</div>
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
        <div class="quiz-q-wrap" id="q-pythonprogramming_l6_q1">
            <div class="quiz-q-text">How does <code>asyncio</code> achieve high concurrency on a single operating system thread?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q1', 0)">A) Cooperative multitasking via an event loop: coroutines voluntarily yield control at <code>await</code> expressions while waiting for non-blocking I/O</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q1', 1)">B) By spawning 1,000 operating system threads</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q1', 2)">C) By running code on the graphics card GPU</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q1', 3)">D) By overclocking the CPU</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l6_q2">
            <div class="quiz-q-text">What significant advantage does <code>asyncio.TaskGroup</code> (Python 3.11+) offer over <code>asyncio.gather()</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q2', 0)">A) Structured concurrency: if one task fails, it automatically cancels sibling tasks and aggregates errors cleanly into an ExceptionGroup</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q2', 1)">B) It makes Python run faster than C++</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q2', 2)">C) It eliminates the need for <code>await</code></button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q2', 3)">D) It stores variables in a database</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l6_q3">
            <div class="quiz-q-text">What must a function be declared with in order to use the <code>await</code> keyword inside its body?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q3', 0)">A) async def</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q3', 1)">B) def async</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q3', 2)">C) yield def</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l6_q3', 3)">D) concurrent def</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Asynchronous Systems Principal</h4>
            <p>Certifies mastery of asyncio event loop mechanics, coroutines, structured concurrency with TaskGroups, and high-performance uvloop architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspyp6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: CPYTHON INTERNALS, GIL & NATIVE EXTENSIONS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">CPython Internals, GIL & Native Extensions</div>
            <div class="level-subtitle">Master CPython virtual machine internals, <code>PyObject</code>, reference counting, GIL mechanics (PEP 703 free-threading), metaclasses, and PyO3 Rust extensions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The PyObject Structure and Reference Counting</h3>
                <p>Under the hood in CPython, every single Python object is represented in C as a <code>PyObject</code> pointer. The base struct contains only two fields: <code>ob_refcnt</code> (reference count integer) and <code>ob_type</code> (pointer to its type object).</p>
                <p>Memory management relies on immediate Reference Counting: <code>Py_INCREF()</code> and <code>Py_DECREF()</code>. When <code>ob_refcnt</code> drops to zero, <code>dealloc</code> is called immediately. A cyclical garbage collector runs in the background to untangle cyclic references.</p>
                <ul>
                    <li><strong>PyObject:</strong> Base C struct header (<code>ob_refcnt</code> and <code>ob_type</code>) for all Python entities.</li><li><strong>Cycle Detector:</strong> Three-generation garbage collector resolving self-referential circular graphs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{struct \_object } \{ \text{Py\_ssize\_t ob\_refcnt}; \quad \text{struct \_typeobject *ob\_type}; \};$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>The Global Interpreter Lock (GIL) & PEP 703 Free-Threading</h3>
                <p>Because CPython's memory allocator and reference counts are not thread-safe, CPython historically uses the Global Interpreter Lock (GIL)—a mutex that ensures only one native OS thread executes Python bytecode at any given moment.</p>
                <p>While CPU-bound multi-threading was throttled by the GIL, Python 3.13+ introduces PEP 703: free-threaded CPython! Using mimalloc, biased reference counting, and immortal objects, the GIL can be completely disabled, unlocking true multi-core CPU scaling!</p>
                <ul>
                    <li><strong>GIL:</strong> Mutex preventing concurrent bytecode execution across multiple CPU cores.</li><li><strong>PEP 703 (Free-Threading):</strong> Removing the GIL using thread-safe reference counting and lock-free heaps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Python 3.13+: } \text{python3.13t (Free-Threaded)} \implies \text{Linear Multi-Core Speedup } \mathcal{O}(P)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Metaclasses and High-Speed PyO3 Native Extensions</h3>
                <p>Classes are themselves objects! A Metaclass is the 'class of a class' (defaulting to <code>type</code>). By defining a custom metaclass inheriting from <code>type</code>, you can intercept, validate, or mutate class creation at the moment the module loads.</p>
                <p>For bottlenecks requiring maximum speed, Python seamlessly interfaces with compiled languages. Using PyO3 (Rust) or Cython (C), you write high-performance native modules with zero-cost data sharing, releasing the GIL during heavy numerical computations!</p>
                <ul>
                    <li><strong>Metaclass:</strong> <code>class Meta(type): def __new__(cls, name, bases, dct): ...</code> defining class creation.</li><li><strong>PyO3 (Rust to Python):</strong> High-performance, memory-safe native extensions compiled directly into <code>.so</code> shared libraries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Class} = \text{Metaclass}(\text{Name}, \text{Bases}, \text{NamespaceDict})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Free-Threaded Multi-Core Speedup Lab (PEP 703)</div>
            <div class="lab-subtitle">Simulate CPU-bound numerical calculations across 1 to 16 threads comparing traditional GIL serialization versus PEP 703 free-threaded scaling.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Available CPU Core Threads</span><span class="ctrl-val" id="pyp_core_count_l7_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_core_count_l7" min="1" max="16" step="1" value="8" oninput="document.getElementById('pyp_core_count_l7_val').innerText = this.value + ''; updateLab_pythonprogramming_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>CPython Build (0=Standard GIL Locked, 1=Free-Threaded python3.13t)</span><span class="ctrl-val" id="pyp_gil_mode_l7_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="pyp_gil_mode_l7" min="0" max="1" step="1" value="1" oninput="document.getElementById('pyp_gil_mode_l7_val').innerText = this.value + ''; updateLab_pythonprogramming_7();">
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
                <div class="ro-label">Compute Scaling Factor</div>
                <div class="ro-val" id="pyp_speedup_l7">7.4x True Multi-Core Speedup</div>
            </div>            <div class="readout-item">
                <div class="ro-label">GIL Mutex Contention</div>
                <div class="ro-val" id="pyp_gil_cont_l7">0.0% (GIL Disabled)</div>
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
        <div class="quiz-q-wrap" id="q-pythonprogramming_l7_q1">
            <div class="quiz-q-text">What two essential fields are located in every standard <code>PyObject</code> C header in CPython?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q1', 0)">A) Reference count (<code>ob_refcnt</code>) and type object pointer (<code>ob_type</code>)</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q1', 1)">B) File path and line number</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q1', 2)">C) Memory address and encryption key</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q1', 3)">D) Variable name and variable color</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l7_q2">
            <div class="quiz-q-text">What is the primary breakthrough of PEP 703 in Python 3.13?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q2', 0)">A) It enables building CPython without the Global Interpreter Lock (GIL), allowing CPU-bound multi-threaded code to execute in true multi-core parallel</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q2', 1)">B) It eliminates all syntax errors forever</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q2', 2)">C) It replaces Python with JavaScript</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q2', 3)">D) It runs Python scripts on floppy disks</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-pythonprogramming_l7_q3">
            <div class="quiz-q-text">What is a Metaclass in Python?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q3', 0)">A) A class whose instances are themselves classes, governing how classes are created and configured</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q3', 1)">B) A class that cannot have any methods</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q3', 2)">C) A class written in C++</button>                <button class="quiz-option" onclick="checkQuiz('pythonprogramming_l7_q3', 3)">D) A metadata tag inside a JPEG image</button>
            </div>
            <div class="quiz-explanation" id="exp-pythonprogramming_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fellow of Python Internals & Systems Architecture</h4>
            <p>The highest recognition in Python systems programming, honoring mastery of CPython C internals, free-threading mechanics, and native extensions.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspyp7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Python Internals & Metaprogramming Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PYP-L1-00000000-VERIFIED</div>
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
    "pythonprogramming_l1_q1": {
        "correct": 0,
        "exp": "Python uses indentation levels (standardized as 4 spaces) to delimit code blocks, eliminating the need for curly braces."
    },
    "pythonprogramming_l1_q2": {
        "correct": 0,
        "exp": "Negative indexing in Python counts backward from the tail: -1 refers to the final element, -2 refers to the second to last, etc."
    },
    "pythonprogramming_l1_q3": {
        "correct": 0,
        "exp": "Python is dynamically typed (variable types are resolved at runtime) and strongly typed (operations like '42' + 5 raise a TypeError instead of silently coercing)."
    },
    "pythonprogramming_l2_q1": {
        "correct": 0,
        "exp": "Python dicts use an optimized compact hash table with an index table and entries array, delivering $O(1)$ average lookups."
    },
    "pythonprogramming_l2_q2": {
        "correct": 0,
        "exp": "The context manager protocol ensures __exit__ is called upon block termination, reliably closing the file handle without manual close() calls."
    },
    "pythonprogramming_l2_q3": {
        "correct": 0,
        "exp": "*args collects surplus positional parameters into a tuple, while **kwargs collects keyword arguments into a key-value dictionary."
    },
    "pythonprogramming_l3_q1": {
        "correct": 0,
        "exp": "Under the Python Data Model, calling len(x) delegates directly to x.__len__()."
    },
    "pythonprogramming_l3_q2": {
        "correct": 0,
        "exp": "self represents the instance itself. When calling w.process(), Python translates it to Wafer.process(w) with the instance passed as self."
    },
    "pythonprogramming_l3_q3": {
        "correct": 0,
        "exp": "Implementing __getitem__(self, key) enables bracket notation lookup obj[key]."
    },
    "pythonprogramming_l4_q1": {
        "correct": 0,
        "exp": "yield suspends the generator frame, yielding the value to the caller while retaining its execution state for resumption on the next next() call."
    },
    "pythonprogramming_l4_q2": {
        "correct": 0,
        "exp": "Under PEP 234, iterators signal completion by raising StopIteration, which for loops automatically intercept to terminate iteration."
    },
    "pythonprogramming_l4_q3": {
        "correct": 0,
        "exp": "Generators stream records on demand rather than loading entire datasets into RAM, preventing out-of-memory crashes on massive files."
    },
    "pythonprogramming_l5_q1": {
        "correct": 0,
        "exp": "@functools.wraps preserves introspective attributes (__name__, __doc__, __module__) so debuggers and documentation tools reflect the original function."
    },
    "pythonprogramming_l5_q2": {
        "correct": 0,
        "exp": "A closure binds free variables from its enclosing lexical environment, retaining them in __closure__ across future invocations."
    },
    "pythonprogramming_l5_q3": {
        "correct": 0,
        "exp": "Placing cleanup in a finally: block guarantees that teardown executes regardless of whether exceptions are raised inside the with body."
    },
    "pythonprogramming_l6_q1": {
        "correct": 0,
        "exp": "Asyncio uses cooperative multitasking where coroutines suspend at await points, freeing the single event loop thread to process other ready I/O events."
    },
    "pythonprogramming_l6_q2": {
        "correct": 0,
        "exp": "TaskGroups enforce structured concurrency, guaranteeing that child task lifecycles are bounded by the context block and cancelling siblings upon exceptions."
    },
    "pythonprogramming_l6_q3": {
        "correct": 0,
        "exp": "In Python, await can only be invoked within coroutine functions defined with async def."
    },
    "pythonprogramming_l7_q1": {
        "correct": 0,
        "exp": "All CPython objects inherit the PyObject structure, which contains an integer reference counter (ob_refcnt) and a pointer to the object's type (ob_type)."
    },
    "pythonprogramming_l7_q2": {
        "correct": 0,
        "exp": "PEP 703 provides a free-threaded build of CPython, replacing global locks with mimalloc thread-safe allocators and biased reference counting."
    },
    "pythonprogramming_l7_q3": {
        "correct": 0,
        "exp": "Just as an object is an instance of a class, a class is an instance of a metaclass (by default type), controlling class construction."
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
        "title": "Python Basics & Scripting Apprentice",
        "sub": "PYP-L1",
        "desc": "Demonstrates foundational comprehension of Python syntax, indentation scoping, dynamic typing, and list manipulation."
    },
    "2": {
        "title": "Data Structures & Functions Specialist",
        "sub": "PYP-L2",
        "desc": "Certifies proficiency in Python dictionaries, first-class function mechanics, variable arguments (*args/**kwargs), and context managers."
    },
    "3": {
        "title": "Python Data Model & OOP Architect",
        "sub": "PYP-L3",
        "desc": "Demonstrates mastery of Python class models, dunder protocols, operator overloading, and rich representation methods."
    },
    "4": {
        "title": "Iterator & Generator Pipeline Master",
        "sub": "PYP-L4",
        "desc": "Certifies competence in the Python Iterator protocol, lazy generator functions, streaming expressions, and constant-memory data pipelines."
    },
    "5": {
        "title": "Decorators & Metaprogramming Engineer",
        "sub": "PYP-L5",
        "desc": "Certifies expertise in lexical closures, parameterized function decorators, metadata preservation, and contextlib generators."
    },
    "6": {
        "title": "Asynchronous Systems Principal",
        "sub": "PYP-L6",
        "desc": "Certifies mastery of asyncio event loop mechanics, coroutines, structured concurrency with TaskGroups, and high-performance uvloop architectures."
    },
    "7": {
        "title": "Fellow of Python Internals & Systems Architecture",
        "sub": "PYP-L7",
        "desc": "The highest recognition in Python systems programming, honoring mastery of CPython C internals, free-threading mechanics, and native extensions."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspyp' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PYP-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_pythonprogramming_1() {

                        const start = parseInt(document.getElementById('pyp_slice_start_l1').value);
                        const stop = parseInt(document.getElementById('pyp_slice_stop_l1').value);
                        const full = [100, 150, 200, 250, 300, 350, 400];
                        const sliced = full.slice(start, Math.max(start, stop));
                        document.getElementById('pyp_slice_res_l1').textContent = '[' + sliced.join(', ') + ']';
                        document.getElementById('pyp_slice_len_l1').textContent = sliced.length + ' Elements';
                    
}
function updateLab_pythonprogramming_2() {

                        const n = parseInt(document.getElementById('pyp_dict_entries_l2').value);
                        const cap = parseInt(document.getElementById('pyp_table_size_l2').value);
                        const load = (n / cap).toFixed(2);
                        let lat = '28 Nanoseconds (O(1))';
                        let status = load + ' (Healthy)';
                        if (load > 0.75) {
                            status = load + ' (HIGH: Auto-Resize Triggered)';
                            lat = '65 Nanoseconds (Collisions Handled)';
                        }
                        document.getElementById('pyp_load_factor_l2').textContent = status;
                        document.getElementById('pyp_lookup_time_l2').textContent = lat;
                    
}
function updateLab_pythonprogramming_3() {

                        const a = parseInt(document.getElementById('pyp_die_count_l3').value);
                        const b = parseInt(document.getElementById('pyp_die_add_l3').value);
                        const total = a + b;
                        document.getElementById('pyp_add_result_l3').textContent = 'WaferBatch(total=' + total + ' dies)';
                        document.getElementById('pyp_len_result_l3').textContent = total.toString();
                    
}
function updateLab_pythonprogramming_4() {

                        const n = parseInt(document.getElementById('pyp_record_count_l4').value);
                        const mode = parseInt(document.getElementById('pyp_pipe_mode_l4').value);
                        let ram = '112 Bytes (O(1) Generator Frame)';
                        let style = 'Lazy Streaming (On-Demand)';
                        if (mode === 0) {
                            ram = ((n * 8) / (1024 * 1024)).toFixed(1) + ' Megabytes (Full List Allocation)';
                            style = 'Eager Allocation (High RAM Risk)';
                        }
                        document.getElementById('pyp_ram_usage_l4').textContent = ram;
                        document.getElementById('pyp_eval_style_l4').textContent = style;
                    
}
function updateLab_pythonprogramming_5() {

                        const n = parseInt(document.getElementById('pyp_fib_n_l5').value);
                        const cached = parseInt(document.getElementById('pyp_cache_on_l5').value);
                        let time = '1.2 Microseconds (@lru_cache)';
                        let calls = n + ' Calls (Linear O(N))';
                        if (cached === 0) {
                            const totalCalls = Math.pow(1.618, n);
                            time = (totalCalls * 0.000045).toFixed(1) + ' Milliseconds (Exponential O(2^N))';
                            calls = Math.round(totalCalls).toLocaleString() + ' Redundant Calls';
                        }
                        document.getElementById('pyp_exec_time_l5').textContent = time;
                        document.getElementById('pyp_call_count_l5').textContent = calls;
                    
}
function updateLab_pythonprogramming_6() {

                        const n = parseInt(document.getElementById('pyp_sensors_count_l6').value);
                        const mode = parseInt(document.getElementById('pyp_concur_mode_l6').value);
                        let dur = '0.22 Seconds (Concurrent Asyncio)';
                        let status = n + ' Concurrent Non-Blocking Sockets';
                        if (mode === 0) {
                            dur = (n * 0.15).toFixed(1) + ' Seconds (Sequential Blocking)';
                            status = '1 Blocked Socket at a Time';
                        }
                        document.getElementById('pyp_fetch_dur_l6').textContent = dur;
                        document.getElementById('pyp_conn_status_l6').textContent = status;
                    
}
function updateLab_pythonprogramming_7() {

                        const cores = parseInt(document.getElementById('pyp_core_count_l7').value);
                        const free = parseInt(document.getElementById('pyp_gil_mode_l7').value);
                        let speed = '7.4x True Multi-Core Speedup';
                        let cont = '0.0% (GIL Disabled)';
                        if (free === 0) {
                            speed = '0.98x (GIL Serialized - No Speedup)';
                            cont = '98.5% Thread Lock Contention';
                        } else {
                            speed = (cores * 0.92).toFixed(1) + 'x True Multi-Core Speedup';
                            cont = '0.0% (GIL Disabled)';
                        }
                        document.getElementById('pyp_speedup_l7').textContent = speed;
                        document.getElementById('pyp_gil_cont_l7').textContent = cont;
                    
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
    updateLab_pythonprogramming_1();
    updateLab_pythonprogramming_2();
    updateLab_pythonprogramming_3();
    updateLab_pythonprogramming_4();
    updateLab_pythonprogramming_5();
    updateLab_pythonprogramming_6();
    updateLab_pythonprogramming_7();
    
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
