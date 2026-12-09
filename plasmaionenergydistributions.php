<?php
// CFS Ion-Energy Distributions
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Ion-Energy Distributions | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Ion-Energy Distributions: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The distribution of ion energies reaching a surface (IEDF) depends on pressure, sheath thickness, RF frequency, bias voltage, and ion mass. In collisionless sheaths at high frequency, the IEDF is bimodal; at low frequency, ions track instantaneous sheath voltage.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/plasmaionenergydistributions.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Ion-Energy Distributions | CFS Masterclasses">
    <meta property="og:description" content="The distribution of ion energies reaching a surface (IEDF) depends on pressure, sheath thickness, RF frequency, bias voltage, and ion mass. In collisionless sheaths at high frequency, the IEDF is bimodal; at low frequency, ions track instantaneous sheath voltage.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/plasmaionenergydistributions.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/plasmaionenergydistributions.php" style="color: #76b900; font-weight: 700;">Ion-Energy Distributions <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> IEDF Profiles, Bimodal Peaks & Sheath Transit
    </div>
    <h1>Ion-Energy Distributions</h1>
    <p>The distribution of ion energies reaching a surface (IEDF) depends on pressure, sheath thickness, RF frequency, bias voltage, and ion mass. In collisionless sheaths at high frequency, the IEDF is bimodal; at low frequency, ions track instantaneous sheath voltage.</p>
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

