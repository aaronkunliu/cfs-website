<?php
// CFS C++ Programming
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>C++ Programming | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS C++ Programming: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The high-performance engineering of modern C++ (C++11 through C++23): Resource Acquisition Is Initialization (RAII), rvalue references and perfect forwarding, smart pointers, compile-time constexpr / consteval, variadic template metaprogramming, concepts, coroutines, and cache-friendly SIMD algorithms.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/cppprogramming.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="C++ Programming | CFS Masterclasses">
    <meta property="og:description" content="The high-performance engineering of modern C++ (C++11 through C++23): Resource Acquisition Is Initialization (RAII), rvalue references and perfect forwarding, smart pointers, compile-time constexpr / consteval, variadic template metaprogramming, concepts, coroutines, and cache-friendly SIMD algorithms.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/cppprogramming.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php" style="color: #76b900; font-weight: 700;">C++ <span class="univ-badge">Active</span></a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Classes & RAII to Move Semantics, Template Metaprogramming, C++20 Concepts & Zero-Cost Abstractions
    </div>
    <h1>C++ Programming</h1>
    <p>The high-performance engineering of modern C++ (C++11 through C++23): Resource Acquisition Is Initialization (RAII), rvalue references and perfect forwarding, smart pointers, compile-time constexpr / consteval, variadic template metaprogramming, concepts, coroutines, and cache-friendly SIMD algorithms.</p>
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

