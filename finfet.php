<?php
// CFS FinFET
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>FinFET | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS FinFET: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The monumental architectural transition from 2D planar to 3D tri-gate multi-fin transistors: electrostatic wrap-around control, suppression of Short-Channel Effects (SCE), subthreshold swing steepening, fin width/height scaling, parasitic 3D fin capacitance, and self-aligned spacer quadruple patterning (SAQP).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/finfet.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="FinFET | CFS Masterclasses">
    <meta property="og:description" content="The monumental architectural transition from 2D planar to 3D tri-gate multi-fin transistors: electrostatic wrap-around control, suppression of Short-Channel Effects (SCE), subthreshold swing steepening, fin width/height scaling, parasitic 3D fin capacitance, and self-aligned spacer quadruple patterning (SAQP).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/finfet.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/finfet.php" style="color: #76b900; font-weight: 700;">FinFET <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Tri-Gate Electrostatics, Fin Aspect Ratio & Quantum Confinement
    </div>
    <h1>FinFET</h1>
    <p>The monumental architectural transition from 2D planar to 3D tri-gate multi-fin transistors: electrostatic wrap-around control, suppression of Short-Channel Effects (SCE), subthreshold swing steepening, fin width/height scaling, parasitic 3D fin capacitance, and self-aligned spacer quadruple patterning (SAQP).</p>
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

