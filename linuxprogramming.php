<?php
// CFS Linux Programming
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Linux Programming | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Linux Programming: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The deep engineering of Linux systems programming: POSIX APIs, file descriptors, fork/exec process trees, Virtual File System (VFS), memory-mapped I/O (mmap), asynchronous multiplexing (epoll), pthreads, inter-process communication (IPC), and eBPF kernel instrumentation.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/linuxprogramming.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Linux Programming | CFS Masterclasses">
    <meta property="og:description" content="The deep engineering of Linux systems programming: POSIX APIs, file descriptors, fork/exec process trees, Virtual File System (VFS), memory-mapped I/O (mmap), asynchronous multiplexing (epoll), pthreads, inter-process communication (IPC), and eBPF kernel instrumentation.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/linuxprogramming.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php" style="color: #76b900; font-weight: 700;">Linux <span class="univ-badge">Active</span></a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Bash & File Descriptors to POSIX System Calls, VFS, Signals, Epoll & eBPF Kernel Tracing
    </div>
    <h1>Linux Programming</h1>
    <p>The deep engineering of Linux systems programming: POSIX APIs, file descriptors, fork/exec process trees, Virtual File System (VFS), memory-mapped I/O (mmap), asynchronous multiplexing (epoll), pthreads, inter-process communication (IPC), and eBPF kernel instrumentation.</p>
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