<!-- LEVEL 1: STEPPING INTO C++: THE SUPERCHARGED LANGUAGE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Stepping into C++: The Supercharged Language</div>
            <div class="level-subtitle">Discover how Bjarne Stroustrup gave C superpowers with classes, streams, and references.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>From C to C++: The Power of Objects</h3>
                <p>In 1979, computer scientist Bjarne Stroustrup wanted the blazing speed of C combined with the organizational power of Simula objects. He created 'C with Classes', which grew into C++!</p>
                <p>The name '++' comes from C's increment operator, meaning 'one step better than C'. Today, C++ powers game engines like Unreal, AAA video games, Mars rovers, and self-driving cars!</p>
                <ul>
                    <li><strong>Bjarne Stroustrup:</strong> Danish computer scientist who created C++ at Bell Labs.</li><li><strong>Zero-Overhead Principle:</strong> What you don't use, you don't pay for; what you use, you couldn't hand code any better.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{C++} = \text{C Raw Hardware Speed} + \text{High-Level Abstractions}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Input, Output, and the <code>std::</code> Namespace</h3>
                <p>Instead of old <code>printf</code> format strings, C++ introduces stream operators: <code>std::cout &lt;&lt; "Hello!" &lt;&lt; std::endl;</code>. The chevron arrows <code>&lt;&lt;</code> look like data flowing right into the screen!</p>
                <p>The <code>std::</code> prefix means Standard Library. Namespaces are like last names for code, preventing functions from getting mixed up with identically named functions written by other programmers.</p>
                <ul>
                    <li><strong>std::cout:</strong> Character output stream sending data to the console.</li><li><strong>Namespace:</strong> A declarative region providing scope to identifiers inside it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{std::cout} \ll \text{'Wafers: '} \ll 42 \ll \text{std::endl};$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>References vs Pointers</h3>
                <p>In C, you had to use pointers with tricky <code>*</code> and <code>&amp;</code> symbols to modify variables. C++ introduces 'References' (<code>int&amp; ref = x;</code>), which are clean, safe nicknames for an existing variable.</p>
                <p>Once bound to a variable, a reference can never be NULL and can never be changed to point to something else. Passing by reference gives you the speed of pointers without the danger!</p>
                <ul>
                    <li><strong>Reference (<code>&amp;</code>):</strong> An immutable alias to an existing object with zero syntactic indirection.</li><li><strong>Safety:</strong> References cannot be null and do not require dereferencing operators.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{void increment(int\& x) } \{ x++; \} \implies \text{Directly modifies original variable}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Pass-By-Value vs Pass-By-Reference Simulator</div>
            <div class="lab-subtitle">Compare memory copy overhead and call stack latency when passing large data structures by value versus by <code>const</code> reference.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Object Payload Size (KB)</span><span class="ctrl-val" id="cpp_obj_size_l1_val">256</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_obj_size_l1" min="1" max="1024" step="64" value="256" oninput="document.getElementById('cpp_obj_size_l1_val').innerText = this.value + ''; updateLab_cppprogramming_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Function Calling Convention (0=By Value Copy, 1=By Const Reference)</span><span class="ctrl-val" id="cpp_pass_mode_l1_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_pass_mode_l1" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpp_pass_mode_l1_val').innerText = this.value + ''; updateLab_cppprogramming_1();">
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
                <div class="ro-label">Memory Copied Per Call</div>
                <div class="ro-val" id="cpp_copy_cost_l1">8 Bytes (Pointer Size)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Invocation Latency</div>
                <div class="ro-val" id="cpp_call_time_l1">0.4 Nanoseconds</div>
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
        <div class="quiz-q-wrap" id="q-cppprogramming_l1_q1">
            <div class="quiz-q-text">What is the primary difference between a C++ reference and a pointer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q1', 0)">A) A reference cannot be null and cannot be reseated to refer to another object after initialization</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q1', 1)">B) A reference can only store numbers between 0 and 9</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q1', 2)">C) A pointer is faster than a reference in every case</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q1', 3)">D) References only work in Python</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l1_q2">
            <div class="quiz-q-text">What does Bjarne Stroustrup's 'Zero-Overhead Principle' state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q2', 0)">A) What you don't use you don't pay for, and what you do use you couldn't hand-code any better</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q2', 1)">B) C++ code must compile with zero compiler warnings</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q2', 2)">C) Programs must use zero bytes of memory</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q2', 3)">D) Software licenses must be free of charge</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l1_q3">
            <div class="quiz-q-text">Which stream object in the C++ Standard Library is used to output text to the console?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q3', 0)">A) std::cout</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q3', 1)">B) std::cin</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q3', 2)">C) std::cerr_in</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l1_q3', 3)">D) System.out.println</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: C++ Syntax & Streams Apprentice</h4>
            <p>Demonstrates foundational comprehension of C++ streams, namespaces, references, and zero-overhead principles.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpp1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CLASSES, ENCAPSULATION & MEMBER FUNCTIONS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Classes, Encapsulation & Member Functions</div>
            <div class="level-subtitle">Build object-oriented software with constructors, destructors, encapsulation (<code>public</code>/<code>private</code>), and method overloading.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Classes and Encapsulation</h3>
                <p>A class is a blueprint for creating objects. In C++, a class bundles state (member variables) together with behavior (member functions/methods).</p>
                <p>Encapsulation protects data: members marked <code>private:</code> can only be accessed by the class's own methods, preventing external code from accidentally corrupting internal invariants.</p>
                <ul>
                    <li><strong>private:</strong> Internal members hidden from outside code.</li><li><strong>public:</strong> Interface methods callable by any part of the program.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Class} = \text{Data (Private State)} + \text{Interface (Public Methods)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Constructors and Member Initializer Lists</h3>
                <p>When an object is born, its Constructor is called automatically to initialize variables. C++ provides Member Initializer Lists (<code>: member(val)</code>), which initialize fields directly rather than default-constructing and assigning them.</p>
                <p>You can provide multiple constructors with different argument lists (Constructor Overloading), letting users create objects in multiple convenient ways.</p>
                <ul>
                    <li><strong>Constructor:</strong> Special member function with identical name to the class.</li><li><strong>Initializer List:</strong> Initializing members directly before the constructor body executes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer(int id, float thick) : m\_id(id), m\_thick(thick) } \{ \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>The Destructor (<code>~Class</code>)</h3>
                <p>When an object goes out of scope (like reaching the closing brace <code>}</code> of a function), its Destructor (<code>~ClassName()</code>) runs automatically. This is C++'s secret weapon for automatic cleanup!</p>
                <p>In the destructor, the object closes open files, releases hardware locks, and frees heap memory—guaranteeing no leaks happen even if errors occur.</p>
                <ul>
                    <li><strong>Destructor (<code>~</code>):</strong> Invoked automatically when an object's lifetime ends.</li><li><strong>Deterministic Destruction:</strong> Object cleanup happens immediately, not at some unpredictable garbage collector time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\{ \quad \text{Wafer w;} \quad \} \implies \text{\~{}Wafer() runs immediately at closing brace}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Constructor & Member Initialization Lab</div>
            <div class="lab-subtitle">Simulate object instantiation and track constructor execution versus member initialization list efficiency.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of Class Members</span><span class="ctrl-val" id="cpp_member_count_l2_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_member_count_l2" min="1" max="8" step="1" value="4" oninput="document.getElementById('cpp_member_count_l2_val').innerText = this.value + ''; updateLab_cppprogramming_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initialization Style (0=Assignment in Body, 1=Member Initializer List)</span><span class="ctrl-val" id="cpp_init_mode_l2_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_init_mode_l2" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpp_init_mode_l2_val').innerText = this.value + ''; updateLab_cppprogramming_2();">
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
                <div class="ro-label">Constructor Initialization Cost</div>
                <div class="ro-val" id="cpp_init_cycles_l2">4 CPU Cycles (Direct Initialization)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Redundant Temporary Copies</div>
                <div class="ro-val" id="cpp_temp_copies_l2">0 (Zero Waste)</div>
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
        <div class="quiz-q-wrap" id="q-cppprogramming_l2_q1">
            <div class="quiz-q-text">When does an object's destructor (<code>~ClassName()</code>) execute in C++?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q1', 0)">A) Automatically and deterministically when the object goes out of scope or is deleted</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q1', 1)">B) Only when the operating system shuts down</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q1', 2)">C) When a background garbage collector runs minutes later</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q1', 3)">D) Only if the programmer manually calls it by name</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l2_q2">
            <div class="quiz-q-text">Why is using a member initializer list preferred over assigning values inside the constructor body?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q2', 0)">A) It constructs members directly with target values, avoiding redundant default-construction and subsequent copy assignment</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q2', 1)">B) It makes the class run in multiple threads</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q2', 2)">C) It compresses the source code file</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q2', 3)">D) It makes variables public</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l2_q3">
            <div class="quiz-q-text">What access specifier restricts member visibility strictly to the class's own methods?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q3', 0)">A) private</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q3', 1)">B) public</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q3', 2)">C) extern</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l2_q3', 3)">D) static</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Object-Oriented C++ Specialist</h4>
            <p>Certifies proficiency in class modeling, encapsulation, member initializer lists, and deterministic destructors.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpp2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: RAII AND SMART POINTERS (`UNIQUE_PTR`, `SHARED_PTR`) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">RAII and Smart Pointers (<code>unique_ptr</code>, <code>shared_ptr</code>)</div>
            <div class="level-subtitle">Eliminate manual <code>delete</code> and memory leaks forever using Resource Acquisition Is Initialization and smart pointers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The RAII Idiom (Resource Acquisition Is Initialization)</h3>
                <p>RAII is the most fundamental idiom in all of C++ programming. It states: acquire a resource in an object's constructor, and release it in its destructor.</p>
                <p>Whether acquiring heap memory, opening files (<code>std::ifstream</code>), acquiring thread locks (<code>std::lock_guard</code>), or opening network sockets—RAII guarantees the resource is released the exact instant the object goes out of scope, even if an exception is thrown!</p>
                <ul>
                    <li><strong>RAII:</strong> Tying resource lifecycles directly to local object lifetimes on the stack.</li><li><strong>Exception Safety:</strong> Guarantees clean unwinding and zero resource leaks during stack unwinding.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Acquire in Constructor} \longleftrightarrow \text{Release in Destructor} \quad (\text{Zero Leaks})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Exclusive Ownership with <code>std::unique_ptr</code></h3>
                <p>In modern C++, you almost never write <code>delete</code>. For resources with a single clear owner, we use <code>std::unique_ptr&lt;T&gt;</code>. It owns the heap object exclusively and deletes it automatically when the pointer goes out of scope.</p>
                <p>A <code>unique_ptr</code> cannot be copied (which would cause a double-free), but it can be transferred using move semantics: <code>auto p2 = std::move(p1);</code>. Best practice: allocate with <code>std::make_unique&lt;T&gt;()</code>.</p>
                <ul>
                    <li><strong>std::unique_ptr:</strong> Zero-overhead smart pointer with sole ownership of a resource.</li><li><strong>std::make_unique:</strong> Exception-safe helper factory allocating heap memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{sizeof}(\text{std::unique\_ptr}\langle T \rangle) \equiv \text{sizeof}(T*) \quad (\text{Zero Runtime Overhead})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Shared Ownership with <code>std::shared_ptr</code> and <code>weak_ptr</code></h3>
                <p>When multiple components must share ownership of an object, <code>std::shared_ptr</code> maintains an atomic reference count. Every time a copy is made, the count increments; when a shared pointer is destroyed, the count decrements.</p>
                <p>When the count reaches zero, the managed object is destroyed. To prevent circular reference memory leaks (where two objects point to each other and never reach zero), we break cycles using <code>std::weak_ptr</code>.</p>
                <ul>
                    <li><strong>Reference Counting:</strong> Atomic counter tracking active shared_ptr instances.</li><li><strong>std::weak_ptr:</strong> Non-owning observer that does not increment the reference count.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ref Count } N \xrightarrow{\text{decrement}} 0 \implies \text{delete } \text{Object} + \text{Control Block}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Smart Pointer Reference Count & Lifetime Lab</div>
            <div class="lab-subtitle">Simulate creating, copying, and destroying <code>std::shared_ptr</code> and <code>std::weak_ptr</code> instances to monitor atomic reference count transitions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active shared_ptr Copies</span><span class="ctrl-val" id="cpp_shared_copies_l3_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_shared_copies_l3" min="0" max="6" step="1" value="2" oninput="document.getElementById('cpp_shared_copies_l3_val').innerText = this.value + ''; updateLab_cppprogramming_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active weak_ptr Observers</span><span class="ctrl-val" id="cpp_weak_copies_l3_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_weak_copies_l3" min="0" max="4" step="1" value="1" oninput="document.getElementById('cpp_weak_copies_l3_val').innerText = this.value + ''; updateLab_cppprogramming_3();">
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
                <div class="ro-label">Strong Reference Count (use_count)</div>
                <div class="ro-val" id="cpp_ref_count_l3">2 Active Owners</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Heap Managed Object State</div>
                <div class="ro-val" id="cpp_obj_status_l3">Alive in Heap Memory</div>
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
        <div class="quiz-q-wrap" id="q-cppprogramming_l3_q1">
            <div class="quiz-q-text">What is the memory size overhead of <code>std::unique_ptr&lt;T&gt;</code> compared to a raw pointer <code>T*</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q1', 0)">A) Zero overhead; it compiles down to the exact same size as a raw pointer</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q1', 1)">B) 8 extra bytes for tracking</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q1', 2)">C) 64 bytes for a control block</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q1', 3)">D) It is 5 times larger</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l3_q2">
            <div class="quiz-q-text">Why is <code>std::weak_ptr</code> used alongside <code>std::shared_ptr</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q2', 0)">A) To observe shared objects without incrementing the reference count, preventing cyclic dependency memory leaks</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q2', 1)">B) To make pointers run faster on mobile phones</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q2', 2)">C) To make private variables public</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q2', 3)">D) Because shared_ptr is deprecated</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l3_q3">
            <div class="quiz-q-text">What core guarantee does the RAII idiom provide in C++?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q3', 0)">A) Resources are released automatically and deterministically when the managing object goes out of scope, even during exceptions</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q3', 1)">B) All code runs without compiler warnings</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q3', 2)">C) Memory is automatically garbage-collected every hour</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l3_q3', 3)">D) Programs cannot crash</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: RAII & Smart Pointer Architect</h4>
            <p>Demonstrates mastery of RAII principles, unique ownership, shared ownership reference counting, and weak pointer observer patterns.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpp3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: MOVE SEMANTICS, RVALUES, AND PERFECT FORWARDING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Move Semantics, Rvalues, and Perfect Forwarding</div>
            <div class="level-subtitle">Master rvalue references (<code>&&</code>), <code>std::move</code>, move constructors, the Rule of Five, and <code>std::forward</code>.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Lvalues, Rvalues, and Rvalue References (<code>&amp;&amp;</code>)</h3>
                <p>In C++, an 'lvalue' is an object that has an identifiable identity and memory address (you can take <code>&amp;x</code>). An 'rvalue' is a temporary value that is about to expire (like the result of <code>x + y</code> or a temporary string).</p>
                <p>C++11 introduced rvalue references (<code>T&amp;&amp;</code>). An rvalue reference binds exclusively to expiring temporaries, allowing us to steal their internal resources rather than performing slow deep copies!</p>
                <ul>
                    <li><strong>lvalue:</strong> Named memory location with persistent identity.</li><li><strong>rvalue:</strong> Temporary, expiring expression with no persistent name.</li><li><strong>Rvalue Reference (<code>&amp;&amp;</code>):</strong> Type binding that enables destructive resource stealing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{int x} = 10; \quad \text{int\& lref} = x; \quad \text{int\&\& rref} = (x + 5);$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Move Constructors and <code>std::move</code></h3>
                <p>Consider a <code>std::vector</code> containing 10,000,000 integers. Copying it requires allocating 40 MB of RAM and copying every number. Moving it simply copies three internal pointers (begin, end, capacity) and sets the source pointers to NULL!</p>
                <p><code>std::move(x)</code> does not move anything by itself; it is an unconditional static cast that converts an lvalue into an rvalue, giving the compiler permission to invoke the Move Constructor.</p>
                <ul>
                    <li><strong>Move Constructor:</strong> <code>Vector(Vector&amp;&amp; other) noexcept;</code> stealing buffer pointers in nanoseconds.</li><li><strong>std::move:</strong> Unconditional cast <code>static_cast&lt;T&amp;&amp;&gt;(var)</code> enabling move dispatch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Move: } \text{this->buf} = \text{other.buf}; \quad \text{other.buf} = \text{nullptr}; \quad (\mathcal{O}(1) \text{ vs } \mathcal{O}(N))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Rule of 5 and Perfect Forwarding (<code>std::forward</code>)</h3>
                <p>If your class manages a raw resource, you must define or default the 'Rule of Five': Destructor, Copy Constructor, Copy Assignment, Move Constructor, and Move Assignment.</p>
                <p>In template metaprogramming, universal (forwarding) references <code>T&amp;&amp;</code> preserve the value category of arguments. <code>std::forward&lt;T&gt;(arg)</code> forwards lvalues as lvalues and rvalues as rvalues without unwanted copies.</p>
                <ul>
                    <li><strong>Rule of 5:</strong> Ensuring consistent resource management across copies and moves.</li><li><strong>Perfect Forwarding:</strong> Forwarding arguments with exact lvalue/rvalue category preservation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{template<typename T> void emplace(T\&\& arg) } \{ \text{push}(std::forward\langle T \rangle(arg)); \}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Deep Copy vs Move Semantics Latency Lab</div>
            <div class="lab-subtitle">Benchmark transferring ownership of a 10,000,000-element vector comparing deep copy allocation versus $\mathcal{O}(1)$ pointer steal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vector Element Count (Ints)</span><span class="ctrl-val" id="cpp_vec_elements_l4_val">10000000</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_vec_elements_l4" min="100000" max="20000000" step="1000000" value="10000000" oninput="document.getElementById('cpp_vec_elements_l4_val').innerText = this.value + ''; updateLab_cppprogramming_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operation Mode (0=Copy Constructor, 1=std::move Constructor)</span><span class="ctrl-val" id="cpp_transfer_op_l4_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_transfer_op_l4" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpp_transfer_op_l4_val').innerText = this.value + ''; updateLab_cppprogramming_4();">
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
                <div class="ro-label">Transfer Operation Duration</div>
                <div class="ro-val" id="cpp_trans_time_l4">0.8 Nanoseconds (Move) ($O(1)$)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Additional Heap Allocated</div>
                <div class="ro-val" id="cpp_alloc_ram_l4">0 Bytes (Pointer Swap)</div>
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
        <div class="quiz-q-wrap" id="q-cppprogramming_l4_q1">
            <div class="quiz-q-text">What does <code>std::move(x)</code> actually do at runtime?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q1', 0)">A) It performs a compile-time static cast of <code>x</code> to an rvalue reference (<code>T&amp;&amp;</code>), enabling move constructor invocation</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q1', 1)">B) It physically copies the memory blocks to a new address</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q1', 2)">C) It starts a background thread to transfer data</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q1', 3)">D) It deletes <code>x</code> from RAM</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l4_q2">
            <div class="quiz-q-text">What are the five member functions comprising the C++ 'Rule of Five'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q2', 0)">A) Destructor, Copy Constructor, Copy Assignment, Move Constructor, Move Assignment</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q2', 1)">B) main, print, read, write, exit</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q2', 2)">C) cin, cout, cerr, clog, endl</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q2', 3)">D) malloc, free, calloc, realloc, alloca</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l4_q3">
            <div class="quiz-q-text">What is the purpose of <code>std::forward&lt;T&gt;(arg)</code> in template functions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q3', 0)">A) To preserve the exact value category (lvalue or rvalue) of an argument when passing it to another function</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q3', 1)">B) To print the variable to stdout</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q3', 2)">C) To advance an iterator forward by one element</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l4_q3', 3)">D) To send a packet over the internet</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Move Semantics & Rvalue Engineer</h4>
            <p>Certifies competence in modern C++ value categories, move constructors, the Rule of Five, and perfect forwarding mechanisms.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpp4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: TEMPLATE METAPROGRAMMING & COMPILE-TIME COMPUTATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate</div>
            <div class="level-title">Template Metaprogramming & Compile-Time Computation</div>
            <div class="level-subtitle">Harness variadic templates, <code>constexpr</code>, <code>consteval</code>, SFINAE (<code>std::enable_if</code>), and type traits for zero-cost metaprogramming.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Templates and Generic Code Generation</h3>
                <p>Templates allow writing a single function or class that works with any type: <code>template&lt;typename T&gt; T max(T a, T b)</code>. The compiler instantiates a concrete copy for each unique type at compile time.</p>
                <p>Variadic templates (<code>template&lt;typename... Args&gt;</code>) accept an arbitrary number of arguments using parameter packs and fold expressions (e.g. <code>(args + ...)</code>), enabling type-safe logging and tuple constructs.</p>
                <ul>
                    <li><strong>Template Instantiation:</strong> Generating concrete machine code per distinct type argument.</li><li><strong>Fold Expressions (C++17):</strong> Unpacking parameter packs with binary operators: <code>(args + ...)</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{template}\langle\text{typename}\dots \text{Args}\rangle \text{ auto sum(Args}\dots \text{args) } \{ \text{return } (\text{args} + \dots); \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Compile-Time Computation: <code>constexpr</code> and <code>consteval</code></h3>
                <p>Why calculate values when the program runs if you can calculate them during compilation? <code>constexpr</code> functions can execute both at compile-time and runtime.</p>
                <p>C++20 introduced <code>consteval</code> (immediate functions), which MUST execute at compile-time. If the argument cannot be computed at compile time, the compiler raises a hard compilation error, guaranteeing zero runtime cost!</p>
                <ul>
                    <li><strong>constexpr:</strong> Function or variable evaluated at compile time if arguments are constant expressions.</li><li><strong>consteval (Immediate):</strong> Enforces strict compile-time evaluation with zero runtime emission.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{consteval int factorial(int n) } \{ \text{return (n <= 1) ? 1 : n * factorial(n - 1); } \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>SFINAE and Type Traits (<code>&lt;type_traits&gt;</code>)</h3>
                <p>SFINAE stands for 'Substitution Failure Is Not An Error'. When the compiler inspects overloaded templates, if substituting a template parameter creates an invalid signature, the compiler simply drops that overload without failing.</p>
                <p>Combined with <code>std::enable_if</code> and <code>&lt;type_traits&gt;</code> (like <code>std::is_integral&lt;T&gt;::value</code>), SFINAE enables conditional compilation of methods tailored exclusively for integer, floating-point, or pointer types.</p>
                <ul>
                    <li><strong>SFINAE:</strong> Ill-formed template substitutions simply disqualify the candidate overload.</li><li><strong>std::enable_if:</strong> Enabling or disabling function overloads based on compile-time boolean type traits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{template<typename T, typename = std::enable\_if\_t<std::is\_integral\_v<T>>> void process(T val);}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Compile-Time vs Runtime Factorial Benchmark</div>
            <div class="lab-subtitle">Compare compile-time <code>consteval</code> execution yielding a single immediate constant in machine code versus recursive runtime execution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Factorial Calculation ($N$)</span><span class="ctrl-val" id="cpp_fact_n_l5_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_fact_n_l5" min="5" max="16" step="1" value="10" oninput="document.getElementById('cpp_fact_n_l5_val').innerText = this.value + ''; updateLab_cppprogramming_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Phase (0=Runtime Recursive, 1=consteval Compile-Time)</span><span class="ctrl-val" id="cpp_eval_time_l5_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_eval_time_l5" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpp_eval_time_l5_val').innerText = this.value + ''; updateLab_cppprogramming_5();">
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
                <div class="ro-label">Runtime Execution Overhead</div>
                <div class="ro-val" id="cpp_runtime_cost_l5">0.00 ns (Immediate Assembly Constant)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Computed Value</div>
                <div class="ro-val" id="cpp_res_val_l5">3,628,800</div>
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
        <div class="quiz-q-wrap" id="q-cppprogramming_l5_q1">
            <div class="quiz-q-text">What does the C++ acronym SFINAE stand for?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q1', 0)">A) Substitution Failure Is Not An Error</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q1', 1)">B) Standard Fast Integer Network Acceleration Engine</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q1', 2)">C) Static Function Invocation And Execution</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q1', 3)">D) Smart Floating-point Instruction Architecture</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l5_q2">
            <div class="quiz-q-text">What is the key difference between a <code>constexpr</code> function and a C++20 <code>consteval</code> function?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q2', 0)">A) <code>consteval</code> guarantees that the function executes strictly at compile time, whereas <code>constexpr</code> can run at runtime if arguments are not constant</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q2', 1)">B) <code>consteval</code> functions run on GPUs</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q2', 2)">C) <code>constexpr</code> only works on strings</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q2', 3)">D) There is no difference</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l5_q3">
            <div class="quiz-q-text">What C++17 feature simplifies unpacking parameter packs with binary operators like <code>(args + ...)</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q3', 0)">A) Fold Expressions</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q3', 1)">B) Lambda expressions</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q3', 2)">C) Destructuring declarations</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l5_q3', 3)">D) Virtual tables</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Template Metaprogramming Master</h4>
            <p>Certifies mastery of variadic templates, fold expressions, compile-time constexpr/consteval functions, and SFINAE type traits.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpp5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MODERN C++20: CONCEPTS, RANGES & COROUTINES -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Post-Graduate</div>
            <div class="level-title">Modern C++20: Concepts, Ranges & Coroutines</div>
            <div class="level-subtitle">Master C++20 language revolutions: compile-time Concepts constraints, the Ranges pipeline library, and asynchronous stackless Coroutines.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>C++20 Concepts: Replacing SFINAE with Clean Constraints</h3>
                <p>For decades, template errors produced screens of incomprehensible compiler output. C++20 Concepts replaces fragile SFINAE with first-class type constraints using the <code>concept</code> and <code>requires</code> keywords.</p>
                <p>We define concepts like <code>template&lt;typename T&gt; concept Numeric = std::is_arithmetic_v&lt;T&gt;;</code> and constrain functions: <code>void calculate(Numeric auto x)</code>. If an invalid type is passed, the compiler emits a clear 1-line error message!</p>
                <ul>
                    <li><strong>Concepts:</strong> Named compile-time predicates constraining template type arguments.</li><li><strong>Requires Clause:</strong> Expressing structural type requirements (methods, return types, operators).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{template}\langle\text{typename T}\rangle \text{ concept Summable} = \text{requires}(T a, T b) \{ a + b; \};$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Ranges and Pipeable View Adaptors (<code>std::ranges</code>)</h3>
                <p>C++20 Ranges revolutionizes algorithm composition. Instead of passing messy iterator pairs <code>std::sort(v.begin(), v.end())</code>, you pass the container directly: <code>std::ranges::sort(v)</code>.</p>
                <p>Even better, range adaptors compose lazily using Unix-style pipes: <code>v | std::views::filter(is_even) | std::views::transform(square)</code>. Elements are evaluated on demand with zero intermediate memory allocations!</p>
                <ul>
                    <li><strong>Range Views:</strong> Non-owning, lazily evaluated abstractions over iterable data sequences.</li><li><strong>Pipe Syntax (<code>|</code>):</strong> Composing data transformation pipelines without temporary vector allocations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{auto res} = \text{wafers} \mid \text{views::filter}(\text{is\_valid}) \mid \text{views::take}(10);$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Stackless Coroutines (<code>co_await</code>, <code>co_yield</code>, <code>co_return</code>)</h3>
                <p>Traditional functions run to completion and return. C++20 Coroutines are stackless functions that can suspend execution and resume later, preserving their local state across calls without blocking an OS thread.</p>
                <p>By implementing a promise type and using <code>co_yield</code> (for lazy infinite generators) or <code>co_await</code> (for asynchronous non-blocking I/O), developers write high-concurrency event engines that read like sequential synchronous code.</p>
                <ul>
                    <li><strong>co_yield:</strong> Suspends coroutine and emits a value to the consumer.</li><li><strong>co_await:</strong> Suspends coroutine until an asynchronous event completes.</li><li><strong>Stackless:</strong> Local state stored in a small heap-allocated coroutine frame, not on the OS thread stack.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Generator}\langle\text{int}\rangle \text{ range}(int \; n) \{ \text{for (int i = 0; i < n; i++) } \text{co\_yield } i; \}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">C++20 Stackless Coroutine & Generator Performance Lab</div>
            <div class="lab-subtitle">Simulate high-concurrency execution comparing OS thread stack allocation (2 MB stack per thread + microsecond kernel context switches) vs C++20 stackless coroutine frames (~48 bytes heap frame + sub-nanosecond resume jumps).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent Task / Generator Item Count</span><span class="ctrl-val" id="cpp_coro_tasks_l6_val">50000</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_coro_tasks_l6" min="1000" max="100000" step="1000" value="50000" oninput="document.getElementById('cpp_coro_tasks_l6_val').innerText = this.value + ''; updateLab_cppprogramming_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrency Model (0=OS Thread Stack [2 MB/thread], 1=C++20 Stackless Coroutine [48 B/task])</span><span class="ctrl-val" id="cpp_coro_mode_l6_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_coro_mode_l6" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpp_coro_mode_l6_val').innerText = this.value + ''; updateLab_cppprogramming_6();">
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
                <div class="ro-label">Total Memory Footprint</div>
                <div class="ro-val" id="cpp_coro_mem_l6">2.34 Megabytes (Heap Coroutine Frames)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Task Resume / Context Switch Latency</div>
                <div class="ro-val" id="cpp_coro_lat_l6">1.2 Nanoseconds (Direct Frame Jump)</div>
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
        <div class="quiz-q-wrap" id="q-cppprogramming_l6_q1">
            <div class="quiz-q-text">What is the primary benefit of C++20 Concepts over pre-C++20 template SFINAE?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q1', 0)">A) They express type requirements with readable, declarative syntax and generate clear, concise compiler error messages</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q1', 1)">B) They make C++ code run in a web browser</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q1', 2)">C) They eliminate all template instantiation</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q1', 3)">D) They automatically translate C++ to Python</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l6_q2">
            <div class="quiz-q-text">Why are C++20 Range Views memory-efficient compared to traditional vector algorithms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q2', 0)">A) They are lazily evaluated non-owning wrappers that transform elements on-the-fly without allocating intermediate container buffers</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q2', 1)">B) They compress memory using gzip</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q2', 2)">C) They store data in the cloud</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q2', 3)">D) They delete elements as soon as they are read</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l6_q3">
            <div class="quiz-q-text">Which keyword is used inside a C++20 coroutine to suspend execution and yield a value back to the caller?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q3', 0)">A) co_yield</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q3', 1)">B) co_await</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q3', 2)">C) co_return</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l6_q3', 3)">D) yield return</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Modern C++20 Architecture Principal</h4>
            <p>Certifies advanced proficiency in C++20 Concepts, constrained templates, lazy Range views, and stackless coroutine generators.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpp6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ZERO-COST ABSTRACTIONS & ULTRA-LOW LATENCY SYSTEMS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Zero-Cost Abstractions & Ultra-Low Latency Systems</div>
            <div class="level-subtitle">Architect nanosecond-critical systems: cache-friendly Structure-of-Arrays (SoA), compiler devirtualization, memory fences, and SIMD vectorization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Structure-of-Arrays (SoA) vs Array-of-Structures (AoS)</h3>
                <p>Traditional OOP favors Array-of-Structures (<code>std::vector&lt;Particle&gt;</code>). When looping over particles to update only positions, the CPU wastes memory bandwidth loading velocities, colors, and masses into cache lines.</p>
                <p>Data-Oriented Design transforms this into Structure-of-Arrays (<code>struct Particles { vector&lt;float&gt; x, y, z; };</code>). Contiguous position arrays allow the CPU to stream data at maximum memory bus bandwidth and unlock automatic SIMD vectorization!</p>
                <ul>
                    <li><strong>Data-Oriented Design (DOD):</strong> Arranging data to maximize CPU cache utilization and memory throughput.</li><li><strong>Auto-Vectorization:</strong> Compilers using AVX-512 / NEON registers to process 8–16 floats per cycle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bandwidth Efficiency: } \frac{\text{Bytes Used in Cache Line}}{\text{64 Bytes Total}} = 100\% \quad (\text{SoA}) \quad \text{vs} \quad 25\% \quad (\text{AoS})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Devirtualization and Curiously Recurring Template Pattern (CRTP)</h3>
                <p>Traditional runtime polymorphism uses virtual function tables (<code>vtable</code>), which add pointer indirection and prevent the compiler from inlining functions. In high-frequency trading and low-latency fab controllers, virtual call overhead is unacceptable.</p>
                <p>CRTP (<code>class Derived : public Base&lt;Derived&gt;</code>) achieves static polymorphism at compile time. The base class invokes derived methods via static casts, allowing full function inlining and devirtualization with zero runtime penalty!</p>
                <ul>
                    <li><strong>Virtual Dispatch Penalty:</strong> Indirect branch misprediction and missed compiler inlining opportunities.</li><li><strong>CRTP:</strong> Static polymorphism pattern enabling generic base classes with compile-time dispatch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Base}\langle\text{Derived}\rangle\text{::interface}() \implies \text{static\_cast}\langle\text{Derived*}\rangle(\text{this})\text{->implementation}();$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Explicit SIMD Vectorization & std::atomic Memory Fences</h3>
                <p>Modern x86-64 and ARM processors contain 256-bit and 512-bit vector registers. Using C++23 <code>&lt;experimental/simd&gt;</code> or compiler intrinsics (<code>_mm256_add_ps</code>), a single CPU instruction adds 8 single-precision floats simultaneously.</p>
                <p>Combined with fine-grained lock-free <code>std::atomic</code> acquire-release fences, ultra-low-latency architectures achieve end-to-end processing latencies under 50 nanoseconds for semiconductor sensor feeds.</p>
                <ul>
                    <li><strong>SIMD (Single Instruction, Multiple Data):</strong> Parallel arithmetic execution across vector lanes.</li><li><strong>Memory Fences:</strong> Fine-grained hardware barriers controlling instruction reordering without locks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{\_\_m256 v} = \text{\_mm256\_add\_ps}(a, b) \implies 8 \text{ Parallel Float Additions in 1 CPU Cycle}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">AoS vs SoA SIMD Throughput Benchmark</div>
            <div class="lab-subtitle">Simulate processing 10,000,000 particles comparing Array-of-Structures (AoS) cache misses against Structure-of-Arrays (SoA) SIMD vector execution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Simulated Entity Count</span><span class="ctrl-val" id="cpp_simd_particles_l7_val">10000000</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_simd_particles_l7" min="1000000" max="20000000" step="1000000" value="10000000" oninput="document.getElementById('cpp_simd_particles_l7_val').innerText = this.value + ''; updateLab_cppprogramming_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Data Layout (0=AoS OOP Polymorphism, 1=SoA AVX-512 SIMD)</span><span class="ctrl-val" id="cpp_memory_layout_l7_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="cpp_memory_layout_l7" min="0" max="1" step="1" value="1" oninput="document.getElementById('cpp_memory_layout_l7_val').innerText = this.value + ''; updateLab_cppprogramming_7();">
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
                <div class="ro-label">Execution Duration</div>
                <div class="ro-val" id="cpp_simd_speed_l7">2.1 Milliseconds (SoA AVX-512)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">L1/L2 Cache Miss Rate</div>
                <div class="ro-val" id="cpp_cache_miss_l7">0.2% (Sequential Prefetching)</div>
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
        <div class="quiz-q-wrap" id="q-cppprogramming_l7_q1">
            <div class="quiz-q-text">Why does Structure-of-Arrays (SoA) significantly outperform Array-of-Structures (AoS) in high-throughput numerical processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q1', 0)">A) It packs homogenous fields contiguously in memory, maximizing cache-line utilization and enabling SIMD auto-vectorization</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q1', 1)">B) It uses less hard drive space</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q1', 2)">C) It converts 32-bit floats into 64-bit doubles</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q1', 3)">D) It eliminates the need for a CPU</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l7_q2">
            <div class="quiz-q-text">What is the primary advantage of the Curiously Recurring Template Pattern (CRTP) over traditional virtual function polymorphism?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q2', 0)">A) It achieves static compile-time polymorphism with zero runtime vtable overhead and allows functions to be fully inlined</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q2', 1)">B) It allows classes to inherit from multiple parents without templates</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q2', 2)">C) It enables Python code execution in C++</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q2', 3)">D) It makes variables thread-safe automatically</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cppprogramming_l7_q3">
            <div class="quiz-q-text">What does a SIMD instruction (e.g. <code>_mm256_add_ps</code>) accomplish in hardware?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q3', 0)">A) Executes an arithmetic operation on multiple data elements simultaneously across wide vector registers in a single clock cycle</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q3', 1)">B) Compresses files into ZIP archives</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q3', 2)">C) Sends packets over Ethernet</button>                <button class="quiz-option" onclick="checkQuiz('cppprogramming_l7_q3', 3)">D) Reboots the processor</button>
            </div>
            <div class="quiz-explanation" id="exp-cppprogramming_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fellow of Modern C++ & Systems Performance</h4>
            <p>The highest modern C++ achievement, recognizing mastery of zero-cost abstractions, CRTP static polymorphism, and low-latency SIMD architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscpp7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Modern C++ & Zero-Cost Abstractions Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CPP-L1-00000000-VERIFIED</div>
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
    "cppprogramming_l1_q1": {
        "correct": 0,
        "exp": "A reference is an alias that must be bound to an object at initialization, cannot be null, and cannot be rebound to refer to a different object."
    },
    "cppprogramming_l1_q2": {
        "correct": 0,
        "exp": "The Zero-Overhead Principle guarantees that C++ abstractions introduce no runtime penalty over equivalent hand-crafted assembly or C code."
    },
    "cppprogramming_l1_q3": {
        "correct": 0,
        "exp": "std::cout is the standard character output stream defined in `<iostream>`."
    },
    "cppprogramming_l2_q1": {
        "correct": 0,
        "exp": "C++ features deterministic destruction: when an automatic (stack) object goes out of scope, its destructor executes immediately."
    },
    "cppprogramming_l2_q2": {
        "correct": 0,
        "exp": "Member initializer lists initialize fields directly in place, preventing the overhead of default construction followed by assignment."
    },
    "cppprogramming_l2_q3": {
        "correct": 0,
        "exp": "Members marked private are inaccessible outside the class definition, upholding data encapsulation."
    },
    "cppprogramming_l3_q1": {
        "correct": 0,
        "exp": "A std::unique_ptr with default deleter has zero overhead: `sizeof(unique_ptr<T>) == sizeof(T*)`, delivering pure zero-cost abstraction."
    },
    "cppprogramming_l3_q2": {
        "correct": 0,
        "exp": "Cyclic references between shared_ptr instances prevent reference counts from ever reaching zero; weak_ptr breaks the cycle without owning the object."
    },
    "cppprogramming_l3_q3": {
        "correct": 0,
        "exp": "RAII binds resource cleanup to object destruction; stack unwinding guarantees that destructors run even if exceptions are thrown."
    },
    "cppprogramming_l4_q1": {
        "correct": 0,
        "exp": "std::move generates zero machine code instructions; it is simply a cast to an rvalue reference enabling the compiler to select move overloads."
    },
    "cppprogramming_l4_q2": {
        "correct": 0,
        "exp": "The Rule of Five mandates that if you define a custom destructor, copy ctor, copy assign, move ctor, or move assign, you should define all five."
    },
    "cppprogramming_l4_q3": {
        "correct": 0,
        "exp": "Perfect forwarding uses std::forward to pass arguments along while retaining whether they were originally lvalues or rvalues."
    },
    "cppprogramming_l5_q1": {
        "correct": 0,
        "exp": "Substitution Failure Is Not An Error: if a template substitution fails during overload resolution, that overload is discarded without halting compilation."
    },
    "cppprogramming_l5_q2": {
        "correct": 0,
        "exp": "A consteval (immediate function) MUST produce a compile-time constant expression; calling it with runtime variables triggers a compiler error."
    },
    "cppprogramming_l5_q3": {
        "correct": 0,
        "exp": "Fold expressions allow direct expansion of parameter packs over binary operators (such as +, *, &&, ,) with concise syntax."
    },
    "cppprogramming_l6_q1": {
        "correct": 0,
        "exp": "Concepts provide named, expressive constraints on template arguments, drastically simplifying generic interfaces and eliminating cryptic multi-page compiler errors."
    },
    "cppprogramming_l6_q2": {
        "correct": 0,
        "exp": "Range views are lazy; elements are transformed or filtered on demand as iterators advance, requiring zero intermediate heap allocations."
    },
    "cppprogramming_l6_q3": {
        "correct": 0,
        "exp": "co_yield suspends the coroutine and returns a value to the consumer, resuming on the next invocation."
    },
    "cppprogramming_l7_q1": {
        "correct": 0,
        "exp": "SoA keeps relevant fields contiguous in memory, eliminating cache-line pollution from unused struct members and allowing SIMD registers to process contiguous floats."
    },
    "cppprogramming_l7_q2": {
        "correct": 0,
        "exp": "CRTP dispatches methods at compile time through static template resolution, avoiding virtual table pointer dereferences and enabling the compiler to inline member functions."
    },
    "cppprogramming_l7_q3": {
        "correct": 0,
        "exp": "Single Instruction Multiple Data (SIMD) processes multiple vector lanes (e.g. eight 32-bit floats in AVX2) in parallel within a single CPU instruction."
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
        "title": "C++ Syntax & Streams Apprentice",
        "sub": "CPP-L1",
        "desc": "Demonstrates foundational comprehension of C++ streams, namespaces, references, and zero-overhead principles."
    },
    "2": {
        "title": "Object-Oriented C++ Specialist",
        "sub": "CPP-L2",
        "desc": "Certifies proficiency in class modeling, encapsulation, member initializer lists, and deterministic destructors."
    },
    "3": {
        "title": "RAII & Smart Pointer Architect",
        "sub": "CPP-L3",
        "desc": "Demonstrates mastery of RAII principles, unique ownership, shared ownership reference counting, and weak pointer observer patterns."
    },
    "4": {
        "title": "Move Semantics & Rvalue Engineer",
        "sub": "CPP-L4",
        "desc": "Certifies competence in modern C++ value categories, move constructors, the Rule of Five, and perfect forwarding mechanisms."
    },
    "5": {
        "title": "Template Metaprogramming Master",
        "sub": "CPP-L5",
        "desc": "Certifies mastery of variadic templates, fold expressions, compile-time constexpr/consteval functions, and SFINAE type traits."
    },
    "6": {
        "title": "Modern C++20 Architecture Principal",
        "sub": "CPP-L6",
        "desc": "Certifies advanced proficiency in C++20 Concepts, constrained templates, lazy Range views, and stackless coroutine generators."
    },
    "7": {
        "title": "Fellow of Modern C++ & Systems Performance",
        "sub": "CPP-L7",
        "desc": "The highest modern C++ achievement, recognizing mastery of zero-cost abstractions, CRTP static polymorphism, and low-latency SIMD architectures."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscpp' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CPP-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_cppprogramming_1() {

                        const size = parseInt(document.getElementById('cpp_obj_size_l1').value);
                        const mode = parseInt(document.getElementById('cpp_pass_mode_l1').value);
                        let bytes = '8 Bytes (Pointer Size)';
                        let lat = '0.4 Nanoseconds';
                        if (mode === 0) {
                            bytes = size + ' Kilobytes (Full Copy)';
                            lat = (size * 1.8).toFixed(1) + ' Nanoseconds';
                        }
                        document.getElementById('cpp_copy_cost_l1').textContent = bytes;
                        document.getElementById('cpp_call_time_l1').textContent = lat;
                    
}
function updateLab_cppprogramming_2() {

                        const m = parseInt(document.getElementById('cpp_member_count_l2').value);
                        const mode = parseInt(document.getElementById('cpp_init_mode_l2').value);
                        let cyc = m;
                        let copies = '0 (Zero Waste)';
                        if (mode === 0) {
                            cyc = m * 3;
                            copies = m + ' Redundant Default-Init Copies';
                        }
                        document.getElementById('cpp_init_cycles_l2').textContent = cyc + ' CPU Cycles (' + (mode === 1 ? 'Direct Member Init' : 'Body Assignment') + ')';
                        document.getElementById('cpp_temp_copies_l2').textContent = copies;
                    
}
function updateLab_cppprogramming_3() {

                        const s = parseInt(document.getElementById('cpp_shared_copies_l3').value);
                        const w = parseInt(document.getElementById('cpp_weak_copies_l3').value);
                        let status = 'Alive in Heap Memory';
                        if (s === 0) {
                            status = 'FREED: Object Destroyed (weak_ptr expired)';
                        }
                        document.getElementById('cpp_ref_count_l3').textContent = s + ' Active Owners (Weak: ' + w + ')';
                        document.getElementById('cpp_obj_status_l3').textContent = status;
                    
}
function updateLab_cppprogramming_4() {

                        const n = parseInt(document.getElementById('cpp_vec_elements_l4').value);
                        const op = parseInt(document.getElementById('cpp_transfer_op_l4').value);
                        let time = '0.8 Nanoseconds (Move) (O(1))';
                        let ram = '0 Bytes (Pointer Swap)';
                        if (op === 0) {
                            time = (n * 0.0018).toFixed(1) + ' Milliseconds (Deep Copy)';
                            ram = ((n * 4) / (1024 * 1024)).toFixed(1) + ' Megabytes';
                        }
                        document.getElementById('cpp_trans_time_l4').textContent = time;
                        document.getElementById('cpp_alloc_ram_l4').textContent = ram;
                    
}
function updateLab_cppprogramming_5() {

                        const n = parseInt(document.getElementById('cpp_fact_n_l5').value);
                        const mode = parseInt(document.getElementById('cpp_eval_time_l5').value);
                        function fact(num) { return num <= 1 ? 1 : num * fact(num - 1); }
                        const val = fact(n);
                        let cost = '0.00 ns (Immediate Assembly Constant $mov)';
                        if (mode === 0) {
                            cost = (n * 1.8).toFixed(1) + ' ns (Runtime Call Stack)';
                        }
                        document.getElementById('cpp_runtime_cost_l5').textContent = cost;
                        document.getElementById('cpp_res_val_l5').textContent = val.toLocaleString();
                    
}
function updateLab_cppprogramming_6() {

                        const tasks = parseInt(document.getElementById('cpp_coro_tasks_l6').value);
                        const mode = parseInt(document.getElementById('cpp_coro_mode_l6').value);
                        let mem = '';
                        let lat = '';
                        if (mode === 0) {
                            const totalMb = tasks * 2.0;
                            if (totalMb >= 1024) {
                                mem = (totalMb / 1024).toFixed(2) + ' Gigabytes (OS Thread Stacks)';
                            } else {
                                mem = totalMb.toFixed(1) + ' Megabytes (OS Thread Stacks)';
                            }
                            lat = '1.8 Microseconds (Kernel Context Switch)';
                        } else {
                            const totalKb = (tasks * 48) / 1024;
                            if (totalKb >= 1024) {
                                mem = (totalKb / 1024).toFixed(2) + ' Megabytes (Heap Coroutine Frames)';
                            } else {
                                mem = totalKb.toFixed(1) + ' Kilobytes (Heap Coroutine Frames)';
                            }
                            lat = '1.2 Nanoseconds (Direct Frame Jump)';
                        }
                        document.getElementById('cpp_coro_mem_l6').textContent = mem;
                        document.getElementById('cpp_coro_lat_l6').textContent = lat;
                    
}
function updateLab_cppprogramming_7() {

                        const n = parseInt(document.getElementById('cpp_simd_particles_l7').value);
                        const layout = parseInt(document.getElementById('cpp_memory_layout_l7').value);
                        let dur = '2.1 Milliseconds (SoA AVX-512 SIMD)';
                        let miss = '0.2% (Optimal Sequential Prefetching)';
                        if (layout === 0) {
                            dur = (n * 0.0000032).toFixed(1) + ' Milliseconds (AoS vtable indirection)';
                            miss = '28.4% (Cache Line Waste & Branch Mispredicts)';
                        }
                        document.getElementById('cpp_simd_speed_l7').textContent = dur;
                        document.getElementById('cpp_cache_miss_l7').textContent = miss;
                    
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
    updateLab_cppprogramming_1();
    updateLab_cppprogramming_2();
    updateLab_cppprogramming_3();
    updateLab_cppprogramming_4();
    updateLab_cppprogramming_5();
    updateLab_cppprogramming_6();
    updateLab_cppprogramming_7();
    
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
