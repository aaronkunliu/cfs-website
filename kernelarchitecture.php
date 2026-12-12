<?php
// CFS Kernel Architecture
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Kernel Architecture | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Kernel Architecture: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The foundational core of system software engineering: kernel space vs user space privileges, hardware privilege rings, monolithic architectures, IPC-driven microkernels, capability security proofs, exokernel library OS design, and hyper-lean unikernels.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/kernelarchitecture.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Kernel Architecture | CFS Masterclasses">
    <meta property="og:description" content="The foundational core of system software engineering: kernel space vs user space privileges, hardware privilege rings, monolithic architectures, IPC-driven microkernels, capability security proofs, exokernel library OS design, and hyper-lean unikernels.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/kernelarchitecture.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/kernelarchitecture.php" style="color: #76b900; font-weight: 700;">Kernel Architecture <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Monolithic Kernels & seL4 Microkernels to Exokernels & Unikernels
    </div>
    <h1>Kernel Architecture</h1>
    <p>The foundational core of system software engineering: kernel space vs user space privileges, hardware privilege rings, monolithic architectures, IPC-driven microkernels, capability security proofs, exokernel library OS design, and hyper-lean unikernels.</p>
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

<!-- LEVEL 1: WHAT IS AN OPERATING SYSTEM KERNEL? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What is an Operating System Kernel?</div>
            <div class="level-subtitle">Discover how the kernel serves as the invisible master commander between physical silicon circuits and user software.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Master Brain of the Computer</h3>
                <p>When you turn on a computer, smartphone, or game console, thousands of hardware components wake up: the CPU, RAM sticks, graphics processor, and storage drives. Without a central program orchestrating them, these parts cannot understand each other. The kernel is the first program loaded into memory that remains active continuously to manage all hardware resources.</p>
                <p>Every time an application wants to show an image on screen, save a game file, or play music through speakers, it asks the kernel for permission. The kernel prevents rogue programs from crashing the system and ensures that every application receives a fair share of compute time.</p>
                <ul>
                    <li><strong>Kernel Definition:</strong> The privileged core program of an operating system possessing complete control over all physical hardware.</li><li><strong>Resource Multiplexing:</strong> Dividing CPU cycles, RAM capacity, and peripheral access safely among multiple competing applications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{System} = \text{Hardware (Silicon)} + \text{Kernel (Privileged OS)} + \text{User Applications}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>User Space vs Kernel Space</h3>
                <p>Modern processors enforce a strict physical boundary between user space and kernel space. User space is where normal programs like web browsers, text editors, and video games execute. These programs run with restricted permissions so that an error in a game cannot corrupt other applications or destroy the system.</p>
                <p>Kernel space is the protected memory sanctuary where the kernel executes with full hardware privileges. Whenever a user program requires hardware services, it must request a controlled transition called a system call, temporarily handing execution to the kernel.</p>
                <ul>
                    <li><strong>User Space (Ring 3):</strong> Sandboxed execution domain with non-privileged instructions and isolated virtual memory.</li><li><strong>Kernel Space (Ring 0):</strong> Unrestricted hardware execution domain with direct access to physical memory and CPU control registers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Isolation Ratio } R_{\text{iso}} = \frac{\text{Privileged Instructions}}{\text{Total Instruction Set Architecture (ISA)}} \times 100\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The First Boot & Hardware Initialization</h3>
                <p>When electric power energizes a motherboard, the CPU executes firmware stored in non-volatile flash memory known as the UEFI or BIOS. The firmware performs a Power-On Self-Test (POST), checks hardware integrity, and reads the bootloader from disk storage.</p>
                <p>The bootloader unpacks the compressed kernel binary into physical RAM, initializes hardware page tables, sets up processor interrupt descriptor tables, and jumps to the kernel main entry point. The kernel then spawns process ID 1 (systemd, init, or launchd) to start the digital world.</p>
                <ul>
                    <li><strong>Boot Sequence:</strong> Reset Vector &rarr; UEFI/BIOS POST &rarr; Bootloader (GRUB/systemd-boot) &rarr; Kernel &rarr; Init (PID 1).</li><li><strong>PID 1:</strong> The primordial ancestor process from which all background daemons, user sessions, and graphical environments branch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{boot}} = T_{\text{POST}} + T_{\text{firmware}} + T_{\text{bootloader}} + T_{\text{kernel\_init}} + T_{\text{services}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">System Call Frequency & Privilege Switch Simulator</div>
            <div class="lab-subtitle">Simulate CPU cycles consumed when transitioning between User Space (Ring 3) and Kernel Space (Ring 0) under varying I/O loads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Syscall Rate (kops/sec)</span><span class="ctrl-val" id="kernelarchitecture_l1_c1_val">100 kops</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l1_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('kernelarchitecture_l1_c1_val').innerText = this.value + ' kops'; updateLab_kernelarchitecture_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Privilege Switch Overhead (Cycles)</span><span class="ctrl-val" id="kernelarchitecture_l1_c2_val">250 cycles</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l1_c2" min="50" max="800" step="10" value="250" oninput="document.getElementById('kernelarchitecture_l1_c2_val').innerText = this.value + ' cycles'; updateLab_kernelarchitecture_1();">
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
                <div class="ro-label">CPU Execution Overhead</div>
                <div class="ro-val" id="kernelarchitecture_l1_r1">0.83 %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Kernel Transition Latency</div>
                <div class="ro-val" id="kernelarchitecture_l1_r2">83.3 ns</div>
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
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l1_q1">
            <div class="quiz-q-text">What is the primary role of an operating system kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q1', 0)">A) To manage hardware resources and mediate access between hardware and applications</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q1', 1)">B) To provide graphical wallpapers and themes for user desktop windows</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q1', 2)">C) To act as a web browser for internet navigation</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q1', 3)">D) To physically solder transistors on the silicon die</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l1_q2">
            <div class="quiz-q-text">Why does a CPU divide execution into User Space and Kernel Space?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q2', 0)">A) To prevent user application bugs or crashes from corrupting hardware or the entire operating system</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q2', 1)">B) To make user applications run twice as fast as the operating system</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q2', 2)">C) To allow games to directly modify motherboard voltage regulators without permission</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q2', 3)">D) To save electricity by turning off the CPU clock during user tasks</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l1_q3">
            <div class="quiz-q-text">Which program is the very first ancestor process spawned by the kernel on Linux/Unix systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q3', 0)">A) Process ID 1 (init or systemd)</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q3', 1)">B) Web Browser (PID 9999)</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q3', 2)">C) Video Driver Display Server</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l1_q3', 3)">D) BIOS Firmware Daemon</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Kernel Architecture Level 1 Certificate</h4>
            <p>Conferred for demonstrated fundamental understanding of operating system kernel roles, hardware multiplexing, and user-kernel isolation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfskarch1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MONOLITHIC KERNELS VS MICROKERNELS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Monolithic Kernels vs Microkernels</div>
            <div class="level-subtitle">Explore architectural paradigms: giant unified operating systems versus minimal, modular message-passing microkernel foundations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Monolithic Fortress</h3>
                <p>In a monolithic kernel architecture, all core operating system services execute together inside a single, shared address space with supervisor privileges. The virtual memory manager, process scheduler, file systems, network protocol stacks, and device drivers all reside in kernel space.</p>
                <p>The primary advantage of a monolithic kernel is raw performance: communication between subsystems occurs via direct C function calls and shared memory pointers without context switches. However, a bug in a third-party device driver can trigger a fatal kernel panic and crash the entire system.</p>
                <ul>
                    <li><strong>Monolithic Examples:</strong> Linux, FreeBSD, OpenBSD, traditional Unix.</li><li><strong>Performance vs Safety Tradeoff:</strong> Ultra-fast zero-overhead internal communication vs large single-point-of-failure attack surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Monolithic Overhead } T_{\text{call}} \approx \mathcal{O}(1) \quad (\text{Direct In-Memory Function Pointer})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Microkernel Philosophy</h3>
                <p>The microkernel architecture strips the kernel down to the bare minimum required to govern hardware: thread scheduling, low-level inter-process communication (IPC), and hardware address space translation. All other services—including file systems, network stacks, and device drivers—are moved into user space as independent server processes.</p>
                <p>If a network driver crashes in a microkernel system, the microkernel detects the crash and cleanly restarts the driver process in user space without rebooting the computer. This provides unmatched fault tolerance, reliability, and security.</p>
                <ul>
                    <li><strong>Microkernel Pioneers:</strong> Mach, seL4, Minix 3, QNX Neutrino.</li><li><strong>Fault Domain Isolation:</strong> Subsystem failure containment where crashed device drivers do not compromise kernel state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Kernel Footprint: } S_{\text{micro}} \ll S_{\text{monolithic}} \quad (10^4 \text{ LOC vs } 10^7 \text{ LOC})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Inter-Process Communication (IPC) Mechanics</h3>
                <p>Because microkernel servers live in isolated user-space memory spaces, they cannot directly read or write each other's memory. When an application wants to write a file, it must send an IPC message to the file system server through the microkernel.</p>
                <p>IPC requires two context switches: from client user space to kernel space, and from kernel space to server user space. Computer scientists pioneered synchronous rendezvous, register-based message passing, and shared memory buffers to reduce IPC latency from thousands of clock cycles to tens of cycles.</p>
                <ul>
                    <li><strong>Synchronous IPC:</strong> Sender blocks until the receiver is ready, eliminating buffer copying and dynamic kernel memory allocation.</li><li><strong>L4 IPC Optimization:</strong> Passing small messages directly through hardware CPU registers (eax, ebx, ecx, edx).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{IPC}} = 2 \times T_{\text{switch}} + T_{\text{copy}} + T_{\text{validation}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Monolithic vs Microkernel IPC Overhead Simulator</div>
            <div class="lab-subtitle">Compare message passing and context switch latencies between monolithic direct calls and microkernel IPC round-trips.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>IPC Message Size (Bytes)</span><span class="ctrl-val" id="kernelarchitecture_l2_c1_val">64 B</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l2_c1" min="16" max="4096" step="16" value="64" oninput="document.getElementById('kernelarchitecture_l2_c1_val').innerText = this.value + ' B'; updateLab_kernelarchitecture_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Context Switch Cost (Cycles)</span><span class="ctrl-val" id="kernelarchitecture_l2_c2_val">400 cyc</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l2_c2" min="100" max="2000" step="50" value="400" oninput="document.getElementById('kernelarchitecture_l2_c2_val').innerText = this.value + ' cyc'; updateLab_kernelarchitecture_2();">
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
                <div class="ro-label">Microkernel Round-Trip Time</div>
                <div class="ro-val" id="kernelarchitecture_l2_r1">310 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Monolithic Equivalent Time</div>
                <div class="ro-val" id="kernelarchitecture_l2_r2">3.3 ns</div>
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
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l2_q1">
            <div class="quiz-q-text">What happens in a monolithic kernel when a buggy device driver dereferences a NULL pointer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q1', 0)">A) The entire kernel panics and halts the operating system because drivers run in Ring 0</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q1', 1)">B) Only that individual user window closes while the rest of the OS continues unaffected</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q1', 2)">C) The motherboard automatically switches to an emergency backup CPU</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q1', 3)">D) The web browser takes over driver responsibilities</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l2_q2">
            <div class="quiz-q-text">Where do device drivers and file systems execute in a pure microkernel architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q2', 0)">A) In isolated user-space processes with restricted privileges</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q2', 1)">B) Directly inside the privileged CPU microcode</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q2', 2)">C) In kernel space alongside the thread scheduler</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q2', 3)">D) Inside the computer monitor display buffer</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l2_q3">
            <div class="quiz-q-text">How did Jochen Liedtke dramatically accelerate L4 microkernel IPC performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q3', 0)">A) By passing short messages directly through hardware CPU registers instead of memory copies</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q3', 1)">B) By eliminating thread scheduling entirely</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q3', 2)">C) By running all applications as root administrators</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l2_q3', 3)">D) By replacing C code with interpreted Python scripts</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Kernel Architecture Level 2 Certificate</h4>
            <p>Conferred for demonstrated mastery of monolithic vs microkernel paradigms, fault domain boundaries, and IPC message-passing mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfskarch2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: HARDWARE PRIVILEGE RINGS & CPU ARCHITECTURES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Hardware Privilege Rings & CPU Architectures</div>
            <div class="level-subtitle">Analyze how x86 Ring levels, ARM Exception Levels, and hardware trap instructions enforce silicon-level security boundaries.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>x86 Protection Rings (Rings 0 through 3)</h3>
                <p>x86 microprocessors feature four concentric privilege rings, labeled Ring 0 (most privileged) down to Ring 3 (least privileged). Ring 0 is designated for the operating system supervisor, granting permission to execute instructions that halt the processor (HLT), clear interrupts (CLI), and load page directory base registers (CR3).</p>
                <p>Ring 3 is designated for user applications. Rings 1 and 2 were originally designed for operating system services and device drivers, but mainstream OSes like Linux and Windows adopted a two-tier model (Ring 0 and Ring 3) for portability across non-x86 architectures like ARM and RISC-V.</p>
                <ul>
                    <li><strong>Ring 0 (Supervisor):</strong> Full control over CPU execution flags, segment descriptors, and control registers CR0-CR4.</li><li><strong>Ring 3 (User):</strong> Hardware-enforced trap on any attempt to execute privileged CPU opcodes, raising a General Protection Fault (#GP).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CPL (Current Privilege Level)} = \text{CS Register}[1:0] \in \{0, 1, 2, 3\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>ARM Exception Levels (EL0 to EL3)</h3>
                <p>The ARM64 (AArch64) architecture structures hardware privilege through four discrete Exception Levels: EL0 for user applications, EL1 for operating system kernels, EL2 for hypervisors running virtual machines, and EL3 for the Secure Monitor firmware.</p>
                <p>ARM also partitions the hardware into Normal World (Rich OS like Android/Linux) and Secure World (TrustZone for cryptographic key storage, biometric processing, and DRM). An execution transition between worlds is orchestrated at EL3 via Secure Monitor Call (SMC) instructions.</p>
                <ul>
                    <li><strong>EL0 / EL1:</strong> Application User Mode and Kernel Operating System Mode.</li><li><strong>EL2 / EL3:</strong> Hardware-Assisted Hypervisor Mode and TrustZone Secure Firmware Mode.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ARM Hierarchy: } \text{EL0 (User)} < \text{EL1 (Kernel)} < \text{EL2 (Hypervisor)} < \text{EL3 (Secure Monitor)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Fast System Call Hardware Traps</h3>
                <p>Historically, user programs requested kernel services using software interrupt instructions like x86 <code>INT 0x80</code>. The processor had to read the Interrupt Descriptor Table (IDT), check segment registers, push flags and return addresses onto the stack, and switch privilege levels—requiring upwards of 300 to 500 clock cycles.</p>
                <p>Modern CPUs introduced dedicated fast system call instructions: <code>SYSCALL</code>/<code>SYSRET</code> (AMD64) and <code>SYSENTER</code>/<code>SYSEXIT</code> (Intel x86), as well as <code>SVC</code> (Supervisor Call on ARM). These instructions store target handler addresses in Model-Specific Registers (MSRs) and bypass the IDT entirely, completing in under 40 clock cycles.</p>
                <ul>
                    <li><strong>MSR Configuration:</strong> IA32_LSTAR holds the 64-bit rip address of the kernel syscall entry point (<code>entry_SYSCALL_64</code>).</li><li><strong>Atomic State Swap:</strong> Hardware swaps User Stack Pointer (RSP) for Kernel Stack Pointer and saves RIP to RCX atomically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{SYSCALL}} \approx 35 \text{ cycles} \ll T_{\text{INT 0x80}} \approx 320 \text{ cycles}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">CPU Privilege Ring Transition Latency Analyzer</div>
            <div class="lab-subtitle">Calculate processor clock cycles and nanosecond latency during legacy software interrupts (INT 0x80) vs hardware fast syscalls (SYSCALL).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CPU Clock Frequency (GHz)</span><span class="ctrl-val" id="kernelarchitecture_l3_c1_val">3.4 GHz</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l3_c1" min="1.0" max="5.0" step="0.2" value="3.4" oninput="document.getElementById('kernelarchitecture_l3_c1_val').innerText = this.value + ' GHz'; updateLab_kernelarchitecture_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Trap Type (1=Fast SYSCALL, 2=Legacy INT)</span><span class="ctrl-val" id="kernelarchitecture_l3_c2_val">1 mode</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l3_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('kernelarchitecture_l3_c2_val').innerText = this.value + ' mode'; updateLab_kernelarchitecture_3();">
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
                <div class="ro-label">Hardware Trap Latency</div>
                <div class="ro-val" id="kernelarchitecture_l3_r1">10.3 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Execution Cycles Consumed</div>
                <div class="ro-val" id="kernelarchitecture_l3_r2">35 cycles</div>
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
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l3_q1">
            <div class="quiz-q-text">What prevents a user application from directly executing the x86 'HLT' instruction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q1', 0)">A) The CPU hardware checks the Current Privilege Level (CPL); if CPL &gt; 0, it raises a #GP exception</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q1', 1)">B) The operating system scans all software source code before running it</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q1', 2)">C) The motherboard power supply shuts off immediately</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q1', 3)">D) The compiler refuses to translate the word 'HLT'</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l3_q2">
            <div class="quiz-q-text">In ARM64 architecture, what exception level is reserved for Type-1 hypervisors like KVM or Xen?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q2', 0)">A) EL2 (Hypervisor Mode)</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q2', 1)">B) EL0 (User Application Mode)</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q2', 2)">C) EL1 (Operating System Mode)</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q2', 3)">D) EL3 (Secure Monitor Firmware)</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l3_q3">
            <div class="quiz-q-text">Why is the x86-64 'SYSCALL' instruction nearly 10x faster than legacy 'INT 0x80'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q3', 0)">A) It reads the kernel entry point directly from pre-programmed Model-Specific Registers (MSRs) instead of traversing the IDT memory table</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q3', 1)">B) It disables all CPU security checks permanently</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q3', 2)">C) It executes instructions on the GPU instead of the CPU</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l3_q3', 3)">D) It compresses the operating system into 16 bits</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Kernel Architecture Level 3 Certificate</h4>
            <p>Conferred for mastery of CPU hardware privilege rings, x86 CPL checks, ARM Exception Levels, and fast hardware syscall transitions.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfskarch3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: HYBRID & MODULAR KERNEL ARCHITECTURES -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Hybrid & Modular Kernel Architectures</div>
            <div class="level-subtitle">Investigate dynamic Loadable Kernel Modules (LKM), symbol resolution, the Windows NT Executive/HAL, and Apple XNU.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Loadable Kernel Modules (LKM)</h3>
                <p>Early monolithic operating systems required a complete kernel recompile and system reboot whenever a new network card or storage controller was installed. Modern OSes solve this through Loadable Kernel Modules (LKMs), dynamically linking object files directly into the running kernel address space.</p>
                <p>When a module is inserted via <code>insmod</code>, the kernel module loader allocates supervisor memory, resolves external symbols against the kernel symbol table (<code>/proc/kallsyms</code>), applies ELF relocation entries, and invokes the module's initialization routine (<code>module_init</code>).</p>
                <ul>
                    <li><strong>Symbol Resolution:</strong> Linking undefined module symbols to kernel functions exported via <code>EXPORT_SYMBOL()</code> macros.</li><li><strong>Kernel Tainting:</strong> The kernel sets taint flags if out-of-tree, proprietary, or unsigned modules are inserted into Ring 0.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SymResolve: } \text{Addr}(\text{printk}) = \text{Lookup}(\mathcal{S}_{\text{ksymtab}}, \text{'printk'})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Windows NT Architecture & HAL</h3>
                <p>Windows NT was architected by Dave Cutler as a hybrid operating system, combining the speed of monolithic subsystems with the modular layering of microkernels. At the base sits the Hardware Abstraction Layer (HAL), hiding motherboard-specific chipsets, APICs, and timers behind standard C functions.</p>
                <p>Above the HAL sits the NT Kernel (microkernel core handling thread dispatching, interrupt traps, and multiprocessor synchronization) and the NT Executive (high-level subsystems like the Object Manager, Memory Manager, Process Manager, and Security Reference Monitor).</p>
                <ul>
                    <li><strong>Hardware Abstraction Layer (HAL):</strong> Dynamic library (hal.dll) isolating the NT kernel from motherboard hardware quirks.</li><li><strong>Object Manager:</strong> Unified kernel subsystem tracking handles, reference counts, and ACL security for all OS resources.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NT Structure: } \text{User Subsystems} \longleftrightarrow \text{Executive} \longleftrightarrow \text{NT Kernel} \longleftrightarrow \text{HAL} \longleftrightarrow \text{Hardware}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Apple XNU & Mach Subsystems</h3>
                <p>Apple's macOS, iOS, watchOS, and visionOS run on the XNU kernel ('X is Not Unix'). XNU is a hybrid kernel engineered from Carnegie Mellon University's Mach microkernel, FreeBSD's POSIX subsystem, and Apple's object-oriented C++ driver framework (I/O Kit).</p>
                <p>Mach provides low-level primitives: threads, tasks, virtual memory management, and message-based Mach port IPC. FreeBSD provides the POSIX programming interface, file systems, BSD sockets, and process credentials, all linked in a single address space for performance.</p>
                <ul>
                    <li><strong>Mach Ports:</strong> Unidirectional, capability-protected communication channels carrying structured messages between tasks.</li><li><strong>I/O Kit:</strong> Object-oriented C++ framework enforcing power management, hot-plugging, and driver memory isolation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{XNU} = \text{Mach Microkernel Primitives} + \text{FreeBSD POSIX/VFS} + \text{I/O Kit Drivers}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Dynamic LKM Memory & Relocation Simulator</div>
            <div class="lab-subtitle">Calculate kernel supervisor memory footprint and dynamic ELF relocation overhead when loading modular device drivers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Module Code Size (KB)</span><span class="ctrl-val" id="kernelarchitecture_l4_c1_val">512 KB</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l4_c1" min="64" max="4096" step="64" value="512" oninput="document.getElementById('kernelarchitecture_l4_c1_val').innerText = this.value + ' KB'; updateLab_kernelarchitecture_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Unresolved Relocations</span><span class="ctrl-val" id="kernelarchitecture_l4_c2_val">1200 symbols</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l4_c2" min="100" max="5000" step="100" value="1200" oninput="document.getElementById('kernelarchitecture_l4_c2_val').innerText = this.value + ' symbols'; updateLab_kernelarchitecture_4();">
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
                <div class="ro-label">Module Memory Footprint</div>
                <div class="ro-val" id="kernelarchitecture_l4_r1">128 Pages</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Relocation Resolution Time</div>
                <div class="ro-val" id="kernelarchitecture_l4_r2">180 μs</div>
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
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l4_q1">
            <div class="quiz-q-text">What is the primary function of the Hardware Abstraction Layer (HAL) in Windows NT?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q1', 0)">A) To present a uniform hardware interface to the kernel, abstracting motherboard chipset and APIC differences</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q1', 1)">B) To convert DirectX graphics commands into MP3 audio streams</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q1', 2)">C) To scan hard drives for malicious software</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q1', 3)">D) To provide web server hosting capabilities</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l4_q2">
            <div class="quiz-q-text">How does a Loadable Kernel Module (LKM) gain access to core kernel functions like 'kmalloc'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q2', 0)">A) The kernel resolves the module's undefined symbols against the exported kernel symbol table (ksymtab)</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q2', 1)">B) The module reads the functions from the user's hard drive at runtime</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q2', 2)">C) The CPU automatically translates any English word into machine code</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q2', 3)">D) The module runs as an isolated JavaScript script</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l4_q3">
            <div class="quiz-q-text">Which two major foundations were merged to create Apple's XNU kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q3', 0)">A) Mach microkernel and FreeBSD POSIX subsystem</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q3', 1)">B) Linux kernel and MS-DOS</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q3', 2)">C) Solaris and Windows 95</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l4_q3', 3)">D) Minix 1.0 and AmigaOS</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Kernel Architecture Undergraduate B.S. Certificate</h4>
            <p>Conferred for mastery of modular kernel architectures, LKM dynamic relocation, Windows NT Executive/HAL design, and Apple XNU internals.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfskarch4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: EXOKERNELS, LIBRARY OSES & CLOUD UNIKERNELS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Exokernels, Library OSes & Cloud Unikernels</div>
            <div class="level-subtitle">Analyze radical OS design: eliminating kernel abstractions, direct hardware multiplexing, and hyper-lean cloud unikernels.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Exokernel Architecture</h3>
                <p>Traditional operating systems force applications to use generalized abstractions: all files are byte streams, all memory is paged in 4KB chunks, and all network connections use standard TCP. In 1995, Dawson Engler and M. Frans Kaashoek at MIT argued that these hardwired abstractions cripple application performance.</p>
                <p>An exokernel provides no high-level abstractions whatsoever. Instead, it securely multiplexes raw physical hardware resources: physical disk blocks, physical page frames, and network hardware packet buffers. Applications manage hardware directly through unprivileged Library Operating Systems (LibOS).</p>
                <ul>
                    <li><strong>Secure Bindings:</strong> Hardware access capabilities verified once at allocation time, allowing zero-overhead direct access thereafter.</li><li><strong>Visible Revocation:</strong> The exokernel requests physical resources back from the LibOS via abort protocols if resource contention occurs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Exokernel Responsibility: Multiplex Silicon} \quad \bot \quad \text{LibOS: Implement Abstractions}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Library Operating Systems (LibOS)</h3>
                <p>In an exokernel or unikernel architecture, all operating system services—file systems, TCP/IP networking, memory allocators, and thread schedulers—are compiled into ordinary user-space libraries. A database can link a custom database-optimized filesystem directly into its executable.</p>
                <p>Because the LibOS and the application share the same memory address space, calls to read a file or send a network packet are ordinary local C function calls. There are zero system calls, zero privilege ring crossings, and zero TLB flushes.</p>
                <ul>
                    <li><strong>Customizable Semantics:</strong> A high-performance web server can use a zero-copy user-space network stack tailored specifically for HTTP.</li><li><strong>No Context Switches:</strong> Syscalls compile down to direct assembly <code>CALL</code> instructions with sub-nanosecond execution time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{LibOS\_call}} = T_{\text{JMP}} \approx 1 \text{ ns} \ll T_{\text{Syscall}} \approx 40 \text{ ns}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Cloud Unikernels (MirageOS, OSv, IncludeOS)</h3>
                <p>In modern cloud computing, multiple virtual machines run on top of a hypervisor like KVM or AWS Nitro. Running a complete multi-gigabyte general-purpose Linux OS inside every cloud microservice introduces massive bloat: redundant schedulers, unused device drivers, and multi-user security layers.</p>
                <p>A unikernel compiles a single application together with only the precise LibOS services it requires into a single bootable binary image that runs directly on a hypervisor. Unikernels boast tiny image sizes (&lt;5 MB), boot in milliseconds, consume minimal memory, and have virtually no attack surface because there is no shell, no SSH daemon, and no user accounts.</p>
                <ul>
                    <li><strong>Dead Code Elimination:</strong> Compilers strip out every unused OS function, leaving only active machine instructions.</li><li><strong>Single Address Space:</strong> Runs directly at Ring 0 within the virtual machine without paging or user/kernel ring transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_{\text{unikernel}} \approx 3 \text{ MB} \ll S_{\text{Linux}} \approx 1.2 \text{ GB} \quad (99.75\% \text{ Storage Reduction})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Cloud Microservice Boot Time & Memory Density Simulator</div>
            <div class="lab-subtitle">Simulate server density per host server and boot time when deploying Linux VMs vs lightweight Cloud Unikernels.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Server Physical RAM (GB)</span><span class="ctrl-val" id="kernelarchitecture_l5_c1_val">256 GB</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l5_c1" min="64" max="1024" step="64" value="256" oninput="document.getElementById('kernelarchitecture_l5_c1_val').innerText = this.value + ' GB'; updateLab_kernelarchitecture_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Instance Type (1=Unikernel, 2=Standard Linux)</span><span class="ctrl-val" id="kernelarchitecture_l5_c2_val">1 type</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l5_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('kernelarchitecture_l5_c2_val').innerText = this.value + ' type'; updateLab_kernelarchitecture_5();">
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
                <div class="ro-label">Max Microservice Instances</div>
                <div class="ro-val" id="kernelarchitecture_l5_r1">8,192 VMs</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cold Boot Latency</div>
                <div class="ro-val" id="kernelarchitecture_l5_r2">12 ms</div>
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
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l5_q1">
            <div class="quiz-q-text">What fundamental principle distinguishes an Exokernel from traditional operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q1', 0)">A) It provides secure hardware multiplexing while moving all OS abstractions into user-space library OSes</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q1', 1)">B) It requires all programs to be written in assembly language</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q1', 2)">C) It eliminates physical RAM and runs exclusively on magnetic tape</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q1', 3)">D) It only boots on Apple iPhone hardware</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l5_q2">
            <div class="quiz-q-text">Why does a function call in a Library OS execute significantly faster than a standard OS system call?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q2', 0)">A) It executes as an in-process branch instruction without privilege ring crossings or context switches</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q2', 1)">B) It overclocks the CPU during the function call</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q2', 2)">C) It automatically deletes all unused memory on the computer</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q2', 3)">D) It bypasses physical electrical resistance in the copper wires</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l5_q3">
            <div class="quiz-q-text">What makes Cloud Unikernels exceptionally resilient against network attackers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q3', 0)">A) They contain no shell, no utilities, no SSH daemon, and no multi-user environment for attackers to hijack</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q3', 1)">B) They are physically disconnected from the internet</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q3', 2)">C) They constantly change their CPU architecture every millisecond</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l5_q3', 3)">D) They encrypt all CPU transistors with quantum keys</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Kernel Architecture Master's M.S. Certificate</h4>
            <p>Conferred for advanced research mastery of exokernel architectures, Library OS custom semantics, and hyper-lean cloud unikernel deployments.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfskarch5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: FORMALLY VERIFIED MICROKERNELS & CAPABILITY SYSTEMS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Formally Verified Microkernels & Capability Systems</div>
            <div class="level-subtitle">Examine seL4, machine-checked Isabelle/HOL mathematical proofs, capability-based security, and zero-defect systems.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Formal Mathematical Verification in seL4</h3>
                <p>In 2009, researchers at NICTA and UNSW achieved a historic milestone in computer science: the complete formal verification of the seL4 microkernel. Using the Isabelle/HOL interactive theorem prover, they mathematically proved that seL4's C implementation adheres precisely to its formal abstract specification.</p>
                <p>The mathematical proof guarantees that seL4 is free of buffer overflows, null pointer dereferences, use-after-free bugs, unaligned memory accesses, and undefined behavior under all possible execution inputs. It represents the gold standard for safety-critical avionics, medical devices, and defense systems.</p>
                <ul>
                    <li><strong>Refinement Proof:</strong> Machine-checked mathematical proof verifying that binary machine code faithfully preserves abstract security properties.</li><li><strong>Zero Undefined Behavior:</strong> 100% formal elimination of entire classes of memory safety and pointer corruption vulnerabilities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall s \in \mathcal{S}, \quad \text{Exec}_{\text{Code}}(s) \equiv \text{Step}_{\text{Spec}}(s)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Capability-Based Security Systems</h3>
                <p>Traditional Unix operating systems authenticate authority using Ambient Authority: if a program runs under user ID 1000, it can read any file readable by user ID 1000, making it vulnerable to confused deputy attacks. seL4 eliminates ambient authority completely in favor of Object Capabilities.</p>
                <p>A capability is an unforgeable cryptographic-grade token stored in a kernel-protected Capability Table (CNode). An application can only invoke a system service, send an IPC message, or read physical memory if it presents an explicit capability granting those specific rights (Read, Write, Grant).</p>
                <ul>
                    <li><strong>Capability Invocation:</strong> Operations are structured as <code>cap.invoke(method, args)</code>, checked in hardware by the microkernel.</li><li><strong>Untyped Memory & Retyping:</strong> The initial thread receives capabilities to all raw memory, which it securely retypes into endpoints, page tables, or TCBs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Access Granted } \iff \mathcal{C} \in \text{CSpace}(T) \land \text{Rights}(\mathcal{C}) \supseteq \mathcal{R}_{\text{required}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Worst-Case Execution Time (WCET) & Non-Interference</h3>
                <p>In hard real-time systems, an average execution time is useless; engineers must guarantee that an operation will never exceed its Worst-Case Execution Time (WCET). seL4's kernel code paths are strictly bounded, ensuring deterministic interrupt latency under maximum system load.</p>
                <p>seL4 also provides mathematical proofs of Non-Interference and Information Flow Security: a high-security process cannot leak information to a low-security process through shared hardware resources, cache eviction timing, or scheduling covert channels.</p>
                <ul>
                    <li><strong>Bounded Latency:</strong> All kernel system calls execute in $O(1)$ bounded time or contain explicit, safe preemption points.</li><li><strong>Spatial & Temporal Isolation:</strong> Strict mathematical separation preventing unauthorized cross-domain data leakage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{exec}} \le T_{\text{WCET}} \quad \land \quad \text{State}_{\text{Low}}(t) \perp \text{State}_{\text{High}}(0)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">seL4 Capability Retyping & Memory Partitioning Simulator</div>
            <div class="lab-subtitle">Simulate untyped memory allocation and verify authority derivation trees across isolated microkernel security partitions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Untyped Pool Size (MB)</span><span class="ctrl-val" id="kernelarchitecture_l6_c1_val">64 MB</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l6_c1" min="16" max="256" step="16" value="64" oninput="document.getElementById('kernelarchitecture_l6_c1_val').innerText = this.value + ' MB'; updateLab_kernelarchitecture_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Object Type (1=Thread TCB, 2=Page Directory)</span><span class="ctrl-val" id="kernelarchitecture_l6_c2_val">1 type</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l6_c2" min="1" max="2" step="1" value="1" oninput="document.getElementById('kernelarchitecture_l6_c2_val').innerText = this.value + ' type'; updateLab_kernelarchitecture_6();">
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
                <div class="ro-label">Created Kernel Objects</div>
                <div class="ro-val" id="kernelarchitecture_l6_r1">65,536 TCBs</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Authority Rights Bitmask</div>
                <div class="ro-val" id="kernelarchitecture_l6_r2">R/W/Grant (0x07)</div>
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
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l6_q1">
            <div class="quiz-q-text">What groundbreaking milestone did the seL4 microkernel achieve in 2009?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q1', 0)">A) Complete machine-checked formal verification proving implementation adherence to abstract mathematical specifications</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q1', 1)">B) The ability to run Microsoft Windows 95 inside an Apple Watch</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q1', 2)">C) Replacing all silicon transistors with biological neurons</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q1', 3)">D) Achieving an infinite clock frequency on Intel processors</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l6_q2">
            <div class="quiz-q-text">How does capability-based security prevent 'Confused Deputy' attacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q2', 0)">A) A program can only access an object if it holds an explicit, unforgeable capability token referencing that specific object</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q2', 1)">B) By running all processes as root administrators</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q2', 2)">C) By disabling all network connections during disk writes</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q2', 3)">D) By asking the user to type a password for every single CPU clock cycle</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l6_q3">
            <div class="quiz-q-text">Why is formal Worst-Case Execution Time (WCET) analysis vital for aerospace and medical kernels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q3', 0)">A) It guarantees mathematically that critical operations will never miss their hard real-time deadlines under any circumstances</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q3', 1)">B) It makes the software code compile instantly without waiting</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q3', 2)">C) It prevents airplane wings from experiencing physical aerodynamic drag</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l6_q3', 3)">D) It lowers the retail price of consumer electronics</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Kernel Architecture Doctoral / Ph.D. Certificate</h4>
            <p>Conferred for pioneering mastery of formally verified microkernels, Isabelle/HOL refinement proofs, object capabilities, and WCET bounds.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfskarch6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: POST-MOORE, HETEROGENEOUS & AUTONOMOUS KERNELS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Post-Moore, Heterogeneous & Autonomous Kernels</div>
            <div class="level-subtitle">Architect next-generation operating system kernels for heterogeneous compute, CXL pooled memory, and autonomous self-tuning.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Heterogeneous Compute & Co-Kernels</h3>
                <p>As silicon transistor physical scaling slows (Dennard scaling collapse and Moore's Law plateau), computing performance gains stem from domain-specific accelerators: GPUs, Neural Processing Units (NPUs), Tensor Processing Units (TPUs), and programmable FPGAs. Modern kernels can no longer assume a homogeneous CPU architecture.</p>
                <p>Next-generation kernels employ co-kernel and asymmetric multiprocessor architectures. Specialized lightweight real-time microkernels run directly on embedded accelerator cores while communicating with the host OS kernel through low-latency shared-memory message rings and cache-coherent interconnects.</p>
                <ul>
                    <li><strong>Asymmetric Multiprocessing (AMP):</strong> Partitioning different CPU/NPU cores to run specialized operating system personalities.</li><li><strong>Zero-Copy Accelerator Dispatch:</strong> Eliminating PCI Express copy overhead via Unified Virtual Addressing (UVA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Acceleration Speedup } S = \frac{1}{(1 - P) + \frac{P}{N_{\text{NPU}}}} \quad (\text{Amdahl's Heterogeneous Law})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>CXL & Disaggregated Pooled Memory</h3>
                <p>Compute Express Link (CXL) over PCIe 5.0/6.0 establishes high-bandwidth, low-latency cache-coherent interconnects between processors, memory expanders, and smart accelerators. Operating systems are evolving to manage CXL.mem, transforming fixed motherboard RAM into elastic, rack-scale pooled memory.</p>
                <p>The kernel memory subsystem must navigate tiered memory hierarchies: ultra-fast High Bandwidth Memory (HBM3), standard local DDR5 DRAM, and remote CXL pooled memory. Sophisticated page-migration algorithms continuously monitor page access frequencies, demoting cold pages to CXL memory and promoting hot pages to HBM.</p>
                <ul>
                    <li><strong>Tiered Virtual Memory:</strong> Kernel automatically balancing latency-sensitive workloads between HBM (sub-100ns) and CXL (&gt;250ns).</li><li><strong>Disaggregated Data Centers:</strong> Servers sharing a multi-terabyte pool of memory across optical fabric switches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\bar{T}_{\text{access}} = h_{\text{HBM}} T_{\text{HBM}} + h_{\text{DRAM}} T_{\text{DRAM}} + (1 - h_{\text{HBM}} - h_{\text{DRAM}}) T_{\text{CXL}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Autonomous Self-Healing Kernels & Fellow Honors</h3>
                <p>Future operating systems running exascale supercomputers and spaceborne autonomous probes must operate without human sysadmins. Autonomous kernels integrate in-kernel machine learning models and eBPF tracing engines that monitor millions of telemetry signals per second.</p>
                <p>When an autonomous kernel detects subtle latency degradation, memory fragmentation, or an impending silicon hardware failure, it autonomously redistributes threads, isolates failing memory channels, recompiles hot system call pathways via JIT microcode, and restores system equilibrium.</p>
                <ul>
                    <li><strong>In-Kernel eBPF Telemetry:</strong> Microsecond-resolution observability with kernel-level feedback control loops.</li><li><strong>Autonomous Remediation:</strong> Dynamic hot-patching of kernel logic and lockless data structure adaptation without downtime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{t \to \infty} \mathcal{A}_{\text{system}}(t) = 1.000000 \quad (\text{Six-Nines Autonomous Availability})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Heterogeneous Compute & CXL Memory Latency Optimizer</div>
            <div class="lab-subtitle">Simulate workload execution throughput and tiered memory allocation across on-chip HBM, local DDR5, and CXL pooled memory.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CXL Memory Tier Ratio (%)</span><span class="ctrl-val" id="kernelarchitecture_l7_c1_val">40 %</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l7_c1" min="10" max="90" step="10" value="40" oninput="document.getElementById('kernelarchitecture_l7_c1_val').innerText = this.value + ' %'; updateLab_kernelarchitecture_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hot Page Promotion Rate (kpps)</span><span class="ctrl-val" id="kernelarchitecture_l7_c2_val">80 kpps</span></div>
                    <input type="range" class="ctrl-slider" id="kernelarchitecture_l7_c2" min="10" max="200" step="10" value="80" oninput="document.getElementById('kernelarchitecture_l7_c2_val').innerText = this.value + ' kpps'; updateLab_kernelarchitecture_7();">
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
                <div class="ro-val" id="kernelarchitecture_l7_r1">142 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Memory Pool Capacity Gain</div>
                <div class="ro-val" id="kernelarchitecture_l7_r2">3.8x</div>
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
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l7_q1">
            <div class="quiz-q-text">What major hardware breakthrough does Compute Express Link (CXL) provide to operating system kernels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q1', 0)">A) Cache-coherent, byte-addressable access to pooled and expanded memory across PCIe interconnects</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q1', 1)">B) A method to run x86 instructions on mechanical clocks</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q1', 2)">C) Elimination of all electrical ground connections</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q1', 3)">D) Replacing software kernels with analog vacuum tubes</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l7_q2">
            <div class="quiz-q-text">How do autonomous operating systems leverage eBPF inside the kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q2', 0)">A) To execute safe, sandboxed telemetry and dynamic self-healing control loops directly inside kernel space without recompiling</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q2', 1)">B) To play high-resolution video games while booting</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q2', 2)">C) To erase all files whenever a network packet arrives</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q2', 3)">D) To format the hard drive on every reboot</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-kernelarchitecture_l7_q3">
            <div class="quiz-q-text">In heterogeneous computing, what is the role of an Asymmetric Multiprocessing (AMP) co-kernel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q3', 0)">A) To run specialized, ultra-lean real-time OS runtimes directly on accelerator cores while coordinating with the host OS</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q3', 1)">B) To translate English speech into Spanish text</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q3', 2)">C) To disable all CPU cores except one</button>                <button class="quiz-option" onclick="checkQuiz('kernelarchitecture_l7_q3', 3)">D) To physically cool the silicon die with liquid nitrogen</button>
            </div>
            <div class="quiz-explanation" id="exp-kernelarchitecture_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Kernel Architecture Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for visionary contributions to post-Moore heterogeneous kernel architectures, CXL memory tiers, and autonomous systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfskarch7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Operating System Kernel & Microarchitecture Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-KARCH-L1-00000000-VERIFIED</div>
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
    "kernelarchitecture_l1_q1": {
        "correct": 0,
        "exp": "The kernel is the core software component that directly controls physical CPU, memory, storage, and peripheral hardware while enforcing isolation."
    },
    "kernelarchitecture_l1_q2": {
        "correct": 0,
        "exp": "Privilege separation prevents untrusted user-space applications from accessing critical memory or executing privileged instructions that could crash the machine."
    },
    "kernelarchitecture_l1_q3": {
        "correct": 0,
        "exp": "PID 1 (init or systemd) is the initial user-space process spawned directly by the kernel, responsible for launching all subsequent daemons and services."
    },
    "kernelarchitecture_l2_q1": {
        "correct": 0,
        "exp": "Because monolithic kernel drivers share the unsegmented supervisor address space (Ring 0), an unhandled exception triggers a kernel panic."
    },
    "kernelarchitecture_l2_q2": {
        "correct": 0,
        "exp": "Microkernels move drivers, filesystems, and network stacks into user space as distinct servers to ensure fault isolation."
    },
    "kernelarchitecture_l2_q3": {
        "correct": 0,
        "exp": "Liedtke's L4 passed messages directly in processor registers and utilized synchronous IPC, slashing message passing overhead by over an order of magnitude."
    },
    "kernelarchitecture_l3_q1": {
        "correct": 0,
        "exp": "The CPU checks the CPL in the code segment register; privileged instructions executed in CPL=3 immediately trigger a General Protection Fault (#GP)."
    },
    "kernelarchitecture_l3_q2": {
        "correct": 0,
        "exp": "EL2 is explicitly architected for hypervisors to virtualize guest operating systems running at EL1."
    },
    "kernelarchitecture_l3_q3": {
        "correct": 0,
        "exp": "SYSCALL avoids descriptor table lookups, segment checks, and stack pushes by jumping directly to the target address stored in the IA32_LSTAR MSR."
    },
    "kernelarchitecture_l4_q1": {
        "correct": 0,
        "exp": "The HAL (hal.dll) abstracts platform-specific hardware differences, enabling the same Windows NT kernel binary to run across varying motherboards."
    },
    "kernelarchitecture_l4_q2": {
        "correct": 0,
        "exp": "The kernel module loader parses the ELF symbol table and binds module function calls to addresses published via EXPORT_SYMBOL."
    },
    "kernelarchitecture_l4_q3": {
        "correct": 0,
        "exp": "Apple engineered XNU by unifying Mach's microkernel primitives (ports, tasks, VM) with FreeBSD's POSIX, VFS, and networking stack."
    },
    "kernelarchitecture_l5_q1": {
        "correct": 0,
        "exp": "Exokernels separate hardware protection from management abstractions, delegating abstractions entirely to unprivileged library OSes."
    },
    "kernelarchitecture_l5_q2": {
        "correct": 0,
        "exp": "Because the LibOS is linked directly into the application binary, system operations execute as ordinary subroutine calls without entering kernel mode."
    },
    "kernelarchitecture_l5_q3": {
        "correct": 0,
        "exp": "Unikernels contain only the application and minimal OS dependencies; with no shell, no /bin/sh, and no file tools, traditional exploit payloads fail."
    },
    "kernelarchitecture_l6_q1": {
        "correct": 0,
        "exp": "seL4 was the world's first general-purpose OS microkernel with a complete machine-checked formal proof of functional correctness in Isabelle/HOL."
    },
    "kernelarchitecture_l6_q2": {
        "correct": 0,
        "exp": "Capabilities eliminate ambient authority; processes must explicitly designate the specific capability token granting access to a targeted resource."
    },
    "kernelarchitecture_l6_q3": {
        "correct": 0,
        "exp": "Hard real-time systems require mathematical certainty that task execution times will never exceed strict deadline bounds, preventing catastrophic system failures."
    },
    "kernelarchitecture_l7_q1": {
        "correct": 0,
        "exp": "CXL.mem provides cache-coherent byte-addressable access to external pooled memory, enabling servers to expand and share physical RAM dynamically."
    },
    "kernelarchitecture_l7_q2": {
        "correct": 0,
        "exp": "eBPF enables sandboxed, verified code to run inside the kernel to observe performance metrics and enact dynamic scheduling adjustments safely."
    },
    "kernelarchitecture_l7_q3": {
        "correct": 0,
        "exp": "AMP allows specialized co-kernels to execute directly on accelerators (NPUs, DSPs) with deterministic latency while coordinating with the host OS."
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
        "title": "Kernel Architecture Level 1 Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for demonstrated fundamental understanding of operating system kernel roles, hardware multiplexing, and user-kernel isolation."
    },
    "2": {
        "title": "Kernel Architecture Level 2 Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for demonstrated mastery of monolithic vs microkernel paradigms, fault domain boundaries, and IPC message-passing mechanics."
    },
    "3": {
        "title": "Kernel Architecture Level 3 Certificate",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for mastery of CPU hardware privilege rings, x86 CPL checks, ARM Exception Levels, and fast hardware syscall transitions."
    },
    "4": {
        "title": "Kernel Architecture Undergraduate B.S. Certificate",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for mastery of modular kernel architectures, LKM dynamic relocation, Windows NT Executive/HAL design, and Apple XNU internals."
    },
    "5": {
        "title": "Kernel Architecture Master's M.S. Certificate",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced research mastery of exokernel architectures, Library OS custom semantics, and hyper-lean cloud unikernel deployments."
    },
    "6": {
        "title": "Kernel Architecture Doctoral / Ph.D. Certificate",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for pioneering mastery of formally verified microkernels, Isabelle/HOL refinement proofs, object capabilities, and WCET bounds."
    },
    "7": {
        "title": "Kernel Architecture Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for visionary contributions to post-Moore heterogeneous kernel architectures, CXL memory tiers, and autonomous systems."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfskarch' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-KARCH-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_kernelarchitecture_1() {

                    var rate = parseFloat(document.getElementById('kernelarchitecture_l1_c1').value);
                    var cost = parseFloat(document.getElementById('kernelarchitecture_l1_c2').value);
                    var cpuGhz = 3.0;
                    var totalCyclesPerSec = cpuGhz * 1e9;
                    var consumedCycles = rate * 1e3 * cost;
                    var pct = ((consumedCycles / totalCyclesPerSec) * 100).toFixed(2);
                    var latNs = (cost / cpuGhz).toFixed(1);
                    document.getElementById('kernelarchitecture_l1_r1').innerText = pct + ' %';
                    document.getElementById('kernelarchitecture_l1_r2').innerText = latNs + ' ns';
                
}
function updateLab_kernelarchitecture_2() {

                    var sz = parseFloat(document.getElementById('kernelarchitecture_l2_c1').value);
                    var switchCost = parseFloat(document.getElementById('kernelarchitecture_l2_c2').value);
                    var cpuGhz = 3.2;
                    var copyCost = (sz / 8) * 1.5;
                    var microCycles = (2 * switchCost) + copyCost + 50;
                    var monoCycles = 10;
                    var microNs = (microCycles / cpuGhz).toFixed(1);
                    var monoNs = (monoCycles / cpuGhz).toFixed(1);
                    document.getElementById('kernelarchitecture_l2_r1').innerText = microNs + ' ns';
                    document.getElementById('kernelarchitecture_l2_r2').innerText = monoNs + ' ns';
                
}
function updateLab_kernelarchitecture_3() {

                    var f = parseFloat(document.getElementById('kernelarchitecture_l3_c1').value);
                    var mode = parseInt(document.getElementById('kernelarchitecture_l3_c2').value, 10);
                    var cycles = mode === 1 ? 35 : 280;
                    var ns = (cycles / f).toFixed(1);
                    document.getElementById('kernelarchitecture_l3_r1').innerText = ns + ' ns';
                    document.getElementById('kernelarchitecture_l3_r2').innerText = cycles + ' cycles (' + (mode === 1 ? 'SYSCALL' : 'INT 0x80') + ')';
                
}
function updateLab_kernelarchitecture_4() {

                    var kb = parseFloat(document.getElementById('kernelarchitecture_l4_c1').value);
                    var relocs = parseFloat(document.getElementById('kernelarchitecture_l4_c2').value);
                    var pages = Math.ceil(kb / 4);
                    var us = (relocs * 0.15).toFixed(1);
                    document.getElementById('kernelarchitecture_l4_r1').innerText = pages + ' Pages (' + kb + ' KB)';
                    document.getElementById('kernelarchitecture_l4_r2').innerText = us + ' μs';
                
}
function updateLab_kernelarchitecture_5() {

                    var ramGb = parseFloat(document.getElementById('kernelarchitecture_l5_c1').value);
                    var type = parseInt(document.getElementById('kernelarchitecture_l5_c2').value, 10);
                    var ramMb = ramGb * 1024;
                    var instMb = type === 1 ? 32 : 1024;
                    var maxInst = Math.floor(ramMb / instMb);
                    var bootMs = type === 1 ? 12 : 2800;
                    document.getElementById('kernelarchitecture_l5_r1').innerText = maxInst.toLocaleString() + ' Instances';
                    document.getElementById('kernelarchitecture_l5_r2').innerText = bootMs + ' ms (' + (type === 1 ? 'Unikernel' : 'Linux VM') + ')';
                
}
function updateLab_kernelarchitecture_6() {

                    var poolMb = parseFloat(document.getElementById('kernelarchitecture_l6_c1').value);
                    var type = parseInt(document.getElementById('kernelarchitecture_l6_c2').value, 10);
                    var objSize = type === 1 ? 1024 : 4096;
                    var totalBytes = poolMb * 1024 * 1024;
                    var count = Math.floor(totalBytes / objSize);
                    var rights = type === 1 ? 'TCB (Read/Write/Exec Rights)' : 'CNode (Grant/Mutate Rights)';
                    document.getElementById('kernelarchitecture_l6_r1').innerText = count.toLocaleString() + ' Objects';
                    document.getElementById('kernelarchitecture_l6_r2').innerText = rights;
                
}
function updateLab_kernelarchitecture_7() {

                    var cxlPct = parseFloat(document.getElementById('kernelarchitecture_l7_c1').value);
                    var kpps = parseFloat(document.getElementById('kernelarchitecture_l7_c2').value);
                    var hbmRatio = (100 - cxlPct) * 0.4 / 100;
                    var ddrRatio = (100 - cxlPct) * 0.6 / 100;
                    var cxlRatio = cxlPct / 100;
                    var avgLat = (hbmRatio * 50 + ddrRatio * 90 + cxlRatio * 240) - (kpps * 0.15);
                    if (avgLat < 60) avgLat = 60;
                    var capGain = (1 + (cxlPct / 100) * 4.5).toFixed(1);
                    document.getElementById('kernelarchitecture_l7_r1').innerText = avgLat.toFixed(1) + ' ns';
                    document.getElementById('kernelarchitecture_l7_r2').innerText = capGain + 'x Expansion';
                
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
    updateLab_kernelarchitecture_1();
    updateLab_kernelarchitecture_2();
    updateLab_kernelarchitecture_3();
    updateLab_kernelarchitecture_4();
    updateLab_kernelarchitecture_5();
    updateLab_kernelarchitecture_6();
    updateLab_kernelarchitecture_7();
    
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