<!-- LEVEL 1: TALKING TO THE LINUX PENGUIN -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Talking to the Linux Penguin</div>
            <div class="level-subtitle">Discover the magic command-line shell, folders, files, and how tiny commands connect like LEGO bricks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Linux Shell and Command Line</h3>
                <p>When you use a computer, you usually click colorful icons with a mouse. But inside supercomputers, spaceships, and fab robots, engineers type text into a black box called the 'terminal' or 'shell'!</p>
                <p>In Linux, typing a command like <code>ls</code> lists your files, <code>pwd</code> prints where you are, and <code>cd</code> travels into new folders. It feels like casting magic spells directly to the computer's CPU!</p>
                <ul>
                    <li><strong>Command-Line Interface (CLI):</strong> A text-based program for giving direct orders to the operating system.</li><li><strong>Tux the Penguin:</strong> The friendly, world-famous mascot of the Linux operating system.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\boxed{\textbf{Keyboard (stdin)}} \;\xrightarrow{\quad\text{Bash Shell}\quad}\; \boxed{\textbf{Linux Kernel}} \;\xrightarrow{\quad\text{Displays}\quad}\; \boxed{\textbf{Screen (stdout)}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Three Standard Streams: 0, 1, 2</h3>
                <p>Every program running in Linux gets three invisible conveyor belts: Stream 0 is Standard Input (<code>stdin</code>—your keyboard), Stream 1 is Standard Output (<code>stdout</code>—the screen), and Stream 2 is Standard Error (<code>stderr</code>—for warning messages).</p>
                <p>You can redirect these streams using symbols! For example, <code>ls &gt; myfiles.txt</code> sends the list of files straight into a text file instead of printing on the screen.</p>
                <ul>
                    <li><strong>stdin (FD 0):</strong> The stream where a program reads its inputs.</li><li><strong>stdout (FD 1):</strong> The default stream where normal program output is displayed.</li><li><strong>stderr (FD 2):</strong> The stream dedicated to reporting warnings and errors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{aligned} \boxed{\mathbf{FD\;0}\text{ : stdin}} &\;\longrightarrow\; \text{Keyboard Input (What you type)} \\ \boxed{\mathbf{FD\;1}\text{ : stdout}} &\;\longrightarrow\; \text{Screen Output (Normal program answers)} \\ \boxed{\mathbf{FD\;2}\text{ : stderr}} &\;\longrightarrow\; \text{Alert Messages (Errors and warnings)} \end{aligned}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Piping Commands Together</h3>
                <p>The greatest philosophy of Linux is: 'Make each program do one thing well, and connect them together.' The pipe symbol <code>|</code> takes the output of one command and pours it directly into another command!</p>
                <p>For example, <code>cat names.txt | sort | uniq</code> reads a list of names, alphabetizes them, and removes all duplicates in a fraction of a millisecond.</p>
                <ul>
                    <li><strong>Pipe (<code>|</code>):</strong> Connects the stdout of the left program to the stdin of the right program.</li><li><strong>Unix Philosophy:</strong> Modular, composable tools that work together seamlessly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\boxed{\textbf{cat names.txt}} \;\xrightarrow{\quad\text{Pipe } |\quad}\; \boxed{\textbf{sort}} \;\xrightarrow{\quad\text{Pipe } |\quad}\; \boxed{\textbf{uniq}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Pipeline Throughput & Buffer Simulator</div>
            <div class="lab-subtitle">Simulate data streaming through a multi-stage Unix pipeline and monitor buffer occupancy across piped commands.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Incoming Data Stream Rate (KB/s)</span><span class="ctrl-val" id="lnx_pipe_data_l1_val">600</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_pipe_data_l1" min="100" max="2000" step="100" value="600" oninput="document.getElementById('lnx_pipe_data_l1_val').innerText = this.value + ''; updateLab_linuxprogramming_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Consumer Process Throughput (KB/s)</span><span class="ctrl-val" id="lnx_proc_cap_l1_val">800</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_proc_cap_l1" min="200" max="2500" step="100" value="800" oninput="document.getElementById('lnx_proc_cap_l1_val').innerText = this.value + ''; updateLab_linuxprogramming_1();">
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
                <div class="ro-label">Pipeline Flow State</div>
                <div class="ro-val" id="lnx_pipe_status_l1">Free-Flowing (No Backpressure)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Kernel Pipe Buffer Occupancy</div>
                <div class="ro-val" id="lnx_pipe_buf_l1">12 KB / 64 KB</div>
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
        <div class="quiz-q-wrap" id="q-linuxprogramming_l1_q1">
            <div class="quiz-q-text">What is the numeric file descriptor assigned to Standard Output (stdout) in Linux?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q1', 0)">A) 1</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q1', 1)">B) 0</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q1', 2)">C) 2</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q1', 3)">D) 99</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l1_q2">
            <div class="quiz-q-text">What does the pipe operator <code>|</code> do when used between two command-line programs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q2', 0)">A) It directs the stdout of the first program directly into the stdin of the second program</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q2', 1)">B) It deletes both programs from the hard drive</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q2', 2)">C) It restarts the computer</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q2', 3)">D) It displays the two programs side-by-side on the monitor</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l1_q3">
            <div class="quiz-q-text">Which command in Linux prints the current working directory path?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q3', 0)">A) pwd (Print Working Directory)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q3', 1)">B) whoami</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q3', 2)">C) mkdir</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l1_q3', 3)">D) rm -rf</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Linux Shell Apprentice</h4>
            <p>Demonstrates foundational comprehension of Linux CLI navigation, standard streams (0, 1, 2), and pipeline composition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslnx1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: EVERYTHING IS A FILE & FILE PERMISSIONS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Everything is a File & File Permissions</div>
            <div class="level-subtitle">Explore the Linux filesystem hierarchy, inode metadata, hard vs symbolic links, and rwx octal permissions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The 'Everything is a File' Philosophy</h3>
                <p>In Linux, files aren't just text documents and pictures. Your keyboard is a file (<code>/dev/input</code>), your hard drive is a file (<code>/dev/sda</code>), running processes are folders of files (<code>/proc</code>), and even network sockets are treated as files!</p>
                <p>This profound design means a programmer can use the exact same functions (<code>open</code>, <code>read</code>, <code>write</code>, <code>close</code>) whether reading a text file on a disk or reading packets from a high-speed fiber optic card.</p>
                <ul>
                    <li><strong>Device Nodes (<code>/dev</code>):</strong> Character and block special files representing hardware peripherals.</li><li><strong>Procfs (<code>/proc</code>):</strong> Virtual filesystem exposing real-time kernel data structures and process state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{API Uniformity: } \text{read}(fd, \text{buf}, n) \quad \forall \; fd \in \{\text{Disk}, \text{Socket}, \text{Terminal}, \text{GPU}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Inodes, Directories, and Links</h3>
                <p>A file's name isn't stored in the file itself! A directory is just a table linking file names to unique numbers called 'inodes' (index nodes). The inode contains file size, owner, timestamps, and pointers to data blocks on disk.</p>
                <p>A hard link creates a second name pointing to the exact same inode. A symbolic (soft) link is a special mini-file containing a text path pointing to another file.</p>
                <ul>
                    <li><strong>Inode:</strong> Data structure storing file metadata and data block pointers (excluding filename).</li><li><strong>Hard Link:</strong> Additional directory entry sharing the identical inode number.</li><li><strong>Symlink:</strong> Pointer file referencing another file path.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Directory Entry: } \langle \text{'filename'}, \text{inode\_number} \rangle, \quad \text{Link Count } n_{\text{links}} \ge 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Octal Permissions (chmod 755)</h3>
                <p>Security in Linux is enforced by permission bits: Read ($r=4$), Write ($w=2$), and Execute ($x=1$). These apply to three categories: Owner (User), Group, and Others.</p>
                <p>Adding the numbers gives octal notation! For example, <code>chmod 755 script.sh</code> means Owner gets $4+2+1 = 7$ (rwx), Group gets $4+0+1 = 5$ (r-x), and Others get $4+0+1 = 5$ (r-x).</p>
                <ul>
                    <li><strong>Octal Bitmask:</strong> $4$ (Read) + $2$ (Write) + $1$ (Execute).</li><li><strong>UMASK:</strong> Default permission filter subtracted when new files or folders are created.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mode } = (u_r u_w u_x)_2 \times 8^2 + (g_r g_w g_x)_2 \times 8^1 + (o_r o_w o_x)_2 \times 8^0$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Octal Permission & Inode Link Simulator</div>
            <div class="lab-subtitle">Toggle User, Group, and Other permission bits to compute octal representation and inspect inode link count updates.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Owner Permission (0=None, 4=R, 6=RW, 7=RWX)</span><span class="ctrl-val" id="lnx_owner_perm_l2_val">7</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_owner_perm_l2" min="4" max="7" step="1" value="7" oninput="document.getElementById('lnx_owner_perm_l2_val').innerText = this.value + ''; updateLab_linuxprogramming_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Group/Other Permission (4=R, 5=RX, 7=RWX)</span><span class="ctrl-val" id="lnx_other_perm_l2_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_other_perm_l2" min="0" max="7" step="1" value="5" oninput="document.getElementById('lnx_other_perm_l2_val').innerText = this.value + ''; updateLab_linuxprogramming_2();">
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
                <div class="ro-label">Resulting Octal Mode</div>
                <div class="ro-val" id="lnx_octal_mode_l2">chmod 755</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Symbolic Representation</div>
                <div class="ro-val" id="lnx_perm_string_l2">-rwxr-xr-x</div>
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
        <div class="quiz-q-wrap" id="q-linuxprogramming_l2_q1">
            <div class="quiz-q-text">Where is a file's name stored in the Linux filesystem architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q1', 0)">A) Inside the parent directory's data entries, which map filenames to inode numbers</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q1', 1)">B) Inside the file's inode data structure</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q1', 2)">C) In the computer's motherboard BIOS chip</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q1', 3)">D) Inside the file's data blocks</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l2_q2">
            <div class="quiz-q-text">What permissions does the octal command <code>chmod 644 document.txt</code> grant?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q2', 0)">A) Owner: Read/Write (6), Group: Read-only (4), Others: Read-only (4)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q2', 1)">B) Owner: Read/Write/Execute (7), Group: None, Others: None</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q2', 2)">C) Everyone has full administrative control</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q2', 3)">D) The file is encrypted and locked permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l2_q3">
            <div class="quiz-q-text">What happens to the underlying data when you delete a file that has multiple hard links?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q3', 0)">A) The inode's link count decrements by 1; the data blocks remain intact until link count reaches 0</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q3', 1)">B) The data blocks are immediately erased regardless of other links</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q3', 2)">C) The hard drive partitions are reformatted</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l2_q3', 3)">D) The remaining hard links become broken symlinks</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: VFS & Permissions Administrator</h4>
            <p>Certifies proficiency in Linux filesystem hierarchy, inode relationships, hard/soft links, and octal security bitmasks.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslnx2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: PROCESSES, SIGNALS, AND DAEMONS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Processes, Signals, and Daemons</div>
            <div class="level-subtitle">Master Process Identifiers (PIDs), the init/systemd process tree, asynchronous POSIX signals, and background daemons.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Process Tree and PID 1</h3>
                <p>Every program running in Linux is a 'process' with a unique numerical Process ID (PID). When the Linux kernel boots up, it starts exactly one user-space process: PID 1 (typically <code>systemd</code> or <code>init</code>).</p>
                <p>PID 1 is the great ancestor of every other process on the system. Every time a new process launches, it is created as a child of an existing parent process (PPID), forming a gigantic hierarchical family tree.</p>
                <ul>
                    <li><strong>PID 1 (<code>systemd</code>):</strong> The root init daemon responsible for adopting orphan processes and bringing up services.</li><li><strong>Process Lifecycle:</strong> Task States include Running (R), Sleeping (S/D), Stopped (T), and Zombie (Z).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Process Hierarchy: } \text{PID } 1 \longrightarrow \{\text{PPID}_j \to \text{PID}_k\}_{j,k}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Asynchronous POSIX Signals</h3>
                <p>Signals are software interrupts sent to a process to notify it of an event. When you press Ctrl+C in a terminal, the kernel sends <code>SIGINT</code> (Signal 2). When a memory fault happens, it sends <code>SIGSEGV</code> (Signal 11).</p>
                <p>Processes can register custom signal handler functions using <code>sigaction()</code>. However, two signals can NEVER be caught, blocked, or ignored: <code>SIGKILL</code> (Signal 9) and <code>SIGSTOP</code> (Signal 19).</p>
                <ul>
                    <li><strong>SIGTERM (15):</strong> Polite request asking a process to clean up resources and terminate gracefully.</li><li><strong>SIGKILL (9):</strong> Instant, uncatchable termination executed directly by the kernel.</li><li><strong>SIGSEGV (11):</strong> Segmentation fault triggered by invalid memory access.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{sigaction}(\text{signum}, \&\text{act}, \&\text{oldact}) \implies \text{Interrupt User Execution}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Zombie and Orphan Processes</h3>
                <p>When a child process finishes execution, it exits and leaves an entry in the process table so its parent can read its exit code using <code>wait()</code> or <code>waitpid()</code>. While waiting for the parent, it is called a 'Zombie' process.</p>
                <p>If a parent process dies before its child, the child becomes an 'Orphan'. PID 1 immediately adopts the orphan and reaps its exit status when it finishes, preventing system memory leaks.</p>
                <ul>
                    <li><strong>Zombie (Z state):</strong> A terminated process whose parent has not yet called <code>wait()</code> to collect its exit status.</li><li><strong>Orphan Reaping:</strong> PID 1 adopting child processes and harvesting their return codes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Zombie Accumulation: } N_{\text{zombie}} > 0 \iff \text{Parent fails to invoke } \text{waitpid}()$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Process Signal & Zombie State Simulator</div>
            <div class="lab-subtitle">Simulate sending SIGINT, SIGTERM, and SIGKILL to a child process and monitor whether it enters Zombie state or is cleanly reaped.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dispatched POSIX Signal</span><span class="ctrl-val" id="lnx_sig_choice_l3_val">15</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_sig_choice_l3" min="2" max="15" step="1" value="15" oninput="document.getElementById('lnx_sig_choice_l3_val').innerText = this.value + ''; updateLab_linuxprogramming_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parent Process Wait Call (0=No wait, 1=waitpid)</span><span class="ctrl-val" id="lnx_reap_status_l3_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_reap_status_l3" min="0" max="1" step="1" value="1" oninput="document.getElementById('lnx_reap_status_l3_val').innerText = this.value + ''; updateLab_linuxprogramming_3();">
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
                <div class="ro-label">Child Process State</div>
                <div class="ro-val" id="lnx_proc_outcome_l3">Cleanly Terminated & Reaped</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Zombie Count in PID Table</div>
                <div class="ro-val" id="lnx_zombie_count_l3">0 Zombies</div>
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
        <div class="quiz-q-wrap" id="q-linuxprogramming_l3_q1">
            <div class="quiz-q-text">Which two POSIX signals can never be caught, blocked, or handled by user code?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q1', 0)">A) SIGKILL (9) and SIGSTOP (19)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q1', 1)">B) SIGINT (2) and SIGTERM (15)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q1', 2)">C) SIGUSR1 (10) and SIGUSR2 (12)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q1', 3)">D) SIGHUP (1) and SIGALRM (14)</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l3_q2">
            <div class="quiz-q-text">What causes a process to become a Zombie in the Linux process table?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q2', 0)">A) The child has terminated execution, but its parent has not yet called <code>wait()</code> or <code>waitpid()</code> to read its exit code</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q2', 1)">B) The process was infected with malicious malware</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q2', 2)">C) The computer ran out of physical RAM</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q2', 3)">D) The process has been running for more than 24 hours</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l3_q3">
            <div class="quiz-q-text">What happens when a parent process dies before its child process?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q3', 0)">A) The child becomes an orphan and is immediately adopted by PID 1 (init/systemd)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q3', 1)">B) The child process crashes with a segmentation fault</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q3', 2)">C) The child process takes over as PID 1</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l3_q3', 3)">D) The computer shuts down</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Process Lifecycle & Signals Specialist</h4>
            <p>Demonstrates mastery of process hierarchies, POSIX signal handling, daemon lifecycles, and zombie process mitigation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslnx3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: POSIX SYSTEM CALLS AND PROCESS SPAWNING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">POSIX System Calls and Process Spawning</div>
            <div class="level-subtitle">Program low-level C system calls: open, read, write, lseek, dup2, pipe, fork, execve, and waitpid.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Fork-Exec Primitive Pattern</h3>
                <p>Unlike operating systems with monolithic 'spawn_process' APIs, Linux separates process creation into two distinct system calls: <code>fork()</code> and <code>execve()</code>. This elegant separation gives developers complete control.</p>
                <p><code>fork()</code> clones the current process, duplicating its memory space using Copy-on-Write (CoW). The child returns 0, while the parent receives the child's PID. The child can manipulate file descriptors before calling <code>execve()</code> to replace its address space with a new binary.</p>
                <ul>
                    <li><strong>fork():</strong> Clones the caller process, returning PID in parent and 0 in child.</li><li><strong>execve():</strong> Overlays the current process image with a new executable program binary.</li><li><strong>Copy-on-Write (CoW):</strong> Virtual memory optimization delaying physical page copying until written to.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{pid} = \text{fork}(); \quad \text{if (pid == 0) } \text{execve}(\text{path}, \text{argv}, \text{envp});$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Low-Level File I/O: open, read, write, and lseek</h3>
                <p>Standard C library functions (<code>fopen</code>, <code>fread</code>) are buffered user-space wrappers. The direct POSIX system calls are <code>open()</code>, <code>read()</code>, <code>write()</code>, and <code>close()</code>, which operate directly on integer file descriptors.</p>
                <p>Using flags like <code>O_RDWR</code>, <code>O_CREAT</code>, <code>O_TRUNC</code>, and <code>O_APPEND</code>, you command the kernel directly. <code>lseek()</code> adjusts the byte offset pointer within an open file, enabling random access across massive datasets.</p>
                <ul>
                    <li><strong>File Descriptor Table:</strong> Per-process array indexed by FD pointing to system-wide open file descriptions.</li><li><strong>O_SYNC / O_DIRECT:</strong> Bypassing Linux page cache for zero-overhead direct disk access.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$ssize\_t \; n = \text{read}(int \; fd, void *buf, size\_t \; count) \implies n \in [-1, count]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Inter-Process Communication with Unnamed Pipes & dup2</h3>
                <p>How does the shell implement <code>cat | grep</code>? It creates an unnamed pipe using <code>pipe(int fds[2])</code>. <code>fds[0]</code> is opened for reading, and <code>fds[1]</code> is opened for writing via a 64KB kernel ring buffer.</p>
                <p>The parent calls <code>fork()</code>. The child uses <code>dup2(fds[1], STDOUT_FILENO)</code> to duplicate the write-end of the pipe onto its standard output, closes the spare descriptors, and invokes <code>execve()</code>. Data flows seamlessly between processes!</p>
                <ul>
                    <li><strong>pipe(fds):</strong> Allocates a unidirectional data channel in kernel memory.</li><li><strong>dup2(oldfd, newfd):</strong> Atomically duplicates an open file descriptor onto a target index.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{dup2}(fds[1], 1) \implies \text{STDOUT now streams directly to } fds[0] \text{ of child}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Fork-Exec & Copy-on-Write Memory Lab</div>
            <div class="lab-subtitle">Simulate <code>fork()</code> memory cloning with Copy-on-Write (CoW) page allocation and track physical memory footprint across write mutations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parent Process Working Set (MB)</span><span class="ctrl-val" id="lnx_parent_ram_l4_val">400</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_parent_ram_l4" min="100" max="1000" step="100" value="400" oninput="document.getElementById('lnx_parent_ram_l4_val').innerText = this.value + ''; updateLab_linuxprogramming_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Child Modified/Written Pages (%)</span><span class="ctrl-val" id="lnx_child_dirty_l4_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_child_dirty_l4" min="0" max="100" step="10" value="20" oninput="document.getElementById('lnx_child_dirty_l4_val').innerText = this.value + ''; updateLab_linuxprogramming_4();">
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
                <div class="ro-label">Total Physical RAM Footprint</div>
                <div class="ro-val" id="lnx_total_ram_l4">480 MB (CoW Shared: 320 MB)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fork System Call Overhead</div>
                <div class="ro-val" id="lnx_fork_latency_l4">0.15 ms</div>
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
        <div class="quiz-q-wrap" id="q-linuxprogramming_l4_q1">
            <div class="quiz-q-text">What return values does <code>fork()</code> provide to the parent and child processes upon success?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q1', 0)">A) Returns the child's PID to the parent process, and returns 0 to the child process</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q1', 1)">B) Returns 0 to both parent and child</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q1', 2)">C) Returns -1 to the child and 1 to the parent</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q1', 3)">D) Returns a string containing the child's hostname</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l4_q2">
            <div class="quiz-q-text">How does Copy-on-Write (CoW) optimize process creation during a <code>fork()</code> call?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q2', 0)">A) It marks memory pages as read-only and shares them between parent and child, physically copying a page only when one process writes to it</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q2', 1)">B) It saves all data to floppy disks before launching the program</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q2', 2)">C) It compresses RAM using gzip algorithms</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q2', 3)">D) It deletes the parent's memory immediately</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l4_q3">
            <div class="quiz-q-text">What does <code>dup2(oldfd, newfd)</code> do in Linux systems programming?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q3', 0)">A) It duplicates <code>oldfd</code> onto <code>newfd</code>, closing <code>newfd</code> first if it was already open, atomically redirecting the stream</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q3', 1)">B) It deletes both file descriptors from the system</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q3', 2)">C) It doubles the size of the file on disk</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l4_q3', 3)">D) It prints the file to the physical printer</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: POSIX Systems Developer</h4>
            <p>Certifies proficiency in POSIX system calls, process spawning architectures, Copy-on-Write internals, and low-level pipeline redirection.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslnx4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: VIRTUAL MEMORY, MMAP, AND POSIX THREADS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate</div>
            <div class="level-title">Virtual Memory, MMAP, and POSIX Threads</div>
            <div class="level-subtitle">Master virtual memory architecture, page tables, memory-mapped files (mmap), pthreads concurrency, mutexes, and condition variables.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Virtual Memory & Page Table Translation</h3>
                <p>Processes do not see physical RAM chips directly. Every 64-bit process runs in its own isolated 48-bit or 57-bit virtual address space. The CPU's Memory Management Unit (MMU) uses multi-level page tables (PGD, P4D, PUD, PMD, PTE) to translate virtual addresses to physical pages.</p>
                <p>When code accesses an address not currently mapped to physical RAM, the MMU triggers a Page Fault. The kernel handles it: allocating zeroed physical RAM for anonymous memory or loading blocks from disk.</p>
                <ul>
                    <li><strong>Page Fault:</strong> Hardware interrupt generated when accessing an unmapped or invalid virtual page.</li><li><strong>Translation Lookaside Buffer (TLB):</strong> High-speed CPU hardware cache of recent virtual-to-physical address translations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VA } [47:0] \xrightarrow{\text{CR3} \to \text{PGD} \to \text{PUD} \to \text{PMD} \to \text{PTE}} \text{PA } [51:0] \quad (\text{4-Level Paging})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Memory-Mapped I/O (mmap)</h3>
                <p>Instead of repeatedly calling <code>read()</code> and <code>write()</code> (which copies data from kernel page cache into user buffers), high-performance software uses <code>mmap()</code>. <code>mmap()</code> maps a file directly into the process's virtual address space.</p>
                <p>The developer accesses file contents by dereferencing a regular C pointer (<code>char *data</code>). Reading triggers demand paging directly into the page cache; writing with <code>MAP_SHARED</code> marks pages dirty, and the kernel flushes them to disk asynchronously.</p>
                <ul>
                    <li><strong>Zero-Copy I/O:</strong> Eliminates extra data copies between kernel buffers and user-space memory.</li><li><strong>MAP_SHARED vs MAP_PRIVATE:</strong> Shared writes flush to disk; private writes trigger Copy-on-Write.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{void *ptr} = \text{mmap}(\text{NULL}, \text{len}, \text{PROT\_READ} | \text{PROT\_WRITE}, \text{MAP\_SHARED}, fd, 0);$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>POSIX Threads (pthreads) and Synchronization</h3>
                <p>Unlike processes (which have isolated memory), threads created with <code>pthread_create()</code> share the same virtual address space, heap, and open file descriptors, having only private registers and stack frames.</p>
                <p>Because threads share memory, concurrent writes cause data races. We synchronize access using <code>pthread_mutex_t</code> (mutual exclusion locks) and coordinate worker threads using <code>pthread_cond_t</code> (condition variables).</p>
                <ul>
                    <li><strong>Mutex (<code>pthread_mutex_lock</code>):</strong> Ensures only one thread executes a critical section at a time.</li><li><strong>Futex (Fast Userspace Mutex):</strong> Linux kernel primitive avoiding system call overhead when locks are uncontended.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Critical Section: } \text{pthread\_mutex\_lock}(\&m) \to \text{Update Shared State} \to \text{pthread\_mutex\_unlock}(\&m)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">MMAP vs Read() Throughput & Page Fault Lab</div>
            <div class="lab-subtitle">Simulate reading a multi-gigabyte dataset comparing <code>read()</code> system call buffer copies versus <code>mmap()</code> demand zero-copy paging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dataset Size (GB)</span><span class="ctrl-val" id="lnx_filesize_l5_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_filesize_l5" min="1" max="16" step="1" value="4" oninput="document.getElementById('lnx_filesize_l5_val').innerText = this.value + ''; updateLab_linuxprogramming_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>I/O Engine Mode (0=read() buffer, 1=mmap() zero-copy)</span><span class="ctrl-val" id="lnx_io_mode_l5_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_io_mode_l5" min="0" max="1" step="1" value="1" oninput="document.getElementById('lnx_io_mode_l5_val').innerText = this.value + ''; updateLab_linuxprogramming_5();">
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
                <div class="ro-label">Sequential I/O Throughput</div>
                <div class="ro-val" id="lnx_io_throughput_l5">4.2 GB/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Kernel CPU System Overhead</div>
                <div class="ro-val" id="lnx_cpu_sys_time_l5">1.4% (Zero-Copy)</div>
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
        <div class="quiz-q-wrap" id="q-linuxprogramming_l5_q1">
            <div class="quiz-q-text">Why is <code>mmap()</code> significantly faster than standard <code>read()</code> for large file processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q1', 0)">A) It avoids copying data between the kernel page cache and user-space buffers, providing zero-copy pointer access</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q1', 1)">B) It converts file contents into binary machine code</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q1', 2)">C) It skips reading the hard drive completely</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q1', 3)">D) It doubles the CPU clock frequency</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l5_q2">
            <div class="quiz-q-text">What is a Fast Userspace Mutex (futex) in the Linux kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q2', 0)">A) A synchronization construct that locks uncontended mutexes in user space via atomic instructions without entering the kernel</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q2', 1)">B) A file system used on thumb drives</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q2', 2)">C) A graphics card driver</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q2', 3)">D) A special hardware cable connecting two CPUs</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l5_q3">
            <div class="quiz-q-text">What distinguishes POSIX threads (pthreads) from child processes created by <code>fork()</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q3', 0)">A) Threads share the same virtual address space and heap, whereas processes have isolated virtual address spaces</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q3', 1)">B) Threads cannot run on multi-core processors</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q3', 2)">C) Threads have their own private file descriptor tables</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l5_q3', 3)">D) Processes cannot execute C code</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Virtual Memory & Concurrency Architect</h4>
            <p>Certifies mastery of virtual memory translation, demand paging, mmap zero-copy architectures, and pthread synchronization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslnx5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HIGH-THROUGHPUT I/O MULTIPLEXING: EPOLL & IO_URING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Post-Graduate</div>
            <div class="level-title">High-Throughput I/O Multiplexing: Epoll & io_uring</div>
            <div class="level-subtitle">Engineer event-driven network servers handling 1,000,000 concurrent sockets using non-blocking I/O, epoll, and Linux io_uring.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The C10K to C1000K Problem: From Select/Poll to Epoll</h3>
                <p>Traditional <code>select()</code> and <code>poll()</code> APIs scan linearly through an array of file descriptors on every single call—an $O(N)$ operation that collapses when managing 100,000 concurrent connections.</p>
                <p>Linux <code>epoll</code> solves this with an $O(1)$ event-driven architecture. The kernel tracks registered sockets in a red-black tree and appends ready events to a ready list. <code>epoll_wait()</code> sleeps until events arrive, returning only the ready file descriptors!</p>
                <ul>
                    <li><strong>epoll_create1 / epoll_ctl:</strong> Registers sockets in an internal kernel red-black tree.</li><li><strong>epoll_wait:</strong> Wakes only when events occur, achieving $O(1)$ event dispatch independent of total monitored sockets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Complexity: } T_{\text{poll}} = \mathcal{O}(N) \quad \text{vs} \quad T_{\text{epoll}} = \mathcal{O}(\text{Ready Events})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Edge-Triggered (EPOLLET) vs Level-Triggered Modes</h3>
                <p>In Level-Triggered mode (default), <code>epoll_wait()</code> notifies you repeatedly as long as data remains in the socket buffer. In Edge-Triggered mode (<code>EPOLLET</code>), it notifies you only when new state changes occur (e.g. new data arrives).</p>
                <p>Edge-triggered mode requires non-blocking sockets (<code>O_NONBLOCK</code>). The server must read in a loop until receiving <code>EAGAIN</code> or <code>EWOULDBLOCK</code>, preventing missed notifications while eliminating spurious wakeups in high-throughput engines.</p>
                <ul>
                    <li><strong>Level-Triggered:</strong> Wakes as long as buffer has unread bytes.</li><li><strong>Edge-Triggered (ET):</strong> Wakes only on transition edge; requires draining buffer until <code>EAGAIN</code>.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ET Loop: } \text{while } ((\text{bytes} = \text{read}(fd, \text{buf})) > 0); \quad \text{assert}(\text{errno} == \text{EAGAIN});$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>io_uring: The Asynchronous Ring Buffer Revolution</h3>
                <p>Even with epoll, every <code>read()</code> and <code>write()</code> requires a user-to-kernel context switch. Linux <code>io_uring</code> introduces two lockless circular ring buffers shared between user space and the kernel: Submission Queue (SQ) and Completion Queue (CQ).</p>
                <p>User space writes I/O requests into the SQ and rings a doorbell (or enables kernel polling <code>IORING_SETUP_SQPOLL</code>). The kernel processes submissions asynchronously and posts completions to the CQ with ZERO system calls!</p>
                <ul>
                    <li><strong>Submission Queue (SQ):</strong> User space submits batched I/O operations locklessly.</li><li><strong>Completion Queue (CQ):</strong> Kernel posts completed I/O results with return codes.</li><li><strong>Kernel Polling (SQPOLL):</strong> Dedicated kernel thread processes requests with zero syscalls.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput: } \text{io\_uring achieves } > 2.5 \times 10^6\,\text{IOPS/core with } 0\,\text{System Calls}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Epoll vs io_uring IOPS & Syscall Scaling Lab</div>
            <div class="lab-subtitle">Benchmark event processing throughput and system call counts across <code>select</code>, <code>epoll</code>, and <code>io_uring</code> across 1,000 to 100,000 concurrent sockets.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active Concurrent Connections</span><span class="ctrl-val" id="lnx_conns_l6_val">20000</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_conns_l6" min="1000" max="100000" step="5000" value="20000" oninput="document.getElementById('lnx_conns_l6_val').innerText = this.value + ''; updateLab_linuxprogramming_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>I/O Engine (0=select, 1=epoll ET, 2=io_uring SQPOLL)</span><span class="ctrl-val" id="lnx_engine_l6_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_engine_l6" min="0" max="2" step="1" value="2" oninput="document.getElementById('lnx_engine_l6_val').innerText = this.value + ''; updateLab_linuxprogramming_6();">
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
                <div class="ro-label">Sustained Operations Per Second</div>
                <div class="ro-val" id="lnx_iops_l6">1,450,000 IOPS</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Syscalls Per Second</div>
                <div class="ro-val" id="lnx_syscalls_l6">0 (Kernel Polling)</div>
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
        <div class="quiz-q-wrap" id="q-linuxprogramming_l6_q1">
            <div class="quiz-q-text">Why does <code>epoll</code> scale efficiently to hundreds of thousands of concurrent sockets while <code>select</code> does not?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q1', 0)">A) <code>epoll</code> monitors sockets via kernel red-black trees and returns only ready events in $O(1)$ time, avoiding $O(N)$ linear scans</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q1', 1)">B) <code>epoll</code> requires fiber optic internet cables</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q1', 2)">C) <code>epoll</code> drops all incoming connections</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q1', 3)">D) <code>select</code> is disabled on 64-bit operating systems</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l6_q2">
            <div class="quiz-q-text">When using <code>epoll</code> in Edge-Triggered (EPOLLET) mode, what must a server program do when notified of incoming data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q2', 0)">A) Read in a loop using non-blocking sockets until <code>read()</code> returns -1 with <code>errno == EAGAIN</code> or <code>EWOULDBLOCK</code></button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q2', 1)">B) Immediately call <code>close()</code> on the socket</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q2', 2)">C) Read exactly 1 byte and sleep for 10 seconds</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q2', 3)">D) Send a SIGKILL signal to the client</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l6_q3">
            <div class="quiz-q-text">How does Linux <code>io_uring</code> eliminate system call overhead during high-volume asynchronous I/O?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q3', 0)">A) By utilizing shared lockless circular ring buffers (SQ and CQ) between user space and kernel, optionally polled by a kernel thread</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q3', 1)">B) By running all user programs in kernel ring 0</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q3', 2)">C) By storing all data in the CPU L1 cache forever</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l6_q3', 3)">D) By disabling operating system security checks</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: High-Throughput I/O Principal Engineer</h4>
            <p>Certifies mastery of epoll edge-triggered networking architectures, eventfd, and Linux io_uring asynchronous ring buffers.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslnx6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: KERNEL INTERNALS, EBPF & REAL-TIME SCHEDULING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Kernel Internals, eBPF & Real-Time Scheduling</div>
            <div class="level-subtitle">Master the Virtual File System (VFS), extended Berkeley Packet Filters (eBPF), cgroups v2 resource controllers, and SCHED_DEADLINE real-time tasks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Virtual File System (VFS) Internals & Dentry Caches</h3>
                <p>The Linux VFS provides an object-oriented abstraction layer inside the kernel. It defines four primary objects: <code>super_block</code> (filesystem instance), <code>inode</code> (file metadata), <code>dentry</code> (directory entry cache), and <code>file</code> (open file instance).</p>
                <p>The Dentry Cache (dcache) caches path lookups in a lockless RCU (Read-Copy-Update) hash table. When you resolve <code>/usr/bin/python</code>, the kernel traverses cached dentries without issuing single physical disk reads!</p>
                <ul>
                    <li><strong>Dentry Cache (dcache):</strong> High-speed kernel cache of directory path components.</li><li><strong>Read-Copy-Update (RCU):</strong> Lockless concurrency synchronization mechanism enabling ultra-fast read traversals.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lookup: } \text{Path} \xrightarrow{\text{RCU Walk}} \text{dentry} \xrightarrow{} \text{inode} \xrightarrow{\text{inode\_operations}} \text{Data Blocks}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Extended Berkeley Packet Filter (eBPF) Tracing</h3>
                <p>eBPF is a revolutionary technology that allows running sandboxed bytecode inside the Linux kernel without modifying kernel source code or loading unstable kernel modules. The in-kernel verifier guarantees the eBPF program cannot crash the kernel or loop indefinitely.</p>
                <p>Using kprobes, uprobes, and tracepoints, eBPF hooks into kernel functions (like <code>sys_enter_execve</code> or <code>tcp_v4_connect</code>), collecting nanosecond-level performance telemetry and executing custom packet filtering at 100 Gbps speeds!</p>
                <ul>
                    <li><strong>In-Kernel Verifier:</strong> Proves eBPF bytecode safety, terminating loops and memory bounds.</li><li><strong>BPF Maps:</strong> High-performance shared key-value hash tables bridging kernel bytecode and user-space tooling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bytecode} \xrightarrow{\text{Verifier}} \text{JIT Compiler} \xrightarrow{} \text{Native Machine Code in Kernel Ring 0}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Cgroups v2 & SCHED_DEADLINE Real-Time Tasks</h3>
                <p>Modern containers (Docker, Kubernetes) rely on Linux Control Groups (cgroups v2) to enforce hard hierarchical limits on CPU shares, memory caps, and I/O bandwidth via unified controllers.</p>
                <p>For hard real-time fab robotics requiring guaranteed sub-microsecond deadlines, the Linux kernel provides <code>SCHED_DEADLINE</code>. Utilizing Earliest Deadline First (EDF) scheduling, it guarantees tasks complete before their deadline or reserves CPU bandwidth.</p>
                <ul>
                    <li><strong>Cgroups v2:</strong> Unified hierarchy governing CPU, memory, and blkio resource limits.</li><li><strong>SCHED_DEADLINE:</strong> Hard real-time scheduler governed by runtime ($Q_i$), deadline ($D_i$), and period ($P_i$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Schedulability: } \sum_{i=1}^n \frac{Q_i}{\min(D_i, P_i)} \le 1.0 \quad (\text{Earliest Deadline First Guarantee})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">eBPF Tracing Overhead & SCHED_DEADLINE Latency Lab</div>
            <div class="lab-subtitle">Simulate attaching eBPF kprobe hooks to kernel system calls and configure <code>SCHED_DEADLINE</code> parameters to verify zero missed deadlines.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>eBPF Monitored Events/Sec</span><span class="ctrl-val" id="lnx_ebpf_events_l7_val">100000</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_ebpf_events_l7" min="10000" max="500000" step="10000" value="100000" oninput="document.getElementById('lnx_ebpf_events_l7_val').innerText = this.value + ''; updateLab_linuxprogramming_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Real-Time Reserved CPU Bandwidth (%)</span><span class="ctrl-val" id="lnx_sched_pwr_l7_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="lnx_sched_pwr_l7" min="10" max="90" step="5" value="40" oninput="document.getElementById('lnx_sched_pwr_l7_val').innerText = this.value + ''; updateLab_linuxprogramming_7();">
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
                <div class="ro-label">Kernel eBPF Overhead</div>
                <div class="ro-val" id="lnx_ebpf_cpu_l7">0.38% CPU</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Real-Time Deadline Guarantee</div>
                <div class="ro-val" id="lnx_deadline_status_l7">100% On-Time (0 Missed Deadlines)</div>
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
        <div class="quiz-q-wrap" id="q-linuxprogramming_l7_q1">
            <div class="quiz-q-text">What is the primary role of the in-kernel eBPF verifier?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q1', 0)">A) To mathematically prove that eBPF bytecode is memory-safe, does not dereference invalid pointers, and terminates without crashing the kernel</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q1', 1)">B) To check whether the user has a valid software license key</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q1', 2)">C) To format the hard drive if a bug is found</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q1', 3)">D) To translate Python code into JavaScript</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l7_q2">
            <div class="quiz-q-text">In the Linux Virtual File System (VFS), what data structure caches directory path lookups?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q2', 0)">A) The Dentry Cache (dcache)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q2', 1)">B) The BIOS ROM</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q2', 2)">C) The swap partition</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q2', 3)">D) The network socket buffer</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-linuxprogramming_l7_q3">
            <div class="quiz-q-text">What three parameters govern a real-time task under the Linux <code>SCHED_DEADLINE</code> scheduler?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q3', 0)">A) Runtime ($Q_i$), Deadline ($D_i$), and Period ($P_i$)</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q3', 1)">B) Username, Password, and Email</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q3', 2)">C) File size, File count, and Directory name</button>                <button class="quiz-option" onclick="checkQuiz('linuxprogramming_l7_q3', 3)">D) IP address, Port number, and MAC address</button>
            </div>
            <div class="quiz-explanation" id="exp-linuxprogramming_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fellow of Linux Kernel Architecture</h4>
            <p>The highest systems engineering honor, recognizing mastery of VFS mechanics, eBPF kernel instrumentation, and hard real-time scheduling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslnx7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Linux Kernel & Systems Architecture Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-LNX-L1-00000000-VERIFIED</div>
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
    "linuxprogramming_l1_q1": {
        "correct": 0,
        "exp": "File descriptor 0 is standard input (stdin), 1 is standard output (stdout), and 2 is standard error (stderr)."
    },
    "linuxprogramming_l1_q2": {
        "correct": 0,
        "exp": "The pipe operator connects stdout from the program on the left to stdin of the program on the right via a kernel ring buffer."
    },
    "linuxprogramming_l1_q3": {
        "correct": 0,
        "exp": "pwd stands for Print Working Directory and outputs the absolute path of your current location in the filesystem."
    },
    "linuxprogramming_l2_q1": {
        "correct": 0,
        "exp": "Inodes store file metadata (size, owner, permissions, block pointers) but NOT the filename. Filename-to-inode mappings reside in directory entries."
    },
    "linuxprogramming_l2_q2": {
        "correct": 0,
        "exp": "$6 = 4+2$ (read+write), $4 = 4$ (read only), $4 = 4$ (read only). Hence owner can read/write, while group and others can only read."
    },
    "linuxprogramming_l2_q3": {
        "correct": 0,
        "exp": "Deleting a file invokes unlink(). The kernel decrements the inode link count; data blocks are freed only when link count reaches zero and no open file handles remain."
    },
    "linuxprogramming_l3_q1": {
        "correct": 0,
        "exp": "By POSIX design, SIGKILL and SIGSTOP are handled directly by the kernel to ensure system administrators can unconditionally stop or kill any errant process."
    },
    "linuxprogramming_l3_q2": {
        "correct": 0,
        "exp": "A zombie is a terminated process that still occupies an entry in the process table solely to hold its exit status until the parent retrieves it via waitpid()."
    },
    "linuxprogramming_l3_q3": {
        "correct": 0,
        "exp": "Orphaned processes are adopted by PID 1, which periodically invokes wait() to collect their exit codes and prevent persistent zombies."
    },
    "linuxprogramming_l4_q1": {
        "correct": 0,
        "exp": "fork() returns twice: the parent receives the new child's positive PID, while the newly created child process receives 0."
    },
    "linuxprogramming_l4_q2": {
        "correct": 0,
        "exp": "CoW shares physical pages between parent and child with read-only permissions; a physical copy of a page is made only when a write fault is triggered."
    },
    "linuxprogramming_l4_q3": {
        "correct": 0,
        "exp": "dup2() atomically closes newfd (if open) and assigns it to refer to the same open file description as oldfd, frequently used for I/O redirection."
    },
    "linuxprogramming_l5_q1": {
        "correct": 0,
        "exp": "mmap() maps file pages directly into user virtual address space, eliminating the kernel-to-user memory copy overhead incurred by read()."
    },
    "linuxprogramming_l5_q2": {
        "correct": 0,
        "exp": "Futexes perform atomic compare-and-swap operations in user space for the fast (uncontended) path, entering kernel mode via system calls only when contention occurs."
    },
    "linuxprogramming_l5_q3": {
        "correct": 0,
        "exp": "Threads within a process share the same virtual address space, global variables, heap, and open file descriptors, maintaining only private stack and register states."
    },
    "linuxprogramming_l6_q1": {
        "correct": 0,
        "exp": "select requires passing and scanning the entire descriptor set on every call ($O(N)$), whereas epoll maintains state in the kernel and returns only active ready events in $O(\\text{events})$ time."
    },
    "linuxprogramming_l6_q2": {
        "correct": 0,
        "exp": "Edge-triggered notifications fire only on state changes; to avoid starvation, you must drain the socket buffer until it returns EAGAIN."
    },
    "linuxprogramming_l6_q3": {
        "correct": 0,
        "exp": "io_uring uses memory-mapped submission and completion queues, allowing zero-syscall operation when combined with kernel submission polling (IORING_SETUP_SQPOLL)."
    },
    "linuxprogramming_l7_q1": {
        "correct": 0,
        "exp": "The eBPF verifier performs static analysis on instructions, proving that the program cannot access out-of-bounds memory or enter infinite loops before JIT-compiling to machine code."
    },
    "linuxprogramming_l7_q2": {
        "correct": 0,
        "exp": "The dentry cache (dcache) caches path-to-inode mappings using lockless RCU, allowing lightning-fast path lookups without disk operations."
    },
    "linuxprogramming_l7_q3": {
        "correct": 0,
        "exp": "SCHED_DEADLINE uses the Constant Bandwidth Server (CBS) and Earliest Deadline First (EDF) model parameterized by runtime ($Q$), deadline ($D$), and period ($P$)."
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
        "title": "Linux Shell Apprentice",
        "sub": "LNX-L1",
        "desc": "Demonstrates foundational comprehension of Linux CLI navigation, standard streams (0, 1, 2), and pipeline composition."
    },
    "2": {
        "title": "VFS & Permissions Administrator",
        "sub": "LNX-L2",
        "desc": "Certifies proficiency in Linux filesystem hierarchy, inode relationships, hard/soft links, and octal security bitmasks."
    },
    "3": {
        "title": "Process Lifecycle & Signals Specialist",
        "sub": "LNX-L3",
        "desc": "Demonstrates mastery of process hierarchies, POSIX signal handling, daemon lifecycles, and zombie process mitigation."
    },
    "4": {
        "title": "POSIX Systems Developer",
        "sub": "LNX-L4",
        "desc": "Certifies proficiency in POSIX system calls, process spawning architectures, Copy-on-Write internals, and low-level pipeline redirection."
    },
    "5": {
        "title": "Virtual Memory & Concurrency Architect",
        "sub": "LNX-L5",
        "desc": "Certifies mastery of virtual memory translation, demand paging, mmap zero-copy architectures, and pthread synchronization."
    },
    "6": {
        "title": "High-Throughput I/O Principal Engineer",
        "sub": "LNX-L6",
        "desc": "Certifies mastery of epoll edge-triggered networking architectures, eventfd, and Linux io_uring asynchronous ring buffers."
    },
    "7": {
        "title": "Fellow of Linux Kernel Architecture",
        "sub": "LNX-L7",
        "desc": "The highest systems engineering honor, recognizing mastery of VFS mechanics, eBPF kernel instrumentation, and hard real-time scheduling."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfslnx' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-LNX-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_linuxprogramming_1() {

                        const prod = parseFloat(document.getElementById('lnx_pipe_data_l1').value);
                        const cons = parseFloat(document.getElementById('lnx_proc_cap_l1').value);
                        let status = 'Free-Flowing (No Backpressure)';
                        let buf = Math.round((prod / cons) * 16);
                        if (prod > cons) {
                            status = 'BACKPRESSURE: Producer Throttled (Buffer Full)';
                            buf = 64;
                        }
                        document.getElementById('lnx_pipe_status_l1').textContent = status;
                        document.getElementById('lnx_pipe_buf_l1').textContent = buf + ' KB / 64 KB';
                    
}
function updateLab_linuxprogramming_2() {

                        const u = parseInt(document.getElementById('lnx_owner_perm_l2').value);
                        const o = parseInt(document.getElementById('lnx_other_perm_l2').value);
                        function toSym(val) {
                            let s = '';
                            s += (val & 4) ? 'r' : '-';
                            s += (val & 2) ? 'w' : '-';
                            s += (val & 1) ? 'x' : '-';
                            return s;
                        }
                        const octal = 'chmod ' + u + o + o;
                        const sym = '-' + toSym(u) + toSym(o) + toSym(o);
                        document.getElementById('lnx_octal_mode_l2').textContent = octal;
                        document.getElementById('lnx_perm_string_l2').textContent = sym;
                    
}
function updateLab_linuxprogramming_3() {

                        const sig = parseInt(document.getElementById('lnx_sig_choice_l3').value);
                        const reap = parseInt(document.getElementById('lnx_reap_status_l3').value);
                        let outcome = 'Cleanly Terminated & Reaped';
                        let zombies = 0;
                        if (reap === 0) {
                            outcome = 'ZOMBIE (Defunct State - Waiting for waitpid)';
                            zombies = 1;
                        }
                        if (sig === 9) {
                            outcome = reap === 1 ? 'Killed Instantly by Kernel (SIGKILL)' : 'Killed (SIGKILL) - Remains Zombie';
                        }
                        document.getElementById('lnx_proc_outcome_l3').textContent = outcome;
                        document.getElementById('lnx_zombie_count_l3').textContent = zombies + ' Zombies';
                    
}
function updateLab_linuxprogramming_4() {

                        const parent = parseFloat(document.getElementById('lnx_parent_ram_l4').value);
                        const dirtyPct = parseFloat(document.getElementById('lnx_child_dirty_l4').value) / 100.0;
                        const copied = parent * dirtyPct;
                        const shared = parent - copied;
                        const total = parent + copied;
                        document.getElementById('lnx_total_ram_l4').textContent = total.toFixed(0) + ' MB (CoW Shared: ' + shared.toFixed(0) + ' MB)';
                        document.getElementById('lnx_fork_latency_l4').textContent = (0.05 + parent * 0.00025).toFixed(2) + ' ms';
                    
}
function updateLab_linuxprogramming_5() {

                        const size = parseFloat(document.getElementById('lnx_filesize_l5').value);
                        const mode = parseInt(document.getElementById('lnx_io_mode_l5').value);
                        let tp = 1.6;
                        let cpu = 18.5;
                        if (mode === 1) {
                            tp = 4.2;
                            cpu = 1.4;
                        }
                        document.getElementById('lnx_io_throughput_l5').textContent = tp + ' GB/s';
                        document.getElementById('lnx_cpu_sys_time_l5').textContent = cpu + '% (' + (mode === 1 ? 'Zero-Copy' : 'User Buffer Copy') + ')';
                    
}
function updateLab_linuxprogramming_6() {

                        const conns = parseInt(document.getElementById('lnx_conns_l6').value);
                        const eng = parseInt(document.getElementById('lnx_engine_l6').value);
                        let iops = 0;
                        let sc = '0';
                        if (eng === 0) {
                            iops = Math.round(15000000 / conns);
                            sc = (iops * 2).toLocaleString();
                        } else if (eng === 1) {
                            iops = 320000;
                            sc = '12,500';
                        } else {
                            iops = 1450000;
                            sc = '0 (Kernel Polling)';
                        }
                        document.getElementById('lnx_iops_l6').textContent = iops.toLocaleString() + ' IOPS';
                        document.getElementById('lnx_syscalls_l6').textContent = sc;
                    
}
function updateLab_linuxprogramming_7() {

                        const events = parseInt(document.getElementById('lnx_ebpf_events_l7').value);
                        const bw = parseInt(document.getElementById('lnx_sched_pwr_l7').value);
                        const cpuOverhead = (events * 0.0000038).toFixed(2);
                        let status = '100% On-Time (0 Missed Deadlines)';
                        if (bw < 20) status = 'WARNING: Jitter Detected (Bandwidth Starvation)';
                        document.getElementById('lnx_ebpf_cpu_l7').textContent = cpuOverhead + '% CPU';
                        document.getElementById('lnx_deadline_status_l7').textContent = status;
                    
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
    updateLab_linuxprogramming_1();
    updateLab_linuxprogramming_2();
    updateLab_linuxprogramming_3();
    updateLab_linuxprogramming_4();
    updateLab_linuxprogramming_5();
    updateLab_linuxprogramming_6();
    updateLab_linuxprogramming_7();
    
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
