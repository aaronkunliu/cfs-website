<?php
// CFS Process and Thread Management
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Process and Thread Management | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Process and Thread Management: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The algorithmic heartbeat of modern operating systems: preemptive multitasking, PCB lifecycle states, hardware context switching, completely fair scheduling (CFS), lockless synchronization, deadlock prevention, and heterogeneous energy-aware orchestration.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/processandthreadmanagement.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Process and Thread Management | CFS Masterclasses">
    <meta property="og:description" content="The algorithmic heartbeat of modern operating systems: preemptive multitasking, PCB lifecycle states, hardware context switching, completely fair scheduling (CFS), lockless synchronization, deadlock prevention, and heterogeneous energy-aware orchestration.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/processandthreadmanagement.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/processandthreadmanagement.php" style="color: #76b900; font-weight: 700;">Process and Thread Management <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Time-Slicing & CFS to Energy-Aware Multiprocessing & Autonomous Schedulers
    </div>
    <h1>Process and Thread Management</h1>
    <p>The algorithmic heartbeat of modern operating systems: preemptive multitasking, PCB lifecycle states, hardware context switching, completely fair scheduling (CFS), lockless synchronization, deadlock prevention, and heterogeneous energy-aware orchestration.</p>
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

<!-- LEVEL 1: WHAT ARE PROGRAMS, PROCESSES, AND THREADS? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What are Programs, Processes, and Threads?</div>
            <div class="level-subtitle">Discover how static code on disk transforms into living processes and multitasking threads inside the CPU.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Blueprint vs The Living Factory</h3>
                <p>A program stored on a solid-state drive is an inert collection of binary machine instructions and static data—like an architect's blueprint sitting on a desk. When you launch the program, the operating system reads the file, allocates physical RAM, maps virtual address spaces, and loads the machine code into memory.</p>
                <p>This active, executing instance of a program is called a process. A process possesses its own private virtual memory space, file handles, network connections, and security credentials, ensuring that one application cannot spy on or destroy another application.</p>
                <ul>
                    <li><strong>Program:</strong> Passive binary executable stored in secondary non-volatile storage (ELF, PE, or Mach-O).</li><li><strong>Process:</strong> Active computational entity in primary memory equipped with dedicated registers, stack, heap, and address space.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Process} = \text{Text (Code)} + \text{Data (Globals)} + \text{Heap (Dynamic)} + \text{Stack (Call Frames)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Threads: Multitasking inside a Single Program</h3>
                <p>Inside a modern video game or web browser, many tasks must occur simultaneously: downloading network data, decoding video, simulating physics, and responding to mouse clicks. If the browser used only a single execution path, a slow download would freeze the entire user interface.</p>
                <p>A thread is the smallest schedulable unit of execution within a process, often called a lightweight process (LWP). Multiple threads inside the same process share the identical code section, global data, and heap memory, but each thread possesses its own independent program counter and stack frame.</p>
                <ul>
                    <li><strong>Shared State:</strong> All threads within a process share the same heap, file descriptors, and virtual address space.</li><li><strong>Private State:</strong> Each thread maintains private CPU register values, a unique Program Counter (PC), and a dedicated call stack.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Process Memory} = \text{Heap}_{\text{shared}} + \sum_{i=1}^{N_{\text{threads}}} \text{Stack}_i$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>How the CPU Juggles Multiple Tasks</h3>
                <p>Even on a computer with a single CPU core, a user can listen to music while typing a document and downloading files. The operating system achieves this illusion of simultaneous execution through a technique called time-slicing or preemptive multitasking.</p>
                <p>A hardware timer interrupts the CPU hundreds of times per second. During each tick, the operating system pauses the currently executing task, saves its state, and gives another task a brief quantum (e.g., 5 to 20 milliseconds) of execution time before switching again.</p>
                <ul>
                    <li><strong>Time Quantum ($Q$):</strong> The discrete slice of CPU execution time allocated to a runnable thread.</li><li><strong>Concurrency vs Parallelism:</strong> Concurrency is managing multiple tasks by interleaving; parallelism is executing tasks simultaneously across multiple physical cores.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Effective Concurrency: } \sum_{i=1}^M Q_i = T_{\text{round}} \quad (Q_i \approx 5\text{--}20 \text{ ms})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Multiprogramming Time-Slice & Concurrency Simulator</div>
            <div class="lab-subtitle">Simulate CPU time allocation across concurrent threads and observe perceived responsiveness versus context switch overhead.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thread Count (Active Tasks)</span><span class="ctrl-val" id="processandthreadmanagement_l1_c1_val">8 threads</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l1_c1" min="2" max="64" step="2" value="8" oninput="document.getElementById('processandthreadmanagement_l1_c1_val').innerText = this.value + ' threads'; updateLab_processandthreadmanagement_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Quantum (ms)</span><span class="ctrl-val" id="processandthreadmanagement_l1_c2_val">10 ms</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l1_c2" min="1" max="50" step="1" value="10" oninput="document.getElementById('processandthreadmanagement_l1_c2_val').innerText = this.value + ' ms'; updateLab_processandthreadmanagement_1();">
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
                <div class="ro-label">Round-Robin Frame Period</div>
                <div class="ro-val" id="processandthreadmanagement_l1_r1">80.0 ms</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Switch Overhead Ratio</div>
                <div class="ro-val" id="processandthreadmanagement_l1_r2">0.10 %</div>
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
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l1_q1">
            <div class="quiz-q-text">What is the fundamental difference between a program and a process?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q1', 0)">A) A program is passive code stored on disk, whereas a process is an active executing instance loaded in memory</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q1', 1)">B) A program can only be written in Python, while a process is written in HTML</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q1', 2)">C) A program runs inside the monitor, while a process runs inside the keyboard</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q1', 3)">D) There is no difference; they are exact synonyms</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l1_q2">
            <div class="quiz-q-text">What do multiple threads within the same process share?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q2', 0)">A) The same virtual address space, heap memory, and open file descriptors</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q2', 1)">B) The exact same CPU program counter and stack pointer simultaneously</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q2', 2)">C) Nothing at all; threads have completely isolated physical motherboards</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q2', 3)">D) Only the computer's power supply</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l1_q3">
            <div class="quiz-q-text">How does a single CPU core execute multiple applications simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q3', 0)">A) Through rapid time-slicing (preemption), switching between tasks every few milliseconds so fast humans perceive it as continuous</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q3', 1)">B) By slowing down the speed of light inside the silicon chip</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q3', 2)">C) By running all applications on the computer's cooling fan</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l1_q3', 3)">D) By printing each line of code onto paper first</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Process and Thread Management Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of programs, processes, threads, and time-slicing concurrency mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsproc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE PROCESS LIFECYCLE & STATE MACHINE -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Process Lifecycle & State Machine</div>
            <div class="level-subtitle">Analyze how operating systems track process lifecycles via Process Control Blocks (PCBs) and UNIX process creation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Classical Five-State Process Model</h3>
                <p>An operating system process is a dynamic entity transitioning through a rigorous mathematical finite-state machine. In the classical model, a process exists in one of five states: New, Ready, Running, Waiting (Blocked), or Terminated.</p>
                <p>When created, a process enters the Ready queue awaiting CPU assignment. When dispatched, it moves to Running. If it requests disk I/O or a sleep timer, it enters the Waiting state, relinquishing the CPU until the event completes. Upon finishing, it enters Terminated to be cleaned up.</p>
                <ul>
                    <li><strong>Ready vs Waiting:</strong> Ready threads have all resources and only need CPU cycles; Waiting threads cannot run until an external event occurs.</li><li><strong>Preemption Transition:</strong> A running thread can be forced back to Ready by the scheduler if its time quantum expires.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{S} \in \{\text{New}, \text{Ready}, \text{Running}, \text{Waiting}, \text{Terminated}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Process Control Block (PCB / <code>task_struct</code>)</h3>
                <p>To manage thousands of concurrent processes, the kernel maintains an internal data structure for each task: the Process Control Block (PCB), represented in Linux by <code>struct task_struct</code>. The PCB is the digital passport of a process.</p>
                <p>The PCB stores the unique Process Identifier (PID), process state, CPU register saves during context switches, memory management descriptors (pointers to page tables), scheduling priorities, open file descriptor tables, and parent/child relationship pointers.</p>
                <ul>
                    <li><strong>Task Descriptor:</strong> In Linux, <code>task_struct</code> spans several kilobytes and links into double-linked process list trees.</li><li><strong>File Descriptor Table:</strong> PCB contains an array mapping integer file descriptors (0=stdin, 1=stdout, 2=stderr) to open file structs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PCB} = \{\text{PID}, \text{State}, \text{Regs}, \text{CR3/MM}, \text{Prio}, \text{FD\_Table}, \text{Parent}, \text{Children}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Process Creation: <code>fork()</code>, <code>execve()</code>, and Copy-on-Write</h3>
                <p>In UNIX and POSIX operating systems, new processes are created using the <code>fork()</code> system call. <code>fork()</code> creates an exact duplicate of the parent process, returning the new child PID to the parent and 0 to the child.</p>
                <p>Copy-on-Write (CoW) optimizes <code>fork()</code>. Instead of immediately duplicating megabytes of physical RAM, the kernel marks all page tables as read-only and shares the physical frames. Only when the parent or child attempts to write to a page does the MMU trigger a page fault, prompting the kernel to allocate a new physical page.</p>
                <ul>
                    <li><strong>execve() Overlay:</strong> Replaces the calling process memory image, stack, and heap with a new binary executable.</li><li><strong>Zombies & Orphans:</strong> A terminated child awaiting parent <code>wait()</code> is a Zombie; if the parent terminates first, PID 1 adopts the orphan.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CoW Speedup } S = \frac{T_{\text{deep\_copy}}(M \text{ MB})}{T_{\text{page\_table\_duplication}}} \approx 100\times\text{ to } 1000\times$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Process Fork & Copy-on-Write Memory Simulator</div>
            <div class="lab-subtitle">Simulate memory allocation during process fork() operations with and without Copy-on-Write (CoW) page sharing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parent Process RAM (MB)</span><span class="ctrl-val" id="processandthreadmanagement_l2_c1_val">512 MB</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l2_c1" min="64" max="2048" step="64" value="512" oninput="document.getElementById('processandthreadmanagement_l2_c1_val').innerText = this.value + ' MB'; updateLab_processandthreadmanagement_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Child Written Pages (%)</span><span class="ctrl-val" id="processandthreadmanagement_l2_c2_val">5 %</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l2_c2" min="1" max="50" step="1" value="5" oninput="document.getElementById('processandthreadmanagement_l2_c2_val').innerText = this.value + ' %'; updateLab_processandthreadmanagement_2();">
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
                <div class="ro-label">Physical RAM Consumed (CoW)</div>
                <div class="ro-val" id="processandthreadmanagement_l2_r1">537.6 MB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">RAM Saved vs Deep Copy</div>
                <div class="ro-val" id="processandthreadmanagement_l2_r2">486.4 MB</div>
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
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l2_q1">
            <div class="quiz-q-text">What is the key difference between a process in the 'Ready' state and one in the 'Waiting' (Blocked) state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q1', 0)">A) Ready processes only need CPU time to run; Waiting processes cannot run until an I/O or synchronization event occurs</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q1', 1)">B) Ready processes have finished running, while Waiting processes are starting</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q1', 2)">C) Ready processes run in user space, while Waiting processes run in the BIOS</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q1', 3)">D) There is no difference between Ready and Waiting states</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l2_q2">
            <div class="quiz-q-text">What data structure does the operating system kernel use to store the state, registers, and memory descriptors of a process?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q2', 0)">A) Process Control Block (PCB, or <code>struct task_struct</code> in Linux)</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q2', 1)">B) Dynamic Link Library (DLL)</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q2', 2)">C) HTML Document Object Model (DOM)</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q2', 3)">D) Hard drive boot sector</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l2_q3">
            <div class="quiz-q-text">How does Copy-on-Write (CoW) make the UNIX 'fork()' system call virtually instantaneous?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q3', 0)">A) By sharing read-only physical memory pages between parent and child, allocating new pages only when a write operation occurs</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q3', 1)">B) By deleting the parent process immediately upon forking</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q3', 2)">C) By compressing all memory into a ZIP archive</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l2_q3', 3)">D) By executing the child process entirely in CPU cache L1</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Process and Thread Management Level 2 Certificate</h4>
            <p>Conferred for mastery of the 5-state process model, PCB task structures, fork/execve lifecycle, and Copy-on-Write memory mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsproc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CONTEXT SWITCHING & HARDWARE REGISTERS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Context Switching & Hardware Registers</div>
            <div class="level-subtitle">Examine the low-level mechanics of CPU architectural register state preservation, CR3 switching, and TLB shootdown penalties.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Inside a CPU Context Switch</h3>
                <p>When the operating system preempts process A to run process B, it performs a context switch. This low-level routine must capture the exact architectural state of the running CPU so that process A can resume later with zero knowledge that it was ever interrupted.</p>
                <p>The kernel pushes general-purpose registers (RAX, RBX, RCX, RDX, RSI, RDI, R8-R15) onto the kernel stack, saves the Instruction Pointer (RIP) and Stack Pointer (RSP), and saves extended floating-point and vector registers (AVX-512 / SSE state via <code>XSAVE</code> instructions).</p>
                <ul>
                    <li><strong>State Preservation:</strong> Modern 512-bit vector registers expand context save footprints to over 2.5 kilobytes per switch.</li><li><strong>XSAVEOPT Instruction:</strong> Hardware optimization executing register saves only for registers modified since the last dispatch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Context Size: } S_{\text{ctx}} = S_{\text{GPR}} (128 \text{ B}) + S_{\text{FPU/AVX}} (2688 \text{ B}) + S_{\text{Control}} (64 \text{ B})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Virtual Memory & Page Table Reloading</h3>
                <p>Switching between threads of the same process is fast because they share the same address space. However, switching between two different processes requires reprogramming the Memory Management Unit (MMU) by writing the new process's Page Global Directory physical address into register CR3.</p>
                <p>Modifying CR3 flushes non-global entries in the Translation Lookaside Buffer (TLB). Immediately following the switch, the CPU experiences a flurry of TLB misses, forcing high-latency four-level page table walks in main memory to resolve virtual addresses.</p>
                <ul>
                    <li><strong>TLB Invalidation:</strong> Flushing address translation caches degrades instruction throughput for thousands of subsequent cycles.</li><li><strong>Process Context Identifiers (PCID):</strong> Modern x86 processors tag TLB entries with 12-bit PCID tags, preventing flushes on CR3 reloads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{process\_switch}} = T_{\text{save/restore}} + T_{\text{CR3\_write}} + \sum \text{TLB\_Miss\_Penalties}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Kernel Threads vs User-Level Green Threads</h3>
                <p>Thread models define the mapping between user-space execution abstractions and kernel schedulable entities. The 1:1 model maps every user thread directly to a kernel task. The kernel handles scheduling across multicore CPUs, but thread creation and synchronization require system calls.</p>
                <p>The M:N model (Green Threads, Go goroutines, Erlang actors) maps $M$ user threads onto $N$ kernel threads. Scheduling occurs entirely in user space via a runtime cooperative scheduler, enabling millions of concurrent threads with microsecond stack growth, though blocking I/O requires runtime interception.</p>
                <ul>
                    <li><strong>1:1 Model (Linux NPTL):</strong> True hardware parallelism across CPU cores with kernel preemption, at the cost of higher memory overhead.</li><li><strong>M:N Model (Go Goroutines):</strong> Lightweight 2KB initial stacks and sub-microsecond context switches without kernel syscalls.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Memory Per Thread: } M_{\text{goroutine}} \approx 2 \text{ KB} \ll M_{\text{pthread}} \approx 2\text{--}8 \text{ MB}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Context Switch Latency & TLB Invalidation Penalty Calculator</div>
            <div class="lab-subtitle">Calculate total execution latency during process vs thread switches, accounting for vector register saving and TLB cache invalidation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Switch Type (1=Thread, 2=Process without PCID)</span><span class="ctrl-val" id="processandthreadmanagement_l3_c1_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l3_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('processandthreadmanagement_l3_c1_val').innerText = this.value + ' mode'; updateLab_processandthreadmanagement_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>TLB Cold Miss Count</span><span class="ctrl-val" id="processandthreadmanagement_l3_c2_val">80 misses</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l3_c2" min="10" max="200" step="10" value="80" oninput="document.getElementById('processandthreadmanagement_l3_c2_val').innerText = this.value + ' misses'; updateLab_processandthreadmanagement_3();">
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
                <div class="ro-label">Total Switch Latency</div>
                <div class="ro-val" id="processandthreadmanagement_l3_r1">4,450 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Direct Cycles Consumed</div>
                <div class="ro-val" id="processandthreadmanagement_l3_r2">15,130 cyc</div>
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
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l3_q1">
            <div class="quiz-q-text">Why is a thread switch within the same process significantly cheaper than a full process switch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q1', 0)">A) Thread switches do not reload register CR3, avoiding TLB cache flushes and page table swaps</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q1', 1)">B) Threads do not use CPU registers</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q1', 2)">C) The operating system does not participate in thread switches</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q1', 3)">D) Threads run on optical interconnects without electrical resistance</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l3_q2">
            <div class="quiz-q-text">What CPU architectural feature preserves TLB translation entries across process switches without flushing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q2', 0)">A) Process Context Identifiers (PCID / ASID)</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q2', 1)">B) Dynamic Random Access Memory (DRAM)</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q2', 2)">C) Arithmetic Logic Unit (ALU)</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q2', 3)">D) Instruction Pre-fetch Queue</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l3_q3">
            <div class="quiz-q-text">What is the primary advantage of M:N user-space green threads (like Go goroutines) over 1:1 OS threads?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q3', 0)">A) Extremely tiny memory footprints (e.g., 2KB) and sub-microsecond user-space switches without invoking kernel syscalls</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q3', 1)">B) They completely eliminate the need for CPU silicon</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q3', 2)">C) They allow programs to bypass all computer security passwords</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l3_q3', 3)">D) They run faster than the physical speed of light</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Process and Thread Management Level 3 Certificate</h4>
            <p>Conferred for mastery of CPU context switching mechanics, register state preservation, CR3 page table swapping, and thread model architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsproc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: CPU SCHEDULING ALGORITHMS & POLICIES -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">CPU Scheduling Algorithms & Policies</div>
            <div class="level-subtitle">Deep-dive into multi-level feedback queues, scheduling metrics, and the Linux Completely Fair Scheduler (CFS).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Classic Scheduling Metrics & Algorithms</h3>
                <p>CPU schedulers must balance competing objectives: maximize CPU utilization, maximize throughput (jobs completed per hour), minimize turnaround time, minimize waiting time, and ensure minimal response time for interactive GUI applications.</p>
                <p>First-Come First-Served (FCFS) suffers from the Convoy Effect, where short tasks wait behind a massive CPU-bound calculation. Shortest Job First (SJF) is mathematically optimal for average waiting time but is impossible to implement perfectly because future burst times cannot be known in advance.</p>
                <ul>
                    <li><strong>Convoy Effect:</strong> Unpreempted long-running tasks causing queue backups and spiking latency for short interactive tasks.</li><li><strong>Round Robin (RR):</strong> Preemptive algorithm where tasks are dispatched in cyclic order with fixed time quanta.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\bar{T}_{\text{wait}} = \frac{1}{N} \sum_{i=1}^N (T_{\text{completion}, i} - T_{\text{arrival}, i} - T_{\text{burst}, i})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Multi-Level Feedback Queues (MLFQ)</h3>
                <p>Developed by Fernando Corbató, the Multi-Level Feedback Queue (MLFQ) learns process behavior dynamically without prior knowledge of burst times. It features multiple priority queues, each with distinct scheduling policies and time quanta.</p>
                <p>New jobs enter the highest priority queue with a short time quantum. If a job consumes its entire quantum without blocking for I/O, it is downgraded to a lower priority queue with a larger quantum. Interactive jobs that frequently yield the CPU for user input remain at high priority.</p>
                <ul>
                    <li><strong>Priority Demotion:</strong> CPU-bound tasks migrate down to larger quanta, preventing them from monopolizing the processor.</li><li><strong>Priority Boost (Aging):</strong> Periodically boosting all ready processes to the top queue eliminates starvation for low-priority batch jobs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Priority}(t) = f(\text{CPU\_Burst\_History}, \text{Waiting\_Time})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Linux Completely Fair Scheduler (CFS)</h3>
                <p>Since Linux 2.6.23, the standard desktop and server scheduler has been the Completely Fair Scheduler (CFS), engineered by Ingo Molnar. CFS models an 'ideal multi-tasking CPU' where $N$ processes run simultaneously, each receiving $1/N$ of processor power.</p>
                <p>CFS tracks the execution time of each task via virtual runtime (<code>vruntime</code>). Runnable tasks are organized in a self-balancing Red-Black Tree keyed on <code>vruntime</code>. The scheduler always picks the leftmost node (the task that has executed least). Tasks with lower nice values (higher priority) accumulate <code>vruntime</code> more slowly.</p>
                <ul>
                    <li><strong>Virtual Runtime ($vruntime$):</strong> Normalized metric tracking how much execution time a process has consumed.</li><li><strong>Red-Black Tree:</strong> $O(1)$ pick-next selection of the leftmost node and $O(\log N)$ re-insertion after quantum execution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$vruntime \mathrel{+}= \Delta t_{\text{exec}} \times \frac{\text{NICE\_0\_LOAD}}{\text{task\_weight}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Linux CFS Virtual Runtime & Scheduling Latency Simulator</div>
            <div class="lab-subtitle">Simulate virtual runtime progression and process selection in a self-balancing Red-Black tree across different nice priorities.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Task Priority (Nice Value)</span><span class="ctrl-val" id="processandthreadmanagement_l4_c1_val">0 nice</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l4_c1" min="-10" max="19" step="1" value="0" oninput="document.getElementById('processandthreadmanagement_l4_c1_val').innerText = this.value + ' nice'; updateLab_processandthreadmanagement_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Execution Duration (ms)</span><span class="ctrl-val" id="processandthreadmanagement_l4_c2_val">20 ms</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l4_c2" min="5" max="100" step="5" value="20" oninput="document.getElementById('processandthreadmanagement_l4_c2_val').innerText = this.value + ' ms'; updateLab_processandthreadmanagement_4();">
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
                <div class="ro-label">Calculated Task Weight</div>
                <div class="ro-val" id="processandthreadmanagement_l4_r1">1024 load</div>
            </div>            <div class="readout-item">
                <div class="ro-label">vruntime Increment</div>
                <div class="ro-val" id="processandthreadmanagement_l4_r2">20.0 ms</div>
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
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l4_q1">
            <div class="quiz-q-text">What data structure does the Linux Completely Fair Scheduler (CFS) use to maintain runnable tasks ordered by vruntime?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q1', 0)">A) Self-balancing Red-Black Tree</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q1', 1)">B) Single-ended FIFO queue</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q1', 2)">C) Unsorted linked list</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q1', 3)">D) Hash table with MD5 keys</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l4_q2">
            <div class="quiz-q-text">In the Linux CFS scheduler, how does a task with a negative nice value (higher priority) accumulate vruntime compared to normal tasks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q2', 0)">A) It accumulates vruntime more slowly, allowing it to execute more frequently and for longer periods</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q2', 1)">B) It accumulates vruntime twice as fast, forcing it to stop immediately</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q2', 2)">C) Its vruntime becomes zero permanently</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q2', 3)">D) Negative nice values are ignored by the kernel</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l4_q3">
            <div class="quiz-q-text">How does a Multi-Level Feedback Queue (MLFQ) prevent low-priority batch jobs from starving indefinitely?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q3', 0)">A) By periodically boosting all jobs to the highest priority queue (Priority Boost / Aging)</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q3', 1)">B) By terminating long-running processes after 10 seconds</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q3', 2)">C) By allocating all CPU power to a single thread</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l4_q3', 3)">D) By disabling hardware timer interrupts</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Process and Thread Management Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of CPU scheduling algorithms, Multi-Level Feedback Queues, CFS virtual runtime physics, and Red-Black tree dispatch.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsproc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CONCURRENCY, SYNCHRONIZATION & DEADLOCKS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Concurrency, Synchronization & Deadlocks</div>
            <div class="level-subtitle">Master critical sections, mutexes, spinlocks, Read-Copy-Update (RCU), and the four Coffman deadlock conditions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Race Conditions & Hardware Atomic Primitives</h3>
                <p>When two threads simultaneously execute <code>counter++</code>, the assembly code performs three operations: load memory into register, increment register, and store register back to memory. If a context switch occurs mid-sequence, one increment is lost—a catastrophic race condition.</p>
                <p>CPUs prevent race conditions via hardware atomic instructions: Compare-And-Swap (<code>CMPXCHG</code> on x86) and Load-Linked/Store-Conditional (<code>LL/SC</code> on ARM). These instructions lock cache lines at the L1/L2 cache coherency protocol level (MESI), guaranteeing indivisible execution across cores.</p>
                <ul>
                    <li><strong>Critical Section:</strong> A region of code accessing shared resources that must not be accessed concurrently by more than one thread.</li><li><strong>Compare-And-Swap (CAS):</strong> Atomically updates a memory location from old value $A$ to new value $B$ if and only if its current value equals $A$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CAS}(\&V, A, B): \quad \text{if } (*V == A) \{ *V = B; \text{ return true}; \} \text{ else } \{ \text{return false}; \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Mutexes, Spinlocks, Semaphores & RCU</h3>
                <p>Operating systems provide various synchronization primitives. A spinlock repeatedly polls an atomic flag in a tight loop; it is ideal for ultra-short critical sections in interrupt handlers where sleeping is forbidden. A mutex (mutual exclusion lock) puts contending threads to sleep via the <code>futex</code> (fast userspace mutex) system call.</p>
                <p>Read-Copy-Update (RCU) is an advanced synchronization mechanism widely used in the Linux kernel. Readers access shared data lock-free with zero overhead. Writers allocate a copy of the data, update the copy, atomically swap the pointer, and defer freeing the old memory until all existing readers complete a 'grace period'.</p>
                <ul>
                    <li><strong>Spinlock vs Mutex:</strong> Spinlocks burn CPU cycles waiting; mutexes yield the processor and sleep in a kernel wait queue.</li><li><strong>RCU Read Lock:</strong> Completely lockless read operations that scale linearly across thousands of multicore processors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RCU Overhead: } T_{\text{read}} = \mathcal{O}(1) \quad (\text{Zero Bus Locking, Zero Atomic Instructions})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Deadlocks & The Four Coffman Conditions</h3>
                <p>A deadlock occurs when a set of threads are blocked because each holds a resource and waits for another resource held by another thread in the set. In 1971, Edward Coffman Jr. proved that a deadlock can arise if and only if four conditions hold simultaneously.</p>
                <p>The conditions are: 1. Mutual Exclusion (resources cannot be shared); 2. Hold and Wait (threads hold resources while requesting others); 3. No Preemption (resources cannot be forcibly confiscated); 4. Circular Wait (a circular chain of threads waiting for each other). Breaking any single condition prevents deadlocks completely.</p>
                <ul>
                    <li><strong>Resource Hierarchy Solution:</strong> Enforce a strict global lock ordering; threads must acquire locks in strictly increasing numerical order.</li><li><strong>Banker's Algorithm:</strong> Dijkstra's deadlock avoidance algorithm granting resource requests only if the resulting state remains safe.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Deadlock} \iff \text{MutualExclusion} \land \text{HoldAndWait} \land \text{NoPreemption} \land \text{CircularWait}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Deadlock Resource Allocation Graph & Lock Ordering Simulator</div>
            <div class="lab-subtitle">Detect circular wait conditions in resource allocation graphs and observe how strict lock ordering eliminates deadlocks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Lock Acquisition Strategy (1=Strict Order, 2=Arbitrary)</span><span class="ctrl-val" id="processandthreadmanagement_l5_c1_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l5_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('processandthreadmanagement_l5_c1_val').innerText = this.value + ' mode'; updateLab_processandthreadmanagement_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contending Threads Count</span><span class="ctrl-val" id="processandthreadmanagement_l5_c2_val">4 threads</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l5_c2" min="2" max="16" step="1" value="4" oninput="document.getElementById('processandthreadmanagement_l5_c2_val').innerText = this.value + ' threads'; updateLab_processandthreadmanagement_5();">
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
                <div class="ro-label">Circular Wait Status</div>
                <div class="ro-val" id="processandthreadmanagement_l5_r1">Cycle Detected (Deadlock)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Deadlock Probability</div>
                <div class="ro-val" id="processandthreadmanagement_l5_r2">75.0 %</div>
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
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l5_q1">
            <div class="quiz-q-text">Which of the following is NOT one of the four necessary Coffman conditions for a deadlock to occur?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q1', 0)">A) High clock frequency</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q1', 1)">B) Mutual exclusion</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q1', 2)">C) Hold and wait</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q1', 3)">D) Circular wait</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l5_q2">
            <div class="quiz-q-text">How does Read-Copy-Update (RCU) achieve near-zero synchronization overhead for reading threads in the Linux kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q2', 0)">A) Readers execute without taking any locks or modifying shared memory, while writers update a copy and wait for a grace period before reclaiming old memory</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q2', 1)">B) By turning off all CPU cores while reading</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q2', 2)">C) By forbidding writers from ever modifying data</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q2', 3)">D) By writing all data into text files on disk</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l5_q3">
            <div class="quiz-q-text">Why must an interrupt service routine (ISR) never acquire a sleeping mutex?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q3', 0)">A) ISRs run in an interrupt context without a schedulable task backing; putting an ISR to sleep panics the kernel or causes a hard lockup</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q3', 1)">B) ISRs do not have access to RAM</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q3', 2)">C) Mutexes only work in Python programs</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l5_q3', 3)">D) Hardware interrupts run exclusively on the GPU</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Process and Thread Management Master's M.S. Certificate</h4>
            <p>Conferred for advanced mastery of concurrency synchronization, atomic hardware primitives, lockless RCU, and Coffman deadlock avoidance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsproc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: REAL-TIME & MULTICORE MULTIPROCESSOR SCHEDULING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Real-Time & Multicore Multiprocessor Scheduling</div>
            <div class="level-subtitle">Evaluate Rate Monotonic Scheduling (RMS), Earliest Deadline First (EDF), and NUMA cache-affinity work stealing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Deterministic Real-Time Scheduling (RMS & EDF)</h3>
                <p>In safety-critical avionics and automotive control units, tasks have hard real-time deadlines. Missing a deadline by a few milliseconds can cause flight surface flutter or airbag deployment failure. Real-time schedulers provide mathematical guarantees that all deadlines will be met.</p>
                <p>Rate Monotonic Scheduling (RMS) assigns static priorities inversely proportional to task periods (shorter period = higher priority). C.L. Liu and James Layland proved that an $N$-task periodic system is guaranteed schedulable under RMS if CPU utilization $U \le N(2^{1/N} - 1)$, asymptotically approaching $\ln 2 \approx 69.3\%$. Earliest Deadline First (EDF) is dynamic and achieves 100% theoretical utilization.</p>
                <ul>
                    <li><strong>Liu-Layland Bound:</strong> Static priority utilization threshold guaranteeing zero missed deadlines under RMS.</li><li><strong>EDF Dynamic Scheduling:</strong> Tasks with closest absolute deadlines get highest priority, achieving up to 100% utilization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$U = \sum_{i=1}^N \frac{C_i}{T_i} \le N(2^{1/N} - 1) \quad (\lim_{N \to \infty} U_{\text{RMS}} = \ln 2 \approx 0.693)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Multiprocessor Work Stealing & Cache Affinity</h3>
                <p>In Symmetric Multiprocessing (SMP) systems with 64 to 256 cores, a single global runqueue becomes a catastrophic synchronization bottleneck as all cores contend for a single lock. Modern schedulers maintain per-core runqueues.</p>
                <p>To balance load across cores, idle processors execute work-stealing algorithms, reaching into the double-ended queues (deques) of busy sibling cores. The scheduler balances work stealing against Cache Affinity, keeping threads on the same CPU to prevent cold L1/L2 cache penalty reloads.</p>
                <ul>
                    <li><strong>Per-Core Runqueues:</strong> Eliminates global lock contention, enabling linear scaling across hundreds of CPU cores.</li><li><strong>Work Stealing (Cilk):</strong> Idle cores steal tasks from the tail of busy cores' deques, minimizing lock conflict with local owners.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Efficiency } \eta = \frac{T_{\text{local\_hit}}}{T_{\text{steal\_miss\_penalty}}} \approx \frac{4 \text{ cycles}}{120 \text{ cycles}} = 0.033$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>NUMA-Aware Scheduling & Memory Locality</h3>
                <p>In enterprise dual-socket server systems, memory is partitioned across Non-Uniform Memory Access (NUMA) nodes. A CPU accessing RAM directly wired to its own socket enjoys 80ns latency, while accessing RAM wired to the other socket over an interconnect (UPI / Infinity Fabric) incurs 160ns latency.</p>
                <p>NUMA-aware operating system schedulers group related threads and their allocated memory pages onto the same NUMA node. Schedulers periodically scan task page access patterns, automatically migrating memory pages closer to the CPU core executing the dominant thread.</p>
                <ul>
                    <li><strong>NUMA Distance Matrix:</strong> Hardware ACPI SLIT table defining relative latencies between processor nodes and memory banks.</li><li><strong>Automatic NUMA Balancing:</strong> Kernel periodically marks pages unmapped to trap faults and migrate remote pages locally.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{memory\_access}} = T_{\text{local}} \cdot (1 - \rho_{\text{remote}}) + T_{\text{remote}} \cdot \rho_{\text{remote}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Multicore Work Stealing & NUMA Locality Simulator</div>
            <div class="lab-subtitle">Simulate CPU core utilization, cross-socket NUMA interconnect traffic, and task execution throughput under work stealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Socket Core Count</span><span class="ctrl-val" id="processandthreadmanagement_l6_c1_val">32 cores</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l6_c1" min="8" max="128" step="8" value="32" oninput="document.getElementById('processandthreadmanagement_l6_c1_val').innerText = this.value + ' cores'; updateLab_processandthreadmanagement_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cross-NUMA Steal Probability (%)</span><span class="ctrl-val" id="processandthreadmanagement_l6_c2_val">15 %</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l6_c2" min="0" max="50" step="5" value="15" oninput="document.getElementById('processandthreadmanagement_l6_c2_val').innerText = this.value + ' %'; updateLab_processandthreadmanagement_6();">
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
                <div class="ro-label">Average Memory Access Latency</div>
                <div class="ro-val" id="processandthreadmanagement_l6_r1">92.0 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Multicore Speedup</div>
                <div class="ro-val" id="processandthreadmanagement_l6_r2">28.4x</div>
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
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l6_q1">
            <div class="quiz-q-text">What is the asymptotic maximum CPU utilization bound guaranteed by Rate Monotonic Scheduling (RMS) for an arbitrary number of periodic tasks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q1', 0)">A) ln(2) ≈ 69.3%</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q1', 1)">B) 100.0%</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q1', 2)">C) 50.0%</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q1', 3)">D) 10.0%</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l6_q2">
            <div class="quiz-q-text">Why do modern multicore operating systems use per-core runqueues instead of a single shared global runqueue?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q2', 0)">A) To eliminate central lock contention that severely degrades performance when hundreds of cores attempt to dispatch tasks</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q2', 1)">B) Because CPUs cannot read each other's memory</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q2', 2)">C) To prevent the computer from overheating when idle</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q2', 3)">D) To allow users to run multiple operating systems simultaneously</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l6_q3">
            <div class="quiz-q-text">In a NUMA server, what occurs when a thread running on Socket 0 accesses physical memory attached to Socket 1?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q3', 0)">A) Memory requests traverse the high-speed inter-socket interconnect (UPI/Infinity Fabric), incurring roughly 2x higher latency</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q3', 1)">B) The operating system crashes with a kernel panic immediately</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q3', 2)">C) The data is converted to analog audio signals</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l6_q3', 3)">D) The memory access is redirected to the cloud</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Process and Thread Management Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of hard real-time scheduling mathematics, multicore work-stealing queues, and NUMA memory locality.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsproc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS & HETEROGENEOUS TASK ORCHESTRATION -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous & Heterogeneous Task Orchestration</div>
            <div class="level-subtitle">Architect microsecond-scale task schedulers, Energy-Aware Scheduling (EAS), and AI-driven thread placement.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Microsecond-Scale Scheduling & Scheduler Bypass</h3>
                <p>Traditional OS schedulers operate on millisecond timescales, which is acceptable for human typing or video playback. However, modern flash NVMe storage and sub-10-microsecond network RDMA requests make traditional 5-millisecond scheduling quanta an eternity.</p>
                <p>Microsecond-scale computing eliminates scheduler overhead through kernel-bypass polling, userspace task runtimes (e.g., Google's GhOSt, Shenango), and dedicated core spinning. Operating systems dynamically switch between interrupt-driven sleeping and spin-polling based on traffic arrival distributions.</p>
                <ul>
                    <li><strong>GhOSt Architecture:</strong> Custom user-space scheduling policies plugged directly into the Linux kernel via shared memory ring buffers.</li><li><strong>Microsecond Tail Latency:</strong> Preventing tail latency amplification where 99.9th percentile requests wait on kernel scheduling queues.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{tail}} \le 10\,\mu\text{s} \quad (\text{Sub-Microsecond SLA Enforcement})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Energy-Aware Scheduling (EAS) on big.LITTLE / DynamIQ</h3>
                <p>Modern mobile and edge processors integrate heterogeneous cores: ultra-efficient 'LITTLE' cores for background tasks and high-performance 'big' cores for compute-heavy bursts. The Energy-Aware Scheduler (EAS) introduces an Energy Model (EM) into the kernel.</p>
                <p>When placing a runnable task, EAS estimates the energy delta of running on every possible core: $\Delta E = E_{\text{after}} - E_{\text{before}}$. If a task can complete within its deadline on an efficiency core with minimal energy, EAS places it there, saving up to 40% battery life.</p>
                <ul>
                    <li><strong>Energy Model (EM):</strong> Mathematical table of power consumption across CPU capacity states and frequency steps.</li><li><strong>Capacity-Aware Placement:</strong> Schedutil governor coupling frequency scaling directly to task placement decisions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Target Core } c^* = \arg\min_{c \in \text{Cores}} \Delta E(c) \quad \text{s.t.} \quad \text{Cap}(c) \ge \text{Util}(T)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous AI Thread Orchestration & Fellow Honors</h3>
                <p>Exascale supercomputers and hyperscale cloud clusters run millions of diverse microservices simultaneously. Autonomous operating systems deploy reinforcement learning agents that observe CPU cache miss rates, thermal gradients, interconnect congestion, and power limits in real time.</p>
                <p>The autonomous scheduler continuously tunes scheduling parameters: dynamically adjusting time quanta, migrating threads to optimize thermal uniformity, and creating dedicated zero-jitter execution lanes for critical machine learning inference models.</p>
                <ul>
                    <li><strong>Reinforcement Learning Placement:</strong> Neural policy networks discovering non-intuitive scheduling heuristics superior to static rules.</li><li><strong>Zero-Jitter Core Shielding:</strong> Isolating real-time cores from OS background housekeeping, RCU callbacks, and timer interrupts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\pi^*(a \mid s) = \arg\max_\pi \mathbb{E} \left[ \sum_{t=0}^\infty \gamma^t R(s_t, a_t) \right] \quad (R = \text{Throughput} - \lambda \cdot \text{Energy})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Energy-Aware Scheduling (EAS) Power vs Latency Optimizer</div>
            <div class="lab-subtitle">Simulate energy consumption and completion latency when assigning workloads across heterogeneous big vs LITTLE CPU cores.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Core Type (1=LITTLE Efficiency, 2=big Performance)</span><span class="ctrl-val" id="processandthreadmanagement_l7_c1_val">1 core</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l7_c1" min="1" max="2" step="1" value="1" oninput="document.getElementById('processandthreadmanagement_l7_c1_val').innerText = this.value + ' core'; updateLab_processandthreadmanagement_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Task Workload Intensity (MFLOP)</span><span class="ctrl-val" id="processandthreadmanagement_l7_c2_val">300 MFLOP</span></div>
                    <input type="range" class="ctrl-slider" id="processandthreadmanagement_l7_c2" min="50" max="1000" step="50" value="300" oninput="document.getElementById('processandthreadmanagement_l7_c2_val').innerText = this.value + ' MFLOP'; updateLab_processandthreadmanagement_7();">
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
                <div class="ro-label">Energy Consumed</div>
                <div class="ro-val" id="processandthreadmanagement_l7_r1">45.0 mJ</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Execution Latency</div>
                <div class="ro-val" id="processandthreadmanagement_l7_r2">150.0 ms</div>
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
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l7_q1">
            <div class="quiz-q-text">What is the primary objective of the Energy-Aware Scheduler (EAS) in modern mobile operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q1', 0)">A) To evaluate the mathematical energy cost across heterogeneous CPU cores and place tasks on the most power-efficient core that meets deadlines</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q1', 1)">B) To turn off the battery when the phone is in use</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q1', 2)">C) To force all applications to execute on big cores at maximum clock speed</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q1', 3)">D) To prevent user applications from accessing the internet</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l7_q2">
            <div class="quiz-q-text">Why is microsecond-scale scheduling critical for high-performance cloud data centers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q2', 0)">A) Because NVMe flash storage and network RDMA operations complete in microseconds; millisecond scheduling delays destroy application tail latency</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q2', 1)">B) Because microsecond scheduling makes computer screens brighter</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q2', 2)">C) Because modern CPUs can only run for a few microseconds before melting</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q2', 3)">D) Because all software programs have fewer than 10 lines of code</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-processandthreadmanagement_l7_q3">
            <div class="quiz-q-text">How does zero-jitter core shielding benefit real-time and machine learning inference workloads?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q3', 0)">A) It isolates designated CPU cores from timer ticks, RCU callbacks, and OS interruptions, providing 100% deterministic compute</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q3', 1)">B) It lowers the CPU temperature below absolute zero</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q3', 2)">C) It turns off memory protection to make code run instantly</button>                <button class="quiz-option" onclick="checkQuiz('processandthreadmanagement_l7_q3', 3)">D) It converts digital CPU logic into quantum superposition states</button>
            </div>
            <div class="quiz-explanation" id="exp-processandthreadmanagement_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Process and Thread Management Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to microsecond scheduling architectures, Energy-Aware Scheduling, and autonomous orchestration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsproc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Process Scheduling & Concurrency Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PROC-L1-00000000-VERIFIED</div>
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
    "processandthreadmanagement_l1_q1": {
        "correct": 0,
        "exp": "A program is static bytes in non-volatile storage; when loaded into memory with an allocated address space and registers, it becomes an active process."
    },
    "processandthreadmanagement_l1_q2": {
        "correct": 0,
        "exp": "Threads within a common process share heap memory, global variables, and OS resources, while keeping private stacks and register sets."
    },
    "processandthreadmanagement_l1_q3": {
        "correct": 0,
        "exp": "Preemptive time-slicing rapidly interleaves slices of processor execution time among active threads, giving the user seamless concurrency."
    },
    "processandthreadmanagement_l2_q1": {
        "correct": 0,
        "exp": "A process in the Ready state has all prerequisites satisfied and is merely waiting for the CPU scheduler; a Waiting process is blocked on external events."
    },
    "processandthreadmanagement_l2_q2": {
        "correct": 0,
        "exp": "The PCB (task_struct) contains all accounting, scheduling, memory, and register information required to manage an execution thread."
    },
    "processandthreadmanagement_l2_q3": {
        "correct": 0,
        "exp": "CoW avoids expensive full memory duplication by mapping parent pages read-only; new physical frames are allocated only on write faults."
    },
    "processandthreadmanagement_l3_q1": {
        "correct": 0,
        "exp": "Because threads share the identical virtual address space, the MMU page table base register (CR3) remains unchanged, preserving TLB cache contents."
    },
    "processandthreadmanagement_l3_q2": {
        "correct": 0,
        "exp": "PCID (x86) and ASID (ARM) tag TLB entries with process IDs, allowing entries from multiple processes to coexist in the TLB simultaneously."
    },
    "processandthreadmanagement_l3_q3": {
        "correct": 0,
        "exp": "Green threads multiplex thousands of tasks over few OS threads using lightweight stack allocation and in-user-space cooperative scheduling."
    },
    "processandthreadmanagement_l4_q1": {
        "correct": 0,
        "exp": "CFS uses a red-black tree keyed on vruntime; selecting the leftmost task takes O(1) time and tree re-insertion takes O(log N)."
    },
    "processandthreadmanagement_l4_q2": {
        "correct": 0,
        "exp": "Higher priority tasks have larger weights; because $\\Delta vruntime = \\Delta t \\times (1024 / weight)$, high-weight tasks advance vruntime slower."
    },
    "processandthreadmanagement_l4_q3": {
        "correct": 0,
        "exp": "MLFQ incorporates an aging/priority-boost rule that periodically moves all tasks back to the top queue, ensuring starved jobs get CPU time."
    },
    "processandthreadmanagement_l5_q1": {
        "correct": 0,
        "exp": "The four Coffman conditions are Mutual Exclusion, Hold and Wait, No Preemption, and Circular Wait; clock speed is completely unrelated."
    },
    "processandthreadmanagement_l5_q2": {
        "correct": 0,
        "exp": "RCU allows concurrent lock-free reads while deferring memory reclamation until all readers finish their grace period."
    },
    "processandthreadmanagement_l5_q3": {
        "correct": 0,
        "exp": "Interrupt handlers cannot block or sleep because there is no thread context to switch away from; they must use non-sleeping spinlocks."
    },
    "processandthreadmanagement_l6_q1": {
        "correct": 0,
        "exp": "The Liu-Layland bound establishes that any periodic task set with total utilization $U \\le \\ln(2) \\approx 69.3\\%$ is guaranteed to meet all deadlines under RMS."
    },
    "processandthreadmanagement_l6_q2": {
        "correct": 0,
        "exp": "A single global runqueue requires a central lock that becomes a massive bottleneck on multicore chips; per-core queues enable parallel scheduling."
    },
    "processandthreadmanagement_l6_q3": {
        "correct": 0,
        "exp": "Remote NUMA accesses must traverse point-to-point inter-socket fabrics, doubling latency compared to local memory channels."
    },
    "processandthreadmanagement_l7_q1": {
        "correct": 0,
        "exp": "EAS uses an internal Energy Model to place tasks on the core (big vs LITTLE) that minimizes overall system energy while satisfying performance requirements."
    },
    "processandthreadmanagement_l7_q2": {
        "correct": 0,
        "exp": "Hardware I/O now operates at microsecond speeds; traditional millisecond scheduling introduces massive queuing delays and tail latency amplification."
    },
    "processandthreadmanagement_l7_q3": {
        "correct": 0,
        "exp": "Core shielding offloads kernel housekeeping, softirqs, and timer interrupts away from dedicated cores, guaranteeing zero interruption."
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
        "title": "Process and Thread Management Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of programs, processes, threads, and time-slicing concurrency mechanics."
    },
    "2": {
        "title": "Process and Thread Management Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for mastery of the 5-state process model, PCB task structures, fork/execve lifecycle, and Copy-on-Write memory mechanics."
    },
    "3": {
        "title": "Process and Thread Management Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of CPU context switching mechanics, register state preservation, CR3 page table swapping, and thread model architectures."
    },
    "4": {
        "title": "Process and Thread Management Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of CPU scheduling algorithms, Multi-Level Feedback Queues, CFS virtual runtime physics, and Red-Black tree dispatch."
    },
    "5": {
        "title": "Process and Thread Management Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of concurrency synchronization, atomic hardware primitives, lockless RCU, and Coffman deadlock avoidance."
    },
    "6": {
        "title": "Process and Thread Management Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of hard real-time scheduling mathematics, multicore work-stealing queues, and NUMA memory locality."
    },
    "7": {
        "title": "Process and Thread Management Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to microsecond scheduling architectures, Energy-Aware Scheduling, and autonomous orchestration."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsproc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PROC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_processandthreadmanagement_1() {

                    var th = parseFloat(document.getElementById('processandthreadmanagement_l1_c1').value);
                    var q = parseFloat(document.getElementById('processandthreadmanagement_l1_c2').value);
                    var totalPeriod = (th * q).toFixed(1);
                    var switchOverheadMs = 0.01;
                    var ratio = ((switchOverheadMs / q) * 100).toFixed(2);
                    document.getElementById('processandthreadmanagement_l1_r1').innerText = totalPeriod + ' ms';
                    document.getElementById('processandthreadmanagement_l1_r2').innerText = ratio + ' %';
                
}
function updateLab_processandthreadmanagement_2() {

                    var parentMb = parseFloat(document.getElementById('processandthreadmanagement_l2_c1').value);
                    var dirtyPct = parseFloat(document.getElementById('processandthreadmanagement_l2_c2').value);
                    var dirtyMb = parentMb * (dirtyPct / 100);
                    var totalCowMb = (parentMb + dirtyMb).toFixed(1);
                    var deepCopyMb = parentMb * 2;
                    var savedMb = (deepCopyMb - totalCowMb).toFixed(1);
                    document.getElementById('processandthreadmanagement_l2_r1').innerText = totalCowMb + ' MB';
                    document.getElementById('processandthreadmanagement_l2_r2').innerText = savedMb + ' MB Saved';
                
}
function updateLab_processandthreadmanagement_3() {

                    var mode = parseInt(document.getElementById('processandthreadmanagement_l3_c1').value, 10);
                    var misses = parseFloat(document.getElementById('processandthreadmanagement_l3_c2').value);
                    var cpuGhz = 3.4;
                    var baseCycles = mode === 1 ? 450 : 1800;
                    var tlbPenaltyCycles = mode === 1 ? 0 : (misses * 150);
                    var totalCycles = baseCycles + tlbPenaltyCycles;
                    var ns = (totalCycles / cpuGhz).toFixed(0);
                    document.getElementById('processandthreadmanagement_l3_r1').innerText = Number(ns).toLocaleString() + ' ns';
                    document.getElementById('processandthreadmanagement_l3_r2').innerText = totalCycles.toLocaleString() + ' cyc (' + (mode === 1 ? 'Thread' : 'Process') + ')';
                
}
function updateLab_processandthreadmanagement_4() {

                    var nice = parseInt(document.getElementById('processandthreadmanagement_l4_c1').value, 10);
                    var dt = parseFloat(document.getElementById('processandthreadmanagement_l4_c2').value);
                    var weights = {
                        "-10": 9548, "-9": 7620, "-8": 6100, "-7": 4904, "-6": 3906,
                        "-5": 3121, "-4": 2501, "-3": 1991, "-2": 1586, "-1": 1277,
                        "0": 1024, "1": 820, "2": 655, "3": 526, "4": 423,
                        "5": 335, "6": 272, "7": 215, "8": 172, "9": 137,
                        "10": 110, "11": 87, "12": 70, "13": 56, "14": 45,
                        "15": 36, "16": 29, "17": 23, "18": 18, "19": 15
                    };
                    var w = weights[nice.toString()] || 1024;
                    var vruntimeDelta = (dt * (1024 / w)).toFixed(2);
                    document.getElementById('processandthreadmanagement_l4_r1').innerText = w + ' load';
                    document.getElementById('processandthreadmanagement_l4_r2').innerText = vruntimeDelta + ' ms (vruntime)';
                
}
function updateLab_processandthreadmanagement_5() {

                    var mode = parseInt(document.getElementById('processandthreadmanagement_l5_c1').value, 10);
                    var n = parseFloat(document.getElementById('processandthreadmanagement_l5_c2').value);
                    if (mode === 1) {
                        document.getElementById('processandthreadmanagement_l5_r1').innerText = 'DAG Verified (Safe)';
                        document.getElementById('processandthreadmanagement_l5_r2').innerText = '0.0 % (Deadlock Free)';
                    } else {
                        var prob = (100 - (100 / Math.pow(1.5, n - 1))).toFixed(1);
                        document.getElementById('processandthreadmanagement_l5_r1').innerText = 'Cycle Detected (Deadlock Hazard)';
                        document.getElementById('processandthreadmanagement_l5_r2').innerText = prob + ' % Risk';
                    }
                
}
function updateLab_processandthreadmanagement_6() {

                    var cores = parseFloat(document.getElementById('processandthreadmanagement_l6_c1').value);
                    var stealPct = parseFloat(document.getElementById('processandthreadmanagement_l6_c2').value);
                    var localLat = 80;
                    var remoteLat = 160;
                    var avgLat = (localLat * (1 - stealPct/100) + remoteLat * (stealPct/100)).toFixed(1);
                    var speedup = (cores * (1 - (stealPct / 100) * 0.75)).toFixed(1);
                    document.getElementById('processandthreadmanagement_l6_r1').innerText = avgLat + ' ns';
                    document.getElementById('processandthreadmanagement_l6_r2').innerText = speedup + 'x Realized';
                
}
function updateLab_processandthreadmanagement_7() {

                    var type = parseInt(document.getElementById('processandthreadmanagement_l7_c1').value, 10);
                    var work = parseFloat(document.getElementById('processandthreadmanagement_l7_c2').value);
                    var powerMw = type === 1 ? 300 : 2400;
                    var speed = type === 1 ? 2.0 : 8.0;
                    var latencyMs = (work / speed).toFixed(1);
                    var energyMj = ((powerMw * (latencyMs / 1000))).toFixed(1);
                    document.getElementById('processandthreadmanagement_l7_r1').innerText = energyMj + ' mJ (' + (type === 1 ? 'LITTLE' : 'big') + ')';
                    document.getElementById('processandthreadmanagement_l7_r2').innerText = latencyMs + ' ms';
                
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
    updateLab_processandthreadmanagement_1();
    updateLab_processandthreadmanagement_2();
    updateLab_processandthreadmanagement_3();
    updateLab_processandthreadmanagement_4();
    updateLab_processandthreadmanagement_5();
    updateLab_processandthreadmanagement_6();
    updateLab_processandthreadmanagement_7();
    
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
