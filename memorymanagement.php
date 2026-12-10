<?php
// CFS Memory Management
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Memory Management | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Memory Management: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete science of computer memory architectures: physical vs virtual memory, paging, 4-level/5-level page table walking, TLB caching, page replacement algorithms, Buddy and SLAB allocators, Transparent Huge Pages, NUMA, and CXL disaggregated memory pools.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/memorymanagement.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Memory Management | CFS Masterclasses">
    <meta property="og:description" content="The complete science of computer memory architectures: physical vs virtual memory, paging, 4-level/5-level page table walking, TLB caching, page replacement algorithms, Buddy and SLAB allocators, Transparent Huge Pages, NUMA, and CXL disaggregated memory pools.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/memorymanagement.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/memorymanagement.php" style="color: #76b900; font-weight: 700;">Memory Management <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Physical Memory & Paging to Multi-Level Page Tables, Huge Pages & CXL Pools
    </div>
    <h1>Memory Management</h1>
    <p>The complete science of computer memory architectures: physical vs virtual memory, paging, 4-level/5-level page table walking, TLB caching, page replacement algorithms, Buddy and SLAB allocators, Transparent Huge Pages, NUMA, and CXL disaggregated memory pools.</p>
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

<!-- LEVEL 1: THE COMPUTER MEMORY HIERARCHY -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Computer Memory Hierarchy</div>
            <div class="level-subtitle">Discover why modern computers combine registers, SRAM caches, DRAM, and flash storage to balance speed and capacity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Pyramid of Speed and Capacity</h3>
                <p>Inside every computing device, CPU cores can perform billions of mathematical calculations every second. However, a processor is only as fast as the memory feeding it data. If a CPU had to wait for a mechanical disk drive or flash drive for every calculation, it would idle for 99.999% of its lifetime.</p>
                <p>Computer architects solved this by creating the memory hierarchy: a pyramid structure. At the peak sit CPU registers (sub-nanosecond, a few hundred bytes), followed by L1, L2, and L3 on-die SRAM caches, main system RAM (DRAM, tens of nanoseconds, gigabytes), and secondary solid-state storage (microseconds, terabytes).</p>
                <ul>
                    <li><strong>Locality of Reference:</strong> Temporal locality (data accessed recently will be accessed soon) and spatial locality (nearby data will be accessed soon).</li><li><strong>Memory Wall:</strong> The widening performance gap between exponentially accelerating processor clock speeds and lagging DRAM memory bus latencies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{access}} = h_{L1} T_{L1} + (1 - h_{L1}) [h_{L2} T_{L2} + (1 - h_{L2}) [h_{L3} T_{L3} + (1 - h_{L3}) T_{\text{DRAM}}]]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Physical Memory vs Virtual Memory</h3>
                <p>In early personal computers, programs wrote directly to physical memory addresses on motherboard RAM chips. If program A wrote to address <code>0x00100000</code>, it overwrote whatever was already there. A buggy program or malicious software could easily crash the operating system or steal passwords.</p>
                <p>Virtual memory creates an indispensable layer of hardware abstraction. Every process runs with the illusion that it possesses a vast, private, contiguous block of memory starting at address zero. The hardware Memory Management Unit (MMU) seamlessly translates these virtual addresses into actual physical RAM addresses.</p>
                <ul>
                    <li><strong>Process Isolation:</strong> Process A cannot read or modify physical memory belonging to Process B because its page table maps to different physical frames.</li><li><strong>Protection Attributes:</strong> Individual memory ranges are tagged with hardware permissions: Read, Write, and No-Execute (NX bit).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Address Translation: } \text{MMU}(V_{\text{virtual}}, \text{CR3}) \longrightarrow P_{\text{physical}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Memory Addresses & The 64-Bit Revolution</h3>
                <p>A memory address is simply a binary number identifying a specific byte in RAM. In a 32-bit computing system, the maximum integer that can be represented with 32 bits is $2^{32} = 4,294,967,296$, capping total addressable physical memory at exactly 4 gigabytes.</p>
                <p>The transition to 64-bit architectures expanded theoretical address space to $2^{64} \approx 18.4 \times 10^{18}$ bytes (16 exabytes). In practice, current processors implement 48-bit or 57-bit virtual addressing (256 terabytes to 128 petabytes), ensuring ample headroom for modern databases and AI model weights.</p>
                <ul>
                    <li><strong>32-Bit Limit:</strong> $2^{32} \text{ bytes} = 4 \text{ GiB}$ address space ceiling.</li><li><strong>48-Bit Virtual Addressing:</strong> $2^{48} \text{ bytes} = 256 \text{ TiB}$, divided symmetrically into lower user-space and upper kernel-space halves.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Addressable Space: } S = 2^N \text{ bytes} \quad (N \in \{32, 48, 57, 64\})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Memory Hierarchy Latency & Cache Hit Simulator</div>
            <div class="lab-subtitle">Simulate average memory access time (AMAT) across L1, L2, L3 caches and main DRAM based on cache hit ratios.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>L1 Cache Hit Rate (%)</span><span class="ctrl-val" id="memorymanagement_l1_c1_val">95 %</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l1_c1" min="80" max="99" step="1" value="95" oninput="document.getElementById('memorymanagement_l1_c1_val').innerText = this.value + ' %'; updateLab_memorymanagement_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>L2 Cache Hit Rate (%)</span><span class="ctrl-val" id="memorymanagement_l1_c2_val">80 %</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l1_c2" min="50" max="95" step="1" value="80" oninput="document.getElementById('memorymanagement_l1_c2_val').innerText = this.value + ' %'; updateLab_memorymanagement_1();">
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
                <div class="ro-label">Average Memory Access Time</div>
                <div class="ro-val" id="memorymanagement_l1_r1">1.82 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">CPU Stall Cycles / Access</div>
                <div class="ro-val" id="memorymanagement_l1_r2">5.5 cycles</div>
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
        <div class="quiz-q-wrap" id="q-memorymanagement_l1_q1">
            <div class="quiz-q-text">Why is virtual memory indispensable in modern multi-user operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q1', 0)">A) It provides memory isolation between processes and maps private contiguous virtual spaces to non-contiguous physical RAM</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q1', 1)">B) It increases the physical download speed of the Wi-Fi card</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q1', 2)">C) It turns DRAM chips into flash storage</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q1', 3)">D) It prevents the CPU from needing electric current</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l1_q2">
            <div class="quiz-q-text">What is the maximum amount of physical RAM directly addressable by a 32-bit virtual pointer without PAE extensions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q2', 0)">A) 4 Gigabytes (2^32 bytes)</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q2', 1)">B) 16 Exabytes</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q2', 2)">C) 512 Megabytes</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q2', 3)">D) 64 Kilobytes</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l1_q3">
            <div class="quiz-q-text">Which level in the computer memory hierarchy possesses the lowest access latency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q3', 0)">A) CPU Registers (&lt; 1 nanosecond)</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q3', 1)">B) L3 On-Die Cache (10–15 nanoseconds)</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q3', 2)">C) Main System DRAM (50–80 nanoseconds)</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l1_q3', 3)">D) NVMe SSD Storage (10–50 microseconds)</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Memory Management Level 1 Certificate</h4>
            <p>Conferred for demonstrated mastery of the computer memory hierarchy, virtual memory principles, and 32-bit/64-bit addressing limits.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmmu1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: PAGING VS SEGMENTATION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Paging vs Segmentation</div>
            <div class="level-subtitle">Examine the battle between variable-length segmentation and fixed-size paging, internal fragmentation, and offset arithmetic.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Segmentation: Variable-Length Memory Slices</h3>
                <p>Early systems partitioned memory using Segmentation, reflecting how programmers structure code: a Code segment, Data segment, Stack segment, and Extra segment. In x86 real mode and protected mode, segment selector registers (CS, DS, SS, ES) point to segment descriptors containing a base address and segment limit.</p>
                <p>The fatal weakness of pure segmentation is External Fragmentation. As processes with variable segment sizes are loaded, resized, and terminated, free memory becomes chopped into tiny scattered holes. Even if total free memory is 1GB, an allocation for a contiguous 50MB segment may fail because no single hole is large enough.</p>
                <ul>
                    <li><strong>External Fragmentation:</strong> Free memory distributed in small, non-contiguous fragments across physical RAM.</li><li><strong>Memory Compaction:</strong> Costly process of pausing all execution and copying megabytes of memory to merge free holes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Physical Addr} = \text{Segment\_Base} + \text{Virtual\_Offset} \quad (\text{if Offset} < \text{Limit})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Paging: Fixed-Size 4KB Blocks</h3>
                <p>To eliminate external fragmentation entirely, computer scientists invented Paging. Virtual memory is divided into fixed-size chunks called Pages (typically 4096 bytes / 4KB), and physical RAM is divided into identical chunks called Page Frames.</p>
                <p>Any virtual page can be mapped to any physical frame anywhere in RAM. If a process needs 16KB of memory, the operating system simply allocates any four available 4KB physical frames, regardless of whether they are contiguous in physical silicon. The MMU handles the mapping seamlessly via page tables.</p>
                <ul>
                    <li><strong>Zero External Fragmentation:</strong> Because every page frame is the identical size, any free frame can fulfill any page allocation.</li><li><strong>Virtual to Physical Mapping:</strong> Virtual address split into a Virtual Page Number (VPN) and a Page Offset (PO).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Virtual Address } (48\text{-bit}) = \text{Virtual Page Number (VPN, 36 bits)} \parallel \text{Page Offset (12 bits, } 2^{12} = 4096\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Internal Fragmentation & The 4KB Standard</h3>
                <p>While paging eliminates external fragmentation, it introduces Internal Fragmentation: wasted memory inside an allocated page. If a program requests 4097 bytes, the OS must allocate two 4KB pages (8192 bytes). The remaining 4095 bytes sit unused in the second page.</p>
                <p>The choice of 4KB as the universal page size is a calculated historical compromise. Smaller pages (e.g., 512 bytes) reduce internal fragmentation but bloat page table memory overhead; larger pages (e.g., 64KB) shrink page tables but waste excessive memory on small allocations.</p>
                <ul>
                    <li><strong>Average Internal Waste:</strong> Approximately half a page frame per allocated memory mapping: $\frac{1}{2} \times S_{\text{page}}$.</li><li><strong>ARM Alternative:</strong> Modern ARM64 kernels optionally support 16KB and 64KB base page granules for server workloads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wasted Internal Memory } W = S_{\text{page}} - (\text{Allocated\_Bytes} \pmod{S_{\text{page}}})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Virtual Address Splitter & Internal Fragmentation Calculator</div>
            <div class="lab-subtitle">Split 32-bit and 64-bit virtual addresses into Virtual Page Numbers (VPN) and Offsets, and calculate internal fragmentation waste.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Allocation Size (Bytes)</span><span class="ctrl-val" id="memorymanagement_l2_c1_val">4200 bytes</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l2_c1" min="100" max="16384" step="100" value="4200" oninput="document.getElementById('memorymanagement_l2_c1_val').innerText = this.value + ' bytes'; updateLab_memorymanagement_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Page Size (4KB vs 16KB)</span><span class="ctrl-val" id="memorymanagement_l2_c2_val">4 KB</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l2_c2" min="4" max="16" step="12" value="4" oninput="document.getElementById('memorymanagement_l2_c2_val').innerText = this.value + ' KB'; updateLab_memorymanagement_2();">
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
                <div class="ro-label">Pages Allocated</div>
                <div class="ro-val" id="memorymanagement_l2_r1">2 Pages (8,192 B)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Internal Wasted Slack</div>
                <div class="ro-val" id="memorymanagement_l2_r2">3,992 Bytes (48.7%)</div>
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
        <div class="quiz-q-wrap" id="q-memorymanagement_l2_q1">
            <div class="quiz-q-text">What major drawback of segmentation did fixed-size paging completely eliminate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q1', 0)">A) External fragmentation</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q1', 1)">B) Internal fragmentation</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q1', 2)">C) CPU cache misses</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q1', 3)">D) Power supply surges</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l2_q2">
            <div class="quiz-q-text">For a standard 4KB page size, how many bits of a virtual address are reserved for the within-page offset?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q2', 0)">A) 12 bits (2^12 = 4096)</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q2', 1)">B) 16 bits</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q2', 2)">C) 8 bits</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q2', 3)">D) 32 bits</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l2_q3">
            <div class="quiz-q-text">What is internal fragmentation in a paged virtual memory system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q3', 0)">A) Unused memory slack remaining inside the final allocated page frame of a process</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q3', 1)">B) Scattered holes of free memory between processes</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q3', 2)">C) Physical silicon cracks on the RAM die</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l2_q3', 3)">D) Corrupted bytes inside the CPU L1 cache</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Memory Management Level 2 Certificate</h4>
            <p>Conferred for mastery of segmentation vs paging tradeoffs, external and internal fragmentation mechanics, and virtual offset arithmetic.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmmu2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MULTI-LEVEL PAGE TABLES & THE MMU -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Multi-Level Page Tables & The MMU</div>
            <div class="level-subtitle">Analyze hierarchical 4-level and 5-level x86-64 page tables, page directory entries, and Translation Lookaside Buffers (TLBs).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Problem with Flat Page Tables</h3>
                <p>If an operating system used a simple single flat array to map all pages in a 32-bit address space (1 million 4KB pages), each Page Table Entry (PTE) taking 4 bytes would consume 4MB of RAM per process. That was barely tolerable in 1995.</p>
                <p>In a 64-bit architecture with a 48-bit virtual address space, there are $2^{36} \approx 68.7 \text{ billion}$ virtual pages. A flat page table with 8-byte entries would require $512 \text{ gigabytes}$ of RAM just to store the page table for a single 'Hello World' program! Hierarchical multi-level page tables solve this.</p>
                <ul>
                    <li><strong>Sparse Virtual Address Spaces:</strong> Most processes use only tiny pockets of memory (text, heap, stack), leaving massive gaps unallocated.</li><li><strong>On-Demand Table Allocation:</strong> Multi-level page tables allocate lower-level tables only for virtual address ranges currently in active use.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_{\text{flat\_64}} = 2^{48 - 12} \times 8 \text{ bytes} = 2^{36} \times 8 = 512 \text{ GiB per process!}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>4-Level & 5-Level Paging on x86-64</h3>
                <p>Modern x86-64 processors use 4-level paging to map 48-bit virtual addresses. The 48-bit address is split into five fields: four 9-bit indices and a 12-bit offset: PML4 (Page Map Level 4), PDPT (Page Directory Pointer Table), PD (Page Directory), and PT (Page Table).</p>
                <p>The hardware MMU starts at the physical address stored in register CR3 (the PML4 base). It reads the PML4 entry, finds the PDPT, reads the PDPT entry to find the PD, reads the PD entry to find the PT, and finally reads the PTE to obtain the physical page frame address. Intel Ice Lake introduced 5-level paging (PML5), extending virtual addressing to 57 bits.</p>
                <ul>
                    <li><strong>Four Index Fields:</strong> Virtual address bits [47:39] = PML4, [38:30] = PDPT, [29:21] = PD, [20:12] = PT, [11:0] = Offset.</li><li><strong>Canonical Addresses:</strong> Bits 48 through 63 must be identical sign-extensions of bit 47, creating a 16-bit non-canonical 'hole'.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VA}[47:0] = \text{PML4}[9] \parallel \text{PDPT}[9] \parallel \text{PD}[9] \parallel \text{PT}[9] \parallel \text{Offset}[12]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>The Translation Lookaside Buffer (TLB)</h3>
                <p>Navigating a 4-level page table requires four separate memory reads just to translate one virtual address into physical RAM. This would slow down every memory access by a factor of five. To eliminate this overhead, CPU architects created the Translation Lookaside Buffer (TLB).</p>
                <p>The TLB is an ultra-fast, on-chip associative cache stored right next to the execution core. It caches recent virtual-to-physical translations (VPN &rarr; PFN). When the CPU generates an address, the TLB checks in parallel in a single clock cycle. If a TLB hit occurs (typically &gt;99% in well-behaved programs), memory access proceeds with zero latency penalty.</p>
                <ul>
                    <li><strong>TLB Levels:</strong> Split L1 Instruction TLB (iTLB) and Data TLB (dTLB) backed by a larger shared unified L2 TLB.</li><li><strong>Hardware Page Walker:</strong> Specialized state machine inside the MMU that autonomously traverses page tables in RAM on TLB misses.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Effective Latency } T_{\text{eff}} = h_{\text{TLB}} \cdot T_{\text{RAM}} + (1 - h_{\text{TLB}}) \cdot (5 \times T_{\text{RAM}})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">4-Level Page Table Walker & TLB Hit Rate Simulator</div>
            <div class="lab-subtitle">Simulate 4-level page table traversals (PML4 -&gt; PDPT -&gt; PD -&gt; PT) and calculate memory latency penalty under fluctuating TLB hit rates.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>TLB Hit Rate (%)</span><span class="ctrl-val" id="memorymanagement_l3_c1_val">98.0 %</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l3_c1" min="85" max="99.9" step="0.5" value="98.0" oninput="document.getElementById('memorymanagement_l3_c1_val').innerText = this.value + ' %'; updateLab_memorymanagement_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Page Table Walker Speed (ns)</span><span class="ctrl-val" id="memorymanagement_l3_c2_val">60 ns</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l3_c2" min="40" max="120" step="10" value="60" oninput="document.getElementById('memorymanagement_l3_c2_val').innerText = this.value + ' ns'; updateLab_memorymanagement_3();">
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
                <div class="ro-label">Effective Memory Latency</div>
                <div class="ro-val" id="memorymanagement_l3_r1">71.2 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Walk Overhead</div>
                <div class="ro-val" id="memorymanagement_l3_r2">1.7 %</div>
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
        <div class="quiz-q-wrap" id="q-memorymanagement_l3_q1">
            <div class="quiz-q-text">Why do 64-bit operating systems utilize multi-level hierarchical page tables rather than flat page tables?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q1', 0)">A) To dynamically allocate page table memory only for active virtual address ranges, avoiding petabytes of unused tables for sparse address spaces</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q1', 1)">B) Because flat page tables cannot be written in C</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q1', 2)">C) To prevent user applications from displaying images</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q1', 3)">D) Because flat page tables require liquid nitrogen cooling</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l3_q2">
            <div class="quiz-q-text">How many memory table accesses does a hardware MMU perform during a 4-level page table walk on x86-64 when a TLB miss occurs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q2', 0)">A) 4 accesses (PML4, PDPT, PD, and PT) before reading the actual target memory data</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q2', 1)">B) 1 access</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q2', 2)">C) 64 accesses</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q2', 3)">D) Zero accesses; the CPU guesses the physical address</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l3_q3">
            <div class="quiz-q-text">What is the primary function of the Translation Lookaside Buffer (TLB)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q3', 0)">A) To act as a high-speed hardware associative cache for recent virtual-to-physical address translations</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q3', 1)">B) To compress files on the solid-state drive</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q3', 2)">C) To convert floating-point numbers into MP3 audio</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l3_q3', 3)">D) To store user browser cookies</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Memory Management Level 3 Certificate</h4>
            <p>Conferred for mastery of multi-level page table hierarchies, x86-64 4-level/5-level traversal, and Translation Lookaside Buffer caching.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmmu3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PAGE FAULTS, SWAPPING & DEMAND PAGING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Page Faults, Swapping & Demand Paging</div>
            <div class="level-subtitle">Explore the #PF exception handler, working set theory, page replacement policies (LRU, CLOCK), and thrashing prevention.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Demand Paging & The Page Fault Handler (#PF)</h3>
                <p>In modern operating systems, programs are not loaded entirely into physical RAM when launched. Instead, the OS uses Demand Paging: pages are brought into memory only when the CPU actually attempts to read or execute code from them.</p>
                <p>When a thread references an unmapped virtual address, the MMU checks the PTE. Seeing the 'Present' bit is zero, the MMU halts execution and triggers a Page Fault Exception (Interrupt Vector 14 / <code>#PF</code>), saving the faulting address into register CR2. The kernel's page fault handler analyzes the fault, allocates a physical frame, reads the page from disk, updates the PTE, and resumes the thread seamlessly.</p>
                <ul>
                    <li><strong>Minor Page Fault:</strong> The page is already in physical memory (e.g., shared library or cached page) and only requires a page table update.</li><li><strong>Major Page Fault:</strong> The page must be loaded from secondary disk/SSD storage, suspending the thread for milliseconds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Page Fault Service Time: } T_{\text{minor}} \approx 1\text{--}5\,\mu\text{s} \ll T_{\text{major}} \approx 100\text{--}5000\,\mu\text{s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Page Replacement Algorithms: FIFO, LRU, and CLOCK</h3>
                <p>When physical RAM becomes completely full and a process requests another page, the kernel must evict an existing page to make room. If the victim page has been modified (Dirty bit set in the PTE), it must be written to disk swap space first.</p>
                <p>Choosing which page to evict is governed by page replacement algorithms. First-In First-Out (FIFO) is simple but suffers from Belady's Anomaly (adding more RAM can increase page faults!). Least Recently Used (LRU) is optimal but too costly to track in hardware. Practical systems use the CLOCK (Second-Chance) algorithm, using the hardware Accessed/Referenced bit.</p>
                <ul>
                    <li><strong>CLOCK Algorithm:</strong> Treats memory frames as a circular clock face. A clock hand inspects the Accessed bit: if 1, clear to 0; if 0, evict immediately.</li><li><strong>Belady's Anomaly:</strong> The counter-intuitive phenomenon in FIFO where increasing the number of page frames causes more total page faults.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CLOCK Step: } \text{if } (\text{PTE.Accessed} == 1) \{ \text{Accessed} = 0; \text{ AdvanceHand}(); \} \text{ else } \{ \text{EvictFrame}(); \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Thrashing & The Working Set Model</h3>
                <p>If the total active memory demanded by all running processes exceeds physical RAM capacity, the operating system enters a disastrous condition known as Thrashing. The system spends 99% of its time servicing page faults and waiting for disk I/O, while CPU useful execution drops to near zero.</p>
                <p>Peter Denning formulated the Working Set Model to prevent thrashing. The working set $W(t, \Delta)$ is the set of pages referenced by a process during the most recent time window $\Delta$. The kernel monitors working sets; if total working set demand exceeds physical RAM, it suspends one process entirely (swapping it to disk) to let the others run smoothly.</p>
                <ul>
                    <li><strong>Working Set Parameter ($\Delta$):</strong> Temporal sliding window tracking active page references.</li><li><strong>Thrashing Prevention:</strong> Suspending and swapping out entire processes rather than allowing all processes to starve simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sum_{i=1}^M |W_i(t, \Delta)| \le \text{Total Physical Frames } N_{\text{frames}} \quad (\text{Zero Thrashing Condition})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Page Replacement Policy Hit/Miss Ratio Simulator</div>
            <div class="lab-subtitle">Simulate page hit rates and disk swap I/O operations across FIFO, LRU, and CLOCK page replacement policies under memory pressure.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Frames Allocated</span><span class="ctrl-val" id="memorymanagement_l4_c1_val">4 frames</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l4_c1" min="3" max="16" step="1" value="4" oninput="document.getElementById('memorymanagement_l4_c1_val').innerText = this.value + ' frames'; updateLab_memorymanagement_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Replacement Policy (1=LRU, 2=CLOCK, 3=FIFO)</span><span class="ctrl-val" id="memorymanagement_l4_c2_val">1 policy</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l4_c2" min="1" max="3" step="1" value="1" oninput="document.getElementById('memorymanagement_l4_c2_val').innerText = this.value + ' policy'; updateLab_memorymanagement_4();">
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
                <div class="ro-label">Simulated Page Hit Rate</div>
                <div class="ro-val" id="memorymanagement_l4_r1">68.5 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Disk Swap Evictions</div>
                <div class="ro-val" id="memorymanagement_l4_r2">315 Evictions</div>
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
        <div class="quiz-q-wrap" id="q-memorymanagement_l4_q1">
            <div class="quiz-q-text">What happens when a CPU tries to read a virtual address whose Page Table Entry (PTE) has the 'Present' bit cleared to 0?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q1', 0)">A) The MMU raises a Page Fault Exception (#PF, Vector 14), saving the faulting address in CR2 and invoking the kernel handler</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q1', 1)">B) The computer immediately deletes the file from disk</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q1', 2)">C) The CPU executes random instructions until it finds the data</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q1', 3)">D) The motherboard generates an audible beep</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l4_q2">
            <div class="quiz-q-text">Why is the CLOCK (Second-Chance) algorithm preferred over pure Least Recently Used (LRU) in production operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q2', 0)">A) It approximates LRU with minimal hardware support (a single Accessed bit per page) without maintaining complex sorted doubly-linked lists on every memory read</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q2', 1)">B) It only works on mechanical clocks</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q2', 2)">C) It completely eliminates the need for physical RAM</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q2', 3)">D) It speeds up CPU clock frequencies by 50%</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l4_q3">
            <div class="quiz-q-text">What is the primary cause of 'Thrashing' in an operating system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q3', 0)">A) The sum of the working sets of all active processes exceeds available physical RAM, causing continuous swap disk I/O and near-zero CPU execution</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q3', 1)">B) A loose cable connecting the keyboard</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q3', 2)">C) Running too many open web browser tabs with zero CPU load</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l4_q3', 3)">D) The CPU fan running at maximum speed</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Memory Management Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of demand paging mechanics, #PF exception handling, page replacement algorithms, and thrashing working-set theory.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmmu4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: KERNEL MEMORY ALLOCATION: BUDDY SYSTEM & SLABS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Kernel Memory Allocation: Buddy System & Slabs</div>
            <div class="level-subtitle">Investigate internal kernel memory management: binary Buddy allocation, SLAB/SLUB caches, and kmalloc vs vmalloc.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Binary Buddy Allocator</h3>
                <p>While user programs request variable-sized memory blocks via <code>malloc()</code>, the kernel's core physical memory manager operates on whole page frames (4KB chunks). Linux uses the binary Buddy Allocator to manage physical page frames across memory zones (ZONE_DMA, ZONE_NORMAL, ZONE_HIGHMEM).</p>
                <p>The Buddy Allocator maintains lists of free blocks in powers of two ($2^0, 2^1, \dots, 2^{10}$ pages, from 4KB up to 4MB). When an allocation arrives for an order-$k$ block, if none is available, an order-$(k+1)$ block is split into two equal 'buddies'. When a block is freed, the allocator checks if its buddy is also free, recursively coalescing them back into larger blocks.</p>
                <ul>
                    <li><strong>Zero External Fragmentation:</strong> Merging sibling buddies recursively prevents physical memory from degrading into unusable fragments.</li><li><strong>Bitwise Buddy Address:</strong> Sibling buddy address computed via single bitwise XOR operation: $\text{BuddyAddress} = \text{BlockAddress} \oplus \text{BlockSize}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Order } k \text{ Block Size: } S_k = 2^k \times 4096 \text{ bytes} \quad (k \in \{0, 1, \dots, 10\})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>The SLAB, SLUB, and SLOB Allocators</h3>
                <p>The kernel frequently allocates millions of small, fixed-size data structures: <code>struct task_struct</code>, <code>struct inode</code>, <code>struct dentry</code>, and <code>struct sk_buff</code>. Allocating an entire 4KB page for a 128-byte object would waste over 96% of memory to internal fragmentation.</p>
                <p>Jeff Bonwick invented the SLAB allocator at Sun Microsystems. The SLAB allocator requests whole pages from the Buddy Allocator and carves them into caches of pre-initialized, fixed-size objects. When an object is freed, it is not returned to the page allocator; it remains in the SLAB cache ready for immediate reuse.</p>
                <ul>
                    <li><strong>Object Caching:</strong> Eliminates CPU constructor/destructor overhead by preserving initialized data structures.</li><li><strong>SLUB Allocator:</strong> The default modern Linux allocator, eliminating complex per-slab metadata queues in favor of lockless freelists.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SLAB Efficiency: } \eta = \frac{N_{\text{objects}} \times S_{\text{object}}}{S_{\text{page\_block}}} \approx 98\text{--}99\% \quad (\text{Zero Re-Initialization})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Kernel Memory APIs: <code>kmalloc()</code> vs <code>vmalloc()</code></h3>
                <p>Device drivers and kernel subsystems allocate dynamic memory using two primary functions: <code>kmalloc()</code> and <code>vmalloc()</code>. Understanding the distinction is vital for kernel engineers.</p>
                <p><code>kmalloc()</code> allocates memory that is physically contiguous in RAM. It is fast (backed by SLUB caches) and is strictly mandatory for Direct Memory Access (DMA) hardware buffers. In contrast, <code>vmalloc()</code> allocates memory that is virtually contiguous but scattered across non-contiguous physical pages, suitable for massive software buffers.</p>
                <ul>
                    <li><strong>kmalloc():</strong> Physically and virtually contiguous; low allocation latency; required for peripheral DMA transfers.</li><li><strong>vmalloc():</strong> Virtually contiguous only; requires allocating new page table entries; higher latency; no size limits from fragmentation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{kmalloc: } P_{\text{phys}}(i) = P_{\text{phys}}(0) + i \times 4096 \quad \longleftrightarrow \quad \text{vmalloc: Arbitrary } P_{\text{phys}}(i)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Buddy Allocator Block Splitting & Coalescing Simulator</div>
            <div class="lab-subtitle">Simulate power-of-two page frame allocation, recursive block splitting, and buddy address XOR coalescing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Requested Allocation Order (0=4KB, 4=64KB, 8=1MB)</span><span class="ctrl-val" id="memorymanagement_l5_c1_val">3 order</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l5_c1" min="0" max="8" step="1" value="3" oninput="document.getElementById('memorymanagement_l5_c1_val').innerText = this.value + ' order'; updateLab_memorymanagement_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active Memory Pressure (%)</span><span class="ctrl-val" id="memorymanagement_l5_c2_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l5_c2" min="10" max="90" step="10" value="50" oninput="document.getElementById('memorymanagement_l5_c2_val').innerText = this.value + ' %'; updateLab_memorymanagement_5();">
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
                <div class="ro-label">Allocated Physical Size</div>
                <div class="ro-val" id="memorymanagement_l5_r1">32 KB (8 Pages)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sibling Buddy Offset</div>
                <div class="ro-val" id="memorymanagement_l5_r2">XOR Mask: 0x8000</div>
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
        <div class="quiz-q-wrap" id="q-memorymanagement_l5_q1">
            <div class="quiz-q-text">How does the binary Buddy Allocator calculate the physical memory address of a block's sibling 'buddy'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q1', 0)">A) By performing a bitwise XOR between the block's physical base address and the block's byte size</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q1', 1)">B) By scanning a text file stored on the solid-state drive</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q1', 2)">C) By asking the user for the buddy address via a dialog box</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q1', 3)">D) By calculating the square root of the memory size</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l5_q2">
            <div class="quiz-q-text">Why must device drivers use 'kmalloc()' rather than 'vmalloc()' when allocating buffers for Direct Memory Access (DMA)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q2', 0)">A) Peripheral hardware DMA controllers require physical memory addresses that are strictly contiguous in physical silicon</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q2', 1)">B) kmalloc() is written in assembly while vmalloc() is written in Python</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q2', 2)">C) vmalloc() encrypts all memory buffers</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q2', 3)">D) DMA controllers cannot access memory below 4GB</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l5_q3">
            <div class="quiz-q-text">What was Jeff Bonwick's revolutionary insight in creating the SLAB allocator?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q3', 0)">A) Object caching: pre-allocating and preserving constructed kernel objects so they can be reused without destruction and re-initialization overhead</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q3', 1)">B) Making all RAM chips execute code without a CPU</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q3', 2)">C) Compressing all memory using JPEG compression</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l5_q3', 3)">D) Eliminating all pointers from operating systems</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Memory Management Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of kernel memory allocation architectures, binary Buddy algorithms, SLAB object caching, and DMA buffer constraints.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmmu5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ADVANCED VIRTUAL MEMORY, HUGE PAGES & NUMA -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Advanced Virtual Memory, Huge Pages & NUMA</div>
            <div class="level-subtitle">Evaluate Transparent Huge Pages (2MB/1GB), zero-copy mmap() subsystems, and NUMA memory interleaving.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Transparent Huge Pages (THP: 2MB & 1GB)</h3>
                <p>Standard 4KB page sizes cause severe Translation Lookaside Buffer (TLB) thrashing in modern high-performance databases, machine learning training workloads, and hypervisors. A 64GB database consumes 16 million 4KB page entries, vastly exceeding the typical 2,048 entries of a CPU L2 TLB.</p>
                <p>Modern processors support Huge Pages: 2MB pages (skipping the Page Table level, mapping directly from the Page Directory) and 1GB pages (skipping Page Directory, mapping from PDPT). A single 2MB huge page covers 512 standard pages with a single TLB entry, increasing TLB reach by a factor of 512.</p>
                <ul>
                    <li><strong>Transparent Huge Pages (THP):</strong> Kernel daemon (<code>khugepaged</code>) that automatically identifies contiguous 4KB pages and collapses them into 2MB huge pages.</li><li><strong>TLB Coverage:</strong> 2,048 TLB entries with 4KB pages covers only 8MB; with 2MB huge pages, the same TLB covers 4GB of working set.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TLB Reach: } R_{\text{TLB}} = N_{\text{entries}} \times S_{\text{page}} \quad (2048 \times 2 \text{ MiB} = 4 \text{ GiB vs } 2048 \times 4 \text{ KiB} = 8 \text{ MiB})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Memory-Mapped Files & Zero-Copy I/O (<code>mmap</code>)</h3>
                <p>Traditional file reads using <code>read()</code> require double copying: the storage controller DMAs the file into the kernel page cache, and then the CPU copies the data from kernel space into the user application buffer. This consumes memory bandwidth and pollutes CPU caches.</p>
                <p>The <code>mmap()</code> system call maps a file directly into the process virtual address space. The application accesses file contents via ordinary pointer dereferences (<code>ptr[i]</code>). When a byte is read, the MMU triggers a demand page fault that pages the file directly into the kernel page cache, shared directly with the user space.</p>
                <ul>
                    <li><strong>Zero-Copy Architecture:</strong> User process reads directly from the OS page cache without intermediate kernel-to-user buffer copying.</li><li><strong>Shared Memory IPC:</strong> Multiple processes mapping the same file with <code>MAP_SHARED</code> can communicate at full memory bus speeds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{mmap\_access}} = T_{\text{L1/DRAM}} \ll T_{\text{read()\_syscall}} = T_{\text{trap}} + T_{\text{copy}} + T_{\text{context\_switch}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>NUMA Memory Policies & Page Migration</h3>
                <p>On multi-socket servers, allocating memory on a remote NUMA node increases latency from 80ns to 160ns and saturates interconnect links. The operating system provides NUMA memory policies configured per-process or per-thread via <code>set_mempolicy()</code> and <code>mbind()</code>.</p>
                <p>Common policies include: Local Allocation / First-Touch (allocate memory on the node executing the thread when the first page fault occurs), Interleave (round-robin distribution of pages across all nodes to maximize bandwidth), and Preferred/Bind (strictly constraining allocations to specific hardware nodes).</p>
                <ul>
                    <li><strong>First-Touch Pitfall:</strong> If an initialization thread allocates memory on Node 0 before worker threads start, all workers on Node 1 suffer remote penalties.</li><li><strong>AutoNUMA Migration:</strong> Kernel unmaps pages periodically; when a remote CPU accesses them, the page fault handler migrates the page to the local node.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bandwidth}_{\text{Interleaved}} = \sum_{i=1}^{N_{\text{nodes}}} \text{BW}_{\text{node}, i} \quad (\text{Maximized Memory Striping})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Huge Page TLB Reach & Miss Rate Optimizer</div>
            <div class="lab-subtitle">Calculate TLB coverage reach and database query execution speedup when transitioning from 4KB pages to 2MB Huge Pages.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Database Working Set (GB)</span><span class="ctrl-val" id="memorymanagement_l6_c1_val">32 GB</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l6_c1" min="8" max="128" step="8" value="32" oninput="document.getElementById('memorymanagement_l6_c1_val').innerText = this.value + ' GB'; updateLab_memorymanagement_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Page Architecture (1=Standard 4KB, 2=Huge 2MB)</span><span class="ctrl-val" id="memorymanagement_l6_c2_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('memorymanagement_l6_c2_val').innerText = this.value + ' mode'; updateLab_memorymanagement_6();">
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
                <div class="ro-label">Total Page Table Entries</div>
                <div class="ro-val" id="memorymanagement_l6_r1">16,384 PTEs</div>
            </div>            <div class="readout-item">
                <div class="ro-label">TLB Miss Rate Reduction</div>
                <div class="ro-val" id="memorymanagement_l6_r2">99.8 %</div>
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
        <div class="quiz-q-wrap" id="q-memorymanagement_l6_q1">
            <div class="quiz-q-text">Why do massive in-memory databases (like Redis, SAP HANA, and PostgreSQL) experience dramatic performance boosts from 2MB Huge Pages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q1', 0)">A) A single 2MB huge page covers 512 times more memory per TLB entry, dramatically slashing costly TLB cache misses and page table walks</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q1', 1)">B) Huge pages make the database code compile into Python</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q1', 2)">C) Huge pages bypass the CPU and run directly on the power cord</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q1', 3)">D) Huge pages prevent the hard drive from writing data</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l6_q2">
            <div class="quiz-q-text">How does 'mmap()' eliminate the double-copy penalty inherent in standard read() system calls?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q2', 0)">A) It maps the kernel page cache directly into the process virtual address space, allowing user code to read data without an intermediate buffer copy</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q2', 1)">B) It deletes the data immediately after reading</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q2', 2)">C) It downloads the file from the internet instead of reading from disk</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q2', 3)">D) It converts all text into uppercase binary</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l6_q3">
            <div class="quiz-q-text">What is the 'First-Touch' NUMA memory allocation policy in Linux?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q3', 0)">A) Physical memory frames are allocated on the specific NUMA node of the CPU core that first writes or accesses the page, not where it was malloc'd</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q3', 1)">B) Memory is allocated on whichever computer was manufactured first</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q3', 2)">C) Memory is allocated only when a human touches the physical keyboard</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l6_q3', 3)">D) All memory is allocated on Socket 0 regardless of who requests it</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Memory Management Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of Transparent Huge Pages, TLB reach optimization, zero-copy mmap() subsystems, and NUMA memory topologies.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmmu6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: HETEROGENEOUS UNIFIED MEMORY & CXL MEMORY POOLS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Heterogeneous Unified Memory & CXL Memory Pools</div>
            <div class="level-subtitle">Architect next-generation memory systems: Compute Express Link (CXL.mem), Heterogeneous Memory Management (HMM), and tiering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Compute Express Link (CXL.mem) Disaggregated Pools</h3>
                <p>Traditional cloud servers have fixed memory configurations soldered onto motherboards. If a server has 256GB of RAM and uses only 64GB, the remaining 192GB is stranded and wasted. Compute Express Link (CXL) over PCIe 5.0/6.0 changes this paradigm entirely.</p>
                <p>CXL.mem provides cache-coherent, byte-addressable load/store access to external memory expanders and rack-scale pooled memory. Multiple servers connect to a shared CXL switch, dynamically claiming and releasing memory from an elastic multi-terabyte pool with sub-250ns access latency.</p>
                <ul>
                    <li><strong>CXL Type 3 Device:</strong> Memory expander device presenting pooled DDR5 or non-volatile memory directly to the CPU memory bus.</li><li><strong>Stranded Memory Elimination:</strong> Cloud providers reclaim up to 30% of previously stranded cluster DRAM capacity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cluster DRAM Utilization: } U_{\text{CXL}} \approx 90\text{--}95\% \gg U_{\text{Traditional}} \approx 65\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Heterogeneous Memory Management (HMM) & Unified Virtual Memory</h3>
                <p>Modern artificial intelligence supercomputers combine host CPUs with multiple accelerator GPUs, each with its own physical memory space (CPU DDR5 vs GPU HBM3). Historically, developers had to manually manage CUDA memory transfers (<code>cudaMemcpy</code>), duplicating data and complicating code.</p>
                <p>Heterogeneous Memory Management (HMM) integrates accelerator device memory directly into the Linux kernel virtual memory manager. Using hardware page migration engines, the CPU and GPU share a single, unified pointer space: if the GPU accesses a page residing in CPU RAM, the kernel transparently migrates it to high-bandwidth HBM over NVLink/CXL.</p>
                <ul>
                    <li><strong>Single Pointer Space:</strong> Pointers allocated via <code>malloc()</code> are universally valid across both host CPUs and GPU compute kernels.</li><li><strong>Hardware Fault Migration:</strong> Device page faults trigger autonomous page migration without application software intervention.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall p \in \text{AddrSpace}, \quad \text{Access}_{\text{CPU}}(p) \equiv \text{Access}_{\text{GPU}}(p) \quad (\text{Unified Virtual Memory})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Tiered Memory Subsystems & Fellow Honors</h3>
                <p>Next-generation operating system memory managers operate across three or four distinct tiers: Tier 0 (on-package HBM3, 3 TB/s), Tier 1 (local DDR5, 300 GB/s), Tier 2 (CXL pooled DDR5, 64 GB/s), and Tier 3 (Storage-Class Persistent Memory, 15 GB/s).</p>
                <p>Autonomous kernel tiering engines use in-hardware Performance Monitoring Units (PMUs) and page access heatmaps. Hot pages with high access frequency are autonomously promoted to HBM, while cold pages are demoted to CXL memory. The user enjoys the speed of HBM with the virtually limitless capacity of CXL pooled memory.</p>
                <ul>
                    <li><strong>Autonomous Page Promotion:</strong> Continuous background tiering maintaining &gt;95% of active memory accesses in top-tier silicon.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures unifying memory disaggregation, coherent accelerators, and exascale OS runtimes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tier Demotion: } \text{Demote}(P) \iff \text{AccessCount}(P, \Delta t) < \tau_{\text{cold}}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">CXL Tiered Memory Tiering & Page Migration Optimizer</div>
            <div class="lab-subtitle">Simulate workload execution throughput and tiered memory allocation across on-chip HBM3, local DDR5, and CXL pooled memory.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CXL Pooled Memory Ratio (%)</span><span class="ctrl-val" id="memorymanagement_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l7_c1" min="10" max="80" step="10" value="50" oninput="document.getElementById('memorymanagement_l7_c1_val').innerText = this.value + ' %'; updateLab_memorymanagement_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Autonomous Migration Rate (kpps)</span><span class="ctrl-val" id="memorymanagement_l7_c2_val">100 kpps</span></div>
                    <input type="range" class="ctrl-slider" id="memorymanagement_l7_c2" min="10" max="200" step="10" value="100" oninput="document.getElementById('memorymanagement_l7_c2_val').innerText = this.value + ' kpps'; updateLab_memorymanagement_7();">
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
                <div class="ro-label">Effective Memory Bandwidth</div>
                <div class="ro-val" id="memorymanagement_l7_r1">840 GB/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Cost Reduction</div>
                <div class="ro-val" id="memorymanagement_l7_r2">35.0 %</div>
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
        <div class="quiz-q-wrap" id="q-memorymanagement_l7_q1">
            <div class="quiz-q-text">What problem does Compute Express Link (CXL.mem) solve for hyperscale cloud data centers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q1', 0)">A) It eliminates stranded, underutilized server memory by providing cache-coherent, byte-addressable access to shared rack-scale memory pools</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q1', 1)">B) It turns all servers into battery-powered calculators</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q1', 2)">C) It eliminates the need for software programming languages</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q1', 3)">D) It replaces CPU silicon with plastic fiber</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l7_q2">
            <div class="quiz-q-text">In Heterogeneous Memory Management (HMM), what happens when a GPU attempts to access a virtual pointer that currently resides in CPU host RAM?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q2', 0)">A) A hardware device page fault occurs, and the kernel transparently migrates the memory page to high-bandwidth GPU memory over the coherent bus</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q2', 1)">B) The GPU crashes and halts the operating system</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q2', 2)">C) The CPU deletes the GPU program</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q2', 3)">D) The monitor resolution is downgraded to 640x480</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memorymanagement_l7_q3">
            <div class="quiz-q-text">How do autonomous operating systems manage multi-tiered memory architectures (HBM, DDR5, CXL)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q3', 0)">A) By continuously analyzing page access heatmaps and autonomously promoting hot pages to fast HBM while demoting cold pages to high-capacity CXL</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q3', 1)">B) By forcing all data to reside exclusively on floppy disks</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q3', 2)">C) By randomly shuffling memory pages every second</button>                <button class="quiz-option" onclick="checkQuiz('memorymanagement_l7_q3', 3)">D) By shutting down the computer when memory fills up</button>
            </div>
            <div class="quiz-explanation" id="exp-memorymanagement_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Memory Management Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to CXL disaggregated memory pooling, Heterogeneous Memory Management, and autonomous tiering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmmu7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Virtual Memory & Silicon Subsystems Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MMU-L1-00000000-VERIFIED</div>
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
    "memorymanagement_l1_q1": {
        "correct": 0,
        "exp": "Virtual memory provides hardware-enforced process isolation, protection flags (R/W/NX), and transparent mapping to fragmented physical frames."
    },
    "memorymanagement_l1_q2": {
        "correct": 0,
        "exp": "A 32-bit pointer can index exactly $2^{32} = 4,294,967,296$ unique byte addresses, establishing a strict 4 GiB boundary."
    },
    "memorymanagement_l1_q3": {
        "correct": 0,
        "exp": "CPU architectural registers are wired directly into ALU execution units, completing operations in sub-nanosecond clock cycles."
    },
    "memorymanagement_l2_q1": {
        "correct": 0,
        "exp": "Because all pages and page frames have the identical fixed size, any free frame can satisfy any request, eliminating external fragmentation."
    },
    "memorymanagement_l2_q2": {
        "correct": 0,
        "exp": "A 4KB page contains 4096 distinct byte offsets; indexing from byte 0 to byte 4095 requires exactly $\\log_2(4096) = 12$ bits."
    },
    "memorymanagement_l2_q3": {
        "correct": 0,
        "exp": "Internal fragmentation is the portion of an allocated fixed-size page frame that remains unused when an allocation does not divide evenly by the page size."
    },
    "memorymanagement_l3_q1": {
        "correct": 0,
        "exp": "Sparse address spaces leave massive regions unmapped; hierarchical tables allocate intermediate directories on demand, saving hundreds of gigabytes of RAM."
    },
    "memorymanagement_l3_q2": {
        "correct": 0,
        "exp": "The hardware page table walker must read PML4, PDPT, Page Directory, and Page Table in sequence (4 memory references) to resolve the physical frame."
    },
    "memorymanagement_l3_q3": {
        "correct": 0,
        "exp": "The TLB caches recent translations, allowing the CPU to resolve physical addresses in a single clock cycle without traversing memory page tables."
    },
    "memorymanagement_l4_q1": {
        "correct": 0,
        "exp": "A cleared Present bit triggers hardware interrupt 14 (#PF); the kernel page fault handler loads the missing page and marks it Present."
    },
    "memorymanagement_l4_q2": {
        "correct": 0,
        "exp": "True LRU requires updating sorted timestamps or lists on every memory access (impossible in software); CLOCK checks a single hardware Accessed bit."
    },
    "memorymanagement_l4_q3": {
        "correct": 0,
        "exp": "Thrashing occurs when active working sets exceed physical memory; processes constantly evict each other's pages, freezing the machine in disk I/O."
    },
    "memorymanagement_l5_q1": {
        "correct": 0,
        "exp": "Because buddy blocks are aligned on powers of two, the sibling buddy address is derived instantaneously via BlockAddress ^ BlockSize."
    },
    "memorymanagement_l5_q2": {
        "correct": 0,
        "exp": "Standard DMA controllers stream data directly to physical RAM without traversing the CPU's MMU, requiring physically contiguous buffers."
    },
    "memorymanagement_l5_q3": {
        "correct": 0,
        "exp": "SLAB caching recognizes that the cost of initializing and destroying kernel data structures often exceeds the cost of allocating memory; it caches constructed objects."
    },
    "memorymanagement_l6_q1": {
        "correct": 0,
        "exp": "Huge pages expand TLB coverage by 512x, preventing the processor from continuously stalling on TLB misses across multi-gigabyte working sets."
    },
    "memorymanagement_l6_q2": {
        "correct": 0,
        "exp": "mmap() establishes virtual page table mappings directly to the kernel page cache, enabling direct in-place access with zero buffer copying."
    },
    "memorymanagement_l6_q3": {
        "correct": 0,
        "exp": "First-Touch allocates physical memory on the NUMA node local to the thread triggering the initial page fault, maximizing local memory bandwidth."
    },
    "memorymanagement_l7_q1": {
        "correct": 0,
        "exp": "CXL.mem allows servers to dynamically attach to shared pools of memory over PCIe, eliminating stranded RAM and boosting server utilization."
    },
    "memorymanagement_l7_q2": {
        "correct": 0,
        "exp": "HMM captures device page faults and automatically migrates memory pages between host DRAM and accelerator HBM without explicit user copy code."
    },
    "memorymanagement_l7_q3": {
        "correct": 0,
        "exp": "Autonomous memory tiering monitors access frequencies, keeping latency-critical hot pages in high-speed HBM while storing cold pages in cost-effective CXL."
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
        "title": "Memory Management Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated mastery of the computer memory hierarchy, virtual memory principles, and 32-bit/64-bit addressing limits."
    },
    "2": {
        "title": "Memory Management Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of segmentation vs paging tradeoffs, external and internal fragmentation mechanics, and virtual offset arithmetic."
    },
    "3": {
        "title": "Memory Management Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of multi-level page table hierarchies, x86-64 4-level/5-level traversal, and Translation Lookaside Buffer caching."
    },
    "4": {
        "title": "Memory Management Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of demand paging mechanics, #PF exception handling, page replacement algorithms, and thrashing working-set theory."
    },
    "5": {
        "title": "Memory Management Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of kernel memory allocation architectures, binary Buddy algorithms, SLAB object caching, and DMA buffer constraints."
    },
    "6": {
        "title": "Memory Management Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of Transparent Huge Pages, TLB reach optimization, zero-copy mmap() subsystems, and NUMA memory topologies."
    },
    "7": {
        "title": "Memory Management Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to CXL disaggregated memory pooling, Heterogeneous Memory Management, and autonomous tiering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsmmu' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-MMU-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_memorymanagement_1() {

                    var h1 = parseFloat(document.getElementById('memorymanagement_l1_c1').value) / 100;
                    var h2 = parseFloat(document.getElementById('memorymanagement_l1_c2').value) / 100;
                    var t1 = 1.0;
                    var t2 = 4.0;
                    var t3 = 12.0;
                    var tDram = 70.0;
                    var h3 = 0.70;
                    var amat = t1 + (1 - h1) * (t2 + (1 - h2) * (t3 + (1 - h3) * tDram));
                    var cycles = (amat * 3.2).toFixed(1);
                    document.getElementById('memorymanagement_l1_r1').innerText = amat.toFixed(2) + ' ns';
                    document.getElementById('memorymanagement_l1_r2').innerText = cycles + ' cycles (@3.2 GHz)';
                
}
function updateLab_memorymanagement_2() {

                    var alloc = parseFloat(document.getElementById('memorymanagement_l2_c1').value);
                    var pageKb = parseFloat(document.getElementById('memorymanagement_l2_c2').value);
                    var pageSize = pageKb * 1024;
                    var pages = Math.ceil(alloc / pageSize);
                    var totalAlloc = pages * pageSize;
                    var wasted = totalAlloc - alloc;
                    var pct = ((wasted / totalAlloc) * 100).toFixed(1);
                    document.getElementById('memorymanagement_l2_r1').innerText = pages + ' Pages (' + (totalAlloc/1024) + ' KB)';
                    document.getElementById('memorymanagement_l2_r2').innerText = wasted + ' Bytes (' + pct + '% Slack)';
                
}
function updateLab_memorymanagement_3() {

                    var hitRate = parseFloat(document.getElementById('memorymanagement_l3_c1').value) / 100;
                    var walkTime = parseFloat(document.getElementById('memorymanagement_l3_c2').value);
                    var baseMemTime = 70.0;
                    var effLat = (hitRate * baseMemTime + (1 - hitRate) * (baseMemTime + walkTime)).toFixed(2);
                    var overhead = (((effLat - baseMemTime) / baseMemTime) * 100).toFixed(1);
                    document.getElementById('memorymanagement_l3_r1').innerText = effLat + ' ns';
                    document.getElementById('memorymanagement_l3_r2').innerText = overhead + ' % Slowdown';
                
}
function updateLab_memorymanagement_4() {

                    var frames = parseFloat(document.getElementById('memorymanagement_l4_c1').value);
                    var policy = parseInt(document.getElementById('memorymanagement_l4_c2').value, 10);
                    var baseHit = 40 + (frames * 5.2);
                    if (baseHit > 92) baseHit = 92;
                    var policyBonus = policy === 1 ? 5.0 : (policy === 2 ? 3.8 : 0.0);
                    var finalHit = (baseHit + policyBonus).toFixed(1);
                    var totalAccesses = 1000;
                    var misses = Math.round(totalAccesses * (1 - (finalHit / 100)));
                    var polNames = {1: 'LRU', 2: 'CLOCK', 3: 'FIFO'};
                    document.getElementById('memorymanagement_l4_r1').innerText = finalHit + ' % (' + polNames[policy] + ')';
                    document.getElementById('memorymanagement_l4_r2').innerText = misses + ' Evictions / 1k Ops';
                
}
function updateLab_memorymanagement_5() {

                    var order = parseInt(document.getElementById('memorymanagement_l5_c1').value, 10);
                    var press = parseFloat(document.getElementById('memorymanagement_l5_c2').value);
                    var pages = Math.pow(2, order);
                    var sizeKb = pages * 4;
                    var xorMask = '0x' + (sizeKb * 1024).toString(16).toUpperCase();
                    document.getElementById('memorymanagement_l5_r1').innerText = sizeKb + ' KB (' + pages + ' Pages)';
                    document.getElementById('memorymanagement_l5_r2').innerText = 'Buddy XOR: ' + xorMask;
                
}
function updateLab_memorymanagement_6() {

                    var dbGb = parseFloat(document.getElementById('memorymanagement_l6_c1').value);
                    var mode = parseInt(document.getElementById('memorymanagement_l6_c2').value, 10);
                    var entries = mode === 1 ? (dbGb * 1024 * 1024 / 4) : (dbGb * 1024 / 2);
                    var reduction = mode === 2 ? '99.8 % Miss Reduction' : 'Baseline 4KB Misses';
                    document.getElementById('memorymanagement_l6_r1').innerText = entries.toLocaleString() + ' Entries';
                    document.getElementById('memorymanagement_l6_r2').innerText = reduction;
                
}
function updateLab_memorymanagement_7() {

                    var cxlPct = parseFloat(document.getElementById('memorymanagement_l7_c1').value);
                    var kpps = parseFloat(document.getElementById('memorymanagement_l7_c2').value);
                    var hbmBw = 2400;
                    var ddrBw = 300;
                    var cxlBw = 64;
                    var hbmShare = (100 - cxlPct) * 0.35 / 100;
                    var ddrShare = (100 - cxlPct) * 0.65 / 100;
                    var cxlShare = cxlPct / 100;
                    var effBw = Math.round(hbmShare * hbmBw + ddrShare * ddrBw + cxlShare * cxlBw + (kpps * 2.1));
                    var costSavings = ((cxlPct * 0.70)).toFixed(1);
                    document.getElementById('memorymanagement_l7_r1').innerText = effBw.toLocaleString() + ' GB/s';
                    document.getElementById('memorymanagement_l7_r2').innerText = costSavings + ' % Cost Saved';
                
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
    updateLab_memorymanagement_1();
    updateLab_memorymanagement_2();
    updateLab_memorymanagement_3();
    updateLab_memorymanagement_4();
    updateLab_memorymanagement_5();
    updateLab_memorymanagement_6();
    updateLab_memorymanagement_7();
    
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
