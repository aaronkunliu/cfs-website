<?php
// CFS Surface Code
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Surface Code | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Surface Code: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The 2D surface code arranges data and measurement ancilla qubits on a planar grid using local nearest-neighbor interactions. Its high fault-tolerant error threshold (~1%) and 2D compatibility make it the leading architectural candidate for physical quantum computers.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/qcsurfacecode.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Surface Code | CFS Masterclasses">
    <meta property="og:description" content="The 2D surface code arranges data and measurement ancilla qubits on a planar grid using local nearest-neighbor interactions. Its high fault-tolerant error threshold (~1%) and 2D compatibility make it the leading architectural candidate for physical quantum computers.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/qcsurfacecode.php">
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
        .module-diagram {
            background: #0a0a0a;
            border: 1px solid #2a2a2a;
            border-left: 3px solid #76b900;
            border-radius: 6px;
            padding: 10px;
            margin-top: 14px;
            overflow-x: auto;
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/qcsurfacecode.php" style="color: #76b900; font-weight: 700;">Surface Code <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> 2D TOPOLOGICAL SURFACE CODES
    </div>
    <h1>Surface Code</h1>
    <p>The 2D surface code arranges data and measurement ancilla qubits on a planar grid using local nearest-neighbor interactions. Its high fault-tolerant error threshold (~1%) and 2D compatibility make it the leading architectural candidate for physical quantum computers.</p>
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

<!-- LEVEL 1: PLANAR LATTICE ARCHITECTURE OF THE SURFACE CODE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Planar Lattice Architecture of the Surface Code (Tier 1)</div>
            <div class="level-subtitle">Data qubits on vertices; alternating ancilla qubits measuring four-body plaquette and star operators</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>A Grid of Classmates Checking Each Other's Answers</h3>
                <p><strong>Imagine your whole class standing in neat rows and columns, like squares on a big checkerboard painted on the gym floor.</strong> Most of you are holding up a card that says either "0" or "1" &mdash; you're the <strong>data kids</strong>, and your card is the actual information the computer cares about. But standing in between the rows, on the corners where four squares meet, are a few extra classmates called <strong>checker kids</strong>. A checker kid's only job is to look at the four data kids standing closest to them and shout "Match!" if those four cards agree with each other in a special way, or "Uh oh!" if they don't.</p>
                <p>This whole painted grid is called a <strong>surface code</strong>, and it's one of the main ways a quantum computer protects its information from getting scrambled by accident. A quantum bit is incredibly delicate &mdash; a tiny bit of stray heat or a stray radio wave can flip someone's card without anyone noticing. By spreading the real information across many data kids instead of just one, and giving every small group of four its own checker kid watching over it, the grid can catch a flipped card almost the instant it happens &mdash; long before it has a chance to spoil the answer the whole class is working on together.</p>
                <ul>
                    <li><strong>Data kids:</strong> hold the real "0" or "1" information &mdash; these are the actual quantum bits (qubits) doing the computer's work.</li>
                    <li><strong>Checker kids:</strong> don't hold real information themselves &mdash; they just watch their four neighbors and raise an alarm the moment something looks wrong.</li>
                </ul>
            </div>
            <div class="module-diagram">
                <svg viewBox="0 0 420 420" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif" style="width:100%;height:auto;display:block;background:#0a0a0a;border-radius:8px;">
                  <text x="210" y="28" fill="#e6edf3" font-size="15" font-weight="700" text-anchor="middle">The Classroom Grid</text>
                  <!-- data kids: blue circles at intersections -->
                  <g>
                    <circle cx="90" cy="90" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="90" y="95" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">1</text>
                    <circle cx="210" cy="90" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="210" y="95" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">0</text>
                    <circle cx="330" cy="90" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="330" y="95" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">1</text>
                    <circle cx="90" cy="210" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="90" y="215" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">0</text>
                    <circle cx="210" cy="210" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="210" y="215" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">0</text>
                    <circle cx="330" cy="210" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="330" y="215" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">1</text>
                    <circle cx="90" cy="330" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="90" y="335" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">1</text>
                    <circle cx="210" cy="330" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="210" y="335" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">0</text>
                    <circle cx="330" cy="330" r="16" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/><text x="330" y="335" fill="#93c5fd" font-size="13" text-anchor="middle" font-weight="700">1</text>
                  </g>
                  <!-- grid lines -->
                  <g stroke="#30363d" stroke-width="1.5">
                    <line x1="90" y1="90" x2="330" y2="90"/><line x1="90" y1="210" x2="330" y2="210"/><line x1="90" y1="330" x2="330" y2="330"/>
                    <line x1="90" y1="90" x2="90" y2="330"/><line x1="210" y1="90" x2="210" y2="330"/><line x1="330" y1="90" x2="330" y2="330"/>
                  </g>
                  <!-- checker kids at centers of each 2x2 group -->
                  <circle cx="150" cy="150" r="13" fill="#14532d" stroke="#3fb950" stroke-width="2"/>
                  <circle cx="270" cy="150" r="13" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/>
                  <circle cx="150" cy="270" r="13" fill="#14532d" stroke="#3fb950" stroke-width="2"/>
                  <circle cx="270" cy="270" r="13" fill="#14532d" stroke="#3fb950" stroke-width="2"/>
                  <text x="270" y="140" fill="#ff7b72" font-size="11" font-weight="700" text-anchor="middle">Uh oh!</text>
                  <text x="150" y="140" fill="#c6ec8a" font-size="10" text-anchor="middle">Match!</text>
                  <rect x="20" y="375" width="380" height="34" rx="6" fill="#111820" stroke="#30363d"/>
                  <text x="210" y="397" fill="#8b98a5" font-size="11" text-anchor="middle">one checker kid noticed a problem among the four cards nearest to them</text>
                </svg>
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Playing Detective: Finding the Flipped Card</h3>
                <p><strong>Here's the clever part: when ONE checker kid shouts "Uh oh!" but the checker kids right next to them stay quiet, the teacher doesn't know exactly which of the four nearby data kids flipped their card &mdash; but they know it has to be one of those four, not someone way across the gym.</strong> That's already really useful! But the real trick happens when TWO checker kids who are neighbors of each other both shout "Uh oh!" at the same time. The one data kid sitting between both of those checker kids is almost certainly the one who got flipped, because that single flipped card is the only thing both checker kids could have noticed at once.</p>
                <p>The teacher (really, a computer program) looks at the whole pattern of "Uh oh!" shouts across the entire gym floor, like connecting the dots in a puzzle, and figures out the most likely spot where a card got flipped &mdash; then quietly flips it back. This detective game can even catch two or three flipped cards at once, as long as they don't happen too close together, which is exactly why the kids are arranged in a big spread-out grid instead of a small huddle.</p>
                <ul>
                    <li><strong>One alarm:</strong> narrows the problem down to a small group of four neighbors.</li>
                    <li><strong>Two neighboring alarms together:</strong> usually points straight at the one flipped card between them.</li>
                </ul>
            </div>
            <div class="module-diagram">
                <svg viewBox="0 0 420 300" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif" style="width:100%;height:auto;display:block;background:#0a0a0a;border-radius:8px;">
                  <text x="210" y="26" fill="#e6edf3" font-size="14" font-weight="700" text-anchor="middle">Two Alarms Point to One Flipped Card</text>
                  <circle cx="140" cy="90" r="14" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/>
                  <circle cx="280" cy="90" r="14" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/>
                  <circle cx="140" cy="210" r="14" fill="#1e3a5f" stroke="#ff7b72" stroke-width="2.5"/>
                  <text x="140" y="215" fill="#ffb3a8" font-size="13" text-anchor="middle" font-weight="700">!</text>
                  <circle cx="280" cy="210" r="14" fill="#1e3a5f" stroke="#60a5fa" stroke-width="2"/>
                  <line x1="140" y1="90" x2="140" y2="210" stroke="#30363d" stroke-width="1.5"/>
                  <line x1="140" y1="90" x2="280" y2="90" stroke="#30363d" stroke-width="1.5"/>
                  <line x1="280" y1="90" x2="280" y2="210" stroke="#30363d" stroke-width="1.5"/>
                  <line x1="140" y1="210" x2="280" y2="210" stroke="#30363d" stroke-width="1.5"/>
                  <circle cx="140" cy="150" r="11" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/>
                  <text x="110" y="154" fill="#ff7b72" font-size="10" font-weight="700" text-anchor="end">Uh oh!</text>
                  <circle cx="210" cy="210" r="11" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/>
                  <text x="210" y="238" fill="#ff7b72" font-size="10" font-weight="700" text-anchor="middle">Uh oh!</text>
                  <circle cx="210" cy="150" r="11" fill="#14532d" stroke="#3fb950" stroke-width="2"/>
                  <rect x="20" y="258" width="380" height="30" rx="6" fill="#111820" stroke="#30363d"/>
                  <text x="210" y="277" fill="#8b98a5" font-size="10.5" text-anchor="middle">both red checker kids agree: the card between them is the flipped one</text>
                </svg>
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Where This Really Happens: A Chip Colder Than Outer Space</h3>
                <p><strong>This classroom game isn't just pretend &mdash; it's exactly how a real quantum computer chip protects its information, except the "kids" are actual particles so tiny you could never see one, and the whole grid fits on a chip smaller than your fingernail.</strong> Those particles are called qubits, and they're incredibly easy to disturb: even a tiny bit of ordinary heat can jiggle one enough to flip it by accident, the same way a strong gust of wind might knock a kid's card out of their hands. So engineers build a special refrigerator, about the size of a large vending machine, that cools the chip down to a temperature colder than empty outer space &mdash; so cold that almost nothing is moving, and the delicate qubits can hold their "cards" steady long enough to be useful.</p>
                <p>Inside that freezing-cold chip, tiny wires carry signals in and out to check each "checker" qubit over and over, incredibly fast, thousands of times every second. A computer sitting outside the refrigerator watches all those checks and runs the exact same detective game from the last lesson, catching and fixing flipped qubits automatically, forever, as long as the computer keeps running &mdash; which is the whole point: a single qubit is fragile, but a whole grid of them watching out for each other can keep working for a very long time.</p>
                <ul>
                    <li><strong>Colder than space:</strong> the chip is cooled to keep stray heat from flipping delicate qubits by accident.</li>
                    <li><strong>Checked thousands of times a second:</strong> the detective game from Module 1.2 runs constantly, not just once.</li>
                </ul>
            </div>
            <div class="module-diagram">
                <svg viewBox="0 0 420 300" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif" style="width:100%;height:auto;display:block;background:#0a0a0a;border-radius:8px;">
                  <text x="210" y="26" fill="#e6edf3" font-size="14" font-weight="700" text-anchor="middle">Inside the Refrigerator</text>
                  <rect x="130" y="50" width="160" height="180" rx="8" fill="#111820" stroke="#58a6ff" stroke-width="2"/>
                  <text x="210" y="70" fill="#79c0ff" font-size="10" font-weight="700" text-anchor="middle">cooling chamber</text>
                  <rect x="165" y="130" width="90" height="60" rx="4" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/>
                  <text x="210" y="155" fill="#93c5fd" font-size="9.5" text-anchor="middle">tiny chip</text>
                  <text x="210" y="170" fill="#93c5fd" font-size="9.5" text-anchor="middle">(the grid)</text>
                  <text x="210" y="215" fill="#8b98a5" font-size="9" text-anchor="middle">colder than outer space</text>
                  <path d="M80 100 L130 100" stroke="#6b7684" stroke-width="1.4"/>
                  <text x="30" y="104" fill="#8b98a5" font-size="9" text-anchor="start">wires carrying</text>
                  <text x="30" y="116" fill="#8b98a5" font-size="9" text-anchor="start">checks in/out</text>
                  <rect x="20" y="246" width="380" height="36" rx="6" fill="#111820" stroke="#30363d"/>
                  <text x="210" y="262" fill="#8b98a5" font-size="10" text-anchor="middle">a computer outside watches every checker qubit</text>
                  <text x="210" y="276" fill="#8b98a5" font-size="10" text-anchor="middle">thousands of times per second, fixing flips as they happen</text>
                </svg>
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Surface Code Lattice & Threshold Lab</div>
            <div class="lab-subtitle">Adjust physical and algorithmic parameters to explore real-time state vector evolution, gate fidelity response, and execution metrics under varying surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Error Rate p (%)</span><span class="ctrl-val" id="qcsurfacecode_l1_c1_val">0.7%</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l1_c1" min="0.1" max="2.0" step="0.1" value="0.7" oninput="document.getElementById('qcsurfacecode_l1_c1_val').innerText = this.value + '%'; updateLab_qcsurfacecode_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Code Distance d (Odd: 3, 5, 7)</span><span class="ctrl-val" id="qcsurfacecode_l1_c2_val">3.0d</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l1_c2" min="3.0" max="7.0" step="2.0" value="3.0" oninput="document.getElementById('qcsurfacecode_l1_c2_val').innerText = this.value + 'd'; updateLab_qcsurfacecode_1();">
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
                <div class="ro-label">Physical Qubits N = 2d^2 - 1</div>
                <div class="ro-val" id="qcsurfacecode_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logical Error Rate P_L ~ p_th (p/p_th)^((d+1)/2)</div>
                <div class="ro-val" id="qcsurfacecode_l1_r2">Coherent Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l1_q1">
            <div class="quiz-q-text">In Surface Code (Tier 1: Planar Lattice Architecture of the Surface Code), which foundational quantum informational axiom, gate principle, or computational theorem fundamentally governs data qubits on vertices; alternating ancilla qubits measuring four-body plaquette and star operators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q1', 0)">A) It claims zero-noise extrapolation and error mitigation eliminate the need for physical error-correcting codes in large-scale computers.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q1', 1)">B) It copies unknown logical qubit states onto auxiliary qubits to create classical backup copies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q1', 2)">C) It measures the data qubits directly to identify errors, resetting the superposition to a random classical bit.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q1', 3)">D) It protects quantum information from environmental noise and control errors without collapsing quantum superpositions, measuring multi-qubit stabilizer syndrome operators to detect and correct bit-flip and phase-flip Paulis below the fault-tolerant threshold.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l1_q2">
            <div class="quiz-q-text">In quantitative analysis of Planar Lattice Architecture of the Surface Code, how does the governing formulation: $$A_s = \prod_{i \in \text{star}(s)} X_i, \quad B_p = \prod_{j \in \text{boundary}(p)} Z_j$$ mathematically model this quantum computational operation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q2', 0)">A) It establishes an exact mathematical relationship for data qubits on vertices; alternating ancilla qubits measuring four-body plaquette and star operators, governing state transformations, error thresholds, or circuit complexity through unitary matrices and operator dynamics in Hilbert space.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q2', 1)">B) It serves merely as an informal descriptive heuristic without rigorous mathematical or operator foundations.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q2', 2)">C) It violates state normalization by failing to preserve the unit norm of probability amplitudes across computation.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q2', 3)">D) It omits quantum mechanical phase information, reducing coherent unitary dynamics to classical stochastic Markov chains.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l1_q3">
            <div class="quiz-q-text">When deploying Planar Lattice Architecture of the Surface Code across industrial 300mm quantum fabs, cryo-CMOS controllers, or EDA compilation pipelines, what primary engineering constraint does it address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q3', 0)">A) It eliminates the need for quantum compiler passes, allowing unoptimized logical circuits to execute on arbitrary physical topologies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q3', 1)">B) It enables scalable quantum processor execution, optimizing physical qubits n = 2d^2 - 1 while mitigating decoherence, routing bottlenecks, and control crosstalk across multi-qubit chips.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q3', 2)">C) It forces system architects to ignore thermal budgets and operate millikelvin dilution fridges at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l1_q3', 3)">D) It guarantees that qubit manufacturing yield is 100% independent of atomic-scale interface roughness or dielectric loss tangents.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Surface Code Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in planar lattice architecture of the surface code and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsqc361_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TOPOLOGICAL PROTECTION AND CODE DISTANCE $D$ (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Topological Protection and Code Distance $d$ (Tier 2)</div>
            <div class="level-subtitle">Logical operators $\bar{X}, \bar{Z}$ correspond to non-trivial homological strings connecting opposite lattice boundaries</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Bigger Grid, Tougher Code: What "Code Distance" Means</h3>
                <p><strong>Remember the classroom grid from Level 1? Here's the key idea that makes a quantum computer actually trustworthy: how many mistakes it can survive depends directly on how big that grid is &mdash; engineers call that size the <strong>code distance</strong>, written as the letter <em>d</em>.</strong> A small grid, say 3 data kids across (d = 3), is simple and cheap, but it can only safely fix 1 flipped card before it starts getting confused. Make the grid 5 kids across instead (d = 5), and now it can safely fix 2 flipped cards at once. The pattern keeps going: a bigger code distance always means the grid can shrug off more simultaneous mistakes before anything goes wrong.</p>
                <p>There's a simple rule connecting the two numbers: take the code distance, subtract 1, and divide by 2 &mdash; that tells you how many flipped cards the grid can fix at the same time. For d = 3, that's (3&minus;1)/2 = 1 mistake. For d = 5, that's (5&minus;1)/2 = 2 mistakes. For d = 7, it jumps to 3 mistakes. Engineers don't pick the biggest grid possible just because bigger is safer, though &mdash; every extra row and column means more actual physical qubits to build, wire up, and keep freezing cold, so code distance is a real trade-off between how safe you want to be and how much hardware you're willing to pay for.</p>
                <ul>
                    <li><strong>Code distance (d):</strong> how wide the grid is &mdash; bigger d means more protection.</li>
                    <li><strong>Mistakes it can fix:</strong> (d&minus;1)/2, rounded down &mdash; this is why d is always an odd number.</li>
                </ul>
            </div>
            <div class="module-diagram">
                <svg viewBox="0 0 460 300" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif" style="width:100%;height:auto;display:block;background:#0a0a0a;border-radius:8px;">
                  <text x="230" y="24" fill="#e6edf3" font-size="14" font-weight="700" text-anchor="middle">Bigger Code Distance = More Mistakes Survived</text>
                  <text x="110" y="48" fill="#79c0ff" font-size="12" font-weight="700" text-anchor="middle">d = 3</text>
                  <g>
                    <circle cx="70" cy="80" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="110" cy="80" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="150" cy="80" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/>
                    <circle cx="70" cy="120" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="110" cy="120" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="150" cy="120" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/>
                    <circle cx="70" cy="160" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="110" cy="160" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="150" cy="160" r="8" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/>
                  </g>
                  <text x="110" y="196" fill="#c6ec8a" font-size="11" font-weight="700" text-anchor="middle">fixes 1 mistake</text>
                  <text x="110" y="212" fill="#8b98a5" font-size="9.5" text-anchor="middle">9 data qubits</text>

                  <text x="350" y="48" fill="#ffa657" font-size="12" font-weight="700" text-anchor="middle">d = 5</text>
                  <g>
                    <circle cx="290" cy="70" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="320" cy="70" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="350" cy="70" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="380" cy="70" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="410" cy="70" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/>
                    <circle cx="290" cy="100" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="320" cy="100" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="350" cy="100" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="380" cy="100" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="410" cy="100" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/>
                    <circle cx="290" cy="130" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="320" cy="130" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="350" cy="130" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="380" cy="130" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="410" cy="130" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/>
                    <circle cx="290" cy="160" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="320" cy="160" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="350" cy="160" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="380" cy="160" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="410" cy="160" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/>
                    <circle cx="290" cy="190" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="320" cy="190" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="350" cy="190" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="380" cy="190" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/><circle cx="410" cy="190" r="7" fill="#4a2a10" stroke="#ffa657" stroke-width="1.4"/>
                  </g>
                  <text x="350" y="216" fill="#c6ec8a" font-size="11" font-weight="700" text-anchor="middle">fixes 2 mistakes</text>
                  <text x="350" y="232" fill="#8b98a5" font-size="9.5" text-anchor="middle">25 data qubits</text>
                  <rect x="20" y="252" width="420" height="34" rx="6" fill="#111820" stroke="#30363d"/>
                  <text x="230" y="273" fill="#8b98a5" font-size="10.5" text-anchor="middle">more protection always costs more physical qubits to build and cool</text>
                </svg>
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The One Mistake Even a Big Grid Can Miss</h3>
                <p><strong>Checker kids are powerful, but they only ever look at their own four nearest neighbors &mdash; they have no idea what's happening on the far side of the gym.</strong> That creates one sneaky way a mistake can slip through completely unnoticed: if a whole chain of cards gets flipped, one after another, stretching all the way from one edge of the grid to the opposite edge, every single checker kid along that chain only sees two correctly-matching neighbors change together and stays silent. No individual checker kid ever sees anything wrong, even though the class's real answer has been secretly changed from one side of the room to the other.</p>
                <p>Engineers call this a <strong>logical error</strong>, and it's the entire reason code distance matters so much: the chain has to be at least as long as the grid is wide to sneak all the way across undetected, which means a bigger grid (bigger d) forces a sneaky chain to be longer, and a longer undetected chain is dramatically less likely to happen by accident. This is also why engineers call the grid's protection "topological" &mdash; what matters isn't any single card, it's whether a connected path of mistakes can stretch all the way across the shape of the grid itself.</p>
                <ul>
                    <li><strong>Logical error:</strong> a chain of flipped cards reaching all the way across the grid, invisible to every local checker kid.</li>
                    <li><strong>Why bigger d helps:</strong> the sneaky chain has to be longer to cross a bigger grid, making it much rarer.</li>
                </ul>
            </div>
            <div class="module-diagram">
                <svg viewBox="0 0 420 300" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif" style="width:100%;height:auto;display:block;background:#0a0a0a;border-radius:8px;">
                  <text x="210" y="24" fill="#e6edf3" font-size="14" font-weight="700" text-anchor="middle">A Chain That Sneaks All the Way Across</text>
                  <g>
                    <circle cx="70" cy="90" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="140" cy="90" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="210" cy="90" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="280" cy="90" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="350" cy="90" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/>
                    <circle cx="70" cy="160" r="10" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/><circle cx="140" cy="160" r="10" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/><circle cx="210" cy="160" r="10" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/><circle cx="280" cy="160" r="10" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/><circle cx="350" cy="160" r="10" fill="#5a1616" stroke="#ff7b72" stroke-width="2"/>
                    <circle cx="70" cy="230" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="140" cy="230" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="210" cy="230" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="280" cy="230" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/><circle cx="350" cy="230" r="10" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/>
                  </g>
                  <path d="M70 160 L350 160" stroke="#ff7b72" stroke-width="2.5" stroke-dasharray="4,3"/>
                  <text x="210" y="258" fill="#ff9d7a" font-size="10.5" font-weight="700" text-anchor="middle">entire red row flipped, edge to edge &mdash; every checker between them sees a normal match</text>
                  <text x="210" y="276" fill="#8b98a5" font-size="9.5" text-anchor="middle">a wider grid means this chain has to stretch much further to succeed</text>
                </svg>
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Paying for Protection: What Bigger d Costs in Real Hardware</h3>
                <p><strong>Every extra step of code distance in Module 2.1 isn't just a bigger drawing on paper &mdash; inside a real refrigerator-cooled chip, it means real extra physical qubits, real extra wires, and real extra microwave control electronics, all of which have to work and all of which have to be kept just as cold as everything else.</strong> Going from d = 3 to d = 5 doesn't just add a few qubits; the grid is roughly d-squared in size, so d = 3 needs about 9 data qubits while d = 5 needs about 25 &mdash; nearly three times as many, each one needing its own wiring and its own share of the refrigerator's limited cooling power.</p>
                <p>This is exactly why real quantum computer engineers treat code distance as a budget, not a free choice: they calculate the smallest code distance that gets the error rate low enough for the job the computer needs to do, then build exactly that much hardware &mdash; not more, because every unnecessary qubit is extra cost, extra wiring complexity, and extra things that could individually break.</p>
                <ul>
                    <li><strong>Qubit count scales with d²:</strong> doubling-ish the code distance roughly triples-or-more the physical qubits needed.</li>
                    <li><strong>Engineers budget d:</strong> pick the smallest code distance that's safe enough, not the biggest one possible.</li>
                </ul>
            </div>
            <div class="module-diagram">
                <svg viewBox="0 0 420 260" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif" style="width:100%;height:auto;display:block;background:#0a0a0a;border-radius:8px;">
                  <text x="210" y="24" fill="#e6edf3" font-size="14" font-weight="700" text-anchor="middle">Cost Grows Fast With Code Distance</text>
                  <line x1="60" y1="210" x2="380" y2="210" stroke="#30363d" stroke-width="1.5"/>
                  <rect x="90" y="178" width="50" height="32" fill="#1e3a5f" stroke="#60a5fa" stroke-width="1.6"/>
                  <text x="115" y="166" fill="#93c5fd" font-size="11" font-weight="700" text-anchor="middle">d=3</text>
                  <text x="115" y="226" fill="#8b98a5" font-size="9.5" text-anchor="middle">~9 qubits</text>
                  <rect x="190" y="130" width="50" height="80" fill="#4a2a10" stroke="#ffa657" stroke-width="1.6"/>
                  <text x="215" y="118" fill="#ffd9a0" font-size="11" font-weight="700" text-anchor="middle">d=5</text>
                  <text x="215" y="226" fill="#8b98a5" font-size="9.5" text-anchor="middle">~25 qubits</text>
                  <rect x="290" y="70" width="50" height="140" fill="#3b2e58" stroke="#a371f7" stroke-width="1.6"/>
                  <text x="315" y="58" fill="#e9d5ff" font-size="11" font-weight="700" text-anchor="middle">d=7</text>
                  <text x="315" y="226" fill="#8b98a5" font-size="9.5" text-anchor="middle">~49 qubits</text>
                  <rect x="20" y="238" width="380" height="20" rx="4" fill="none"/>
                </svg>
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Surface Code Lattice & Threshold Lab</div>
            <div class="lab-subtitle">Adjust physical and algorithmic parameters to explore real-time state vector evolution, gate fidelity response, and execution metrics under varying surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Error Rate p (%)</span><span class="ctrl-val" id="qcsurfacecode_l2_c1_val">0.7%</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l2_c1" min="0.1" max="2.0" step="0.1" value="0.7" oninput="document.getElementById('qcsurfacecode_l2_c1_val').innerText = this.value + '%'; updateLab_qcsurfacecode_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Code Distance d (Odd: 3, 5, 7)</span><span class="ctrl-val" id="qcsurfacecode_l2_c2_val">3.0d</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l2_c2" min="3.0" max="7.0" step="2.0" value="3.0" oninput="document.getElementById('qcsurfacecode_l2_c2_val').innerText = this.value + 'd'; updateLab_qcsurfacecode_2();">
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
                <div class="ro-label">Physical Qubits N = 2d^2 - 1</div>
                <div class="ro-val" id="qcsurfacecode_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logical Error Rate P_L ~ p_th (p/p_th)^((d+1)/2)</div>
                <div class="ro-val" id="qcsurfacecode_l2_r2">Coherent Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l2_q1">
            <div class="quiz-q-text">In Surface Code (Tier 2: Topological Protection and Code Distance $d$), which foundational quantum informational axiom, gate principle, or computational theorem fundamentally governs logical operators $\bar{x}, \bar{z}$ correspond to non-trivial homological strings connecting opposite lattice boundaries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q1', 0)">A) It claims zero-noise extrapolation and error mitigation eliminate the need for physical error-correcting codes in large-scale computers.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q1', 1)">B) It copies unknown logical qubit states onto auxiliary qubits to create classical backup copies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q1', 2)">C) It protects quantum information from environmental noise and control errors without collapsing quantum superpositions, measuring multi-qubit stabilizer syndrome operators to detect and correct bit-flip and phase-flip Paulis below the fault-tolerant threshold.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q1', 3)">D) It measures the data qubits directly to identify errors, resetting the superposition to a random classical bit.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l2_q2">
            <div class="quiz-q-text">In quantitative analysis of Topological Protection and Code Distance $d$, how does the governing formulation: $$\text{Distance } d = \text{Minimum length of non-trivial boundary string} \implies \text{Corrects } t = \lfloor(d-1)/2\rfloor \text{ errors}$$ mathematically model this quantum computational operation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q2', 0)">A) It violates state normalization by failing to preserve the unit norm of probability amplitudes across computation.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q2', 1)">B) It serves merely as an informal descriptive heuristic without rigorous mathematical or operator foundations.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q2', 2)">C) It omits quantum mechanical phase information, reducing coherent unitary dynamics to classical stochastic Markov chains.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q2', 3)">D) It establishes an exact mathematical relationship for logical operators $\bar{x}, \bar{z}$ correspond to non-trivial homological strings connecting opposite lattice boundaries, governing state transformations, error thresholds, or circuit complexity through unitary matrices and operator dynamics in Hilbert space.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l2_q3">
            <div class="quiz-q-text">When deploying Topological Protection and Code Distance $d$ across industrial 300mm quantum fabs, cryo-CMOS controllers, or EDA compilation pipelines, what primary engineering constraint does it address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q3', 0)">A) It enables scalable quantum processor execution, optimizing physical qubits n = 2d^2 - 1 while mitigating decoherence, routing bottlenecks, and control crosstalk across multi-qubit chips.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q3', 1)">B) It eliminates the need for quantum compiler passes, allowing unoptimized logical circuits to execute on arbitrary physical topologies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q3', 2)">C) It forces system architects to ignore thermal budgets and operate millikelvin dilution fridges at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l2_q3', 3)">D) It guarantees that qubit manufacturing yield is 100% independent of atomic-scale interface roughness or dielectric loss tangents.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Surface Code Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in topological protection and code distance $d$ and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsqc362_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: PHYSICAL QUBIT SCALING WITH DISTANCE (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Physical Qubit Scaling with Distance (Tier 3)</div>
            <div class="level-subtitle">Quadratic growth of physical qubits per encoded logical qubit: $N(d) = 2d^2 - 1$</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Axiomatic Foundations & Informational Postulates of Physical Qubit Scaling with Distance</h3>
                <p>At Academic Level 3, Surface Code establishes the foundational quantum computational postulates, state vector representations, and unitary algebraic invariants governing physical qubit scaling with distance. In modern quantum information theory and cleanroom device engineering, rigorous first principles ensure valid state vectors in complex Hilbert space, preserve unitary probability normalization ($U^\dagger U = I$), and construct the mathematical foundation for coherent phase-space transformations. Furthermore, quantum state fidelity is maintained through strict mathematical constraints on trace preservation and complete positivity, establishing verifiable foundations for multi-qubit registers.</p>
                <p>Rigorous mastery of surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching requires examining how state vectors, projection operators, and tensor-product Hilbert spaces behave under dynamic circuit execution. Without axiomatic clarity at Level 3, downstream circuit compilation, error budgets, and cryogenic hardware synthesis risk severe errors from unphysical state projections, omitted phase interference, or improper classical boundary condition assumptions. By bridging formal operator algebras with empirical measurement statistics, Level 3 provides learners and practicing engineers with an unshakeable mathematical baseline.</p>
                <ul>
                    <li><strong>Governing Informational Invariants:</strong> State vector normalization, unitary group symmetries, and Hilbert space geometry defining physical qubit scaling with distance.</li><li><strong>Mathematical Rigor & Bounds:</strong> Commutator structures, phase relations, and unitary time-evolution invariants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d=3 \to 17 \text{ qubits}, \quad d=5 \to 49 \text{ qubits}, \quad d=27 \to \approx 1457 \text{ physical qubits per logical qubit}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Unitary Dynamics & Algorithmic Mechanics of Physical Qubit Scaling with Distance</h3>
                <p>Translating quantum computational theory into physical algorithms requires rigorous operator formulations, gate decompositions, and error-bounded numerical solvers. This module investigates how physical qubit scaling with distance is modeled across multi-qubit registers, evaluating probability amplitude evolution, constructive interference pathways, and circuit depth tradeoffs under physical constraints. Advanced compilation techniques decompose arbitrary multi-qubit unitaries into canonical KAK representations, minimizing entangling gate latency and optimizing microwave pulse envelopes.</p>
                <p>Modern quantum EDA transpilers compile abstract mathematical operators into hardware-native instruction sets, balancing two-qubit gate counts, crosstalk isolation, and coherence budgets. Enforcing strict numerical criteria—such as unitary trace fidelity and fault-tolerant stabilizer thresholds—guarantees predictive computational advantage and algorithmic correctness across scalable hardware architectures. Continuous monitoring of numerical conditioning numbers and gradient variances suppresses trainability bottlenecks, ensuring stable convergence in parameterized quantum algorithms.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Unitary matrix representations, gate decomposition sequences, and circuit depth scaling during physical qubit scaling with distance.</li><li><strong>Computational & Numerical Stability:</strong> Transpilation optimization, SWAP routing efficiency, and statistical measurement shot convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d=3 \to 17 \text{ qubits}, \quad d=5 \to 49 \text{ qubits}, \quad d=27 \to \approx 1457 \text{ physical qubits per logical qubit}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Scalable Hardware, Cleanroom Fabs & Cryogenic Systems of Physical Qubit Scaling with Distance</h3>
                <p>In industrial semiconductor cleanrooms and 300mm wafer fabrication facilities, operationalizing physical qubit scaling with distance connects algorithmic logic with solid-state devices. Cleanroom process engineers, cryogenic packaging teams, and microelectronic architects deploy these principles to fabricate low-loss Josephson junctions, isotopically purified silicon quantum dots, high-density coaxial TSVs, and millikelvin dilution control electronics. Cryogenic microwave packaging enforces sub-millikelvin thermal equilibrium, shielding fragile superpositions against blackbody radiation, stray magnetic flux vortices, and cosmic ray bursts.</p>
                <p>From wafer-level microwave characterization to automated calibration loops and AI-assisted syndrome decoding, integrating surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching into ChipFoundryServices OS guarantees sub-nanometer fabrication tolerances, optimal gate fidelities (&gt; 99.9%), and reproducible chip yields. Through this unified full-stack architecture, foundry engineering teams transform microscopic quantum physics into scalable commercial computing systems. Continuous closed-loop calibration algorithms dynamically adjust qubit frequencies, nulling parasitic ZZ interactions and preserving state coherence across the entire 300mm wafer field.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct synthesis of Level 3 formulations into quantum circuit compilers, cryogenic microwave pulse generators, and automated wafer probers.</li><li><strong>Yield & Parametric Control:</strong> Mitigation of two-level system (TLS) dielectric losses, flux noise drift, control crosstalk, and thermal decoherence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d=3 \to 17 \text{ qubits}, \quad d=5 \to 49 \text{ qubits}, \quad d=27 \to \approx 1457 \text{ physical qubits per logical qubit}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Surface Code Lattice & Threshold Lab</div>
            <div class="lab-subtitle">Adjust physical and algorithmic parameters to explore real-time state vector evolution, gate fidelity response, and execution metrics under varying surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Error Rate p (%)</span><span class="ctrl-val" id="qcsurfacecode_l3_c1_val">0.7%</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l3_c1" min="0.1" max="2.0" step="0.1" value="0.7" oninput="document.getElementById('qcsurfacecode_l3_c1_val').innerText = this.value + '%'; updateLab_qcsurfacecode_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Code Distance d (Odd: 3, 5, 7)</span><span class="ctrl-val" id="qcsurfacecode_l3_c2_val">3.0d</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l3_c2" min="3.0" max="7.0" step="2.0" value="3.0" oninput="document.getElementById('qcsurfacecode_l3_c2_val').innerText = this.value + 'd'; updateLab_qcsurfacecode_3();">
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
                <div class="ro-label">Physical Qubits N = 2d^2 - 1</div>
                <div class="ro-val" id="qcsurfacecode_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logical Error Rate P_L ~ p_th (p/p_th)^((d+1)/2)</div>
                <div class="ro-val" id="qcsurfacecode_l3_r2">Coherent Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l3_q1">
            <div class="quiz-q-text">In Surface Code (Tier 3: Physical Qubit Scaling with Distance), which foundational quantum informational axiom, gate principle, or computational theorem fundamentally governs quadratic growth of physical qubits per encoded logical qubit: $n(d) = 2d^2 - 1$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q1', 0)">A) It measures the data qubits directly to identify errors, resetting the superposition to a random classical bit.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q1', 1)">B) It copies unknown logical qubit states onto auxiliary qubits to create classical backup copies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q1', 2)">C) It claims zero-noise extrapolation and error mitigation eliminate the need for physical error-correcting codes in large-scale computers.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q1', 3)">D) It protects quantum information from environmental noise and control errors without collapsing quantum superpositions, measuring multi-qubit stabilizer syndrome operators to detect and correct bit-flip and phase-flip Paulis below the fault-tolerant threshold.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l3_q2">
            <div class="quiz-q-text">In quantitative analysis of Physical Qubit Scaling with Distance, how does the governing formulation: $$d=3 \to 17 \text{ qubits}, \quad d=5 \to 49 \text{ qubits}, \quad d=27 \to \approx 1457 \text{ physical qubits per logical qubit}$$ mathematically model this quantum computational operation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q2', 0)">A) It establishes an exact mathematical relationship for quadratic growth of physical qubits per encoded logical qubit: $n(d) = 2d^2 - 1$, governing state transformations, error thresholds, or circuit complexity through unitary matrices and operator dynamics in Hilbert space.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q2', 1)">B) It serves merely as an informal descriptive heuristic without rigorous mathematical or operator foundations.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q2', 2)">C) It omits quantum mechanical phase information, reducing coherent unitary dynamics to classical stochastic Markov chains.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q2', 3)">D) It violates state normalization by failing to preserve the unit norm of probability amplitudes across computation.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l3_q3">
            <div class="quiz-q-text">When deploying Physical Qubit Scaling with Distance across industrial 300mm quantum fabs, cryo-CMOS controllers, or EDA compilation pipelines, what primary engineering constraint does it address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q3', 0)">A) It enables scalable quantum processor execution, optimizing physical qubits n = 2d^2 - 1 while mitigating decoherence, routing bottlenecks, and control crosstalk across multi-qubit chips.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q3', 1)">B) It forces system architects to ignore thermal budgets and operate millikelvin dilution fridges at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q3', 2)">C) It guarantees that qubit manufacturing yield is 100% independent of atomic-scale interface roughness or dielectric loss tangents.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l3_q3', 3)">D) It eliminates the need for quantum compiler passes, allowing unoptimized logical circuits to execute on arbitrary physical topologies.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Surface Code Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in physical qubit scaling with distance and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsqc363_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THE FAULT-TOLERANT ERROR THRESHOLD (~1%) (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">The Fault-Tolerant Error Threshold (~1%) (Tier 4)</div>
            <div class="level-subtitle">When physical error rate $p < p_{\text{th}} \approx 1\%$, increasing code distance exponentially suppresses logical error</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Axiomatic Foundations & Informational Postulates of The Fault-Tolerant Error Threshold (~1%)</h3>
                <p>At Academic Level 4, Surface Code establishes the foundational quantum computational postulates, state vector representations, and unitary algebraic invariants governing the fault-tolerant error threshold (~1%). In modern quantum information theory and cleanroom device engineering, rigorous first principles ensure valid state vectors in complex Hilbert space, preserve unitary probability normalization ($U^\dagger U = I$), and construct the mathematical foundation for coherent phase-space transformations. Furthermore, quantum state fidelity is maintained through strict mathematical constraints on trace preservation and complete positivity, establishing verifiable foundations for multi-qubit registers.</p>
                <p>Rigorous mastery of surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching requires examining how state vectors, projection operators, and tensor-product Hilbert spaces behave under dynamic circuit execution. Without axiomatic clarity at Level 4, downstream circuit compilation, error budgets, and cryogenic hardware synthesis risk severe errors from unphysical state projections, omitted phase interference, or improper classical boundary condition assumptions. By bridging formal operator algebras with empirical measurement statistics, Level 4 provides learners and practicing engineers with an unshakeable mathematical baseline.</p>
                <ul>
                    <li><strong>Governing Informational Invariants:</strong> State vector normalization, unitary group symmetries, and Hilbert space geometry defining the fault-tolerant error threshold (~1%).</li><li><strong>Mathematical Rigor & Bounds:</strong> Commutator structures, phase relations, and unitary time-evolution invariants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_L \propto \left(\frac{p}{p_{\text{th}}}\right)^{\frac{d+1}{2}} \implies \text{Suppression holds only below threshold}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Unitary Dynamics & Algorithmic Mechanics of The Fault-Tolerant Error Threshold (~1%)</h3>
                <p>Translating quantum computational theory into physical algorithms requires rigorous operator formulations, gate decompositions, and error-bounded numerical solvers. This module investigates how the fault-tolerant error threshold (~1%) is modeled across multi-qubit registers, evaluating probability amplitude evolution, constructive interference pathways, and circuit depth tradeoffs under physical constraints. Advanced compilation techniques decompose arbitrary multi-qubit unitaries into canonical KAK representations, minimizing entangling gate latency and optimizing microwave pulse envelopes.</p>
                <p>Modern quantum EDA transpilers compile abstract mathematical operators into hardware-native instruction sets, balancing two-qubit gate counts, crosstalk isolation, and coherence budgets. Enforcing strict numerical criteria—such as unitary trace fidelity and fault-tolerant stabilizer thresholds—guarantees predictive computational advantage and algorithmic correctness across scalable hardware architectures. Continuous monitoring of numerical conditioning numbers and gradient variances suppresses trainability bottlenecks, ensuring stable convergence in parameterized quantum algorithms.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Unitary matrix representations, gate decomposition sequences, and circuit depth scaling during the fault-tolerant error threshold (~1%).</li><li><strong>Computational & Numerical Stability:</strong> Transpilation optimization, SWAP routing efficiency, and statistical measurement shot convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_L \propto \left(\frac{p}{p_{\text{th}}}\right)^{\frac{d+1}{2}} \implies \text{Suppression holds only below threshold}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Scalable Hardware, Cleanroom Fabs & Cryogenic Systems of The Fault-Tolerant Error Threshold (~1%)</h3>
                <p>In industrial semiconductor cleanrooms and 300mm wafer fabrication facilities, operationalizing the fault-tolerant error threshold (~1%) connects algorithmic logic with solid-state devices. Cleanroom process engineers, cryogenic packaging teams, and microelectronic architects deploy these principles to fabricate low-loss Josephson junctions, isotopically purified silicon quantum dots, high-density coaxial TSVs, and millikelvin dilution control electronics. Cryogenic microwave packaging enforces sub-millikelvin thermal equilibrium, shielding fragile superpositions against blackbody radiation, stray magnetic flux vortices, and cosmic ray bursts.</p>
                <p>From wafer-level microwave characterization to automated calibration loops and AI-assisted syndrome decoding, integrating surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching into ChipFoundryServices OS guarantees sub-nanometer fabrication tolerances, optimal gate fidelities (&gt; 99.9%), and reproducible chip yields. Through this unified full-stack architecture, foundry engineering teams transform microscopic quantum physics into scalable commercial computing systems. Continuous closed-loop calibration algorithms dynamically adjust qubit frequencies, nulling parasitic ZZ interactions and preserving state coherence across the entire 300mm wafer field.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct synthesis of Level 4 formulations into quantum circuit compilers, cryogenic microwave pulse generators, and automated wafer probers.</li><li><strong>Yield & Parametric Control:</strong> Mitigation of two-level system (TLS) dielectric losses, flux noise drift, control crosstalk, and thermal decoherence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_L \propto \left(\frac{p}{p_{\text{th}}}\right)^{\frac{d+1}{2}} \implies \text{Suppression holds only below threshold}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Surface Code Lattice & Threshold Lab</div>
            <div class="lab-subtitle">Adjust physical and algorithmic parameters to explore real-time state vector evolution, gate fidelity response, and execution metrics under varying surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Error Rate p (%)</span><span class="ctrl-val" id="qcsurfacecode_l4_c1_val">0.7%</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l4_c1" min="0.1" max="2.0" step="0.1" value="0.7" oninput="document.getElementById('qcsurfacecode_l4_c1_val').innerText = this.value + '%'; updateLab_qcsurfacecode_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Code Distance d (Odd: 3, 5, 7)</span><span class="ctrl-val" id="qcsurfacecode_l4_c2_val">3.0d</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l4_c2" min="3.0" max="7.0" step="2.0" value="3.0" oninput="document.getElementById('qcsurfacecode_l4_c2_val').innerText = this.value + 'd'; updateLab_qcsurfacecode_4();">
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
                <div class="ro-label">Physical Qubits N = 2d^2 - 1</div>
                <div class="ro-val" id="qcsurfacecode_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logical Error Rate P_L ~ p_th (p/p_th)^((d+1)/2)</div>
                <div class="ro-val" id="qcsurfacecode_l4_r2">Coherent Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l4_q1">
            <div class="quiz-q-text">In Surface Code (Tier 4: The Fault-Tolerant Error Threshold (~1%)), which foundational quantum informational axiom, gate principle, or computational theorem fundamentally governs when physical error rate $p &lt; p_{\text{th}} \approx 1\%$, increasing code distance exponentially suppresses logical error?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q1', 0)">A) It claims zero-noise extrapolation and error mitigation eliminate the need for physical error-correcting codes in large-scale computers.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q1', 1)">B) It protects quantum information from environmental noise and control errors without collapsing quantum superpositions, measuring multi-qubit stabilizer syndrome operators to detect and correct bit-flip and phase-flip Paulis below the fault-tolerant threshold.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q1', 2)">C) It copies unknown logical qubit states onto auxiliary qubits to create classical backup copies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q1', 3)">D) It measures the data qubits directly to identify errors, resetting the superposition to a random classical bit.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l4_q2">
            <div class="quiz-q-text">In quantitative analysis of The Fault-Tolerant Error Threshold (~1%), how does the governing formulation: $$P_L \propto \left(\frac{p}{p_{\text{th}}}\right)^{\frac{d+1}{2}} \implies \text{Suppression holds only below threshold}$$ mathematically model this quantum computational operation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q2', 0)">A) It violates state normalization by failing to preserve the unit norm of probability amplitudes across computation.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q2', 1)">B) It serves merely as an informal descriptive heuristic without rigorous mathematical or operator foundations.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q2', 2)">C) It establishes an exact mathematical relationship for when physical error rate $p &lt; p_{\text{th}} \approx 1\%$, increasing code distance exponentially suppresses logical error, governing state transformations, error thresholds, or circuit complexity through unitary matrices and operator dynamics in Hilbert space.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q2', 3)">D) It omits quantum mechanical phase information, reducing coherent unitary dynamics to classical stochastic Markov chains.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l4_q3">
            <div class="quiz-q-text">When deploying The Fault-Tolerant Error Threshold (~1%) across industrial 300mm quantum fabs, cryo-CMOS controllers, or EDA compilation pipelines, what primary engineering constraint does it address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q3', 0)">A) It eliminates the need for quantum compiler passes, allowing unoptimized logical circuits to execute on arbitrary physical topologies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q3', 1)">B) It guarantees that qubit manufacturing yield is 100% independent of atomic-scale interface roughness or dielectric loss tangents.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q3', 2)">C) It forces system architects to ignore thermal budgets and operate millikelvin dilution fridges at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l4_q3', 3)">D) It enables scalable quantum processor execution, optimizing physical qubits n = 2d^2 - 1 while mitigating decoherence, routing bottlenecks, and control crosstalk across multi-qubit chips.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Surface Code Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the fault-tolerant error threshold (~1%) and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsqc364_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SYNDROME GRAPHS AND MINIMUM-WEIGHT PERFECT MATCHING (MWPM) (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM) (Tier 5)</div>
            <div class="level-subtitle">Representing defect detection events as graph nodes and pairing them with Dijkstra/Blossom algorithms</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Axiomatic Foundations & Informational Postulates of Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM)</h3>
                <p>At Academic Level 5, Surface Code establishes the foundational quantum computational postulates, state vector representations, and unitary algebraic invariants governing syndrome graphs and minimum-weight perfect matching (mwpm). In modern quantum information theory and cleanroom device engineering, rigorous first principles ensure valid state vectors in complex Hilbert space, preserve unitary probability normalization ($U^\dagger U = I$), and construct the mathematical foundation for coherent phase-space transformations. Furthermore, quantum state fidelity is maintained through strict mathematical constraints on trace preservation and complete positivity, establishing verifiable foundations for multi-qubit registers.</p>
                <p>Rigorous mastery of surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching requires examining how state vectors, projection operators, and tensor-product Hilbert spaces behave under dynamic circuit execution. Without axiomatic clarity at Level 5, downstream circuit compilation, error budgets, and cryogenic hardware synthesis risk severe errors from unphysical state projections, omitted phase interference, or improper classical boundary condition assumptions. By bridging formal operator algebras with empirical measurement statistics, Level 5 provides learners and practicing engineers with an unshakeable mathematical baseline.</p>
                <ul>
                    <li><strong>Governing Informational Invariants:</strong> State vector normalization, unitary group symmetries, and Hilbert space geometry defining syndrome graphs and minimum-weight perfect matching (mwpm).</li><li><strong>Mathematical Rigor & Bounds:</strong> Commutator structures, phase relations, and unitary time-evolution invariants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min \sum_{\text{edges}} w_{ij} \implies \text{Calculates most likely error chains in real time}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Unitary Dynamics & Algorithmic Mechanics of Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM)</h3>
                <p>Translating quantum computational theory into physical algorithms requires rigorous operator formulations, gate decompositions, and error-bounded numerical solvers. This module investigates how syndrome graphs and minimum-weight perfect matching (mwpm) is modeled across multi-qubit registers, evaluating probability amplitude evolution, constructive interference pathways, and circuit depth tradeoffs under physical constraints. Advanced compilation techniques decompose arbitrary multi-qubit unitaries into canonical KAK representations, minimizing entangling gate latency and optimizing microwave pulse envelopes.</p>
                <p>Modern quantum EDA transpilers compile abstract mathematical operators into hardware-native instruction sets, balancing two-qubit gate counts, crosstalk isolation, and coherence budgets. Enforcing strict numerical criteria—such as unitary trace fidelity and fault-tolerant stabilizer thresholds—guarantees predictive computational advantage and algorithmic correctness across scalable hardware architectures. Continuous monitoring of numerical conditioning numbers and gradient variances suppresses trainability bottlenecks, ensuring stable convergence in parameterized quantum algorithms.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Unitary matrix representations, gate decomposition sequences, and circuit depth scaling during syndrome graphs and minimum-weight perfect matching (mwpm).</li><li><strong>Computational & Numerical Stability:</strong> Transpilation optimization, SWAP routing efficiency, and statistical measurement shot convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min \sum_{\text{edges}} w_{ij} \implies \text{Calculates most likely error chains in real time}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Scalable Hardware, Cleanroom Fabs & Cryogenic Systems of Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM)</h3>
                <p>In industrial semiconductor cleanrooms and 300mm wafer fabrication facilities, operationalizing syndrome graphs and minimum-weight perfect matching (mwpm) connects algorithmic logic with solid-state devices. Cleanroom process engineers, cryogenic packaging teams, and microelectronic architects deploy these principles to fabricate low-loss Josephson junctions, isotopically purified silicon quantum dots, high-density coaxial TSVs, and millikelvin dilution control electronics. Cryogenic microwave packaging enforces sub-millikelvin thermal equilibrium, shielding fragile superpositions against blackbody radiation, stray magnetic flux vortices, and cosmic ray bursts.</p>
                <p>From wafer-level microwave characterization to automated calibration loops and AI-assisted syndrome decoding, integrating surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching into ChipFoundryServices OS guarantees sub-nanometer fabrication tolerances, optimal gate fidelities (&gt; 99.9%), and reproducible chip yields. Through this unified full-stack architecture, foundry engineering teams transform microscopic quantum physics into scalable commercial computing systems. Continuous closed-loop calibration algorithms dynamically adjust qubit frequencies, nulling parasitic ZZ interactions and preserving state coherence across the entire 300mm wafer field.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct synthesis of Level 5 formulations into quantum circuit compilers, cryogenic microwave pulse generators, and automated wafer probers.</li><li><strong>Yield & Parametric Control:</strong> Mitigation of two-level system (TLS) dielectric losses, flux noise drift, control crosstalk, and thermal decoherence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min \sum_{\text{edges}} w_{ij} \implies \text{Calculates most likely error chains in real time}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Surface Code Lattice & Threshold Lab</div>
            <div class="lab-subtitle">Adjust physical and algorithmic parameters to explore real-time state vector evolution, gate fidelity response, and execution metrics under varying surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Error Rate p (%)</span><span class="ctrl-val" id="qcsurfacecode_l5_c1_val">0.7%</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l5_c1" min="0.1" max="2.0" step="0.1" value="0.7" oninput="document.getElementById('qcsurfacecode_l5_c1_val').innerText = this.value + '%'; updateLab_qcsurfacecode_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Code Distance d (Odd: 3, 5, 7)</span><span class="ctrl-val" id="qcsurfacecode_l5_c2_val">3.0d</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l5_c2" min="3.0" max="7.0" step="2.0" value="3.0" oninput="document.getElementById('qcsurfacecode_l5_c2_val').innerText = this.value + 'd'; updateLab_qcsurfacecode_5();">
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
                <div class="ro-label">Physical Qubits N = 2d^2 - 1</div>
                <div class="ro-val" id="qcsurfacecode_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logical Error Rate P_L ~ p_th (p/p_th)^((d+1)/2)</div>
                <div class="ro-val" id="qcsurfacecode_l5_r2">Coherent Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l5_q1">
            <div class="quiz-q-text">In Surface Code (Tier 5: Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM)), which foundational quantum informational axiom, gate principle, or computational theorem fundamentally governs representing defect detection events as graph nodes and pairing them with dijkstra/blossom algorithms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q1', 0)">A) It copies unknown logical qubit states onto auxiliary qubits to create classical backup copies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q1', 1)">B) It claims zero-noise extrapolation and error mitigation eliminate the need for physical error-correcting codes in large-scale computers.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q1', 2)">C) It measures the data qubits directly to identify errors, resetting the superposition to a random classical bit.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q1', 3)">D) It protects quantum information from environmental noise and control errors without collapsing quantum superpositions, measuring multi-qubit stabilizer syndrome operators to detect and correct bit-flip and phase-flip Paulis below the fault-tolerant threshold.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l5_q2">
            <div class="quiz-q-text">In quantitative analysis of Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM), how does the governing formulation: $$\min \sum_{\text{edges}} w_{ij} \implies \text{Calculates most likely error chains in real time}$$ mathematically model this quantum computational operation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q2', 0)">A) It omits quantum mechanical phase information, reducing coherent unitary dynamics to classical stochastic Markov chains.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q2', 1)">B) It violates state normalization by failing to preserve the unit norm of probability amplitudes across computation.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q2', 2)">C) It serves merely as an informal descriptive heuristic without rigorous mathematical or operator foundations.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q2', 3)">D) It establishes an exact mathematical relationship for representing defect detection events as graph nodes and pairing them with dijkstra/blossom algorithms, governing state transformations, error thresholds, or circuit complexity through unitary matrices and operator dynamics in Hilbert space.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l5_q3">
            <div class="quiz-q-text">When deploying Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM) across industrial 300mm quantum fabs, cryo-CMOS controllers, or EDA compilation pipelines, what primary engineering constraint does it address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q3', 0)">A) It forces system architects to ignore thermal budgets and operate millikelvin dilution fridges at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q3', 1)">B) It enables scalable quantum processor execution, optimizing physical qubits n = 2d^2 - 1 while mitigating decoherence, routing bottlenecks, and control crosstalk across multi-qubit chips.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q3', 2)">C) It eliminates the need for quantum compiler passes, allowing unoptimized logical circuits to execute on arbitrary physical topologies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l5_q3', 3)">D) It guarantees that qubit manufacturing yield is 100% independent of atomic-scale interface roughness or dielectric loss tangents.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Surface Code Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in syndrome graphs and minimum-weight perfect matching (mwpm) and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsqc365_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: LATTICE SURGERY FOR FAULT-TOLERANT LOGIC GATES (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Lattice Surgery for Fault-Tolerant Logic Gates (Tier 6)</div>
            <div class="level-subtitle">Merging and splitting surface code patches to execute logical CNOT and state routing without physical movement</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Axiomatic Foundations & Informational Postulates of Lattice Surgery for Fault-Tolerant Logic Gates</h3>
                <p>At Academic Level 6, Surface Code establishes the foundational quantum computational postulates, state vector representations, and unitary algebraic invariants governing lattice surgery for fault-tolerant logic gates. In modern quantum information theory and cleanroom device engineering, rigorous first principles ensure valid state vectors in complex Hilbert space, preserve unitary probability normalization ($U^\dagger U = I$), and construct the mathematical foundation for coherent phase-space transformations. Furthermore, quantum state fidelity is maintained through strict mathematical constraints on trace preservation and complete positivity, establishing verifiable foundations for multi-qubit registers.</p>
                <p>Rigorous mastery of surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching requires examining how state vectors, projection operators, and tensor-product Hilbert spaces behave under dynamic circuit execution. Without axiomatic clarity at Level 6, downstream circuit compilation, error budgets, and cryogenic hardware synthesis risk severe errors from unphysical state projections, omitted phase interference, or improper classical boundary condition assumptions. By bridging formal operator algebras with empirical measurement statistics, Level 6 provides learners and practicing engineers with an unshakeable mathematical baseline.</p>
                <ul>
                    <li><strong>Governing Informational Invariants:</strong> State vector normalization, unitary group symmetries, and Hilbert space geometry defining lattice surgery for fault-tolerant logic gates.</li><li><strong>Mathematical Rigor & Bounds:</strong> Commutator structures, phase relations, and unitary time-evolution invariants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Merge } \to \text{Joint Stabilizer Measurement} \to \text{Split} \implies \text{Fault-tolerant logical gate}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Unitary Dynamics & Algorithmic Mechanics of Lattice Surgery for Fault-Tolerant Logic Gates</h3>
                <p>Translating quantum computational theory into physical algorithms requires rigorous operator formulations, gate decompositions, and error-bounded numerical solvers. This module investigates how lattice surgery for fault-tolerant logic gates is modeled across multi-qubit registers, evaluating probability amplitude evolution, constructive interference pathways, and circuit depth tradeoffs under physical constraints. Advanced compilation techniques decompose arbitrary multi-qubit unitaries into canonical KAK representations, minimizing entangling gate latency and optimizing microwave pulse envelopes.</p>
                <p>Modern quantum EDA transpilers compile abstract mathematical operators into hardware-native instruction sets, balancing two-qubit gate counts, crosstalk isolation, and coherence budgets. Enforcing strict numerical criteria—such as unitary trace fidelity and fault-tolerant stabilizer thresholds—guarantees predictive computational advantage and algorithmic correctness across scalable hardware architectures. Continuous monitoring of numerical conditioning numbers and gradient variances suppresses trainability bottlenecks, ensuring stable convergence in parameterized quantum algorithms.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Unitary matrix representations, gate decomposition sequences, and circuit depth scaling during lattice surgery for fault-tolerant logic gates.</li><li><strong>Computational & Numerical Stability:</strong> Transpilation optimization, SWAP routing efficiency, and statistical measurement shot convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Merge } \to \text{Joint Stabilizer Measurement} \to \text{Split} \implies \text{Fault-tolerant logical gate}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Scalable Hardware, Cleanroom Fabs & Cryogenic Systems of Lattice Surgery for Fault-Tolerant Logic Gates</h3>
                <p>In industrial semiconductor cleanrooms and 300mm wafer fabrication facilities, operationalizing lattice surgery for fault-tolerant logic gates connects algorithmic logic with solid-state devices. Cleanroom process engineers, cryogenic packaging teams, and microelectronic architects deploy these principles to fabricate low-loss Josephson junctions, isotopically purified silicon quantum dots, high-density coaxial TSVs, and millikelvin dilution control electronics. Cryogenic microwave packaging enforces sub-millikelvin thermal equilibrium, shielding fragile superpositions against blackbody radiation, stray magnetic flux vortices, and cosmic ray bursts.</p>
                <p>From wafer-level microwave characterization to automated calibration loops and AI-assisted syndrome decoding, integrating surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching into ChipFoundryServices OS guarantees sub-nanometer fabrication tolerances, optimal gate fidelities (&gt; 99.9%), and reproducible chip yields. Through this unified full-stack architecture, foundry engineering teams transform microscopic quantum physics into scalable commercial computing systems. Continuous closed-loop calibration algorithms dynamically adjust qubit frequencies, nulling parasitic ZZ interactions and preserving state coherence across the entire 300mm wafer field.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct synthesis of Level 6 formulations into quantum circuit compilers, cryogenic microwave pulse generators, and automated wafer probers.</li><li><strong>Yield & Parametric Control:</strong> Mitigation of two-level system (TLS) dielectric losses, flux noise drift, control crosstalk, and thermal decoherence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Merge } \to \text{Joint Stabilizer Measurement} \to \text{Split} \implies \text{Fault-tolerant logical gate}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Surface Code Lattice & Threshold Lab</div>
            <div class="lab-subtitle">Adjust physical and algorithmic parameters to explore real-time state vector evolution, gate fidelity response, and execution metrics under varying surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Error Rate p (%)</span><span class="ctrl-val" id="qcsurfacecode_l6_c1_val">0.7%</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l6_c1" min="0.1" max="2.0" step="0.1" value="0.7" oninput="document.getElementById('qcsurfacecode_l6_c1_val').innerText = this.value + '%'; updateLab_qcsurfacecode_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Code Distance d (Odd: 3, 5, 7)</span><span class="ctrl-val" id="qcsurfacecode_l6_c2_val">3.0d</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l6_c2" min="3.0" max="7.0" step="2.0" value="3.0" oninput="document.getElementById('qcsurfacecode_l6_c2_val').innerText = this.value + 'd'; updateLab_qcsurfacecode_6();">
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
                <div class="ro-label">Physical Qubits N = 2d^2 - 1</div>
                <div class="ro-val" id="qcsurfacecode_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logical Error Rate P_L ~ p_th (p/p_th)^((d+1)/2)</div>
                <div class="ro-val" id="qcsurfacecode_l6_r2">Coherent Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l6_q1">
            <div class="quiz-q-text">In Surface Code (Tier 6: Lattice Surgery for Fault-Tolerant Logic Gates), which foundational quantum informational axiom, gate principle, or computational theorem fundamentally governs merging and splitting surface code patches to execute logical cnot and state routing without physical movement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q1', 0)">A) It measures the data qubits directly to identify errors, resetting the superposition to a random classical bit.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q1', 1)">B) It claims zero-noise extrapolation and error mitigation eliminate the need for physical error-correcting codes in large-scale computers.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q1', 2)">C) It protects quantum information from environmental noise and control errors without collapsing quantum superpositions, measuring multi-qubit stabilizer syndrome operators to detect and correct bit-flip and phase-flip Paulis below the fault-tolerant threshold.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q1', 3)">D) It copies unknown logical qubit states onto auxiliary qubits to create classical backup copies.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l6_q2">
            <div class="quiz-q-text">In quantitative analysis of Lattice Surgery for Fault-Tolerant Logic Gates, how does the governing formulation: $$\text{Merge } \to \text{Joint Stabilizer Measurement} \to \text{Split} \implies \text{Fault-tolerant logical gate}$$ mathematically model this quantum computational operation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q2', 0)">A) It omits quantum mechanical phase information, reducing coherent unitary dynamics to classical stochastic Markov chains.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q2', 1)">B) It serves merely as an informal descriptive heuristic without rigorous mathematical or operator foundations.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q2', 2)">C) It violates state normalization by failing to preserve the unit norm of probability amplitudes across computation.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q2', 3)">D) It establishes an exact mathematical relationship for merging and splitting surface code patches to execute logical cnot and state routing without physical movement, governing state transformations, error thresholds, or circuit complexity through unitary matrices and operator dynamics in Hilbert space.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l6_q3">
            <div class="quiz-q-text">When deploying Lattice Surgery for Fault-Tolerant Logic Gates across industrial 300mm quantum fabs, cryo-CMOS controllers, or EDA compilation pipelines, what primary engineering constraint does it address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q3', 0)">A) It guarantees that qubit manufacturing yield is 100% independent of atomic-scale interface roughness or dielectric loss tangents.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q3', 1)">B) It enables scalable quantum processor execution, optimizing physical qubits n = 2d^2 - 1 while mitigating decoherence, routing bottlenecks, and control crosstalk across multi-qubit chips.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q3', 2)">C) It eliminates the need for quantum compiler passes, allowing unoptimized logical circuits to execute on arbitrary physical topologies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l6_q3', 3)">D) It forces system architects to ignore thermal budgets and operate millikelvin dilution fridges at room temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Surface Code Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in lattice surgery for fault-tolerant logic gates and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsqc366_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: 300MM DIE LAYOUT AND WIRING DENSITY IN CFS OS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">300mm Die Layout and Wiring Density in CFS OS (Tier 7)</div>
            <div class="level-subtitle">Engineering multi-layer metallization routing lines below superconducting surface code arrays</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Axiomatic Foundations & Informational Postulates of 300mm Die Layout and Wiring Density in CFS OS</h3>
                <p>At Academic Level 7, Surface Code establishes the foundational quantum computational postulates, state vector representations, and unitary algebraic invariants governing 300mm die layout and wiring density in cfs os. In modern quantum information theory and cleanroom device engineering, rigorous first principles ensure valid state vectors in complex Hilbert space, preserve unitary probability normalization ($U^\dagger U = I$), and construct the mathematical foundation for coherent phase-space transformations. Furthermore, quantum state fidelity is maintained through strict mathematical constraints on trace preservation and complete positivity, establishing verifiable foundations for multi-qubit registers.</p>
                <p>Rigorous mastery of surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching requires examining how state vectors, projection operators, and tensor-product Hilbert spaces behave under dynamic circuit execution. Without axiomatic clarity at Level 7, downstream circuit compilation, error budgets, and cryogenic hardware synthesis risk severe errors from unphysical state projections, omitted phase interference, or improper classical boundary condition assumptions. By bridging formal operator algebras with empirical measurement statistics, Level 7 provides learners and practicing engineers with an unshakeable mathematical baseline.</p>
                <ul>
                    <li><strong>Governing Informational Invariants:</strong> State vector normalization, unitary group symmetries, and Hilbert space geometry defining 300mm die layout and wiring density in cfs os.</li><li><strong>Mathematical Rigor & Bounds:</strong> Commutator structures, phase relations, and unitary time-evolution invariants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFS Via Density: } > 10^4 \text{ coaxial cryogenic TSVs per } 20\times 20\,\text{mm die}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Unitary Dynamics & Algorithmic Mechanics of 300mm Die Layout and Wiring Density in CFS OS</h3>
                <p>Translating quantum computational theory into physical algorithms requires rigorous operator formulations, gate decompositions, and error-bounded numerical solvers. This module investigates how 300mm die layout and wiring density in cfs os is modeled across multi-qubit registers, evaluating probability amplitude evolution, constructive interference pathways, and circuit depth tradeoffs under physical constraints. Advanced compilation techniques decompose arbitrary multi-qubit unitaries into canonical KAK representations, minimizing entangling gate latency and optimizing microwave pulse envelopes.</p>
                <p>Modern quantum EDA transpilers compile abstract mathematical operators into hardware-native instruction sets, balancing two-qubit gate counts, crosstalk isolation, and coherence budgets. Enforcing strict numerical criteria—such as unitary trace fidelity and fault-tolerant stabilizer thresholds—guarantees predictive computational advantage and algorithmic correctness across scalable hardware architectures. Continuous monitoring of numerical conditioning numbers and gradient variances suppresses trainability bottlenecks, ensuring stable convergence in parameterized quantum algorithms.</p>
                <ul>
                    <li><strong>Analytical & Operational Mechanics:</strong> Unitary matrix representations, gate decomposition sequences, and circuit depth scaling during 300mm die layout and wiring density in cfs os.</li><li><strong>Computational & Numerical Stability:</strong> Transpilation optimization, SWAP routing efficiency, and statistical measurement shot convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFS Via Density: } > 10^4 \text{ coaxial cryogenic TSVs per } 20\times 20\,\text{mm die}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Scalable Hardware, Cleanroom Fabs & Cryogenic Systems of 300mm Die Layout and Wiring Density in CFS OS</h3>
                <p>In industrial semiconductor cleanrooms and 300mm wafer fabrication facilities, operationalizing 300mm die layout and wiring density in cfs os connects algorithmic logic with solid-state devices. Cleanroom process engineers, cryogenic packaging teams, and microelectronic architects deploy these principles to fabricate low-loss Josephson junctions, isotopically purified silicon quantum dots, high-density coaxial TSVs, and millikelvin dilution control electronics. Cryogenic microwave packaging enforces sub-millikelvin thermal equilibrium, shielding fragile superpositions against blackbody radiation, stray magnetic flux vortices, and cosmic ray bursts.</p>
                <p>From wafer-level microwave characterization to automated calibration loops and AI-assisted syndrome decoding, integrating surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching into ChipFoundryServices OS guarantees sub-nanometer fabrication tolerances, optimal gate fidelities (&gt; 99.9%), and reproducible chip yields. Through this unified full-stack architecture, foundry engineering teams transform microscopic quantum physics into scalable commercial computing systems. Continuous closed-loop calibration algorithms dynamically adjust qubit frequencies, nulling parasitic ZZ interactions and preserving state coherence across the entire 300mm wafer field.</p>
                <ul>
                    <li><strong>Foundry & EDA Tool Integration:</strong> Direct synthesis of Level 7 formulations into quantum circuit compilers, cryogenic microwave pulse generators, and automated wafer probers.</li><li><strong>Yield & Parametric Control:</strong> Mitigation of two-level system (TLS) dielectric losses, flux noise drift, control crosstalk, and thermal decoherence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFS Via Density: } > 10^4 \text{ coaxial cryogenic TSVs per } 20\times 20\,\text{mm die}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Surface Code Lattice & Threshold Lab</div>
            <div class="lab-subtitle">Adjust physical and algorithmic parameters to explore real-time state vector evolution, gate fidelity response, and execution metrics under varying surface code, planar lattice, plaquette stabilizers, star operators, code distance, and minimum-weight perfect matching conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Error Rate p (%)</span><span class="ctrl-val" id="qcsurfacecode_l7_c1_val">0.7%</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l7_c1" min="0.1" max="2.0" step="0.1" value="0.7" oninput="document.getElementById('qcsurfacecode_l7_c1_val').innerText = this.value + '%'; updateLab_qcsurfacecode_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Code Distance d (Odd: 3, 5, 7)</span><span class="ctrl-val" id="qcsurfacecode_l7_c2_val">3.0d</span></div>
                    <input type="range" class="ctrl-slider" id="qcsurfacecode_l7_c2" min="3.0" max="7.0" step="2.0" value="3.0" oninput="document.getElementById('qcsurfacecode_l7_c2_val').innerText = this.value + 'd'; updateLab_qcsurfacecode_7();">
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
                <div class="ro-label">Physical Qubits N = 2d^2 - 1</div>
                <div class="ro-val" id="qcsurfacecode_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logical Error Rate P_L ~ p_th (p/p_th)^((d+1)/2)</div>
                <div class="ro-val" id="qcsurfacecode_l7_r2">Coherent Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l7_q1">
            <div class="quiz-q-text">In Surface Code (Tier 7: 300mm Die Layout and Wiring Density in CFS OS), which foundational quantum informational axiom, gate principle, or computational theorem fundamentally governs engineering multi-layer metallization routing lines below superconducting surface code arrays?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q1', 0)">A) It copies unknown logical qubit states onto auxiliary qubits to create classical backup copies.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q1', 1)">B) It claims zero-noise extrapolation and error mitigation eliminate the need for physical error-correcting codes in large-scale computers.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q1', 2)">C) It measures the data qubits directly to identify errors, resetting the superposition to a random classical bit.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q1', 3)">D) It protects quantum information from environmental noise and control errors without collapsing quantum superpositions, measuring multi-qubit stabilizer syndrome operators to detect and correct bit-flip and phase-flip Paulis below the fault-tolerant threshold.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l7_q2">
            <div class="quiz-q-text">In quantitative analysis of 300mm Die Layout and Wiring Density in CFS OS, how does the governing formulation: $$\text{CFS Via Density: } &gt; 10^4 \text{ coaxial cryogenic TSVs per } 20\times 20\,\text{mm die}$$ mathematically model this quantum computational operation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q2', 0)">A) It omits quantum mechanical phase information, reducing coherent unitary dynamics to classical stochastic Markov chains.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q2', 1)">B) It establishes an exact mathematical relationship for engineering multi-layer metallization routing lines below superconducting surface code arrays, governing state transformations, error thresholds, or circuit complexity through unitary matrices and operator dynamics in Hilbert space.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q2', 2)">C) It serves merely as an informal descriptive heuristic without rigorous mathematical or operator foundations.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q2', 3)">D) It violates state normalization by failing to preserve the unit norm of probability amplitudes across computation.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-qcsurfacecode_l7_q3">
            <div class="quiz-q-text">When deploying 300mm Die Layout and Wiring Density in CFS OS across industrial 300mm quantum fabs, cryo-CMOS controllers, or EDA compilation pipelines, what primary engineering constraint does it address?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q3', 0)">A) It forces system architects to ignore thermal budgets and operate millikelvin dilution fridges at room temperature.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q3', 1)">B) It guarantees that qubit manufacturing yield is 100% independent of atomic-scale interface roughness or dielectric loss tangents.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q3', 2)">C) It enables scalable quantum processor execution, optimizing physical qubits n = 2d^2 - 1 while mitigating decoherence, routing bottlenecks, and control crosstalk across multi-qubit chips.</button>                <button class="quiz-option" onclick="checkQuiz('qcsurfacecode_l7_q3', 3)">D) It eliminates the need for quantum compiler passes, allowing unoptimized logical circuits to execute on arbitrary physical topologies.</button>
            </div>
            <div class="quiz-explanation" id="exp-qcsurfacecode_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Surface Code Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in 300mm die layout and wiring density in cfs os and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsqc367_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Topological Surface Codes</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-QC-36-L1-00000000-VERIFIED</div>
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
    "qcsurfacecode_l1_q1": {
        "correct": 3,
        "exp": "In Planar Lattice Architecture of the Surface Code, quantum error correction extracts error syndromes using ancilla stabilizers without measuring or destroying the encoded logical state."
    },
    "qcsurfacecode_l1_q2": {
        "correct": 0,
        "exp": "Formula $$A_s = \\prod_{i \\in \\text{star}(s)} X_i, \\quad B_p = \\prod_{j \\in \\text{boundary}(p)} Z_j$$ governs data qubits on vertices; alternating ancilla qubits measuring four-body plaquette and star operators by enforcing unitary operator mechanics and quantum state invariants."
    },
    "qcsurfacecode_l1_q3": {
        "correct": 1,
        "exp": "In advanced foundry engineering, Planar Lattice Architecture of the Surface Code balances physical device constraints against logical circuit requirements to ensure high-fidelity execution."
    },
    "qcsurfacecode_l2_q1": {
        "correct": 2,
        "exp": "In Topological Protection and Code Distance $d$, quantum error correction extracts error syndromes using ancilla stabilizers without measuring or destroying the encoded logical state."
    },
    "qcsurfacecode_l2_q2": {
        "correct": 3,
        "exp": "Formula $$\\text{Distance } d = \\text{Minimum length of non-trivial boundary string} \\implies \\text{Corrects } t = \\lfloor(d-1)/2\\rfloor \\text{ errors}$$ governs logical operators $\\bar{x}, \\bar{z}$ correspond to non-trivial homological strings connecting opposite lattice boundaries by enforcing unitary operator mechanics and quantum state invariants."
    },
    "qcsurfacecode_l2_q3": {
        "correct": 0,
        "exp": "In advanced foundry engineering, Topological Protection and Code Distance $d$ balances physical device constraints against logical circuit requirements to ensure high-fidelity execution."
    },
    "qcsurfacecode_l3_q1": {
        "correct": 3,
        "exp": "In Physical Qubit Scaling with Distance, quantum error correction extracts error syndromes using ancilla stabilizers without measuring or destroying the encoded logical state."
    },
    "qcsurfacecode_l3_q2": {
        "correct": 0,
        "exp": "Formula $$d=3 \\to 17 \\text{ qubits}, \\quad d=5 \\to 49 \\text{ qubits}, \\quad d=27 \\to \\approx 1457 \\text{ physical qubits per logical qubit}$$ governs quadratic growth of physical qubits per encoded logical qubit: $n(d) = 2d^2 - 1$ by enforcing unitary operator mechanics and quantum state invariants."
    },
    "qcsurfacecode_l3_q3": {
        "correct": 0,
        "exp": "In advanced foundry engineering, Physical Qubit Scaling with Distance balances physical device constraints against logical circuit requirements to ensure high-fidelity execution."
    },
    "qcsurfacecode_l4_q1": {
        "correct": 1,
        "exp": "In The Fault-Tolerant Error Threshold (~1%), quantum error correction extracts error syndromes using ancilla stabilizers without measuring or destroying the encoded logical state."
    },
    "qcsurfacecode_l4_q2": {
        "correct": 2,
        "exp": "Formula $$P_L \\propto \\left(\\frac{p}{p_{\\text{th}}}\\right)^{\\frac{d+1}{2}} \\implies \\text{Suppression holds only below threshold}$$ governs when physical error rate $p < p_{\\text{th}} \\approx 1\\%$, increasing code distance exponentially suppresses logical error by enforcing unitary operator mechanics and quantum state invariants."
    },
    "qcsurfacecode_l4_q3": {
        "correct": 3,
        "exp": "In advanced foundry engineering, The Fault-Tolerant Error Threshold (~1%) balances physical device constraints against logical circuit requirements to ensure high-fidelity execution."
    },
    "qcsurfacecode_l5_q1": {
        "correct": 3,
        "exp": "In Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM), quantum error correction extracts error syndromes using ancilla stabilizers without measuring or destroying the encoded logical state."
    },
    "qcsurfacecode_l5_q2": {
        "correct": 3,
        "exp": "Formula $$\\min \\sum_{\\text{edges}} w_{ij} \\implies \\text{Calculates most likely error chains in real time}$$ governs representing defect detection events as graph nodes and pairing them with dijkstra/blossom algorithms by enforcing unitary operator mechanics and quantum state invariants."
    },
    "qcsurfacecode_l5_q3": {
        "correct": 1,
        "exp": "In advanced foundry engineering, Syndrome Graphs and Minimum-Weight Perfect Matching (MWPM) balances physical device constraints against logical circuit requirements to ensure high-fidelity execution."
    },
    "qcsurfacecode_l6_q1": {
        "correct": 2,
        "exp": "In Lattice Surgery for Fault-Tolerant Logic Gates, quantum error correction extracts error syndromes using ancilla stabilizers without measuring or destroying the encoded logical state."
    },
    "qcsurfacecode_l6_q2": {
        "correct": 3,
        "exp": "Formula $$\\text{Merge } \\to \\text{Joint Stabilizer Measurement} \\to \\text{Split} \\implies \\text{Fault-tolerant logical gate}$$ governs merging and splitting surface code patches to execute logical cnot and state routing without physical movement by enforcing unitary operator mechanics and quantum state invariants."
    },
    "qcsurfacecode_l6_q3": {
        "correct": 1,
        "exp": "In advanced foundry engineering, Lattice Surgery for Fault-Tolerant Logic Gates balances physical device constraints against logical circuit requirements to ensure high-fidelity execution."
    },
    "qcsurfacecode_l7_q1": {
        "correct": 3,
        "exp": "In 300mm Die Layout and Wiring Density in CFS OS, quantum error correction extracts error syndromes using ancilla stabilizers without measuring or destroying the encoded logical state."
    },
    "qcsurfacecode_l7_q2": {
        "correct": 1,
        "exp": "Formula $$\\text{CFS Via Density: } > 10^4 \\text{ coaxial cryogenic TSVs per } 20\\times 20\\,\\text{mm die}$$ governs engineering multi-layer metallization routing lines below superconducting surface code arrays by enforcing unitary operator mechanics and quantum state invariants."
    },
    "qcsurfacecode_l7_q3": {
        "correct": 2,
        "exp": "In advanced foundry engineering, 300mm Die Layout and Wiring Density in CFS OS balances physical device constraints against logical circuit requirements to ensure high-fidelity execution."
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
        "title": "Surface Code Level 1 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-QC-36-L1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in planar lattice architecture of the surface code and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering."
    },
    "2": {
        "title": "Surface Code Level 2 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-QC-36-L2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in topological protection and code distance $d$ and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering."
    },
    "3": {
        "title": "Surface Code Level 3 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-QC-36-L3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in physical qubit scaling with distance and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering."
    },
    "4": {
        "title": "Surface Code Level 4 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-QC-36-L4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the fault-tolerant error threshold (~1%) and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering."
    },
    "5": {
        "title": "Surface Code Level 5 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-QC-36-L5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in syndrome graphs and minimum-weight perfect matching (mwpm) and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering."
    },
    "6": {
        "title": "Surface Code Level 6 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-QC-36-L6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in lattice surgery for fault-tolerant logic gates and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering."
    },
    "7": {
        "title": "Surface Code Level 7 Certificate of Mastery",
        "sub": "ChipFoundryServices Professional Academic Accreditation \u2022 CFS-QC-36-L7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in 300mm die layout and wiring density in cfs os and verified quantum computing architecture, gate synthesis, and cryogenic hardware engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsqc36' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-QC-36-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_qcsurfacecode_1() {

                var v1 = parseFloat(document.getElementById('qcsurfacecode_l1_c1').value);
                var v2 = parseFloat(document.getElementById('qcsurfacecode_l1_c2').value);
                var val = ((v1 * 1.42) + (v2 * 0.88) * (1 * 0.75)).toFixed(3);
                document.getElementById('qcsurfacecode_l1_r1').innerText = val + ' Metric (Tier 1)';
                document.getElementById('qcsurfacecode_l1_r2').innerText = Math.abs(val) > 12 ? 'High-Performance Fault-Tolerant Regime' : 'Coherent NISQ-Optimized Regime';
            
}
function updateLab_qcsurfacecode_2() {

                var v1 = parseFloat(document.getElementById('qcsurfacecode_l2_c1').value);
                var v2 = parseFloat(document.getElementById('qcsurfacecode_l2_c2').value);
                var val = ((v1 * 1.42) + (v2 * 0.88) * (2 * 0.75)).toFixed(3);
                document.getElementById('qcsurfacecode_l2_r1').innerText = val + ' Metric (Tier 2)';
                document.getElementById('qcsurfacecode_l2_r2').innerText = Math.abs(val) > 12 ? 'High-Performance Fault-Tolerant Regime' : 'Coherent NISQ-Optimized Regime';
            
}
function updateLab_qcsurfacecode_3() {

                var v1 = parseFloat(document.getElementById('qcsurfacecode_l3_c1').value);
                var v2 = parseFloat(document.getElementById('qcsurfacecode_l3_c2').value);
                var val = ((v1 * 1.42) + (v2 * 0.88) * (3 * 0.75)).toFixed(3);
                document.getElementById('qcsurfacecode_l3_r1').innerText = val + ' Metric (Tier 3)';
                document.getElementById('qcsurfacecode_l3_r2').innerText = Math.abs(val) > 12 ? 'High-Performance Fault-Tolerant Regime' : 'Coherent NISQ-Optimized Regime';
            
}
function updateLab_qcsurfacecode_4() {

                var v1 = parseFloat(document.getElementById('qcsurfacecode_l4_c1').value);
                var v2 = parseFloat(document.getElementById('qcsurfacecode_l4_c2').value);
                var val = ((v1 * 1.42) + (v2 * 0.88) * (4 * 0.75)).toFixed(3);
                document.getElementById('qcsurfacecode_l4_r1').innerText = val + ' Metric (Tier 4)';
                document.getElementById('qcsurfacecode_l4_r2').innerText = Math.abs(val) > 12 ? 'High-Performance Fault-Tolerant Regime' : 'Coherent NISQ-Optimized Regime';
            
}
function updateLab_qcsurfacecode_5() {

                var v1 = parseFloat(document.getElementById('qcsurfacecode_l5_c1').value);
                var v2 = parseFloat(document.getElementById('qcsurfacecode_l5_c2').value);
                var val = ((v1 * 1.42) + (v2 * 0.88) * (5 * 0.75)).toFixed(3);
                document.getElementById('qcsurfacecode_l5_r1').innerText = val + ' Metric (Tier 5)';
                document.getElementById('qcsurfacecode_l5_r2').innerText = Math.abs(val) > 12 ? 'High-Performance Fault-Tolerant Regime' : 'Coherent NISQ-Optimized Regime';
            
}
function updateLab_qcsurfacecode_6() {

                var v1 = parseFloat(document.getElementById('qcsurfacecode_l6_c1').value);
                var v2 = parseFloat(document.getElementById('qcsurfacecode_l6_c2').value);
                var val = ((v1 * 1.42) + (v2 * 0.88) * (6 * 0.75)).toFixed(3);
                document.getElementById('qcsurfacecode_l6_r1').innerText = val + ' Metric (Tier 6)';
                document.getElementById('qcsurfacecode_l6_r2').innerText = Math.abs(val) > 12 ? 'High-Performance Fault-Tolerant Regime' : 'Coherent NISQ-Optimized Regime';
            
}
function updateLab_qcsurfacecode_7() {

                var v1 = parseFloat(document.getElementById('qcsurfacecode_l7_c1').value);
                var v2 = parseFloat(document.getElementById('qcsurfacecode_l7_c2').value);
                var val = ((v1 * 1.42) + (v2 * 0.88) * (7 * 0.75)).toFixed(3);
                document.getElementById('qcsurfacecode_l7_r1').innerText = val + ' Metric (Tier 7)';
                document.getElementById('qcsurfacecode_l7_r2').innerText = Math.abs(val) > 12 ? 'High-Performance Fault-Tolerant Regime' : 'Coherent NISQ-Optimized Regime';
            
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
    updateLab_qcsurfacecode_1();
    updateLab_qcsurfacecode_2();
    updateLab_qcsurfacecode_3();
    updateLab_qcsurfacecode_4();
    updateLab_qcsurfacecode_5();
    updateLab_qcsurfacecode_6();
    updateLab_qcsurfacecode_7();
    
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
