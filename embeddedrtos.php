<?php
// CFS Embedded and Real-Time Systems
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Embedded and Real-Time Systems | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Embedded and Real-Time Systems: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The definitive masterclass in embedded and hard real-time operating systems: bare-metal vs RTOS, deterministic scheduling, Rate-Monotonic Scheduling (RMS), Earliest Deadline First (EDF), Priority Inversion and Priority Ceiling Protocol (PCP), FreeRTOS, Zephyr RTOS, hardware timers, ISR latency, zero-copy IPC, memory protection (MPU vs MMU), ISO 26262 ASIL-D, and DO-178C avionics certification.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/embeddedrtos.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Embedded and Real-Time Systems | CFS Masterclasses">
    <meta property="og:description" content="The definitive masterclass in embedded and hard real-time operating systems: bare-metal vs RTOS, deterministic scheduling, Rate-Monotonic Scheduling (RMS), Earliest Deadline First (EDF), Priority Inversion and Priority Ceiling Protocol (PCP), FreeRTOS, Zephyr RTOS, hardware timers, ISR latency, zero-copy IPC, memory protection (MPU vs MMU), ISO 26262 ASIL-D, and DO-178C avionics certification.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/embeddedrtos.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=4">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/embeddedrtos.php" style="color: #76b900; font-weight: 700;">Embedded and Real-Time Systems <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Microcontrollers & Bare Metal to FreeRTOS, Zephyr, Rate-Monotonic, Priority Inversion & Safety SIL-4
    </div>
    <h1>Embedded and Real-Time Systems</h1>
    <p>The definitive masterclass in embedded and hard real-time operating systems: bare-metal vs RTOS, deterministic scheduling, Rate-Monotonic Scheduling (RMS), Earliest Deadline First (EDF), Priority Inversion and Priority Ceiling Protocol (PCP), FreeRTOS, Zephyr RTOS, hardware timers, ISR latency, zero-copy IPC, memory protection (MPU vs MMU), ISO 26262 ASIL-D, and DO-178C avionics certification.</p>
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