<!-- LEVEL 1: THE 3D SHARK FIN TRANSISTOR -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The 3D Shark Fin Transistor</div>
            <div class="level-subtitle">Discover how transistors stood up into 3D shark fins so the gate could hug the electric current from three sides and stop power leaks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Leaky Flat Transistor Problem</h3>
                <p>For 50 years, transistors were completely flat like microscopic pancakes. But as scientists shrunk them smaller than 30 nanometers, the gate on top lost control of electrons sneaking through the bottom of the silicon, like water slipping beneath a bathroom door.</p>
                <p>Computers began burning hot and draining phone batteries even when sitting idle in your pocket! Engineers needed a brand-new 3D shape where the gate could grab the channel from all sides.</p>
                <ul>
                    <li><strong>Planar Subsurface Leakage:</strong> Electrons sneak through the bottom of flat silicon far from the top gate.</li><li><strong>Excessive Idle Heat:</strong> Leakage wasted up to 50% of the total battery power in mobile devices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Planar Leakage}: I_{\text{OFF, planar}} \gg I_{\text{OFF, target}} \quad\text{(Loss of gate electrostatic control)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Enter the Fin: Hugging from Three Sides</h3>
                <p>In 1999, Dr. Chenming Hu and his team at UC Berkeley invented the FinFET: they stood the silicon up into a thin vertical fin that looks just like a shark fin swimming through the ocean.</p>
                <p>The metal gate drapes across the top and wraps down both the left and right sidewalls. With the gate squeezing from three sides simultaneously, electrons have nowhere to hide!</p>
                <ul>
                    <li><strong>Tri-Gate Architecture:</strong> One gate wraps around the left side, top, and right side of the fin.</li><li><strong>Zero Bottom Escape:</strong> Thin fin forces all mobile electrons within nanometers of the gate insulator.</li><li><strong>90% Less Leakage:</strong> Standby power leakage dropped by over 10x compared to flat planar transistors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tri-Gate Coverage}: \text{Channel Perimeter} = 2 \cdot H_{\text{fin}} + W_{\text{fin}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>More Current with Tall Fins: Effective Width</h3>
                <p>In flat transistors, getting more current required making the transistor wider across the chip surface, taking up precious real estate.</p>
                <p>In a FinFET, engineers can make the fin taller! A tall vertical fin packs enormous channel area into a tiny wafer footprint, allowing microchips to run twice as fast without growing any larger.</p>
                <ul>
                    <li><strong>Effective Width ($W_{eff}$):</strong> Current travels along both sidewalls plus the top face.</li><li><strong>Footprint Efficiency:</strong> Silicon area occupied is just the narrow base width $W_{\text{fin}}$.</li><li><strong>Multi-Fin Arrays:</strong> Transistors place 2, 3, or 4 fins side-by-side like a radiator to drive massive currents.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$W_{\text{eff}} = N_{\text{fins}} \times (2 H_{\text{fin}} + W_{\text{fin}})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ FinFET Lab 1</div>
            <div class="lab-title">Interactive FinFET Shark Fin Sizer</div>
            <div class="lab-subtitle">Adjust fin height, fin width, and the number of parallel fins to calculate effective electrical channel width and compare drive current against a flat planar transistor.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Height $H_{fin}$ (nm)</span><span class="ctrl-val" id="fin1_h_val">50 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin1_h" min="20" max="80" step="5" value="50" oninput="document.getElementById('fin1_h_val').innerText = this.value + ' nm'; updateLab_finfet_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Width $W_{fin}$ (nm)</span><span class="ctrl-val" id="fin1_w_val">7 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin1_w" min="5" max="20" step="1" value="7" oninput="document.getElementById('fin1_w_val').innerText = this.value + ' nm'; updateLab_finfet_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Count $N_{fins}$</span><span class="ctrl-val" id="fin1_nf_val">2 fins</span></div>
                    <input type="range" class="ctrl-slider" id="fin1_nf" min="1" max="4" step="1" value="2" oninput="document.getElementById('fin1_nf_val').innerText = this.value + ' fins'; updateLab_finfet_1();">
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
                <div class="ro-label">Effective Width $W_{eff}$</div>
                <div class="ro-val" id="fin1_weff">214 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Drive Current $I_{ON}$</div>
                <div class="ro-val" id="fin1_ion">257 µA</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Current Density vs 2D</div>
                <div class="ro-val" id="fin1_boost">15.3 × Planar</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Level 1 Assessment: FinFET 3D Concepts</div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l1_q1">
            <div class="quiz-q-text">Why did computer chips transition from flat planar transistors to 3D FinFETs around the 22nm node?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l1_q1', 0)">A) Flat transistors leaked too much standby current because the top gate could not control deep electrons</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q1', 1)">B) Planar transistors were illegal under environmental regulations</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q1', 2)">C) FinFETs were painted bright green to absorb sunlight</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q1', 3)">D) 3D fins allowed transistors to play music directly without speakers</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l1_q2">
            <div class="quiz-q-text">What is the formula for the effective electrical channel width (W_eff) of a single tri-gate FinFET with fin height H and fin width W?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l1_q2', 0)">A) W_eff = 2 * H_fin + W_fin</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q2', 1)">B) W_eff = H_fin * W_fin</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q2', 2)">C) W_eff = H_fin / W_fin</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q2', 3)">D) W_eff = 2 * (H_fin + W_fin)^2</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l1_q3">
            <div class="quiz-q-text">How can chip designers increase the drive current of a FinFET circuit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l1_q3', 0)">A) By placing multiple fins side-by-side in parallel under the same gate</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q3', 1)">B) By freezing the chip in liquid carbon dioxide</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q3', 2)">C) By making the fin out of plastic instead of silicon</button>                <button class="quiz-option" onclick="checkQuiz('fin_l1_q3', 3)">D) By removing the gate dielectric insulator</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: FinFET Apprentice</h4>
            <p>Conferred for mastering the architectural leap from 2D planar transistors to 3D tri-gate FinFETs, effective width calculations, and wrap-around gate leakage control.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfin1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TRI-GATE CONDUCTION & FIN DEPOPULATION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Tri-Gate Conduction & Fin Depopulation</div>
            <div class="level-subtitle">Learn how the tri-gate wraps the fin, why fin current is quantized in discrete steps, and how Self-Aligned Quadruple Patterning (SAQP) carves fins thinner than light.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Tri-Gate vs Double-Gate Electrostatics</h3>
                <p>In an ideal FinFET, the gate covers both vertical sidewalls and the top surface (Tri-Gate). If the top oxide is deliberately made very thick (hard mask), conduction occurs strictly on the two vertical sidewalls (Double-Gate FinFET).</p>
                <p>Double-gate operation avoids corner electric field crowding where the top and side oxides meet, while tri-gate operation delivers approximately 15-20% higher total current for the same fin pitch.</p>
                <ul>
                    <li><strong>Tri-Gate:</strong> Top corner rounding is required to prevent early localized dielectric breakdown.</li><li><strong>Double-Gate (FinFET):</strong> Uses a dielectric cap on top; channel inversion occurs purely on (110) sidewall crystal planes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Corner Rounding Radius}: r_{\text{corner}} \ge 2.5\ \text{nm} \quad\text{(Prevents electric field divergence)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantized Channel Width & Fin Depopulation</h3>
                <p>In planar design, a circuit designer could set channel width to any continuous value: $W = 127\ \text{nm}, 143\ \text{nm}$, etc. In FinFETs, channel width is quantized: $W_{\text{eff}} = N \times W_{\text{unit}}$.</p>
                <p>To shrink the area of logic standard cells from one technology generation to the next, foundries engage in <strong>Fin Depopulation</strong>: reducing standard cell height from 3 fins per transistor down to 2 fins, and finally to a single tall fin (1-fin cells at 5nm/3nm).</p>
                <ul>
                    <li><strong>Quantized Drive:</strong> You can only have 1 fin, 2 fins, or 3 fins; no fractional fins exist.</li><li><strong>Cell Height Scaling:</strong> Standard cell track height dropped from 9T (9 metal pitches) to 7.5T, 6T, and 5T.</li><li><strong>Taller Fins:</strong> To maintain circuit speed with fewer fins, foundries grew fin aspect ratios to over $8:1$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cell Height} = N_{\text{tracks}} \times \text{Metal Pitch} \quad [T = \text{tracks}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Carving 7nm Fins: SAQP Multi-Patterning</h3>
                <p>Deep Ultraviolet (DUV) lithography cannot directly print a 7nm line because light diffraction blurs features below $\sim 40\ \text{nm}$. Foundries invented Self-Aligned Spacer Multi-Patterning (SADP and SAQP).</p>
                <p>A sacrificial mandrel is printed with light. Atomic layer deposition deposits a thin conformal spacer film on the mandrel sidewalls. Etching away the mandrel leaves two ultra-thin spacer ribs (SADP, $2\times$ pitch division). Repeating this process creates four fins from one lithography pass (SAQP, $4\times$ pitch division)!</p>
                <ul>
                    <li><strong>Mandrel & Spacer:</strong> Conformal ALD film thickness dictates fin width ($W_{\text{fin}}$) with sub-nanometer accuracy.</li><li><strong>Pitch Division:</strong> Converts a 100 nm lithography pitch down to a 25 nm fin pitch ($FP$).</li><li><strong>Fin Deposition Precision:</strong> Spacer thickness variability is $&lt; 0.3\ \text{nm}$ $3\sigma$ across full 300 mm wafers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SAQP Pitch}: P_{\text{fin}} = \frac{P_{\text{mandrel}}}{4} \quad\text{(Quarter-pitch multiplication)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ FinFET Lab 2</div>
            <div class="lab-title">Fin Pitch & SAQP Multi-Patterning Engine</div>
            <div class="lab-subtitle">Configure mandrel pitch, spacer deposition thickness, and fin height to model multi-patterned fin density and cell drive strength.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Mandrel Pitch (nm)</span><span class="ctrl-val" id="fin2_pmand_val">120 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin2_pmand" min="80" max="160" step="10" value="120" oninput="document.getElementById('fin2_pmand_val').innerText = this.value + ' nm'; updateLab_finfet_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spacer ALD Thickness (nm)</span><span class="ctrl-val" id="fin2_tspac_val">7 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin2_tspac" min="5" max="15" step="1" value="7" oninput="document.getElementById('fin2_tspac_val').innerText = this.value + ' nm'; updateLab_finfet_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Height $H_{fin}$ (nm)</span><span class="ctrl-val" id="fin2_hfin_val">55 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin2_hfin" min="35" max="75" step="5" value="55" oninput="document.getElementById('fin2_hfin_val').innerText = this.value + ' nm'; updateLab_finfet_2();">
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
                <div class="ro-label">Final Fin Pitch (SAQP)</div>
                <div class="ro-val" id="fin2_fpitch">30 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fin Width $W_{fin}$</div>
                <div class="ro-val" id="fin2_wfin">7 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fin Aspect Ratio ($H/W$)</div>
                <div class="ro-val" id="fin2_ar">7.9 : 1</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Width Density</div>
                <div class="ro-val" id="fin2_weff_dens">3.9 µm/µm</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Level 2 Assessment: Tri-Gate Processing & Quantization</div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l2_q1">
            <div class="quiz-q-text">What does 'quantized channel width' mean for a circuit designer using FinFET technology?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l2_q1', 0)">A) Channel width can only be changed in integer increments of fin units (1 fin, 2 fins, 3 fins), not continuously</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q1', 1)">B) The transistor only works when plugged into an atomic clock</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q1', 2)">C) The silicon channel disappears at room temperature</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q1', 3)">D) Gate voltage must always equal Planck's constant</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l2_q2">
            <div class="quiz-q-text">How does Self-Aligned Quadruple Patterning (SAQP) generate fins with a 24nm pitch using lithography tools that can only resolve 96nm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l2_q2', 0)">A) By performing two successive rounds of sacrificial mandrel deposition and conformal spacer etching (2 x 2 = 4x pitch division)</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q2', 1)">B) By using a magnifying glass in reverse</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q2', 2)">C) By slicing the wafer with a razor blade four times</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q2', 3)">D) By running the stepper at four times the speed of sound</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l2_q3">
            <div class="quiz-q-text">What is the purpose of 'Fin Depopulation' in advanced standard cell library design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l2_q3', 0)">A) Reducing the number of fins per transistor from 3 or 2 down to 1 to reduce standard cell height and chip area</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q3', 1)">B) Removing all transistors from the chip to save silicon</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q3', 2)">C) Deleting unused files from the design hard drive</button>                <button class="quiz-option" onclick="checkQuiz('fin_l2_q3', 3)">D) Banning fins on weekends to conserve electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: FinFET Fabrication Specialist</h4>
            <p>Conferred for demonstrating competence in SAQP multi-patterning pitch multiplication, tri-gate sidewall electrostatics, and quantized standard cell layout architecture.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfin2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SHORT-CHANNEL EFFECTS & SUBTHRESHOLD SWING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Short-Channel Effects & Subthreshold Swing</div>
            <div class="level-subtitle">Discover the electrostatic natural length, suppression of DIBL, and why FinFETs use an undoped channel to eliminate Random Dopant Fluctuation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Natural Electrostatic Scale Length: Lambda</h3>
                <p>To understand why a 3D FinFET controls short-channel effects better than a 2D planar transistor, physicists calculate the <strong>Natural Electrostatic Scale Length ($\lambda$)</strong>.</p>
                <p>In a planar MOSFET, $\lambda_{\text{planar}} \approx \sqrt{\frac{\varepsilon_{\text{si}}}{\varepsilon_{\text{ox}}} t_{\text{ox}} x_j}$, which depends on junction depth. In a double-gate FinFET, $\lambda_{\text{fin}} \approx \sqrt{\frac{\varepsilon_{\text{si}}}{2 \varepsilon_{\text{ox}}} t_{\text{ox}} W_{\text{fin}}}$. By making the fin narrow ($W_{\text{fin}} \le L_g / 2$), the gate maintains full electrostatic control!</p>
                <ul>
                    <li><strong>Scale Ratio Rule:</strong> Gate length must satisfy $L_g \ge 3 \times \lambda_{\text{fin}}$ to eliminate punch-through.</li><li><strong>Fin Thinning:</strong> Narrow fin width ($W_{\text{fin}} \approx 6\text{–}8\ \text{nm}$) is the single most powerful lever to suppress short-channel effects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{fin}} = \sqrt{\frac{\varepsilon_{\text{si}}}{2 \varepsilon_{\text{ox}}} t_{\text{ox}} W_{\text{fin}}} \quad\implies\quad L_g \ge 3 \lambda_{\text{fin}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Subthreshold Swing & DIBL Suppression</h3>
                <p>Subthreshold Swing ($SS$) measures how many millivolts of gate voltage are needed to change drain current by a factor of 10. In planar transistors below 32nm, $SS$ degraded to over $95\ \text{mV/dec}$.</p>
                <p>Because the FinFET gate surrounds the thin body with zero body depletion capacitance ($C_{\text{dep}} \approx 0$), its body factor $m = 1 + C_{\text{dep}}/C_{\text{ox}} \to 1.0$. The subthreshold swing approaches the theoretical thermal Boltzmann limit of $60\ \text{mV/dec}$ at $300\ \text{K}$!</p>
                <ul>
                    <li><strong>Steep Turn-Off:</strong> Low $SS$ ($&lt; 68\ \text{mV/dec}$) allows lowering $V_{DD}$ to $0.7\ \text{V}$ without sacrificing $I_{\text{ON}}/I_{\text{OFF}}$ ratio.</li><li><strong>DIBL Mitigation:</strong> Drain-Induced Barrier Lowering drops from $&gt; 120\ \text{mV/V}$ in planar to $&lt; 35\ \text{mV/V}$ in FinFETs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SS = 2.3 \frac{k_B T}{q} \left(1 + \frac{C_{\text{dep}}}{C_{\text{ox}}}\right) \xrightarrow{C_{\text{dep}} \to 0} 60\ \text{mV/dec at } 300\text{K}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>The Undoped Channel & Elimination of RDF</h3>
                <p>In planar transistors, heavy channel doping ($&gt; 10^{18}\ \text{cm}^{-3}$) was mandatory to stop drain punch-through. But at 20nm, an entire transistor channel contains only about 50 dopant atoms!</p>
                <p>Poisson statistical variation in counting 50 atoms caused catastrophic threshold voltage mismatch between neighboring transistors (<strong>Random Dopant Fluctuation - RDF</strong>). FinFETs solve this by using an <strong>undoped (intrinsic) silicon fin</strong>; the wrap-around gate provides electrostatic isolation with zero dopants needed!</p>
                <ul>
                    <li><strong>Zero Channel Dopants:</strong> Fin body is intrinsic ($N_A &lt; 10^{15}\ \text{cm}^{-3}$), eliminating dopant impurity scattering.</li><li><strong>Mobility Surge:</strong> Carrier mobility increases by $30\text{–}50\%$ due to pristine, collision-free crystal lattice.</li><li><strong>RDF Vanishes:</strong> Pelgrom mismatch coefficient $A_{VT}$ drops by over $60\%$, enabling ultra-low-voltage SRAM caches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{V_{TH}} = \frac{q}{C_{\text{ox}}} \sqrt{\frac{N_A W_{\text{dep}}}{3 W L}} \xrightarrow{N_A \to 0} \sigma_{\text{RDF}} \approx 0$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ FinFET Lab 3</div>
            <div class="lab-title">FinFET Subthreshold & DIBL Electrostatics Lab</div>
            <div class="lab-subtitle">Vary fin width W_fin and gate length L_g to calculate natural scale length lambda, subthreshold swing, and Drain-Induced Barrier Lowering.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Width $W_{fin}$ (nm)</span><span class="ctrl-val" id="fin3_wfin_val">7 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin3_wfin" min="5" max="18" step="1" value="7" oninput="document.getElementById('fin3_wfin_val').innerText = this.value + ' nm'; updateLab_finfet_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Length $L_g$ (nm)</span><span class="ctrl-val" id="fin3_lg_val">18 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin3_lg" min="12" max="35" step="1" value="18" oninput="document.getElementById('fin3_lg_val').innerText = this.value + ' nm'; updateLab_finfet_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dielectric EOT (nm)</span><span class="ctrl-val" id="fin3_eot_val">0.9 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin3_eot" min="0.7" max="1.5" step="0.1" value="0.9" oninput="document.getElementById('fin3_eot_val').innerText = this.value + ' nm'; updateLab_finfet_3();">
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
                <div class="ro-label">Natural Length $\lambda$</div>
                <div class="ro-val" id="fin3_lambda">3.1 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Scale Ratio $L_g / \lambda$</div>
                <div class="ro-val" id="fin3_ratio">5.8 (Excellent)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Subthreshold Swing</div>
                <div class="ro-val" id="fin3_ss">64.8 mV/dec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">DIBL</div>
                <div class="ro-val" id="fin3_dibl">28 mV/V</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Level 3 Assessment: FinFET Electrostatics & DIBL</div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l3_q1">
            <div class="quiz-q-text">What is the primary design requirement relating gate length (L_g) to the natural electrostatic scale length (lambda) to prevent severe short-channel effects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l3_q1', 0)">A) Gate length should satisfy L_g &gt;= 3 * lambda</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q1', 1)">B) Gate length should be exactly 0.5 * lambda</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q1', 2)">C) Gate length is completely independent of lambda</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q1', 3)">D) lambda must exceed gate length by a factor of 10</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l3_q2">
            <div class="quiz-q-text">Why does a FinFET approach the ideal theoretical subthreshold swing of ~60 mV/dec at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l3_q2', 0)">A) The fully depleted thin fin has virtually zero body depletion capacitance (C_dep ≈ 0), driving body factor m ≈ 1.0</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q2', 1)">B) FinFETs are cooled with liquid helium during standard operation</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q2', 2)">C) FinFET channels conduct light waves instead of electric charges</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q2', 3)">D) The gate dielectric has infinite thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l3_q3">
            <div class="quiz-q-text">What major yield and mismatch problem in planar nanoscale transistors was solved by using an undoped channel in FinFETs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l3_q3', 0)">A) Random Dopant Fluctuation (RDF) caused by statistical variation in counting small numbers of dopant atoms</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q3', 1)">B) Silicon wafers warping into potato chips during transport</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q3', 2)">C) Cosmic rays evaporating the aluminum wires</button>                <button class="quiz-option" onclick="checkQuiz('fin_l3_q3', 3)">D) Chemical acid dissolving the motherboard</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: FinFET Device Physicist</h4>
            <p>Conferred for mastering the electrostatic scale length lambda, subthreshold swing thermodynamics, and undoped channel Random Dopant Fluctuation elimination.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfin3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PAO-SAH 3D POTENTIAL & QUANTUM FIN CONFINEMENT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Pao-Sah 3D Potential & Quantum Fin Confinement</div>
            <div class="level-subtitle">Formulate 3D Poisson-Schrödinger electrostatics, quantum size confinement in sub-10nm fins, and crystal orientation mobility engineering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>3D Poisson Electrostatics & Volume Inversion</h3>
                <p>In planar MOSFETs, carriers are confined to a 2D sheet directly against the oxide interface (surface inversion). In a FinFET where fin width is smaller than the depletion width ($W_{\text{fin}} &lt; 2 W_{\text{dep}}$), the potential profiles from both sidewalls merge in the center of the fin.</p>
                <p>This creates <strong>Volume Inversion</strong>: conduction carriers flow straight down the pristine center of the silicon crystal body, away from rough dielectric interface scattering, yielding exceptional carrier mobility and higher current.</p>
                <ul>
                    <li><strong>Volume Inversion Regime:</strong> Electrostatic potential in the center of the fin $\psi_{\text{center}}$ rises above $2\phi_B$ before surface inversion saturates.</li><li><strong>Reduced Interface Scattering:</strong> Carriers in the body core avoid oxide surface roughness and dangling bond traps.</li><li><strong>Transconductance Peak:</strong> Volume inversion provides a high transconductance-to-current ratio ($g_m / I_D$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla^2 \psi(x,y) = -\frac{q}{\varepsilon_{\text{si}}} \left(p - n + N_D^+ - N_A^-\right) \quad\implies\quad n(x,y) = n_i \exp\left(\frac{q \psi(x,y)}{k_B T}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantum Size Confinement & Subband Splitting</h3>
                <p>When fin width $W_{\text{fin}}$ drops below $8\ \text{nm}$, the de Broglie wavelength of conduction electrons ($\lambda_{\text{dB}} \approx 5\text{–}7\ \text{nm}$ in Si) is comparable to the physical fin width. The fin acts as a 1D quantum well!</p>
                <p>Continuous energy bands split into discrete 1D subbands. The lowest quantized ground state energy $E_0$ shifts upward by tens of millielectronvolts, effectively increasing the bandgap of the silicon fin and shifting threshold voltage $V_{\text{TH}}$ positive.</p>
                <ul>
                    <li><strong>Ground State Energy Shift:</strong> $\Delta E_0 \approx \frac{\hbar^2 \pi^2}{2 m^* W_{\text{fin}}^2}$, causing $V_{\text{TH}}$ to increase rapidly as $W_{\text{fin}}$ narrows.</li><li><strong>Effective Bandgap Widening:</strong> Ultrathin silicon fins exhibit an effective bandgap $E_g &gt; 1.12\ \text{eV}$.</li><li><strong>Quantum Capacitance ($C_Q$):</strong> Finite 2D/1D density of states limits gate capacitance: $1/C_{\text{total}} = 1/C_{\text{ox}} + 1/C_Q$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_n = \frac{\hbar^2 \pi^2 n^2}{2 m_x^* W_{\text{fin}}^2} \quad\implies\quad \Delta V_{\text{TH, quantum}} \approx \frac{\Delta E_0}{q} \propto \frac{1}{W_{\text{fin}}^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Crystal Orientation & Anisotropic Mobility</h3>
                <p>FinFET vertical sidewalls have a different crystallographic orientation than standard planar wafers. On a standard (100) silicon wafer with fins running along the [110] notch direction, the vertical sidewall surfaces are (110) crystal planes!</p>
                <p>In silicon, hole mobility is over $2\times$ higher on (110) surfaces than on (100) surfaces, giving p-channel FinFETs an automatic performance boost! Conversely, electron mobility is highest on (100), requiring foundries to optimize fin channel layout angles.</p>
                <ul>
                    <li><strong>(110) Sidewalls:</strong> Exceptional hole mobility ($\mu_h \approx 220\ \text{cm}^2/\text{V}\cdot\text{s}$), closing the historical NMOS-PMOS performance gap.</li><li><strong>(100) Sidewalls:</strong> Achieved by rotating fins $45^\circ$ to the wafer flat, optimizing electron mobility ($\mu_e$).</li><li><strong>Epitaxial Growth Anisotropy:</strong> SiGe source/drain facets grow along {111} diamond planes, forming diamond-shaped source/drain pads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_{\text{hole,(110)}} \approx 2.2 \times \mu_{\text{hole,(100)}} \quad\text{(Major boost for pFET FinFETs)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ FinFET Lab 4</div>
            <div class="lab-title">FinFET Quantum Subband & Mobility Simulator</div>
            <div class="lab-subtitle">Calculate quantum confinement energy shifts, effective bandgap widening, and crystal-orientation-dependent electron/hole mobility as a function of fin width.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Width $W_{fin}$ (nm)</span><span class="ctrl-val" id="fin4_wfin_val">6 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin4_wfin" min="4" max="14" step="1" value="6" oninput="document.getElementById('fin4_wfin_val').innerText = this.value + ' nm'; updateLab_finfet_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sidewall Orientation</span><span class="ctrl-val" id="fin4_orient_val">1 (1=(110), 2=(100))</span></div>
                    <input type="range" class="ctrl-slider" id="fin4_orient" min="1" max="2" step="1" value="1" oninput="document.getElementById('fin4_orient_val').innerText = this.value + ' (1=(110), 2=(100))'; updateLab_finfet_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Temperature (K)</span><span class="ctrl-val" id="fin4_temp_val">300 K</span></div>
                    <input type="range" class="ctrl-slider" id="fin4_temp" min="77" max="350" step="25" value="300" oninput="document.getElementById('fin4_temp_val').innerText = this.value + ' K'; updateLab_finfet_4();">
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
                <div class="ro-label">Confinement Shift $\Delta E_0$</div>
                <div class="ro-val" id="fin4_e0">48 meV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Bandgap $E_g$</div>
                <div class="ro-val" id="fin4_eg">1.168 eV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Electron Mobility $\mu_e$</div>
                <div class="ro-val" id="fin4_mue">340 cm²/V·s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hole Mobility $\mu_h$</div>
                <div class="ro-val" id="fin4_muh">195 cm²/V·s</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Level 4 Assessment: Quantum Confinement & Anisotropy</div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l4_q1">
            <div class="quiz-q-text">What is 'volume inversion' in a thin-body FinFET?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l4_q1', 0)">A) The phenomenon where inversion charge flows down the center of the silicon fin rather than being confined strictly to the surface interfaces</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q1', 1)">B) The wafer flipping upside-down during manufacturing</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q1', 2)">C) The channel turning from silicon into diamond under high voltage</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q1', 3)">D) The transistor running backwards to generate electrical power</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l4_q2">
            <div class="quiz-q-text">What physical consequence occurs when fin width W_fin is scaled down below 7nm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l4_q2', 0)">A) Quantum size confinement splits energy bands into discrete 1D subbands, raising ground state energy and shifting V_TH positive</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q2', 1)">B) The silicon crystal instantly melts into a puddle</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q2', 2)">C) The transistor loses its magnetic dipole moment</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q2', 3)">D) Electrons stop having mass</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l4_q3">
            <div class="quiz-q-text">Why do p-channel FinFETs fabricated with standard notch orientation perform significantly better than planar pMOSFETs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l4_q3', 0)">A) Their vertical sidewalls expose (110) silicon crystal planes where hole mobility is more than 2x higher than on standard (100) planes</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q3', 1)">B) They are injected with liquid helium during switching</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q3', 2)">C) They utilize copper gates instead of aluminum</button>                <button class="quiz-option" onclick="checkQuiz('fin_l4_q3', 3)">D) PMOS transistors in FinFET do not require source contacts</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Quantum Fin Physicist</h4>
            <p>Conferred for rigorous derivation of volume inversion electrostatics, sub-10nm quantum subband quantization, and anisotropic crystal orientation mobility engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfin4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: PARASITIC 3D CAPACITANCE & FIN RESISTANCE OPTIMIZATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Parasitic 3D Capacitance & Fin Resistance Optimization</div>
            <div class="level-subtitle">Model complex 3D fringe capacitances, raised source/drain epitaxy, uniaxial channel strain, and sub-10nm contact resistance bottlenecks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>3D Parasitic Capacitance Breakdown</h3>
                <p>While FinFETs deliver exceptional channel electrostatic control, their 3D geometry introduces severe parasitic capacitances: gate-to-source/drain fringe capacitance, fin-to-fin coupling capacitance, and corner parasitic capacitance.</p>
                <p>In dense FinFET circuits, parasitic capacitance ($C_{\text{par}}$) accounts for over 50% of the total gate load capacitance ($C_{\text{total}} = C_{\text{int}} + C_{\text{par}}$), limiting the intrinsic ring oscillator gate delay metric $\tau = (C_{\text{total}} V_{DD}) / I_{\text{eff}}$.</p>
                <ul>
                    <li><strong>Fringe Capacitance ($C_{\text{of}}$):</strong> Electric field lines arching from gate sidewalls to raised epitaxial source/drain pads.</li><li><strong>Fin-to-Fin Parasitic ($C_{\text{fin-fin}}$):</strong> Capacitive coupling between tightly packed adjacent fins at sub-30nm pitch.</li><li><strong>Low-k Spacers:</strong> Replacing $Si_3N_4$ ($\kappa \approx 7.5$) with low-k materials like $SiCO$ or air spacers ($\kappa &lt; 4.0$) is mandatory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{total}} = C_{\text{inv}} + 2 \left(C_{\text{of}} + C_{\text{corner}} + C_{\text{epi}}\right) \quad [\text{fF/}\mu\text{m}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Raised Source/Drain Epitaxy & Embedded Strain</h3>
                <p>Because the fin is only 6-8 nm wide, contacting the bare silicon fin directly would result in astronomical contact resistance. Foundries grow diamond-shaped <strong>Raised Source/Drain (RSD)</strong> epitaxy using selective chemical vapor deposition.</p>
                <p>For pFETs, embedded silicon-germanium ($Si_{1-x}Ge_x$ with $x \approx 0.5$) has a larger lattice constant than silicon, exerting massive <strong>uniaxial compressive strain</strong> along the channel that boosts hole mobility by $&gt; 100\%$. For nFETs, phosphorus-doped silicon ($Si:P$) provides tensile strain.</p>
                <ul>
                    <li><strong>Diamond Faceting:</strong> Epitaxial growth naturally terminates on slow-growing {111} crystal facets.</li><li><strong>Contact Area Expansion:</strong> Raised epi expands contact area by $&gt; 4\times$, slashing access resistance.</li><li><strong>Uniaxial Stress:</strong> Stress levels exceed $2.5\ \text{GPa}$, splitting valence heavy-hole and light-hole subbands.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Compressive Stress}: \sigma_{xx} = \frac{E}{1-\nu} \left(\frac{a_{\text{SiGe}} - a_{\text{Si}}}{a_{\text{Si}}}\right) \approx 2.5\ \text{GPa}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Contact Resistivity & Silicide/Germanide Engineering</h3>
                <p>As technology nodes scaled from 14nm to 5nm, the source/drain contact area shrank below $100\ \text{nm}^2$. Contact resistance $R_c = 
