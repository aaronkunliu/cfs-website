<?php
// CFS Power and Performance Management
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Power and Performance Management | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Power and Performance Management: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The definitive masterclass in operating system power efficiency and performance optimization: ACPI power states, CPU sleep C-states, P-states and dynamic voltage/frequency scaling (DVFS), schedutil CPUFreq governor, Energy-Aware Scheduling (EAS), big.LITTLE / DynamIQ heterogeneous cores, Intel RAPL power capping, thermal throttling, Linux perf and flame graphs, eBPF in-kernel telemetry, zero-copy I/O, and autonomous AI power governors.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/powerperformancemanagement.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Power and Performance Management | CFS Masterclasses">
    <meta property="og:description" content="The definitive masterclass in operating system power efficiency and performance optimization: ACPI power states, CPU sleep C-states, P-states and dynamic voltage/frequency scaling (DVFS), schedutil CPUFreq governor, Energy-Aware Scheduling (EAS), big.LITTLE / DynamIQ heterogeneous cores, Intel RAPL power capping, thermal throttling, Linux perf and flame graphs, eBPF in-kernel telemetry, zero-copy I/O, and autonomous AI power governors.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/powerperformancemanagement.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/powerperformancemanagement.php" style="color: #76b900; font-weight: 700;">Power and Performance Management <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From ACPI & C-States to DVFS, schedutil, Energy-Aware Scheduling, eBPF Profiling & RAPL
    </div>
    <h1>Power and Performance Management</h1>
    <p>The definitive masterclass in operating system power efficiency and performance optimization: ACPI power states, CPU sleep C-states, P-states and dynamic voltage/frequency scaling (DVFS), schedutil CPUFreq governor, Energy-Aware Scheduling (EAS), big.LITTLE / DynamIQ heterogeneous cores, Intel RAPL power capping, thermal throttling, Linux perf and flame graphs, eBPF in-kernel telemetry, zero-copy I/O, and autonomous AI power governors.</p>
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

