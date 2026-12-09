<?php
// CFS Latency Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Latency Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Latency Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Mastering the nanosecond barrier in semiconductor microarchitectures: gate delay scaling, RC interconnect parasitics, pipeline register retiming, latch-based time borrowing, multicycle clock domain crossings, and picosecond critical path closure.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/latencyengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Latency Engineering | CFS Masterclasses">
    <meta property="og:description" content="Mastering the nanosecond barrier in semiconductor microarchitectures: gate delay scaling, RC interconnect parasitics, pipeline register retiming, latch-based time borrowing, multicycle clock domain crossings, and picosecond critical path closure.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/latencyengineering.php">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" crossorigin="anonymous" onload="if(typeof renderMath==='function')renderMath();"></script>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php" style="color: #76b900; font-weight: 700;">Latency <span class="univ-badge">Active</span></a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Propagation Delay, Elmore Wire Delay & Nanosecond Timing Slack
    </div>
    <h1>Latency Engineering</h1>
    <p>Mastering the nanosecond barrier in semiconductor microarchitectures: gate delay scaling, RC interconnect parasitics, pipeline register retiming, latch-based time borrowing, multicycle clock domain crossings, and picosecond critical path closure.</p>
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

<!-- LEVEL 1: THE NANOSECOND SPEED OF LIGHT -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Nanosecond Speed of Light</div>
            <div class="level-subtitle">Discover how signals travel through microchips, why electricity takes time to move, and how registers act like checkpoints along an electrical highway.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Electricity Takes Time to Travel</h3>
                <p>When you flip a light switch, the light seems to turn on instantly. But inside a microchip that ticks billions of times each second, electricity crawls like honey! In a single nanosecond (one billionth of a second), light can only travel about 30 centimeters in air, and barely 15 centimeters along a copper wire inside a chip.</p>
                <p>Because the chip's clock is ticking so fast, electric signals must race from one transistor to the next before the next tick arrives. If the signal is even one picosecond late, the computer calculates the wrong answer!</p>
                <ul>
                    <li><strong>Speed of Light in Silicon:</strong> Signals propagate through silicon dioxide at approximately $1.5 \times 10^8\text{ m/s}$.</li><li><strong>The Tick of the Clock:</strong> A 3 GHz chip only gives electrons 333 picoseconds to travel between computational stations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Signal Delay}: t_{\text{prop}} = \frac{L}{v_{\text{light, dielectric}}} = \frac{L \cdot \sqrt{\varepsilon_r}}{c}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Gates and Capacitors: Filling the Buckets</h3>
                <p>Every transistor input acts like a tiny bucket that must be filled with electrons before it turns ON. We call this bucket <strong>Capacitance</strong>.</p>
                <p>When a transistor sends a signal, it pushes electrons through a microscopic resistor wire into the next bucket. The thicker the wire and the smaller the bucket, the faster the signal arrives. This delay is known as the $RC$ time constant.</p>
                <ul>
                    <li><strong>Resistance ($R$):</strong> Friction resisting electron flow through the nanoscale wire.</li><li><strong>Capacitance ($C$):</strong> The electrostatic bucket that must be charged up to high voltage.</li><li><strong>$RC$ Delay:</strong> Doubling the wire length quadruples the delay unless repeating buffers are inserted.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau = R \cdot C \quad\implies\quad V(t) = V_{\text{DD}} \left(1 - e^{-t / \tau}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Registers: The Traffic Stoplights</h3>
                <p>To keep signals from crashing into each other, chip designers place traffic checkpoints called <strong>Flip-Flop Registers</strong> throughout the chip.</p>
                <p>Every time the clock ticks, all the registers open their gates simultaneously, let one wave of numbers pass through, and then snap shut. Keeping the distance between registers equal is the secret to high clock speeds.</p>
                <ul>
                    <li><strong>Clock Period ($T_{\text{clk}}$):</strong> The total time available between two register checkpoints.</li><li><strong>Timing Slack:</strong> Spare time remaining after a signal arrives safely before the register snaps shut.</li><li><strong>Timing Violation:</strong> A disastrous bug where a signal arrives after the clock edge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Slack} = T_{\text{clk}} - (t_{\text{clk-q}} + t_{\text{logic}} + t_{\text{setup}}) \ge 0$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Latency Lab 1</div>
            <div class="lab-title">Inverter Delay & Capacitive Fan-Out Sandbox</div>
            <div class="lab-subtitle">Adjust gate drive strength and capacitive load to observe propagation delay scaling and timing slack.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fan-Out Load (Gates)</span><span class="ctrl-val" id="lat1_fanout_val">4 loads</span></div>
                    <input type="range" class="ctrl-slider" id="lat1_fanout" min="1" max="16" step="1" value="4" oninput="document.getElementById('lat1_fanout_val').innerText = this.value + ' loads'; updateLab_latencyengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Frequency (GHz)</span><span class="ctrl-val" id="lat1_freq_val">3.0 GHz</span></div>
                    <input type="range" class="ctrl-slider" id="lat1_freq" min="1.0" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('lat1_freq_val').innerText = this.value + ' GHz'; updateLab_latencyengineering_1();">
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
                <div class="ro-label">Gate Propagation Delay ($t_{pd}$)</div>
                <div class="ro-val" id="lat1_tprop">48.0 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Clock Period ($T_{clk}$)</div>
                <div class="ro-val" id="lat1_tclk">333.3 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Path Timing Slack</div>
                <div class="ro-val" id="lat1_slack">+141.3 ps (SAFE)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Latency Fundamentals Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l1_q1">
            <div class="quiz-q-text">What does 'timing slack' mean in digital circuit timing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q1', 0)">A) The spare time left between when a signal arrives and when the clock edge requires it</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q1', 1)">B) The amount of physical space between two adjacent copper wires</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q1', 2)">C) The voltage drop across a battery during heavy computation</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q1', 3)">D) The temperature of the cooling fan inside the computer chassis</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l1_q2">
            <div class="quiz-q-text">What happens if a signal arrives later than the required clock setup time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q2', 0)">A) The transistor permanently catches fire</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q2', 1)">B) A setup timing violation occurs, potentially latching corrupt or metastable data</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q2', 2)">C) The chip immediately doubles its operating voltage</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q2', 3)">D) The wires convert from copper into aluminum automatically</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l1_q3">
            <div class="quiz-q-text">Why does doubling the length of an unbuffered on-chip wire quadruple its electrical RC delay?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q3', 0)">A) Because both resistance and capacitance scale linearly with length, and delay is proportional to R × C</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q3', 1)">B) Because the speed of light drops by 50% every micrometer</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q3', 2)">C) Because electrons get dizzy when traveling in straight lines</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l1_q3', 3)">D) Because chips use alternating current on metal layer 1</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Latency Engineering Apprentice</h4>
            <p>Conferred for mastering the fundamentals of signal propagation delay, capacitive load charging, and clock period timing constraints.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslat1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE LOGICAL EFFORT & FANOUT RULES -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Logical Effort & Fanout Rules</div>
            <div class="level-subtitle">Learn how Ivan Sutherland's Logical Effort technique calculates optimal transistor sizing and why Fan-Out of 4 (FO4) is the universal yardstick of speed.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Fanout-of-4: The Microprocessor Meter Stick</h3>
                <p>How do chip architects compare the speed of an Intel processor made on an Intel fab to an Apple chip made on a TSMC fab? They use the <strong>Fanout-of-4 (FO4) Delay</strong>.</p>
                <p>An FO4 delay is the time it takes an inverter to drive four identical inverters connected to its output. In advanced 3nm technology nodes, an FO4 delay is roughly 6 picoseconds. A 64-bit adder that takes 15 FO4 delays will run at similar relative speed regardless of the exact node.</p>
                <ul>
                    <li><strong>Process-Independent Metric:</strong> Measures circuit complexity in units of FO4 delays rather than raw nanoseconds.</li><li><strong>Rule of Thumb:</strong> High-frequency CPU pipelines allocate roughly 20 to 25 FO4 delays per clock cycle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FO4 Delay} = \tau_{\text{inv}} \cdot (1 + 4) = 5\tau$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Logical Effort Theory</h3>
                <p>Every logic gate has an inherent disadvantage compared to a simple inverter. A 2-input NAND gate must stack two N-channel transistors in series, which doubles their resistance unless they are widened.</p>
                <p><strong>Logical Effort ($g$)</strong> represents how much worse a gate is at driving load capacitance than an inverter. For an inverter, $g=1$. For a 2-input NAND, $g=4/3$. For a 2-input NOR, $g=5/3$.</p>
                <ul>
                    <li><strong>Electrical Effort ($h = C_{\text{out}} / C_{\text{in}}$):</strong> The ratio of load capacitance to input capacitance.</li><li><strong>Stage Effort ($f = g \cdot h$):</strong> The total effort required from a logic stage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d = g \cdot h + p \quad\text{where}\quad p = \text{parasitic delay}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Optimal Path Sizing</h3>
                <p>If you need to drive a huge load (like a bus wire across the chip), how many intermediate buffer gates should you insert, and how large should each one be?</p>
                <p>Logical Effort proves mathematically that delay is minimized when every stage bears the exact same effort: $\hat{f} = F^{1/N} \approx 3.6$ to $4.0$. This is why buffers in digital clock trees scale up in size by roughly a factor of 4 at each level!</p>
                <ul>
                    <li><strong>Path Effort ($F = G \cdot B \cdot H$):</strong> Product of logical effort, branching effort, and electrical effort.</li><li><strong>Optimal Number of Stages ($N$):</strong> $N \approx \ln(F) / \ln(3.6)$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{opt}} \approx \log_4(F) \quad\implies\quad \text{Equal Stage Effort}: \hat{f} = F^{1/N}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Latency Lab 2</div>
            <div class="lab-title">Logical Effort Buffer Sizing Optimizer</div>
            <div class="lab-subtitle">Calculate the optimal number of buffer stages and tapering factor to drive large capacitive off-chip bus loads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Total Path Load Ratio ($H$)</span><span class="ctrl-val" id="lat2_load_val">64x</span></div>
                    <input type="range" class="ctrl-slider" id="lat2_load" min="16" max="256" step="16" value="64" oninput="document.getElementById('lat2_load_val').innerText = this.value + 'x'; updateLab_latencyengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Buffer Stages ($N$)</span><span class="ctrl-val" id="lat2_stages_val">3 stages</span></div>
                    <input type="range" class="ctrl-slider" id="lat2_stages" min="1" max="6" step="1" value="3" oninput="document.getElementById('lat2_stages_val').innerText = this.value + ' stages'; updateLab_latencyengineering_2();">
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
                <div class="ro-label">Per-Stage Effort ($\hat{f}$)</div>
                <div class="ro-val" id="lat2_stage_effort">4.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Normalized Path Delay</div>
                <div class="ro-val" id="lat2_tot_delay">15.0 D</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sizing Efficiency</div>
                <div class="ro-val" id="lat2_eval">Optimal 4x Tapering</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Logical Effort & Fan-Out Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l2_q1">
            <div class="quiz-q-text">What is the logical effort (g) of a standard CMOS inverter by definition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q1', 0)">A) 1.0</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q1', 1)">B) 4.0</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q1', 2)">C) 0.5</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q1', 3)">D) 3.14</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l2_q2">
            <div class="quiz-q-text">Why is a 2-input NOR gate logically slower (g = 5/3) than a 2-input NAND gate (g = 4/3) in silicon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q2', 0)">A) NOR gates require series P-channel transistors, which have lower hole mobility than electrons</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q2', 1)">B) NOR gates contain radioactive elements that slow down electrons</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q2', 2)">C) NOR gates require four extra power supplies</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q2', 3)">D) NOR gates can only be fabricated on sapphire substrates</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l2_q3">
            <div class="quiz-q-text">What is the ideal per-stage effort factor (f_hat) to minimize delay through a chain of inverters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q3', 0)">A) Roughly 3.6 to 4.0</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q3', 1)">B) Exactly 1.0</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q3', 2)">C) 100.0</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l2_q3', 3)">D) 0.1</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Logical Effort Specialist</h4>
            <p>Conferred for demonstrated competence in Sutherland's logical effort theory, fan-out delay normalization, and optimal inverter tapering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslat2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: STATIC TIMING ANALYSIS & SETUP/HOLD SLACKS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Static Timing Analysis & Setup/Hold Slacks</div>
            <div class="level-subtitle">Master the twin pillars of digital timing closure: maximum delay setup checks and minimum delay hold time races.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Setup Time Constraint: The Max-Delay Limit</h3>
                <p>A flip-flop requires its incoming data to remain stable for a short interval before the clock edge arrives. This required window is the <strong>Setup Time ($t_{\text{setup}}$)</strong>.</p>
                <p>If the data signal takes too long traveling through arithmetic logic gates, it arrives after the setup window starts. The clock period $T_{\text{clk}}$ must be expanded (frequency reduced) to satisfy setup timing.</p>
                <ul>
                    <li><strong>Critical Path:</strong> The longest timing path in the chip; dictates maximum clock frequency ($f_{\text{MAX}}$).</li><li><strong>Setup Slack:</strong> Must be positive: $T_{\text{clk}} + t_{\text{skew}} - (t_{\text{clk-q}} + t_{\text{logic,max}} + t_{\text{setup}}) \ge 0$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{clk}} \ge t_{\text{clk-q}} + t_{\text{logic,max}} + t_{\text{setup}} - t_{\text{skew}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Hold Time Constraint: The Min-Delay Race</h3>
                <p>Data must also remain stable for a brief moment AFTER the clock edge arrives: the <strong>Hold Time ($t_{\text{hold}}$)</strong>.</p>
                <p>If the combinatorial path between two registers is too fast (like a simple direct wire), newly launched data from register A can race forward and overwrite register B's old data before register B has finished latching it! This causes a catastrophic, frequency-independent chip failure.</p>
                <ul>
                    <li><strong>Frequency Independence:</strong> Slowing down the clock CANNOT fix a hold violation!</li><li><strong>Hold Slack Remedy:</strong> Fix by inserting delay buffers into short paths.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{clk-q}} + t_{\text{logic,min}} \ge t_{\text{hold}} + t_{\text{skew}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Clock Skew and Clock Jitter</h3>
                <p>Because clock distribution wires are long and branch out to millions of flip-flops, the clock pulse does not reach every register at the exact same picosecond. The difference in arrival times between two registers is <strong>Clock Skew</strong>.</p>
                <p><strong>Clock Jitter</strong> is the temporal cycle-to-cycle uncertainty caused by power supply voltage noise and thermal variations in the Phase-Locked Loop (PLL). Skew and jitter steal precious picoseconds from the timing budget.</p>
                <ul>
                    <li><strong>Positive Skew:</strong> Receiving clock is later than launching clock; helps setup time, hurts hold time.</li><li><strong>Negative Skew:</strong> Receiving clock is earlier than launching clock; hurts setup time, helps hold time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Uncertainty Budget} = t_{\text{skew}} + t_{\text{jitter}} + t_{\text{margin}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Latency Lab 3</div>
            <div class="lab-title">Static Timing Analysis (STA) Setup & Hold Sandbox</div>
            <div class="lab-subtitle">Vary clock frequency, clock skew, and logic delay to observe simultaneous setup and hold timing windows.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Freq (MHz)</span><span class="ctrl-val" id="lat3_freq_val">2000 MHz</span></div>
                    <input type="range" class="ctrl-slider" id="lat3_freq" min="500" max="3000" step="100" value="2000" oninput="document.getElementById('lat3_freq_val').innerText = this.value + ' MHz'; updateLab_latencyengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Combinational Delay ($t_{logic}$)</span><span class="ctrl-val" id="lat3_logic_val">350 ps</span></div>
                    <input type="range" class="ctrl-slider" id="lat3_logic" min="100" max="600" step="25" value="350" oninput="document.getElementById('lat3_logic_val').innerText = this.value + ' ps'; updateLab_latencyengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Skew ($t_{skew}$)</span><span class="ctrl-val" id="lat3_skew_val">20 ps</span></div>
                    <input type="range" class="ctrl-slider" id="lat3_skew" min="-80" max="80" step="10" value="20" oninput="document.getElementById('lat3_skew_val').innerText = this.value + ' ps'; updateLab_latencyengineering_3();">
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
                <div class="ro-label">Setup Slack</div>
                <div class="ro-val" id="lat3_setup_slack">+85.0 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hold Slack</div>
                <div class="ro-val" id="lat3_hold_slack">+15.0 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Timing Status</div>
                <div class="ro-val" id="lat3_status">PASSED (Timing Closed)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Static Timing Analysis Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l3_q1">
            <div class="quiz-q-text">If a chip fails hold timing on silicon, why can't the test engineer fix it by lowering the clock frequency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q1', 0)">A) Because hold timing depends only on internal gate delays from the current clock edge, not on the clock period T_clk</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q1', 1)">B) Because the tester software does not allow changing frequencies</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q1', 2)">C) Because lowering frequency increases supply voltage automatically</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q1', 3)">D) Because hold time only exists in asynchronous DRAM</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l3_q2">
            <div class="quiz-q-text">What is the standard physical design remedy to fix a hold timing violation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q2', 0)">A) Insert delay buffer cells into the fast combinational data path</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q2', 1)">B) Increase the clock frequency until the data matches</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q2', 2)">C) Remove the clock signal entirely</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q2', 3)">D) Etch off the top metal layer with chemical acid</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l3_q3">
            <div class="quiz-q-text">How does positive clock skew (clock arrives at capture flip-flop LATER than launch flip-flop) affect setup and hold slack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q3', 0)">A) It improves setup slack but degrades hold slack</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q3', 1)">B) It degrades setup slack but improves hold slack</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q3', 2)">C) It improves both setup and hold slack simultaneously</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l3_q3', 3)">D) It has zero mathematical effect on either constraint</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Static Timing Analysis Engineer</h4>
            <p>Conferred for mastering setup and hold timing verification equations, clock skew budgets, and timing closure methodologies.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslat3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ELMORE DELAY, WIRE PARASITICS & BUFFER INSERTION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • College BS</div>
            <div class="level-title">Elmore Delay, Wire Parasitics & Buffer Insertion</div>
            <div class="level-subtitle">Derive distributed RC interconnect transmission models, Elmore delay tree theorems, and optimal buffer repeater spacing in deep submicron metal stacks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Elmore Delay Model for RC Trees</h3>
                <p>Real on-chip interconnects are not lumped capacitors; they are distributed RC transmission networks with millions of branching wire segments. W.C. Elmore proved that the first moment of the impulse response provides an extraordinarily accurate approximation of 50% signal propagation delay.</p>
                <p>For any node $i$ in an RC tree, the Elmore delay is the sum over all nodes $k$ of the capacitance at node $k$ multiplied by the resistance of the shared common path from the root driver to both node $i$ and node $k$.</p>
                <ul>
                    <li><strong>Shared Path Resistance ($R_{ik}$):</strong> Resistance of wire segments shared between node $i$ and node $k$.</li><li><strong>First-Order Dominance:</strong> Accounts for 95% of SPICE transient delay accuracy with $O(N)$ linear computational speed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{\text{Elmore}, i} = \sum_{k} R_{ik} \cdot C_k$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Distributed Wire Delay & The $L^2$ Catastrophe</h3>
                <p>For a uniform wire of length $L$ with resistance per unit length $r$ and capacitance per unit length $c$, the intrinsic Elmore delay without buffers is $\tau = \frac{1}{2} r c L^2$.</p>
                <p>In modern 3nm chips where top metal wires can span 15 millimeters across an accelerator die, an unbuffered wire would have a delay of over 20 nanoseconds—completely destroying 3 GHz execution! The quadratic scaling with length is the fundamental bottleneck of modern interconnects.</p>
                <ul>
                    <li><strong>Intrinsic Wire Delay:</strong> $\tau_{\text{wire}} = \frac{1}{2} r c L^2$.</li><li><strong>RC Domination:</strong> Wire RC delay exceeds gate switching delay at all technology nodes below 130 nanometers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{unbuffered}} = R_{\text{driver}} \cdot (c L + C_{\text{load}}) + \frac{1}{2} r c L^2 + r L \cdot C_{\text{load}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Optimal Buffer Repeater Insertion</h3>
                <p>To break the $L^2$ disaster, engineers slice long wires into shorter sub-segments and insert inverting buffers. By inserting repeaters, the total delay scales linearly with length ($O(L)$) instead of quadratically ($O(L^2)$)!</p>
                <p>Bakoglu derived the optimal distance between repeaters ($l_{\text{opt}}$) and the optimal buffer transistor sizing factor ($s_{\text{opt}}$) by differentiating the total delay equation with respect to segment length.</p>
                <ul>
                    <li><strong>Optimal Spacing:</strong> $l_{\text{opt}} = \sqrt{\frac{2 R_0 C_0}{r c}}$.</li><li><strong>Optimal Buffer Sizing:</strong> $s_{\text{opt}} = \sqrt{\frac{R_0 c}{r C_0}}$ where $R_0, C_0$ are unit inverter parameters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$v_{\text{max}} = \frac{l_{\text{opt}}}{t_{\text{opt}}} = \frac{1}{2 \sqrt{R_0 C_0 \cdot r c}} \quad\implies\quad \text{Linear Delay } O(L)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Latency Lab 4</div>
            <div class="lab-title">Repeater Buffer Insertion & Interconnect Delay Engine</div>
            <div class="lab-subtitle">Simulate Bakoglu repeater insertion across long interconnects to observe quadratic-to-linear delay transition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wire Length (mm)</span><span class="ctrl-val" id="lat4_wire_len_val">6.0 mm</span></div>
                    <input type="range" class="ctrl-slider" id="lat4_wire_len" min="1.0" max="12.0" step="0.5" value="6.0" oninput="document.getElementById('lat4_wire_len_val').innerText = this.value + ' mm'; updateLab_latencyengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of Repeaters</span><span class="ctrl-val" id="lat4_num_buf_val">4 buffers</span></div>
                    <input type="range" class="ctrl-slider" id="lat4_num_buf" min="0" max="10" step="1" value="4" oninput="document.getElementById('lat4_num_buf_val').innerText = this.value + ' buffers'; updateLab_latencyengineering_4();">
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
                <div class="ro-label">Total Interconnect Delay</div>
                <div class="ro-val" id="lat4_delay">184.2 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Unbuffered Baseline</div>
                <div class="ro-val" id="lat4_unbuffered">648.0 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Repeater Speedup Factor</div>
                <div class="ro-val" id="lat4_speedup">3.52x Faster</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Interconnect & Elmore Delay Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l4_q1">
            <div class="quiz-q-text">What fundamental scaling behavior transforms an interconnect's delay from quadratic to linear?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q1', 0)">A) Inserting repeater buffers at uniform intervals along the wire</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q1', 1)">B) Replacing copper wires with silver nanowires</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q1', 2)">C) Operating the chip at liquid nitrogen temperature</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q1', 3)">D) Decreasing the clock frequency by 50%</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l4_q2">
            <div class="quiz-q-text">In the Elmore delay formulation, how is shared path resistance R_ik defined?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q2', 0)">A) The total resistance along the path common to the root-to-node-i path and root-to-node-k path</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q2', 1)">B) The sum of all resistors in the entire integrated circuit</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q2', 2)">C) The inverse of the power supply ground impedance</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q2', 3)">D) The contact resistance of the bond wire pad</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l4_q3">
            <div class="quiz-q-text">What trade-off arises when inserting too many repeaters into a long interconnect bus?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q3', 0)">A) Increased silicon area, dynamic switching power, and buffer intrinsic delay overhead</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q3', 1)">B) The signal frequency turns into radio waves</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q3', 2)">C) The wires undergo electromigration backwards</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l4_q3', 3)">D) The dielectric constant of silicon drops below 1.0</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Timing & Interconnect Engineering</h4>
            <p>Conferred for rigorous derivation of Elmore delay trees, distributed RC transmission models, and optimal repeater buffer insertion.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslat4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: PIPELINE RETIMING, LATCH TIME BORROWING & MULTICYCLE PATHS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's MS</div>
            <div class="level-title">Pipeline Retiming, Latch Time Borrowing & Multicycle Paths</div>
            <div class="level-subtitle">Implement advanced architectural latency optimizations: Leiserson-Saxe graph retiming, level-sensitive latch cycle stealing, and multi-cycle execution paths.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Leiserson-Saxe Graph Retiming</h3>
                <p>In complex digital pipelines, some stages have huge arithmetic delay (e.g. 800 ps) while neighboring stages are nearly empty (e.g. 200 ps). The maximum clock frequency is constrained by the slowest stage.</p>
                <p>Charles Leiserson and James Saxe formalized <strong>Retiming</strong>: moving registers across combinational logic nodes without changing the observable input/output behavior of the circuit. Retiming redistributes timing slack across stages to dramatically raise clock frequency.</p>
                <ul>
                    <li><strong>Retiming Formulation:</strong> Modeled as an integer linear programming (ILP) problem on a directed graph.</li><li><strong>Weight Invariant:</strong> The total number of registers in any directed cycle remains constant under retiming.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$w_r(e) = w(e) + r(v) - r(u) \ge 0 \quad\forall e=(u,v)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Level-Sensitive Latches & Time Borrowing</h3>
                <p>Traditional flip-flops are rigid: they capture data exclusively on the infinitesimal edge of the clock. Level-sensitive transparent latches, however, remain open during the entire clock phase (e.g. while CLK = HIGH).</p>
                <p>If path A finishes late, it can <strong>borrow time</strong> from the transparent window of latch B, provided path B is short and finishes early! Latch-based design automatically absorbs timing skew and variation, reclaiming up to 20% wasted margin.</p>
                <ul>
                    <li><strong>Cycle Stealing:</strong> A critical path can borrow up to $T_{\text{clk}}/2$ from the next clock phase.</li><li><strong>Soft Walls:</strong> Latches replace rigid clock edges with compliant transparent windows.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{borrow}} \le \frac{T_{\text{clk}}}{2} - t_{\text{setup}} \quad\implies\quad t_{\text{available}} = T_{\text{clk}} + t_{\text{borrow}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Multicycle Paths & False Paths in STA</h3>
                <p>Not all operations need to finish in a single clock cycle. Floating-point division or square-root calculations can be declared as <strong>Multicycle Paths (MCP)</strong> in the Synopsys Design Constraints (SDC).</p>
                <p>Similarly, <strong>False Paths</strong> are paths that are physically connected in the netlist but can never be sensitized by legitimate software execution (e.g. static configuration registers). Removing false paths prevents EDA tools from wasting runtime and silicon area trying to optimize irrelevant logic.</p>
                <ul>
                    <li><strong>SDC Multicycle:</strong> <code>set_multicycle_path 2 -setup -to [get_pins ...]</code></li><li><strong>Hold Edge Alignment:</strong> Multicycle setup declarations must correctly align the corresponding hold check edge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MCP Setup}: T_{\text{target}} = N \cdot T_{\text{clk}} - t_{\text{setup}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Latency Lab 5</div>
            <div class="lab-title">Latch Time Borrowing & Retiming Sandbox</div>
            <div class="lab-subtitle">Simulate two-phase transparent latch pipelines and observe automatic cycle stealing across unbalanced logic stages.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stage 1 Logic Delay (ps)</span><span class="ctrl-val" id="lat5_stage1_val">320 ps</span></div>
                    <input type="range" class="ctrl-slider" id="lat5_stage1" min="150" max="450" step="25" value="320" oninput="document.getElementById('lat5_stage1_val').innerText = this.value + ' ps'; updateLab_latencyengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stage 2 Logic Delay (ps)</span><span class="ctrl-val" id="lat5_stage2_val">160 ps</span></div>
                    <input type="range" class="ctrl-slider" id="lat5_stage2" min="100" max="400" step="25" value="160" oninput="document.getElementById('lat5_stage2_val').innerText = this.value + ' ps'; updateLab_latencyengineering_5();">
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
                <div class="ro-label">Time Borrowed from Latch 2</div>
                <div class="ro-val" id="lat5_borrow">70.0 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Min Achievable Clock Period</div>
                <div class="ro-val" id="lat5_min_clk">250.0 ps (4.0 GHz)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Retiming Gain</div>
                <div class="ro-val" id="lat5_verdict">+28% Frequency Boost</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Pipeline Retiming & Latch Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l5_q1">
            <div class="quiz-q-text">What is the primary advantage of transparent latches over edge-triggered flip-flops in high-performance processors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q1', 0)">A) Latches allow opportunistic time borrowing between pipeline stages, reducing the penalty of delay variations</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q1', 1)">B) Latches completely eliminate static power consumption</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q1', 2)">C) Latches operate without any clock signal</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q1', 3)">D) Latches allow signals to travel faster than the speed of light</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l5_q2">
            <div class="quiz-q-text">What graph property must be preserved when performing Leiserson-Saxe retiming on a synchronous circuit graph?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q2', 0)">A) The total number of registers around any directed cycle must remain unchanged</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q2', 1)">B) All logic gates must be converted into NAND gates</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q2', 2)">C) The number of primary inputs must equal the number of primary outputs</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q2', 3)">D) The supply voltage must be doubled</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l5_q3">
            <div class="quiz-q-text">Why must timing engineers explicitly declare 'false paths' in their SDC constraints?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q3', 0)">A) To stop the EDA synthesis tool from wasting silicon area and power trying to close timing on functionally impossible paths</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q3', 1)">B) To prevent the compiler from generating syntax errors</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q3', 2)">C) To increase the resistance of test pads</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l5_q3', 3)">D) To trick the customer into thinking the chip is faster</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Pipeline Architecture & Retiming</h4>
            <p>Conferred for advanced expertise in Leiserson-Saxe retiming theory, level-sensitive latch time borrowing, and multicycle constraint closure.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslat5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ASYNCHRONOUS CLOCK DOMAIN CROSSING & METASTABILITY PHYSICS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • PhD / Post-Doc</div>
            <div class="level-title">Asynchronous Clock Domain Crossing & Metastability Physics</div>
            <div class="level-subtitle">Investigate bistable regenerative latch dynamics, Barkhausen oscillation criteria, Fokker-Planck thermal noise crossing, and synchronizer Mean-Time-Between-Failures (MTBF).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Physics of Metastability</h3>
                <p>When an asynchronous signal transitions during the setup/hold aperture of a flip-flop, the internal cross-coupled inverter pair is driven to its unstable equilibrium point ($V_{\text{in}} = V_{\text{out}} = V_{\text{DD}}/2$).</p>
                <p>At this balance point, the net restoring current is zero! The latch balances like a needle on its sharp tip. Only microscopic thermal noise (Brownian electron motion) can nudge the state toward 0 or 1. The time required to resolve follows an exponential probability distribution.</p>
                <ul>
                    <li><strong>Small-Signal Gain ($A$):</strong> Governs the exponential divergence rate $\tau_s = C / g_m$.</li><li><strong>Metastable Window:</strong> A tiny temporal window $\delta$ inside the setup/hold aperture where metastability is triggered.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V(t) - V_{\text{mid}} = (V_0 - V_{\text{mid}}) \cdot e^{t / \tau_s} \quad\text{where}\quad \tau_s = \frac{C_{\text{node}}}{g_{m, \text{inv}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Mean-Time-Between-Failures (MTBF) Formalism</h3>
                <p>Because metastability resolution is fundamentally stochastic, it is impossible to guarantee that a synchronizer will resolve in 100% of cycles. Engineers can only engineer a probabilistic <strong>Mean Time Between Failures (MTBF)</strong>.</p>
                <p>For a dual-flip-flop synchronizer clocked at frequency $f_{\text{clk}}$ receiving asynchronous events at frequency $f_{\text{data}}$, the MTBF scales exponentially with the available resolving time $T_{\text{res}}$. Adding a third flip-flop stage multiplies the MTBF by billions of years!</p>
                <ul>
                    <li><strong>Resolving Time:</strong> $T_{\text{res}} = T_{\text{clk}} - t_{\text{setup}} - t_{\text{clk-q}}$.</li><li><strong>MTBF Equation:</strong> $\text{MTBF} = \frac{e^{T_{\text{res}} / \tau_s}}{T_0 \cdot f_{\text{clk}} \cdot f_{\text{data}}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MTBF} = \frac{\exp\left(T_{\text{res}} / \tau_s\right)}{T_0 \cdot f_{\text{clk}} \cdot f_{\text{data}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Clock Domain Crossing (CDC) Protocols: Gray Codes & Async FIFOs</h3>
                <p>When transmitting multi-bit data buses (e.g. 64-bit pointers) across asynchronous clock domains, synchronizing each bit with dual flip-flops causes catastrophic data corruption! Different bits resolve on different clock cycles, creating invalid intermediate values.</p>
                <p>Architects use <strong>Gray Coding</strong>, where only one single bit changes state between adjacent values ($00 \to 01 \to 11 \to 10$). Combined with asynchronous dual-clock FIFOs, Gray-coded write and read pointers guarantee glitch-free, safe cross-domain data transfer.</p>
                <ul>
                    <li><strong>Multi-Bit CDC Rule:</strong> Never synchronize multiple independent control bits without a Gray code or handshake.</li><li><strong>Quasi-Delay-Insensitive (QDI):</strong> Handshake protocols that function correctly regardless of wire delays.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_i = B_i \oplus B_{i+1} \quad\implies\quad \text{Hamming Distance} = 1 \text{ across transitions}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Latency Lab 6</div>
            <div class="lab-title">CDC Synchronizer MTBF & Metastability Calculator</div>
            <div class="lab-subtitle">Calculate synchronizer resolution time and Mean-Time-Between-Failures (MTBF) across clock frequencies and process corners.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Frequency (MHz)</span><span class="ctrl-val" id="lat6_fclk_val">1000 MHz</span></div>
                    <input type="range" class="ctrl-slider" id="lat6_fclk" min="200" max="2000" step="100" value="1000" oninput="document.getElementById('lat6_fclk_val').innerText = this.value + ' MHz'; updateLab_latencyengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Synchronizer Flop Stages</span><span class="ctrl-val" id="lat6_stages_val">2 flops</span></div>
                    <input type="range" class="ctrl-slider" id="lat6_stages" min="1" max="3" step="1" value="2" oninput="document.getElementById('lat6_stages_val').innerText = this.value + ' flops'; updateLab_latencyengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Data Transition Rate (MHz)</span><span class="ctrl-val" id="lat6_fdata_val">50 MHz</span></div>
                    <input type="range" class="ctrl-slider" id="lat6_fdata" min="10" max="200" step="10" value="50" oninput="document.getElementById('lat6_fdata_val').innerText = this.value + ' MHz'; updateLab_latencyengineering_6();">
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
                <div class="ro-label">Latch Time Constant ($\tau_s$)</div>
                <div class="ro-val" id="lat6_tau">14.2 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Resolving Time ($T_{res}$)</div>
                <div class="ro-val" id="lat6_tres">920.0 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Synchronizer MTBF</div>
                <div class="ro-val" id="lat6_mtbf">1.4 × 10¹⁴ Years</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Clock Domain Crossing & Metastability Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l6_q1">
            <div class="quiz-q-text">What physical parameter dictates the exponential divergence rate (tau_s) of a latch resolving from metastability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q1', 0)">A) The ratio of node capacitance to transconductance (C_node / g_m) of the cross-coupled inverters</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q1', 1)">B) The thickness of the package lid</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q1', 2)">C) The speed of sound in copper interconnect</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q1', 3)">D) The number of metal layers on the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l6_q2">
            <div class="quiz-q-text">Why must multi-bit asynchronous FIFO pointers be converted to Gray code before synchronization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q2', 0)">A) Because Gray code guarantees that only one bit changes per clock cycle, preventing multi-bit race conditions and false intermediate states</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q2', 1)">B) Because Gray code compresses 64 bits into 32 bits</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q2', 2)">C) Because binary arithmetic is illegal in asynchronous logic</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q2', 3)">D) Because Gray code uses less static leakage power</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l6_q3">
            <div class="quiz-q-text">How does adding a third flip-flop stage to a 2-stage synchronizer impact MTBF?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q3', 0)">A) It adds an entire clock period T_clk to resolving time T_res, exponentially increasing MTBF by factors of millions or billions</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q3', 1)">B) It decreases MTBF because there are more transistors that can break</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q3', 2)">C) It has zero impact on MTBF</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l6_q3', 3)">D) It reduces the clock frequency by exactly 50%</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Metastability & Asynchronous Systems</h4>
            <p>Conferred for pioneering research in regenerative latch metastability dynamics, Fokker-Planck noise crossing, and high-reliability asynchronous CDC architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslat6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-PICOSECOND TIMING CLOSURE & EXASCALE WAVEFRONT SYSTEMS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Sub-Picosecond Timing Closure & Exascale Wavefront Systems</div>
            <div class="level-subtitle">Architect multi-gigahertz microprocessors, photonic clock distribution networks, variation-tolerant Razor speculative timing, and sub-cycle latency pipelines.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Razor Dynamic Timing Speculation & Error Resiliency</h3>
                <p>Traditional digital design enforces worst-case timing margins: chips must add 20% to 30% timing guardbands to account for worst-case temperature (125°C), lowest voltage (-10%), and slowest process corners (SS).</p>
                <p>The <strong>Razor</strong> architecture, pioneered by Ernst and Austin, eliminates margins by running the chip right past its critical path! A shadow latch clocked with delayed clock detects timing errors in real time and triggers pipeline replay. Chips run 30% faster or burn 40% less energy by operating at the edge of failure.</p>
                <ul>
                    <li><strong>Shadow Latch Comparison:</strong> XOR gate detects discrepancy between main flip-flop and delayed shadow latch.</li><li><strong>Zero-Margin Execution:</strong> Voltage is tuned dynamically until the timing error rate hits the optimal economic threshold.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Efficiency}: \eta = \frac{f_{\text{speculative}} \cdot (1 - \text{Penalty} \cdot \text{BER})}{P_{\text{dynamic}}(V_{\text{speculative}})}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Optical & Resonant Clock Distribution Networks</h3>
                <p>In monolithic AI processors consuming 800 watts, the clock distribution network alone consumes up to 35% of the total chip power and introduces tens of picoseconds of thermal skew across a 700 mm² reticle die.</p>
                <p>Distinguished fellows pioneer <strong>Resonant Clock Meshes</strong> using on-chip spiral inductors that oscillate energy back and forth with gate capacitance, reclaiming 80% of $CV^2f$ clock power. Furthermore, co-packaged silicon photonics distribute zero-jitter optical clock pulses directly to core clusters.</p>
                <ul>
                    <li><strong>LC Resonant Clocking:</strong> High-$Q$ on-chip tank circuits recover electrical energy each half-cycle.</li><li><strong>Photonic Clock Injection:</strong> Sub-picosecond optical waveguide clocking eliminates electrical metal RC skew.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q = \frac{\omega L_{\text{tank}}}{R_{\text{mesh}}} \quad\implies\quad P_{\text{resonant}} = \frac{P_{\text{conventional}}}{1 + Q^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>70-Year Latency Roadmap: From Relays to Quantum Ballistic Transport</h3>
                <p>Tracing latency across seven decades reveals humanity's conquest of time: from electromechanical relays switching in milliseconds ($10^{-3}\text{ s}$), to vacuum tubes in microseconds ($10^{-6}\text{ s}$), discrete bipolar transistors in nanoseconds ($10^{-9}\text{ s}$), and nanosheet FinFETs in picoseconds ($10^{-12}\text{ s}$).</p>
                <p>At the sub-1nm frontier, carrier transit time across a 5nm ballistic channel approaches the fundamental Heisenberg quantum limit: $\tau_{\text{quantum}} \approx \hbar / \Delta E \approx 10\text{ femtoseconds}$. Mastering latency is the perpetual engine of computing civilization.</p>
                <ul>
                    <li><strong>The Quantum Speed Limit:</strong> Ballistic carrier velocity $v_{\text{inj}} \approx 2 \times 10^7\text{ cm/s}$ sets fundamental transit limits.</li><li><strong>Unified Optimization:</strong> Latency engineering is the unified nexus of physics, material chemistry, graph algorithms, and computer architecture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{\text{transit}} = \frac{L_{\text{channel}}}{v_{\text{ballistic}}} \approx \frac{5 \times 10^{-7}\text{ cm}}{2 \times 10^7\text{ cm/s}} = 25\text{ fs}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Latency Lab 7</div>
            <div class="lab-title">Razor Speculative Timing & Resonant Clocking Explorer</div>
            <div class="lab-subtitle">Explore supply voltage scaling, timing error rate trade-offs, and resonant LC power recovery across ultra-high-frequency processor cores.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Core Voltage (V)</span><span class="ctrl-val" id="lat7_vdd_val">0.75 V</span></div>
                    <input type="range" class="ctrl-slider" id="lat7_vdd" min="0.5" max="1.1" step="0.05" value="0.75" oninput="document.getElementById('lat7_vdd_val').innerText = this.value + ' V'; updateLab_latencyengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Mesh Q-Factor</span><span class="ctrl-val" id="lat7_qfactor_val">6 Q</span></div>
                    <input type="range" class="ctrl-slider" id="lat7_qfactor" min="1" max="12" step="1" value="6" oninput="document.getElementById('lat7_qfactor_val').innerText = this.value + ' Q'; updateLab_latencyengineering_7();">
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
                <div class="ro-label">Timing Error Rate (BER)</div>
                <div class="ro-val" id="lat7_ber">1.2 × 10⁻⁵</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Clock Power Reduction</div>
                <div class="ro-val" id="lat7_clk_pwr">-85% Resonant Savings</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Throughput</div>
                <div class="ro-val" id="lat7_net_perf">3.85 GHz (Optimal Razor Zone)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Distinguished Fellow Laureate Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l7_q1">
            <div class="quiz-q-text">How does the Razor architecture achieve higher energy efficiency compared to traditional worst-case guardbanded designs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q1', 0)">A) It tunes voltage dynamically past the worst-case timing margin and uses shadow flip-flops to detect and replay occasional timing failures</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q1', 1)">B) It replaces all transistors with mechanical relays</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q1', 2)">C) It eliminates clock distribution buffers completely</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q1', 3)">D) It permanently locks the supply voltage to 0.1V</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l7_q2">
            <div class="quiz-q-text">In a resonant clock distribution network, how is electrical energy preserved across clock cycles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q2', 0)">A) On-chip inductors create an LC tank circuit with clock wiring capacitance, oscillating energy back and forth rather than dumping it to ground</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q2', 1)">B) Superconducting magnets freeze the clock wire</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q2', 2)">C) Piezoelectric crystals harvest acoustic sound from the fan</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q2', 3)">D) Solar panels embedded on the backside of the silicon wafer recharge the clock</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-latencyengineering_l7_q3">
            <div class="quiz-q-text">What sets the ultimate physical lower limit on electron transit time across a sub-nanometer transistor channel?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q3', 0)">A) The quantum ballistic injection velocity and channel length (tau = L / v_ballistic)</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q3', 1)">B) The rotational speed of the Earth</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q3', 2)">C) The atmospheric pressure inside the cleanroom</button>                <button class="quiz-option" onclick="checkQuiz('latencyengineering_l7_q3', 3)">D) The color of the solder mask on the printed circuit board</button>
            </div>
            <div class="quiz-explanation" id="exp-latencyengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Latency & Timing Closure Fellow</h4>
            <p>Conferred for lifetime technical contributions spanning 70 years of latency engineering: from Elmore delay formulations and logical effort to Razor speculative architectures and sub-picosecond timing closure.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfslat7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Latency & Timing Closure Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-LAT-L1-00000000-VERIFIED</div>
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
    "latencyengineering_l1_q1": {
        "correct": 0,
        "exp": "Correct! Timing slack represents the margin of safety between the actual arrival time of a signal and the required arrival time dictated by the clock period."
    },
    "latencyengineering_l1_q2": {
        "correct": 1,
        "exp": "Correct! A setup violation occurs when data fails to stabilize before the clock edge, leading to incorrect computation or metastability."
    },
    "latencyengineering_l1_q3": {
        "correct": 0,
        "exp": "Correct! Since resistance R is proportional to length L and capacitance C is proportional to L, the distributed delay is proportional to L \u00d7 L = L\u00b2."
    },
    "latencyengineering_l2_q1": {
        "correct": 0,
        "exp": "Correct! By definition, an inverter has a logical effort of g = 1. All other gates are normalized against it."
    },
    "latencyengineering_l2_q2": {
        "correct": 0,
        "exp": "Correct! P-type transistors use holes, which have roughly 2x-3x lower mobility than electrons in silicon. Stacking them in series severely increases resistance."
    },
    "latencyengineering_l2_q3": {
        "correct": 0,
        "exp": "Correct! Mathematically, solving d/df (N * f + N * p) yields an optimal stage effort of Euler's number e \u2248 2.71 without parasitics, and roughly 3.6 to 4.0 with realistic parasitic drain capacitance."
    },
    "latencyengineering_l3_q1": {
        "correct": 0,
        "exp": "Correct! Hold time check is: t_clk_q + t_logic,min >= t_hold + t_skew. Notice that T_clk does not appear in the equation at all!"
    },
    "latencyengineering_l3_q2": {
        "correct": 0,
        "exp": "Correct! Adding buffer cells increases t_logic,min, ensuring the launched data arrives safely after the destination register's hold window closes."
    },
    "latencyengineering_l3_q3": {
        "correct": 0,
        "exp": "Correct! Positive skew gives data more time to arrive (helping setup), but also keeps the hold window open longer while data is already racing forward (hurting hold)."
    },
    "latencyengineering_l4_q1": {
        "correct": 0,
        "exp": "Correct! Repeaters break the wire into N independent segments of length L/N. Since each segment delay is proportional to (L/N)\u00b2, the total delay is N \u00d7 (L/N)\u00b2 = L\u00b2/N, which scales linearly with total length L."
    },
    "latencyengineering_l4_q2": {
        "correct": 0,
        "exp": "Correct! R_ik is the resistance of the overlapping path from the driving source to the point where the paths to node i and node k diverge."
    },
    "latencyengineering_l4_q3": {
        "correct": 0,
        "exp": "Correct! Every repeater adds intrinsic transistor delay, consumes standard cell silicon area, and burns dynamic CV\u00b2f power."
    },
    "latencyengineering_l5_q1": {
        "correct": 0,
        "exp": "Correct! Because latches are transparent during an entire clock phase, a slow stage can borrow time into the transparent window of the next latch without causing a timing failure."
    },
    "latencyengineering_l5_q2": {
        "correct": 0,
        "exp": "Correct! Retiming moves registers across nodes, but the cycle register count is an invariant that ensures the mathematical sequence of outputs remains identical."
    },
    "latencyengineering_l5_q3": {
        "correct": 0,
        "exp": "Correct! Without false path constraints, physical synthesis tools will insert huge buffers and waste routing tracks attempting to optimize paths that never toggle during actual operation."
    },
    "latencyengineering_l6_q1": {
        "correct": 0,
        "exp": "Correct! In the small-signal linearized model of a cross-coupled inverter pair around V_mid, the positive feedback pole is at s = g_m / C_node, giving an exponential divergence time constant tau_s = C_node / g_m."
    },
    "latencyengineering_l6_q2": {
        "correct": 0,
        "exp": "Correct! If a binary counter transitions from 0111 to 1000, all 4 bits toggle simultaneously. Under asynchronous sampling, some bits will be sampled before others, yielding random phantom pointer values."
    },
    "latencyengineering_l6_q3": {
        "correct": 0,
        "exp": "Correct! Because MTBF scales as exp(T_res / tau_s), adding one additional clock cycle (e.g. 500 ps) when tau_s \u2248 15 ps increases MTBF by exp(500/15) \u2248 exp(33) \u2248 2 \u00d7 10\u00b9\u2074 times!"
    },
    "latencyengineering_l7_q1": {
        "correct": 0,
        "exp": "Correct! Traditional chips leave 20-30% voltage and frequency guardbands on the table for worst-case corners. Razor eliminates these guardbands by operating speculatively and recovering gracefully from rare timing errors."
    },
    "latencyengineering_l7_q2": {
        "correct": 0,
        "exp": "Correct! An LC tank circuit oscillates electrical energy between magnetic energy in inductors and electrostatic energy in gate capacitances, dissipating only resistive wire losses."
    },
    "latencyengineering_l7_q3": {
        "correct": 0,
        "exp": "Correct! When the channel is shorter than the mean free path of carrier scattering, transport becomes ballistic, and transit time is governed by the channel length divided by the Fermi injection velocity."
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
    }
}