<!-- LEVEL 1: DEFINITION OF THE ION ENERGY DISTRIBUTION FUNCTION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Definition of the Ion Energy Distribution Function (Tier 1)</div>
            <div class="level-subtitle">Quantifying the probability density function of ion kinetic energy impacting the wafer plane.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Fundamental Plasma Physics of Definition of the Ion Energy Distribution Function</h3>
                <p>At Academic Level 1, Ion-Energy Distributions establishes the core physical electrodynamics, kinetic transport equations, and collective phenomena governing definition of the ion energy distribution function. In industrial processing plasmas, rigorous first principles ensure self-consistent electrostatic field solutions, enforce charge conservation and boundary conditions, and provide the quantitative scaffolding necessary for macroscopic reactor modeling and atomic surface interaction predictions.</p>
                <p>Rigorous study of Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing demands examining the underlying Boltzmann transport equations, Maxwellian and non-Maxwellian velocity distributions, and boundary sheath formations defining this regime. Without formal physical clarity at Level 1, subsequent continuum fluid simulations and wafer process recipes risk severe breakdown due to unstated collisional approximations, neglected high-energy tail dynamics, or invalid sheath assumptions across sub-2nm fabrication nodes.</p>
                <ul>
                    <li><strong>Governing Electrodynamic Invariants:</strong> The fundamental Maxwell-Boltzmann laws, continuity relations, and boundary constraints defining definition of the ion energy distribution function.</li><li><strong>Physical Scaling Laws:</strong> Exact mathematical formulations, Debye shielding behaviors, and asymptotic collision limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(\mathcal{E}_i) = \frac{1}{\Gamma_i} \frac{d\Gamma_i}{d\mathcal{E}_i}, \quad \int_0^\infty f(\mathcal{E}_i) \, d\mathcal{E}_i = 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Modeling, Kinetic Transport & Formulations for Definition of the Ion Energy Distribution Function</h3>
                <p>Translating plasma physics into predictive engineering solutions requires robust mathematical formulations, multi-fluid drift-diffusion equations, and particle-in-cell kinetic algorithms. This module investigates how definition of the ion energy distribution function is modeled computationally across multi-scale reactor dimensions, evaluating ionization rate coefficients, electron energy relaxation lengths, and boundary flux distributions under dynamic RF excitation.</p>
                <p>Modern semiconductor TCAD systems translate continuous plasma electrodynamics into deterministic solvers, coupling Navier-Stokes neutral gas flow, electromagnetic wave absorption, and Monte Carlo collision tracking. Enforcing strict numerical stability criteria—such as resolving the Debye length and electron plasma frequency—guarantees physical fidelity during high-power, multi-frequency discharge simulations.</p>
                <ul>
                    <li><strong>Kinetic & Collisional Mechanics:</strong> Energy-dependent cross-section integration and non-local transport scaling during definition of the ion energy distribution function.</li><li><strong>Computational Stability:</strong> Courant-Friedrichs-Lewy (CFL) limits, charge conservation, and grid convergence in multi-component plasma solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(\mathcal{E}_i) = \frac{1}{\Gamma_i} \frac{d\Gamma_i}{d\mathcal{E}_i}, \quad \int_0^\infty f(\mathcal{E}_i) \, d\mathcal{E}_i = 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor Equipment, Wafer Processing & Foundry Applications of Definition of the Ion Energy Distribution Function</h3>
                <p>In advanced 300mm wafer fabrication, electronic design automation (EDA), and extreme nanoscale device architectures, operationalizing definition of the ion energy distribution function delivers nanometer-scale profile control. Cleanroom process engineers deploy these plasma principles to achieve ultra-high aspect ratio etching, conformal atomic layer deposition (PEALD), damage-free gate stack patterning, and zero-defect chamber seasoning.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet trimming and 3D NAND channel hole etching to EUV low-damage photoresist stripping, integrating Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing into ChipFoundryServices OS guarantees atomic precision, sub-nanometer critical dimension (CD) uniformity, and repeatable chamber-to-chamber matching. Through this unified plasma architecture, foundry engineering teams transform complex plasma phenomena into deterministic, high-yield manufacturing recipes.</p>
                <ul>
                    <li><strong>Foundry Tool Integration:</strong> Direct deployment of Level 1 plasma physics to dual-frequency CCP, high-density ICP, and microwave ECR reactors.</li><li><strong>Yield & Profile Control:</strong> Elimination of aspect-ratio-dependent etching (ARDE), profile bowing, micro-trenching, and plasma-induced charging damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(\mathcal{E}_i) = \frac{1}{\Gamma_i} \frac{d\Gamma_i}{d\mathcal{E}_i}, \quad \int_0^\infty f(\mathcal{E}_i) \, d\mathcal{E}_i = 1$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive IEDF Bimodal Splitting & Transit Time Simulator</div>
            <div class="lab-subtitle">Adjust plasma discharge parameters to simulate real-time species transport, sheath voltage drops, and experimental wafer response under varying Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheath Transit Parameter tau_ion / tau_rf</span><span class="ctrl-val" id="plasmaionenergydistributions_l1_c1_val">0.4ratio</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l1_c1" min="0.05" max="10.0" step="0.05" value="0.4" oninput="document.getElementById('plasmaionenergydistributions_l1_c1_val').innerText = this.value + 'ratio'; updateLab_plasmaionenergydistributions_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage V_bias (V)</span><span class="ctrl-val" id="plasmaionenergydistributions_l1_c2_val">400V</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l1_c2" min="50" max="1500" step="25" value="400" oninput="document.getElementById('plasmaionenergydistributions_l1_c2_val').innerText = this.value + 'V'; updateLab_plasmaionenergydistributions_1();">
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
                <div class="ro-label">IEDF Energy Spread Delta E (eV)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Splitting Mode (Bimodal vs Monomodal)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l1_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Plasma Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l1_q1">
            <div class="quiz-q-text">In Ion-Energy Distributions (Tier 1: Definition of the Ion Energy Distribution Function), which physical principle, electromagnetic law, or kinetic invariant fundamentally governs quantifying the probability density function of ion kinetic energy impacting the wafer plane?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q1', 0)">A) It assumes electrons and positive ions diffuse independently through the gas without establishing an ambipolar electric field.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q1', 1)">B) It allows positive ions to enter collisionless boundary sheaths at subsonic speeds without forming a presheath potential drop.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q1', 2)">C) It governs energy-dependent collisional cross sections ($\sigma$), non-Maxwellian electron kinetics (EEDF), ambipolar space-charge field coupling, and the Bohm sheath entrance acoustic criterion ($u_i \ge c_s$).</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q1', 3)">D) It assumes the electron energy distribution is strictly Maxwellian under all high-frequency RF and pulsed discharge conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l1_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Definition of the Ion Energy Distribution Function, how do the plasma parameters scale under operational cleanroom conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q2', 0)">A) The formulation exhibits dimensional mismatch between density and potential terms, equating electric field directly to time without velocity factors.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q2', 1)">B) The formulation rigorously maintains dimensional consistency, recovers appropriate asymptotic limits in collisionless vs collisional regimes, and satisfies electromagnetic boundary conditions.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q2', 2)">C) The formulation predicts singular infinite plasma density at standard low-pressure operating regimes, preventing numerical evaluation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q2', 3)">D) The parameters scale independently of chamber pressure and RF bias power, rendering equipment recipe setpoints physically irrelevant.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l1_q3">
            <div class="quiz-q-text">How is Definition of the Ion Energy Distribution Function directly applied within semiconductor wafer manufacturing, advanced dry etching, or plasma deposition tooling on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q3', 0)">A) It turns vacuum plasma reactors into isotropic liquid wet baths with zero directional ion bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q3', 1)">B) It prevents ions from gaining kinetic energy across the sheath, eliminating all sputtering and physical etch activation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q3', 2)">C) It dictates the ion energy distribution function (IEDF) and angular spread (IADF) across RF-biased electrostatic chucks, achieving anisotropic vertical profiles in sub-2nm GAA nanosheet gate cuts.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l1_q3', 3)">D) It produces completely random lateral ion scattering that destroys gate critical dimensions through severe uncontrolled undercut.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Ion-Energy Distributions Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in definition of the ion energy distribution function and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsplasmaied1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: SHEATH TRANSIT TIME VS RF PERIOD PARAMETER (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Sheath Transit Time vs RF Period Parameter (Tier 2)</div>
            <div class="level-subtitle">Dimensionless transit parameter tau_ion/tau_rf determining whether ions experience instantaneous or time-average potential.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Fundamental Plasma Physics of Sheath Transit Time vs RF Period Parameter</h3>
                <p>At Academic Level 2, Ion-Energy Distributions establishes the core physical electrodynamics, kinetic transport equations, and collective phenomena governing sheath transit time vs rf period parameter. In industrial processing plasmas, rigorous first principles ensure self-consistent electrostatic field solutions, enforce charge conservation and boundary conditions, and provide the quantitative scaffolding necessary for macroscopic reactor modeling and atomic surface interaction predictions.</p>
                <p>Rigorous study of Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing demands examining the underlying Boltzmann transport equations, Maxwellian and non-Maxwellian velocity distributions, and boundary sheath formations defining this regime. Without formal physical clarity at Level 2, subsequent continuum fluid simulations and wafer process recipes risk severe breakdown due to unstated collisional approximations, neglected high-energy tail dynamics, or invalid sheath assumptions across sub-2nm fabrication nodes.</p>
                <ul>
                    <li><strong>Governing Electrodynamic Invariants:</strong> The fundamental Maxwell-Boltzmann laws, continuity relations, and boundary constraints defining sheath transit time vs rf period parameter.</li><li><strong>Physical Scaling Laws:</strong> Exact mathematical formulations, Debye shielding behaviors, and asymptotic collision limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_i = \int_0^s \frac{dx}{u_i(x)} \approx \frac{3s}{u_B}, \quad \tau_{\text{rf}} = \frac{2\pi}{\omega_{\text{rf}}}, \quad \kappa = \frac{\tau_i}{\tau_{\text{rf}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Modeling, Kinetic Transport & Formulations for Sheath Transit Time vs RF Period Parameter</h3>
                <p>Translating plasma physics into predictive engineering solutions requires robust mathematical formulations, multi-fluid drift-diffusion equations, and particle-in-cell kinetic algorithms. This module investigates how sheath transit time vs rf period parameter is modeled computationally across multi-scale reactor dimensions, evaluating ionization rate coefficients, electron energy relaxation lengths, and boundary flux distributions under dynamic RF excitation.</p>
                <p>Modern semiconductor TCAD systems translate continuous plasma electrodynamics into deterministic solvers, coupling Navier-Stokes neutral gas flow, electromagnetic wave absorption, and Monte Carlo collision tracking. Enforcing strict numerical stability criteria—such as resolving the Debye length and electron plasma frequency—guarantees physical fidelity during high-power, multi-frequency discharge simulations.</p>
                <ul>
                    <li><strong>Kinetic & Collisional Mechanics:</strong> Energy-dependent cross-section integration and non-local transport scaling during sheath transit time vs rf period parameter.</li><li><strong>Computational Stability:</strong> Courant-Friedrichs-Lewy (CFL) limits, charge conservation, and grid convergence in multi-component plasma solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_i = \int_0^s \frac{dx}{u_i(x)} \approx \frac{3s}{u_B}, \quad \tau_{\text{rf}} = \frac{2\pi}{\omega_{\text{rf}}}, \quad \kappa = \frac{\tau_i}{\tau_{\text{rf}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor Equipment, Wafer Processing & Foundry Applications of Sheath Transit Time vs RF Period Parameter</h3>
                <p>In advanced 300mm wafer fabrication, electronic design automation (EDA), and extreme nanoscale device architectures, operationalizing sheath transit time vs rf period parameter delivers nanometer-scale profile control. Cleanroom process engineers deploy these plasma principles to achieve ultra-high aspect ratio etching, conformal atomic layer deposition (PEALD), damage-free gate stack patterning, and zero-defect chamber seasoning.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet trimming and 3D NAND channel hole etching to EUV low-damage photoresist stripping, integrating Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing into ChipFoundryServices OS guarantees atomic precision, sub-nanometer critical dimension (CD) uniformity, and repeatable chamber-to-chamber matching. Through this unified plasma architecture, foundry engineering teams transform complex plasma phenomena into deterministic, high-yield manufacturing recipes.</p>
                <ul>
                    <li><strong>Foundry Tool Integration:</strong> Direct deployment of Level 2 plasma physics to dual-frequency CCP, high-density ICP, and microwave ECR reactors.</li><li><strong>Yield & Profile Control:</strong> Elimination of aspect-ratio-dependent etching (ARDE), profile bowing, micro-trenching, and plasma-induced charging damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_i = \int_0^s \frac{dx}{u_i(x)} \approx \frac{3s}{u_B}, \quad \tau_{\text{rf}} = \frac{2\pi}{\omega_{\text{rf}}}, \quad \kappa = \frac{\tau_i}{\tau_{\text{rf}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive IEDF Bimodal Splitting & Transit Time Simulator</div>
            <div class="lab-subtitle">Adjust plasma discharge parameters to simulate real-time species transport, sheath voltage drops, and experimental wafer response under varying Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheath Transit Parameter tau_ion / tau_rf</span><span class="ctrl-val" id="plasmaionenergydistributions_l2_c1_val">0.4ratio</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l2_c1" min="0.05" max="10.0" step="0.05" value="0.4" oninput="document.getElementById('plasmaionenergydistributions_l2_c1_val').innerText = this.value + 'ratio'; updateLab_plasmaionenergydistributions_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage V_bias (V)</span><span class="ctrl-val" id="plasmaionenergydistributions_l2_c2_val">400V</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l2_c2" min="50" max="1500" step="25" value="400" oninput="document.getElementById('plasmaionenergydistributions_l2_c2_val').innerText = this.value + 'V'; updateLab_plasmaionenergydistributions_2();">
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
                <div class="ro-label">IEDF Energy Spread Delta E (eV)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Splitting Mode (Bimodal vs Monomodal)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l2_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Plasma Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l2_q1">
            <div class="quiz-q-text">In Ion-Energy Distributions (Tier 2: Sheath Transit Time vs RF Period Parameter), which physical principle, electromagnetic law, or kinetic invariant fundamentally governs dimensionless transit parameter tau_ion/tau_rf determining whether ions experience instantaneous or time-average potential?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q1', 0)">A) It assumes electrons and positive ions diffuse independently through the gas without establishing an ambipolar electric field.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q1', 1)">B) It governs energy-dependent collisional cross sections ($\sigma$), non-Maxwellian electron kinetics (EEDF), ambipolar space-charge field coupling, and the Bohm sheath entrance acoustic criterion ($u_i \ge c_s$).</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q1', 2)">C) It allows positive ions to enter collisionless boundary sheaths at subsonic speeds without forming a presheath potential drop.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q1', 3)">D) It assumes the electron energy distribution is strictly Maxwellian under all high-frequency RF and pulsed discharge conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l2_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Sheath Transit Time vs RF Period Parameter, how do the plasma parameters scale under operational cleanroom conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q2', 0)">A) The formulation exhibits dimensional mismatch between density and potential terms, equating electric field directly to time without velocity factors.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q2', 1)">B) The formulation predicts singular infinite plasma density at standard low-pressure operating regimes, preventing numerical evaluation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q2', 2)">C) The formulation rigorously maintains dimensional consistency, recovers appropriate asymptotic limits in collisionless vs collisional regimes, and satisfies electromagnetic boundary conditions.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q2', 3)">D) The parameters scale independently of chamber pressure and RF bias power, rendering equipment recipe setpoints physically irrelevant.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l2_q3">
            <div class="quiz-q-text">How is Sheath Transit Time vs RF Period Parameter directly applied within semiconductor wafer manufacturing, advanced dry etching, or plasma deposition tooling on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q3', 0)">A) It turns vacuum plasma reactors into isotropic liquid wet baths with zero directional ion bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q3', 1)">B) It dictates the ion energy distribution function (IEDF) and angular spread (IADF) across RF-biased electrostatic chucks, achieving anisotropic vertical profiles in sub-2nm GAA nanosheet gate cuts.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q3', 2)">C) It prevents ions from gaining kinetic energy across the sheath, eliminating all sputtering and physical etch activation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l2_q3', 3)">D) It produces completely random lateral ion scattering that destroys gate critical dimensions through severe uncontrolled undercut.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Ion-Energy Distributions Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in sheath transit time vs rf period parameter and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsplasmaied2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: LOW-FREQUENCY REGIME AND WIDE BIMODAL SPLITTING (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Low-Frequency Regime and Wide Bimodal Splitting (Tier 3)</div>
            <div class="level-subtitle">Ions traversing the sheath in a fraction of an RF cycle, striking wafer with full peak-to-peak energy swing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Fundamental Plasma Physics of Low-Frequency Regime and Wide Bimodal Splitting</h3>
                <p>At Academic Level 3, Ion-Energy Distributions establishes the core physical electrodynamics, kinetic transport equations, and collective phenomena governing low-frequency regime and wide bimodal splitting. In industrial processing plasmas, rigorous first principles ensure self-consistent electrostatic field solutions, enforce charge conservation and boundary conditions, and provide the quantitative scaffolding necessary for macroscopic reactor modeling and atomic surface interaction predictions.</p>
                <p>Rigorous study of Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing demands examining the underlying Boltzmann transport equations, Maxwellian and non-Maxwellian velocity distributions, and boundary sheath formations defining this regime. Without formal physical clarity at Level 3, subsequent continuum fluid simulations and wafer process recipes risk severe breakdown due to unstated collisional approximations, neglected high-energy tail dynamics, or invalid sheath assumptions across sub-2nm fabrication nodes.</p>
                <ul>
                    <li><strong>Governing Electrodynamic Invariants:</strong> The fundamental Maxwell-Boltzmann laws, continuity relations, and boundary constraints defining low-frequency regime and wide bimodal splitting.</li><li><strong>Physical Scaling Laws:</strong> Exact mathematical formulations, Debye shielding behaviors, and asymptotic collision limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa \ll 1 \implies \mathcal{E}_{i,\text{min}} \approx e V_{\text{min}}, \quad \mathcal{E}_{i,\text{max}} \approx e V_{\text{max}}, \quad \Delta \mathcal{E} \approx e V_{\text{pp}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Modeling, Kinetic Transport & Formulations for Low-Frequency Regime and Wide Bimodal Splitting</h3>
                <p>Translating plasma physics into predictive engineering solutions requires robust mathematical formulations, multi-fluid drift-diffusion equations, and particle-in-cell kinetic algorithms. This module investigates how low-frequency regime and wide bimodal splitting is modeled computationally across multi-scale reactor dimensions, evaluating ionization rate coefficients, electron energy relaxation lengths, and boundary flux distributions under dynamic RF excitation.</p>
                <p>Modern semiconductor TCAD systems translate continuous plasma electrodynamics into deterministic solvers, coupling Navier-Stokes neutral gas flow, electromagnetic wave absorption, and Monte Carlo collision tracking. Enforcing strict numerical stability criteria—such as resolving the Debye length and electron plasma frequency—guarantees physical fidelity during high-power, multi-frequency discharge simulations.</p>
                <ul>
                    <li><strong>Kinetic & Collisional Mechanics:</strong> Energy-dependent cross-section integration and non-local transport scaling during low-frequency regime and wide bimodal splitting.</li><li><strong>Computational Stability:</strong> Courant-Friedrichs-Lewy (CFL) limits, charge conservation, and grid convergence in multi-component plasma solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa \ll 1 \implies \mathcal{E}_{i,\text{min}} \approx e V_{\text{min}}, \quad \mathcal{E}_{i,\text{max}} \approx e V_{\text{max}}, \quad \Delta \mathcal{E} \approx e V_{\text{pp}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor Equipment, Wafer Processing & Foundry Applications of Low-Frequency Regime and Wide Bimodal Splitting</h3>
                <p>In advanced 300mm wafer fabrication, electronic design automation (EDA), and extreme nanoscale device architectures, operationalizing low-frequency regime and wide bimodal splitting delivers nanometer-scale profile control. Cleanroom process engineers deploy these plasma principles to achieve ultra-high aspect ratio etching, conformal atomic layer deposition (PEALD), damage-free gate stack patterning, and zero-defect chamber seasoning.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet trimming and 3D NAND channel hole etching to EUV low-damage photoresist stripping, integrating Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing into ChipFoundryServices OS guarantees atomic precision, sub-nanometer critical dimension (CD) uniformity, and repeatable chamber-to-chamber matching. Through this unified plasma architecture, foundry engineering teams transform complex plasma phenomena into deterministic, high-yield manufacturing recipes.</p>
                <ul>
                    <li><strong>Foundry Tool Integration:</strong> Direct deployment of Level 3 plasma physics to dual-frequency CCP, high-density ICP, and microwave ECR reactors.</li><li><strong>Yield & Profile Control:</strong> Elimination of aspect-ratio-dependent etching (ARDE), profile bowing, micro-trenching, and plasma-induced charging damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa \ll 1 \implies \mathcal{E}_{i,\text{min}} \approx e V_{\text{min}}, \quad \mathcal{E}_{i,\text{max}} \approx e V_{\text{max}}, \quad \Delta \mathcal{E} \approx e V_{\text{pp}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive IEDF Bimodal Splitting & Transit Time Simulator</div>
            <div class="lab-subtitle">Adjust plasma discharge parameters to simulate real-time species transport, sheath voltage drops, and experimental wafer response under varying Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheath Transit Parameter tau_ion / tau_rf</span><span class="ctrl-val" id="plasmaionenergydistributions_l3_c1_val">0.4ratio</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l3_c1" min="0.05" max="10.0" step="0.05" value="0.4" oninput="document.getElementById('plasmaionenergydistributions_l3_c1_val').innerText = this.value + 'ratio'; updateLab_plasmaionenergydistributions_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage V_bias (V)</span><span class="ctrl-val" id="plasmaionenergydistributions_l3_c2_val">400V</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l3_c2" min="50" max="1500" step="25" value="400" oninput="document.getElementById('plasmaionenergydistributions_l3_c2_val').innerText = this.value + 'V'; updateLab_plasmaionenergydistributions_3();">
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
                <div class="ro-label">IEDF Energy Spread Delta E (eV)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Splitting Mode (Bimodal vs Monomodal)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l3_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Plasma Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l3_q1">
            <div class="quiz-q-text">In Ion-Energy Distributions (Tier 3: Low-Frequency Regime and Wide Bimodal Splitting), which physical principle, electromagnetic law, or kinetic invariant fundamentally governs ions traversing the sheath in a fraction of an rf cycle, striking wafer with full peak-to-peak energy swing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q1', 0)">A) It governs energy-dependent collisional cross sections ($\sigma$), non-Maxwellian electron kinetics (EEDF), ambipolar space-charge field coupling, and the Bohm sheath entrance acoustic criterion ($u_i \ge c_s$).</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q1', 1)">B) It assumes electrons and positive ions diffuse independently through the gas without establishing an ambipolar electric field.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q1', 2)">C) It allows positive ions to enter collisionless boundary sheaths at subsonic speeds without forming a presheath potential drop.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q1', 3)">D) It assumes the electron energy distribution is strictly Maxwellian under all high-frequency RF and pulsed discharge conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l3_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Low-Frequency Regime and Wide Bimodal Splitting, how do the plasma parameters scale under operational cleanroom conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q2', 0)">A) The formulation exhibits dimensional mismatch between density and potential terms, equating electric field directly to time without velocity factors.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q2', 1)">B) The formulation rigorously maintains dimensional consistency, recovers appropriate asymptotic limits in collisionless vs collisional regimes, and satisfies electromagnetic boundary conditions.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q2', 2)">C) The formulation predicts singular infinite plasma density at standard low-pressure operating regimes, preventing numerical evaluation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q2', 3)">D) The parameters scale independently of chamber pressure and RF bias power, rendering equipment recipe setpoints physically irrelevant.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l3_q3">
            <div class="quiz-q-text">How is Low-Frequency Regime and Wide Bimodal Splitting directly applied within semiconductor wafer manufacturing, advanced dry etching, or plasma deposition tooling on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q3', 0)">A) It turns vacuum plasma reactors into isotropic liquid wet baths with zero directional ion bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q3', 1)">B) It dictates the ion energy distribution function (IEDF) and angular spread (IADF) across RF-biased electrostatic chucks, achieving anisotropic vertical profiles in sub-2nm GAA nanosheet gate cuts.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q3', 2)">C) It prevents ions from gaining kinetic energy across the sheath, eliminating all sputtering and physical etch activation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l3_q3', 3)">D) It produces completely random lateral ion scattering that destroys gate critical dimensions through severe uncontrolled undercut.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Ion-Energy Distributions Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in low-frequency regime and wide bimodal splitting and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsplasmaied3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: HIGH-FREQUENCY REGIME AND ENERGY NARROWING (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">High-Frequency Regime and Energy Narrowing (Tier 4)</div>
            <div class="level-subtitle">Ions requiring multiple RF cycles to cross the sheath, sampling time-average potential V_dc.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Fundamental Plasma Physics of High-Frequency Regime and Energy Narrowing</h3>
                <p>At Academic Level 4, Ion-Energy Distributions establishes the core physical electrodynamics, kinetic transport equations, and collective phenomena governing high-frequency regime and energy narrowing. In industrial processing plasmas, rigorous first principles ensure self-consistent electrostatic field solutions, enforce charge conservation and boundary conditions, and provide the quantitative scaffolding necessary for macroscopic reactor modeling and atomic surface interaction predictions.</p>
                <p>Rigorous study of Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing demands examining the underlying Boltzmann transport equations, Maxwellian and non-Maxwellian velocity distributions, and boundary sheath formations defining this regime. Without formal physical clarity at Level 4, subsequent continuum fluid simulations and wafer process recipes risk severe breakdown due to unstated collisional approximations, neglected high-energy tail dynamics, or invalid sheath assumptions across sub-2nm fabrication nodes.</p>
                <ul>
                    <li><strong>Governing Electrodynamic Invariants:</strong> The fundamental Maxwell-Boltzmann laws, continuity relations, and boundary constraints defining high-frequency regime and energy narrowing.</li><li><strong>Physical Scaling Laws:</strong> Exact mathematical formulations, Debye shielding behaviors, and asymptotic collision limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa \gg 1 \implies \Delta \mathcal{E} \approx \frac{8 e V_{\text{rf}}}{3 \omega_{\text{rf}} s} \sqrt{\frac{2e \bar{V}_{\text{sh}}}{M_i}} \propto \frac{1}{\omega_{\text{rf}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Modeling, Kinetic Transport & Formulations for High-Frequency Regime and Energy Narrowing</h3>
                <p>Translating plasma physics into predictive engineering solutions requires robust mathematical formulations, multi-fluid drift-diffusion equations, and particle-in-cell kinetic algorithms. This module investigates how high-frequency regime and energy narrowing is modeled computationally across multi-scale reactor dimensions, evaluating ionization rate coefficients, electron energy relaxation lengths, and boundary flux distributions under dynamic RF excitation.</p>
                <p>Modern semiconductor TCAD systems translate continuous plasma electrodynamics into deterministic solvers, coupling Navier-Stokes neutral gas flow, electromagnetic wave absorption, and Monte Carlo collision tracking. Enforcing strict numerical stability criteria—such as resolving the Debye length and electron plasma frequency—guarantees physical fidelity during high-power, multi-frequency discharge simulations.</p>
                <ul>
                    <li><strong>Kinetic & Collisional Mechanics:</strong> Energy-dependent cross-section integration and non-local transport scaling during high-frequency regime and energy narrowing.</li><li><strong>Computational Stability:</strong> Courant-Friedrichs-Lewy (CFL) limits, charge conservation, and grid convergence in multi-component plasma solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa \gg 1 \implies \Delta \mathcal{E} \approx \frac{8 e V_{\text{rf}}}{3 \omega_{\text{rf}} s} \sqrt{\frac{2e \bar{V}_{\text{sh}}}{M_i}} \propto \frac{1}{\omega_{\text{rf}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor Equipment, Wafer Processing & Foundry Applications of High-Frequency Regime and Energy Narrowing</h3>
                <p>In advanced 300mm wafer fabrication, electronic design automation (EDA), and extreme nanoscale device architectures, operationalizing high-frequency regime and energy narrowing delivers nanometer-scale profile control. Cleanroom process engineers deploy these plasma principles to achieve ultra-high aspect ratio etching, conformal atomic layer deposition (PEALD), damage-free gate stack patterning, and zero-defect chamber seasoning.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet trimming and 3D NAND channel hole etching to EUV low-damage photoresist stripping, integrating Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing into ChipFoundryServices OS guarantees atomic precision, sub-nanometer critical dimension (CD) uniformity, and repeatable chamber-to-chamber matching. Through this unified plasma architecture, foundry engineering teams transform complex plasma phenomena into deterministic, high-yield manufacturing recipes.</p>
                <ul>
                    <li><strong>Foundry Tool Integration:</strong> Direct deployment of Level 4 plasma physics to dual-frequency CCP, high-density ICP, and microwave ECR reactors.</li><li><strong>Yield & Profile Control:</strong> Elimination of aspect-ratio-dependent etching (ARDE), profile bowing, micro-trenching, and plasma-induced charging damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\kappa \gg 1 \implies \Delta \mathcal{E} \approx \frac{8 e V_{\text{rf}}}{3 \omega_{\text{rf}} s} \sqrt{\frac{2e \bar{V}_{\text{sh}}}{M_i}} \propto \frac{1}{\omega_{\text{rf}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive IEDF Bimodal Splitting & Transit Time Simulator</div>
            <div class="lab-subtitle">Adjust plasma discharge parameters to simulate real-time species transport, sheath voltage drops, and experimental wafer response under varying Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheath Transit Parameter tau_ion / tau_rf</span><span class="ctrl-val" id="plasmaionenergydistributions_l4_c1_val">0.4ratio</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l4_c1" min="0.05" max="10.0" step="0.05" value="0.4" oninput="document.getElementById('plasmaionenergydistributions_l4_c1_val').innerText = this.value + 'ratio'; updateLab_plasmaionenergydistributions_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage V_bias (V)</span><span class="ctrl-val" id="plasmaionenergydistributions_l4_c2_val">400V</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l4_c2" min="50" max="1500" step="25" value="400" oninput="document.getElementById('plasmaionenergydistributions_l4_c2_val').innerText = this.value + 'V'; updateLab_plasmaionenergydistributions_4();">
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
                <div class="ro-label">IEDF Energy Spread Delta E (eV)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Splitting Mode (Bimodal vs Monomodal)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l4_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Plasma Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l4_q1">
            <div class="quiz-q-text">In Ion-Energy Distributions (Tier 4: High-Frequency Regime and Energy Narrowing), which physical principle, electromagnetic law, or kinetic invariant fundamentally governs ions requiring multiple rf cycles to cross the sheath, sampling time-average potential v_dc?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q1', 0)">A) It assumes electrons and positive ions diffuse independently through the gas without establishing an ambipolar electric field.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q1', 1)">B) It allows positive ions to enter collisionless boundary sheaths at subsonic speeds without forming a presheath potential drop.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q1', 2)">C) It governs energy-dependent collisional cross sections ($\sigma$), non-Maxwellian electron kinetics (EEDF), ambipolar space-charge field coupling, and the Bohm sheath entrance acoustic criterion ($u_i \ge c_s$).</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q1', 3)">D) It assumes the electron energy distribution is strictly Maxwellian under all high-frequency RF and pulsed discharge conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l4_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for High-Frequency Regime and Energy Narrowing, how do the plasma parameters scale under operational cleanroom conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q2', 0)">A) The formulation exhibits dimensional mismatch between density and potential terms, equating electric field directly to time without velocity factors.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q2', 1)">B) The formulation predicts singular infinite plasma density at standard low-pressure operating regimes, preventing numerical evaluation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q2', 2)">C) The formulation rigorously maintains dimensional consistency, recovers appropriate asymptotic limits in collisionless vs collisional regimes, and satisfies electromagnetic boundary conditions.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q2', 3)">D) The parameters scale independently of chamber pressure and RF bias power, rendering equipment recipe setpoints physically irrelevant.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l4_q3">
            <div class="quiz-q-text">How is High-Frequency Regime and Energy Narrowing directly applied within semiconductor wafer manufacturing, advanced dry etching, or plasma deposition tooling on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q3', 0)">A) It turns vacuum plasma reactors into isotropic liquid wet baths with zero directional ion bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q3', 1)">B) It prevents ions from gaining kinetic energy across the sheath, eliminating all sputtering and physical etch activation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q3', 2)">C) It dictates the ion energy distribution function (IEDF) and angular spread (IADF) across RF-biased electrostatic chucks, achieving anisotropic vertical profiles in sub-2nm GAA nanosheet gate cuts.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l4_q3', 3)">D) It produces completely random lateral ion scattering that destroys gate critical dimensions through severe uncontrolled undercut.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Ion-Energy Distributions Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in high-frequency regime and energy narrowing and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsplasmaied4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: COLLISIONAL CHARGE-EXCHANGE MODULATIONS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Collisional Charge-Exchange Modulations (Tier 5)</div>
            <div class="level-subtitle">Resonant charge transfer generating slow ions inside sheath that produce characteristic multiple secondary peaks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Fundamental Plasma Physics of Collisional Charge-Exchange Modulations</h3>
                <p>At Academic Level 5, Ion-Energy Distributions establishes the core physical electrodynamics, kinetic transport equations, and collective phenomena governing collisional charge-exchange modulations. In industrial processing plasmas, rigorous first principles ensure self-consistent electrostatic field solutions, enforce charge conservation and boundary conditions, and provide the quantitative scaffolding necessary for macroscopic reactor modeling and atomic surface interaction predictions.</p>
                <p>Rigorous study of Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing demands examining the underlying Boltzmann transport equations, Maxwellian and non-Maxwellian velocity distributions, and boundary sheath formations defining this regime. Without formal physical clarity at Level 5, subsequent continuum fluid simulations and wafer process recipes risk severe breakdown due to unstated collisional approximations, neglected high-energy tail dynamics, or invalid sheath assumptions across sub-2nm fabrication nodes.</p>
                <ul>
                    <li><strong>Governing Electrodynamic Invariants:</strong> The fundamental Maxwell-Boltzmann laws, continuity relations, and boundary constraints defining collisional charge-exchange modulations.</li><li><strong>Physical Scaling Laws:</strong> Exact mathematical formulations, Debye shielding behaviors, and asymptotic collision limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ar}^+ + \text{Ar} \xrightarrow{\sigma_{\text{cx}}} \text{Ar} + \text{Ar}^+, \quad f(\mathcal{E}_i) \propto \exp\left( -\frac{s - x(\mathcal{E}_i)}{\lambda_{\text{cx}}} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Modeling, Kinetic Transport & Formulations for Collisional Charge-Exchange Modulations</h3>
                <p>Translating plasma physics into predictive engineering solutions requires robust mathematical formulations, multi-fluid drift-diffusion equations, and particle-in-cell kinetic algorithms. This module investigates how collisional charge-exchange modulations is modeled computationally across multi-scale reactor dimensions, evaluating ionization rate coefficients, electron energy relaxation lengths, and boundary flux distributions under dynamic RF excitation.</p>
                <p>Modern semiconductor TCAD systems translate continuous plasma electrodynamics into deterministic solvers, coupling Navier-Stokes neutral gas flow, electromagnetic wave absorption, and Monte Carlo collision tracking. Enforcing strict numerical stability criteria—such as resolving the Debye length and electron plasma frequency—guarantees physical fidelity during high-power, multi-frequency discharge simulations.</p>
                <ul>
                    <li><strong>Kinetic & Collisional Mechanics:</strong> Energy-dependent cross-section integration and non-local transport scaling during collisional charge-exchange modulations.</li><li><strong>Computational Stability:</strong> Courant-Friedrichs-Lewy (CFL) limits, charge conservation, and grid convergence in multi-component plasma solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ar}^+ + \text{Ar} \xrightarrow{\sigma_{\text{cx}}} \text{Ar} + \text{Ar}^+, \quad f(\mathcal{E}_i) \propto \exp\left( -\frac{s - x(\mathcal{E}_i)}{\lambda_{\text{cx}}} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor Equipment, Wafer Processing & Foundry Applications of Collisional Charge-Exchange Modulations</h3>
                <p>In advanced 300mm wafer fabrication, electronic design automation (EDA), and extreme nanoscale device architectures, operationalizing collisional charge-exchange modulations delivers nanometer-scale profile control. Cleanroom process engineers deploy these plasma principles to achieve ultra-high aspect ratio etching, conformal atomic layer deposition (PEALD), damage-free gate stack patterning, and zero-defect chamber seasoning.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet trimming and 3D NAND channel hole etching to EUV low-damage photoresist stripping, integrating Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing into ChipFoundryServices OS guarantees atomic precision, sub-nanometer critical dimension (CD) uniformity, and repeatable chamber-to-chamber matching. Through this unified plasma architecture, foundry engineering teams transform complex plasma phenomena into deterministic, high-yield manufacturing recipes.</p>
                <ul>
                    <li><strong>Foundry Tool Integration:</strong> Direct deployment of Level 5 plasma physics to dual-frequency CCP, high-density ICP, and microwave ECR reactors.</li><li><strong>Yield & Profile Control:</strong> Elimination of aspect-ratio-dependent etching (ARDE), profile bowing, micro-trenching, and plasma-induced charging damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ar}^+ + \text{Ar} \xrightarrow{\sigma_{\text{cx}}} \text{Ar} + \text{Ar}^+, \quad f(\mathcal{E}_i) \propto \exp\left( -\frac{s - x(\mathcal{E}_i)}{\lambda_{\text{cx}}} \right)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive IEDF Bimodal Splitting & Transit Time Simulator</div>
            <div class="lab-subtitle">Adjust plasma discharge parameters to simulate real-time species transport, sheath voltage drops, and experimental wafer response under varying Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheath Transit Parameter tau_ion / tau_rf</span><span class="ctrl-val" id="plasmaionenergydistributions_l5_c1_val">0.4ratio</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l5_c1" min="0.05" max="10.0" step="0.05" value="0.4" oninput="document.getElementById('plasmaionenergydistributions_l5_c1_val').innerText = this.value + 'ratio'; updateLab_plasmaionenergydistributions_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage V_bias (V)</span><span class="ctrl-val" id="plasmaionenergydistributions_l5_c2_val">400V</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l5_c2" min="50" max="1500" step="25" value="400" oninput="document.getElementById('plasmaionenergydistributions_l5_c2_val').innerText = this.value + 'V'; updateLab_plasmaionenergydistributions_5();">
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
                <div class="ro-label">IEDF Energy Spread Delta E (eV)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Splitting Mode (Bimodal vs Monomodal)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l5_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Plasma Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l5_q1">
            <div class="quiz-q-text">In Ion-Energy Distributions (Tier 5: Collisional Charge-Exchange Modulations), which physical principle, electromagnetic law, or kinetic invariant fundamentally governs resonant charge transfer generating slow ions inside sheath that produce characteristic multiple secondary peaks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q1', 0)">A) It assumes electrons and positive ions diffuse independently through the gas without establishing an ambipolar electric field.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q1', 1)">B) It allows positive ions to enter collisionless boundary sheaths at subsonic speeds without forming a presheath potential drop.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q1', 2)">C) It assumes the electron energy distribution is strictly Maxwellian under all high-frequency RF and pulsed discharge conditions.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q1', 3)">D) It governs energy-dependent collisional cross sections ($\sigma$), non-Maxwellian electron kinetics (EEDF), ambipolar space-charge field coupling, and the Bohm sheath entrance acoustic criterion ($u_i \ge c_s$).</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l5_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Collisional Charge-Exchange Modulations, how do the plasma parameters scale under operational cleanroom conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q2', 0)">A) The formulation exhibits dimensional mismatch between density and potential terms, equating electric field directly to time without velocity factors.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q2', 1)">B) The formulation predicts singular infinite plasma density at standard low-pressure operating regimes, preventing numerical evaluation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q2', 2)">C) The parameters scale independently of chamber pressure and RF bias power, rendering equipment recipe setpoints physically irrelevant.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q2', 3)">D) The formulation rigorously maintains dimensional consistency, recovers appropriate asymptotic limits in collisionless vs collisional regimes, and satisfies electromagnetic boundary conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l5_q3">
            <div class="quiz-q-text">How is Collisional Charge-Exchange Modulations directly applied within semiconductor wafer manufacturing, advanced dry etching, or plasma deposition tooling on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q3', 0)">A) It dictates the ion energy distribution function (IEDF) and angular spread (IADF) across RF-biased electrostatic chucks, achieving anisotropic vertical profiles in sub-2nm GAA nanosheet gate cuts.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q3', 1)">B) It turns vacuum plasma reactors into isotropic liquid wet baths with zero directional ion bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q3', 2)">C) It prevents ions from gaining kinetic energy across the sheath, eliminating all sputtering and physical etch activation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l5_q3', 3)">D) It produces completely random lateral ion scattering that destroys gate critical dimensions through severe uncontrolled undercut.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Ion-Energy Distributions Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in collisional charge-exchange modulations and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsplasmaied5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: TAILORED VOLTAGE WAVEFORMS (TVW) FOR IEDF SHAPING (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Tailored Voltage Waveforms (TVW) for IEDF Shaping (Tier 6)</div>
            <div class="level-subtitle">Synthesizing non-sinusoidal waveforms to create mono-energetic ion beams for atomic layer etching.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Fundamental Plasma Physics of Tailored Voltage Waveforms (TVW) for IEDF Shaping</h3>
                <p>At Academic Level 6, Ion-Energy Distributions establishes the core physical electrodynamics, kinetic transport equations, and collective phenomena governing tailored voltage waveforms (tvw) for iedf shaping. In industrial processing plasmas, rigorous first principles ensure self-consistent electrostatic field solutions, enforce charge conservation and boundary conditions, and provide the quantitative scaffolding necessary for macroscopic reactor modeling and atomic surface interaction predictions.</p>
                <p>Rigorous study of Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing demands examining the underlying Boltzmann transport equations, Maxwellian and non-Maxwellian velocity distributions, and boundary sheath formations defining this regime. Without formal physical clarity at Level 6, subsequent continuum fluid simulations and wafer process recipes risk severe breakdown due to unstated collisional approximations, neglected high-energy tail dynamics, or invalid sheath assumptions across sub-2nm fabrication nodes.</p>
                <ul>
                    <li><strong>Governing Electrodynamic Invariants:</strong> The fundamental Maxwell-Boltzmann laws, continuity relations, and boundary constraints defining tailored voltage waveforms (tvw) for iedf shaping.</li><li><strong>Physical Scaling Laws:</strong> Exact mathematical formulations, Debye shielding behaviors, and asymptotic collision limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V(t) = \sum_{k=1}^N V_k \cos(k \omega t + \phi_k) \implies \text{Single Narrow IEDF Peak}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Modeling, Kinetic Transport & Formulations for Tailored Voltage Waveforms (TVW) for IEDF Shaping</h3>
                <p>Translating plasma physics into predictive engineering solutions requires robust mathematical formulations, multi-fluid drift-diffusion equations, and particle-in-cell kinetic algorithms. This module investigates how tailored voltage waveforms (tvw) for iedf shaping is modeled computationally across multi-scale reactor dimensions, evaluating ionization rate coefficients, electron energy relaxation lengths, and boundary flux distributions under dynamic RF excitation.</p>
                <p>Modern semiconductor TCAD systems translate continuous plasma electrodynamics into deterministic solvers, coupling Navier-Stokes neutral gas flow, electromagnetic wave absorption, and Monte Carlo collision tracking. Enforcing strict numerical stability criteria—such as resolving the Debye length and electron plasma frequency—guarantees physical fidelity during high-power, multi-frequency discharge simulations.</p>
                <ul>
                    <li><strong>Kinetic & Collisional Mechanics:</strong> Energy-dependent cross-section integration and non-local transport scaling during tailored voltage waveforms (tvw) for iedf shaping.</li><li><strong>Computational Stability:</strong> Courant-Friedrichs-Lewy (CFL) limits, charge conservation, and grid convergence in multi-component plasma solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V(t) = \sum_{k=1}^N V_k \cos(k \omega t + \phi_k) \implies \text{Single Narrow IEDF Peak}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor Equipment, Wafer Processing & Foundry Applications of Tailored Voltage Waveforms (TVW) for IEDF Shaping</h3>
                <p>In advanced 300mm wafer fabrication, electronic design automation (EDA), and extreme nanoscale device architectures, operationalizing tailored voltage waveforms (tvw) for iedf shaping delivers nanometer-scale profile control. Cleanroom process engineers deploy these plasma principles to achieve ultra-high aspect ratio etching, conformal atomic layer deposition (PEALD), damage-free gate stack patterning, and zero-defect chamber seasoning.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet trimming and 3D NAND channel hole etching to EUV low-damage photoresist stripping, integrating Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing into ChipFoundryServices OS guarantees atomic precision, sub-nanometer critical dimension (CD) uniformity, and repeatable chamber-to-chamber matching. Through this unified plasma architecture, foundry engineering teams transform complex plasma phenomena into deterministic, high-yield manufacturing recipes.</p>
                <ul>
                    <li><strong>Foundry Tool Integration:</strong> Direct deployment of Level 6 plasma physics to dual-frequency CCP, high-density ICP, and microwave ECR reactors.</li><li><strong>Yield & Profile Control:</strong> Elimination of aspect-ratio-dependent etching (ARDE), profile bowing, micro-trenching, and plasma-induced charging damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V(t) = \sum_{k=1}^N V_k \cos(k \omega t + \phi_k) \implies \text{Single Narrow IEDF Peak}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive IEDF Bimodal Splitting & Transit Time Simulator</div>
            <div class="lab-subtitle">Adjust plasma discharge parameters to simulate real-time species transport, sheath voltage drops, and experimental wafer response under varying Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheath Transit Parameter tau_ion / tau_rf</span><span class="ctrl-val" id="plasmaionenergydistributions_l6_c1_val">0.4ratio</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l6_c1" min="0.05" max="10.0" step="0.05" value="0.4" oninput="document.getElementById('plasmaionenergydistributions_l6_c1_val').innerText = this.value + 'ratio'; updateLab_plasmaionenergydistributions_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage V_bias (V)</span><span class="ctrl-val" id="plasmaionenergydistributions_l6_c2_val">400V</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l6_c2" min="50" max="1500" step="25" value="400" oninput="document.getElementById('plasmaionenergydistributions_l6_c2_val').innerText = this.value + 'V'; updateLab_plasmaionenergydistributions_6();">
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
                <div class="ro-label">IEDF Energy Spread Delta E (eV)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Splitting Mode (Bimodal vs Monomodal)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l6_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Plasma Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l6_q1">
            <div class="quiz-q-text">In Ion-Energy Distributions (Tier 6: Tailored Voltage Waveforms (TVW) for IEDF Shaping), which physical principle, electromagnetic law, or kinetic invariant fundamentally governs synthesizing non-sinusoidal waveforms to create mono-energetic ion beams for atomic layer etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q1', 0)">A) It assumes electrons and positive ions diffuse independently through the gas without establishing an ambipolar electric field.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q1', 1)">B) It allows positive ions to enter collisionless boundary sheaths at subsonic speeds without forming a presheath potential drop.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q1', 2)">C) It assumes the electron energy distribution is strictly Maxwellian under all high-frequency RF and pulsed discharge conditions.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q1', 3)">D) It governs energy-dependent collisional cross sections ($\sigma$), non-Maxwellian electron kinetics (EEDF), ambipolar space-charge field coupling, and the Bohm sheath entrance acoustic criterion ($u_i \ge c_s$).</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l6_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Tailored Voltage Waveforms (TVW) for IEDF Shaping, how do the plasma parameters scale under operational cleanroom conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q2', 0)">A) The formulation exhibits dimensional mismatch between density and potential terms, equating electric field directly to time without velocity factors.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q2', 1)">B) The formulation predicts singular infinite plasma density at standard low-pressure operating regimes, preventing numerical evaluation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q2', 2)">C) The parameters scale independently of chamber pressure and RF bias power, rendering equipment recipe setpoints physically irrelevant.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q2', 3)">D) The formulation rigorously maintains dimensional consistency, recovers appropriate asymptotic limits in collisionless vs collisional regimes, and satisfies electromagnetic boundary conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l6_q3">
            <div class="quiz-q-text">How is Tailored Voltage Waveforms (TVW) for IEDF Shaping directly applied within semiconductor wafer manufacturing, advanced dry etching, or plasma deposition tooling on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q3', 0)">A) It dictates the ion energy distribution function (IEDF) and angular spread (IADF) across RF-biased electrostatic chucks, achieving anisotropic vertical profiles in sub-2nm GAA nanosheet gate cuts.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q3', 1)">B) It turns vacuum plasma reactors into isotropic liquid wet baths with zero directional ion bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q3', 2)">C) It prevents ions from gaining kinetic energy across the sheath, eliminating all sputtering and physical etch activation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l6_q3', 3)">D) It produces completely random lateral ion scattering that destroys gate critical dimensions through severe uncontrolled undercut.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Ion-Energy Distributions Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in tailored voltage waveforms (tvw) for iedf shaping and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsplasmaied6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FOUNDRY ETCH SELECTIVITY OPTIMIZATION VIA IEDF (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Foundry Etch Selectivity Optimization via IEDF (Tier 7)</div>
            <div class="level-subtitle">Positioning ion energy above silicon etch threshold but below gate oxide sputtering threshold.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Fundamental Plasma Physics of Foundry Etch Selectivity Optimization via IEDF</h3>
                <p>At Academic Level 7, Ion-Energy Distributions establishes the core physical electrodynamics, kinetic transport equations, and collective phenomena governing foundry etch selectivity optimization via iedf. In industrial processing plasmas, rigorous first principles ensure self-consistent electrostatic field solutions, enforce charge conservation and boundary conditions, and provide the quantitative scaffolding necessary for macroscopic reactor modeling and atomic surface interaction predictions.</p>
                <p>Rigorous study of Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing demands examining the underlying Boltzmann transport equations, Maxwellian and non-Maxwellian velocity distributions, and boundary sheath formations defining this regime. Without formal physical clarity at Level 7, subsequent continuum fluid simulations and wafer process recipes risk severe breakdown due to unstated collisional approximations, neglected high-energy tail dynamics, or invalid sheath assumptions across sub-2nm fabrication nodes.</p>
                <ul>
                    <li><strong>Governing Electrodynamic Invariants:</strong> The fundamental Maxwell-Boltzmann laws, continuity relations, and boundary constraints defining foundry etch selectivity optimization via iedf.</li><li><strong>Physical Scaling Laws:</strong> Exact mathematical formulations, Debye shielding behaviors, and asymptotic collision limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{E}_{\text{th,Si}} < \mathcal{E}_i < \mathcal{E}_{\text{th,SiO}_2} \implies \text{Infinite Etch Selectivity}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Modeling, Kinetic Transport & Formulations for Foundry Etch Selectivity Optimization via IEDF</h3>
                <p>Translating plasma physics into predictive engineering solutions requires robust mathematical formulations, multi-fluid drift-diffusion equations, and particle-in-cell kinetic algorithms. This module investigates how foundry etch selectivity optimization via iedf is modeled computationally across multi-scale reactor dimensions, evaluating ionization rate coefficients, electron energy relaxation lengths, and boundary flux distributions under dynamic RF excitation.</p>
                <p>Modern semiconductor TCAD systems translate continuous plasma electrodynamics into deterministic solvers, coupling Navier-Stokes neutral gas flow, electromagnetic wave absorption, and Monte Carlo collision tracking. Enforcing strict numerical stability criteria—such as resolving the Debye length and electron plasma frequency—guarantees physical fidelity during high-power, multi-frequency discharge simulations.</p>
                <ul>
                    <li><strong>Kinetic & Collisional Mechanics:</strong> Energy-dependent cross-section integration and non-local transport scaling during foundry etch selectivity optimization via iedf.</li><li><strong>Computational Stability:</strong> Courant-Friedrichs-Lewy (CFL) limits, charge conservation, and grid convergence in multi-component plasma solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{E}_{\text{th,Si}} < \mathcal{E}_i < \mathcal{E}_{\text{th,SiO}_2} \implies \text{Infinite Etch Selectivity}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor Equipment, Wafer Processing & Foundry Applications of Foundry Etch Selectivity Optimization via IEDF</h3>
                <p>In advanced 300mm wafer fabrication, electronic design automation (EDA), and extreme nanoscale device architectures, operationalizing foundry etch selectivity optimization via iedf delivers nanometer-scale profile control. Cleanroom process engineers deploy these plasma principles to achieve ultra-high aspect ratio etching, conformal atomic layer deposition (PEALD), damage-free gate stack patterning, and zero-defect chamber seasoning.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet trimming and 3D NAND channel hole etching to EUV low-damage photoresist stripping, integrating Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing into ChipFoundryServices OS guarantees atomic precision, sub-nanometer critical dimension (CD) uniformity, and repeatable chamber-to-chamber matching. Through this unified plasma architecture, foundry engineering teams transform complex plasma phenomena into deterministic, high-yield manufacturing recipes.</p>
                <ul>
                    <li><strong>Foundry Tool Integration:</strong> Direct deployment of Level 7 plasma physics to dual-frequency CCP, high-density ICP, and microwave ECR reactors.</li><li><strong>Yield & Profile Control:</strong> Elimination of aspect-ratio-dependent etching (ARDE), profile bowing, micro-trenching, and plasma-induced charging damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{E}_{\text{th,Si}} < \mathcal{E}_i < \mathcal{E}_{\text{th,SiO}_2} \implies \text{Infinite Etch Selectivity}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive IEDF Bimodal Splitting & Transit Time Simulator</div>
            <div class="lab-subtitle">Adjust plasma discharge parameters to simulate real-time species transport, sheath voltage drops, and experimental wafer response under varying Ion-energy distribution functions (IEDF), sheath transit time, bimodal splitting, and collisional charge-exchange tailing conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sheath Transit Parameter tau_ion / tau_rf</span><span class="ctrl-val" id="plasmaionenergydistributions_l7_c1_val">0.4ratio</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l7_c1" min="0.05" max="10.0" step="0.05" value="0.4" oninput="document.getElementById('plasmaionenergydistributions_l7_c1_val').innerText = this.value + 'ratio'; updateLab_plasmaionenergydistributions_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage V_bias (V)</span><span class="ctrl-val" id="plasmaionenergydistributions_l7_c2_val">400V</span></div>
                    <input type="range" class="ctrl-slider" id="plasmaionenergydistributions_l7_c2" min="50" max="1500" step="25" value="400" oninput="document.getElementById('plasmaionenergydistributions_l7_c2_val').innerText = this.value + 'V'; updateLab_plasmaionenergydistributions_7();">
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
                <div class="ro-label">IEDF Energy Spread Delta E (eV)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Splitting Mode (Bimodal vs Monomodal)</div>
                <div class="ro-val" id="plasmaionenergydistributions_l7_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Plasma Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l7_q1">
            <div class="quiz-q-text">In Ion-Energy Distributions (Tier 7: Foundry Etch Selectivity Optimization via IEDF), which physical principle, electromagnetic law, or kinetic invariant fundamentally governs positioning ion energy above silicon etch threshold but below gate oxide sputtering threshold?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q1', 0)">A) It assumes electrons and positive ions diffuse independently through the gas without establishing an ambipolar electric field.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q1', 1)">B) It allows positive ions to enter collisionless boundary sheaths at subsonic speeds without forming a presheath potential drop.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q1', 2)">C) It governs energy-dependent collisional cross sections ($\sigma$), non-Maxwellian electron kinetics (EEDF), ambipolar space-charge field coupling, and the Bohm sheath entrance acoustic criterion ($u_i \ge c_s$).</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q1', 3)">D) It assumes the electron energy distribution is strictly Maxwellian under all high-frequency RF and pulsed discharge conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l7_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Foundry Etch Selectivity Optimization via IEDF, how do the plasma parameters scale under operational cleanroom conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q2', 0)">A) The formulation rigorously maintains dimensional consistency, recovers appropriate asymptotic limits in collisionless vs collisional regimes, and satisfies electromagnetic boundary conditions.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q2', 1)">B) The formulation exhibits dimensional mismatch between density and potential terms, equating electric field directly to time without velocity factors.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q2', 2)">C) The formulation predicts singular infinite plasma density at standard low-pressure operating regimes, preventing numerical evaluation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q2', 3)">D) The parameters scale independently of chamber pressure and RF bias power, rendering equipment recipe setpoints physically irrelevant.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-plasmaionenergydistributions_l7_q3">
            <div class="quiz-q-text">How is Foundry Etch Selectivity Optimization via IEDF directly applied within semiconductor wafer manufacturing, advanced dry etching, or plasma deposition tooling on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q3', 0)">A) It turns vacuum plasma reactors into isotropic liquid wet baths with zero directional ion bombardment.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q3', 1)">B) It prevents ions from gaining kinetic energy across the sheath, eliminating all sputtering and physical etch activation.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q3', 2)">C) It dictates the ion energy distribution function (IEDF) and angular spread (IADF) across RF-biased electrostatic chucks, achieving anisotropic vertical profiles in sub-2nm GAA nanosheet gate cuts.</button>                <button class="quiz-option" onclick="checkQuiz('plasmaionenergydistributions_l7_q3', 3)">D) It produces completely random lateral ion scattering that destroys gate critical dimensions through severe uncontrolled undercut.</button>
            </div>
            <div class="quiz-explanation" id="exp-plasmaionenergydistributions_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Ion-Energy Distributions Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in foundry etch selectivity optimization via iedf and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsplasmaied7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master Ion Energy Metrologist</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PLASMA-IEDF-L1-00000000-VERIFIED</div>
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
    "plasmaionenergydistributions_l1_q1": {
        "correct": 2,
        "exp": "In Definition of the Ion Energy Distribution Function, kinetic transport and sheath electrodynamics require self-consistent ambipolar coupling, non-local electron heating, and the Bohm criterion for quantifying the probability density function of ion kinetic energy impacting the wafer plane."
    },
    "plasmaionenergydistributions_l1_q2": {
        "correct": 1,
        "exp": "Quantitative plasma modeling of Definition of the Ion Energy Distribution Function requires strict dimensional homogeneity, well-posed electromagnetic boundary conditions, and correct asymptotic scaling across pressure regimes."
    },
    "plasmaionenergydistributions_l1_q3": {
        "correct": 2,
        "exp": "In sheath physics and ion transport, Definition of the Ion Energy Distribution Function controls directional ion acceleration and energy spectra essential for high-aspect-ratio anisotropic etching."
    },
    "plasmaionenergydistributions_l2_q1": {
        "correct": 1,
        "exp": "In Sheath Transit Time vs RF Period Parameter, kinetic transport and sheath electrodynamics require self-consistent ambipolar coupling, non-local electron heating, and the Bohm criterion for dimensionless transit parameter tau_ion/tau_rf determining whether ions experience instantaneous or time-average potential."
    },
    "plasmaionenergydistributions_l2_q2": {
        "correct": 2,
        "exp": "Quantitative plasma modeling of Sheath Transit Time vs RF Period Parameter requires strict dimensional homogeneity, well-posed electromagnetic boundary conditions, and correct asymptotic scaling across pressure regimes."
    },
    "plasmaionenergydistributions_l2_q3": {
        "correct": 1,
        "exp": "In sheath physics and ion transport, Sheath Transit Time vs RF Period Parameter controls directional ion acceleration and energy spectra essential for high-aspect-ratio anisotropic etching."
    },
    "plasmaionenergydistributions_l3_q1": {
        "correct": 0,
        "exp": "In Low-Frequency Regime and Wide Bimodal Splitting, kinetic transport and sheath electrodynamics require self-consistent ambipolar coupling, non-local electron heating, and the Bohm criterion for ions traversing the sheath in a fraction of an rf cycle, striking wafer with full peak-to-peak energy swing."
    },
    "plasmaionenergydistributions_l3_q2": {
        "correct": 1,
        "exp": "Quantitative plasma modeling of Low-Frequency Regime and Wide Bimodal Splitting requires strict dimensional homogeneity, well-posed electromagnetic boundary conditions, and correct asymptotic scaling across pressure regimes."
    },
    "plasmaionenergydistributions_l3_q3": {
        "correct": 1,
        "exp": "In sheath physics and ion transport, Low-Frequency Regime and Wide Bimodal Splitting controls directional ion acceleration and energy spectra essential for high-aspect-ratio anisotropic etching."
    },
    "plasmaionenergydistributions_l4_q1": {
        "correct": 2,
        "exp": "In High-Frequency Regime and Energy Narrowing, kinetic transport and sheath electrodynamics require self-consistent ambipolar coupling, non-local electron heating, and the Bohm criterion for ions requiring multiple rf cycles to cross the sheath, sampling time-average potential v_dc."
    },
    "plasmaionenergydistributions_l4_q2": {
        "correct": 2,
        "exp": "Quantitative plasma modeling of High-Frequency Regime and Energy Narrowing requires strict dimensional homogeneity, well-posed electromagnetic boundary conditions, and correct asymptotic scaling across pressure regimes."
    },
    "plasmaionenergydistributions_l4_q3": {
        "correct": 2,
        "exp": "In sheath physics and ion transport, High-Frequency Regime and Energy Narrowing controls directional ion acceleration and energy spectra essential for high-aspect-ratio anisotropic etching."
    },
    "plasmaionenergydistributions_l5_q1": {
        "correct": 3,
        "exp": "In Collisional Charge-Exchange Modulations, kinetic transport and sheath electrodynamics require self-consistent ambipolar coupling, non-local electron heating, and the Bohm criterion for resonant charge transfer generating slow ions inside sheath that produce characteristic multiple secondary peaks."
    },
    "plasmaionenergydistributions_l5_q2": {
        "correct": 3,
        "exp": "Quantitative plasma modeling of Collisional Charge-Exchange Modulations requires strict dimensional homogeneity, well-posed electromagnetic boundary conditions, and correct asymptotic scaling across pressure regimes."
    },
    "plasmaionenergydistributions_l5_q3": {
        "correct": 0,
        "exp": "In sheath physics and ion transport, Collisional Charge-Exchange Modulations controls directional ion acceleration and energy spectra essential for high-aspect-ratio anisotropic etching."
    },
    "plasmaionenergydistributions_l6_q1": {
        "correct": 3,
        "exp": "In Tailored Voltage Waveforms (TVW) for IEDF Shaping, kinetic transport and sheath electrodynamics require self-consistent ambipolar coupling, non-local electron heating, and the Bohm criterion for synthesizing non-sinusoidal waveforms to create mono-energetic ion beams for atomic layer etching."
    },
    "plasmaionenergydistributions_l6_q2": {
        "correct": 3,
        "exp": "Quantitative plasma modeling of Tailored Voltage Waveforms (TVW) for IEDF Shaping requires strict dimensional homogeneity, well-posed electromagnetic boundary conditions, and correct asymptotic scaling across pressure regimes."
    },
    "plasmaionenergydistributions_l6_q3": {
        "correct": 0,
        "exp": "In sheath physics and ion transport, Tailored Voltage Waveforms (TVW) for IEDF Shaping controls directional ion acceleration and energy spectra essential for high-aspect-ratio anisotropic etching."
    },
    "plasmaionenergydistributions_l7_q1": {
        "correct": 2,
        "exp": "In Foundry Etch Selectivity Optimization via IEDF, kinetic transport and sheath electrodynamics require self-consistent ambipolar coupling, non-local electron heating, and the Bohm criterion for positioning ion energy above silicon etch threshold but below gate oxide sputtering threshold."
    },
    "plasmaionenergydistributions_l7_q2": {
        "correct": 0,
        "exp": "Quantitative plasma modeling of Foundry Etch Selectivity Optimization via IEDF requires strict dimensional homogeneity, well-posed electromagnetic boundary conditions, and correct asymptotic scaling across pressure regimes."
    },
    "plasmaionenergydistributions_l7_q3": {
        "correct": 2,
        "exp": "In sheath physics and ion transport, Foundry Etch Selectivity Optimization via IEDF controls directional ion acceleration and energy spectra essential for high-aspect-ratio anisotropic etching."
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
        "title": "Ion-Energy Distributions Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in definition of the ion energy distribution function and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering."
    },
    "2": {
        "title": "Ion-Energy Distributions Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in sheath transit time vs rf period parameter and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering."
    },
    "3": {
        "title": "Ion-Energy Distributions Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in low-frequency regime and wide bimodal splitting and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering."
    },
    "4": {
        "title": "Ion-Energy Distributions Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in high-frequency regime and energy narrowing and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering."
    },
    "5": {
        "title": "Ion-Energy Distributions Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in collisional charge-exchange modulations and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering."
    },
    "6": {
        "title": "Ion-Energy Distributions Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in tailored voltage waveforms (tvw) for iedf shaping and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering."
    },
    "7": {
        "title": "Ion-Energy Distributions Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in foundry etch selectivity optimization via iedf and verified plasma kinetic modeling, sheath electrodynamics, and semiconductor cleanroom equipment engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsplasmaied' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PLASMA-IEDF-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_plasmaionenergydistributions_1() {

                var v1 = parseFloat(document.getElementById('plasmaionenergydistributions_l1_c1').value);
                var v2 = parseFloat(document.getElementById('plasmaionenergydistributions_l1_c2').value);
                var score = ((v1 * 1.22) + (v2 * 0.44) * (1 * 0.68)).toFixed(2);
                document.getElementById('plasmaionenergydistributions_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('plasmaionenergydistributions_l1_r2').innerText = score > 42 ? 'Stable High-Density Plasma / Uniform Regime' : 'Low-Coupling / Sheath Transition Regime';
            
}
function updateLab_plasmaionenergydistributions_2() {

                var v1 = parseFloat(document.getElementById('plasmaionenergydistributions_l2_c1').value);
                var v2 = parseFloat(document.getElementById('plasmaionenergydistributions_l2_c2').value);
                var score = ((v1 * 1.22) + (v2 * 0.44) * (2 * 0.68)).toFixed(2);
                document.getElementById('plasmaionenergydistributions_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('plasmaionenergydistributions_l2_r2').innerText = score > 42 ? 'Stable High-Density Plasma / Uniform Regime' : 'Low-Coupling / Sheath Transition Regime';
            
}
function updateLab_plasmaionenergydistributions_3() {

                var v1 = parseFloat(document.getElementById('plasmaionenergydistributions_l3_c1').value);
                var v2 = parseFloat(document.getElementById('plasmaionenergydistributions_l3_c2').value);
                var score = ((v1 * 1.22) + (v2 * 0.44) * (3 * 0.68)).toFixed(2);
                document.getElementById('plasmaionenergydistributions_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('plasmaionenergydistributions_l3_r2').innerText = score > 42 ? 'Stable High-Density Plasma / Uniform Regime' : 'Low-Coupling / Sheath Transition Regime';
            
}
function updateLab_plasmaionenergydistributions_4() {

                var v1 = parseFloat(document.getElementById('plasmaionenergydistributions_l4_c1').value);
                var v2 = parseFloat(document.getElementById('plasmaionenergydistributions_l4_c2').value);
                var score = ((v1 * 1.22) + (v2 * 0.44) * (4 * 0.68)).toFixed(2);
                document.getElementById('plasmaionenergydistributions_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('plasmaionenergydistributions_l4_r2').innerText = score > 42 ? 'Stable High-Density Plasma / Uniform Regime' : 'Low-Coupling / Sheath Transition Regime';
            
}
function updateLab_plasmaionenergydistributions_5() {

                var v1 = parseFloat(document.getElementById('plasmaionenergydistributions_l5_c1').value);
                var v2 = parseFloat(document.getElementById('plasmaionenergydistributions_l5_c2').value);
                var score = ((v1 * 1.22) + (v2 * 0.44) * (5 * 0.68)).toFixed(2);
                document.getElementById('plasmaionenergydistributions_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('plasmaionenergydistributions_l5_r2').innerText = score > 42 ? 'Stable High-Density Plasma / Uniform Regime' : 'Low-Coupling / Sheath Transition Regime';
            
}
function updateLab_plasmaionenergydistributions_6() {

                var v1 = parseFloat(document.getElementById('plasmaionenergydistributions_l6_c1').value);
                var v2 = parseFloat(document.getElementById('plasmaionenergydistributions_l6_c2').value);
                var score = ((v1 * 1.22) + (v2 * 0.44) * (6 * 0.68)).toFixed(2);
                document.getElementById('plasmaionenergydistributions_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('plasmaionenergydistributions_l6_r2').innerText = score > 42 ? 'Stable High-Density Plasma / Uniform Regime' : 'Low-Coupling / Sheath Transition Regime';
            
}
function updateLab_plasmaionenergydistributions_7() {

                var v1 = parseFloat(document.getElementById('plasmaionenergydistributions_l7_c1').value);
                var v2 = parseFloat(document.getElementById('plasmaionenergydistributions_l7_c2').value);
                var score = ((v1 * 1.22) + (v2 * 0.44) * (7 * 0.68)).toFixed(2);
                document.getElementById('plasmaionenergydistributions_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('plasmaionenergydistributions_l7_r2').innerText = score > 42 ? 'Stable High-Density Plasma / Uniform Regime' : 'Low-Coupling / Sheath Transition Regime';
            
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
    updateLab_plasmaionenergydistributions_1();
    updateLab_plasmaionenergydistributions_2();
    updateLab_plasmaionenergydistributions_3();
    updateLab_plasmaionenergydistributions_4();
    updateLab_plasmaionenergydistributions_5();
    updateLab_plasmaionenergydistributions_6();
    updateLab_plasmaionenergydistributions_7();
    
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