<!-- LEVEL 1: WHAT IS AN EMBEDDED SYSTEM AND RTOS? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What is an Embedded System and RTOS?</div>
            <div class="level-subtitle">Grasp microcontrollers, bare-metal super-loops, real-time deadlines, and the fundamental distinction between general-purpose OS and RTOS.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Microcontrollers vs Microprocessors</h3>
                <p>Embedded systems are specialized computers engineered to perform dedicated tasks within larger mechanical or electrical systems (automotive engine controllers, medical pacemakers, smart thermostats, industrial robots). Unlike general-purpose PCs, embedded systems are powered by Microcontroller Units (MCUs).</p>
                <p>An MCU integrates the CPU core, small static RAM (SRAM, 16KB to 1MB), non-volatile Flash memory (64KB to 4MB), and hardware peripheral controllers (GPIO, SPI, I2C, CAN, UART, ADC) onto a single silicon die. Bare-metal firmware executes directly on the bare silicon without an operating system: <code>void main() { setup(); while(1) { loop(); } }</code>.</p>
                <ul>
                    <li><strong>Single-Die Silicon:</strong> CPU, RAM, flash, and peripherals fabricated together to slash cost and power.</li><li><strong>Resource Constraints:</strong> Memory measured in kilobytes rather than gigabytes; milliwatt power budgets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MCU} = \text{CPU} + \text{SRAM (KB)} + \text{Flash (MB)} + \text{Peripherals (GPIO, SPI, CAN)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Hard vs Soft Real-Time Deadlines</h3>
                <p>A critical misconception is that a Real-Time Operating System (RTOS) is simply 'faster' than a general-purpose operating system. Real-time computing is NOT about average execution speed; it is about Determinism: mathematically guaranteeing that a task completes before its Deadline.</p>
                <p>In Hard Real-Time systems, missing a single deadline constitutes catastrophic system failure with potential loss of life (e.g., an automotive airbag deployment sensor must fire within 15 milliseconds of collision impact). In Soft Real-Time systems, missing a deadline merely degrades user quality (e.g., dropping a video frame during streaming playback).</p>
                <ul>
                    <li><strong>Hard Real-Time:</strong> $T_{\text{response}} \le D_{\text{deadline}}$ strictly enforced; missing deadline = catastrophic failure.</li><li><strong>Soft Real-Time:</strong> Occasional deadline misses tolerated with degraded Quality of Service (QoS).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hard Real-Time Utility: } U(t) = \begin{cases} 1 & \text{if } t \le D \\ -\infty & \text{if } t > D \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>General-Purpose OS vs Real-Time OS</h3>
                <p>General-Purpose Operating Systems (GPOS: Linux, Windows, macOS) are optimized for Average Throughput and User Fairness. A GPOS scheduler allows threads to be descheduled, queues interrupts, and uses virtual memory paging—all of which introduce non-deterministic latency spikes ranging from milliseconds to seconds.</p>
                <p>In contrast, a Real-Time Operating System (RTOS: FreeRTOS, Zephyr, VxWorks, QNX) is designed for Worst-Case Execution Time (WCET). An RTOS eliminates virtual memory paging, uses strict priority-preemptive schedulers, and guarantees sub-microsecond interrupt latencies under all operating conditions.</p>
                <ul>
                    <li><strong>GPOS Metric:</strong> Maximizing average tasks completed per second; unpredictable tail latency.</li><li><strong>RTOS Metric:</strong> Minimizing and bounding the Worst-Case Execution Time ($T_{\text{WCET}}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{latency\_GPOS\_max}} \approx 10\text{--}500 \text{ ms} \quad \gg \quad T_{\text{latency\_RTOS\_max}} \le 2.5 \,\mu\text{s}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Hard vs Soft Real-Time Airbag Deployment Simulator</div>
            <div class="lab-subtitle">Simulate vehicle crash deceleration sensor events and observe reaction latencies comparing a general-purpose OS vs a deterministic hard real-time RTOS.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating System Architecture (1=General-Purpose Linux/Windows, 2=Deterministic Hard Real-Time RTOS)</span><span class="ctrl-val" id="embeddedrtos_l1_c1_val">2 os</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l1_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('embeddedrtos_l1_c1_val').innerText = this.value + ' os'; updateLab_embeddedrtos_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Crash Deceleration Impact Force</span><span class="ctrl-val" id="embeddedrtos_l1_c2_val">35 G</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l1_c2" min="10" max="50" step="5" value="35" oninput="document.getElementById('embeddedrtos_l1_c2_val').innerText = this.value + ' G'; updateLab_embeddedrtos_1();">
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
                <div class="ro-label">Airbag Actuator Response Latency</div>
                <div class="ro-val" id="embeddedrtos_l1_r1">1.8 ms (Deterministic Hard Deadline Met)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Passenger Safety Outcome</div>
                <div class="ro-val" id="embeddedrtos_l1_r2">SAVED: Airbag Inflated 13.2ms Before Head Contact</div>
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
        <div class="quiz-q-wrap" id="q-embeddedrtos_l1_q1">
            <div class="quiz-q-text">What is the defining technical characteristic of a Real-Time Operating System (RTOS)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q1', 0)">A) Determinism: providing guaranteed, mathematically bounded worst-case execution time rather than average throughput</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q1', 1)">B) It has the most colorful user interface</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q1', 2)">C) It runs only when connected to the internet</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q1', 3)">D) It is written in JavaScript</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l1_q2">
            <div class="quiz-q-text">What defines a 'Hard' Real-Time deadline compared to a 'Soft' Real-Time deadline?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q2', 0)">A) Missing a hard real-time deadline results in catastrophic system failure or physical harm, whereas missing a soft deadline merely degrades quality</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q2', 1)">B) Hard real-time deadlines must be completed in under 1 nanosecond</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q2', 2)">C) Soft real-time systems do not use a clock</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q2', 3)">D) Hard real-time systems only run on mainframe computers</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l1_q3">
            <div class="quiz-q-text">Why is a general-purpose operating system (like standard desktop Linux) unsuitable for time-critical automotive safety actuators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q3', 0)">A) Because fair-share scheduling, background daemons, and virtual memory page faults introduce unpredictable latency spikes that violate strict millisecond deadlines</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q3', 1)">B) Because Linux does not support USB ports</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q3', 2)">C) Because general-purpose operating systems cannot read electrical voltages</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l1_q3', 3)">D) Because cars do not have computer screens</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Embedded & RTOS Fundamentals Certificate</h4>
            <p>Conferred for foundational understanding of microcontroller architectures, hard vs soft real-time determinism, and GPOS vs RTOS latency characteristics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsertos1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: INTERRUPTS, HARDWARE TIMERS & SUPER-LOOPS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Interrupts, Hardware Timers & Super-Loops</div>
            <div class="level-subtitle">Explore hardware interrupts (NVIC), ISR latency, hardware timers, and state machines vs event loops.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Nested Vectored Interrupt Controllers (NVIC)</h3>
                <p>In microcontrollers (such as ARM Cortex-M processors), the CPU does not poll peripherals continuously. Instead, peripherals trigger hardware Interrupts. The hardware Nested Vectored Interrupt Controller (NVIC) manages all external interrupt requests (IRQs).</p>
                <p>The NVIC supports prioritized preemption: a higher-priority interrupt can interrupt an ongoing lower-priority interrupt handler. The ARM Cortex-M NVIC achieves ultra-fast interrupt response by automatically saving CPU registers (R0-R3, R12, LR, PC, xPSR) onto the stack in hardware in just 12 clock cycles, executing Tail-Chaining in only 6 clock cycles.</p>
                <ul>
                    <li><strong>Hardware Auto-Stacking:</strong> Core registers pushed to stack in silicon in 12 clock cycles without software prologue code.</li><li><strong>Tail-Chaining:</strong> Transitioning directly between consecutive pending interrupts in 6 cycles without unstacking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{entry\_latency}} = 12 \text{ clock cycles} \quad (\text{ARM Cortex-M Hardware Vectoring})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Interrupt Service Routines (ISRs) & Latency</h3>
                <p>An Interrupt Service Routine (ISR) is the low-level C function invoked by hardware when an interrupt fires. Interrupt Latency is the time elapsed from the physical electrical edge on a pin to executing the first instruction of the ISR.</p>
                <p>The Cardinal Rule of Embedded Systems is: 'Keep ISRs as short and fast as possible.' An ISR should only clear the hardware interrupt flag, read data into a circular ring buffer or signal a semaphore, and exit immediately. Lengthy calculations, floating-point math, and I/O communication must be deferred to worker tasks.</p>
                <ul>
                    <li><strong>Interrupt Jitter:</strong> Variance in interrupt entry latency caused by temporarily disabled interrupts or higher-priority ISRs.</li><li><strong>Deferred Processing:</strong> Offloading heavy work from the ISR to a dedicated RTOS task via queues or event groups.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{total\_response}} = T_{\text{latency}} + T_{\text{ISR\_exec}} + T_{\text{context\_switch}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Hardware Timers, SysTick & State Machines</h3>
                <p>Software in embedded systems requires precise timekeeping. Microcontrollers include hardware 16-bit and 32-bit Timers capable of generating periodic interrupts, measuring input pulse widths, and synthesizing Pulse-Width Modulation (PWM) signals for motor drive circuits.</p>
                <p>Every ARM Cortex-M core includes a standardized SysTick Timer: a 24-bit down-counting timer that generates periodic interrupts (typically every 1 millisecond) to drive the RTOS scheduler. In bare-metal systems without an RTOS, developers structure programs as Non-Blocking Finite State Machines (FSMs), avoiding blocking <code>delay()</code> calls completely.</p>
                <ul>
                    <li><strong>SysTick Heartbeat:</strong> Generates the periodic 1ms interrupt that decrements task delay counters in the RTOS.</li><li><strong>Finite State Machine (FSM):</strong> Replaces blocking waits with state transitions evaluated on timer ticks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{SysTick}} = \frac{f_{\text{CPU\_clock}}}{\text{SysTick-&gt;LOAD} + 1} \implies \frac{168{,}000{,}000}{167{,}999 + 1} = 1000 \text{ Hz (1 ms Tick)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Interrupt Latency & Hardware Stacking Simulator</div>
            <div class="lab-subtitle">Simulate hardware interrupt response times and calculate total latency cycles across CPU clock speeds and NVIC preemption priorities.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Microcontroller CPU Clock Frequency</span><span class="ctrl-val" id="embeddedrtos_l2_c1_val">168 MHz</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l2_c1" min="16" max="240" step="16" value="168" oninput="document.getElementById('embeddedrtos_l2_c1_val').innerText = this.value + ' MHz'; updateLab_embeddedrtos_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>NVIC Preemption Priority (1=Preempts Lower ISR, 2=Masked / Tail-Chained)</span><span class="ctrl-val" id="embeddedrtos_l2_c2_val">1 priority</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l2_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('embeddedrtos_l2_c2_val').innerText = this.value + ' priority'; updateLab_embeddedrtos_2();">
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
                <div class="ro-label">Hardware Vector Stacking Latency</div>
                <div class="ro-val" id="embeddedrtos_l2_r1">71.4 ns (12 Cycles at 168MHz)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Interrupt Response Time</div>
                <div class="ro-val" id="embeddedrtos_l2_r2">89.3 ns (Near-Instantaneous Response)</div>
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
        <div class="quiz-q-wrap" id="q-embeddedrtos_l2_q1">
            <div class="quiz-q-text">Why must Interrupt Service Routines (ISRs) execute as rapidly as possible in embedded systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q1', 0)">A) To prevent blocking other pending hardware interrupts and avoid missing time-critical external sensor events</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q1', 1)">B) To keep the computer monitor from turning off</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q1', 2)">C) To save hard drive space</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q1', 3)">D) To prevent the processor from getting cold</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l2_q2">
            <div class="quiz-q-text">On ARM Cortex-M processors, what hardware subsystem manages prioritized interrupt preemption and auto-stacking in 12 clock cycles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q2', 0)">A) The Nested Vectored Interrupt Controller (NVIC)</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q2', 1)">B) The USB Controller</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q2', 2)">C) The HDMI Audio Processor</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q2', 3)">D) The Flash Memory Controller</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l2_q3">
            <div class="quiz-q-text">Why is using blocking software delay loops (like <code>delay(1000)</code>) strictly forbidden in professional embedded firmware?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q3', 0)">A) Busy-waiting wastes 100% of CPU cycles and freezes other tasks or state machines from executing during the delay</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q3', 1)">B) It causes the CPU clock frequency to decrease to zero</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q3', 2)">C) It turns off the power supply</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l2_q3', 3)">D) It converts the C code into Python</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Junior Embedded Firmware & Interrupt Technician Certificate</h4>
            <p>Conferred for technical competence in ARM Cortex-M NVIC hardware interrupt controllers, sub-microsecond ISR latency, and SysTick timer state machines.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsertos2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: RTOS KERNEL PRIMITIVES: TASKS, QUEUES & MUTEXES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">RTOS Kernel Primitives: Tasks, Queues & Mutexes</div>
            <div class="level-subtitle">Master FreeRTOS / Zephyr task states, message queues, counting semaphores, mutexes, and the tick interrupt.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>RTOS Tasks & The Task Control Block (TCB)</h3>
                <p>In an RTOS, a Task (or Thread) is an independent concurrent sequence of execution with its own dedicated private stack in SRAM. The kernel manages tasks using a Task Control Block (TCB), which stores the task's stack pointer (SP), priority level, state, and list pointers.</p>
                <p>Tasks transition between four fundamental states: Running (actively executing on the CPU), Ready (eligible to run, waiting for CPU), Blocked (waiting for a temporal delay, queue data, or semaphore), and Suspended. The RTOS scheduler executes a deterministic context switch by saving registers to the outgoing task's stack and restoring registers from the incoming task's stack in 1 to 2 microseconds.</p>
                <ul>
                    <li><strong>Task Stack Sizing:</strong> Must be carefully budgeted (e.g. 512 bytes) to avoid stack overflows in constrained SRAM.</li><li><strong>Context Switch Sequence:</strong> Triggered via PendSV interrupt on ARM; swaps Stack Pointer (MSP/PSP) register.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Context Switch: } \text{PushRegisters}(\text{Task}_A.\text{Stack}) \longrightarrow \text{SP}_A \xrightarrow{\text{Swap}} \text{SP}_B \longrightarrow \text{PopRegisters}(\text{Task}_B.\text{Stack})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Thread-Safe Communication: Message Queues</h3>
                <p>Because tasks share the microcontroller's single physical address space, uncoordinated memory access causes data corruption. Message Queues provide thread-safe FIFO communication between tasks and between ISRs and tasks.</p>
                <p>RTOS queues copy data by value (or copy pointers to large buffers) with atomic locking. If a consumer task attempts to read from an empty queue, it enters the Blocked state with a specified timeout (e.g., 50ms). It consumes zero CPU cycles while blocked; when a producer task or ISR pushes a message, the kernel instantly unblocks the waiting task.</p>
                <ul>
                    <li><strong>Copy by Value:</strong> Eliminates race conditions by duplicating data into the queue's internal buffer.</li><li><strong>Zero-CPU Blocking:</strong> Blocked tasks do not spin; they yield execution to lower-priority tasks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Queue Operations: } xQueueSendToBack() \land xQueueReceive(\dots, \text{TicksToWait} = \text{portMAX\_DELAY})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semaphores vs Mutexes</h3>
                <p>Semaphores and mutexes coordinate synchronization and access to shared peripherals (such as an I2C bus or SPI flash chip). A Binary Semaphore has two states (0 or 1) and is primarily used for Task-to-Task or ISR-to-Task signaling.</p>
                <p>A Mutex (Mutual Exclusion) is specifically designed to protect shared resources. Unlike a semaphore, a Mutex possesses Ownership: only the task that locked the mutex can unlock it. Furthermore, production RTOS mutexes implement Priority Inheritance to prevent fatal priority inversion bugs.</p>
                <ul>
                    <li><strong>Counting Semaphore:</strong> Manages a pool of available identical resources or counts incoming events.</li><li><strong>Mutex Ownership:</strong> Enforces that the locking task is the only entity permitted to release the lock.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mutex Guard: } \text{xSemaphoreTake}(\text{hMutex}) \longrightarrow \text{AccessHardware}() \longrightarrow \text{xSemaphoreGive}(\text{hMutex})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">FreeRTOS Task Context Switch & Queue Latency Lab</div>
            <div class="lab-subtitle">Simulate task state transitions, stack allocation overhead, and context switch latencies across SysTick preemption vs direct queue event wakeups.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Context Switch Event (1=Periodic SysTick Time-Slice, 2=Direct Queue Event Notification)</span><span class="ctrl-val" id="embeddedrtos_l3_c1_val">2 event</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l3_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('embeddedrtos_l3_c1_val').innerText = this.value + ' event'; updateLab_embeddedrtos_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Task Private Stack Allocation</span><span class="ctrl-val" id="embeddedrtos_l3_c2_val">512 words</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l3_c2" min="128" max="1024" step="128" value="512" oninput="document.getElementById('embeddedrtos_l3_c2_val').innerText = this.value + ' words'; updateLab_embeddedrtos_3();">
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
                <div class="ro-label">Context Switch Latency</div>
                <div class="ro-val" id="embeddedrtos_l3_r1">1.15 µs (Direct PendSV Unblock)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Task State Transition</div>
                <div class="ro-val" id="embeddedrtos_l3_r2">BLOCKED -> RUNNING (Preempted Lower Task)</div>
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
        <div class="quiz-q-wrap" id="q-embeddedrtos_l3_q1">
            <div class="quiz-q-text">In an RTOS like FreeRTOS, what data structure stores a task's private stack pointer, priority level, and state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q1', 0)">A) The Task Control Block (TCB)</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q1', 1)">B) The Inode Table</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q1', 2)">C) The Master Boot Record</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q1', 3)">D) The USB Descriptor</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l3_q2">
            <div class="quiz-q-text">What is the fundamental architectural distinction between a binary semaphore and a mutex in an RTOS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q2', 0)">A) A mutex has ownership semantics (only the locking task may unlock it), whereas a semaphore can be signaled from an ISR or any task</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q2', 1)">B) Semaphores only work on 64-bit computers</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q2', 2)">C) Mutexes cannot be used in the C programming language</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q2', 3)">D) Binary semaphores are stored on the hard drive</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l3_q3">
            <div class="quiz-q-text">What execution state does an RTOS task enter when it attempts to read from an empty message queue with a non-zero timeout?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q3', 0)">A) The Blocked state, yielding the CPU to other ready tasks until data is posted to the queue or the timeout expires</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q3', 1)">B) The Panic state, rebooting the microcontroller</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q3', 2)">C) The Running state, executing a tight busy loop</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l3_q3', 3)">D) The Zombie state, permanently terminating</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Certified RTOS Kernel Primitives Specialist</h4>
            <p>Conferred for technical mastery of RTOS Task Control Blocks (TCB), thread-safe message queues, binary/counting semaphores, and mutex synchronization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsertos3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: REAL-TIME SCHEDULING THEORY & PRIORITY INVERSION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Real-Time Scheduling Theory & Priority Inversion</div>
            <div class="level-subtitle">Calculate Rate-Monotonic (RMS) bounds, Earliest Deadline First (EDF), and solve Priority Inversion with Priority Inheritance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Rate-Monotonic Scheduling (RMS) & Liu-Layland Bound</h3>
                <p>Real-time scheduling theory provides mathematical guarantees that tasks will never miss deadlines. Rate-Monotonic Scheduling (RMS, developed by Liu and Layland in 1973) is the optimal static fixed-priority scheduling algorithm for periodic tasks.</p>
                <p>Under RMS, tasks with shorter periods (higher rates) are assigned higher priorities. Liu and Layland proved that an RMS task set is mathematically guaranteed to meet all deadlines if total CPU utilization satisfies: $U = \sum_{i=1}^n \frac{C_i}{T_i} \le n(2^{1/n} - 1)$. For large $n$, this utilization bound approaches $\ln 2 \approx 69.3\%$.</p>
                <ul>
                    <li><strong>Fixed Priority Rule:</strong> Shorter Period ($T$) $\implies$ Higher Priority ($P$).</li><li><strong>Liu-Layland Utilization Bound:</strong> $U \le n(2^{1/n} - 1) \xrightarrow{n \to \infty} \ln 2 \approx 0.693$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$U = \sum_{i=1}^{n} \frac{C_i}{T_i} \le n(2^{1/n} - 1) \quad (\text{RMS Schedulability Guarantee})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Earliest Deadline First (EDF) Dynamic Scheduling</h3>
                <p>While RMS is static, Earliest Deadline First (EDF) is a Dynamic Priority algorithm: at every scheduling point, the task whose absolute deadline is closest to the current time is granted the highest priority.</p>
                <p>EDF is theoretically optimal: it can achieve up to 100% CPU utilization ($U \le 1.0$) without missing any deadlines. However, EDF is rarely used in safety-critical avionics or automotive systems because under transient CPU overload, EDF suffers from the Domino Effect: a single task missing its deadline causes a cascading chain of failures across all subsequent tasks.</p>
                <ul>
                    <li><strong>100% Schedulability:</strong> Can utilize every CPU cycle theoretically: $\sum C_i / T_i \le 1.0$.</li><li><strong>Domino Overload Hazard:</strong> Under transient load spikes, all tasks may miss deadlines unpredictably.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$U_{\text{EDF}} = \sum_{i=1}^{n} \frac{C_i}{T_i} \le 1.0 \quad (\text{Optimal Dynamic Schedulability Bound})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Priority Inversion Disaster & Mars Pathfinder</h3>
                <p>In 1997, the Mars Pathfinder spacecraft landed on Mars but soon began experiencing total system resets. The cause was Unbounded Priority Inversion. A low-priority meteorological task acquired a shared mutex. A medium-priority communications task woke up and preempted the low-priority task.</p>
                <p>Then, a high-priority attitude control task woke up and attempted to acquire the mutex. Because the low-priority task was preempted by the medium task, it could not run to release the lock. The high-priority task was starved indefinitely, causing the watchdog timer to trigger a system reset. The solution is Priority Inheritance Protocol (PIP): temporarily boosting the lock-holding task's priority to match the blocked high-priority task.</p>
                <ul>
                    <li><strong>Unbounded Priority Inversion:</strong> Medium-priority task starves high-priority task through an intermediary lock holder.</li><li><strong>Priority Inheritance Protocol (PIP):</strong> Dynamically elevates low-priority holder to high priority until lock release.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PIP Rule: } \text{Priority}(\text{Holder}) = \max(\text{Holder}.\text{base\_prio}, \max_{w \in \text{Waiters}} \text{Priority}(w))$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Priority Inversion & Priority Inheritance Simulator</div>
            <div class="lab-subtitle">Simulate the classic Mars Pathfinder priority inversion glitch and observe how the Priority Inheritance Protocol (PIP) rescues high-priority tasks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RTOS Mutex Locking Policy (1=Standard Mutex / Priority Inversion, 2=Priority Inheritance Protocol PIP)</span><span class="ctrl-val" id="embeddedrtos_l4_c1_val">2 mutex</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l4_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('embeddedrtos_l4_c1_val').innerText = this.value + ' mutex'; updateLab_embeddedrtos_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Medium Priority Task Preemption Duration</span><span class="ctrl-val" id="embeddedrtos_l4_c2_val">60 ms</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l4_c2" min="10" max="150" step="10" value="60" oninput="document.getElementById('embeddedrtos_l4_c2_val').innerText = this.value + ' ms'; updateLab_embeddedrtos_4();">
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
                <div class="ro-label">High-Priority Task Deadline Status</div>
                <div class="ro-val" id="embeddedrtos_l4_r1">MET: High Task Finished in 4.2ms</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Watchdog Timer Status</div>
                <div class="ro-val" id="embeddedrtos_l4_r2">STABLE: Zero System Resets Asserted</div>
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
        <div class="quiz-q-wrap" id="q-embeddedrtos_l4_q1">
            <div class="quiz-q-text">According to the Liu and Layland utilization bound for Rate-Monotonic Scheduling (RMS), what is the maximum CPU utilization guaranteeing schedulability for large $n$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q1', 0)">A) Approximately $69.3\%$ ($n \to \infty, \ln 2 \approx 0.693$)</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q1', 1)">B) Exactly $100\%$</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q1', 2)">C) Only $10\%$</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q1', 3)">D) Fifty percent ($50\%$)</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l4_q2">
            <div class="quiz-q-text">What software anomaly caused the 1997 Mars Pathfinder spacecraft to repeatedly reboot on the Martian surface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q2', 0)">A) Unbounded Priority Inversion: a medium-priority task prevented a low-priority task from releasing a mutex needed by a high-priority task, triggering the watchdog</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q2', 1)">B) A cosmic ray physically cracked the CPU die</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q2', 2)">C) The battery was installed backwards</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q2', 3)">D) The camera took too many high-resolution photos</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l4_q3">
            <div class="quiz-q-text">How does the Priority Inheritance Protocol (PIP) resolve the priority inversion problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q3', 0)">A) By temporarily elevating the priority of the task holding the mutex to match the highest-priority task waiting for that mutex</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q3', 1)">B) By deleting the medium-priority task permanently</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q3', 2)">C) By turning off the CPU clock</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l4_q3', 3)">D) By disabling all interrupts forever</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Real-Time Scheduling & Deterministic Systems</h4>
            <p>Conferred for technical mastery of Rate-Monotonic Scheduling (RMS) utilization bounds, Earliest Deadline First (EDF), and Priority Inheritance Protocols.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsertos4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MODERN RTOS PLATFORMS: FREERTOS & ZEPHYR -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Modern RTOS Platforms: FreeRTOS & Zephyr</div>
            <div class="level-subtitle">Evaluate FreeRTOS vs Zephyr RTOS, Device Tree (DTS), West meta-tool, Kconfig, and Memory Protection Units (MPU).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>FreeRTOS Architecture & Memory Management</h3>
                <p>FreeRTOS (created by Richard Barry, maintained by Amazon Web Services) is the most widely deployed RTOS kernel on Earth, executing on billions of IoT and embedded devices. Its microkernel core consists of just three C files: <code>tasks.c</code>, <code>queue.c</code>, and <code>list.c</code>.</p>
                <p>Because standard C <code>malloc()</code> is non-deterministic and suffers from memory fragmentation, FreeRTOS provides 5 tailored heap allocators (<code>heap_1</code> to <code>heap_5</code>). <code>heap_4.c</code> is the industry standard: it provides dynamic allocation with first-fit searching and automatically coalesces adjacent freed blocks to prevent fragmentation.</p>
                <ul>
                    <li><strong>Micro-Footprint:</strong> Kernel binary compiles to under 9KB of Flash and a few hundred bytes of RAM.</li><li><strong>Deterministic Heap:</strong> <code>heap_4</code> merges adjacent free memory blocks on <code>vPortFree()</code> to mitigate heap exhaustion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FreeRTOS Core: } \text{tasks.c} + \text{queue.c} + \text{list.c} + \text{port.c (Architecture Assembly)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Zephyr RTOS: The Linux of Embedded Systems</h3>
                <p>Zephyr RTOS (hosted by the Linux Foundation) is a next-generation, open-source real-time operating system built for modern connected microcontrollers. Zephyr adopts the best architectural practices of the Linux kernel: Kconfig for configuration and Device Tree for hardware description.</p>
                <p>Using Device Tree (<code>.dts</code> and <code>.dtsi</code> files), developers declare GPIO pins, I2C buses, and sensor addresses in text schemas, completely decoupling hardware configuration from application source code. Zephyr integrates native Bluetooth Low Energy (BLE 5.4), Wi-Fi, Thread, and POSIX API compatibility layers.</p>
                <ul>
                    <li><strong>Device Tree (DTS):</strong> Hardware pinmux and peripheral tree parsed at compile-time into static C structs.</li><li><strong>Kconfig Compile-Time Trimming:</strong> Disables unused features, compiling only active drivers to save flash.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Zephyr Build: } \text{App C Code} + \text{Device Tree (DTS)} + \text{Kconfig} \xrightarrow{\text{West / CMake}} \text{Optimized ELF Binary}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Memory Protection Units (MPU) vs MMU</h3>
                <p>Most microcontrollers lack a Virtual Memory MMU with page tables. As a result, all tasks traditionally execute in flat physical memory: a single buggy task with a wild pointer can overwrite the kernel vector table or corrupt other tasks' stacks.</p>
                <p>Modern Cortex-M MCUs integrate a hardware Memory Protection Unit (MPU). The MPU enforces access permissions (Read/Write/Execute/Privileged) across 8 to 16 programmable memory regions. FreeRTOS-MPU and Zephyr use the MPU to isolate user tasks into unprivileged mode, trapping stack overflows instantly via hardware <code>MemManage</code> exceptions before memory corruption occurs.</p>
                <ul>
                    <li><strong>Stack Overflow Guard:</strong> MPU configures an unmapped 32-byte region below each task stack to catch overflow crashes.</li><li><strong>Privileged vs Unprivileged:</strong> Restricting peripheral hardware register writes exclusively to trusted kernel drivers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hardware MPU: } \text{Addr} \in [\text{Region}_{\text{Base}}, \text{Region}_{\text{Limit}}] \land \text{AccessPermitted} \implies \text{Allow DMA / Bus Access}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">MPU Memory Region Protection & Stack Overflow Guard Lab</div>
            <div class="lab-subtitle">Simulate hardware Memory Protection Unit (MPU) region boundary traps and observe protection against wild pointers and stack overflow exploits.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Task Privilege Level (1=Unprivileged Sandboxed User Task, 2=Privileged Kernel Mode Task)</span><span class="ctrl-val" id="embeddedrtos_l5_c1_val">1 privilege</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l5_c1" min="1" max="2" step="1" value="1" oninput="document.getElementById('embeddedrtos_l5_c1_val').innerText = this.value + ' privilege'; updateLab_embeddedrtos_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rogue Memory Access Target (1=Own Allocated Stack Buffer, 2=Kernel Interrupt Vector Table)</span><span class="ctrl-val" id="embeddedrtos_l5_c2_val">2 target</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('embeddedrtos_l5_c2_val').innerText = this.value + ' target'; updateLab_embeddedrtos_5();">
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
                <div class="ro-label">Hardware MPU Fault Interception</div>
                <div class="ro-val" id="embeddedrtos_l5_r1">TRAPPED: MemManage Hardware Fault Triggered</div>
            </div>            <div class="readout-item">
                <div class="ro-label">System Kernel Integrity</div>
                <div class="ro-val" id="embeddedrtos_l5_r2">PRESERVED: Offending Task Safely Terminated</div>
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
        <div class="quiz-q-wrap" id="q-embeddedrtos_l5_q1">
            <div class="quiz-q-text">How does a Memory Protection Unit (MPU) differ from a standard Memory Management Unit (MMU)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q1', 0)">A) An MPU enforces read/write/execute permissions across physical memory regions without virtual address translation or paging</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q1', 1)">B) An MPU can only be used on quantum computers</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q1', 2)">C) An MPU increases processor clock frequency by 100%</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q1', 3)">D) An MPU requires a hard disk drive to function</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l5_q2">
            <div class="quiz-q-text">In Zephyr RTOS, what file format is used to declare hardware peripherals, register addresses, and pin multiplexing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q2', 0)">A) Device Tree (<code>.dts</code> / <code>.dtsi</code>)</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q2', 1)">B) HTML5 files</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q2', 2)">C) JSON schema definitions</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q2', 3)">D) Binary registry hives</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l5_q3">
            <div class="quiz-q-text">What is the primary function of the <code>heap_4.c</code> memory allocator in FreeRTOS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q3', 0)">A) It provides dynamic memory allocation with first-fit searching and coalesces adjacent free memory blocks to mitigate fragmentation</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q3', 1)">B) It allocates memory on remote cloud servers</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q3', 2)">C) It deletes all tasks when memory is full</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l5_q3', 3)">D) It runs only when connected to AC power</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Modern RTOS Architectures & MPU Security</h4>
            <p>Conferred for advanced mastery of FreeRTOS microkernel architectures, Zephyr Device Tree compilation pipelines, and MPU hardware memory isolation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsertos5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: FUNCTIONAL SAFETY, ASYMMETRIC MULTIPROCESSING & AVIONICS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Functional Safety, Asymmetric Multiprocessing & Avionics</div>
            <div class="level-subtitle">Architect ISO 26262 ASIL-D automotive, DO-178C avionics, Asymmetric Multiprocessing (AMP: Linux + RTOS on OpenAMP), and SIL-4 kernels.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Functional Safety Standards: ISO 26262 & DO-178C</h3>
                <p>Operating systems deployed in mission-critical environments must be certified under rigorous international functional safety standards: ISO 26262 (Automotive Safety Integrity Levels ASIL A to D), DO-178C (Avionics Software Considerations, Design Assurance Level DAL A to E), and IEC 61508 (Industrial SIL 1 to 4).</p>
                <p>Achieving ASIL-D or DO-178C Level A requires proving the mathematical absence of deadlock, performing static Worst-Case Execution Time (WCET) analysis, and achieving 100% Modified Condition/Decision Coverage (MC/DC) testing. Every line of kernel source code and compiled assembly must trace directly to verified safety requirements.</p>
                <ul>
                    <li><strong>ASIL-D / DAL A:</strong> Highest safety tier: software failure causes loss of vehicle or aircraft.</li><li><strong>100% MC/DC Coverage:</strong> Every condition in a decision must be shown to independently affect that decision's outcome.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Safety Certification: } \text{Traceability}(\text{Requirement} \longleftrightarrow \text{Code} \longleftrightarrow \text{MC/DC Test})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Asymmetric Multiprocessing (AMP) & OpenAMP</h3>
                <p>Modern industrial and automotive SoCs (like NXP i.MX8 or TI Sitara) combine heterogeneous CPU cores on a single silicon die: 64-bit multi-core Cortex-A cores running Linux for rich graphics and cloud connectivity, paired with real-time Cortex-M or Cortex-R cores running FreeRTOS for safety motor control.</p>
                <p>This architecture is Asymmetric Multiprocessing (AMP). The cores communicate using the OpenAMP standard framework. OpenAMP defines <code>RemoteProc</code> (allowing Linux to power on, load firmware, and reset the RTOS core) and <code>RPMsg</code> (Remote Processor Messaging: zero-copy inter-core communication using shared SRAM ring buffers and hardware mailboxes).</p>
                <ul>
                    <li><strong>Heterogeneous Cores:</strong> Cortex-A (Linux rich userland) + Cortex-M (Hard real-time deterministic control).</li><li><strong>RPMsg Shared Memory Ring:</strong> Lockless <code>vring</code> ring buffers in shared SRAM passing messages with sub-microsecond latency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{OpenAMP: } \text{Linux (A53)} \xrightarrow{\text{RPMsg Shared SRAM}} \text{Hardware Mailbox IRQ} \xrightarrow{\text{Zero-Copy}} \text{FreeRTOS (M4)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>ARINC 653 Avionics Space-Time Partitioning</h3>
                <p>In commercial aircraft (Boeing 787, Airbus A350), safety-critical flight guidance systems share physical computer hardware with non-critical in-flight entertainment software. The ARINC 653 avionics operating system standard makes this safe through strict Space and Time Partitioning.</p>
                <p>Space Partitioning guarantees that an application in one partition cannot read or write the memory of another partition (enforced via hardware MMU/MPU). Time Partitioning executes a pre-compiled, cyclically repeating Major Time Frame: every partition receives an invariant, fixed time slice. Even if the entertainment partition crashes or loops infinitely, it cannot steal a single microsecond from the flight guidance partition.</p>
                <ul>
                    <li><strong>Deterministic Major Frame:</strong> Cyclic static time slice schedule repeated with nanosecond clock precision.</li><li><strong>Zero Fault Propagation:</strong> Catastrophic software failure in one partition is completely contained.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MajorFrame} = \sum_{i=1}^{P} T_{\text{slice}}(i) \implies \text{Strict Time Partitioning Invariant}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Heterogeneous AMP (Linux + RTOS) RPMsg Inter-Core IPC Lab</div>
            <div class="lab-subtitle">Simulate high-speed motor control loops and cross-core IPC latencies comparing network socket emulation against OpenAMP RPMsg shared SRAM rings.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inter-Core IPC Architecture (1=TCP/IP Socket Emulation, 2=OpenAMP RPMsg Shared SRAM Ring)</span><span class="ctrl-val" id="embeddedrtos_l6_c1_val">2 ipc</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l6_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('embeddedrtos_l6_c1_val').innerText = this.value + ' ipc'; updateLab_embeddedrtos_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Real-Time Motor Actuation Frequency</span><span class="ctrl-val" id="embeddedrtos_l6_c2_val">30 kHz</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l6_c2" min="10" max="50" step="10" value="30" oninput="document.getElementById('embeddedrtos_l6_c2_val').innerText = this.value + ' kHz'; updateLab_embeddedrtos_6();">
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
                <div class="ro-label">Inter-Core Message Latency</div>
                <div class="ro-val" id="embeddedrtos_l6_r1">0.65 µs (Shared Memory Hardware Mailbox)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Actuator Timing Jitter</div>
                <div class="ro-val" id="embeddedrtos_l6_r2">12.0 ns (Deterministic Real-Time Control)</div>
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
        <div class="quiz-q-wrap" id="q-embeddedrtos_l6_q1">
            <div class="quiz-q-text">What is the primary requirement of the ARINC 653 avionics operating system standard?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q1', 0)">A) Robust space and time partitioning, guaranteeing that software partitions cannot interfere with each other's memory or allocated time slices</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q1', 1)">B) Requiring all airplanes to fly on autopilot at all times</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q1', 2)">C) Connecting all avionics directly to the public internet</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q1', 3)">D) Using Python for all aircraft flight controls</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l6_q2">
            <div class="quiz-q-text">In Asymmetric Multiprocessing (AMP), how do a Linux application core and a real-time Cortex-M core communicate using OpenAMP?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q2', 0)">A) Via RPMsg (Remote Processor Messaging), which passes message descriptors over shared-memory <code>vring</code> ring buffers and hardware mailboxes</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q2', 1)">B) By sending emails over the local area network</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q2', 2)">C) By writing data to an external SD card and swapping it physically</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q2', 3)">D) By modulating the physical fan speed</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l6_q3">
            <div class="quiz-q-text">In ISO 26262 automotive safety engineering, what does ASIL-D represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q3', 0)">A) Automotive Safety Integrity Level D: the highest, most stringent safety integrity level requiring rigorous fault tolerance and 100% MC/DC test coverage</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q3', 1)">B) A grade given to car stereo speakers</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q3', 2)">C) The speed rating of automotive tires</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l6_q3', 3)">D) A software license for autonomous driving</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Safety-Critical Real-Time Systems & Avionics</h4>
            <p>Conferred for doctoral research contributions to ISO 26262 ASIL-D automotive safety, OpenAMP heterogeneous multiprocessing, and ARINC 653 avionics partitioning.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsertos6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS DETERMINISTIC SILICON & EXASCALE RTOS FABRICS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous Deterministic Silicon & Exascale RTOS Fabrics</div>
            <div class="level-subtitle">Architect autonomous lock-free real-time kernels, formal microkernel verification (seL4), photonic deterministic interconnects, and fellow honors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Formally Verified Real-Time Microkernels: seL4</h3>
                <p>Traditional testing can prove the presence of software bugs, but never their absence. In 2009, researchers at NICTA achieved a historic milestone in computer science: the complete formal verification of the seL4 microkernel.</p>
                <p>Using the Isabelle/HOL interactive theorem prover, every single line of seL4 C source code and compiled binary assembly was mathematically proven to match its formal functional specification. The mathematical proof guarantees that seL4 is 100% free of buffer overflows, null pointer dereferences, memory leaks, and arithmetic overflows. seL4 relies strictly on Capability-Based security.</p>
                <ul>
                    <li><strong>Mathematical Proof of Correctness:</strong> Provable adherence to formal specification under all execution paths.</li><li><strong>Zero Ambient Authority:</strong> Every action on threads, memory, or IPC endpoints requires an unforgeable capability token.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Isabelle/HOL: } \text{Proof}(\text{MachineCode}_{\text{seL4}} \equiv \text{C\_Source} \equiv \text{FormalSpec})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Time-Sensitive Networking (TSN) & Sub-Nanosecond Jitter</h3>
                <p>Standard Ethernet is non-deterministic: packet collisions, bufferbloat in switches, and queue congestion introduce unpredictable latency spikes. Time-Sensitive Networking (TSN, IEEE 802.1 standards) brings deterministic hard real-time guarantees to standard Ethernet.</p>
                <p>TSN combines IEEE 802.1AS (generalized Precision Time Protocol, synchronizing all switches to sub-10-nanosecond accuracy) and IEEE 802.1Qbv (Time-Aware Shaper). The Time-Aware Shaper opens and closes hardware queue gates on exact microsecond schedules, reserving exclusive transmission windows for critical control frames without interference from bulk traffic.</p>
                <ul>
                    <li><strong>IEEE 802.1Qbv Time-Aware Shaper:</strong> Hardware gates cycle open exclusively for scheduled real-time control frames.</li><li><strong>Sub-Microsecond Delivery:</strong> Bounded, mathematically proven latency across multi-hop industrial ethernet backbones.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Jitter}_{\text{TSN}} < 10 \text{ ns} \quad \ll \quad \text{Jitter}_{\text{StandardEthernet}} \approx 10\text{--}100 \text{ ms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Deterministic Silicon & Fellow Honors</h3>
                <p>The ultimate frontier of embedded real-time systems is Autonomous Deterministic Silicon: operating system kernels synthesized directly into hardware state machines. Lock-free scheduler queues and capability tables are implemented in FPGA and ASIC silicon fabric, executing scheduling decisions in single clock cycles (&lt;2ns).</p>
                <p>Autonomous real-time fabrics coordinate swarms of autonomous aerospace vehicles, robotic surgical instruments, and quantum computing control loops. Distinguished Fellow Honors represent the highest academic tribute, conferred for foundational lifetime discoveries in deterministic computing, formally verified kernels, and safety-critical real-time architectures.</p>
                <ul>
                    <li><strong>Silicon-Synthesized Scheduler:</strong> Hardware state machines performing 1-cycle O(1) task priority selection.</li><li><strong>Fellow Honors:</strong> Conferred for foundational lifetime contributions to real-time scheduling theory, formal verification, and deterministic safety-critical systems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{schedule}} = 1 \text{ clock cycle} \le 2.0 \text{ ns} \quad (\text{Silicon-Speed RTOS Execution})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Formal Verification & TSN Sub-Nanosecond Jitter Lab</div>
            <div class="lab-subtitle">Simulate industrial control frame transmission jitter comparing standard best-effort Ethernet against IEEE 802.1Qbv Time-Sensitive Networking (TSN).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Network Fabric Architecture (1=Standard Best-Effort Ethernet, 2=IEEE 802.1Qbv Time-Sensitive Networking TSN)</span><span class="ctrl-val" id="embeddedrtos_l7_c1_val">2 network</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l7_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('embeddedrtos_l7_c1_val').innerText = this.value + ' network'; updateLab_embeddedrtos_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Kernel Formal Verification Mode (1=Unverified C Kernel, 2=Formally Verified seL4 Mathematical Proof)</span><span class="ctrl-val" id="embeddedrtos_l7_c2_val">2 proof</span></div>
                    <input type="range" class="ctrl-slider" id="embeddedrtos_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('embeddedrtos_l7_c2_val').innerText = this.value + ' proof'; updateLab_embeddedrtos_7();">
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
                <div class="ro-label">Worst-Case Packet Transmission Jitter</div>
                <div class="ro-val" id="embeddedrtos_l7_r1">8.4 ns (Time-Aware Shaper Guaranteed)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mathematical Memory Safety</div>
                <div class="ro-val" id="embeddedrtos_l7_r2">PROVEN: Zero Buffer Overflows Possible</div>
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
        <div class="quiz-q-wrap" id="q-embeddedrtos_l7_q1">
            <div class="quiz-q-text">What makes the seL4 microkernel unique in computer science history?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q1', 0)">A) It is the first operating system kernel whose C implementation and compiled machine code have been mathematically proven to match its formal specification</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q1', 1)">B) It was the first operating system to display color photos</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q1', 2)">C) It is the only operating system that does not require an electrical power source</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q1', 3)">D) It was written entirely by a computer in 1965</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l7_q2">
            <div class="quiz-q-text">How does IEEE 802.1Qbv Time-Sensitive Networking (TSN) eliminate packet queue jitter in real-time industrial networks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q2', 0)">A) By using a Time-Aware Shaper that schedules hardware gates to open exclusively for scheduled real-time packets, preventing collision with bulk traffic</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q2', 1)">B) By deleting all packets that contain images</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q2', 2)">C) By running network cables inside vacuum tubes</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q2', 3)">D) By slowing down all network transfers to 1 byte per second</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-embeddedrtos_l7_q3">
            <div class="quiz-q-text">What is the primary role of Capability-Based security in formally verified microkernels like seL4?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q3', 0)">A) Every operation on any system resource (threads, memory, endpoints) requires holding an unforgeable capability token, enforcing least privilege</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q3', 1)">B) It gives all users root administrator privileges</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q3', 2)">C) It requires users to type their name before every system call</button>                <button class="quiz-option" onclick="checkQuiz('embeddedrtos_l7_q3', 3)">D) It limits the number of files on the system to 100</button>
            </div>
            <div class="quiz-explanation" id="exp-embeddedrtos_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Deterministic Silicon & RTOS Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational lifetime contributions to real-time scheduling theory, formal verification of microkernels (seL4), and deterministic Time-Sensitive Networking fabrics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsertos7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Deterministic Silicon & RTOS Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-ERTOS-L1-00000000-VERIFIED</div>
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
    "embeddedrtos_l1_q1": {
        "correct": 0,
        "exp": "An RTOS guarantees bounded worst-case response times so that critical tasks execute reliably before their deadlines."
    },
    "embeddedrtos_l1_q2": {
        "correct": 0,
        "exp": "Hard real-time implies zero tolerance for deadline violations; missing a deadline is treated as total system failure."
    },
    "embeddedrtos_l1_q3": {
        "correct": 0,
        "exp": "GPOS schedulers optimize for throughput and fairness, causing unpredictable scheduling delays that break hard deadlines."
    },
    "embeddedrtos_l2_q1": {
        "correct": 0,
        "exp": "Long ISRs delay other pending interrupts and can cause hardware FIFO overruns and lost sensor readings."
    },
    "embeddedrtos_l2_q2": {
        "correct": 0,
        "exp": "The NVIC handles hardware priority preemption, vector table lookups, and pushes registers R0-R3, R12, LR, PC to the stack in 12 cycles."
    },
    "embeddedrtos_l2_q3": {
        "correct": 0,
        "exp": "Blocking loops lock the CPU in useless spinning, blocking cooperative tasks and degrading real-time responsiveness."
    },
    "embeddedrtos_l3_q1": {
        "correct": 0,
        "exp": "Each task has a Task Control Block (TCB) holding its saved stack pointer, priority, state flags, and list linkage nodes."
    },
    "embeddedrtos_l3_q2": {
        "correct": 0,
        "exp": "Mutexes enforce ownership (preventing unauthorized unlocks) and implement priority inheritance to solve priority inversion."
    },
    "embeddedrtos_l3_q3": {
        "correct": 0,
        "exp": "A task reading an empty queue blocks and consumes zero CPU cycles until unblocked by incoming data or timer expiration."
    },
    "embeddedrtos_l4_q1": {
        "correct": 0,
        "exp": "For an arbitrary number of tasks under RMS, if total utilization $U \\le \\ln 2 \\approx 69.3\\%$, all deadlines are mathematically guaranteed to be met."
    },
    "embeddedrtos_l4_q2": {
        "correct": 0,
        "exp": "Priority inversion allowed medium-priority communications tasks to starve the mutex-holding task, blocking attitude control until the watchdog reset the lander."
    },
    "embeddedrtos_l4_q3": {
        "correct": 0,
        "exp": "PIP boosts the lock-holder's priority to prevent medium tasks from preempting it, allowing it to quickly finish and release the shared lock."
    },
    "embeddedrtos_l5_q1": {
        "correct": 0,
        "exp": "An MPU provides memory protection (access control) on physical addresses without the complexity of virtual paging or translation."
    },
    "embeddedrtos_l5_q2": {
        "correct": 0,
        "exp": "Zephyr uses Device Tree to describe board hardware pinouts and peripherals in a declarative format parsed at compile time."
    },
    "embeddedrtos_l5_q3": {
        "correct": 0,
        "exp": "heap_4 manages a single array, merging adjacent freed blocks into larger blocks to prevent heap fragmentation in long-running devices."
    },
    "embeddedrtos_l6_q1": {
        "correct": 0,
        "exp": "ARINC 653 mandates strict space partitioning (memory isolation) and time partitioning (invariant scheduled time slices) between avionics apps."
    },
    "embeddedrtos_l6_q2": {
        "correct": 0,
        "exp": "OpenAMP uses RPMsg shared-memory circular ring buffers and hardware interrupt mailboxes for sub-microsecond zero-copy IPC between cores."
    },
    "embeddedrtos_l6_q3": {
        "correct": 0,
        "exp": "ASIL-D is the most critical automotive safety integrity level, requiring formal verification, fault tolerance, and 100% MC/DC test coverage."
    },
    "embeddedrtos_l7_q1": {
        "correct": 0,
        "exp": "seL4 has a machine-checked formal proof in Isabelle/HOL proving its binary code is mathematically bug-free relative to its functional specification."
    },
    "embeddedrtos_l7_q2": {
        "correct": 0,
        "exp": "IEEE 802.1Qbv coordinates gate-opening schedules across network switches, giving critical control packets exclusive collision-free transmission windows."
    },
    "embeddedrtos_l7_q3": {
        "correct": 0,
        "exp": "Capabilities are unforgeable tokens required to perform any operation on kernel objects, preventing privilege escalation and ambient authority bugs."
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
        "title": "Embedded & RTOS Fundamentals Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for foundational understanding of microcontroller architectures, hard vs soft real-time determinism, and GPOS vs RTOS latency characteristics."
    },
    "2": {
        "title": "Junior Embedded Firmware & Interrupt Technician Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for technical competence in ARM Cortex-M NVIC hardware interrupt controllers, sub-microsecond ISR latency, and SysTick timer state machines."
    },
    "3": {
        "title": "Certified RTOS Kernel Primitives Specialist",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for technical mastery of RTOS Task Control Blocks (TCB), thread-safe message queues, binary/counting semaphores, and mutex synchronization."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Real-Time Scheduling & Deterministic Systems",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for technical mastery of Rate-Monotonic Scheduling (RMS) utilization bounds, Earliest Deadline First (EDF), and Priority Inheritance Protocols."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Modern RTOS Architectures & MPU Security",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of FreeRTOS microkernel architectures, Zephyr Device Tree compilation pipelines, and MPU hardware memory isolation."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Safety-Critical Real-Time Systems & Avionics",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for doctoral research contributions to ISO 26262 ASIL-D automotive safety, OpenAMP heterogeneous multiprocessing, and ARINC 653 avionics partitioning."
    },
    "7": {
        "title": "Deterministic Silicon & RTOS Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational lifetime contributions to real-time scheduling theory, formal verification of microkernels (seL4), and deterministic Time-Sensitive Networking fabrics."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsertos' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-ERTOS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_embeddedrtos_1() {

                    var os = parseInt(document.getElementById('embeddedrtos_l1_c1').value, 10);
                    var g = parseFloat(document.getElementById('embeddedrtos_l1_c2').value);
                    if (os === 1) {
                        document.getElementById('embeddedrtos_l1_r1').innerText = '68.5 ms (Scheduler Jitter + Virtual Page Fault)';
                        document.getElementById('embeddedrtos_l1_r2').innerText = 'FATAL FAILURE: Airbag Deployed Too Late (Deadline 15ms Missed)';
                    } else {
                        document.getElementById('embeddedrtos_l1_r1').innerText = '1.8 ms (Preemptive Hard RTOS Sub-Millisecond Priority)';
                        document.getElementById('embeddedrtos_l1_r2').innerText = 'PERFECT PROTECTION: Airbag Inflated Fully at 8.2ms';
                    }
                
}
function updateLab_embeddedrtos_2() {

                    var mhz = parseFloat(document.getElementById('embeddedrtos_l2_c1').value);
                    var prio = parseInt(document.getElementById('embeddedrtos_l2_c2').value, 10);
                    var cycleNs = 1000.0 / mhz;
                    var stackNs = (12 * cycleNs).toFixed(1);
                    if (prio === 1) {
                        var totalNs = (15 * cycleNs).toFixed(1);
                        document.getElementById('embeddedrtos_l2_r1').innerText = stackNs + ' ns (12 Silicon Stacking Cycles)';
                        document.getElementById('embeddedrtos_l2_r2').innerText = totalNs + ' ns (Immediate Preemption)';
                    } else {
                        var totalNs = (48 * cycleNs).toFixed(1);
                        document.getElementById('embeddedrtos_l2_r1').innerText = stackNs + ' ns (Tail-Chain Wait)';
                        document.getElementById('embeddedrtos_l2_r2').innerText = totalNs + ' ns (Delayed by Sibling ISR)';
                    }
                
}
function updateLab_embeddedrtos_3() {

                    var ev = parseInt(document.getElementById('embeddedrtos_l3_c1').value, 10);
                    var stk = parseFloat(document.getElementById('embeddedrtos_l3_c2').value);
                    if (ev === 1) {
                        document.getElementById('embeddedrtos_l3_r1').innerText = '2.40 µs (SysTick Timer Interrupt + Run-Queue Scan)';
                        document.getElementById('embeddedrtos_l3_r2').innerText = 'RUNNING -> READY (Equal Priority Round-Robin Slice)';
                    } else {
                        document.getElementById('embeddedrtos_l3_r1').innerText = '1.15 µs (Direct Queue Push -> PendSV Trigger)';
                        document.getElementById('embeddedrtos_l3_r2').innerText = 'BLOCKED -> RUNNING (High Priority Instant Preemption)';
                    }
                
}
function updateLab_embeddedrtos_4() {

                    var mtx = parseInt(document.getElementById('embeddedrtos_l4_c1').value, 10);
                    var med = parseFloat(document.getElementById('embeddedrtos_l4_c2').value);
                    if (mtx === 1) {
                        document.getElementById('embeddedrtos_l4_r1').innerText = 'MISSED DEADLINE: Starved by Medium Task for ' + med + 'ms';
                        document.getElementById('embeddedrtos_l4_r2').innerText = 'CRASH: Watchdog Timer Expired -> Mars Rover Rebooted!';
                    } else {
                        document.getElementById('embeddedrtos_l4_r1').innerText = 'MET: Low Task Inherited High Priority, Released Mutex in 1.4ms';
                        document.getElementById('embeddedrtos_l4_r2').innerText = 'STABLE: High Task Executed Before Deadline Cleanly';
                    }
                
}
function updateLab_embeddedrtos_5() {

                    var priv = parseInt(document.getElementById('embeddedrtos_l5_c1').value, 10);
                    var tgt = parseInt(document.getElementById('embeddedrtos_l5_c2').value, 10);
                    if (tgt === 1) {
                        document.getElementById('embeddedrtos_l5_r1').innerText = 'PERMITTED: Access Within MPU Task Region 2';
                        document.getElementById('embeddedrtos_l5_r2').innerText = 'NORMAL: Standard Stack Operation';
                    } else {
                        if (priv === 1) {
                            document.getElementById('embeddedrtos_l5_r1').innerText = 'TRAPPED: MemManage Fault (Privilege Violation at 0x08000000)';
                            document.getElementById('embeddedrtos_l5_r2').innerText = 'PROTECTED: Rogue Task Killed; Kernel Survives Uncorrupted';
                        } else {
                            document.getElementById('embeddedrtos_l5_r1').innerText = 'DANGEROUS PASS: Privileged Task Overrode Vector Table';
                            document.getElementById('embeddedrtos_l5_r2').innerText = 'CORRUPTED: HardFault Vector Destroyed (Fatal Crash)';
                        }
                    }
                
}
function updateLab_embeddedrtos_6() {

                    var ipc = parseInt(document.getElementById('embeddedrtos_l6_c1').value, 10);
                    var khz = parseFloat(document.getElementById('embeddedrtos_l6_c2').value);
                    if (ipc === 1) {
                        document.getElementById('embeddedrtos_l6_r1').innerText = '42.5 µs (Linux Network Stack + Context Switches)';
                        document.getElementById('embeddedrtos_l6_r2').innerText = '8,400 ns (Severe Jitter: PWM Motor Stutters)';
                    } else {
                        document.getElementById('embeddedrtos_l6_r1').innerText = '0.65 µs (Direct Lockless SRAM vring + Hardware IRQ)';
                        document.getElementById('embeddedrtos_l6_r2').innerText = '12.0 ns (Microsecond Precision Motor Commutation)';
                    }
                
}
function updateLab_embeddedrtos_7() {

                    var net = parseInt(document.getElementById('embeddedrtos_l7_c1').value, 10);
                    var prf = parseInt(document.getElementById('embeddedrtos_l7_c2').value, 10);
                    if (net === 1) {
                        document.getElementById('embeddedrtos_l7_r1').innerText = '14.2 ms (Bufferbloat & Switch Congestion Jitter)';
                    } else {
                        document.getElementById('embeddedrtos_l7_r1').innerText = '8.4 ns (Time-Aware Shaper Scheduled Window)';
                    }
                    if (prf === 1) {
                        document.getElementById('embeddedrtos_l7_r2').innerText = 'UNVERIFIED: Potential Hidden Edge-Case Exploits';
                    } else {
                        document.getElementById('embeddedrtos_l7_r2').innerText = 'FORMALLY PROVEN: Machine-Checked Isabelle/HOL Safety';
                    }
                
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
    updateLab_embeddedrtos_1();
    updateLab_embeddedrtos_2();
    updateLab_embeddedrtos_3();
    updateLab_embeddedrtos_4();
    updateLab_embeddedrtos_5();
    updateLab_embeddedrtos_6();
    updateLab_embeddedrtos_7();
    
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