// Certificate Data
var certData = {
    "1": {
        "title": "Latency Engineering Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the fundamentals of signal propagation delay, capacitive load charging, and clock period timing constraints."
    },
    "2": {
        "title": "Logical Effort Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrated competence in Sutherland's logical effort theory, fan-out delay normalization, and optimal inverter tapering."
    },
    "3": {
        "title": "Static Timing Analysis Engineer",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering setup and hold timing verification equations, clock skew budgets, and timing closure methodologies."
    },
    "4": {
        "title": "Bachelor of Timing & Interconnect Engineering",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous derivation of Elmore delay trees, distributed RC transmission models, and optimal repeater buffer insertion."
    },
    "5": {
        "title": "Master of Pipeline Architecture & Retiming",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for advanced expertise in Leiserson-Saxe retiming theory, level-sensitive latch time borrowing, and multicycle constraint closure."
    },
    "6": {
        "title": "Doctor of Metastability & Asynchronous Systems",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering research in regenerative latch metastability dynamics, Fokker-Planck noise crossing, and high-reliability asynchronous CDC architectures."
    },
    "7": {
        "title": "Distinguished Latency & Timing Closure Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime technical contributions spanning 70 years of latency engineering: from Elmore delay formulations and logical effort to Razor speculative architectures and sub-picosecond timing closure."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfslat' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-LAT-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_latencyengineering_1() {

                        var fo = parseFloat(document.getElementById('lat1_fanout').value);
                        var freq = parseFloat(document.getElementById('lat1_freq').value);
                        var t_clk = (1000.0 / freq).toFixed(1);
                        var t_gate = (12.0 + fo * 9.0).toFixed(1);
                        var logic_chain = parseFloat(t_gate) * 3 + 40.0;
                        var slack = (parseFloat(t_clk) - logic_chain).toFixed(1);
                        var status = parseFloat(slack) >= 0 ? "+" + slack + " ps (TIMING MET)" : slack + " ps (VIOLATION!)";
                        document.getElementById('lat1_tprop').innerText = t_gate + " ps";
                        document.getElementById('lat1_tclk').innerText = t_clk + " ps";
                        document.getElementById('lat1_slack').innerText = status;
                        
}
function updateLab_latencyengineering_2() {

                        var H = parseFloat(document.getElementById('lat2_load').value);
                        var N = parseInt(document.getElementById('lat2_stages').value);
                        var f_hat = Math.pow(H, 1.0 / N);
                        var p_tot = N * 1.0;
                        var d_tot = (N * f_hat + p_tot).toFixed(1);
                        var eval = (f_hat >= 3.2 && f_hat <= 4.5) ? "Near-Optimal (3.6-4x Sizing)" : (f_hat > 4.5 ? "Under-Buffered (Overloaded Gates)" : "Over-Buffered (Excess Parasitic Delay)");
                        document.getElementById('lat2_stage_effort').innerText = f_hat.toFixed(2);
                        document.getElementById('lat2_tot_delay').innerText = d_tot + " τ";
                        document.getElementById('lat2_eval').innerText = eval;
                        
}
function updateLab_latencyengineering_3() {

                        var freq = parseFloat(document.getElementById('lat3_freq').value);
                        var t_logic = parseFloat(document.getElementById('lat3_logic').value);
                        var skew = parseFloat(document.getElementById('lat3_skew').value);
                        var t_clk = 1000000.0 / freq; // ps
                        var t_clk_q = 45.0;
                        var t_setup = 40.0;
                        var t_hold = 25.0;
                        var setup_slack = t_clk + skew - (t_clk_q + t_logic + t_setup);
                        var min_logic = t_logic * 0.4;
                        var hold_slack = (t_clk_q + min_logic) - (t_hold + skew);
                        var pass = setup_slack >= 0 && hold_slack >= 0;
                        document.getElementById('lat3_setup_slack').innerText = (setup_slack >= 0 ? "+" : "") + setup_slack.toFixed(1) + " ps";
                        document.getElementById('lat3_hold_slack').innerText = (hold_slack >= 0 ? "+" : "") + hold_slack.toFixed(1) + " ps";
                        document.getElementById('lat3_status').innerText = pass ? "PASSED (Both Constraints Met)" : (setup_slack < 0 ? "FAILED (Setup Violation!)" : "FAILED (Hold Race Violation!)");
                        
}
function updateLab_latencyengineering_4() {

                        var L = parseFloat(document.getElementById('lat4_wire_len').value); // mm
                        var k = parseInt(document.getElementById('lat4_num_buf').value); // repeaters
                        var r = 0.25; // kOhm/mm
                        var c = 0.18; // pF/mm
                        var R0 = 1.2; // kOhm
                        var C0 = 0.003; // pF
                        // Unbuffered delay:
                        var t_unbuf = (R0 * c * L + 0.5 * r * c * L * L) * 1000.0; // ps
                        // Buffered delay with k repeaters (k+1 segments):
                        var segs = k + 1;
                        var l_seg = L / segs;
                        var t_seg = (R0 * c * l_seg + 0.5 * r * c * l_seg * l_seg + R0 * C0) * 1000.0;
                        var t_tot = k === 0 ? t_unbuf : (segs * t_seg);
                        var speedup = (t_unbuf / t_tot).toFixed(2);
                        document.getElementById('lat4_delay').innerText = t_tot.toFixed(1) + " ps";
                        document.getElementById('lat4_unbuffered').innerText = t_unbuf.toFixed(1) + " ps";
                        document.getElementById('lat4_speedup').innerText = speedup + "x Speedup";
                        
}
function updateLab_latencyengineering_5() {

                        var s1 = parseFloat(document.getElementById('lat5_stage1').value);
                        var s2 = parseFloat(document.getElementById('lat5_stage2').value);
                        var avg = (s1 + s2) / 2.0;
                        var t_borrow = Math.max(0, s1 - avg);
                        var t_clk_rigid = Math.max(s1, s2) + 40.0;
                        var t_clk_latch = avg + 40.0;
                        var gain = (((t_clk_rigid - t_clk_latch) / t_clk_rigid) * 100).toFixed(0);
                        document.getElementById('lat5_borrow').innerText = t_borrow.toFixed(1) + " ps";
                        document.getElementById('lat5_min_clk').innerText = t_clk_latch.toFixed(1) + " ps (" + (1000.0 / t_clk_latch).toFixed(2) + " GHz)";
                        document.getElementById('lat5_verdict').innerText = "+" + gain + "% Frequency via Borrowing";
                        
}
function updateLab_latencyengineering_6() {

                        var f_clk = parseFloat(document.getElementById('lat6_fclk').value); // MHz
                        var stages = parseInt(document.getElementById('lat6_stages').value);
                        var f_data = parseFloat(document.getElementById('lat6_fdata').value); // MHz
                        var tau_s = 14.2; // ps
                        var T_period = 1000000.0 / f_clk; // ps
                        var T_res = (stages - 1) * T_period + (T_period - 80.0);
                        var exponent = T_res / tau_s;
                        var T0 = 25.0; // ps
                        var mtbf_sec = 0;
                        if (exponent > 100) {
                            mtbf_sec = 1e20;
                        } else {
                            mtbf_sec = Math.exp(exponent) / (T0 * 1e-12 * (f_clk * 1e6) * (f_data * 1e6));
                        }
                        var mtbf_years = mtbf_sec / (3600 * 24 * 365.25);
                        var mtbf_str = "";
                        if (mtbf_years >= 1e9) mtbf_str = "> 1 Billion Years (SPACE-GRADE)";
                        else if (mtbf_years >= 1e3) mtbf_str = (mtbf_years).toExponential(2) + " Years (SAFE)";
                        else if (mtbf_years >= 1.0) mtbf_str = mtbf_years.toFixed(1) + " Years (MARGINAL)";
                        else mtbf_str = (mtbf_years * 365).toFixed(1) + " DAYS (CRITICAL DANGER!)";
                        document.getElementById('lat6_tau').innerText = tau_s + " ps";
                        document.getElementById('lat6_tres').innerText = T_res.toFixed(1) + " ps";
                        document.getElementById('lat6_mtbf').innerText = mtbf_str;
                        
}
function updateLab_latencyengineering_7() {

                        var vdd = parseFloat(document.getElementById('lat7_vdd').value);
                        var q = parseInt(document.getElementById('lat7_qfactor').value);
                        var raw_freq = (vdd / 0.8) * 3.6; // GHz
                        var ber = 0;
                        if (vdd < 0.65) ber = 1e-2 * Math.exp((0.65 - vdd) * 15);
                        else if (vdd < 0.80) ber = 1e-5 * Math.exp((0.80 - vdd) * 8);
                        else ber = 1e-9;
                        var clk_saving = Math.round((1.0 - (1.0 / (1.0 + q * 0.8))) * 100);
                        var effective_freq = (raw_freq * (1.0 - ber * 5.0)).toFixed(2);
                        document.getElementById('lat7_ber').innerText = ber < 1e-4 ? ber.toExponential(1) : ber.toFixed(3);
                        document.getElementById('lat7_clk_pwr').innerText = "-" + clk_saving + "% LC Power Reclaimed";
                        document.getElementById('lat7_net_perf').innerText = effective_freq + " GHz (Razor Operating Point)";
                        
}

// Initial setup on load
document.addEventListener('DOMContentLoaded', function() {
    renderMath();
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 10) {
            renderMath();
            if (typeof katex !== 'undefined' || mathRetries > 10) {
                clearInterval(mathInterval);
            }
        }
    }, 150);
    updateLab_latencyengineering_1();
    updateLab_latencyengineering_2();
    updateLab_latencyengineering_3();
    updateLab_latencyengineering_4();
    updateLab_latencyengineering_5();
    updateLab_latencyengineering_6();
    updateLab_latencyengineering_7();
    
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
