<?php
// CFS Mobile Operating Systems
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Mobile Operating Systems | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Mobile Operating Systems: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The definitive masterclass in mobile operating system engineering: Android (AOSP, Linux kernel modifications, Binder IPC, Android Runtime ART, Zygote, SurfaceFlinger, Project Treble, Low-Memory Killer Daemon LMKD) and iOS/iPadOS (XNU/Darwin microkernel, Mach IPC, Cocoa Touch, Metal, SpringBoard, Jetsam, Secure Enclave Processor SEP), touch latency optimization, thermal budgeting, background execution limits, and biometric security.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/mobileoperatingsystems.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Mobile Operating Systems | CFS Masterclasses">
    <meta property="og:description" content="The definitive masterclass in mobile operating system engineering: Android (AOSP, Linux kernel modifications, Binder IPC, Android Runtime ART, Zygote, SurfaceFlinger, Project Treble, Low-Memory Killer Daemon LMKD) and iOS/iPadOS (XNU/Darwin microkernel, Mach IPC, Cocoa Touch, Metal, SpringBoard, Jetsam, Secure Enclave Processor SEP), touch latency optimization, thermal budgeting, background execution limits, and biometric security.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/mobileoperatingsystems.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/mobileoperatingsystems.php" style="color: #76b900; font-weight: 700;">Mobile Operating Systems <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Android AOSP & iOS Darwin to Binder IPC, ART, SurfaceFlinger, Low-Memory Killer & Biometrics
    </div>
    <h1>Mobile Operating Systems</h1>
    <p>The definitive masterclass in mobile operating system engineering: Android (AOSP, Linux kernel modifications, Binder IPC, Android Runtime ART, Zygote, SurfaceFlinger, Project Treble, Low-Memory Killer Daemon LMKD) and iOS/iPadOS (XNU/Darwin microkernel, Mach IPC, Cocoa Touch, Metal, SpringBoard, Jetsam, Secure Enclave Processor SEP), touch latency optimization, thermal budgeting, background execution limits, and biometric security.</p>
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

