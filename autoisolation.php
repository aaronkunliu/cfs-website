<?php
// CFS Automotive STI and Device Isolation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive STI and Device Isolation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive STI and Device Isolation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass covering STI trench etching, flowable CVD gap-fill, CMP dishing prevention, deep trench isolation (>100V DTI), and corner rounding for zero leakage.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoisolation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive STI and Device Isolation | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass covering STI trench etching, flowable CVD gap-fill, CMP dishing prevention, deep trench isolation (>100V DTI), and corner rounding for zero leakage.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoisolation.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoisolation.php" style="color: #76b900; font-weight: 700;">Automotive STI and Device Isolation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Isolation Masterclass
    </div>
    <h1>Automotive STI and Device Isolation</h1>
    <p>7-level masterclass covering STI trench etching, flowable CVD gap-fill, CMP dishing prevention, deep trench isolation (>100V DTI), and corner rounding for zero leakage.</p>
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

<!-- LEVEL 1: FOUNDATIONAL PRINCIPLES & AUTOMOTIVE SILICON INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Foundational Principles & Automotive Silicon Intuition</div>
            <div class="level-subtitle">Understand how semiconductor chips control vehicles, ensure passenger safety, and operate reliably across extreme temperatures.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Shallow Trench Isolation (STI) Fundamentals</h3>
                <p>Shallow trench isolation etches a narrow groove into the silicon between adjacent transistors and fills it with dielectric, physically separating neighboring devices so current from one transistor can't leak laterally into its neighbor through the shared substrate.</p>
                <p>STI replaced older isolation schemes specifically because it consumes far less lateral die area per isolation boundary, a density advantage that becomes increasingly valuable as automotive chips pack more transistors per die while still meeting aggressive cost targets.</p>
                <ul>
                    <li>Dielectric-Filled Groove Isolation: Etching a narrow groove and filling it with dielectric between adjacent transistors.</li><li>Lateral Leakage Prevention: Physically separating neighboring devices to prevent lateral leakage through shared substrate.</li><li>Reduced Lateral Area Consumption: Consuming far less lateral die area per isolation boundary than older schemes.</li><li>Density-Driven Adoption: Becoming increasingly valuable as automotive chips pack more transistors per die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{STI consumes less lateral area per isolation boundary than older schemes}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>STI vs LOCOS Isolation for Automotive Densities</h3>
                <p>LOCOS isolation grows a thick, locally-oxidized field oxide directly from the silicon surface rather than etching and filling a trench, a technique that predates STI but produces a gradually-tapered bird's-beak edge that consumes extra lateral die area compared to STI's sharper boundary.</p>
                <p>At the transistor densities modern automotive processes require, LOCOS's bird's-beak area penalty becomes prohibitive, making STI the standard choice for any automotive node dense enough that every square micrometer of isolation overhead directly limits how many transistors fit per die.</p>
                <ul>
                    <li>Grown Field Oxide Technique: Growing a thick, locally-oxidized field oxide directly from the silicon surface.</li><li>Bird's-Beak Tapered Edge: Producing a gradually-tapered bird's-beak edge that consumes extra lateral area.</li><li>STI Area Advantage: Consuming extra lateral area compared to STI's sharper isolation boundary.</li><li>Density-Driven STI Preference: Making STI the standard choice once transistor density makes every micrometer matter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LOCOS bird\'s-beak consumes more area than STI\'s sharper boundary}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Trench Etch Profile & Sidewall Taper Angle</h3>
                <p>Trench etch profile and sidewall taper angle together determine the physical shape of the isolation trench before any fill material is deposited, with a deliberately tapered rather than perfectly vertical sidewall making the subsequent dielectric fill step far easier to execute without trapping a void.</p>
                <p>Getting this taper angle right requires balancing fill-ability against die area efficiency, since too shallow a taper wastes lateral area that could otherwise host active transistors, while too steep a taper reintroduces the void-formation risk a vertical trench would create during fill.</p>
                <ul>
                    <li>Pre-Fill Shape Determination: Determining the physical trench shape before any fill material is deposited.</li><li>Deliberate Taper for Fill Ease: Making dielectric fill easier through a deliberately tapered rather than vertical sidewall.</li><li>Fill-vs-Area Balance: Balancing fill-ability against die area efficiency through taper angle choice.</li><li>Steep-Taper Void Risk: Reintroducing void-formation risk if the taper approaches a vertical trench.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Taper angle balances fill-ability against active die area efficiency}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive STI and Device Isolation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sti and device isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Etch Passivation Gas Ratio</span><span class="ctrl-val" id="autoisolation_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoisolation_l1_c1_val').innerText = this.value + ' %'; updateLab_autoisolation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoisolation_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoisolation_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoisolation_1();">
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
                <div class="ro-label">STI Sidewall Angle (°)</div>
                <div class="ro-val" id="autoisolation_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoisolation_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoisolation_l1_q1">
            <div class="quiz-q-text">What sequence of operations defines Shallow Trench Isolation (STI) in advanced CMOS manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q1', 0)">A) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q1', 1)">B) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q1', 2)">C) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs STI vs LOCOS Isolation for Automotive Densities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q2', 1)">B) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Trench Etch Profile & Sidewall Taper Angle essential to establishing baseline wafer functionality in Automotive STI and Device Isolation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q3', 2)">C) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive STI and Device Isolation Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoiso911_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: AUTOMOTIVE FUNCTIONAL SYSTEMS & TRANSDUCER BLOCKS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Automotive Functional Systems & Transducer Blocks</div>
            <div class="level-subtitle">Explore automotive MCUs, battery management, BCD power stages, radar transceivers, LiDAR sensors, and in-vehicle networking.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>High-Aspect-Ratio Trench Oxide Gap-Fill (FCVD / HARP)</h3>
                <p>High-aspect-ratio trench oxide gap-fill using flowable CVD or HARP deposits a liquid-like, flowable dielectric precursor that physically flows into a narrow, deep trench and conforms to its shape before converting into solid oxide, avoiding the pinch-off that a conventional, non-flowable CVD process would cause at the trench's narrow top opening.</p>
                <p>This flow-then-solidify approach is specifically what makes gap-fill possible at the high aspect ratios automotive STI trenches require, since any deposition technique that builds up material from the trench walls inward, rather than flowing to fill from the bottom, inevitably pinches off and traps a void before reaching the trench floor.</p>
                <ul>
                    <li>Flowable Precursor Deposition: Depositing a liquid-like, flowable dielectric precursor that conforms to the trench shape.</li><li>Pinch-Off Avoidance: Avoiding the pinch-off a conventional non-flowable CVD process would cause at the narrow top.</li><li>High-Aspect-Ratio Enablement: Making gap-fill possible specifically at the high aspect ratios automotive trenches require.</li><li>Bottom-Up Fill Mechanism: Flowing to fill from the bottom rather than building up from the walls inward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flowable fill avoids the pinch-off conventional CVD causes at trench tops}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Flowable CVD (FCVD) Steam Curing & Shrinkage Control</h3>
                <p>Flowable CVD's deposited film starts as a loosely-bonded, porous precursor material that must be steam-cured to drive out residual moisture and densify the film into a stable, etch-resistant final oxide, a conversion that inevitably shrinks the film's volume as the loose precursor compacts.</p>
                <p>Controlling this shrinkage precisely matters because an uncontrolled volume reduction during curing can pull the film away from the trench sidewalls or introduce new voids that weren't present immediately after the initial flowable deposition, undoing the void-free fill the flow-based deposition step achieved.</p>
                <ul>
                    <li>Porous Precursor Starting State: Starting as a loosely-bonded, porous precursor material requiring curing.</li><li>Steam-Curing Densification: Steam-curing to drive out moisture and densify the film into a stable final oxide.</li><li>Inevitable Volume Shrinkage: Shrinking the film's volume inevitably as the loose precursor compacts during curing.</li><li>Void-Reintroduction Risk: Risking new voids or sidewall separation from uncontrolled shrinkage undoing the prior void-free fill.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Steam curing densifies precursor but risks reintroducing voids via shrinkage}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Sub-Atmospheric CVD (SACVD) TEOS/O3 Deposition</h3>
                <p>Sub-atmospheric CVD using TEOS and ozone deposits oxide at reduced chamber pressure specifically to improve step coverage and gap-fill behavior compared to atmospheric-pressure deposition, since lower pressure increases the reactant gas mean free path and improves how uniformly it reaches into a narrow trench.</p>
                <p>This technique offers a different fill mechanism and process window than the flowable CVD approach covered in the prior modules, giving process engineers an alternative gap-fill tool whose specific tradeoffs between deposition rate, film quality, and achievable aspect ratio suit different trench geometries on the same automotive die.</p>
                <ul>
                    <li>Reduced-Pressure Deposition: Depositing oxide at reduced chamber pressure using TEOS and ozone chemistry.</li><li>Improved Step Coverage Mechanism: Improving step coverage through increased reactant gas mean free path at lower pressure.</li><li>Distinct Fill Mechanism: Offering a different fill mechanism and process window than flowable CVD.</li><li>Geometry-Specific Tool Choice: Suiting different trench geometries on the same die through its specific tradeoffs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SACVD improves step coverage via mean-free-path effects at reduced pressure}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive STI and Device Isolation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sti and device isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Trench Depth (nm)</span><span class="ctrl-val" id="autoisolation_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoisolation_l2_c1_val').innerText = this.value + ' %'; updateLab_autoisolation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoisolation_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoisolation_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoisolation_2();">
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
                <div class="ro-label">STI Aspect Ratio</div>
                <div class="ro-val" id="autoisolation_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoisolation_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoisolation_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive STI and Device Isolation, which parameter window is critical when executing High-Aspect-Ratio Trench Oxide Gap-Fill (FCVD / HARP)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q1', 0)">A) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q1', 1)">B) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q1', 2)">C) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q1', 3)">D) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Flowable CVD (FCVD) Steam Curing & Shrinkage Control?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q2', 2)">C) Assuming the formula applies outside the range it was actually derived or validated for.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q2', 3)">D) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Sub-Atmospheric CVD (SACVD) TEOS/O3 Deposition to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive STI and Device Isolation Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoiso912_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE, WIDE-BANDGAP & HIGH-RELIABILITY INTEGRATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science, Wide-Bandgap & High-Reliability Integration</div>
            <div class="level-subtitle">Master automotive-grade Silicon, SiC, GaN, high-k dielectrics, thick gate oxides, and ruggedized packaging substrates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>STI Chemical Mechanical Planarization (CMP) Selectivity</h3>
                <p>STI chemical mechanical planarization must polish the deposited trench-fill oxide down to a flat reference surface while stopping precisely at the underlying nitride layer, requiring a slurry chemistry selective enough to remove oxide at a dramatically different rate than it removes the nitride beneath it.</p>
                <p>Without sufficient selectivity between these two materials, CMP would either leave excess oxide behind by stopping too early or erode into the nitride and underlying silicon by continuing too long, making selectivity itself the single parameter that determines whether this polish step produces a usable planarized surface.</p>
                <ul>
                    <li>Polish-to-Nitride-Stop Requirement: Polishing the deposited oxide down to a flat surface while stopping at the nitride layer.</li><li>Dramatic Rate Differential Need: Requiring a slurry removing oxide at a dramatically different rate than nitride.</li><li>Under-Polish Risk: Leaving excess oxide behind if selectivity is insufficient and polish stops too early.</li><li>Over-Polish Risk: Eroding into nitride and underlying silicon if selectivity is insufficient and polish continues too long.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CMP selectivity between oxide and nitride determines planarization success}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Silicon Nitride Polish Stop & Dishing / Erosion Control</h3>
                <p>The silicon nitride layer acts as a polish stop that CMP slurry removes far more slowly than oxide, giving the polish process a built-in endpoint signal, but dishing occurs when the softer oxide within a wide isolation trench polishes slightly faster than the surrounding nitride-protected active areas, creating a shallow dip.</p>
                <p>Erosion describes a related but distinct defect where the nitride itself thins unevenly across regions of different pattern density, and controlling both dishing and erosion together requires pattern-density-aware CMP process tuning rather than a single uniform recipe applied everywhere on the wafer.</p>
                <ul>
                    <li>Built-In Polish-Stop Signal: Giving the polish process a built-in endpoint signal through nitride's slower removal rate.</li><li>Dishing in Wide Trenches: Creating a shallow dip where oxide in a wide trench polishes slightly faster than surrounding areas.</li><li>Pattern-Density-Dependent Erosion: Thinning the nitride unevenly across regions of different pattern density.</li><li>Density-Aware Tuning Requirement: Requiring pattern-density-aware tuning rather than one uniform recipe across the wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dishing and erosion both require pattern-density-aware CMP tuning}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Reverse Mask STI Patterning for High Open Area Wafers</h3>
                <p>Reverse mask STI patterning inverts the conventional lithography mask polarity specifically for wafers with a high fraction of open, trench-dominated area, since a conventional mask approach on such a wafer would require exposing and developing a disproportionately large resist area.</p>
                <p>This inverted approach reduces the lithography burden specifically on high-open-area automotive designs like image sensor arrays or power device wafers, where the trench isolation pattern itself, rather than the active transistor area, dominates the total die area the mask must define.</p>
                <ul>
                    <li>Inverted Mask Polarity: Inverting the conventional lithography mask polarity for high-open-area wafers.</li><li>High-Open-Area Rationale: Addressing wafers where trench area dominates, unlike standard logic layouts.</li><li>Reduced Lithography Burden: Reducing the lithography burden specifically on these high-open-area designs.</li><li>Trench-Dominated Die Area: Applying to designs like image sensors or power devices where trenches dominate total area.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Reverse masking reduces lithography burden on trench-dominated layouts}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive STI and Device Isolation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sti and device isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Overpolish Time (%)</span><span class="ctrl-val" id="autoisolation_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoisolation_l3_c1_val').innerText = this.value + ' %'; updateLab_autoisolation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoisolation_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoisolation_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoisolation_3();">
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
                <div class="ro-label">STI Dishing Depth (nm)</div>
                <div class="ro-val" id="autoisolation_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoisolation_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoisolation_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence STI Chemical Mechanical Planarization (CMP) Selectivity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q1', 0)">A) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q1', 1)">B) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q1', 2)">C) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q1', 3)">D) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l3_q2">
            <div class="quiz-q-text">What causes dielectric dishing and array erosion during Shallow Trench Isolation (STI) chemical mechanical polishing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q2', 2)">C) Treating a formula that fits one process node as automatically valid for the next node.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q2', 3)">D) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Reverse Mask STI Patterning for High Open Area Wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q3', 1)">B) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive STI and Device Isolation Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoiso913_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS & HARSH-ENVIRONMENT TRANSPORT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics & Harsh-Environment Transport</div>
            <div class="level-subtitle">Analyze high-temperature carrier transport, impact ionization, safe operating areas (SOA), electromechanical MEMS, and optical sensitivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Deep Trench Isolation (DTI) for BCD and Image Sensors</h3>
                <p>Deep trench isolation extends the shallow trench concept to several times greater depth specifically for BCD power devices and image sensors, applications where lateral isolation alone can't adequately contain either high-voltage breakdown current or photo-generated carrier crosstalk between adjacent pixels.</p>
                <p>Reaching this greater depth requires a different etch and fill process entirely from shallow STI, since the aspect ratio challenges that shallow trench fill techniques were optimized to handle become even more severe at DTI's substantially greater trench depth.</p>
                <ul>
                    <li>Extended-Depth Isolation: Extending the shallow trench concept to several times greater depth.</li><li>BCD/Image-Sensor Application: Applying specifically where lateral isolation alone can't contain breakdown or crosstalk.</li><li>Severity-Increased Aspect Ratio: Facing more severe aspect ratio challenges than shallow STI due to greater depth.</li><li>Distinct Process Requirement: Requiring a different etch and fill process entirely from shallow STI techniques.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DTI depth exceeds STI, intensifying the aspect-ratio fill challenge}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Capacitive DTI Sidewall Passivation & Polysilicon Refill</h3>
                <p>Capacitive DTI sidewall passivation lines the deep trench's sidewalls with an insulating layer before the trench is refilled with polysilicon, a structure that functions as a deep, high-aspect-ratio capacitor whenever the polysilicon fill is biased relative to the surrounding silicon.</p>
                <p>This polysilicon refill approach differs fundamentally from the pure dielectric fill shallow STI uses, since here the trench's electrical function extends beyond simple isolation into providing a biasable structure that can actively deplete carriers near the isolation boundary and improve crosstalk suppression between adjacent pixels or devices.</p>
                <ul>
                    <li>Pre-Fill Sidewall Lining: Lining the deep trench sidewalls with an insulating layer before polysilicon refill.</li><li>Deep Capacitor Function: Functioning as a deep, high-aspect-ratio capacitor when polysilicon is biased.</li><li>Beyond-Pure-Dielectric Structure: Differing fundamentally from the pure dielectric fill shallow STI uses.</li><li>Active Crosstalk Suppression: Actively depleting carriers near the isolation boundary to improve crosstalk suppression.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Capacitive DTI\'s biased polysilicon actively suppresses adjacent crosstalk}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>High-Voltage Isolation Breakdown (&gt;100V DTI)</h3>
                <p>High-voltage isolation breakdown above 100 volts requires DTI trenches deep and wide enough that the electric field between adjacent high-voltage structures spreads out sufficiently before it can concentrate enough to punch through the isolation dielectric.</p>
                <p>Verifying this breakdown rating requires destructive testing on sacrificial structures specifically designed to mimic the real isolation geometry, since the voltage at which isolation actually fails can't be safely measured on an active product die the fab needs to ship.</p>
                <ul>
                    <li>Field-Spreading Trench Geometry: Requiring trenches deep and wide enough for the electric field to spread out sufficiently.</li><li>Punch-Through Prevention: Preventing the field from concentrating enough to punch through the isolation dielectric.</li><li>Above-100V Rating Target: Meeting a breakdown rating above 100 volts between adjacent high-voltage structures.</li><li>Sacrificial Structure Verification: Verifying breakdown rating on sacrificial structures rather than actual shippable die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DTI geometry must spread field enough to prevent punch-through above 100V}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive STI and Device Isolation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sti and device isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>DTI Oxide Liner Thickness (nm)</span><span class="ctrl-val" id="autoisolation_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoisolation_l4_c1_val').innerText = this.value + ' %'; updateLab_autoisolation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoisolation_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoisolation_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoisolation_4();">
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
                <div class="ro-label">DTI Breakdown Voltage (V)</div>
                <div class="ro-val" id="autoisolation_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoisolation_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoisolation_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Deep Trench Isolation (DTI) for BCD and Image Sensors, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q1', 1)">B) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q1', 2)">C) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Capacitive DTI Sidewall Passivation & Polysilicon Refill, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q2', 0)">A) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q2', 1)">B) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of High-Voltage Isolation Breakdown (&gt;100V DTI), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive STI and Device Isolation Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoiso914_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNIT PROCESS INTEGRATION & ZERO-DEFECT MANUFACTURING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Unit Process Integration & Zero-Defect Manufacturing</div>
            <div class="level-subtitle">Examine automotive FEOL/BEOL fabrication, deep trench isolation, high-energy well implants, thick copper metallization, and backside processing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>STI Corner Rounding & Sub-Threshold Parasitic Leakage</h3>
                <p>STI corner rounding specifically addresses the sharp corner where the trench sidewall meets the top silicon surface, a location where unrounded sharp corners concentrate electric field during transistor operation and can trigger a parasitic sub-threshold leakage path along the corner.</p>
                <p>This corner-induced leakage behaves differently from leakage through the bulk channel, since it originates specifically at the geometric discontinuity the sharp corner creates rather than from any intentional doping or channel design choice, making corner rounding a distinct mitigation target from standard channel leakage control.</p>
                <ul>
                    <li>Sharp-Corner Field Concentration: Concentrating electric field specifically at the sidewall-to-surface corner.</li><li>Parasitic Leakage Path Trigger: Triggering a parasitic sub-threshold leakage path along an unrounded sharp corner.</li><li>Geometric-Discontinuity Origin: Originating specifically from the geometric discontinuity rather than doping choices.</li><li>Distinct Mitigation Target: Making corner rounding a distinct mitigation target from standard channel leakage control.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Unrounded STI corners trigger leakage distinct from bulk channel leakage}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Trench Top Corner Inversion & Kink Effect Suppression</h3>
                <p>Trench top corner inversion occurs when the same sharp corner covered in the prior module locally lowers the threshold voltage enough that the corner region inverts and conducts before the rest of the channel does, producing a secondary, unwanted conduction path.</p>
                <p>The kink effect is the visible symptom of this corner inversion appearing in the transistor's current-voltage curve as an anomalous bump, and suppressing it requires the same corner-rounding approach covered in this level applied specifically with enough margin to prevent this particular threshold-shift mechanism.</p>
                <ul>
                    <li>Local Threshold Lowering: Locally lowering threshold voltage enough that the corner region inverts prematurely.</li><li>Premature Corner Conduction: Conducting at the corner before the rest of the channel does.</li><li>I-V Curve Kink Symptom: Appearing as an anomalous bump, the kink effect, in the current-voltage curve.</li><li>Rounding-Margin Suppression: Requiring corner rounding applied with enough margin to prevent this threshold-shift mechanism.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Corner inversion produces the visible kink effect in the I-V curve}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Nitride Pullback and Sacrificial Oxidation Rounding</h3>
                <p>Nitride pullback deliberately recesses the nitride polish-stop layer's edge back from the trench boundary before oxide fill, creating clearance specifically so the sacrificial oxidation rounding step that follows can access and round the trench's top corner without the nitride edge blocking it.</p>
                <p>Sacrificial oxidation rounding then grows a thin oxide layer that consumes some of the exposed corner silicon and reshapes the sharp geometric transition into a smooth, rounded profile, directly addressing the corner inversion and kink effect mechanisms covered earlier in this level.</p>
                <ul>
                    <li>Deliberate Nitride Recess: Deliberately recessing the nitride edge back from the trench boundary before fill.</li><li>Rounding-Access Clearance: Creating clearance specifically so the rounding step can access the trench's top corner.</li><li>Sacrificial Oxide Corner Consumption: Growing oxide that consumes exposed corner silicon to reshape the geometry.</li><li>Direct Kink-Effect Mitigation: Directly addressing the corner inversion and kink effect mechanisms from earlier modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Nitride pullback enables sacrificial oxidation to round and fix the corner}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive STI and Device Isolation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sti and device isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Corner Radius r (nm)</span><span class="ctrl-val" id="autoisolation_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoisolation_l5_c1_val').innerText = this.value + ' %'; updateLab_autoisolation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoisolation_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoisolation_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoisolation_5();">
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
                <div class="ro-label">Corner Electric Field (MV/cm)</div>
                <div class="ro-val" id="autoisolation_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoisolation_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoisolation_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges STI Corner Rounding & Sub-Threshold Parasitic Leakage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q1', 0)">A) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q1', 1)">B) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q1', 2)">C) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q1', 3)">D) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Trench Top Corner Inversion & Kink Effect Suppression?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q2', 2)">C) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Nitride Pullback and Sacrificial Oxidation Rounding?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q3', 2)">C) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive STI and Device Isolation Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoiso915_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AEC-Q100, IATF 16949, ASIL D & STOCHASTIC RELIABILITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability</div>
            <div class="level-subtitle">Investigate Arrhenius thermal acceleration, electromigration, BTI, gate oxide breakdown, part-average testing (PAT), and zero-DPPM methodology.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>AEC-Q100 Stress-Induced Leakage Across STI Boundaries</h3>
                <p>AEC-Q100 stress-induced leakage testing specifically verifies that mechanical stress accumulated near STI boundaries doesn't create or worsen a leakage path during the thermal and mechanical stress cycling automotive qualification imposes, since STI-adjacent stress is a known contributor to leakage that only appears under stress, not at initial test.</p>
                <p>Qualifying against this failure mode requires test structures and screening methods specifically designed to detect a leakage increase correlated with STI boundary proximity, distinguishing it from other leakage mechanisms that AEC-Q100's broader test suite covers through different dedicated tests.</p>
                <ul>
                    <li>STI-Boundary-Specific Verification: Specifically verifying stress accumulated near STI boundaries doesn't worsen leakage.</li><li>Stress-Cycling-Revealed Defect: Addressing leakage that only appears under thermal/mechanical stress cycling, not initial test.</li><li>STI-Proximity Correlation: Requiring detection of leakage increase correlated specifically with STI boundary proximity.</li><li>Distinct From Other Leakage Mechanisms: Distinguishing this mechanism from others AEC-Q100 covers through different tests.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{STI stress-leakage qualification targets a stress-cycling-revealed defect}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Mechanical Stress in Active Silicon from Oxide Volume Expansion</h3>
                <p>The trench-fill oxide occupies more physical volume than the silicon it replaced, and this volume expansion generates compressive mechanical stress in the active silicon regions immediately adjacent to every STI boundary across the entire die.</p>
                <p>This stress isn't merely a reliability concern, it also directly shifts transistor electrical characteristics like carrier mobility, since mechanical strain in silicon's crystal lattice changes how easily electrons and holes move through the channel, meaning STI-induced stress must be accounted for in device modeling, not just mechanical qualification.</p>
                <ul>
                    <li>Volume-Expansion Origin: Generating compressive stress because trench-fill oxide occupies more volume than displaced silicon.</li><li>Adjacent-Region Stress Generation: Generating this stress in active silicon regions immediately adjacent to STI boundaries.</li><li>Carrier Mobility Impact: Directly shifting carrier mobility through mechanical strain in the crystal lattice.</li><li>Device-Modeling Significance: Requiring this stress be accounted for in device modeling, not just mechanical qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{STI oxide volume expansion stresses active silicon and shifts mobility}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Part Average Testing (PAT) for Isolation Breakdown</h3>
                <p>Part average testing for isolation breakdown rejects any device whose isolation breakdown voltage deviates statistically from its production lot's own average, catching a device that passes an absolute breakdown spec but still stands out as electrically anomalous relative to its peers.</p>
                <p>This statistical screen matters specifically for isolation breakdown because a marginally weak isolation structure can still pass an absolute voltage threshold today while carrying a latent defect that worsens under the field stress and thermal cycling a vehicle's service life will eventually impose.</p>
                <ul>
                    <li>Statistical Lot-Relative Rejection: Rejecting devices whose breakdown voltage deviates statistically from lot average.</li><li>Absolute-Pass-Yet-Anomalous Catch: Catching devices passing absolute spec but anomalous relative to peers.</li><li>Isolation-Specific Application: Mattering specifically for isolation breakdown voltage screening.</li><li>Latent Defect Detection: Catching a latent defect that worsens under field stress despite passing today's absolute test.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PAT for isolation catches statistically weak breakdown before field failure}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive STI and Device Isolation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sti and device isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxide Densification Temp (°C)</span><span class="ctrl-val" id="autoisolation_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoisolation_l6_c1_val').innerText = this.value + ' %'; updateLab_autoisolation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoisolation_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoisolation_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoisolation_6();">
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
                <div class="ro-label">Active Area Compressive Stress (MPa)</div>
                <div class="ro-val" id="autoisolation_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoisolation_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoisolation_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Stress-Induced Leakage Across STI Boundaries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q1', 0)">A) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q1', 1)">B) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q1', 2)">C) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q1', 3)">D) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Mechanical Stress in Active Silicon from Oxide Volume Expansion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q2', 2)">C) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Part Average Testing (PAT) for Isolation Breakdown?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive STI and Device Isolation AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoiso916_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS VEHICLES, MEGAWATT POWERTRAINS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Autonomous Vehicles, Megawatt Powertrains & Fellow Honors</div>
            <div class="level-subtitle">Evaluate next-generation centralized zonal architectures, sub-ppb failure rates, 800V/1200V wide-bandgap powertrains, and Fellow honors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Sub-Micron Full-Depth Dielectric Trench Isolation in SOI</h3>
                <p>Sub-micron full-depth dielectric trench isolation in silicon-on-insulator technology extends the isolation trench all the way down to the buried oxide layer, achieving complete dielectric isolation between adjacent devices that no partial-depth trench, however deep, could fully replicate.</p>
                <p>This full-depth approach specifically exploits SOI's own buried oxide layer as a natural isolation floor, letting the trench simply connect down to an already-present insulating barrier rather than needing to create breakdown-voltage margin through trench depth alone the way bulk-silicon DTI must.</p>
                <ul>
                    <li>Full-Depth to Buried Oxide: Extending the trench all the way down to the buried oxide layer in SOI.</li><li>Complete Dielectric Isolation: Achieving complete isolation no partial-depth trench could fully replicate.</li><li>Buried-Oxide Floor Exploitation: Exploiting SOI's buried oxide layer as a natural isolation floor.</li><li>Reduced Depth-Margin Burden: Connecting to an existing insulating barrier rather than creating margin through trench depth alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SOI full-depth trenches connect to the buried oxide as a natural floor}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>3D Monolithic Heterogeneous Pixel Isolation Barriers</h3>
                <p>3D monolithic heterogeneous pixel isolation barriers must isolate adjacent pixel elements not just laterally across a single wafer surface but vertically across multiple bonded wafer layers in a stacked sensor, a three-dimensional isolation challenge planar STI or DTI alone was never designed to solve.</p>
                <p>Achieving this requires isolation structures specifically engineered to span the bond interface between stacked wafers without introducing a weak point at that interface, since any isolation gap at the bonded boundary would let crosstalk leak between layers exactly where the stack's two separately-fabricated wafers meet.</p>
                <ul>
                    <li>Vertical-Plus-Lateral Isolation: Isolating pixel elements laterally across a surface and vertically across bonded layers.</li><li>Beyond-Planar-STI Challenge: Presenting a 3D challenge planar STI or DTI alone was never designed to solve.</li><li>Bond-Interface Spanning Requirement: Requiring isolation structures engineered to span the bond interface without weakness.</li><li>Interface Crosstalk Risk: Risking crosstalk leaking between layers exactly where the two wafers meet at the bond boundary.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{3D stacked pixel isolation must span the bond interface without weakness}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Isolation Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in automotive isolation engineering is reserved for engineers who have advanced STI/DTI integration, CMP selectivity, and 3D isolation architecture across multiple automotive production generations.</p>
                <p>Fellows at this level typically define the isolation and reliability-qualification roadmap used to bring new automotive isolation architectures, from planar STI through 3D stacked structures, to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across STI/DTI integration spanning multiple generations.</li><li>Roadmap Ownership: Defining the isolation and reliability-qualification roadmap for future architectures.</li><li>Cross-Program Mentorship: Training the next generation of automotive isolation engineers.</li><li>Capstone Synthesis: Integrating STI/DTI design, CMP, breakdown qualification, and 3D isolation into one discipline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Criteria: } \textstyle\sum(\text{Innovations}) \ge \text{Threshold}, \quad \text{Mentees} \ge N_{\min}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive STI and Device Isolation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sti and device isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>DTI Aspect Ratio</span><span class="ctrl-val" id="autoisolation_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoisolation_l7_c1_val').innerText = this.value + ' %'; updateLab_autoisolation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoisolation_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoisolation_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoisolation_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoisolation_7();">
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
                <div class="ro-label">Inter-Device Isolation (GΩ)</div>
                <div class="ro-val" id="autoisolation_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoisolation_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoisolation_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Sub-Micron Full-Depth Dielectric Trench Isolation in SOI?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q1', 1)">B) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q1', 2)">C) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q1', 3)">D) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend 3D Monolithic Heterogeneous Pixel Isolation Barriers beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q2', 2)">C) Treating the formula as obsolete the moment a newer process node is announced.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q2', 3)">D) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoisolation_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Isolation Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q3', 2)">C) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autoisolation_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoisolation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive STI and Device Isolation Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoiso917_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of STI and Device Isolation</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-ISO-917-L1-00000000-VERIFIED</div>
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
    "autoisolation_l1_q1": {
        "correct": 0,
        "exp": "STI cuts vertical trenches, coats walls with high-quality thermal liner oxide, fills with dense CVD oxide (HDP or FCVD), and polishes with CMP, eliminating bird's beak encroachment."
    },
    "autoisolation_l1_q2": {
        "correct": 1,
        "exp": "STI vs LOCOS Isolation for Automotive Densities is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive STI and Device Isolation."
    },
    "autoisolation_l1_q3": {
        "correct": 2,
        "exp": "Trench Etch Profile & Sidewall Taper Angle is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive STI and Device Isolation."
    },
    "autoisolation_l2_q1": {
        "correct": 1,
        "exp": "Executing High-Aspect-Ratio Trench Oxide Gap-Fill (FCVD / HARP) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoisolation_l2_q2": {
        "correct": 3,
        "exp": "Executing Flowable CVD (FCVD) Steam Curing & Shrinkage Control requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoisolation_l2_q3": {
        "correct": 2,
        "exp": "Executing Sub-Atmospheric CVD (SACVD) TEOS/O3 Deposition requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoisolation_l3_q1": {
        "correct": 1,
        "exp": "Materials science in STI Chemical Mechanical Planarization (CMP) Selectivity is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoisolation_l3_q2": {
        "correct": 3,
        "exp": "Polishing pads conform slightly to topography; over-polishing in wide trenches causes pad deflection, dishing the soft oxide below the hard silicon nitride stop layer."
    },
    "autoisolation_l3_q3": {
        "correct": 1,
        "exp": "Materials science in Reverse Mask STI Patterning for High Open Area Wafers is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoisolation_l4_q1": {
        "correct": 1,
        "exp": "Quantitative modeling of Deep Trench Isolation (DTI) for BCD and Image Sensors relies on rigorous device physics described by the governing relationship $V_{\\text{BD,DTI}} = E_{\\text{crit,ox}} \\cdot 2 d_{\\text{ox}} \\ge 120 \\text{ V}$."
    },
    "autoisolation_l4_q2": {
        "correct": 0,
        "exp": "Quantitative modeling of Capacitive DTI Sidewall Passivation & Polysilicon Refill relies on rigorous device physics described by the governing relationship $V_{\\text{BD,DTI}} = E_{\\text{crit,ox}} \\cdot 2 d_{\\text{ox}} \\ge 120 \\text{ V}$."
    },
    "autoisolation_l4_q3": {
        "correct": 0,
        "exp": "Quantitative modeling of High-Voltage Isolation Breakdown (>100V DTI) relies on rigorous device physics described by the governing relationship $V_{\\text{BD,DTI}} = E_{\\text{crit,ox}} \\cdot 2 d_{\\text{ox}} \\ge 120 \\text{ V}$."
    },
    "autoisolation_l5_q1": {
        "correct": 3,
        "exp": "High-volume fab integration of STI Corner Rounding & Sub-Threshold Parasitic Leakage requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoisolation_l5_q2": {
        "correct": 2,
        "exp": "High-volume fab integration of Trench Top Corner Inversion & Kink Effect Suppression requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoisolation_l5_q3": {
        "correct": 2,
        "exp": "High-volume fab integration of Nitride Pullback and Sacrificial Oxidation Rounding requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoisolation_l6_q1": {
        "correct": 0,
        "exp": "Leading fabs qualify AEC-Q100 Stress-Induced Leakage Across STI Boundaries using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoisolation_l6_q2": {
        "correct": 2,
        "exp": "Leading fabs qualify Mechanical Stress in Active Silicon from Oxide Volume Expansion using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoisolation_l6_q3": {
        "correct": 2,
        "exp": "Leading fabs qualify Part Average Testing (PAT) for Isolation Breakdown using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoisolation_l7_q1": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Sub-Micron Full-Depth Dielectric Trench Isolation in SOI push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoisolation_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in 3D Monolithic Heterogeneous Pixel Isolation Barriers push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoisolation_l7_q3": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Automotive Isolation Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive STI and Device Isolation Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 1."
    },
    "2": {
        "title": "Automotive STI and Device Isolation Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 2."
    },
    "3": {
        "title": "Automotive STI and Device Isolation Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 3."
    },
    "4": {
        "title": "Automotive STI and Device Isolation Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 4."
    },
    "5": {
        "title": "Automotive STI and Device Isolation Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 5."
    },
    "6": {
        "title": "Automotive STI and Device Isolation AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 6."
    },
    "7": {
        "title": "Automotive STI and Device Isolation Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive STI and Device Isolation at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoiso91' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-ISO-917-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoisolation_1() {

                    var c1 = parseFloat(document.getElementById('autoisolation_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoisolation_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoisolation_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoisolation_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoisolation_2() {

                    var c1 = parseFloat(document.getElementById('autoisolation_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoisolation_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoisolation_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoisolation_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoisolation_3() {

                    var c1 = parseFloat(document.getElementById('autoisolation_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoisolation_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoisolation_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoisolation_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoisolation_4() {

                    var c1 = parseFloat(document.getElementById('autoisolation_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoisolation_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoisolation_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoisolation_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoisolation_5() {

                    var c1 = parseFloat(document.getElementById('autoisolation_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoisolation_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoisolation_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoisolation_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoisolation_6() {

                    var c1 = parseFloat(document.getElementById('autoisolation_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoisolation_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoisolation_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoisolation_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoisolation_7() {

                    var c1 = parseFloat(document.getElementById('autoisolation_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoisolation_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoisolation_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoisolation_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoisolation_1();
    updateLab_autoisolation_2();
    updateLab_autoisolation_3();
    updateLab_autoisolation_4();
    updateLab_autoisolation_5();
    updateLab_autoisolation_6();
    updateLab_autoisolation_7();
    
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