ho_c / A_{\text{contact}}$ threatened to consume the entire voltage budget.</p>
                <p>To keep $R_c &lt; 20\ \Omega\cdot\mu\text{m}$, contact resistivity must drop below $
ho_c \le 1.5 \times 10^{-9}\ \Omega\cdot\text{cm}^2$. This requires ultra-heavy dopant activation ($&gt; 10^{21}\ \text{cm}^{-3}$) and titanium/nickel germanosilicide contacts ($TiSi_xGe_y$) with sub-0.2 eV Schottky barrier height.</p>
                <ul>
                    <li><strong>Quantum Contact Bottleneck:</strong> Contact resistance $R_c$ accounts for up to $40\%$ of total ON-resistance $R_{\text{ON}}$.</li><li><strong>Pre-Amorphization Implantation (PAI):</strong> Germanium or argon pre-amorphization enables metastable dopant solid solubility.</li><li><strong>Wraparound Contacts:</strong> Trench silicide wraps around the 3D facets of the raised source/drain pad.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_c \propto \exp\left(\frac{4\pi\sqrt{m^*}\Phi_B}{\hbar\sqrt{N_{\text{dopant}}}}\right) \le 1.0 \times 10^{-9}\ \Omega\cdot\text{cm}^2$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ FinFET Lab 5</div>
            <div class="lab-title">3D FinFET Parasitic RC & Switching Delay Simulator</div>
            <div class="lab-subtitle">Simulate low-k spacer dielectric constant, raised epi contact resistivity, and fin pitch to calculate total parasitic resistance, capacitance, and ring oscillator stage delay.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spacer Dielectric $\kappa$</span><span class="ctrl-val" id="fin5_k_val">4.0 k</span></div>
                    <input type="range" class="ctrl-slider" id="fin5_k" min="2.5" max="7.5" step="0.5" value="4.0" oninput="document.getElementById('fin5_k_val').innerText = this.value + ' k'; updateLab_finfet_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contact Resistivity $\rho_c$ ($10^{-9}\ \Omega\text{cm}^2$)</span><span class="ctrl-val" id="fin5_rhoc_val">1.5 e-9</span></div>
                    <input type="range" class="ctrl-slider" id="fin5_rhoc" min="0.8" max="5.0" step="0.2" value="1.5" oninput="document.getElementById('fin5_rhoc_val').innerText = this.value + ' e-9'; updateLab_finfet_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Pitch (nm)</span><span class="ctrl-val" id="fin5_fp_val">27 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin5_fp" min="24" max="45" step="3" value="27" oninput="document.getElementById('fin5_fp_val').innerText = this.value + ' nm'; updateLab_finfet_5();">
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
                <div class="ro-label">Parasitic Cap $C_{par}$</div>
                <div class="ro-val" id="fin5_cpar">0.24 fF/µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Series Resistance $R_{SD}$</div>
                <div class="ro-val" id="fin5_rext">165 Ω·µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Contact Resistance Share</div>
                <div class="ro-val" id="fin5_rc_frac">38%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Intrinsic Gate Delay $\tau$</div>
                <div class="ro-val" id="fin5_tau">0.68 ps</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Level 5 Assessment: 3D Parasitics & Epitaxy</div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l5_q1">
            <div class="quiz-q-text">Why is raised source/drain (RSD) epitaxy essential in advanced FinFET fabrication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l5_q1', 0)">A) The bare fin is so narrow (6-8nm) that contacting it directly would produce catastrophic contact resistance; RSD expands contact area</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q1', 1)">B) RSD epitaxy is required to make the wafer look shiny</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q1', 2)">C) Raised epitaxy acts as an optical solar collector</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q1', 3)">D) Without RSD, the fin would spontaneously dissolve in air</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l5_q2">
            <div class="quiz-q-text">What physical mechanism allows embedded SiGe source/drain epitaxy to double hole mobility in pFET FinFETs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l5_q2', 0)">A) SiGe has a larger natural lattice constant than silicon, transferring massive uniaxial compressive strain into the silicon channel</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q2', 1)">B) Germanium emits alpha particles that push electrons faster</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q2', 2)">C) SiGe heats the channel up to 800°C during switching</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q2', 3)">D) Germanium creates a superconducting magnetic field</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l5_q3">
            <div class="quiz-q-text">Why do advanced FinFET nodes mandate low-k spacer materials (e.g., SiCO or SiOCN with k &lt; 4.5) instead of standard Si3N4 (k ≈ 7.5)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l5_q3', 0)">A) To reduce parasitic gate-to-source/drain fringe capacitance (C_of), which dominates total load capacitance and limits switching speed</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q3', 1)">B) Because Si3N4 is toxic to touch</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q3', 2)">C) To make the chip lighter so phones weigh less</button>                <button class="quiz-option" onclick="checkQuiz('fin_l5_q3', 3)">D) Low-k spacers prevent the chip from catching fire</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of 3D FinFET Engineering</h4>
            <p>Conferred for mastering 3D fringe capacitance modeling, low-k spacer engineering, embedded SiGe stressor physics, and sub-1e-9 ohm-cm2 contact resistivity scaling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfin5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SUB-5NM FINFET LIMITS & FIN COLLAPSE MECHANICS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral</div>
            <div class="level-title">Sub-5nm FinFET Limits & Fin Collapse Mechanics</div>
            <div class="level-subtitle">Pioneer the physical boundary conditions that terminated FinFET scaling: capillary force fin collapse, direct source-drain band-to-band tunneling, and fin aspect ratio limits.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>High-Aspect-Ratio Fin Etch & Capillary Fin Collapse</h3>
                <p>To maintain effective channel width while depopulating to a single fin per cell, foundries pushed fin height to $H_{\text{fin}} \approx 65\text{–}75\ \text{nm}$ while thinning fin width to $W_{\text{fin}} \approx 5\text{–}6\ \text{nm}$, achieving aspect ratios $AR = H/W &gt; 12:1$.</p>
                <p>During wet chemical cleans and deionized water rinsing, the surface tension of drying liquid between adjacent fins creates intense capillary pull forces. When the capillary bending stress exceeds the mechanical yield strength of silicon, adjacent fins bend, touch, and permanently weld together (<strong>Fin Collapse / Pattern Stiction</strong>)!</p>
                <ul>
                    <li><strong>Capillary Pull Force:</strong> $\Delta P = \frac{2 \gamma \cos\theta}{S}$, where $\gamma$ is liquid surface tension and $S$ is fin space.</li><li><strong>Critical Aspect Ratio Limit:</strong> $AR_{\text{crit}} \propto \sqrt{\frac{E W_{\text{fin}}^3}{\gamma \cos\theta}}$, capping maximum physical fin height.</li><li><strong>Supercritical $CO_2$ Drying:</strong> Eliminates the liquid-vapor meniscus by bypassing the liquid phase boundary entirely.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{bending}} = \frac{6 \gamma \cos\theta \cdot H_{\text{fin}}^2}{S \cdot W_{\text{fin}}^2} \ge \sigma_{\text{yield}} \implies \text{Fin Collapse}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Source-to-Drain Direct Quantum Tunneling at Lg &lt; 12 nm</h3>
                <p>When gate length scales below $L_g \approx 12\ \text{nm}$, electrons no longer need to jump over the electrostatic potential barrier established by the gate. Instead, they can quantum-mechanically tunnel directly through the thin barrier from source to drain!</p>
                <p>This <strong>Direct Source-to-Drain Tunneling (S-D Tunneling)</strong> is completely immune to gate voltage modulation. Even with a perfect zero-leakage gate oxide, S-D tunneling creates an insurmountable leakage floor ($I_{\text{OFF}} &gt; 100\ \text{nA}/\mu\text{m}$) that destroys CMOS static power.</p>
                <ul>
                    <li><strong>Wentzel-Kramers-Brillouin (WKB) Tunneling Probability:</strong> $T_{\text{WKB}} \approx \exp\left(-\frac{2}{\hbar}\int\sqrt{2m^*(U(x)-E)}\,dx\right)$.</li><li><strong>Fundamental Scaling Wall:</strong> Caps minimum physical gate length at $L_g \approx 10\text{–}12\ \text{nm}$ for silicon channels.</li><li><strong>Heavier Transport Mass:</strong> Using high effective mass materials ($\text{MoS}_2$, germanium) reduces tunneling but penalizes drive current.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{tunnel}} \propto \exp\left(-\frac{4\sqrt{2 m^* q}}{3 \hbar} \frac{\Phi_B^{3/2}}{\mathcal{E}}\right) \implies I_{\text{OFF, tunnel}} \ge 10^{-7}\ \text{A/}\mu\text{m}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Cryogenic FinFET Physics & Quantum Computing Control</h3>
                <p>At deep cryogenic temperatures ($4.2\ \text{K}$ liquid helium or $10\ \text{mK}$ dilution refrigerators), FinFET physics fundamentally changes: thermal carrier agitation vanishes, dopants freeze out, and subthreshold swing steepens dramatically.</p>
                <p>Because thermal voltage $k_B T / q$ drops from $25.9\ \text{mV}$ at room temperature to $0.36\ \text{mV}$ at $4.2\ \text{K}$, FinFET subthreshold swing drops below $10\ \text{mV/dec}$! Cryo-FinFETs serve as the indispensable low-noise qubit readout and control interface for spin-qubit and superconducting quantum computers.</p>
                <ul>
                    <li><strong>Incomplete Dopant Ionization (Freeze-Out):</strong> Carriers freeze into donor/acceptor energy levels; conduction is purely field-induced.</li><li><strong>Sub-10 mV/dec Subthreshold Swing:</strong> Enables operating supply voltages below $V_{DD} &lt; 0.2\ \text{V}$ with zero leakage.</li><li><strong>Coulomb Blockade Quantum Dots:</strong> Narrow fins naturally form single-electron quantum dots at millikelvin temperatures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SS(4.2\text{K}) = 2.3 \frac{k_B (4.2\text{K})}{q} \approx 0.83\ \text{mV/dec} \quad\text{(Practical: } \sim 6\text{–}12\ \text{mV/dec)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ FinFET Lab 6</div>
            <div class="lab-title">Sub-5nm FinFET Quantum Leakage & Fin Collapse Engine</div>
            <div class="lab-subtitle">Simulate gate length scaling, fin aspect ratio, and rinse liquid surface tension to evaluate direct S-D quantum tunneling leakage and fin collapse mechanical margin.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Length $L_g$ (nm)</span><span class="ctrl-val" id="fin6_lg_val">12 nm</span></div>
                    <input type="range" class="ctrl-slider" id="fin6_lg" min="8" max="18" step="1" value="12" oninput="document.getElementById('fin6_lg_val').innerText = this.value + ' nm'; updateLab_finfet_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Aspect Ratio ($H/W$)</span><span class="ctrl-val" id="fin6_ar_val">10 :1</span></div>
                    <input type="range" class="ctrl-slider" id="fin6_ar" min="6" max="16" step="1" value="10" oninput="document.getElementById('fin6_ar_val').innerText = this.value + ' :1'; updateLab_finfet_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Temp (K)</span><span class="ctrl-val" id="fin6_temp_val">300 K</span></div>
                    <input type="range" class="ctrl-slider" id="fin6_temp" min="4" max="300" step="20" value="300" oninput="document.getElementById('fin6_temp_val').innerText = this.value + ' K'; updateLab_finfet_6();">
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
                <div class="ro-label">Direct S-D Tunneling $I_{\text{off}}$</div>
                <div class="ro-val" id="fin6_itunnel">14.2 nA/µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fin Mechanical Margin</div>
                <div class="ro-val" id="fin6_collapse">Safe (Margin +35%)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Subthreshold Swing</div>
                <div class="ro-val" id="fin6_ss_cryo">65 mV/dec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Scaling Feasibility</div>
                <div class="ro-val" id="fin6_status">Terminal FinFET Node</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Level 6 Assessment: Sub-5nm Physics & Collapse Mechanics</div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l6_q1">
            <div class="quiz-q-text">What causes adjacent high-aspect-ratio fins (AR &gt; 10:1) to bend and permanently weld together during post-etch wet cleaning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l6_q1', 0)">A) Capillary pull force from the surface tension of drying liquid in the narrow gap between fins exceeds the elastic yield strength of silicon</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q1', 1)">B) Magnetic attraction between the silicon nuclei</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q1', 2)">C) High-intensity cleanroom fluorescent lighting</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q1', 3)">D) Static electricity from the fab technician's cleanroom bunny suit</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l6_q2">
            <div class="quiz-q-text">Why does Direct Source-to-Drain Quantum Tunneling represent an insurmountable barrier to gate length scaling below ~10nm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l6_q2', 0)">A) Electrons quantum-tunnel directly through the thin source-drain potential barrier regardless of gate voltage, creating an unregulatable leakage current floor</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q2', 1)">B) Tunneling causes the silicon wafer to lose its crystalline structure</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q2', 2)">C) Tunneling turns all electrons into photons that blind the circuit</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q2', 3)">D) Direct tunneling requires voltages exceeding 10,000 Volts</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l6_q3">
            <div class="quiz-q-text">What dramatic transport change occurs when FinFETs operate at liquid helium temperatures (4.2 K)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l6_q3', 0)">A) Subthreshold swing steepens dramatically below 15 mV/dec due to thermal voltage scaling (kT/q -&gt; 0.36 mV)</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q3', 1)">B) The transistor melts immediately due to superconductivity</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q3', 2)">C) The fin expands by 500% in volume</button>                <button class="quiz-option" onclick="checkQuiz('fin_l6_q3', 3)">D) The gate oxide transforms into pure gold</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of 3D Nanostructure & Quantum Transport</h4>
            <p>Conferred for pioneering doctoral research in high-aspect-ratio fin nanomechanics, direct source-to-drain quantum tunneling boundaries, and cryogenic quantum computing FinFET physics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfin6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FROM FINFET TO GATE-ALL-AROUND & BEYOND-CMOS INTEGRATION -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Post-Doctoral / Fellow</div>
            <div class="level-title">From FinFET to Gate-All-Around & Beyond-CMOS Integration</div>
            <div class="level-subtitle">Synthesize the historical triumph and terminal thermodynamic boundaries of the FinFET era, and architect the architectural handover to Gate-All-Around nanosheets.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Terminal Boundary of the FinFET Architecture</h3>
                <p>From its commercial debut at the 22nm node in 2011 to the 3nm node in 2023, FinFET was the supreme workhorse of world computing, powering the smartphone revolution, cloud data centers, and the rise of artificial intelligence.</p>
                <p>However, at the 3nm/2nm threshold, FinFET reached its absolute structural terminus: (1) Fin depopulation stopped at 1 fin per device, leaving zero knob to adjust drive current; (2) The un-gated fin bottom leaked severely into the sub-fin bulk; (3) Increasing fin height triggered fatal capillary collapse.</p>
                <ul>
                    <li><strong>Bottom Fin Leakage:</strong> In a tri-gate, the 4th side (bottom) remains attached to the substrate, allowing sub-fin parasitic leakage.</li><li><strong>Single-Fin Quantization Trap:</strong> Having only 1 fin per device leaves designers with no layout granularity to tune drive strength.</li><li><strong>The Handover:</strong> The industry was forced to slice the fin into horizontally stacked Gate-All-Around (GAA) nanosheets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FinFET Electrostatic Limit}: \lim_{W_{\text{fin}} \to 5\text{nm}} \left(\frac{I_{\text{ON}}}{I_{\text{OFF}}}\right) \le 10^4 \quad\implies\quad \text{Mandatory GAA Migration}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>The Legacy of Chenming Hu & The 3D Era</h3>
                <p>In 1999, DARPA funded UC Berkeley researchers led by Professor Chenming Hu, Tsu-Jae King Liu, and Jeffrey Bokor to find a way to extend Moore's Law past the anticipated 25nm 'brick wall'.</p>
                <p>Their seminal paper, 'FinFET: A Self-Aligned Double-Gate MOSFET Scalable to 20 nm', was greeted with skepticism by industry skeptics who argued 3D manufacturing was impossible. Today, over 100 quintillion FinFETs have been manufactured—representing the most numerous human-made objects in the history of civilization.</p>
                <ul>
                    <li><strong>National Medal of Technology:</strong> Chenming Hu was awarded the US National Medal of Technology and Innovation for inventing FinFET.</li><li><strong>12-Year Incubation:</strong> From 1999 demonstration to 2011 Intel 22nm Ivy Bridge commercial mass production.</li><li><strong>Computing Revolution:</strong> FinFET enabled every iPhone, Android, GPU, and modern supercomputer built between 2012 and 2024.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Global Transistor Count}: N_{\text{FinFETs manufactured}} > 10^{20} \quad\text{(One hundred quintillion devices)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Architectural Synthesis: FinFET vs GAA vs CFET</h3>
                <p>A Fellow of Transistor Physics must command the full evolutionary continuum: 2D Planar (1960–2011) $\to$ 3D Tri-Gate FinFET (2011–2023) $	o$ 3D Gate-All-Around Nanosheet (2023–2030) $	o$ 3D Complementary CFET (2030+).</p>
                <p>FinFET was the essential bridge: it taught the semiconductor industry how to pattern 3D nanostructures, how to handle anisotropic crystal facet mobility, how to engineer low-k 3D spacers, and how to conquer quantum confinement effects that define all future microelectronics.</p>
                <ul>
                    <li><strong>Planar:</strong> 1 Gate plane, high leakage below 32nm.</li><li><strong>FinFET:</strong> 3 Gate planes (Tri-gate), scaled Moore's Law from 22nm to 3nm.</li><li><strong>GAA Nanosheet:</strong> 4 Gate planes (All-around), scalable width, eliminates bottom sub-fin leakage.</li><li><strong>CFET:</strong> 3D vertical stacking of nFET directly on top of pFET, cutting standard cell area by 50%.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dimensional Progression}: \text{Planar (1G)} \xrightarrow{\text{2011}} \text{FinFET (3G)} \xrightarrow{\text{2024}} \text{GAA (4G)} \xrightarrow{\text{2030}} \text{CFET (3D Stacking)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ FinFET Lab 7</div>
            <div class="lab-title">Multi-Node FinFET vs GAA Scaling Benchmark</div>
            <div class="lab-subtitle">Benchmark 16nm, 7nm, and 3nm FinFET nodes against 2nm Gate-All-Around nanosheets across drive current per footprint, dynamic power, and leakage floor.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Technology Node</span><span class="ctrl-val" id="fin7_node_val">3 (1=16nm, 2=7nm, 3=3nm Fin, 4=2nm GAA)</span></div>
                    <input type="range" class="ctrl-slider" id="fin7_node" min="1" max="4" step="1" value="3" oninput="document.getElementById('fin7_node_val').innerText = this.value + ' (1=16nm, 2=7nm, 3=3nm Fin, 4=2nm GAA)'; updateLab_finfet_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Supply Voltage $V_{DD}$ (V)</span><span class="ctrl-val" id="fin7_vdd_val">0.7 V</span></div>
                    <input type="range" class="ctrl-slider" id="fin7_vdd" min="0.55" max="0.95" step="0.05" value="0.7" oninput="document.getElementById('fin7_vdd_val').innerText = this.value + ' V'; updateLab_finfet_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Switching Activity Factor $\alpha$</span><span class="ctrl-val" id="fin7_act_val">0.15 alpha</span></div>
                    <input type="range" class="ctrl-slider" id="fin7_act" min="0.05" max="0.3" step="0.05" value="0.15" oninput="document.getElementById('fin7_act_val').innerText = this.value + ' alpha'; updateLab_finfet_7();">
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
                <div class="ro-label">Architecture</div>
                <div class="ro-val" id="fin7_arch">3nm Tall Single-Fin FinFET</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Current per Footprint</div>
                <div class="ro-val" id="fin7_eff_curr">1.42 mA/µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Power per Gate</div>
                <div class="ro-val" id="fin7_power">18.4 nW</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Architectural Limit</div>
                <div class="ro-val" id="fin7_verdict">Approaching FinFET Terminus</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Level 7 Assessment: FinFET Limits & Future Horizons</div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l7_q1">
            <div class="quiz-q-text">What physical shortcoming of the 3D tri-gate FinFET fundamentally forced foundries to transition to Gate-All-Around (GAA) nanosheets at the 2nm node?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l7_q1', 0)">A) The bottom fourth side of the fin remains connected to the substrate, allowing sub-fin leakage, and tall fins cannot be made wider to adjust drive current</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q1', 1)">B) FinFETs were banned by international telecommunications treaties</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q1', 2)">C) Silicon ceases to be a semiconductor at 2nm</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q1', 3)">D) FinFETs require liquid hydrogen cooling that explodes</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l7_q2">
            <div class="quiz-q-text">Who led the UC Berkeley research team that invented the modern FinFET in 1999 under DARPA funding?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l7_q2', 0)">A) Professor Chenming Hu (with Tsu-Jae King Liu and Jeffrey Bokor)</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q2', 1)">B) Thomas Edison</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q2', 2)">C) Steve Jobs</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q2', 3)">D) Albert Einstein</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-fin_l7_q3">
            <div class="quiz-q-text">What is the chronological progression of major CMOS transistor architectures from 2010 to 2030+?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('fin_l7_q3', 0)">A) 2D Planar (until ~2011) -&gt; 3D FinFET (2011-2023) -&gt; Gate-All-Around Nanosheet (2024+) -&gt; 3D Stacked CFET (2030+)</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q3', 1)">B) Vacuum Tubes -&gt; FinFET -&gt; Planar -&gt; Relays</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q3', 2)">C) Bipolar Junction -&gt; Planar -&gt; Point Contact -&gt; GAA</button>                <button class="quiz-option" onclick="checkQuiz('fin_l7_q3', 3)">D) FinFET -&gt; 2D Planar -&gt; Copper Wires -&gt; Carbon Transistors</button>
            </div>
            <div class="quiz-explanation" id="exp-fin_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished 3D FinFET Physics Fellow</h4>
            <p>Conferred for lifetime mastery across the complete FinFET epoch: from Chenming Hu's 1999 Berkeley breakthrough to 300mm SAQP manufacturing, 3D parasitics, and the historic architectural handover to Gate-All-Around nanosheets.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsfin7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished 3D FinFET Physics Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-FIN-L1-00000000-VERIFIED</div>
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
    "fin_l1_q1": {
        "correct": 0,
        "exp": "Correct! As planar gates shortened below 30nm, drain voltage punched through the bottom of the channel, causing massive idle power leakage that FinFETs solve by wrapping around the fin."
    },
    "fin_l1_q2": {
        "correct": 0,
        "exp": "Correct! Current flows along the two vertical sidewalls (2 * H_fin) plus across the top horizontal surface (W_fin), yielding W_eff = 2*H_fin + W_fin."
    },
    "fin_l1_q3": {
        "correct": 0,
        "exp": "Correct! Because each fin has a quantized width, designers place 2, 3, or more fins in parallel to multiply current drive."
    },
    "fin_l2_q1": {
        "correct": 0,
        "exp": "Correct! Because each fin has a fixed physical height and width, effective width is discrete: W_eff = N * (2*H + W). Designers cannot choose arbitrary widths."
    },
    "fin_l2_q2": {
        "correct": 0,
        "exp": "Correct! SAQP uses two sequential mandrel-and-spacer cycles. Each cycle doubles feature density (pitch division by 2), resulting in a 4x pitch reduction."
    },
    "fin_l2_q3": {
        "correct": 0,
        "exp": "Correct! Fin depopulation allows designers to reduce standard cell track height (e.g. from 7.5T to 5T), packing more logic gates into a smaller area."
    },
    "fin_l3_q1": {
        "correct": 0,
        "exp": "Correct! Electrostatic theory dictates that L_g must be at least 3 to 4 times the natural scale length lambda to prevent drain field lines from penetrating and overwhelming the channel barrier."
    },
    "fin_l3_q2": {
        "correct": 0,
        "exp": "Correct! Subthreshold swing is SS = 2.3 (kT/q) * (1 + C_dep/C_ox). In an ultra-thin fully depleted fin, C_dep is negligible, making the capacitive divider ratio nearly 1.0."
    },
    "fin_l3_q3": {
        "correct": 0,
        "exp": "Correct! Planar nanoscale channels had so few dopants that statistical count variations (RDF) caused massive threshold voltage mismatch. FinFETs eliminate channel dopants entirely, slashing RDF."
    },
    "fin_l4_q1": {
        "correct": 0,
        "exp": "Correct! When the fin is thin enough, potential profiles from opposing sidewalls merge, causing inversion carrier density to peak in the center of the fin away from rough oxide surfaces."
    },
    "fin_l4_q2": {
        "correct": 0,
        "exp": "Correct! When fin dimensions approach the de Broglie wavelength of electrons, quantum confinement raises the ground state energy E_0 ~ 1/W_fin^2, widening the effective bandgap and increasing threshold voltage."
    },
    "fin_l4_q3": {
        "correct": 0,
        "exp": "Correct! Fin vertical sidewalls naturally align with (110) crystalline planes. The valence band structure on (110) planes has lighter hole effective mass, doubling hole mobility compared to (100) planar surfaces."
    },
    "fin_l5_q1": {
        "correct": 0,
        "exp": "Correct! Directly placing a contact via on a 6nm fin provides negligible contact area. Selective epitaxy grows diamond-shaped source/drain pads that expand contact area by 4x to 6x, slashing access resistance."
    },
    "fin_l5_q2": {
        "correct": 0,
        "exp": "Correct! SiGe has a ~4% larger lattice parameter than Si. When epitaxially grown in recessed source/drain pockets, it mechanically compresses the channel along the transport direction, reducing hole effective mass and splitting valence subbands."
    },
    "fin_l5_q3": {
        "correct": 0,
        "exp": "Correct! Gate-to-drain/source fringe capacitance through the sidewall spacer makes up over 30% of total capacitance in FinFETs. Scaling spacer dielectric constant k directly slashes RC gate switching delay."
    },
    "fin_l6_q1": {
        "correct": 0,
        "exp": "Correct! During liquid evaporation, the liquid-vapor meniscus creates negative capillary Laplace pressure Delta-P = 2*gamma*cos(theta)/S. For tall, thin fins, this bending stress exceeds silicon yield strength, causing permanent fin stiction."
    },
    "fin_l6_q2": {
        "correct": 0,
        "exp": "Correct! When the barrier width between source and drain falls below 10-12nm, the WKB tunneling transmission coefficient surges exponentially. Electrons tunnel directly between source and drain, destroying transistor turn-off capability."
    },
    "fin_l6_q3": {
        "correct": 0,
        "exp": "Correct! Because thermal voltage kT/q scales directly with absolute temperature T, the theoretical Boltzmann subthreshold swing drops from 60 mV/dec at 300K down to < 1 mV/dec at 4.2K, enabling cryogenic ultra-low-voltage operation for quantum computer interfaces."
    },
    "fin_l7_q1": {
        "correct": 0,
        "exp": "Correct! Because FinFETs are tri-gates, the un-gated bottom of the fin allows parasitic sub-fin leakage into the bulk. Furthermore, fin depopulation ended at 1 fin per device, leaving designers unable to adjust channel width without switching to GAA nanosheets."
    },
    "fin_l7_q2": {
        "correct": 0,
        "exp": "Correct! Dr. Chenming Hu, along with colleagues Tsu-Jae King Liu and Jeffrey Bokor at UC Berkeley, invented the FinFET in 1999, proving that double-gate transistors could be scaled to sub-20nm dimensions using conventional lithography."
    },
    "fin_l7_q3": {
        "correct": 0,
        "exp": "Correct! CMOS evolved from 2D Planar MOSFETs to 3D Tri-Gate FinFETs (22nm-3nm), currently transitions to Gate-All-Around Nanosheets (2nm/1.4nm), and will culminate in 3D vertically stacked Complementary FETs (CFETs) for sub-1nm nodes."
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
        "title": "FinFET Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the architectural leap from 2D planar transistors to 3D tri-gate FinFETs, effective width calculations, and wrap-around gate leakage control."
    },
    "2": {
        "title": "FinFET Fabrication Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrating competence in SAQP multi-patterning pitch multiplication, tri-gate sidewall electrostatics, and quantized standard cell layout architecture."
    },
    "3": {
        "title": "FinFET Device Physicist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering the electrostatic scale length lambda, subthreshold swing thermodynamics, and undoped channel Random Dopant Fluctuation elimination."
    },
    "4": {
        "title": "Quantum Fin Physicist",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous derivation of volume inversion electrostatics, sub-10nm quantum subband quantization, and anisotropic crystal orientation mobility engineering."
    },
    "5": {
        "title": "Master of 3D FinFET Engineering",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for mastering 3D fringe capacitance modeling, low-k spacer engineering, embedded SiGe stressor physics, and sub-1e-9 ohm-cm2 contact resistivity scaling."
    },
    "6": {
        "title": "Doctor of 3D Nanostructure & Quantum Transport",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in high-aspect-ratio fin nanomechanics, direct source-to-drain quantum tunneling boundaries, and cryogenic quantum computing FinFET physics."
    },
    "7": {
        "title": "Distinguished 3D FinFET Physics Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across the complete FinFET epoch: from Chenming Hu's 1999 Berkeley breakthrough to 300mm SAQP manufacturing, 3D parasitics, and the historic architectural handover to Gate-All-Around nanosheets."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsfin' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-FIN-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_finfet_1() {

                    var h = parseFloat(document.getElementById('fin1_h').value);
                    var w = parseFloat(document.getElementById('fin1_w').value);
                    var nf = parseInt(document.getElementById('fin1_nf').value);
                    var weff_single = 2 * h + w;
                    var weff_total = nf * weff_single;
                    var j_drive = 1.2; // uA / nm
                    var ion = Math.round(weff_total * j_drive);
                    var footprint = nf * w;
                    var boost = (weff_total / footprint).toFixed(1);
                    document.getElementById('fin1_weff').innerText = weff_total + " nm";
                    document.getElementById('fin1_ion').innerText = ion + " µA";
                    document.getElementById('fin1_boost').innerText = boost + " × Planar Footprint";
                    
}
function updateLab_finfet_2() {

                    var pmand = parseFloat(document.getElementById('fin2_pmand').value);
                    var tspac = parseFloat(document.getElementById('fin2_tspac').value);
                    var hfin = parseFloat(document.getElementById('fin2_hfin').value);
                    var fp = Math.round(pmand / 4.0);
                    var wfin = tspac;
                    var ar = (hfin / wfin).toFixed(1);
                    var weff_single = 2 * hfin + wfin;
                    var weff_density = (weff_single / fp).toFixed(2);
                    document.getElementById('fin2_fpitch').innerText = fp + " nm";
                    document.getElementById('fin2_wfin').innerText = wfin + " nm";
                    document.getElementById('fin2_ar').innerText = ar + " : 1";
                    document.getElementById('fin2_weff_dens').innerText = weff_density + " µm / µm";
                    
}
function updateLab_finfet_3() {

                    var wfin = parseFloat(document.getElementById('fin3_wfin').value);
                    var lg = parseFloat(document.getElementById('fin3_lg').value);
                    var eot = parseFloat(document.getElementById('fin3_eot').value);
                    // lambda = sqrt( (eps_si / (2 * eps_ox)) * eot * wfin )
                    // eps_si / eps_ox = 11.7 / 3.9 = 3.0 -> 3.0 / 2 = 1.5
                    var lambda = Math.sqrt(1.5 * eot * wfin);
                    var ratio = lg / lambda;
                    // Empirical DIBL and SS
                    var dibl = Math.round(110.0 * Math.exp(-ratio / 2.2) + 22.0);
                    var ss = (60.0 + 38.0 * Math.exp(-ratio / 2.5)).toFixed(1);
                    var qual = ratio >= 4.5 ? "(Excellent Control)" : (ratio >= 3.0 ? "(Marginal)" : "(SEVERE PUNCHTHROUGH!)");
                    document.getElementById('fin3_lambda').innerText = lambda.toFixed(1) + " nm";
                    document.getElementById('fin3_ratio').innerText = ratio.toFixed(1) + " " + qual;
                    document.getElementById('fin3_ss').innerText = ss + " mV/dec";
                    document.getElementById('fin3_dibl').innerText = dibl + " mV/V";
                    
}
function updateLab_finfet_4() {

                    var w = parseFloat(document.getElementById('fin4_wfin').value);
                    var ori = parseInt(document.getElementById('fin4_orient').value);
                    var T = parseFloat(document.getElementById('fin4_temp').value);
                    // delta E0 = hbar^2 pi^2 / (2 m* w^2)
                    // Empirical meV: ~ 1700 / (w^2)
                    var dE0 = Math.round(1750.0 / (w * w));
                    var eg = (1.12 + (dE0 / 1000.0) + 0.0001 * (300 - T)).toFixed(3);
                    var mue = 0;
                    var muh = 0;
                    var t_factor = Math.pow(300.0 / T, 1.2);
                    if (ori === 1) { // (110) sidewall
                        mue = Math.round(280 * t_factor * Math.min(1.0, w / 8.0));
                        muh = Math.round(210 * t_factor * Math.min(1.0, w / 6.0));
                    } else { // (100) sidewall
                        mue = Math.round(440 * t_factor * Math.min(1.0, w / 8.0));
                        muh = Math.round(110 * t_factor * Math.min(1.0, w / 6.0));
                    }
                    document.getElementById('fin4_e0').innerText = dE0 + " meV";
                    document.getElementById('fin4_eg').innerText = eg + " eV";
                    document.getElementById('fin4_mue').innerText = mue + " cm²/V·s";
                    document.getElementById('fin4_muh').innerText = muh + " cm²/V·s";
                    
}
function updateLab_finfet_5() {

                    var k = parseFloat(document.getElementById('fin5_k').value);
                    var rhoc = parseFloat(document.getElementById('fin5_rhoc').value);
                    var fp = parseFloat(document.getElementById('fin5_fp').value);
                    // Cpar approx: fringe + fin-fin
                    var c_par = (0.05 * k + 1.8 / fp).toFixed(2);
                    // Rext approx: bulk + contact
                    var r_contact = Math.round(rhoc * 75);
                    var r_sd = Math.round(r_contact + 50);
                    var rc_frac = Math.round((r_contact / r_sd) * 100);
                    // Delay tau = C * V / I
                    var vdd = 0.75;
                    var ieff = 1.1; // mA / um
                    var c_tot = parseFloat(c_par) + 0.32; // cinv = 0.32
                    var tau = ((c_tot * vdd) / ieff).toFixed(2);
                    document.getElementById('fin5_cpar').innerText = c_par + " fF/µm";
                    document.getElementById('fin5_rext').innerText = r_sd + " Ω·µm";
                    document.getElementById('fin5_rc_frac').innerText = rc_frac + "%";
                    document.getElementById('fin5_tau').innerText = tau + " ps";
                    
}
function updateLab_finfet_6() {

                    var lg = parseFloat(document.getElementById('fin6_lg').value);
                    var ar = parseFloat(document.getElementById('fin6_ar').value);
                    var T = parseFloat(document.getElementById('fin6_temp').value);
                    // Tunneling model approx
                    var i_tun = 0.05 * Math.exp((14.0 - lg) * 0.95);
                    if (lg >= 14) i_tun = 0.05;
                    var tun_str = i_tun >= 1000 ? (i_tun / 1000).toFixed(1) + " µA/µm (FATAL)" : i_tun.toFixed(1) + " nA/µm";
                    // Collapse margin
                    var collapse_str = "Safe (Margin +35%)";
                    if (ar >= 13) {
                        collapse_str = "HIGH COLLAPSE RISK (Fins Stiction / Yield 0%)";
                    } else if (ar >= 11) {
                        collapse_str = "Marginal (Requires Supercritical CO2)";
                    }
                    // Cryo SS
                    var ss = (60.0 * (T / 300.0) + (T < 50 ? 8.0 : 4.0)).toFixed(1);
                    var status = (lg <= 10 || ar >= 13) ? "UNVIABLE: Transition to GAA Nanosheet Mandated" : "Viable (5nm Node Limit)";
                    document.getElementById('fin6_itunnel').innerText = tun_str;
                    document.getElementById('fin6_collapse').innerText = collapse_str;
                    document.getElementById('fin6_ss_cryo').innerText = ss + " mV/dec";
                    document.getElementById('fin6_status').innerText = status;
                    
}
function updateLab_finfet_7() {

                    var n = parseInt(document.getElementById('fin7_node').value);
                    var vdd = parseFloat(document.getElementById('fin7_vdd').value);
                    var act = parseFloat(document.getElementById('fin7_act').value);
                    var arch = "";
                    var idens = 0;
                    var leak_nW = 0;
                    var c_load = 0;
                    var verdict = "";
                    if (n === 1) {
                        arch = "16nm / 14nm 3-Fin FinFET";
                        idens = 0.85 * (vdd / 0.8);
                        leak_nW = 4.5;
                        c_load = 0.85;
                        verdict = "Mature High-Yield Node";
                    } else if (n === 2) {
                        arch = "7nm 2-Fin FinFET";
                        idens = 1.15 * (vdd / 0.75);
                        leak_nW = 2.1;
                        c_load = 0.55;
                        verdict = "Peak Multi-Fin Performance";
                    } else if (n === 3) {
                        arch = "3nm 1-Fin Tall FinFET";
                        idens = 1.38 * (vdd / 0.70);
                        leak_nW = 3.8;
                        c_load = 0.38;
                        verdict = "Terminal FinFET Node: Sub-fin Leakage & AR Limits";
                    } else {
                        arch = "2nm 3-Sheet GAA Nanosheet";
                        idens = 1.75 * (vdd / 0.65);
                        leak_nW = 0.9;
                        c_load = 0.32;
                        verdict = "GAA Replaces FinFET: 4-Sided Control & Variable Width";
                    }
                    var freq = 3.5e9;
                    var dyn_power_nW = (act * c_load * 1e-15 * vdd * vdd * freq) * 1e9;
                    var tot_power = (dyn_power_nW + leak_nW).toFixed(1);
                    document.getElementById('fin7_arch').innerText = arch;
                    document.getElementById('fin7_eff_curr').innerText = idens.toFixed(2) + " mA/µm";
                    document.getElementById('fin7_power').innerText = tot_power + " nW";
                    document.getElementById('fin7_verdict').innerText = verdict;
                    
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
    updateLab_finfet_1();
    updateLab_finfet_2();
    updateLab_finfet_3();
    updateLab_finfet_4();
    updateLab_finfet_5();
    updateLab_finfet_6();
    updateLab_finfet_7();
    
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