<!-- LEVEL 1: HOW SMARTPHONES WORK -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">How Smartphones Work</div>
            <div class="level-subtitle">Explore mobile operating systems, touch screens, battery constraints, app lifecycles, and why mobile OSs differ from desktop systems.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is a Mobile Operating System?</h3>
                <p>A smartphone is a compact, battery-powered supercomputer equipped with cellular radios, Wi-Fi, Bluetooth, GPS, cameras, multi-touch screens, accelerometers, and biometric sensors. A Mobile Operating System manages this dense array of hardware while delivering immediate, fluid user experiences.</p>
                <p>Over 99% of global smartphones execute one of two operating system families: Google Android (an open-source platform built on a modified Linux kernel) and Apple iOS (a proprietary platform built on the XNU/Darwin microkernel). Mobile OSs must balance peak computational bursts with stringent energy conservation.</p>
                <ul>
                    <li><strong>Multi-Sensor Fusion:</strong> Real-time coordination of IMUs, ambient light sensors, cameras, and GPS.</li><li><strong>Ubiquitous Touch:</strong> The primary input paradigm is capacitive multi-touch, demanding sub-50ms touch-to-photon latency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{S}_{\text{mobile}} = \text{Kernel} + \text{HAL} + \text{SystemDaemons} + \text{AppFramework} + \text{SystemUI}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Mobile Hardware Constraints: Power & Thermals</h3>
                <p>Desktop computers draw continuous power from wall outlets and dissipate heat using large fans and heatsinks. Smartphones, in contrast, operate under extreme physical constraints: limited chemical battery capacity (3,000 to 5,000 mAh) and zero active cooling fans (relying purely on passive thermal dissipation through the glass and metal chassis).</p>
                <p>If a mobile processor runs at maximum clock frequency for more than a few minutes, internal die temperatures breach 80°C, threatening battery chemical stability. Mobile operating systems enforce strict thermal budgets, dynamically duty-cycling radios, modulating screen brightness, and power-gating idle silicon blocks within microseconds.</p>
                <ul>
                    <li><strong>Passive Thermal Budget:</strong> Chassis dissipation limit of 3 to 5 Watts before skin temperature becomes uncomfortable.</li><li><strong>Aggressive Radio Duty-Cycling:</strong> Powering down LTE/5G and Wi-Fi transceivers when no active packet transfers occur.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{mobile\_max}} \le 4.5 \text{ Watts} \quad (\text{Passive Chassis Dissipation Ceiling})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Mobile App Lifecycle</h3>
                <p>Unlike desktop applications that can run in the background indefinitely, mobile operating systems maintain total authority over application execution states to protect battery life and user responsiveness.</p>
                <p>Mobile apps transition through strict lifecycle states: Initialized, Foreground (Resumed and receiving user touch events), Background (Paused when the user navigates away), Stopped, and Destroyed. When an app moves to the background, the OS suspends its execution threads. If memory becomes constrained, the kernel terminates background apps without notice, expecting apps to persist state gracefully.</p>
                <ul>
                    <li><strong>Foreground State:</strong> Full CPU priority, graphics rendering active at display refresh rate.</li><li><strong>Background Suspension:</strong> Threads frozen; background work restricted to standardized JobSchedulers and WorkManagers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{State Flow: } \text{Create}() \longrightarrow \text{Foreground}() \xrightarrow{\text{Home}} \text{Background (Frozen)} \xrightarrow{\text{Memory Pressure}} \text{Terminate}()$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Mobile App Lifecycle & Battery Drain Simulator</div>
            <div class="lab-subtitle">Simulate battery discharge curves comparing aggressive OS background suspension against unconstrained background GPS and network polling.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Background Execution Policy (1=Strict OS Suspension, 2=Continuous Background GPS/Network Polling)</span><span class="ctrl-val" id="mobileoperatingsystems_l1_c1_val">1 policy</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l1_c1" min="1" max="2" step="1" value="1" oninput="document.getElementById('mobileoperatingsystems_l1_c1_val').innerText = this.value + ' policy'; updateLab_mobileoperatingsystems_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Battery Cell Capacity</span><span class="ctrl-val" id="mobileoperatingsystems_l1_c2_val">4500 mAh</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l1_c2" min="2500" max="5500" step="500" value="4500" oninput="document.getElementById('mobileoperatingsystems_l1_c2_val').innerText = this.value + ' mAh'; updateLab_mobileoperatingsystems_1();">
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
                <div class="ro-label">Estimated Daily Battery Life</div>
                <div class="ro-val" id="mobileoperatingsystems_l1_r1">28.5 Hours (All-Day Endurance)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Standby Background Power Drain</div>
                <div class="ro-val" id="mobileoperatingsystems_l1_r2">1.2% Battery / Hour (Deep Sleep Active)</div>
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
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l1_q1">
            <div class="quiz-q-text">What is the primary physical constraint that distinguishes mobile operating system design from desktop systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q1', 0)">A) Mobile devices rely on limited chemical battery capacity and passive thermal dissipation without fans</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q1', 1)">B) Smartphones cannot connect to the internet</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q1', 2)">C) Smartphones do not have microprocessors</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q1', 3)">D) Smartphones only display black and white text</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l1_q2">
            <div class="quiz-q-text">In modern mobile operating systems (Android and iOS), what happens to an application when the user switches to a different app?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q2', 0)">A) The operating system moves the application into a paused/frozen background state and suspends execution to preserve battery</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q2', 1)">B) The application is permanently uninstalled</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q2', 2)">C) The smartphone reboots immediately</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q2', 3)">D) The application sends an email to the developer</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l1_q3">
            <div class="quiz-q-text">What are the two dominant mobile operating system families powering over 99% of global smartphones today?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q3', 0)">A) Google Android and Apple iOS</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q3', 1)">B) Windows 95 and MS-DOS</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q3', 2)">C) Solaris and FreeBSD</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l1_q3', 3)">D) Symbian and BlackBerry OS</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Mobile OS Fundamentals Certificate</h4>
            <p>Conferred for foundational understanding of mobile hardware thermal constraints, battery chemistry budgets, and mobile application lifecycle states.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmobos1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: ARCHITECTURE OF ANDROID (AOSP) & IOS (DARWIN) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Architecture of Android (AOSP) & iOS (Darwin)</div>
            <div class="level-subtitle">Compare the software stacks of Android (Linux, HAL, ART, Framework) and iOS (Mach, BSD, Core OS, Cocoa Touch).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Android Architecture & The AOSP Stack</h3>
                <p>The Android Open Source Project (AOSP) software stack is organized into five distinct vertical layers. At the bottom is a modified Linux Kernel, incorporating Android-specific extensions (Binder IPC, Ashmem anonymous shared memory, and the Low-Memory Killer).</p>
                <p>Above the kernel sits the Hardware Abstraction Layer (HAL), exposing standard C/C++ interfaces to Android framework services regardless of underlying silicon vendor drivers. Above the HAL are the Native C/C++ Libraries (Bionic libc, Skia graphics, SQLite) and the Android Runtime (ART). The Java/Kotlin API Framework exposes system managers (ActivityManager, WindowManager), topped by System Apps.</p>
                <ul>
                    <li><strong>Modified Linux Kernel:</strong> Upstream Linux extended with Binder, Ashmem, and Energy-Aware Scheduling.</li><li><strong>Hardware Abstraction Layer (HAL):</strong> Clean interface boundary decoupling proprietary vendor silicon drivers from userland.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AOSP} = \text{LinuxKernel} \longrightarrow \text{HAL} \longrightarrow \text{Bionic/ART} \longrightarrow \text{JavaFramework} \longrightarrow \text{Apps}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>iOS Architecture: Darwin, XNU & Cocoa Touch</h3>
                <p>Apple's iOS software stack is built upon Darwin, the open-source Unix foundation of Apple operating systems. At the core of Darwin is the hybrid XNU Kernel ('X is Not Unix').</p>
                <p>XNU combines the Mach 3.0 microkernel (responsible for low-level thread scheduling, IPC messaging, and memory management) with a customized FreeBSD subsystem (providing POSIX APIs, BSD process models, BSD sockets, and credentials). Above XNU sits Core OS, Core Services, the Media Layer (Metal graphics, Core Audio), and the Cocoa Touch UI framework (UIKit and SwiftUI), supervised by the SpringBoard window manager.</p>
                <ul>
                    <li><strong>XNU Hybrid Kernel:</strong> Mach 3.0 microkernel primitives wrapped by FreeBSD POSIX networking and security.</li><li><strong>Cocoa Touch & SpringBoard:</strong> Event-driven UI frameworks and the core system desktop compositor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{XNU} = \text{Mach 3.0 (IPC \& Threads)} + \text{FreeBSD (POSIX \& Networking)} + \text{IOKit (Driver Model)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>The App Sandbox & Runtime Permissions</h3>
                <p>On desktop operating systems, all applications run under the logged-in user account: an infected game can read private documents in <code>/home/user</code>. Mobile operating systems pioneered the Application Sandbox.</p>
                <p>On Android, every installed app is assigned its own distinct Linux User ID (e.g., <code>u0_a142</code>). The kernel treats every app as a mutually isolated user. On iOS, apps execute in chroot/container sandboxes with restricted entitlements. Sensitive capabilities (camera, microphone, precise location, contacts) require explicit Runtime User Consent prompts.</p>
                <ul>
                    <li><strong>Per-App UID Sandboxing:</strong> Kernel filesystem permissions prevent app A from reading app B's data directory.</li><li><strong>Dynamic Permissions:</strong> Fine-grained runtime user prompts with one-time and foreground-only grants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Android Sandbox: } \text{App}_A \equiv \text{UID}_{10142} \not\equiv \text{App}_B \equiv \text{UID}_{10143} \implies \text{EACCES on Direct Access}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Mobile App Sandboxing & Permission Interceptor Lab</div>
            <div class="lab-subtitle">Simulate mobile application sandbox boundary enforcement and observe runtime permission grants vs unauthorized access attempts.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Requested System Capability (1=Standard Network Socket, 2=Sensitive Camera & Microphone Hardware)</span><span class="ctrl-val" id="mobileoperatingsystems_l2_c1_val">2 permission</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l2_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l2_c1_val').innerText = this.value + ' permission'; updateLab_mobileoperatingsystems_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>User Authorization Decision (1=Granted by User, 2=Denied / Revoked by User)</span><span class="ctrl-val" id="mobileoperatingsystems_l2_c2_val">2 user</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l2_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l2_c2_val').innerText = this.value + ' user'; updateLab_mobileoperatingsystems_2();">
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
                <div class="ro-label">Kernel Sandbox Action</div>
                <div class="ro-val" id="mobileoperatingsystems_l2_r1">BLOCKED: EPERM Operation Not Permitted</div>
            </div>            <div class="readout-item">
                <div class="ro-label">User Privacy Protection</div>
                <div class="ro-val" id="mobileoperatingsystems_l2_r2">SECURE: Zero Sensor Data Leaked</div>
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
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l2_q1">
            <div class="quiz-q-text">What hybrid operating system kernel forms the architectural foundation of Apple iOS, iPadOS, and macOS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q1', 0)">A) XNU, combining the Mach 3.0 microkernel with FreeBSD POSIX layers and IOKit</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q1', 1)">B) The Linux kernel</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q1', 2)">C) Microsoft Windows NT</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q1', 3)">D) MS-DOS 6.22</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l2_q2">
            <div class="quiz-q-text">How does Android enforce application isolation at the underlying operating system layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q2', 0)">A) By assigning each installed application its own unique Linux User ID (UID) and running it in an isolated sandbox</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q2', 1)">B) By requiring users to type a password every time an app opens</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q2', 2)">C) By running all apps inside VirtualBox</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q2', 3)">D) By encrypting the phone's battery</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l2_q3">
            <div class="quiz-q-text">What is the primary role of the Hardware Abstraction Layer (HAL) in Android's architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q3', 0)">A) It defines standard C/C++ interfaces that silicon vendors implement so the Android framework can access hardware without knowing proprietary driver details</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q3', 1)">B) It converts Java code into JavaScript</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q3', 2)">C) It connects the phone to the electrical wall outlet</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l2_q3', 3)">D) It provides internet access over satellite links</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Junior Mobile Architecture & Sandboxing Certificate</h4>
            <p>Conferred for technical competence in Android AOSP and iOS Darwin/XNU kernel architectures, per-app UID sandboxing, and runtime permission systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmobos2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: PROCESS SPAWNING (ZYGOTE) & ANDROID RUNTIME (ART) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Process Spawning (Zygote) & Android Runtime (ART)</div>
            <div class="level-subtitle">Master Android Zygote warm-start process forking, Ahead-of-Time (AOT) vs JIT compilation in ART, and Dalvik history.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Zygote Process & Fast Warm-Start Forking</h3>
                <p>Initializing an entire language virtual machine (allocating heaps, loading thousands of core framework classes, parsing system layouts) takes several seconds. On a smartphone, multi-second app launch times would be unacceptable.</p>
                <p>Android solves this through the Zygote Daemon. During device boot, Zygote initializes the Android Runtime (ART), preloads thousands of common Java/Android classes, pre-renders system drawable resources, and listens on a UNIX domain socket. When a user launches an app, the system server writes to Zygote's socket. Zygote issues a <code>fork()</code> syscall.</p>
                <ul>
                    <li><strong>Copy-on-Write (CoW) Sharing:</strong> Forked apps share preloaded framework code in physical RAM without duplicating memory.</li><li><strong>Sub-50ms App Spawning:</strong> Skips runtime bootstrap; newly spawned process simply loads the app's specific APK dex bytecode.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{App Launch: } \text{Zygote} \xrightarrow{\text{fork}()} \text{NewProcess} \xrightarrow{\text{CoW Shared Framework}} \text{Invoke App } \text{main}()$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Android Runtime (ART) Evolution</h3>
                <p>Early Android ran on the Dalvik Virtual Machine, which used an interpreter and basic Just-In-Time (JIT) compiler. In Android 5.0, Google introduced the Android Runtime (ART), completely replacing Dalvik.</p>
                <p>Initial ART used pure Ahead-of-Time (AOT) compilation: during app installation, <code>dex2oat</code> compiled all DEX bytecode into native ELF machine code (<code>.oat</code>). While this maximized runtime speed, it caused multi-minute app install times and bloated disk footprints. Modern ART uses Profile-Guided Compilation: combining an interpreter, JIT with runtime profiling, and background AOT compilation during overnight idle charging.</p>
                <ul>
                    <li><strong>Profile-Guided Optimization (PGO):</strong> Profiles track frequently executed 'hot' methods during active user sessions.</li><li><strong>dex2oat Background Daemon:</strong> Recompiles hot methods into native machine code when the device is idle and charging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ART Pipeline: } \text{DEX} \xrightarrow{\text{JIT + Profile}} \text{ProfileData} \xrightarrow[\text{Overnight Idle}]{\text{dex2oat AOT}} \text{Optimized Native ELF}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>iOS App Launch & Mach-O Execution</h3>
                <p>Apple iOS takes a fundamentally different path: iOS apps are compiled directly to native ARM64 machine code ahead-of-time (AOT) using Clang and LLVM. No bytecode interpreter or virtual machine is present at runtime.</p>
                <p>When an iOS app launches, the kernel spawns a process, and the dynamic linker (<code>dyld</code>) maps the Mach-O binary into virtual memory. To achieve instant launch, iOS pre-links all system frameworks into a single unified in-memory file called the <code>dyld shared cache</code>. Symbols are resolved in microseconds, and execution jumps straight to native ARM64 instructions.</p>
                <ul>
                    <li><strong>dyld Shared Cache:</strong> All iOS frameworks pre-linked and mapped into shared memory at fixed addresses.</li><li><strong>Zero-Overhead Native Code:</strong> Swift and Objective-C run directly on bare silicon with manual/automatic reference counting (ARC).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{iOS Launch: } \text{posix\_spawn}() \longrightarrow \text{dyld Shared Cache Map} \longrightarrow \text{Native ARM64 Execution}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Android Zygote Cold-Fork vs Clean Boot Latency Simulator</div>
            <div class="lab-subtitle">Simulate process initialization latency and memory consumption comparing cold runtime bootstrap against Zygote warm-start Copy-on-Write forking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Spawning Mechanism (1=Clean Cold Bootstrap from Scratch, 2=Zygote CoW Preloaded Warm Fork)</span><span class="ctrl-val" id="mobileoperatingsystems_l3_c1_val">2 mode</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l3_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l3_c1_val').innerText = this.value + ' mode'; updateLab_mobileoperatingsystems_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>App Runtime Compilation (1=Interpreted Bytecode, 2=Profile-Guided AOT Native Machine Code)</span><span class="ctrl-val" id="mobileoperatingsystems_l3_c2_val">2 compile</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l3_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l3_c2_val').innerText = this.value + ' compile'; updateLab_mobileoperatingsystems_3();">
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
                <div class="ro-label">Time-To-Interactive (TTI)</div>
                <div class="ro-val" id="mobileoperatingsystems_l3_r1">38.0 ms (Instantaneous Launch)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Physical RAM Saved via CoW</div>
                <div class="ro-val" id="mobileoperatingsystems_l3_r2">48.5 MB Shared per Process</div>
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
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l3_q1">
            <div class="quiz-q-text">How does the Android Zygote daemon accelerate application startup times?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q1', 0)">A) By preloading all framework classes and resources at boot and using <code>fork()</code> to spawn apps with instant Copy-on-Write memory sharing</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q1', 1)">B) By deleting the operating system kernel before starting an app</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q1', 2)">C) By disabling all CPU security checks</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q1', 3)">D) By downloading app code from the cloud on every launch</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l3_q2">
            <div class="quiz-q-text">What compilation strategy is employed by modern Android Runtime (ART)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q2', 0)">A) Profile-Guided Compilation: interpreting code initially while profiling hot paths, then compiling hot methods to native machine code during idle charging</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q2', 1)">B) Pure interpretation only</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q2', 2)">C) Compiling all apps to HTML5</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q2', 3)">D) Recompiling the entire Linux kernel for every app</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l3_q3">
            <div class="quiz-q-text">What executable binary format is used by Apple iOS and macOS applications?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q3', 0)">A) Mach-O (Mach Object)</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q3', 1)">B) ELF (Executable and Linkable Format)</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q3', 2)">C) PE (Portable Executable)</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l3_q3', 3)">D) COM flat binary</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Certified Mobile Runtime & Process Spawning Specialist</h4>
            <p>Conferred for technical mastery of Android Zygote warm-forking mechanics, ART profile-guided compilation, and iOS Mach-O dyld shared cache execution.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmobos3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: INTER-PROCESS COMMUNICATION: BINDER IPC & MACH MESSAGES -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Inter-Process Communication: Binder IPC & Mach Messages</div>
            <div class="level-subtitle">Analyze high-speed mobile IPC: Android Binder driver (/dev/binder), AIDL, and Apple Mach ports / XPC.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Android Binder IPC Architecture</h3>
                <p>In Android, components communicate constantly across process boundaries: an app talking to the LocationManagerService, AudioFlinger, or CameraService. Standard Linux IPC mechanisms (UNIX domain sockets, pipes) require copying data twice: from client user space to kernel memory, and from kernel memory to server user space.</p>
                <p>Android Binder is a custom kernel driver (<code>/dev/binder</code>) engineered specifically to achieve Single-Copy IPC. During process initialization, the process issues an <code>mmap()</code> call to <code>/dev/binder</code>. The Binder driver maps a 1MB shared memory buffer between the receiving process's user space and kernel space. When a client sends an IPC transaction, the kernel copies the data directly into the receiver's mapped buffer: exactly one memory copy.</p>
                <ul>
                    <li><strong>Single-Copy Efficiency:</strong> Data copied directly from sender user space into receiver mapped buffer.</li><li><strong>Synchronous RPC Semantics:</strong> Client thread blocks while server thread pool executes transaction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Traditional IPC: } 2 \text{ Copies} \quad \xrightarrow{\text{Android Binder /dev/binder}} \quad 1 \text{ Memory Copy}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>AIDL, Transactions & Thread Pools</h3>
                <p>Developers define remote interfaces using the Android Interface Definition Language (AIDL). The AIDL compiler generates Java and C++ stubs (server-side) and proxies (client-side). When an app invokes a remote method, the proxy flattens parameters into a <code>Parcel</code> byte stream.</p>
                <p>The proxy executes <code>ioctl(BINDER_WRITE_READ)</code>. In the target process, the Binder driver wakes up a worker thread from its internal Binder Thread Pool (capped at 16 threads by default). Crucially, Binder enforces Priority Inheritance across IPC boundaries: if a high-priority foreground app calls a background system service, the service worker thread's priority is temporarily boosted to match the caller.</p>
                <ul>
                    <li><strong>Binder Thread Pool:</strong> 16 dedicated worker threads processing concurrent incoming transactions.</li><li><strong>Priority Inheritance:</strong> Propagates caller thread priority across IPC boundaries to prevent audio and UI stutters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thread Priority: } \text{Prio}(\text{ServerWorker}) = \max(\text{ServerWorker}.\text{base}, \text{CallerThread}.\text{prio})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Apple Mach Ports & XPC Services</h3>
                <p>Under iOS Darwin, all inter-process communication relies on Mach Message Passing through Mach Ports. A Mach Port is a unidirectional, kernel-protected communication channel. Sending a message involves placing a Mach message header and payload into a port queue.</p>
                <p>For complex data exchange, Mach supports Out-of-Line (OOL) memory: the kernel uses virtual memory remapping (copy-on-write) to transfer multi-megabyte buffers between processes with zero physical memory copying. Apple wraps Mach ports in XPC: an asynchronous, type-safe IPC framework with automated launch-on-demand service activation.</p>
                <ul>
                    <li><strong>Mach Port Rights:</strong> Port Send and Receive rights governed by unforgeable kernel capabilities.</li><li><strong>Out-of-Line (OOL) Memory:</strong> Page-table remapping achieving zero-copy transfers for large image and audio buffers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mach OOL Transfer: } \text{VMA}_{\text{receiver}} = \text{MapPages}(\text{PhysicalPages}_{\text{sender}}, \text{PROT\_READ})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Android Binder vs Traditional UNIX Socket IPC Lab</div>
            <div class="lab-subtitle">Simulate inter-process communication latency and memory bus bandwidth comparing traditional dual-copy UNIX sockets against single-copy Android Binder.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>IPC Payload Transfer Size</span><span class="ctrl-val" id="mobileoperatingsystems_l4_c1_val">16384 bytes</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l4_c1" min="64" max="65536" step="4096" value="16384" oninput="document.getElementById('mobileoperatingsystems_l4_c1_val').innerText = this.value + ' bytes'; updateLab_mobileoperatingsystems_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>IPC Driver Mechanism (1=Traditional Dual-Copy UNIX Socket, 2=Single-Copy Android Binder mmap)</span><span class="ctrl-val" id="mobileoperatingsystems_l4_c2_val">2 driver</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l4_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l4_c2_val').innerText = this.value + ' driver'; updateLab_mobileoperatingsystems_4();">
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
                <div class="ro-label">IPC Round-Trip Latency</div>
                <div class="ro-val" id="mobileoperatingsystems_l4_r1">8.4 µs (Single-Copy Hardware DMA)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Copies Executed</div>
                <div class="ro-val" id="mobileoperatingsystems_l4_r2">1 Copy (Direct Kernel-to-User Buffer)</div>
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
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l4_q1">
            <div class="quiz-q-text">How does the Android Binder kernel driver achieve high-speed single-copy IPC?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q1', 0)">A) By using <code>mmap()</code> to map a shared memory buffer between the receiver's user space and kernel space, copying data only once</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q1', 1)">B) By transmitting data over Bluetooth</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q1', 2)">C) By saving data onto an external SD card</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q1', 3)">D) By converting all data into text messages</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l4_q2">
            <div class="quiz-q-text">In Android, what interface definition language is used to define contracts for remote Binder services?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q2', 0)">A) AIDL (Android Interface Definition Language)</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q2', 1)">B) HTML</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q2', 2)">C) SQL</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q2', 3)">D) YAML</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l4_q3">
            <div class="quiz-q-text">What low-level communication primitive provides the message-passing foundation for Apple iOS and Darwin?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q3', 0)">A) Mach Ports</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q3', 1)">B) Named Pipes</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q3', 2)">C) Windows Sockets</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l4_q3', 3)">D) D-Bus</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Mobile IPC & Kernel Communication</h4>
            <p>Conferred for technical mastery of Android Binder single-copy driver architectures, AIDL transaction semantics, and Apple Mach Port IPC.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmobos4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: GRAPHICS COMPOSITING, VSYNC & TOUCH LATENCY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Graphics Compositing, VSYNC & Touch Latency</div>
            <div class="level-subtitle">Dissect Android SurfaceFlinger, Hardware Composer (HWC), Choreographer, iOS Metal/Core Animation, and 120Hz ProMotion touch pipelines.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Project Butter, Choreographer & VSYNC</h3>
                <p>Early Android suffered from visual stutter ('jank'). The human eye is exceptionally sensitive to dropped frames during finger scrolling. Android 4.1's Project Butter introduced VSYNC synchronization to eliminate stutter.</p>
                <p>Modern smartphone displays refresh at 60Hz or 120Hz (ProMotion / Smooth Display). On every hardware refresh, the display hardware emits a Vertical Synchronization (VSYNC) pulse. The Android Choreographer coordinates animation, input processing, view traversal, and hardware rendering to begin strictly on the VSYNC tick, guaranteeing that frames are completed before the display hardware scans out.</p>
                <ul>
                    <li><strong>120Hz Frame Budget:</strong> At 120Hz, an entire frame must be processed, rendered, and composited in under 8.33 milliseconds.</li><li><strong>Triple Buffering:</strong> Front buffer (displaying), Back buffer (compositing), and Third buffer (app drawing) prevents pipeline stalls.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{budget}}(120\text{Hz}) = \frac{1}{120} \text{ s} \approx 8.33 \text{ ms} \quad (\text{Strict Deadline to Avoid Jank})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>SurfaceFlinger & Hardware Composer (HWC)</h3>
                <p>In Android, every visible element (the app window, status bar, navigation bar, and wallpaper) renders into an independent offscreen graphic buffer (<code>GraphicBuffer</code> allocated via Gralloc). The system compositor is SurfaceFlinger.</p>
                <p>SurfaceFlinger accepts buffer queues from all active surfaces and determines how to blend them into a final framebuffer. Rather than doing expensive alpha-blending on the 3D GPU, SurfaceFlinger offloads layers to the Hardware Composer (HWC) HAL: dedicated silicon display processor hardware (overlay planes) that blends multi-layer images on-the-fly during display scanout with zero GPU power consumption.</p>
                <ul>
                    <li><strong>Hardware Overlay Planes:</strong> Dedicated silicon blend engines offloading compositing from the main GPU.</li><li><strong>Gralloc Allocator:</strong> Native memory allocator providing cache-coherent DMA graphic buffers shared across CPU, GPU, and display.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Frame} = \text{HWC}(\text{AppSurface}, \text{StatusBar}, \text{NavigationBar}) \xrightarrow{\text{Zero GPU Blit}} \text{MIPI-DSI Panel}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>iOS Core Animation, Metal & Touch Input Pipelines</h3>
                <p>Apple iOS achieved legendary UI smoothness by prioritizing touch input at the lowest levels of the operating system. The moment a capacitive sensor detects finger contact, an interrupt wakes the kernel, and the touch event is dispatched on an isolated high-priority run-loop thread, preempting background tasks.</p>
                <p>iOS UI rendering is powered by Core Animation and Metal. Core Animation executes rendering out-of-process in <code>backboardd</code> and <code>SpringBoard</code>. The app defines UI layer trees; Core Animation packages layers and commits them to the compositor. Even if an application's main thread is locked in an infinite loop, scrolling and system animations continue rendering at a flawless 120 FPS.</p>
                <ul>
                    <li><strong>Out-of-Process Compositing:</strong> Animations execute in system compositor even if app main thread is blocked.</li><li><strong>Metal API:</strong> Low-overhead GPU graphics driver delivering direct access to Apple silicon unified memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Touch Latency: } T_{\text{touch-to-photon}} \le 20 \text{ ms} \quad (\text{120Hz ProMotion Hardware Scanning})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">VSYNC Frame Pacing & 120Hz Touch Latency Lab</div>
            <div class="lab-subtitle">Simulate display rendering pipelines and observe dropped frames (jank) comparing unsynchronized rendering against 120Hz Choreographer VSYNC locking.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Display Refresh Rate (1=60 Hz Standard, 2=120 Hz ProMotion / Smooth Display)</span><span class="ctrl-val" id="mobileoperatingsystems_l5_c1_val">2 hz</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l5_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l5_c1_val').innerText = this.value + ' hz'; updateLab_mobileoperatingsystems_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rendering Pipeline (1=Unsynchronized Ad-Hoc Rendering, 2=Choreographer Triple-Buffered VSYNC)</span><span class="ctrl-val" id="mobileoperatingsystems_l5_c2_val">2 sync</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l5_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l5_c2_val').innerText = this.value + ' sync'; updateLab_mobileoperatingsystems_5();">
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
                <div class="ro-label">Touch-to-Photon Latency</div>
                <div class="ro-val" id="mobileoperatingsystems_l5_r1">14.2 ms (Buttery 120Hz Response)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dropped Frame Rate (Jank)</div>
                <div class="ro-val" id="mobileoperatingsystems_l5_r2">0.0% Jank (Zero Dropped Frames)</div>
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
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l5_q1">
            <div class="quiz-q-text">In Android graphics architecture, what is the specific role of SurfaceFlinger?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q1', 0)">A) It accepts rendering surfaces from multiple applications, composites them into a single image, and sends them to the display via Hardware Composer</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q1', 1)">B) It converts JPEG images into MP3 songs</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q1', 2)">C) It downloads games from the Google Play Store</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q1', 3)">D) It monitors the battery temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l5_q2">
            <div class="quiz-q-text">At a 120Hz display refresh rate, what is the maximum available time budget per frame to avoid dropping frames (jank)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q2', 0)">A) Approximately 8.33 milliseconds ($1 / 120 \approx 0.00833\text{ s}$)</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q2', 1)">B) 100 milliseconds</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q2', 2)">C) 1 second</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q2', 3)">D) 50 microseconds</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l5_q3">
            <div class="quiz-q-text">Why does iOS maintain notoriously smooth touch responsiveness even when an application's main thread is busy with calculations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q3', 0)">A) Because iOS dispatches touch events on an isolated high-priority thread and executes Core Animation compositing out-of-process in system daemons</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q3', 1)">B) Because iPhones have two physical CPUs inside</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q3', 2)">C) Because iOS does not use touch screens</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l5_q3', 3)">D) Because iOS deletes all background apps when touched</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Mobile Graphics Compositing & Display Subsystems</h4>
            <p>Conferred for advanced mastery of Android SurfaceFlinger/HWC compositing, VSYNC Choreographer frame pacing, and iOS 120Hz ProMotion touch pipelines.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmobos5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MEMORY PRESSURE (LMKD, JETSAM) & TREBLE HAL ARCHITECTURE -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Memory Pressure (LMKD, Jetsam) & Treble HAL Architecture</div>
            <div class="level-subtitle">Evaluate Low-Memory Killer Daemon (LMKD), oom_score_adj, Apple Jetsam, and Android Project Treble HIDL/AIDL HAL decoupling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Low-Memory Killer Daemon (LMKD) & oom_score_adj</h3>
                <p>Traditional desktop operating systems handle memory exhaustion by swapping anonymous memory to hard disk swap space. On mobile devices, swapping to NAND flash is strictly avoided: continuous write-cycles burn out flash memory cells in months, while swap thrashing destroys battery life and introduces multi-second freezing.</p>
                <p>Instead, mobile operating systems terminate background processes to reclaim physical RAM. Android utilizes the Low-Memory Killer Daemon (LMKD). LMKD monitors in-kernel memory pressure events (via PSI: Pressure Stall Information) and ranks every running process by <code>oom_score_adj</code> (-1000 for critical system servers, 0 for foreground apps, 100-200 for visible apps, up to 900+ for cached background apps). When memory breaches threshold watermarks, LMKD sends <code>SIGKILL</code> to cached apps in order of score.</p>
                <ul>
                    <li><strong>Zero Flash Wear:</strong> Reclaiming RAM by killing background apps rather than thrashing flash swap.</li><li><strong>oom_score_adj Scale:</strong> System dynamically adjusts scores as users switch apps; cached apps killed first.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Kill Priority: } \text{App}_{\text{Cached}} (\text{oom\_score\_adj} = 900) \xrightarrow{\text{LMKD SIGKILL}} \text{Free RAM for Foreground} (\text{oom} = 0)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>iOS Jetsam & Dirty vs Clean Memory</h3>
                <p>Apple iOS employs an analogous memory management subsystem called Jetsam. Jetsam categorizes memory into Clean Memory (read-only pages that can be discarded because they can be re-read from disk, such as mapped executable binaries) and Dirty Memory (pages modified by the app that cannot be discarded without losing state).</p>
                <p>When memory pressure rises, Jetsam broadcasts memory warning notifications to apps. If total dirty memory breaches hard memory limits, Jetsam terminates the highest-consumption background process instantly with an <code>EXC_RESOURCE</code> exception. To conserve memory, iOS also implements in-RAM memory compression (compressing idle pages using lz4 in physical RAM).</p>
                <ul>
                    <li><strong>Clean vs Dirty Memory:</strong> Dirty memory cannot be evicted to disk; it must be held in RAM or compressed.</li><li><strong>Jetsam Eviction:</strong> Kernel daemon instantly terminates non-responsive apps exceeding dirty memory quotas.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Physical RAM} = \text{Memory}_{\text{Dirty}} + \text{Memory}_{\text{Compressed}} + \text{Memory}_{\text{Clean}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Android Project Treble & HAL Modularization</h3>
                <p>For the first decade of Android, updating to a new version of the OS was notoriously difficult. Silicon vendors (Qualcomm, Samsung, MediaTek) had to rewrite their proprietary device drivers to match changes in the Android framework, causing severe Android fragmentation.</p>
                <p>In Android 8.0, Google revolutionized Android architecture with Project Treble. Treble introduced a formal, versioned Vendor Interface (VINTF) separating the generic Android OS framework from vendor-specific HAL implementations. HALs were moved out of the system process into standalone vendor daemons communicating via Binder IPC (HIDL / Stable AIDL). This enabled updating the core Android OS without touching silicon vendor drivers.</p>
                <ul>
                    <li><strong>VINTF Separation:</strong> Strict architectural division: <code>/system</code> partition (Google) vs <code>/vendor</code> partition (Silicon OEM).</li><li><strong>Stable AIDL HALs:</strong> Versioned IPC contracts guaranteeing backward binary compatibility across major OS updates.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Generic Android OS (/system)} \xrightarrow{\text{Stable AIDL IPC}} \text{Vendor HALs (/vendor)} \longrightarrow \text{Silicon Drivers}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">LMKD Memory Pressure & oom_score_adj Eviction Lab</div>
            <div class="lab-subtitle">Simulate low-memory pressure events and observe process termination decisions across foreground apps vs cached background tasks.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Device Free Physical RAM</span><span class="ctrl-val" id="mobileoperatingsystems_l6_c1_val">256 MB</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l6_c1" min="128" max="2048" step="128" value="256" oninput="document.getElementById('mobileoperatingsystems_l6_c1_val').innerText = this.value + ' MB'; updateLab_mobileoperatingsystems_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Process Tier (1=Active Foreground UI App, 2=Cached Background Browser Tab)</span><span class="ctrl-val" id="mobileoperatingsystems_l6_c2_val">2 process</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l6_c2_val').innerText = this.value + ' process'; updateLab_mobileoperatingsystems_6();">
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
                <div class="ro-label">LMKD Eviction Decision</div>
                <div class="ro-val" id="mobileoperatingsystems_l6_r1">SIGKILL EXECUTED: Process Terminated (oom 905)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Foreground User Experience</div>
                <div class="ro-val" id="mobileoperatingsystems_l6_r2">100% SMOOTH: Zero UI Interruption</div>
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
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l6_q1">
            <div class="quiz-q-text">Why do mobile operating systems deliberately avoid using traditional disk swap files on internal flash storage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q1', 0)">A) Continuous write-cycles burn out NAND flash memory cells rapidly through write wear-out and cause high power and latency spikes</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q1', 1)">B) Smartphones do not have filesystems</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q1', 2)">C) Flash storage cannot store binary zeros</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q1', 3)">D) Swap files make the phone too heavy to carry</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l6_q2">
            <div class="quiz-q-text">In Android's Low-Memory Killer Daemon (LMKD), which processes are prioritized for immediate termination when RAM is depleted?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q2', 0)">A) Cached background processes with high <code>oom_score_adj</code> values that are invisible to the user</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q2', 1)">B) The currently active foreground application the user is touching</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q2', 2)">C) The system audio driver</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q2', 3)">D) The phone call manager during an emergency call</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l6_q3">
            <div class="quiz-q-text">What was the primary architectural breakthrough introduced by Google's Project Treble in Android 8.0?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q3', 0)">A) It decoupled the core Android OS framework from vendor hardware drivers using stable HAL interfaces, allowing OS updates without vendor driver rewrites</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q3', 1)">B) It replaced the Linux kernel with Windows</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q3', 2)">C) It made all smartphones water-resistant</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l6_q3', 3)">D) It eliminated the need for batteries</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Mobile Kernel Subsystems & Memory Management</h4>
            <p>Conferred for doctoral research mastery in Android LMKD memory scoring, iOS Jetsam dirty memory eviction, and Project Treble HAL decoupling architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmobos6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: MOBILE HARDWARE SECURITY: TRUSTZONE & SECURE ENCLAVE -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Mobile Hardware Security: TrustZone & Secure Enclave</div>
            <div class="level-subtitle">Architect ARM TrustZone, Apple Secure Enclave Processor (SEP), biometric biometric authenticators, and next-generation autonomous mobile fabrics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>ARM TrustZone & Trusted Execution Environments (TEE)</h3>
                <p>Mobile devices store users' most intimate secrets: banking credentials, cryptographic wallet keys, passwords, and biometric fingerprints. If an attacker achieves root access to the Android Linux kernel, traditional software permissions are worthless.</p>
                <p>ARM TrustZone solves this by creating two hardware-isolated security domains on a single CPU core: the Normal World (running the rich OS: Android Linux) and the Secure World (running a minimal Trusted OS: Trusty or OP-TEE). The memory bus hardware propagates a Non-Secure (NS) bit: hardware memory controllers physically block the Normal World from reading Secure World RAM. Transitions occur via the <code>SMC</code> (Secure Monitor Call) instruction.</p>
                <ul>
                    <li><strong>Hardware Memory Gating:</strong> Physical hardware blocks Normal World access to Secure World registers and RAM.</li><li><strong>Secure Monitor Call (SMC):</strong> Hardware trap switching the CPU execution state into the Secure World.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Normal World (Android)} \xrightarrow{\text{SMC Instruction}} \text{Secure Monitor} \xrightarrow{\text{NS Bit Cleared}} \text{Secure World (TEE)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Apple Secure Enclave Processor (SEP)</h3>
                <p>Apple iOS takes hardware isolation even further with the Secure Enclave Processor (SEP). The SEP is not merely a CPU mode; it is a physically independent coprocessor fabricated directly on the Apple Silicon SoC die.</p>
                <p>The SEP features its own dedicated Boot ROM, independent AES hardware cryptographic engine, true hardware random number generator (TRNG), and dedicated encrypted memory. The SEP processes Touch ID and Face ID biometric neural models and Apple Pay credentials. Even if an attacker achieves complete root / kernel code execution on the main CPU, the main CPU hardware has zero capability to read the SEP's encrypted memory.</p>
                <ul>
                    <li><strong>Dedicated Silicon Coprocessor:</strong> Separate CPU core running Apple's proprietary L4-derived secure microkernel.</li><li><strong>Encrypted Memory Bus:</strong> SEP RAM is encrypted on-the-fly with ephemeral hardware keys generated on boot.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SEP RAM} = \text{AES-XTS}_{\text{SiliconKey}}(\text{BiometricTemplates}) \quad (\text{Main CPU Blinded})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Mobile Fabrics & Fellow Honors</h3>
                <p>The modern smartphone is evolving into an autonomous, ambient intelligence hub. Next-generation mobile operating systems integrate dedicated Neural Processing Units (NPUs) executing multi-billion-parameter foundation models locally on-device under a 2-Watt thermal envelope.</p>
                <p>Mobile operating systems coordinate Federated Learning—training neural models locally on private user data and sharing only encrypted gradient updates with the cloud, mathematically preserving privacy. Distinguished Fellow Honors represent the pinnacle of academic distinction, conferred for foundational lifetime contributions to mobile operating systems, touch latency architectures, and mobile security silicon.</p>
                <ul>
                    <li><strong>On-Device NPU Acceleration:</strong> Sub-watt transformer inference for localized conversational AI.</li><li><strong>Fellow Honors:</strong> Conferred for pioneering architectures bridging mobile microkernels, touch compositing, and hardware enclave security.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta W_{\text{global}} = \sum_{k=1}^{K} \frac{n_k}{n} \Delta W_k \quad (\text{Federated Privacy-Preserving Learning})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">ARM TrustZone SMC Context Switch & Biometric Isolation Lab</div>
            <div class="lab-subtitle">Simulate hardware security boundary defenses and observe how ARM TrustZone and Apple SEP prevent biometric key theft even under total kernel compromise.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Host Kernel State (1=Healthy Android Linux Kernel, 2=Total Kernel Root Exploit in Normal World)</span><span class="ctrl-val" id="mobileoperatingsystems_l7_c1_val">2 host</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l7_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l7_c1_val').innerText = this.value + ' host'; updateLab_mobileoperatingsystems_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Biometric Credential Storage (1=Standard Kernel RAM, 2=Hardware ARM TrustZone / Apple SEP)</span><span class="ctrl-val" id="mobileoperatingsystems_l7_c2_val">2 storage</span></div>
                    <input type="range" class="ctrl-slider" id="mobileoperatingsystems_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('mobileoperatingsystems_l7_c2_val').innerText = this.value + ' storage'; updateLab_mobileoperatingsystems_7();">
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
                <div class="ro-label">Biometric Template Security</div>
                <div class="ro-val" id="mobileoperatingsystems_l7_r1">100% ISOLATED: Secure Enclave Untouched</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cryptographic Key Extraction</div>
                <div class="ro-val" id="mobileoperatingsystems_l7_r2">BLOCKED: Hardware Bus Controller Rejected Read</div>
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
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l7_q1">
            <div class="quiz-q-text">How does ARM TrustZone enforce hardware isolation between the Normal World (Android OS) and Secure World (TEE)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q1', 0)">A) Via a hardware Non-Secure (NS) bit propagated across system buses and memory controllers, physically restricting access to secure RAM and peripherals</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q1', 1)">B) By running the Secure World on a different continent</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q1', 2)">C) By encrypting all software in HTML code</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q1', 3)">D) By forcing the user to re-enter their PIN code every 10 seconds</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l7_q2">
            <div class="quiz-q-text">Why cannot an attacker with full root / kernel privileges on iOS extract Face ID biometric templates from an iPhone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q2', 0)">A) Because Face ID data is processed exclusively inside the Secure Enclave Processor (SEP), an isolated hardware coprocessor with encrypted memory inaccessible to the main CPU</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q2', 1)">B) Because Face ID templates are stored on public web servers</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q2', 2)">C) Because Face ID does not use mathematical vectors</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q2', 3)">D) Because root privileges on iOS do not allow reading files</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mobileoperatingsystems_l7_q3">
            <div class="quiz-q-text">What CPU instruction triggers a hardware transition from the ARM Normal World to the Secure World?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q3', 0)">A) The <code>SMC</code> (Secure Monitor Call) instruction</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q3', 1)">B) The <code>NOP</code> instruction</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q3', 2)">C) The <code>HALT</code> instruction</button>                <button class="quiz-option" onclick="checkQuiz('mobileoperatingsystems_l7_q3', 3)">D) The <code>JMP</code> instruction</button>
            </div>
            <div class="quiz-explanation" id="exp-mobileoperatingsystems_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Mobile Kernel & Touch Systems Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to mobile operating systems, touch compositing pipelines, and hardware-isolated enclave security.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmobos7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Mobile Kernel & Touch Systems Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MOBOS-L1-00000000-VERIFIED</div>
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
    "mobileoperatingsystems_l1_q1": {
        "correct": 0,
        "exp": "Passive thermal dissipation and finite battery chemistry require mobile OSs to govern every milliwatt and microsecond of CPU activity."
    },
    "mobileoperatingsystems_l1_q2": {
        "correct": 0,
        "exp": "Mobile OSs freeze background app threads to prevent rogue background processes from draining battery and exhausting RAM."
    },
    "mobileoperatingsystems_l1_q3": {
        "correct": 0,
        "exp": "Android (Linux-based) and iOS (XNU/Darwin-based) command virtually the entire global smartphone market."
    },
    "mobileoperatingsystems_l2_q1": {
        "correct": 0,
        "exp": "XNU is Apple's hybrid kernel combining Mach microkernel messaging and threads with FreeBSD's POSIX APIs and networking stack."
    },
    "mobileoperatingsystems_l2_q2": {
        "correct": 0,
        "exp": "Android leverages Linux multi-user security: every app is treated as an independent user account, preventing inter-app directory snooping."
    },
    "mobileoperatingsystems_l2_q3": {
        "correct": 0,
        "exp": "The HAL standardizes hardware interfaces (camera, sensors, audio), decoupling upper framework services from underlying vendor drivers."
    },
    "mobileoperatingsystems_l3_q1": {
        "correct": 0,
        "exp": "Zygote preloads framework classes into a warm template process; spawning an app is a fast fork() leveraging Copy-on-Write memory."
    },
    "mobileoperatingsystems_l3_q2": {
        "correct": 0,
        "exp": "Modern ART combines JIT interpretation with runtime profiling; dex2oat compiles hot methods to native machine code during overnight charging."
    },
    "mobileoperatingsystems_l3_q3": {
        "correct": 0,
        "exp": "Apple Darwin systems (iOS, macOS) use the Mach-O binary format, executed directly by native ARM64 silicon."
    },
    "mobileoperatingsystems_l4_q1": {
        "correct": 0,
        "exp": "Binder uses mmap() so the kernel copies data directly from the sender into the receiver's address space in a single memory copy."
    },
    "mobileoperatingsystems_l4_q2": {
        "correct": 0,
        "exp": "AIDL files define method signatures and data types, compiling into Java/C++ Binder proxy and stub classes."
    },
    "mobileoperatingsystems_l4_q3": {
        "correct": 0,
        "exp": "Mach Ports are kernel-protected unidirectional message queues forming the communication core of Apple XNU/Darwin."
    },
    "mobileoperatingsystems_l5_q1": {
        "correct": 0,
        "exp": "SurfaceFlinger is Android's system compositor, assembling layer surfaces from apps, status bars, and UI elements into the final display output."
    },
    "mobileoperatingsystems_l5_q2": {
        "correct": 0,
        "exp": "$1 \\text{ second} / 120 \\text{ frames} \\approx 8.33 \\text{ milliseconds}$ per frame to perform input, animation, and rendering."
    },
    "mobileoperatingsystems_l5_q3": {
        "correct": 0,
        "exp": "High-priority touch dispatching and out-of-process Core Animation allow scrolling and transitions to continue even if the app thread stalls."
    },
    "mobileoperatingsystems_l6_q1": {
        "correct": 0,
        "exp": "NAND flash has finite write endurance; swapping continuously degrades flash silicon and introduces battery-draining latency spikes."
    },
    "mobileoperatingsystems_l6_q2": {
        "correct": 0,
        "exp": "LMKD targets high oom_score_adj cached processes, reclaiming RAM while keeping foreground interactive apps unhindered."
    },
    "mobileoperatingsystems_l6_q3": {
        "correct": 0,
        "exp": "Treble separates the /system framework from the /vendor driver partition via versioned HALs, solving Android OS update fragmentation."
    },
    "mobileoperatingsystems_l7_q1": {
        "correct": 0,
        "exp": "TrustZone hardware gates access via the NS bit on the system bus; Normal World execution cannot physically read Secure World memory."
    },
    "mobileoperatingsystems_l7_q2": {
        "correct": 0,
        "exp": "The Secure Enclave is a separate physical coprocessor with isolated encrypted RAM; the main application CPU cannot read its internal data."
    },
    "mobileoperatingsystems_l7_q3": {
        "correct": 0,
        "exp": "The SMC (Secure Monitor Call) instruction traps to the Secure Monitor in hardware, switching the processor into the Secure World."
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
        "title": "Mobile OS Fundamentals Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for foundational understanding of mobile hardware thermal constraints, battery chemistry budgets, and mobile application lifecycle states."
    },
    "2": {
        "title": "Junior Mobile Architecture & Sandboxing Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for technical competence in Android AOSP and iOS Darwin/XNU kernel architectures, per-app UID sandboxing, and runtime permission systems."
    },
    "3": {
        "title": "Certified Mobile Runtime & Process Spawning Specialist",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for technical mastery of Android Zygote warm-forking mechanics, ART profile-guided compilation, and iOS Mach-O dyld shared cache execution."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Mobile IPC & Kernel Communication",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for technical mastery of Android Binder single-copy driver architectures, AIDL transaction semantics, and Apple Mach Port IPC."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Mobile Graphics Compositing & Display Subsystems",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of Android SurfaceFlinger/HWC compositing, VSYNC Choreographer frame pacing, and iOS 120Hz ProMotion touch pipelines."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Mobile Kernel Subsystems & Memory Management",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for doctoral research mastery in Android LMKD memory scoring, iOS Jetsam dirty memory eviction, and Project Treble HAL decoupling architectures."
    },
    "7": {
        "title": "Mobile Kernel & Touch Systems Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to mobile operating systems, touch compositing pipelines, and hardware-isolated enclave security."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsmobos' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-MOBOS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_mobileoperatingsystems_1() {

                    var pol = parseInt(document.getElementById('mobileoperatingsystems_l1_c1').value, 10);
                    var cap = parseFloat(document.getElementById('mobileoperatingsystems_l1_c2').value);
                    if (pol === 1) {
                        var hrs = ((cap / 4500) * 28.5).toFixed(1);
                        document.getElementById('mobileoperatingsystems_l1_r1').innerText = hrs + ' Hours (Deep Sleep Power Gated)';
                        document.getElementById('mobileoperatingsystems_l1_r2').innerText = '1.2% / Hour (Background Daemons Frozen)';
                    } else {
                        var hrs = ((cap / 4500) * 5.2).toFixed(1);
                        document.getElementById('mobileoperatingsystems_l1_r1').innerText = hrs + ' Hours (Severe Battery Bleed)';
                        document.getElementById('mobileoperatingsystems_l1_r2').innerText = '18.4% / Hour (Continuous CPU & GPS Wake-Locks)';
                    }
                
}
function updateLab_mobileoperatingsystems_2() {

                    var perm = parseInt(document.getElementById('mobileoperatingsystems_l2_c1').value, 10);
                    var usr = parseInt(document.getElementById('mobileoperatingsystems_l2_c2').value, 10);
                    if (perm === 1) {
                        document.getElementById('mobileoperatingsystems_l2_r1').innerText = 'PERMITTED: Standard Normal Permission Granted';
                        document.getElementById('mobileoperatingsystems_l2_r2').innerText = 'STABLE: Outbound HTTPS Traffic Allowed';
                    } else {
                        if (usr === 1) {
                            document.getElementById('mobileoperatingsystems_l2_r1').innerText = 'AUTHORIZED: Runtime Token Generated for Camera';
                            document.getElementById('mobileoperatingsystems_l2_r2').innerText = 'ACTIVE: Green Privacy Dot Displayed in Status Bar';
                        } else {
                            document.getElementById('mobileoperatingsystems_l2_r1').innerText = 'BLOCKED: SecurityException Thrown by Framework';
                            document.getElementById('mobileoperatingsystems_l2_r2').innerText = 'PROTECTED: Camera Hardware Power-Gated';
                        }
                    }
                
}
function updateLab_mobileoperatingsystems_3() {

                    var mode = parseInt(document.getElementById('mobileoperatingsystems_l3_c1').value, 10);
                    var comp = parseInt(document.getElementById('mobileoperatingsystems_l3_c2').value, 10);
                    if (mode === 1) {
                        document.getElementById('mobileoperatingsystems_l3_r1').innerText = '1,850 ms (Cold Virtual Machine Initialization)';
                        document.getElementById('mobileoperatingsystems_l3_r2').innerText = '0.0 MB (Framework Re-allocated in Private Heap)';
                    } else {
                        var tti = (comp === 1) ? '125.0 ms' : '38.0 ms';
                        document.getElementById('mobileoperatingsystems_l3_r1').innerText = tti + ' (Zygote fork() Fast Memory Clone)';
                        document.getElementById('mobileoperatingsystems_l3_r2').innerText = '48.5 MB (Preloaded Android Framework Shared)';
                    }
                
}
function updateLab_mobileoperatingsystems_4() {

                    var bytes = parseFloat(document.getElementById('mobileoperatingsystems_l4_c1').value);
                    var drv = parseInt(document.getElementById('mobileoperatingsystems_l4_c2').value, 10);
                    if (drv === 1) {
                        var lat = (18.2 + (bytes * 0.0018)).toFixed(1);
                        document.getElementById('mobileoperatingsystems_l4_r1').innerText = lat + ' µs (User -> Kernel -> User Copies)';
                        document.getElementById('mobileoperatingsystems_l4_r2').innerText = '2 Copies (High Bus Bandwidth & Cache Pollution)';
                    } else {
                        var lat = (6.2 + (bytes * 0.0009)).toFixed(1);
                        document.getElementById('mobileoperatingsystems_l4_r1').innerText = lat + ' µs (Single-Copy mmap Receiver Map)';
                        document.getElementById('mobileoperatingsystems_l4_r2').innerText = '1 Copy (Direct mmap Single Memory Write)';
                    }
                
}
function updateLab_mobileoperatingsystems_5() {

                    var hz = parseInt(document.getElementById('mobileoperatingsystems_l5_c1').value, 10);
                    var sync = parseInt(document.getElementById('mobileoperatingsystems_l5_c2').value, 10);
                    if (sync === 1) {
                        document.getElementById('mobileoperatingsystems_l5_r1').innerText = '48.5 ms (Tearing & Pipeline Stalls)';
                        document.getElementById('mobileoperatingsystems_l5_r2').innerText = '18.4% Jank (Visible Frame Drops During Scroll)';
                    } else {
                        if (hz === 1) {
                            document.getElementById('mobileoperatingsystems_l5_r1').innerText = '28.0 ms (60Hz VSYNC Locked)';
                            document.getElementById('mobileoperatingsystems_l5_r2').innerText = '0.2% Jank (Consistent 16.6ms Pacing)';
                        } else {
                            document.getElementById('mobileoperatingsystems_l5_r1').innerText = '14.2 ms (120Hz ProMotion Ultra-Low Latency)';
                            document.getElementById('mobileoperatingsystems_l5_r2').innerText = '0.0% Jank (Flawless 8.33ms Frame Completion)';
                        }
                    }
                
}
function updateLab_mobileoperatingsystems_6() {

                    var ram = parseFloat(document.getElementById('mobileoperatingsystems_l6_c1').value);
                    var proc = parseInt(document.getElementById('mobileoperatingsystems_l6_c2').value, 10);
                    if (proc === 1) {
                        document.getElementById('mobileoperatingsystems_l6_r1').innerText = 'PROTECTED: oom_score_adj = 0 (Immune to Eviction)';
                        document.getElementById('mobileoperatingsystems_l6_r2').innerText = 'ACTIVE: Rendering Foreground Frames at 120 FPS';
                    } else {
                        if (ram < 512) {
                            document.getElementById('mobileoperatingsystems_l6_r1').innerText = 'TERMINATED: SIGKILL Sent by LMKD (oom_score_adj = 905)';
                            document.getElementById('mobileoperatingsystems_l6_r2').innerText = 'FREED: 185 MB Reclaimed for Active Foreground Task';
                        } else {
                            document.getElementById('mobileoperatingsystems_l6_r1').innerText = 'PRESERVED: RAM Within Safe Headroom Margins';
                            document.getElementById('mobileoperatingsystems_l6_r2').innerText = 'CACHED: Ready for Instant Warm-Switch Resumption';
                        }
                    }
                
}
function updateLab_mobileoperatingsystems_7() {

                    var host = parseInt(document.getElementById('mobileoperatingsystems_l7_c1').value, 10);
                    var stg = parseInt(document.getElementById('mobileoperatingsystems_l7_c2').value, 10);
                    if (stg === 1) {
                        if (host === 2) {
                            document.getElementById('mobileoperatingsystems_l7_r1').innerText = 'COMPROMISED: Biometric Vector Stolen by Root Attacker!';
                            document.getElementById('mobileoperatingsystems_l7_r2').innerText = 'EXPOSED: Unprotected Kernel Physical RAM Dumped';
                        } else {
                            document.getElementById('mobileoperatingsystems_l7_r1').innerText = 'VULNERABLE: Keys in Kernel Memory (Weak Isolation)';
                            document.getElementById('mobileoperatingsystems_l7_r2').innerText = 'TEMPORARY PASS: Awaiting Inevitable Kernel Zero-Day';
                        }
                    } else {
                        document.getElementById('mobileoperatingsystems_l7_r1').innerText = '100% ISOLATED: Secure Enclave / TrustZone Active';
                        document.getElementById('mobileoperatingsystems_l7_r2').innerText = 'BLOCKED: Hardware Memory Bus Bit Masked (Physical Silicon Protection)';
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
    updateLab_mobileoperatingsystems_1();
    updateLab_mobileoperatingsystems_2();
    updateLab_mobileoperatingsystems_3();
    updateLab_mobileoperatingsystems_4();
    updateLab_mobileoperatingsystems_5();
    updateLab_mobileoperatingsystems_6();
    updateLab_mobileoperatingsystems_7();
    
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