<!-- LEVEL 1: INTRODUCTION TO OS ENERGY & PERFORMANCE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Introduction to OS Energy & Performance</div>
            <div class="level-subtitle">Learn why computers use power, why battery life matters, and how the OS balances performance against energy consumption.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Why Energy Efficiency Matters</h3>
                <p>Every operation executed by an operating system requires physical energy. In battery-powered mobile devices and laptops, energy efficiency directly determines battery life and device temperature. In hyperscale datacenters, electricity and cooling constitute up to 50% of total operational costs.</p>
                <p>Silicon processors consume two types of power: Dynamic Power (consumed when transistor gates toggle states to perform calculations) and Static/Leakage Power (current leaking across silicon junctions even when idle). The operating system is the master conductor deciding when and how intensely silicon circuits consume power.</p>
                <ul>
                    <li><strong>Dynamic Power:</strong> $P_{\text{dynamic}} = \alpha \cdot C \cdot V^2 \cdot f$, proportional to frequency and the square of voltage.</li><li><strong>Static Leakage Power:</strong> Subthreshold current leaking constantly; mitigated only by cutting power rails in deep sleep states.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{total}} = P_{\text{dynamic}} + P_{\text{static}} = \alpha C V^2 f + I_{\text{leak}} V$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Performance vs Battery Trade-Off</h3>
                <p>Increasing CPU clock frequency completes computational tasks faster, delivering a responsive user experience. However, because higher frequencies require higher operating voltages, dynamic power scales quadratically with voltage ($V^2$), causing power consumption to skyrocket.</p>
                <p>This creates the fundamental OS trade-off: is it better to run slowly at low voltage, or run at peak speed to finish quickly? The dominant modern strategy is 'Race-to-Sleep' (or Race-to-Halt): execute user tasks at high frequency so the CPU can immediately transition into ultra-low-power idle sleep states where leakage is near zero.</p>
                <ul>
                    <li><strong>Race-to-Sleep:</strong> Minimizes total energy by maximizing the duration spent in deep zero-power idle states.</li><li><strong>Energy Metric (Joules):</strong> $E = \int P(t) \, dt$. Saving energy requires minimizing the area under the power-time curve.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E = P \times T = (\alpha C V^2 f) \times \left( \frac{N_{\text{instructions}}}{\text{IPC} \times f} \right) \propto V^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Measuring System Resource Consumption</h3>
                <p>To optimize performance, users and administrators must first observe resource consumption. Operating systems expose real-time metrics through system monitors (Task Manager in Windows, Activity Monitor in macOS, <code>top</code> and <code>htop</code> in Linux).</p>
                <p>These tools sample CPU utilization, memory pressure, disk I/O rates, and energy impact scores. Behind these dashboards, the OS kernel measures time slices spent by each process in user mode (<code>utime</code>) and kernel mode (<code>stime</code>), allowing users to identify rogue background tasks draining battery power.</p>
                <ul>
                    <li><strong>CPU Utilization:</strong> Percentage of clock cycles spent executing instructions vs executing the idle loop.</li><li><strong>Context Switch Tracking:</strong> Monitoring voluntary vs involuntary thread switches to diagnose scheduling overhead.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CPU Utilization} = \frac{T_{\text{user}} + T_{\text{system}}}{T_{\text{total\_elapsed}}} \times 100\%$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">'Race-to-Sleep' vs 'Slow-and-Steady' Energy Calculator</div>
            <div class="lab-subtitle">Calculate total energy consumed in Joules comparing running tasks at high frequency with rapid sleep vs low frequency throttled execution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Execution Strategy (1=Low-Frequency Throttled, 2=Peak-Frequency Race-to-Sleep)</span><span class="ctrl-val" id="powerperformancemanagement_l1_c1_val">2 strategy</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l1_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('powerperformancemanagement_l1_c1_val').innerText = this.value + ' strategy'; updateLab_powerperformancemanagement_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Compute Task Size</span><span class="ctrl-val" id="powerperformancemanagement_l1_c2_val">50 M-ops</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l1_c2" min="10" max="100" step="10" value="50" oninput="document.getElementById('powerperformancemanagement_l1_c2_val').innerText = this.value + ' M-ops'; updateLab_powerperformancemanagement_1();">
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
                <div class="ro-label">Total Energy Consumed</div>
                <div class="ro-val" id="powerperformancemanagement_l1_r1">12.5 Joules (Race-to-Sleep Optimized)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Task Execution Duration</div>
                <div class="ro-val" id="powerperformancemanagement_l1_r2">0.50 Seconds (Instant Response)</div>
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
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l1_q1">
            <div class="quiz-q-text">What is the primary concept behind the 'Race-to-Sleep' (or Race-to-Halt) energy management strategy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q1', 0)">A) Executing a workload at maximum CPU frequency to complete it as fast as possible, allowing the CPU to drop into ultra-low-power idle sleep states</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q1', 1)">B) Shutting down the computer whenever a video game starts</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q1', 2)">C) Decreasing the monitor brightness until the computer falls asleep</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q1', 3)">D) Running all applications on floppy disks</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l1_q2">
            <div class="quiz-q-text">Why does increasing CPU operating voltage cause a dramatic surge in dynamic power consumption?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q2', 0)">A) Dynamic power scales quadratically with voltage ($P \propto V^2$)</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q2', 1)">B) Higher voltage makes electrons physically heavier</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q2', 2)">C) The CPU fan requires nuclear energy to spin faster</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q2', 3)">D) Voltage increases cause the hard drive to spin backwards</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l1_q3">
            <div class="quiz-q-text">What action does an operating system take when a CPU exceeds its maximum safe operating temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q3', 0)">A) It throttles down the CPU clock frequency and voltage (thermal throttling) to reduce heat dissipation and protect the silicon</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q3', 1)">B) It deletes random user documents to lighten the load</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q3', 2)">C) It increases the screen resolution</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l1_q3', 3)">D) It converts the CPU into an analog radio</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Energy & Performance Fundamentals Certificate</h4>
            <p>Conferred for foundational understanding of CMOS dynamic vs static power dissipation, Race-to-Sleep trade-offs, and operating system resource telemetry.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpm1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: ACPI, SLEEP STATES & THERMAL ZONES -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">ACPI, Sleep States & Thermal Zones</div>
            <div class="level-subtitle">Explore Advanced Configuration and Power Interface (ACPI), global system states (G-states), sleep C-states, and thermal throttling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The ACPI Power Taxonomy</h3>
                <p>The Advanced Configuration and Power Interface (ACPI) is the open industry standard establishing OS-directed power management (OSPM). Prior to ACPI, BIOS controlled power blindly. ACPI hands control to the operating system kernel.</p>
                <p>ACPI categorizes system states into Global States: G0 (Working), G1 (Sleeping), G2 (Soft Off), and G3 (Mechanical Off). Within G1 Sleeping, it defines Sleep States: S0 (Active), S3 (Suspend-to-RAM: CPU powered off, RAM maintained with self-refresh), S4 (Hibernate/Suspend-to-Disk: RAM saved to non-volatile swap, zero power draw), and S5 (Soft Off).</p>
                <ul>
                    <li><strong>S3 Suspend-to-RAM:</strong> Near-instant resume (&lt;1s); consumes minor milliwatts to preserve DRAM contents.</li><li><strong>S4 Suspend-to-Disk:</strong> Zero power consumption; resume takes seconds to stream disk image back to RAM.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ACPI Hierarchy: } \text{G0 (Active)} \longrightarrow \text{S3 (RAM Sleep)} \longrightarrow \text{S4 (Disk Hibernate)} \longrightarrow \text{G3 (Off)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>CPU C-States: The Idle Sleep Hierarchy</h3>
                <p>When an individual CPU core has no threads to execute, it enters the OS idle loop. Rather than spinning in a busy loop consuming power, the kernel executes power-saving instructions (like <code>HLT</code> or <code>MWAIT</code>) to transition the core into low-power C-States.</p>
                <p>C-states are hierarchical: C0 is the operational state. C1 halts the instruction pipeline but keeps clocks running. C2 stops internal clocks. C3/C6 flushes L1/L2 caches to L3 or RAM, drops core voltage to zero, and powers off the execution core completely. Deeper C-states save more power but have higher exit latencies (tens of microseconds) to restore power rails and reload state.</p>
                <ul>
                    <li><strong>C0 State:</strong> Actively executing instructions.</li><li><strong>C6 Deep Power Down:</strong> Execution core completely unpowered; state saved to static SRAM sleep arrays.</li><li><strong>Exit Latency Penalty:</strong> $T_{\text{exit}}(C_6) \approx 50\text{--}100\,\mu\text{s} \gg T_{\text{exit}}(C_1) \approx 1\,\mu\text{s}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Break-Even Time: } t_{\text{idle}} > T_{\text{break-even}} \iff \Delta E_{\text{saved}} > E_{\text{transition\_cost}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>ACPI Thermal Zones & Thermal Governors</h3>
                <p>Operating systems must protect hardware from thermal runaway. ACPI divides the physical machine into Thermal Zones, each with temperature sensors and defined Thermal Trip Points: Active (<code>_AC0</code>, <code>_AC1</code>), Passive (<code>_PSV</code>), and Critical (<code>_CRT</code>).</p>
                <p>When temperature breaches an Active trip point, the OS turns on or speeds up cooling fans (Active Cooling: no performance impact). If temperature continues rising past the Passive trip point, the OS invokes Passive Cooling: aggressively stepping down CPU clock frequency. If the Critical trip point is reached, the kernel triggers an emergency power-off to save the motherboard.</p>
                <ul>
                    <li><strong>Active Cooling:</strong> Modulating fan RPM via PWM without impacting computation throughput.</li><li><strong>Passive Cooling:</strong> Throttling CPU clock frequency and voltage when fans cannot dissipate heat.</li><li><strong>Critical Trip Point (_CRT):</strong> Immediate emergency hardware shutdown protecting silicon from melting.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{die}} \ge T_{\text{\_CRT}} \implies \text{EmergencyImmediatePowerOff}()$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">CPU C-State Idle Power & Wake-Up Latency Lab</div>
            <div class="lab-subtitle">Simulate CPU core power consumption and interrupt wake-up latencies across C0 active idle, C1 halt, and C6 deep power-down states.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Idle C-State (1=C0 Spin, 2=C1 Halt, 3=C6 Deep Power Down)</span><span class="ctrl-val" id="powerperformancemanagement_l2_c1_val">3 state</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l2_c1" min="1" max="3" step="1" value="3" oninput="document.getElementById('powerperformancemanagement_l2_c1_val').innerText = this.value + ' state'; updateLab_powerperformancemanagement_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Interrupt Arrival Frequency</span><span class="ctrl-val" id="powerperformancemanagement_l2_c2_val">1000 Hz</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l2_c2" min="100" max="10000" step="500" value="1000" oninput="document.getElementById('powerperformancemanagement_l2_c2_val').innerText = this.value + ' Hz'; updateLab_powerperformancemanagement_2();">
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
                <div class="ro-label">Average Idle Power Consumption</div>
                <div class="ro-val" id="powerperformancemanagement_l2_r1">0.18 Watts (Deep Sleep)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Interrupt Wake-Up Latency</div>
                <div class="ro-val" id="powerperformancemanagement_l2_r2">65.0 µs (C6 Rail Restoration)</div>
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
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l2_q1">
            <div class="quiz-q-text">In ACPI power management, what is the fundamental difference between S3 (Suspend-to-RAM) and S4 (Hibernate/Suspend-to-Disk)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q1', 0)">A) S3 maintains continuous refresh power to RAM while sleeping, whereas S4 writes RAM contents to disk and completely cuts system power</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q1', 1)">B) S3 is only used on smartphones, S4 on supercomputers</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q1', 2)">C) S4 requires rebooting from a CD-ROM</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q1', 3)">D) S3 deletes all open browser tabs</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l2_q2">
            <div class="quiz-q-text">Why does the operating system not keep an idle CPU core permanently in the deepest C-state (e.g., C6)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q2', 0)">A) Deeper C-states have high exit wake-up latencies; entering C6 when interrupts arrive frequently wastes energy and degrades responsiveness</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q2', 1)">B) C6 causes the CPU to lose its serial number</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q2', 2)">C) C6 permanently damages the computer monitor</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q2', 3)">D) CPUs can only enter C6 once in their lifetime</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l2_q3">
            <div class="quiz-q-text">In ACPI thermal management, what distinguishes Active Cooling from Passive Cooling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q3', 0)">A) Active cooling expels heat by increasing fan speed without lowering CPU speed; passive cooling reduces CPU clock frequency to produce less heat</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q3', 1)">B) Active cooling pours cold water on the motherboard</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q3', 2)">C) Passive cooling increases CPU voltage to burn off excess heat</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l2_q3', 3)">D) Active cooling requires turning off the computer</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Junior Power Management & Thermal Controls Certificate</h4>
            <p>Conferred for technical competence in ACPI G/S/C power states, CPU idle C-state break-even mathematics, and active/passive thermal zone governors.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpm2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: DVFS, P-STATES & CPUFREQ GOVERNORS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">DVFS, P-States & CPUFreq Governors</div>
            <div class="level-subtitle">Discover Dynamic Voltage and Frequency Scaling (DVFS), CPU P-states, and traditional Linux CPUFreq governors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Dynamic Voltage and Frequency Scaling (DVFS)</h3>
                <p>Dynamic Voltage and Frequency Scaling (DVFS) is the primary technique for controlling active silicon power consumption while executing code. Because transistor switching speed depends on operating voltage, lowering clock frequency allows the voltage regulator module (VRM) to drop the core voltage.</p>
                <p>In ACPI, active performance states are designated as P-States: P0 is maximum performance (highest frequency and voltage), stepping down through P1, P2, to Pn (lowest supported operating frequency). Because dynamic power varies with $V^2 \cdot f$, dropping frequency by 30% and voltage by 20% slashes dynamic power by over 55%.</p>
                <ul>
                    <li><strong>P0 State:</strong> Peak frequency (including Intel Turbo Boost / AMD Precision Boost).</li><li><strong>Voltage-Frequency Curves:</strong> Hardware tables defining the minimum stable operating voltage for each frequency step.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{dynamic}} \propto f \cdot V(f)^2 \implies \text{Reducing } f \text{ yields superlinear energy reduction}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Linux CPUFreq Subsystem Architecture</h3>
                <p>The Linux kernel manages DVFS through the modular CPUFreq framework. CPUFreq separates hardware-specific hardware interactions from high-level scheduling policy decisions.</p>
                <p>The framework has two layers: CPUFreq Drivers (which interact directly with CPU hardware registers or ACPI methods, such as <code>intel_pstate</code>, <code>amd_pstate</code>, or <code>acpi-cpufreq</code>) and CPUFreq Governors (which analyze system load and command frequency transitions). This separation allows governor algorithms to remain portable across x86, ARM, and RISC-V.</p>
                <ul>
                    <li><strong>CPUFreq Driver:</strong> Translates requested frequencies into Model-Specific Register (MSR) writes.</li><li><strong>CPUFreq Governor:</strong> Decides which frequency target should be selected based on system workload.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TargetFrequency} = \text{GovernorPolicy}(\text{WorkloadLoad}) \xrightarrow{\text{CPUFreq Driver}} \text{MSR}(0\text{x}199)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Traditional CPUFreq Governors</h3>
                <p>Traditional Linux distributions provided five standard CPUFreq governors. <code>performance</code> locks the CPU at maximum P0 frequency for raw throughput. <code>powersave</code> locks the CPU at the lowest possible frequency to maximize battery life at the cost of performance.</p>
                <p><code>userspace</code> allows user applications to set arbitrary frequencies. <code>ondemand</code> samples CPU load periodically (e.g., every 10ms); if load exceeds a threshold (e.g. 80%), it immediately spikes frequency to maximum, stepping down slowly when idle. <code>conservative</code> steps frequency up and down incrementally to smooth out voltage spikes.</p>
                <ul>
                    <li><strong>Ondemand Governor:</strong> Fast jump to peak frequency upon detecting load; polling lag causes latency jitter.</li><li><strong>Performance Governor:</strong> Used in enterprise databases and high-frequency trading where zero latency variance is required.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ondemand Rule: } \text{Load} > \theta_{\text{up}} \implies f = f_{\text{max}}, \quad \text{Load} < \theta_{\text{down}} \implies f = f \times (1 - \delta)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">DVFS Dynamic Power & Governor Efficiency Simulator</div>
            <div class="lab-subtitle">Simulate CPU frequency modulation, dynamic power dissipation, and workload latency under varying CPUFreq governor policies.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Workload Compute Profile (1=Bursty Spiky Tasks, 2=Sustained Heavy Compute)</span><span class="ctrl-val" id="powerperformancemanagement_l3_c1_val">1 load</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l3_c1" min="1" max="2" step="1" value="1" oninput="document.getElementById('powerperformancemanagement_l3_c1_val').innerText = this.value + ' load'; updateLab_powerperformancemanagement_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active CPUFreq Governor (1=Performance, 2=Powersave, 3=Ondemand Dynamic)</span><span class="ctrl-val" id="powerperformancemanagement_l3_c2_val">3 governor</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l3_c2" min="1" max="3" step="1" value="3" oninput="document.getElementById('powerperformancemanagement_l3_c2_val').innerText = this.value + ' governor'; updateLab_powerperformancemanagement_3();">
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
                <div class="ro-label">Average Dynamic Power</div>
                <div class="ro-val" id="powerperformancemanagement_l3_r1">28.4 Watts (Dynamic DVFS Modulated)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Workload Execution Latency</div>
                <div class="ro-val" id="powerperformancemanagement_l3_r2">4.2% Latency Delay (Polling Jitter)</div>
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
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l3_q1">
            <div class="quiz-q-text">Why does reducing CPU operating voltage provide significantly greater power savings than reducing clock frequency alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q1', 0)">A) Because dynamic power consumption is proportional to the square of the voltage ($V^2$), yielding superlinear power reductions</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q1', 1)">B) Because voltage reduction turns off the monitor</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q1', 2)">C) Because frequency changes do not affect electricity</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q1', 3)">D) Because voltage reduction converts electricity into heat</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l3_q2">
            <div class="quiz-q-text">What is the primary operational drawback of the classic 'Ondemand' CPUFreq governor during bursty workloads?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q2', 0)">A) It samples CPU utilization at periodic intervals (polling), causing latency jitter before ramping up clock frequency for sudden computational bursts</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q2', 1)">B) It crashes the operating system whenever RAM usage exceeds 50%</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q2', 2)">C) It only functions when connected to AC wall power</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q2', 3)">D) It forces all CPU cores to run at 100 MHz</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l3_q3">
            <div class="quiz-q-text">Which Linux CPUFreq governor always forces the processor to operate continuously at its highest supported clock frequency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q3', 0)">A) The <code>performance</code> governor</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q3', 1)">B) The <code>powersave</code> governor</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q3', 2)">C) The <code>conservative</code> governor</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l3_q3', 3)">D) The <code>schedutil</code> governor</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Certified DVFS & CPUFreq Systems Specialist</h4>
            <p>Conferred for technical mastery of Dynamic Voltage and Frequency Scaling (DVFS), ACPI P-states, and Linux CPUFreq governor architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpm3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ENERGY-AWARE SCHEDULING & HETEROGENEOUS CORES -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Energy-Aware Scheduling & Heterogeneous Cores</div>
            <div class="level-subtitle">Master ARM big.LITTLE / DynamIQ, Intel Alder/Raptor Lake P/E cores, schedutil, and Energy-Aware Scheduling (EAS).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Heterogeneous Multiprocessing (big.LITTLE & P/E Cores)</h3>
                <p>Traditional symmetric multiprocessing (SMP) assumed all CPU cores on a die were identical. In modern mobile and desktop processors, silicon is heterogeneous. ARM big.LITTLE and DynamIQ architectures pair power-hungry, high-IPC Out-of-Order 'Big' cores with ultra-efficient in-order 'LITTLE' cores.</p>
                <p>Intel adopted this in Alder Lake and Raptor Lake with Performance (P-cores) and Efficient (E-cores). A LITTLE or E-core delivers up to 60% of a big core's performance while consuming only 20% of the energy. The operating system scheduler must intelligently place tasks based on priority and compute demand.</p>
                <ul>
                    <li><strong>Big / P-Cores:</strong> Out-of-order execution, deep pipelines, wide vector units; ideal for user-facing interactive apps.</li><li><strong>LITTLE / E-Cores:</strong> Energy-optimized in-order or compact out-of-order engines; ideal for background daemons and sync.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Efficiency Advantage: } \frac{\text{Energy}(E\text{-Core})}{\text{Energy}(P\text{-Core})} \approx 0.20 \quad \text{at } 0.60 \text{ IPC}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The schedutil Governor & Per-Entity Load Tracking (PELT)</h3>
                <p>To solve the polling lag of legacy governors (like <code>ondemand</code>), modern Linux kernels developed the <code>schedutil</code> governor. Rather than running as an independent timer-driven daemon, <code>schedutil</code> is invoked directly from inside the Completely Fair Scheduler (CFS) at every task wakeup and context switch.</p>
                <p><code>schedutil</code> reads Per-Entity Load Tracking (PELT) signals. PELT calculates an exponentially decaying moving average of every single thread's CPU demand ($U_{\text{task}}$). When a thread wakes up, the scheduler instantly calculates the exact required frequency and updates hardware registers with zero polling delay.</p>
                <ul>
                    <li><strong>Zero Polling Lag:</strong> Frequency scaled synchronously during scheduling transitions.</li><li><strong>PELT Mathematical Metric:</strong> $L_t = L_{t-1} \cdot y + u_t$, maintaining moving averages across 32ms half-life decay.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{target}} = 1.25 \times f_{\text{max}} \times \frac{\sum U_{\text{PELT\_tasks}}}{C_{\text{core\_capacity}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Energy-Aware Scheduling (EAS)</h3>
                <p>Energy-Aware Scheduling (EAS) unifies CPU task scheduling and DVFS power management on heterogeneous mobile silicon (Android smartphones). EAS introduces an in-kernel Energy Model that tabulates the exact milliwatt power consumption of every CPU cluster across every frequency step.</p>
                <p>When a task wakes up, EAS calculates the system energy consumption under two hypothetical scenarios: placing the task on a LITTLE core vs placing it on a Big core. EAS selects the core that minimizes the total energy delta ($\Delta E$) while guaranteeing the task meets its deadline, reserving Big cores for foreground touch interactions.</p>
                <ul>
                    <li><strong>Kernel Energy Model (EM):</strong> Calibrated lookup tables describing power curves of heterogeneous silicon clusters.</li><li><strong>Energy Delta Placement:</strong> Task routed to core minimizing $\Delta E = E_{\text{new}} - E_{\text{current}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{OptimalCore} = \arg\min_{c \in \text{Cores}} \left( E_{\text{system\_with\_task\_on\_}c} - E_{\text{current}} \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Energy-Aware Scheduling (EAS) Core Placement Simulator</div>
            <div class="lab-subtitle">Simulate real-time task placement and compare total energy consumed between symmetric CFS scheduling vs heterogeneous Energy-Aware Scheduling (EAS).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Incoming Task Demand (1=Background Notification Sync, 2=Interactive High-FPS Game Loop)</span><span class="ctrl-val" id="powerperformancemanagement_l4_c1_val">1 task</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l4_c1" min="1" max="2" step="1" value="1" oninput="document.getElementById('powerperformancemanagement_l4_c1_val').innerText = this.value + ' task'; updateLab_powerperformancemanagement_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>OS Scheduler (1=Traditional Symmetric CFS, 2=Heterogeneous Energy-Aware EAS)</span><span class="ctrl-val" id="powerperformancemanagement_l4_c2_val">2 sched</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l4_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('powerperformancemanagement_l4_c2_val').innerText = this.value + ' sched'; updateLab_powerperformancemanagement_4();">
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
                <div class="ro-label">Core Placement Decision</div>
                <div class="ro-val" id="powerperformancemanagement_l4_r1">LITTLE Core 1 (Energy Minimized)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">System Energy Efficiency Score</div>
                <div class="ro-val" id="powerperformancemanagement_l4_r2">96.4% Efficiency (Zero Battery Waste)</div>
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
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l4_q1">
            <div class="quiz-q-text">What key architectural advantage does the <code>schedutil</code> governor have over legacy governors like <code>ondemand</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q1', 0)">A) It is invoked synchronously directly by the scheduler using real-time Per-Entity Load Tracking (PELT) signals, eliminating polling delays</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q1', 1)">B) It operates exclusively on quantum computers</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q1', 2)">C) It disables all CPU caches to save power</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q1', 3)">D) It renames all files to save memory</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l4_q2">
            <div class="quiz-q-text">How does heterogeneous core architecture (ARM big.LITTLE / DynamIQ, Intel P/E cores) improve energy efficiency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q2', 0)">A) By routing background tasks to energy-efficient LITTLE/E-cores while reserving powerful high-power Big/P-cores for heavy foreground tasks</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q2', 1)">B) By turning off the computer whenever a game is launched</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q2', 2)">C) By running all software in binary machine code</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q2', 3)">D) By increasing processor heat to speed up calculations</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l4_q3">
            <div class="quiz-q-text">What mathematical criterion does Energy-Aware Scheduling (EAS) evaluate when choosing a CPU core for a waking task?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q3', 0)">A) It calculates the total system energy delta across candidate cores using an Energy Model and selects the core that minimizes $\Delta E$</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q3', 1)">B) It picks the CPU core with the highest number</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q3', 2)">C) It chooses a core randomly using a random number generator</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l4_q3', 3)">D) It picks the hottest core to keep it warm</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Science in Heterogeneous Scheduling & Energy Management</h4>
            <p>Conferred for technical mastery of heterogeneous big.LITTLE / P-and-E core topologies, CFS schedutil PELT load tracking, and Energy-Aware Scheduling (EAS).</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpm4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HARDWARE TELEMETRY, RAPL & PERFORMANCE PROFILING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Hardware Telemetry, RAPL & Performance Profiling</div>
            <div class="level-subtitle">Analyze Running Average Power Limit (RAPL), Performance Monitoring Counters (PMCs), Linux perf, and Flame Graphs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Intel RAPL & Hardware Power Capping</h3>
                <p>In high-density datacenters, servers cannot be allowed to exceed the thermal and electrical delivery limits of the server rack. Intel Running Average Power Limit (RAPL) provides hardware energy metering and automated power capping.</p>
                <p>RAPL exposes Model-Specific Registers (MSRs) reporting real-time energy consumption in microjoules across multiple domains: Package (entire CPU), Core, Uncore (L3 cache and memory controller), and DRAM. The operating system can enforce hard power caps (e.g., limit CPU package to 180W); hardware automatically modulates DVFS and throttling to respect the ceiling.</p>
                <ul>
                    <li><strong>Microjoule Energy Metering:</strong> MSR 0x611 tracks accumulated energy consumed by physical silicon.</li><li><strong>Rack-Level Power Capping:</strong> Guaranteeing that a rack containing 40 servers never exceeds the 12kW circuit breaker limit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RAPL Cap: } P_{\text{avg}}(\tau) = \frac{1}{\tau} \int_{t}^{t+\tau} P(u) \, du \le P_{\text{limit}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Performance Monitoring Counters (PMCs) & IPC</h3>
                <p>Every modern CPU incorporates dedicated hardware registers called Performance Monitoring Counters (PMCs). PMCs count low-level hardware events without adding software overhead: CPU cycles, instructions retired, L1/L2/L3 cache misses, branch mispredictions, and TLB misses.</p>
                <p>A critical derived metric is Instructions Per Cycle (IPC), defined as $\text{IPC} = \frac{\text{Instructions Retired}}{\text{CPU Cycles}}$. While a high clock frequency sounds impressive, if IPC is 0.4 due to massive L3 cache thrashing, the CPU is spending most of its time stalled waiting for DRAM memory rather than calculating.</p>
                <ul>
                    <li><strong>Instructions Per Cycle (IPC):</strong> Measure of computational throughput. Modern superscalar CPUs achieve IPC of 2.0 to 4.0.</li><li><strong>Memory Stalls:</strong> High cycle counts paired with low instructions retired reveals memory bandwidth bottlenecks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IPC} = \frac{\text{Instructions Retired}}{\text{Cycles Elapsed}} = \frac{1}{\text{CPI}} \quad (\text{Target: } \text{IPC} \ge 2.5)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Linux perf & Brendan Gregg's Flame Graphs</h3>
                <p>Linux <code>perf</code> is the official subsystem for software and hardware performance profiling. Using timer interrupts or hardware PMC overflow interrupts, <code>perf</code> samples the instruction pointer and call stack of active processes at high frequency (e.g., 99 Hz).</p>
                <p>Brendan Gregg revolutionized performance analysis by inventing the Flame Graph. Flame graphs aggregate millions of sampled stack traces into a hierarchical, interactive visualization. The horizontal axis represents the total percentage of CPU time spent in each function; the vertical axis represents stack call depth. Engineers identify performance bottlenecks at a single glance.</p>
                <ul>
                    <li><strong>Stack Sampling:</strong> Low-overhead statistical profiling without instrumenting or recompiling source code.</li><li><strong>Flame Graph Interpretation:</strong> Wide plateaus identify the exact functions consuming the majority of CPU cycles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CPU Time Fraction} = \frac{\text{Samples}(\text{Function } F)}{\text{Total Samples}} \times 100\% \quad (\text{Width in Flame Graph})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Hardware PMC Cache-Miss & RAPL Power Capping Lab</div>
            <div class="lab-subtitle">Simulate hardware PMC counter telemetry, observe Instructions Per Cycle (IPC) degradation from cache thrashing, and enforce RAPL package power caps.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Workload Memory Locality (1=Cache Resident 4MB, 2=DRAM Thrashing 1GB)</span><span class="ctrl-val" id="powerperformancemanagement_l5_c1_val">2 locality</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l5_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('powerperformancemanagement_l5_c1_val').innerText = this.value + ' locality'; updateLab_powerperformancemanagement_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Intel RAPL Package Power Cap</span><span class="ctrl-val" id="powerperformancemanagement_l5_c2_val">150 Watts</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l5_c2" min="80" max="250" step="10" value="150" oninput="document.getElementById('powerperformancemanagement_l5_c2_val').innerText = this.value + ' Watts'; updateLab_powerperformancemanagement_5();">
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
                <div class="ro-label">Instructions Per Cycle (IPC)</div>
                <div class="ro-val" id="powerperformancemanagement_l5_r1">0.52 IPC (Severe Memory Stall)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Actual Package Power Dissipation</div>
                <div class="ro-val" id="powerperformancemanagement_l5_r2">148.5 Watts (Capped by RAPL)</div>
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
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l5_q1">
            <div class="quiz-q-text">What capability does Intel Running Average Power Limit (RAPL) provide to operating system power managers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q1', 0)">A) It provides hardware energy metering in microjoules and hardware-enforced average power capping across CPU and DRAM domains</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q1', 1)">B) It plays music when the CPU is running fast</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q1', 2)">C) It measures the internet download speed of the computer</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q1', 3)">D) It deletes unused files to save disk space</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l5_q2">
            <div class="quiz-q-text">What metric does Instructions Per Cycle (IPC) measure in processor performance analysis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q2', 0)">A) The average number of machine instructions successfully retired per CPU clock cycle</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q2', 1)">B) The total number of pixels drawn on the screen per minute</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q2', 2)">C) The number of fans spinning inside the chassis</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q2', 3)">D) The speed of the internet connection</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l5_q3">
            <div class="quiz-q-text">In Brendan Gregg's Flame Graph visualization, what does the horizontal width of a function box represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q3', 0)">A) The percentage of total sampled CPU time that was spent executing that function or its callees</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q3', 1)">B) The alphabetical order of the function name</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q3', 2)">C) The amount of disk space occupied by the function binary</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l5_q3', 3)">D) The date the function was written by the programmer</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Science in Hardware Telemetry & Performance Engineering</h4>
            <p>Conferred for advanced mastery of Intel RAPL hardware power capping, processor PMC counter instrumentation, and Flame Graph profiling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpm5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: KERNEL BYPASS, ZERO-COPY & EBPF TELEMETRY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Kernel Bypass, Zero-Copy & eBPF Telemetry</div>
            <div class="level-subtitle">Evaluate kernel bypass (DPDK, SPDK), io_uring zero-copy, and microsecond in-kernel eBPF performance profiling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Kernel Overhead Tax & Kernel Bypass</h3>
                <p>When pushing modern silicon to its limits (100GbE to 400GbE networking, millions of NVMe flash IOPS), the operating system kernel itself becomes the primary performance bottleneck. System call context switches, page table swaps, interrupt handling, and copying data buffers between kernel and user space introduce insurmountable overhead.</p>
                <p>Kernel Bypass architectures eliminate this overhead. Frameworks like DPDK (Data Plane Development Kit) for networking and SPDK (Storage Performance Development Kit) for NVMe disks map hardware PCIe ring buffers directly into user-space virtual memory. The user application polls the hardware queue directly, achieving line-rate processing with zero system calls and zero memory copies.</p>
                <ul>
                    <li><strong>Zero Context Switches:</strong> Eliminates CPU transitions between Ring 3 (user) and Ring 0 (kernel).</li><li><strong>Poll-Mode Drivers (PMD):</strong> Replaces slow hardware interrupts with tight user-space polling loops.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{latency}} = T_{\text{syscall}} + T_{\text{copy}} + T_{\text{interrupt}} \xrightarrow{\text{Kernel Bypass}} T_{\text{direct\_memory\_access}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Performance Asynchronous I/O: io_uring</h3>
                <p>For applications that require kernel filesystem and network protections but cannot afford syscall overhead, Linux 5.1 introduced <code>io_uring</code>. Created by Jens Axboe, <code>io_uring</code> provides high-performance asynchronous I/O through shared memory ring buffers.</p>
                <p>Two lockless ring buffers are mapped into both kernel and user space: the Submission Queue (SQ) and Completion Queue (CQ). Applications push I/O requests into the SQ and reap completed events from the CQ. Using kernel polling mode (<code>IORING_SETUP_SQPOLL</code>), the kernel polls the submission queue continuously, allowing applications to perform millions of IOPS without making a single system call.</p>
                <ul>
                    <li><strong>Lockless Ring Buffers:</strong> Lockless circular queues shared between user space and kernel via <code>mmap()</code>.</li><li><strong>Fixed Buffers & Files:</strong> Pre-registered memory buffers and file descriptors eliminate page pin/unpin overhead.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Application} \xrightarrow{\text{Push SQ}} \text{Shared Ring Buffer} \xleftarrow{\text{Kernel SQPOLL}} \text{Device NVMe} \xrightarrow{\text{Push CQ}} \text{App}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Continuous In-Kernel eBPF Telemetry</h3>
                <p>Traditional debugging tools (like <code>ptrace</code> or heavy logging) introduce significant performance degradation, altering the very performance characteristics they attempt to measure (the Heisenbug effect). Extended Berkeley Packet Filter (eBPF) provides safe, sandboxed, low-overhead in-kernel programmability.</p>
                <p>eBPF programs attach directly to kernel tracepoints, kprobes, and hardware perf events. They execute in-kernel, aggregating latency histograms, measuring spinlock lock contention, and tracking run-queue scheduler delays with sub-microsecond precision and less than 1% CPU overhead. eBPF provides deep observability without modifying kernel source code.</p>
                <ul>
                    <li><strong>eBPF Verifier:</strong> Mathematical proof engine guaranteeing eBPF bytecode cannot crash the kernel or loop infinitely.</li><li><strong>In-Kernel Aggregation:</strong> Summarizes millions of events in BPF hash maps before passing a single histogram to user space.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Overhead}_{\text{eBPF}} < 1.0\% \ll \text{Overhead}_{\text{ptrace}} \approx 30\text{--}80\%$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">io_uring vs Synchronous Syscall Throughput Profiler</div>
            <div class="lab-subtitle">Simulate storage I/O performance and CPU context switch overhead comparing synchronous pread() syscalls against io_uring shared-memory rings.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Concurrent I/O Request Queue Depth</span><span class="ctrl-val" id="powerperformancemanagement_l6_c1_val">64 depth</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l6_c1" min="1" max="128" step="1" value="64" oninput="document.getElementById('powerperformancemanagement_l6_c1_val').innerText = this.value + ' depth'; updateLab_powerperformancemanagement_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>I/O Engine Architecture (1=Synchronous pread() Syscalls, 2=io_uring with SQPOLL)</span><span class="ctrl-val" id="powerperformancemanagement_l6_c2_val">2 engine</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l6_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('powerperformancemanagement_l6_c2_val').innerText = this.value + ' engine'; updateLab_powerperformancemanagement_6();">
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
                <div class="ro-label">Achieved Storage Throughput</div>
                <div class="ro-val" id="powerperformancemanagement_l6_r1">1,450,000 IOPS (Near NVMe Wire Speed)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">CPU System Call Overhead</div>
                <div class="ro-val" id="powerperformancemanagement_l6_r2">0.1% CPU (Zero Syscalls Executed)</div>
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
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l6_q1">
            <div class="quiz-q-text">How does Linux <code>io_uring</code> with <code>IORING_SETUP_SQPOLL</code> achieve millions of IOPS without system call overhead?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q1', 0)">A) By using a dedicated kernel thread that continuously polls submission queue entries directly from a shared-memory ring buffer without syscalls</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q1', 1)">B) By running all hard drives in memory-safe Rust</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q1', 2)">C) By eliminating all file permissions on the storage drive</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q1', 3)">D) By replacing disk storage with network downloads</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l6_q2">
            <div class="quiz-q-text">What is the primary objective of kernel bypass frameworks like DPDK and SPDK?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q2', 0)">A) To eliminate kernel context switches, page copying, and interrupt handling by letting user-space applications poll hardware queues directly</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q2', 1)">B) To bypass login passwords on computers</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q2', 2)">C) To run Windows programs on Linux without an emulator</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q2', 3)">D) To disable all antivirus software</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l6_q3">
            <div class="quiz-q-text">Why is eBPF preferred over traditional <code>ptrace</code> or heavy debug logging for production performance telemetry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q3', 0)">A) eBPF runs verified, JIT-compiled bytecode inside the kernel with negligible overhead (&lt;1%) and provable memory safety</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q3', 1)">B) eBPF has no instructions</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q3', 2)">C) eBPF deletes slow programs automatically</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l6_q3', 3)">D) eBPF only functions on Sundays</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Philosophy in Ultra-Low Latency Systems & Kernel Telemetry</h4>
            <p>Conferred for doctoral research mastery in kernel bypass networking (DPDK), asynchronous io_uring shared-memory rings, and in-kernel eBPF profiling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpm6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS AI POWER GOVERNORS & EXASCALE EFFICIENCY -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous AI Power Governors & Exascale Efficiency</div>
            <div class="level-subtitle">Architect autonomous reinforcement-learning power governors, photonic interconnect telemetry, and exascale silicon orchestration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Autonomous Reinforcement Learning Power Governors</h3>
                <p>Traditional rule-based governors (<code>schedutil</code>, <code>ondemand</code>) rely on static heuristic rules that cannot anticipate complex multi-phase workloads or memory stall bottlenecks. Autonomous power governors employ closed-loop Reinforcement Learning (RL) trained directly on hardware performance telemetry.</p>
                <p>The autonomous governor continuously reads dozens of hardware telemetry streams (L3 cache miss rates, memory bus contention, branch prediction confidence) and selects optimal per-core DVFS frequencies and C-state thresholds in real time. Because it recognizes when a thread is memory-bandwidth bound (where running at high frequency wastes power without accelerating computation), it lowers frequency, saving 15% to 25% energy with zero latency penalty.</p>
                <ul>
                    <li><strong>Memory Stall Frequency Scaling:</strong> Lowering clock frequency during DRAM-bound stalls without impacting throughput.</li><li><strong>Phase-Aware Optimization:</strong> Anticipating computational phase transitions before queue buildups occur.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\max_{\pi} \mathbb{E} \left[ \sum_{t=0}^{\infty} \gamma^t \left( \text{Throughput}(t) - \lambda \cdot \text{Power}(t) \right) \right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Silicon Photonics & Optical Interconnect Telemetry</h3>
                <p>At exascale, electronic copper interconnects become the primary consumer of datacenter energy, dissipating over 40% of cluster power as heat. Next-generation supercomputing operating systems manage Silicon Photonics and Co-Packaged Optics (CPO) directly.</p>
                <p>The OS optical fabric manager dynamically modulates optical transceivers and laser drive currents based on real-time network queue depths. When inter-chassis traffic drops, the OS powers down laser lanes in microseconds, restoring optical links seamlessly when packets arrive.</p>
                <ul>
                    <li><strong>Co-Packaged Optics (CPO):</strong> Integrating optical laser engines directly onto the processor substrate.</li><li><strong>Dynamic Laser Power Gating:</strong> Cutting laser bias currents when packet egress buffers are idle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{interconnect}} = N_{\text{active\_lanes}} \times P_{\text{laser}} \implies \text{Dynamic Optical Lane Power Gating}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Exascale Silicon Orchestration & Fellow Honors</h3>
                <p>At the planetary scale, operating systems coordinate millions of heterogeneous CPU cores, GPU tensor arrays, and specialized neural network accelerators across multi-megawatt facilities. The operating system coordinates global Power Usage Effectiveness (PUE) and carbon-aware workload shifting.</p>
                <p>The autonomous exascale kernel dynamically schedules computation to follow renewable energy availability across global regions while respecting strict latency SLAs. Distinguished Fellow Honors recognize seminal lifetime contributions to green computing, autonomous power governance, and high-performance operating system architectures.</p>
                <ul>
                    <li><strong>Carbon-Aware Scheduling:</strong> Shifting non-urgent batch workloads to datacenters with active solar and wind generation.</li><li><strong>Fellow Honors:</strong> Conferred for foundational architectures bridging green silicon energy governance, eBPF telemetry, and exascale operating systems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PUE} = \frac{\text{Total Facility Power}}{\text{IT Equipment Power}} \xrightarrow{\text{Target}} 1.05 \quad (\text{Exascale Green Efficiency})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Autonomous RL Power Governor vs Schedutil Optimizer</div>
            <div class="lab-subtitle">Simulate exascale cluster energy consumption and observe latency SLA preservation comparing heuristic schedutil against autonomous deep RL power governors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Workload Memory vs Compute Intensity (1=Compute Heavy Matrix Multiply, 2=Memory-Bound Graph Search)</span><span class="ctrl-val" id="powerperformancemanagement_l7_c1_val">2 workload</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l7_c1" min="1" max="2" step="1" value="2" oninput="document.getElementById('powerperformancemanagement_l7_c1_val').innerText = this.value + ' workload'; updateLab_powerperformancemanagement_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Management Governor (1=Static Schedutil Governor, 2=Autonomous Deep RL Governor)</span><span class="ctrl-val" id="powerperformancemanagement_l7_c2_val">2 governor</span></div>
                    <input type="range" class="ctrl-slider" id="powerperformancemanagement_l7_c2" min="1" max="2" step="1" value="2" oninput="document.getElementById('powerperformancemanagement_l7_c2_val').innerText = this.value + ' governor'; updateLab_powerperformancemanagement_7();">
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
                <div class="ro-label">Cluster Power Consumption</div>
                <div class="ro-val" id="powerperformancemanagement_l7_r1">1.42 Megawatts (24.1% Energy Saved)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">99.9th Percentile SLA Latency</div>
                <div class="ro-val" id="powerperformancemanagement_l7_r2">MET: 4.8 ms (Zero SLA Violation)</div>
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
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l7_q1">
            <div class="quiz-q-text">How does an autonomous reinforcement learning power governor outperform traditional heuristic governors like <code>schedutil</code>?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q1', 0)">A) It detects memory-bound stall phases and lowers CPU clock frequency during stalls when high clocks waste power without increasing throughput</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q1', 1)">B) It turns off all cooling fans completely</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q1', 2)">C) It forces all users to log off the computer</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q1', 3)">D) It deletes cached memory to increase speed</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l7_q2">
            <div class="quiz-q-text">In exascale datacenters, what is the primary motivation for the operating system to dynamically manage silicon photonics and optical interconnects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q2', 0)">A) Optical interconnects and lasers consume substantial energy; dynamically powering down idle optical lanes dramatically cuts megawatt-scale power dissipation</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q2', 1)">B) Optical interconnects only work during the daytime</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q2', 2)">C) To prevent the fiber optic cables from breaking</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q2', 3)">D) To change the color of the datacenter lighting</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerperformancemanagement_l7_q3">
            <div class="quiz-q-text">What is the defining metric of datacenter energy efficiency evaluated in modern cloud operating systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q3', 0)">A) Power Usage Effectiveness (PUE), defined as total facility energy divided by IT equipment energy</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q3', 1)">B) The total weight of the server racks in kilograms</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q3', 2)">C) The number of keyboard strokes typed per day</button>                <button class="quiz-option" onclick="checkQuiz('powerperformancemanagement_l7_q3', 3)">D) The volume of cooling water in liters</button>
            </div>
            <div class="quiz-explanation" id="exp-powerperformancemanagement_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Green Silicon & Kernel Performance Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for foundational contributions to autonomous reinforcement-learning power governance, exascale silicon orchestration, and green computing architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpm7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Green Silicon & Kernel Performance Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PWRPM-L1-00000000-VERIFIED</div>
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
    "powerperformancemanagement_l1_q1": {
        "correct": 0,
        "exp": "Finishing computational work rapidly allows the processor to spend the maximum possible time in deep zero-power sleep states, reducing total Joules."
    },
    "powerperformancemanagement_l1_q2": {
        "correct": 0,
        "exp": "In CMOS silicon, charging and discharging gate capacitances consumes power proportional to $C \\cdot V^2 \\cdot f$, making voltage scaling the dominant factor."
    },
    "powerperformancemanagement_l1_q3": {
        "correct": 0,
        "exp": "Thermal throttling reduces frequency and voltage to lower thermal output immediately and avoid irreversible silicon damage."
    },
    "powerperformancemanagement_l2_q1": {
        "correct": 0,
        "exp": "S3 keeps DRAM powered via self-refresh for fast resumption; S4 writes system state to disk swap and shuts off power entirely."
    },
    "powerperformancemanagement_l2_q2": {
        "correct": 0,
        "exp": "Entering and waking from C6 requires powering up voltage rails and restoring caches; if idle time is too short, the transition cost exceeds energy saved."
    },
    "powerperformancemanagement_l2_q3": {
        "correct": 0,
        "exp": "Active cooling runs fans to preserve performance; passive cooling throttles the CPU clock frequency and voltage when thermal limits are approached."
    },
    "powerperformancemanagement_l3_q1": {
        "correct": 0,
        "exp": "In the CMOS dynamic power equation $P = \\alpha C V^2 f$, voltage is squared; lowering voltage produces quadratic power reductions."
    },
    "powerperformancemanagement_l3_q2": {
        "correct": 0,
        "exp": "Ondemand relies on periodic sampling timers; sudden thread bursts experience delayed frequency ramp-up, introducing tail latency."
    },
    "powerperformancemanagement_l3_q3": {
        "correct": 0,
        "exp": "The performance governor locks the CPU to its maximum P0 frequency (including Turbo Boost) to deliver minimum execution latency."
    },
    "powerperformancemanagement_l4_q1": {
        "correct": 0,
        "exp": "schedutil hooks into CFS scheduling transitions directly; when tasks wake or migrate, frequency updates happen synchronously without polling timers."
    },
    "powerperformancemanagement_l4_q2": {
        "correct": 0,
        "exp": "Heterogeneous silicon allows low-intensity background tasks to run on small, high-efficiency cores that consume a fraction of big core power."
    },
    "powerperformancemanagement_l4_q3": {
        "correct": 0,
        "exp": "EAS uses a calibrated kernel Energy Model to find the core that satisfies task deadlines with the lowest overall energy increase $\\Delta E$."
    },
    "powerperformancemanagement_l5_q1": {
        "correct": 0,
        "exp": "RAPL exposes microjoule energy registers and enforces hardware-governed average power limits across CPU package, cores, and memory."
    },
    "powerperformancemanagement_l5_q2": {
        "correct": 0,
        "exp": "IPC measures architectural execution efficiency: how many instructions complete per clock cycle regardless of clock frequency."
    },
    "powerperformancemanagement_l5_q3": {
        "correct": 0,
        "exp": "The horizontal width represents the proportion of total sampled CPU time spent in that function; wide boxes pinpoint bottlenecks."
    },
    "powerperformancemanagement_l6_q1": {
        "correct": 0,
        "exp": "Shared memory submission queues allow applications to enqueue I/O while a kernel thread polls entries directly, eliminating syscall context switches."
    },
    "powerperformancemanagement_l6_q2": {
        "correct": 0,
        "exp": "Kernel bypass maps hardware DMA queues straight into user space, enabling zero-copy poll-mode I/O at hardware line rate."
    },
    "powerperformancemanagement_l6_q3": {
        "correct": 0,
        "exp": "eBPF attaches verified in-kernel probes that aggregate telemetry in memory, avoiding heavy context switches and safety risks."
    },
    "powerperformancemanagement_l7_q1": {
        "correct": 0,
        "exp": "When workloads are stalled waiting for DRAM, increasing CPU frequency wastes power without accelerating execution; RL governors detect stalls and lower frequency."
    },
    "powerperformancemanagement_l7_q2": {
        "correct": 0,
        "exp": "Laser engines consume significant continuous electrical power; dynamically gating laser bias currents during traffic troughs saves megawatts of cluster power."
    },
    "powerperformancemanagement_l7_q3": {
        "correct": 0,
        "exp": "PUE measures facility overhead (cooling, power distribution); a PUE approaching 1.0 represents near-perfect efficiency."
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
        "title": "Energy & Performance Fundamentals Certificate",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred for foundational understanding of CMOS dynamic vs static power dissipation, Race-to-Sleep trade-offs, and operating system resource telemetry."
    },
    "2": {
        "title": "Junior Power Management & Thermal Controls Certificate",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred for technical competence in ACPI G/S/C power states, CPU idle C-state break-even mathematics, and active/passive thermal zone governors."
    },
    "3": {
        "title": "Certified DVFS & CPUFreq Systems Specialist",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred for technical mastery of Dynamic Voltage and Frequency Scaling (DVFS), ACPI P-states, and Linux CPUFreq governor architectures."
    },
    "4": {
        "title": "Level 4 Mastery Badge: Heterogeneous Scheduling & Energy Management",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred for technical mastery of heterogeneous big.LITTLE / P-and-E core topologies, CFS schedutil PELT load tracking, and Energy-Aware Scheduling (EAS)."
    },
    "5": {
        "title": "Level 5 Mastery Badge: Hardware Telemetry & Performance Engineering",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred for advanced mastery of Intel RAPL hardware power capping, processor PMC counter instrumentation, and Flame Graph profiling."
    },
    "6": {
        "title": "Level 6 Mastery Badge: Ultra-Low Latency Systems & Kernel Telemetry",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred for doctoral research mastery in kernel bypass networking (DPDK), asynchronous io_uring shared-memory rings, and in-kernel eBPF profiling."
    },
    "7": {
        "title": "Green Silicon & Kernel Performance Distinguished Fellow Honors",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for foundational contributions to autonomous reinforcement-learning power governance, exascale silicon orchestration, and green computing architectures."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspwrpm' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PWRPM-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_powerperformancemanagement_1() {

                    var strat = parseInt(document.getElementById('powerperformancemanagement_l1_c1').value, 10);
                    var ops = parseFloat(document.getElementById('powerperformancemanagement_l1_c2').value);
                    if (strat === 1) {
                        var time = (ops * 0.04).toFixed(2);
                        var joules = (ops * 0.42).toFixed(1);
                        document.getElementById('powerperformancemanagement_l1_r1').innerText = joules + ' Joules (Prolonged Leakage Floor)';
                        document.getElementById('powerperformancemanagement_l1_r2').innerText = time + ' Seconds (Sluggish Task Completion)';
                    } else {
                        var time = (ops * 0.01).toFixed(2);
                        var joules = (ops * 0.25).toFixed(1);
                        document.getElementById('powerperformancemanagement_l1_r1').innerText = joules + ' Joules (Rapid Deep Sleep Entry)';
                        document.getElementById('powerperformancemanagement_l1_r2').innerText = time + ' Seconds (Fast Responsive Completion)';
                    }
                
}
function updateLab_powerperformancemanagement_2() {

                    var cstate = parseInt(document.getElementById('powerperformancemanagement_l2_c1').value, 10);
                    var hz = parseFloat(document.getElementById('powerperformancemanagement_l2_c2').value);
                    if (cstate === 1) {
                        document.getElementById('powerperformancemanagement_l2_r1').innerText = '18.5 Watts (Busy Spin Inefficient)';
                        document.getElementById('powerperformancemanagement_l2_r2').innerText = '0.05 µs (Instant Execution Ready)';
                    } else if (cstate === 2) {
                        document.getElementById('powerperformancemanagement_l2_r1').innerText = '4.2 Watts (Pipeline Clock Gated)';
                        document.getElementById('powerperformancemanagement_l2_r2').innerText = '1.2 µs (Fast Pipeline Unhalt)';
                    } else {
                        document.getElementById('powerperformancemanagement_l2_r1').innerText = '0.18 Watts (Rails Dropped to 0V)';
                        document.getElementById('powerperformancemanagement_l2_r2').innerText = '65.0 µs (Power Rail Re-Energization)';
                    }
                
}
function updateLab_powerperformancemanagement_3() {

                    var load = parseInt(document.getElementById('powerperformancemanagement_l3_c1').value, 10);
                    var gov = parseInt(document.getElementById('powerperformancemanagement_l3_c2').value, 10);
                    if (gov === 1) {
                        document.getElementById('powerperformancemanagement_l3_r1').innerText = '65.0 Watts (Pinned at Max P0 Turbo)';
                        document.getElementById('powerperformancemanagement_l3_r2').innerText = '0.0% Latency Penalty (Maximum Throughput)';
                    } else if (gov === 2) {
                        document.getElementById('powerperformancemanagement_l3_r1').innerText = '8.5 Watts (Pinned at Lowest Pn Floor)';
                        document.getElementById('powerperformancemanagement_l3_r2').innerText = '82.0% Latency Penalty (Severe Performance Loss)';
                    } else {
                        if (load === 1) {
                            document.getElementById('powerperformancemanagement_l3_r1').innerText = '28.4 Watts (Scaled with Load Spikes)';
                            document.getElementById('powerperformancemanagement_l3_r2').innerText = '4.2% Latency Penalty (10ms Polling Ramp-Up)';
                        } else {
                            document.getElementById('powerperformancemanagement_l3_r1').innerText = '62.0 Watts (Sustained High Demand)';
                            document.getElementById('powerperformancemanagement_l3_r2').innerText = '0.5% Latency Penalty (Sustained P0)';
                        }
                    }
                
}
function updateLab_powerperformancemanagement_4() {

                    var task = parseInt(document.getElementById('powerperformancemanagement_l4_c1').value, 10);
                    var sched = parseInt(document.getElementById('powerperformancemanagement_l4_c2').value, 10);
                    if (sched === 1) {
                        document.getElementById('powerperformancemanagement_l4_r1').innerText = 'Big Core 0 (Arbitrary Symmetric CFS Pick)';
                        document.getElementById('powerperformancemanagement_l4_r2').innerText = '42.0% Efficiency (Excessive Power Drain on Big Core)';
                    } else {
                        if (task === 1) {
                            document.getElementById('powerperformancemanagement_l4_r1').innerText = 'LITTLE Core 2 (Energy Delta Minimized)';
                            document.getElementById('powerperformancemanagement_l4_r2').innerText = '96.4% Efficiency (Saves 78% Energy over Big Core)';
                        } else {
                            document.getElementById('powerperformancemanagement_l4_r1').innerText = 'Big Core 0 (Prioritized for 120 FPS Frame Budget)';
                            document.getElementById('powerperformancemanagement_l4_r2').innerText = '88.2% Efficiency (Maximum Smoothness Maintained)';
                        }
                    }
                
}
function updateLab_powerperformancemanagement_5() {

                    var loc = parseInt(document.getElementById('powerperformancemanagement_l5_c1').value, 10);
                    var cap = parseFloat(document.getElementById('powerperformancemanagement_l5_c2').value);
                    if (loc === 1) {
                        document.getElementById('powerperformancemanagement_l5_r1').innerText = '3.24 IPC (L1/L2 Cache Resident Hit Rate 99%)';
                        var pwr = Math.min(cap, 210).toFixed(1);
                        document.getElementById('powerperformancemanagement_l5_r2').innerText = pwr + ' Watts (Active Execution Compute)';
                    } else {
                        document.getElementById('powerperformancemanagement_l5_r1').innerText = '0.52 IPC (L3 Misses / Bus Stall Latency)';
                        var pwr = Math.min(cap, 135).toFixed(1);
                        document.getElementById('powerperformancemanagement_l5_r2').innerText = pwr + ' Watts (Memory Subsystem Heavy)';
                    }
                
}
function updateLab_powerperformancemanagement_6() {

                    var qd = parseFloat(document.getElementById('powerperformancemanagement_l6_c1').value);
                    var eng = parseInt(document.getElementById('powerperformancemanagement_l6_c2').value, 10);
                    if (eng === 1) {
                        var iops = Math.round(qd * 3800);
                        document.getElementById('powerperformancemanagement_l6_r1').innerText = Number(iops).toLocaleString() + ' IOPS (Syscall Bottlenecked)';
                        document.getElementById('powerperformancemanagement_l6_r2').innerText = '44.8% CPU (Context Switch Saturation)';
                    } else {
                        var iops = Math.round(qd * 22800);
                        if (iops > 1850000) iops = 1850000;
                        document.getElementById('powerperformancemanagement_l6_r1').innerText = Number(iops).toLocaleString() + ' IOPS (Zero-Copy Ring Saturation)';
                        document.getElementById('powerperformancemanagement_l6_r2').innerText = '0.1% CPU (Kernel SQPOLL Shared Ring)';
                    }
                
}
function updateLab_powerperformancemanagement_7() {

                    var work = parseInt(document.getElementById('powerperformancemanagement_l7_c1').value, 10);
                    var gov = parseInt(document.getElementById('powerperformancemanagement_l7_c2').value, 10);
                    if (gov === 1) {
                        document.getElementById('powerperformancemanagement_l7_r1').innerText = '1.87 Megawatts (Pinned to Max P0 Turbos)';
                        document.getElementById('powerperformancemanagement_l7_r2').innerText = 'MET: 4.6 ms (Excessive Silicon Power Spent)';
                    } else {
                        if (work === 2) {
                            document.getElementById('powerperformancemanagement_l7_r1').innerText = '1.42 Megawatts (Frequency Throttled on Memory Stalls)';
                            document.getElementById('powerperformancemanagement_l7_r2').innerText = 'MET: 4.8 ms (24.1% Power Saved with Zero Loss)';
                        } else {
                            document.getElementById('powerperformancemanagement_l7_r1').innerText = '1.68 Megawatts (Targeted Compute Frequency Ramps)';
                            document.getElementById('powerperformancemanagement_l7_r2').innerText = 'MET: 4.3 ms (Optimized Pipeline Efficiency)';
                        }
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
    updateLab_powerperformancemanagement_1();
    updateLab_powerperformancemanagement_2();
    updateLab_powerperformancemanagement_3();
    updateLab_powerperformancemanagement_4();
    updateLab_powerperformancemanagement_5();
    updateLab_powerperformancemanagement_6();
    updateLab_powerperformancemanagement_7();
    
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
