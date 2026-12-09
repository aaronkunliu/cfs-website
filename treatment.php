<?php
// CFS Treatment
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Treatment | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Treatment: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and thermal physics of post-implant wafer treatment: Rapid Thermal Annealing (RTA), Solid-Phase Epitaxial Regrowth (SPER), sub-millisecond Flash Lamp Annealing (FLA), non-melt Laser Spike Annealing (LSA), self-aligned nickel-platinum silicidation (NiPtSi), and sub-400°C microwave annealing for 3D CFET logic.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/treatment.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Treatment | CFS Masterclasses">
    <meta property="og:description" content="The master science and thermal physics of post-implant wafer treatment: Rapid Thermal Annealing (RTA), Solid-Phase Epitaxial Regrowth (SPER), sub-millisecond Flash Lamp Annealing (FLA), non-melt Laser Spike Annealing (LSA), self-aligned nickel-platinum silicidation (NiPtSi), and sub-400°C microwave annealing for 3D CFET logic.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/treatment.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/treatment.php" style="color: #76b900; font-weight: 700;">Treatment <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Rapid Thermal Annealing & Solid-Phase Epitaxy to Sub-Millisecond Laser Spike & Microwave Kinetics
    </div>
    <h1>Treatment</h1>
    <p>The master science and thermal physics of post-implant wafer treatment: Rapid Thermal Annealing (RTA), Solid-Phase Epitaxial Regrowth (SPER), sub-millisecond Flash Lamp Annealing (FLA), non-melt Laser Spike Annealing (LSA), self-aligned nickel-platinum silicidation (NiPtSi), and sub-400°C microwave annealing for 3D CFET logic.</p>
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

<!-- LEVEL 1: HEALING ATOMIC SCARS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Healing Atomic Scars</div>
            <div class="level-subtitle">Discover how high-tech heat lamps repair bruised crystals and wake up sleepy dopants.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Why Does Silicon Need Healing?</h3>
                <p>When the ion implanter shoots dopant atoms into a silicon wafer, it behaves like firing tiny cannonballs into a neatly stacked wall of building blocks. Silicon atoms get knocked out of place, leaving behind atomic bruises and cracks!</p>
                <p>Even worse: the newly arrived dopant atoms are trapped in awkward spaces between the blocks—they are asleep and cannot conduct electricity. The wafer must undergo 'treatment' to heal the damage and wake them up!</p>
                <ul>
                    <li><strong>Lattice Bruises:</strong> Disordered silicon atoms knocked out of their crystalline slots.</li><li><strong>Dopant Activation:</strong> Moving dopant atoms into proper grid positions so they can conduct electricity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Implanted State: Damaged \& Inactive} \xrightarrow{\text{Heat Treatment}} \text{Crystalline \& 100\% Electrically Active}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Flash Heating: Rapid Thermal Annealing</h3>
                <p>In the old days, wafers were baked in huge ovens for hours. But long baking makes dopant atoms wander around too much, blurring sharp transistor boundaries!</p>
                <p>Modern fabs use Rapid Thermal Annealing (RTA). Rows of super-bright halogen heat lamps flash on for just a few seconds, heating the wafer to 1,000°C in the blink of an eye. The atoms vibrate violently, snap back into their perfect grid positions, and lock in place!</p>
                <ul>
                    <li><strong>Rapid Thermal Annealing (RTA):</strong> Ultra-fast lamp heating lasting only seconds.</li><li><strong>Halogen Heat Lamps:</strong> Arrays of powerful gold-plated infrared lamps surrounding the wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Heating Ramp Rate } \frac{dT}{dt} \ge 150^\circ\text{C/second}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Testing the Resistance</h3>
                <p>How do engineers know the treatment worked? They touch four microscopic needle probes onto the wafer surface and send a tiny electric current through the silicon.</p>
                <p>Before treatment, the damaged silicon acts like a stone wall blocking electricity. After proper heat treatment, electrical resistance plummets by a factor of 10,000, proving all the dopants are awake and ready to power computer chips!</p>
                <ul>
                    <li><strong>Four-Point Probe:</strong> Precision instrument measuring electrical sheet resistance.</li><li><strong>Sheet Resistance Drop:</strong> Proof of complete electrical activation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sheet Resistance } R_s \approx 4.532 \times \frac{V}{I} \quad (\Omega/\square)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">RTA Anneal Temperature & Sheet Resistance Solver</div>
            <div class="lab-subtitle">Adjust RTA peak temperature (°C) and spike duration to see lattice damage repair and electrical sheet resistance drop.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RTA Peak Temperature (°C)</span><span class="ctrl-val" id="trt_temp_l1_val">1000</span></div>
                    <input type="range" class="ctrl-slider" id="trt_temp_l1" min="700" max="1100" step="25" value="1000" oninput="document.getElementById('trt_temp_l1_val').innerText = this.value + ''; updateLab_treatment_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spike Duration (seconds)</span><span class="ctrl-val" id="trt_time_l1_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="trt_time_l1" min="1" max="30" step="1" value="5" oninput="document.getElementById('trt_time_l1_val').innerText = this.value + ''; updateLab_treatment_1();">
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
                <div class="ro-label">Electrical Activation</div>
                <div class="ro-val" id="trt_act_pct_l1">94.2% Activated</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Measured Sheet Resistance</div>
                <div class="ro-val" id="trt_rs_out_l1">142 Ω/sq (Highly Conductive)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l1_q1">
            <div class="quiz-q-text">Why is a thermal treatment (annealing) mandatory after ion implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q1', 0)">A) To repair crystal lattice damage caused by energetic ion collisions and move dopants into substitutional lattice sites where they become electrically active</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q1', 1)">B) To melt the wafer into glass</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q1', 2)">C) To burn off the silicon surface</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q1', 3)">D) To color the chip black</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l1_q2">
            <div class="quiz-q-text">Why is Rapid Thermal Annealing (RTA) preferred over traditional multi-hour tube furnace bakes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q2', 0)">A) Ultra-short heating durations minimize unwanted dopant diffusion, preserving ultra-sharp transistor junction profiles</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q2', 1)">B) RTA uses zero electricity</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q2', 2)">C) Furnace tubes are made of plastic that melts</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q2', 3)">D) RTA freezes the wafer to liquid nitrogen levels</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l1_q3">
            <div class="quiz-q-text">What diagnostic tool uses four in-line micro-needles to verify that dopants have become electrically active?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q3', 0)">A) A Four-Point Probe measuring sheet resistance (Rs)</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q3', 1)">B) A surface profilometer measuring step height</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q3', 2)">C) An optical reflectometer measuring dielectric thickness</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l1_q3', 3)">D) A quartz crystal microbalance measuring film mass</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Healing Atomic Scars Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfstrt1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: RAPID THERMAL PROCESSING (RTP) & PYROMETRY -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Rapid Thermal Processing (RTP) & Pyrometry</div>
            <div class="level-subtitle">Explore non-contact optical pyrometers, halogen lamp banks, and emissivity calibration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>RTP Chamber Architecture & Lamp Banks</h3>
                <p>Inside an RTP chamber, a 300mm wafer is suspended inside a cold-wall quartz chamber surrounded by over 100 high-power tungsten-halogen lamps arranged in hexagonal or concentric arrays.</p>
                <p>The lamps deliver up to 100 kilowatts of optical radiant energy directly into the wafer. Gold-plated reflectors focus the infrared radiation evenly across both sides of the wafer, driving temperatures from 20°C to 1,050°C in less than 5 seconds.</p>
                <ul>
                    <li><strong>Cold-Wall Chamber:</strong> Water-cooled chamber walls preventing wall desorption and contamination.</li><li><strong>Tungsten-Halogen Arrays:</strong> Multi-zone infrared lamp banks driving ramp rates $&gt; 200^\circ\text{C/sec}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{rad}} = \epsilon \cdot \sigma_{\text{SB}} \cdot A_{\text{wafer}} \left( T_{\text{wafer}}^4 - T_{\text{wall}}^4 \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Optical Pyrometry & The Emissivity Challenge</h3>
                <p>You cannot attach a physical thermocouple wire to a wafer spinning at 1,000°C inside a vacuum chamber. Instead, temperature is measured from outside using high-speed Optical Pyrometers.</p>
                <p>Pyrometers measure emitted infrared thermal radiation ($\lambda \sim 0.95\,\mu\text{m}$). However, a wafer's optical 'emissivity' ($\epsilon$) varies dramatically depending on whether its back-side is coated with oxide, nitride, or bare silicon. Pyrometers use in-situ laser reflectometry to measure emissivity continuously, calculating temperature accurate to $\pm 1.0^\circ\text{C}$.</p>
                <ul>
                    <li><strong>Planck's Blackbody Law:</strong> Relating spectral radiance $L_\lambda$ to absolute temperature $T$.</li><li><strong>Emissivity Compensation:</strong> Correcting for optical reflectivity variations across processed wafers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_\lambda(T) = \epsilon(\lambda, T) \cdot \frac{2 h c^2}{\lambda^5 \left( \exp\left(\frac{h c}{\lambda k_B T}\right) - 1 \right)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Process Atmospheres (N2, O2, NH3, H2/N2)</h3>
                <p>Annealing is never performed in plain room air. Oxygen in ambient air would instantly burn and oxidize the wafer into thick, uncontrolled glass. RTP chambers are purged with high-purity inert gases.</p>
                <p>Pure nitrogen ($N_2$) or argon ($Ar$) provides inert activation. Adding trace oxygen ($100\,\text{ppm } O_2$) seals the surface against dopant outgassing. For silicide treatments or gate nitridation, reactive gases like ammonia ($NH_3$) or forming gas ($5\% H_2 \text{ in } N_2$) are injected.</p>
                <ul>
                    <li><strong>Inert Purge ($N_2 / Ar$):</strong> Preventing parasitic oxidation and dopant evaporation.</li><li><strong>Forming Gas ($H_2 / N_2$):</strong> Annealing dangling silicon interface bonds to eliminate electronic trap states.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dangling Bond Passivation: } \text{Si}^\bullet + H^\bullet \rightarrow \text{Si-H} \quad (\text{Reduces Interface Traps: } D_{it} < 10^{10}\,\text{cm}^{-2}\text{eV}^{-1})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Optical Pyrometer Emissivity & Temperature Solver</div>
            <div class="lab-subtitle">Simulate how back-side wafer film coatings alter optical emissivity and evaluate pyrometer temperature calibration accuracy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Back-Side Coating</span><span class="ctrl-val" id="trt_film_type_l2_val">100nm Oxide on Silicon (eps = 0.82)</span></div>
                    <input type="range" class="ctrl-slider" id="trt_film_type_l2" min="0" max="100" step="1" value="100nm Oxide on Silicon (eps = 0.82)" oninput="document.getElementById('trt_film_type_l2_val').innerText = this.value + ''; updateLab_treatment_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Detected IR Radiance (Arb Units)</span><span class="ctrl-val" id="trt_rad_pwr_l2_val">65</span></div>
                    <input type="range" class="ctrl-slider" id="trt_rad_pwr_l2" min="20" max="100" step="5" value="65" oninput="document.getElementById('trt_rad_pwr_l2_val').innerText = this.value + ''; updateLab_treatment_2();">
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
                <div class="ro-label">Calculated True Wafer Temp</div>
                <div class="ro-val" id="trt_true_temp_l2">1,024°C</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Uncalibrated Error Without Emissivity</div>
                <div class="ro-val" id="trt_uncal_err_l2">-38.5°C (CRITICAL ERROR)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l2_q1">
            <div class="quiz-q-text">Why is optical pyrometry used to measure wafer temperature inside an RTP chamber instead of physical contact thermocouples?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q1', 0)">A) Wafers rotate at high speeds and heat to over 1,000°C in seconds; non-contact pyrometers measure infrared thermal radiation without touching or contaminating the wafer</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q1', 1)">B) Thermocouples only work in freezing liquid nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q1', 2)">C) Thermocouples are made of wood and would burn</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q1', 3)">D) Pyrometers are cheaper than copper wire</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l2_q2">
            <div class="quiz-q-text">What parameter must be dynamically compensated by the pyrometer when switching between wafers with different dielectric coatings?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q2', 0)">A) Surface emissivity (ε), which alters the ratio of emitted thermal radiation to blackbody radiance</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q2', 1)">B) Chamber wall reflectivity and quartz window transmission degradation</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q2', 2)">C) Substrate thermal conductivity variations across dopant concentrations</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q2', 3)">D) Convective cooling rates dictated by process gas flow velocities</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l2_q3">
            <div class="quiz-q-text">What is the purpose of 'forming gas' (5% H2 in N2) anneals during final back-end wafer processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q3', 0)">A) Hydrogen atoms diffuse into the silicon/oxide interface, chemically binding to dangling bonds and eliminating electronic trap states</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q3', 1)">B) To ignite miniature fires that clean dust off the chip</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q3', 2)">C) To convert aluminum wires into pure silver</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l2_q3', 3)">D) To make the wafer magnetic</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Rapid Thermal Processing (RTP) & Pyrometry Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfstrt2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SOLID-PHASE EPITAXIAL REGROWTH (SPER) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Solid-Phase Epitaxial Regrowth (SPER)</div>
            <div class="level-subtitle">Formulate crystallization kinetics, crystallographic plane velocities, and dopant substitution.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Recrystallization via SPER</h3>
                <p>When Pre-Amorphization Implantation (PAI) leaves an amorphous silicon layer ($a-\text{Si}$), the wafer does NOT need to be melted to restore crystal order. At temperatures as low as 550°C–650°C, the layer recrystallizes via Solid-Phase Epitaxial Regrowth (SPER).</p>
                <p>Starting at the single-crystal substrate interface, silicon atoms break disordered bonds and re-align with the underlying crystalline template. The amorphous-crystalline ($a/c$) interface sweeps upward toward the surface at nanometers per second, leaving a pristine single crystal in its wake!</p>
                <ul>
                    <li><strong>SPER Regrowth:</strong> Non-melt solid-state crystallization templated by the crystalline substrate.</li><li><strong>Regrowth Velocity:</strong> Obeys Arrhenius kinetics: $v(T) = v_0 \cdot \exp(-E_a / k_B T)$ ($E_a \approx 2.7\,\text{eV}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$v_{\text{SPER}}(T) = v_0 \cdot \exp\left(-\frac{E_a}{k_B T}\right) \quad (v_0 \approx 3.1 \times 10^8\,\text{nm/s}, \, E_a = 2.7\,\text{eV})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Crystallographic Plane Dependence ($v_{[100]} &gt; v_{[110]} &gt; v_{[111]}$)</h3>
                <p>SPER velocity depends strongly on the orientation of the crystalline growth plane. Growth on a $(100)$ plane is roughly $2.5\times$ faster than on a $(110)$ plane, and over $20\times$ faster than on a $(111)$ plane!</p>
                <p>On $(111)$ planes, atoms must form three coordinated bonds simultaneously before finding their correct lattice positions. This sluggish growth often leads to atomic stacking errors, creating twin boundary defects that degrade transistor mobility unless orientation is engineered properly.</p>
                <ul>
                    <li><strong>Plane Velocities:</strong> $v_{(100)} \approx 2.5 \cdot v_{(110)} \approx 25 \cdot v_{(111)}$.</li><li><strong>Twin Defect Formation:</strong> Sluggish $(111)$ recrystallization nucleating crystallographic twins.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{v_{(100)}}{v_{(111)}} \approx 25 \quad (\text{Due to Double-Bond vs Single-Bond Nucleation Barriers})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Metastable Dopant Activation & Solubility Limits</h3>
                <p>Every dopant element has an equilibrium 'solid solubility limit' ($C_{\text{solid}}$) in silicon. For example, at 900°C, silicon can dissolve at most $1.5 \times 10^{20}\,\text{cm}^{-3}$ of boron.</p>
                <p>SPER achieves a chemical marvel: as the recrystallization wavefront sweeps past dopant atoms at 600°C, it traps dopants into substitutional lattice sites regardless of thermodynamic solubility! This achieves 'metastable activation' well beyond equilibrium limits, slashing contact resistance.</p>
                <ul>
                    <li><strong>Metastable Activation:</strong> Trapping dopants into lattice sites beyond thermodynamic equilibrium limits.</li><li><strong>Deactivation Clustering:</strong> Subsequent high-temperature baking causes excess dopants to precipitate into inactive clusters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{active}}^{\text{SPER}} > C_{\text{solid}}^{\text{equilibrium}}(T) \quad (\text{Metastable Supersaturation})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">SPER Regrowth Velocity & Crystal Orientation Solver</div>
            <div class="lab-subtitle">Calculate SPER recrystallization time and interface velocity as a function of anneal temperature and crystal orientation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Anneal Temperature (°C)</span><span class="ctrl-val" id="trt_sper_temp_l3_val">600</span></div>
                    <input type="range" class="ctrl-slider" id="trt_sper_temp_l3" min="525" max="700" step="15" value="600" oninput="document.getElementById('trt_sper_temp_l3_val').innerText = this.value + ''; updateLab_treatment_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Amorphous Layer Thickness (nm)</span><span class="ctrl-val" id="trt_am_thick_l3_val">35</span></div>
                    <input type="range" class="ctrl-slider" id="trt_am_thick_l3" min="15" max="60" step="5" value="35" oninput="document.getElementById('trt_am_thick_l3_val').innerText = this.value + ''; updateLab_treatment_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Crystallographic Plane</span><span class="ctrl-val" id="trt_orient_l3_val">(100) Silicon Plane (Fastest)</span></div>
                    <input type="range" class="ctrl-slider" id="trt_orient_l3" min="0" max="100" step="1" value="(100) Silicon Plane (Fastest)" oninput="document.getElementById('trt_orient_l3_val').innerText = this.value + ''; updateLab_treatment_3();">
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
                <div class="ro-label">SPER Regrowth Velocity</div>
                <div class="ro-val" id="trt_v_sper_l3">0.82 nm / second</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Time to Full Recrystallization</div>
                <div class="ro-val" id="trt_t_regrow_l3">42.7 seconds</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l3_q1">
            <div class="quiz-q-text">What is Solid-Phase Epitaxial Regrowth (SPER) in semiconductor manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q1', 0)">A) Low-temperature (550°C–650°C) solid-state recrystallization of an amorphous silicon layer templated by the underlying single-crystal substrate</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q1', 1)">B) Melting the silicon into liquid with a blowtorch</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q1', 2)">C) Spraying new silicon powder on the wafer</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q1', 3)">D) Polishing the wafer with diamond slurries</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l3_q2">
            <div class="quiz-q-text">Along which crystallographic silicon plane does SPER proceed with the fastest regrowth velocity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q2', 0)">A) The (100) plane (roughly 25x faster than (111))</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q2', 1)">B) The (111) plane</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q2', 2)">C) The (311) plane</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q2', 3)">D) All planes grow at identical velocity</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l3_q3">
            <div class="quiz-q-text">How does SPER achieve 'metastable' dopant activation beyond equilibrium solid solubility limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q3', 0)">A) The rapid crystallization front incorporates and traps dopant atoms substitutionally before they have time to diffuse and precipitate into clusters</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q3', 1)">B) It uses chemical lasers that force atoms together</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q3', 2)">C) Dopants expand in size when heated</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l3_q3', 3)">D) Silicon turns into an insulator</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Solid-Phase Epitaxial Regrowth (SPER) Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfstrt3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SPIKE ANNEALING & FLASH LAMP ANNEALING (FLA) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Spike Annealing & Flash Lamp Annealing (FLA)</div>
            <div class="level-subtitle">Compress thermal budgets: halogen spike anneals and millisecond flash lamp processing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Spike Annealing (Dwell Time Reduction)</h3>
                <p>In traditional RTA, the wafer was held ('soaked') at peak temperature for 5 to 10 seconds. In sub-45nm nodes, that 10-second soak allowed boron to diffuse over 15 nanometers, ruining short-channel control.</p>
                <p>Spike Annealing eliminated the soak time entirely. The temperature ramps up at $250^\circ\text{C/sec}$, reaches a sharp peak ($1,050^\circ\text{C}$), and instantly ramps down at $100^\circ\text{C/sec}$ without pausing! The dwell time at peak ($&gt; 1,000^\circ\text{C}$) is compressed below 1.0 second.</p>
                <ul>
                    <li><strong>Zero Soak Dwell:</strong> Inverting temperature immediately upon reaching peak.</li><li><strong>Thermal Budget Reduction:</strong> $\int D(T) dt$ slashed by $80\%$, limiting junction spread.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thermal Budget } = \int_0^{t_{\text{process}}} D_0 \exp\left(-\frac{E_a}{k_B T(t)}\right)\,dt \quad (\text{Minimizing Peak Dwell})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Millisecond Flash Lamp Annealing (FLA)</h3>
                <p>Even a 1-second spike anneal diffuses dopants by several nanometers. Flash Lamp Annealing (FLA) broke into the millisecond regime using high-energy Xenon flash lamps.</p>
                <p>First, an assist heater pre-heats the wafer to an intermediate baseline ($600^\circ\text{C}-800^\circ\text{C}$). Then, capacitors discharge through xenon flash tubes, firing an intense optical flash lasting 1 to 5 milliseconds! Only the top 2 micrometers of the wafer heat to $1,200^\circ\text{C}-1,300^\circ\text{C}$, while the bulk substrate remains cool.</p>
                <ul>
                    <li><strong>Millisecond Pulse:</strong> $1.0\text{ to } 5.0\,\text{ms}$ flash duration delivering $&gt; 25\,\text{J/cm}^2$.</li><li><strong>Surface Selective Heating:</strong> Thermal diffusion depth $L_{\text{th}} = 2\sqrt{\alpha t} \approx 20\,\mu\text{m}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{surface}} - T_{\text{bulk}} = \frac{2 F_{\text{flash}}}{\sqrt{\pi k \rho c \cdot \tau_{\text{pulse}}}} \quad (\tau_{\text{pulse}} \approx 1.5\,\text{ms})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Quenching Transient Enhanced Diffusion (TED)</h3>
                <p>Because Flash Lamp Annealing heats for only 2 milliseconds, silicon interstitials do not have time to diffuse and form $\{311\}$ defect clusters. Transient Enhanced Diffusion (TED) is fundamentally quenched before it can start!</p>
                <p>Concurrently, the extreme temperature ($1,250^\circ\text{C}$) achieves electrical dopant activation exceeding 95%, with sheet resistance below $100\,\Omega/\square$ and less than 1.0 nm of dopant diffusion. This enabled the scaling of sub-22nm planar and FinFET source/drain extensions.</p>
                <ul>
                    <li><strong>Zero Diffusion Limit:</strong> $\Delta x_{\text{diffusion}} &lt; 0.8\,\text{nm}$ during flash pulse.</li><li><strong>Near-100% Activation:</strong> Activating dopants up to $3 \times 10^{20}\,\text{cm}^{-3}$ without diffusion spread.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta x_{\text{diff}} = 2\sqrt{D_{\text{boron}}(1250^\circ\text{C}) \cdot \tau_{\text{flash}}} \approx 2\sqrt{(10^{-11}\,\text{cm}^2/\text{s}) \cdot (2 \times 10^{-3}\,\text{s})} \approx 0.9\,\text{nm}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Spike RTA vs Millisecond Flash Anneal Solver</div>
            <div class="lab-subtitle">Compare junction diffusion spread (nm) and dopant activation percentage between 1-second Spike RTA and 2-millisecond Flash Annealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Anneal Technology</span><span class="ctrl-val" id="trt_tech_l4_val">Millisecond Flash Anneal (FLA - 2ms)</span></div>
                    <input type="range" class="ctrl-slider" id="trt_tech_l4" min="0" max="100" step="1" value="Millisecond Flash Anneal (FLA - 2ms)" oninput="document.getElementById('trt_tech_l4_val').innerText = this.value + ''; updateLab_treatment_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Peak Temperature (°C)</span><span class="ctrl-val" id="trt_peak_t_l4_val">1225</span></div>
                    <input type="range" class="ctrl-slider" id="trt_peak_t_l4" min="1000" max="1300" step="25" value="1225" oninput="document.getElementById('trt_peak_t_l4_val').innerText = this.value + ''; updateLab_treatment_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Assist Pre-Heat Temp (°C)</span><span class="ctrl-val" id="trt_preheat_l4_val">650</span></div>
                    <input type="range" class="ctrl-slider" id="trt_preheat_l4" min="500" max="800" step="25" value="650" oninput="document.getElementById('trt_preheat_l4_val').innerText = this.value + ''; updateLab_treatment_4();">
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
                <div class="ro-label">Dopant Diffusion Spread</div>
                <div class="ro-val" id="trt_diff_spread_l4">0.74 nm (Ultra-Shallow)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Dopant Concentration</div>
                <div class="ro-val" id="trt_act_level_l4">3.4 x 10^20 cm^-3 (High Activation)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l4_q1">
            <div class="quiz-q-text">Why does Millisecond Flash Lamp Annealing (FLA) eliminate dopant diffusion while achieving near-100% electrical activation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q1', 0)">A) Extreme temperatures (~1250°C) activate dopants instantly, while the ultra-short pulse (1-3 ms) terminates before atoms can physically diffuse</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q1', 1)">B) Flash lamps turn dopant atoms into ice</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q1', 2)">C) Flash lamps freeze cleanroom air pressure</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q1', 3)">D) Flash lamps eliminate all electrical resistance permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l4_q2">
            <div class="quiz-q-text">What is the difference between Spike Annealing and traditional soak annealing in RTP?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q2', 0)">A) Spike annealing has zero dwell time at peak temperature, immediately inverting the ramp to cool down</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q2', 1)">B) Spike annealing uses mechanical nails</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q2', 2)">C) Spike annealing operates at freezing temperatures</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q2', 3)">D) Spike annealing takes 10 hours</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l4_q3">
            <div class="quiz-q-text">How does Flash Lamp Annealing prevent warping or cracking the 300mm silicon wafer despite heating to 1,250°C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q3', 0)">A) Only the top 20 micrometers of the wafer absorb the flash heat, while the bulk 750µm substrate remains structurally rigid and supported by pre-heating</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q3', 1)">B) The wafer is reinforced with steel rods</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q3', 2)">C) The wafer is wrapped in duct tape</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l4_q3', 3)">D) The wafer floats in liquid mercury</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Spike Annealing & Flash Lamp Annealing (FLA) Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfstrt4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SUB-MILLISECOND LASER SPIKE ANNEALING (LSA) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Sub-Millisecond Laser Spike Annealing (LSA)</div>
            <div class="level-subtitle">Master non-melt continuous-wave laser scanning, dwell times, and thermal slip stress.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Laser Spike Annealing (LSA) Scanning Optics</h3>
                <p>To shrink dwell times from milliseconds down to microseconds, the industry turned to Laser Spike Annealing (LSA). High-power continuous-wave (CW) laser diode arrays (typically 808 nm or $CO_2$ lasers) are focused into an ultra-thin line beam ($100\,\mu\text{m} \times 20\,\text{mm}$) across the wafer.</p>
                <p>The wafer sweeps beneath the laser line beam at speeds exceeding 500 mm/sec. As the line beam traverses each microscopic transistor, the local temperature spikes to $1,300^\circ\text{C}$ for a dwell time of just 200 to 800 microseconds, delivering the sharpest thermal budget in industrial physics.</p>
                <ul>
                    <li><strong>Laser Line Beam:</strong> Focused $100\,\mu\text{m}$ wide optical knife scanning across the wafer.</li><li><strong>Microsecond Dwell Time:</strong> $\tau_{\text{dwell}} = w_{\text{beam}} / v_{\text{scan}} \approx 200-800\,\mu\text{s}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{\text{dwell}} = \frac{w_{\text{beam}}}{v_{\text{scan}}} \quad \implies \quad \tau = \frac{100\,\mu\text{m}}{500\,\text{mm/s}} = 200\,\mu\text{s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Non-Melt vs Melt Regime & Pattern Effects</h3>
                <p>In advanced logic, LSA must operate strictly in the 'non-melt regime'. If peak temperature exceeds the silicon melting point ($T_{\text{melt}} = 1,414^\circ\text{C}$), liquid silicon undergoes explosive dopant redistribution and rounds sharp gate corners.</p>
                <p>A critical challenge is 'optical pattern effects': different circuit areas (dense metal gates vs wide oxide isolation) have different optical reflectivity and absorption coefficients. LSA systems utilize polarizing beam combiners and dynamic pyrometry feedback to ensure all circuit patterns reach identical peak temperatures within $\pm 5^\circ\text{C}$.</p>
                <ul>
                    <li><strong>Non-Melt Operating Boundary:</strong> Maintaining peak temperature safely between $1,250^\circ\text{C}$ and $1,350^\circ\text{C}$.</li><li><strong>Optical Pattern Effects:</strong> Mitigating reflectivity variations between dense and isolated layout regions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Process Window: } T_{\text{activation}} \approx 1250^\circ\text{C} \le T_{\text{peak}} < 1414^\circ\text{C} \quad (T_{\text{melt, Si}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Thermo-Mechanical Stress & Slip Line Dislocations</h3>
                <p>Heating a microscopic line to 1,300°C while adjacent silicon is at 600°C generates immense local thermal expansion gradients. The resulting shear stress ($\tau_{\text{shear}}$) can exceed the critical resolved shear stress (CRSS) of silicon.</p>
                <p>If the thermal gradient is too steep, the lattice relieves stress by creating 'slip line dislocations'—glide steps along $\{111\}$ planes that act as massive electrical leakage pathways. LSA beam optics shape the beam edges with Gaussian tails to keep thermal stress below the plastic yield threshold.</p>
                <ul>
                    <li><strong>Critical Resolved Shear Stress (CRSS):</strong> The mechanical threshold above which silicon forms slip dislocations.</li><li><strong>Gaussian Beam Shaping:</strong> Softening spatial temperature gradients ($
abla T$) to eliminate slip lines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{\text{shear}} \approx \frac{E_{\text{Si}} \cdot \alpha_{\text{Si}} \cdot \Delta T}{2(1 - \nu_{\text{Si}})} \le \tau_{\text{CRSS}}(T) \approx 10-20\,\text{MPa at } 1200^\circ\text{C}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Laser Spike Anneal Dwell Time & Slip Stress Solver</div>
            <div class="lab-subtitle">Calculate microsecond dwell time, peak surface temperature, and thermo-mechanical slip dislocation risk as a function of laser scan speed.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Scan Velocity (mm/s)</span><span class="ctrl-val" id="trt_scan_v_l5_val">500</span></div>
                    <input type="range" class="ctrl-slider" id="trt_scan_v_l5" min="200" max="1000" step="50" value="500" oninput="document.getElementById('trt_scan_v_l5_val').innerText = this.value + ''; updateLab_treatment_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Line Power (kW)</span><span class="ctrl-val" id="trt_laser_pwr_l5_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="trt_laser_pwr_l5" min="1.5" max="4.5" step="0.25" value="3.0" oninput="document.getElementById('trt_laser_pwr_l5_val').innerText = this.value + ''; updateLab_treatment_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Beam Width FWHM (µm)</span><span class="ctrl-val" id="trt_beam_w_l5_val">100</span></div>
                    <input type="range" class="ctrl-slider" id="trt_beam_w_l5" min="80" max="160" step="10" value="100" oninput="document.getElementById('trt_beam_w_l5_val').innerText = this.value + ''; updateLab_treatment_5();">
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
                <div class="ro-label">Microsecond Dwell Time</div>
                <div class="ro-val" id="trt_dwell_l5">200 µs</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Slip Dislocation Status</div>
                <div class="ro-val" id="trt_slip_risk_l5">ZERO SLIP (Stress < CRSS Threshold)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l5_q1">
            <div class="quiz-q-text">What is the typical thermal dwell time during Laser Spike Annealing (LSA) in semiconductor manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q1', 0)">A) 200 to 800 microseconds (sub-millisecond)</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q1', 1)">B) 10 to 20 minutes</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q1', 2)">C) 1 hour</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q1', 3)">D) 1 nanosecond</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l5_q2">
            <div class="quiz-q-text">Why must Laser Spike Annealing be strictly maintained below 1,414°C in advanced CMOS logic?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q2', 0)">A) 1,414°C is the melting point of silicon; melting causes catastrophic liquid dopant washing and destroys transistor geometries</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q2', 1)">B) The cleanroom laser explodes at 1,414°C</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q2', 2)">C) The wafer becomes transparent to electricity</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q2', 3)">D) Silicon turns into pure diamond above 1,414°C</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l5_q3">
            <div class="quiz-q-text">What mechanical defect is created if the lateral thermal gradient (∇T) during laser scanning generates shear stress exceeding the Critical Resolved Shear Stress?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q3', 0)">A) Slip line dislocations along {111} crystal planes that cause severe junction leakage</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q3', 1)">B) Interfacial delamination between silicon substrate and dielectric capping layer</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q3', 2)">C) Brittle fracture propagating along low-index cleavage planes</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l5_q3', 3)">D) Micro-void cavitation nucleating at grain boundaries</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Sub-Millisecond Laser Spike Annealing (LSA) Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfstrt5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SILICIDATION (NIPTSI) & CONTACT METALLURGY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Silicidation (NiPtSi) & Contact Metallurgy</div>
            <div class="level-subtitle">Engineer self-aligned silicides: nickel-platinum solid-state reactions and contact resistivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Self-Aligned Silicide (Salicide) Process</h3>
                <p>Direct metal-to-semiconductor contacts suffer from high electrical contact resistance due to Schottky energy barriers. To minimize resistance, fabs form an intermediate metallic silicide layer on source, drain, and gate regions.</p>
                <p>In the Salicide process, a thin metal blanket (e.g. 5-10nm Nickel-Platinum, $Ni_{0.9}Pt_{0.1}$) is deposited across the wafer. During a two-step RTA treatment ($300^\circ\text{C}$ then $500^\circ\text{C}$), metal reacts with exposed silicon to form low-resistivity nickel silicide ($NiSi$). Unreacted metal over dielectric spacers does not react and is chemically stripped away without requiring an extra lithography mask!</p>
                <ul>
                    <li><strong>Self-Aligned Silicide (Salicide):</strong> Selective metal-silicon reaction consuming zero mask overhead.</li><li><strong>Selective Wet Strip:</strong> Hot SPM piranha ($H_2SO_4 + H_2O_2$) dissolving unreacted metal without etching $NiSi$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Silicide Phase Transition: } Ni + Si \xrightarrow{300^\circ\text{C}} Ni_2Si \xrightarrow{450^\circ\text{C}} NiSi\text{ (Target Phase, } \rho \approx 14\,\mu\Omega\cdot\text{cm})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Platinum Doping & Encroachment Suppression</h3>
                <p>Pure nickel silicide ($NiSi$) suffers from a fatal flaw: at temperatures above 600°C, it converts into a high-resistance disilicide phase ($NiSi_2$) and undergoes agglomeration (breaking into isolated droplets). Furthermore, nickel diffuses fast, piping underneath gates to short source to drain.</p>
                <p>Adding 5% to 10% Platinum ($Ni_{1-x}Pt_x$) resolves this. Platinum segregates to $NiSi$ grain boundaries and interfaces, increasing the agglomeration temperature by over $150^\circ\text{C}$ and suppressing lateral encroachment piping.</p>
                <ul>
                    <li><strong>Platinum Stabilization:</strong> Segregating to grain boundaries to block $NiSi_2$ phase formation.</li><li><strong>Piping Encroachment Elimination:</strong> Preventing sub-surface nickel spikes from shorting source to drain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Agglomeration Threshold: } T_{\text{agglom}}(Ni_{0.9}Pt_{0.1}Si) \ge 750^\circ\text{C} \quad (\text{vs. } 600^\circ\text{C for Pure } NiSi)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Contact Resistivity ($
ho_c$) & Dipole Engineering</h3>
                <p>At sub-3nm nodes, transistor drive current is no longer limited by the channel—it is bottlenecked by Contact Resistivity ($
ho_c$) at source/drain silicide interfaces. The target roadmap demands $
ho_c &lt; 1.0 \times 10^{-9}\,\Omega\cdot\text{cm}^2$.</p>
                <p>Achieving this ultra-low resistivity requires quantum mechanical field emission (tunneling). Fabs perform dopant segregation annealing: implanting arsenic, phosphorus, or sulfur at the silicide interface. During anneal, dopants 'snowplow' and segregate into an atomic monolayer dipole that thins the Schottky barrier, boosting quantum tunneling transmission.</p>
                <ul>
                    <li><strong>Contact Resistivity ($
ho_c$):</strong> Must scale below $1.0 \times 10^{-9}\,\Omega\cdot\text{cm}^2$ to prevent RC delays.</li><li><strong>Dopant Segregation (Snowplow):</strong> Interface dipole pinning Fermi level near conduction/valence bands.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_c \propto \exp\left( \frac{4\pi\sqrt{m^* \epsilon_s}}{h} \frac{\Phi_B}{\sqrt{N_{\text{interface}}}} \right) \le 10^{-9}\,\Omega\cdot\text{cm}^2$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">NiPtSi Salicide Formation & Contact Resistivity Solver</div>
            <div class="lab-subtitle">Calculate nickel silicide phase thickness, silicon consumption, and contact resistivity (rho_c) as a function of platinum concentration and anneal temperature.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Platinum Concentration Pt (%)</span><span class="ctrl-val" id="trt_pt_conc_l6_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="trt_pt_conc_l6" min="0" max="15" step="1" value="10" oninput="document.getElementById('trt_pt_conc_l6_val').innerText = this.value + ''; updateLab_treatment_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Deposited Ni Film Thickness (nm)</span><span class="ctrl-val" id="trt_ni_thick_l6_val">7</span></div>
                    <input type="range" class="ctrl-slider" id="trt_ni_thick_l6" min="4" max="12" step="1" value="7" oninput="document.getElementById('trt_ni_thick_l6_val').innerText = this.value + ''; updateLab_treatment_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>RTA-2 Formation Temp (°C)</span><span class="ctrl-val" id="trt_sal_temp_l6_val">525</span></div>
                    <input type="range" class="ctrl-slider" id="trt_sal_temp_l6" min="400" max="650" step="25" value="525" oninput="document.getElementById('trt_sal_temp_l6_val').innerText = this.value + ''; updateLab_treatment_6();">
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
                <div class="ro-label">Formed NiSi Thickness</div>
                <div class="ro-val" id="trt_nisi_t_l6">15.4 nm (Si Consumed: 12.9 nm)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Contact Resistivity (rho_c)</div>
                <div class="ro-val" id="trt_rhoc_l6">8.5 x 10^-10 Ω·cm² (Sub-1nm Roadmap Pass)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l6_q1">
            <div class="quiz-q-text">What is the primary operational advantage of the Self-Aligned Silicide (Salicide) process?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q1', 0)">A) It selectively forms low-resistance metallic contacts on exposed silicon source, drain, and gate areas without requiring an extra photolithography mask</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q1', 1)">B) It eliminates the need for silicon wafers</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q1', 2)">C) It makes computer chips run without batteries</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q1', 3)">D) It replaces all copper wiring in the chip</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l6_q2">
            <div class="quiz-q-text">Why is 5% to 10% Platinum added to nickel (NiPt) in advanced logic silicide contacts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q2', 0)">A) Platinum increases the agglomeration temperature and prevents the conversion of low-resistance NiSi into high-resistance NiSi2</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q2', 1)">B) Platinum makes the chip shine like jewelry</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q2', 2)">C) Platinum makes the silicon magnetic</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q2', 3)">D) Platinum makes the wafer transparent</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l6_q3">
            <div class="quiz-q-text">What physical transport mechanism must be achieved to reach the roadmap contact resistivity target of rho_c &lt; 10^-9 Ω·cm²?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q3', 0)">A) Quantum mechanical field emission (electron tunneling) through an ultra-thin Schottky barrier created by high interface dopant segregation</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q3', 1)">B) Thermionic emission over a wide parabolic Schottky potential barrier</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q3', 2)">C) Frenkel-Poole trap-assisted conduction through bulk interfacial oxides</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l6_q3', 3)">D) Space-charge-limited current conduction through depleted silicide boundaries</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Silicidation (NiPtSi) & Contact Metallurgy Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfstrt6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: LOW-THERMAL-BUDGET 3D CFET & MICROWAVE ANNEALING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">Low-Thermal-Budget 3D CFET & Microwave Annealing</div>
            <div class="level-subtitle">Pioneer sub-400°C activation: Microwave Annealing (MWA) and backside pulsed laser processing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Strict 400°C Thermal Ceiling in 3D Stacking</h3>
                <p>In 3D Complementary FET (CFET) and monolithic 3D logic, top transistor layers are fabricated directly over finished bottom transistors and copper interconnects. Standard copper wiring and low-k dielectrics permanently degrade at temperatures above 400°C.</p>
                <p>Thermal treatment of top transistors—activating dopants, recrystallizing silicon channels, and annealing contacts—must be achieved while keeping the underlying wafer strictly below $400^\circ\text{C}$! This absolute thermal ceiling rendered traditional RTA and spike anneals obsolete for 3D integration.</p>
                <ul>
                    <li><strong>3D Thermal Ceiling ($T \le 400^\circ\text{C}$):</strong> Preventing copper interconnect voiding and low-k dielectric collapse.</li><li><strong>Monolithic Challenge:</strong> Activating top active devices without disturbing bottom logic circuits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{bottom logic}} \le 400^\circ\text{C} \quad (\text{Threshold for Cu Barrier Breakdown \& Low-k Damage})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Microwave Annealing (MWA) for Low-Temperature Activation</h3>
                <p>Microwave Annealing (MWA, typically 2.45 GHz or 5.8 GHz) introduces a revolutionary non-thermal activation mechanism. Unlike infrared heating (which relies on random thermal lattice vibrations), microwave electromagnetic fields couple selectively to free carriers and lattice dipoles.</p>
                <p>High-frequency microwave fields induce resonant polarization of interstitial defects, accelerating vacancy-interstitial recombination and dopant substitution at bulk temperatures as low as $350^\circ\text{C}-400^\circ\text{C}$! MWA delivers 90% electrical activation without triggering any macroscopic dopant diffusion.</p>
                <ul>
                    <li><strong>Electromagnetic Selective Coupling:</strong> Direct microwave field interaction with point defects.</li><li><strong>Sub-400°C Activation:</strong> Activating boron and arsenic while maintaining pristine copper wiring below.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{abs}} = 2\pi f \cdot \epsilon_0 \epsilon'' |\mathbf{E}|^2 + \sigma |\mathbf{E}|^2 \quad (\text{Selective Dielectric / Conduction Loss})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Backside Power Delivery (BSPDN) Nanosecond Laser Anneal</h3>
                <p>In Backside Power Delivery Networks (BSPDN), the wafer is flipped, ground down to a thickness of only 200 nanometers, and bonded to a carrier wafer. High-density power rails and contact through-silicon vias (TSVs) must be silicided on the wafer back-side.</p>
                <p>Fabs employ nanosecond pulsed ultraviolet excimer lasers (e.g. 308 nm XeCl laser, $30\,\text{ns}$ pulse duration). The high absorption coefficient of silicon at 308 nm ($&gt; 10^6\,\text{cm}^{-1}$) confines $100\%$ of the laser energy to the top 50 nanometers of the back-side. Contacts reach $1,000^\circ\text{C}$ and form silicide within 100 nanoseconds, while front-side circuits 200nm away experience zero temperature rise!</p>
                <ul>
                    <li><strong>Nanosecond UV Laser Pulse:</strong> $308\,\text{nm}$ laser pulses lasting $30\,\text{ns}$ with zero deep thermal penetration.</li><li><strong>BSPDN Contact Silicidation:</strong> Forming ultra-low-resistance backside contacts without degrading frontside copper.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{thermal}} = \sqrt{2\alpha_{\text{diff}} \cdot \tau_{\text{pulse}}} \approx \sqrt{2(0.8\,\text{cm}^2/\text{s}) \cdot (30 \times 10^{-9}\,\text{s})} \approx 69\,\text{nm}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">3D CFET & Backside Laser Thermal Penetration Solver</div>
            <div class="lab-subtitle">Calculate frontside vs backside temperature profiles during nanosecond UV laser anneal to ensure frontside copper stays below 400°C.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thinned Silicon Thickness (nm)</span><span class="ctrl-val" id="trt_sub_thick_l7_val">200</span></div>
                    <input type="range" class="ctrl-slider" id="trt_sub_thick_l7" min="100" max="500" step="25" value="200" oninput="document.getElementById('trt_sub_thick_l7_val').innerText = this.value + ''; updateLab_treatment_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>308nm Laser Fluence (mJ/cm²)</span><span class="ctrl-val" id="trt_laser_flu_l7_val">380</span></div>
                    <input type="range" class="ctrl-slider" id="trt_laser_flu_l7" min="200" max="600" step="25" value="380" oninput="document.getElementById('trt_laser_flu_l7_val').innerText = this.value + ''; updateLab_treatment_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Pulse Duration (ns)</span><span class="ctrl-val" id="trt_pulse_dur_l7_val">30</span></div>
                    <input type="range" class="ctrl-slider" id="trt_pulse_dur_l7" min="15" max="60" step="5" value="30" oninput="document.getElementById('trt_pulse_dur_l7_val').innerText = this.value + ''; updateLab_treatment_7();">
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
                <div class="ro-label">Backside Contact Temp</div>
                <div class="ro-val" id="trt_back_t_l7">1,045°C (Silicide Formed)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Frontside Circuit Temp</div>
                <div class="ro-val" id="trt_front_t_l7">238°C (SAFE: Well Below 400°C Spec)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l7_q1">
            <div class="quiz-q-text">Why is there a strict 400°C maximum thermal ceiling for all treatment processes in 3D CFET and Backside Power Delivery (BSPDN) flows?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q1', 0)">A) Underlying copper interconnect wires and ultra-low-k inter-metal dielectrics permanently degrade, void, and delaminate above 400°C</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q1', 1)">B) The carrier wafer catches fire above 400°C</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q1', 2)">C) Electricity flows backward above 400°C</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q1', 3)">D) Cleanroom air turns into pure nitrogen</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l7_q2">
            <div class="quiz-q-text">How does Microwave Annealing (MWA at 5.8 GHz) achieve high dopant activation at bulk temperatures as low as 380°C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q2', 0)">A) Microwave electromagnetic fields couple selectively to free carriers and polar lattice point defects, lowering the activation barrier non-thermally</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q2', 1)">B) Microwaves freeze the wafer into ice</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q2', 2)">C) Microwaves turn silicon into aluminum</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q2', 3)">D) Microwaves require zero electrical power</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-treatment_l7_q3">
            <div class="quiz-q-text">How does nanosecond UV pulsed laser annealing (e.g. 308nm / 30ns) enable backside contact silicidation without damaging frontside circuits 200nm away?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q3', 0)">A) The ultra-short 30ns pulse and high UV optical absorption confine heat entirely to the top 50nm of the backside, terminating before heat can diffuse to the frontside</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q3', 1)">B) A diamond sheet blocks the laser light</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q3', 2)">C) The frontside is cooled with liquid helium during the pulse</button>                <button class="quiz-option" onclick="checkQuiz('treatment_l7_q3', 3)">D) The laser beam travels through silicon without touching it</button>
            </div>
            <div class="quiz-explanation" id="exp-treatment_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Low-Thermal-Budget 3D CFET & Microwave Annealing Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfstrt7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Thermal Activation & Contact Metallurgy</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-TRT-L1-00000000-VERIFIED</div>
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
    "treatment_l1_q1": {
        "correct": 0,
        "exp": "Implantation creates severe lattice displacement damage, and as-implanted dopants reside in inactive interstitial locations; thermal annealing recrystallizes the lattice and activates dopants substitutionally."
    },
    "treatment_l1_q2": {
        "correct": 0,
        "exp": "Traditional furnace bakes allow dopants to diffuse excessively via thermal Brownian motion; RTA ramps up and down in seconds, achieving full electrical activation while freezing dopants in place."
    },
    "treatment_l1_q3": {
        "correct": 0,
        "exp": "A collinear four-point probe injects current through the outer needles and measures voltage across the inner needles ($R_s = 4.532 \\cdot V/I$), directly quantifying electrical activation."
    },
    "treatment_l2_q1": {
        "correct": 0,
        "exp": "Non-contact optical pyrometers sample emitted spectral radiance ($I_\\lambda$) through chamber windows at millisecond rates, avoiding particle contamination and mechanical contact."
    },
    "treatment_l2_q2": {
        "correct": 0,
        "exp": "Emissivity ($\\epsilon$) varies with wafer thickness, roughness, and back-side optical coatings; failure to calibrate emissivity causes false temperature readings of up to $50^\\circ\text{C}$."
    },
    "treatment_l2_q3": {
        "correct": 0,
        "exp": "Dangling silicon bonds at the $Si/SiO_2$ interface act as charge traps ($D_{it}$); forming gas ($H_2/N_2$ at $400^\\circ\text{C}$) passivates these defects into stable $Si-H$ bonds, maximizing carrier mobility."
    },
    "treatment_l3_q1": {
        "correct": 0,
        "exp": "SPER is a non-melt thermal process where amorphous silicon reorders into crystalline silicon at $550-650^\\circ\text{C}$, driven by the free energy difference between the amorphous and crystalline states."
    },
    "treatment_l3_q2": {
        "correct": 0,
        "exp": "On the $(100)$ plane, an arriving atom can form two bonds to the template simultaneously, lowering the nucleation barrier ($v_{(100)} \u0007pprox 2.5 \\cdot v_{(110)} \u0007pprox 25 \\cdot v_{(111)}$)."
    },
    "treatment_l3_q3": {
        "correct": 0,
        "exp": "The advancing crystalline interface sweeps past dopants at $600^\\circ\text{C}$, kinetically trapping them into lattice sites at concentrations exceeding equilibrium thermodynamic limits by up to $5\times$."
    },
    "treatment_l4_q1": {
        "correct": 0,
        "exp": "Dopant activation occurs at sub-millisecond timescales, while diffusion requires sustained thermal exposure; heating for only 2 ms achieves $>95\\%$ activation while restricting diffusion to $< 1\\,\\text{nm}$."
    },
    "treatment_l4_q2": {
        "correct": 0,
        "exp": "Soak anneals hold the wafer at peak temperature for 5-10 seconds; spike anneals reverse direction immediately upon reaching peak temperature, slashing thermal budget."
    },
    "treatment_l4_q3": {
        "correct": 0,
        "exp": "Because the thermal pulse is only $\\sim 2\\,\\text{ms}$, heat penetrates only $\\sim 20\\,\\mu\text{m}$ deep ($L_{th} = 2\\sqrt{\u0007lpha t}$); the bulk substrate remains at $\\sim 650^\\circ\text{C}$, providing mechanical rigidity."
    },
    "treatment_l5_q1": {
        "correct": 0,
        "exp": "By scanning a $100\\,\\mu\text{m}$ line beam at speeds of $250-500\\,\\text{mm/s}$, LSA achieves dwell times between $200\\,\\mu\text{s}$ and $800\\,\\mu\text{s}$."
    },
    "treatment_l5_q2": {
        "correct": 0,
        "exp": "Silicon melts at $1,414^\\circ\text{C}$; operating in the melt regime causes liquid silicon flow that rounds nanosheet channel edges and diffuses dopants uncontrollably."
    },
    "treatment_l5_q3": {
        "correct": 0,
        "exp": "Excessive localized thermal expansion generates shear stress exceeding the critical resolved shear stress (CRSS), causing atomic slip along $\\{111\\}$ glide planes, creating dislocation leakage shorts."
    },
    "treatment_l6_q1": {
        "correct": 0,
        "exp": "Metal reacts only where it contacts exposed silicon; unreacted metal on top of dielectric oxide/nitride spacers is selectively stripped in acid, forming self-aligned contacts with zero lithography mask cost."
    },
    "treatment_l6_q2": {
        "correct": 0,
        "exp": "Platinum segregates to grain boundaries, raising the thermal stability ceiling of low-resistivity monosilicide ($NiSi$) from $600^\\circ\text{C}$ to $> 750^\\circ\text{C}$ and suppressing lateral encroachment short circuits."
    },
    "treatment_l6_q3": {
        "correct": 0,
        "exp": "At $\rho_c < 10^{-9}\\,\\Omega\\cdot\text{cm}^2$, thermionic emission is too slow; quantum field emission (direct tunneling) is required, enabled by interface dopant snowplow pinning the barrier thickness to sub-nanometer dimensions."
    },
    "treatment_l7_q1": {
        "correct": 0,
        "exp": "Advanced back-end copper interconnects and fragile porous low-k dielectrics cannot tolerate temperatures $>400^\\circ\text{C}$ without copper diffusion barrier breakdown and voiding."
    },
    "treatment_l7_q2": {
        "correct": 0,
        "exp": "MWA provides selective dielectric/ohmic coupling directly to localized lattice defects and dopant complexes, driving recrystallization and activation without heating the bulk substrate."
    },
    "treatment_l7_q3": {
        "correct": 0,
        "exp": "At $308\\,\\text{nm}$, silicon has an absorption depth of $< 10\\,\\text{nm}$; thermal diffusion length for a $30\\,\\text{ns}$ pulse is only $\\sim 70\\,\\text{nm}$, leaving circuits 200nm away at room temperature."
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
        "title": "Healing Atomic Scars Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "Rapid Thermal Processing (RTP) & Pyrometry Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Solid-Phase Epitaxial Regrowth (SPER) Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Spike Annealing & Flash Lamp Annealing (FLA) Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Sub-Millisecond Laser Spike Annealing (LSA) Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Silicidation (NiPtSi) & Contact Metallurgy Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Low-Thermal-Budget 3D CFET & Microwave Annealing Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfstrt' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-TRT-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_treatment_1() {

                        const T = parseFloat(document.getElementById('trt_temp_l1').value);
                        const t = parseFloat(document.getElementById('trt_time_l1').value);
                        
                        // Activation fraction scales with T
                        let act = Math.min(99.9, Math.max(5.0, (T - 650) * 0.22 * Math.pow(t, 0.15))).toFixed(1);
                        const rs = Math.round(100000 / (parseFloat(act) * 7.2));
                        
                        let st = act + '% Activated';
                        if (act < 50) st = act + '% (UNDER-ANNEALED: High Defectivity)';
                        document.getElementById('trt_act_pct_l1').textContent = st;
                        document.getElementById('trt_rs_out_l1').textContent = rs + ' Ω/sq (Conductive)';
                    
}
function updateLab_treatment_2() {

                        const film = document.getElementById('trt_film_type_l2').value;
                        const rad = parseFloat(document.getElementById('trt_rad_pwr_l2').value);
                        
                        let eps = 0.82;
                        if (film.includes('Bare')) eps = 0.68;
                        if (film.includes('Nitride')) eps = 0.54;
                        
                        // Radiance ~ eps * T^4 -> T ~ (rad / eps)^(1/4)
                        const T_true = Math.round(Math.pow((rad * 1e10) / (eps * 5.67e-8), 0.25) - 273.15);
                        const T_uncal = Math.round(Math.pow((rad * 1e10) / (0.70 * 5.67e-8), 0.25) - 273.15);
                        const err = T_uncal - T_true;
                        
                        document.getElementById('trt_true_temp_l2').textContent = T_true + '°C';
                        document.getElementById('trt_uncal_err_l2').textContent = (err > 0 ? '+' : '') + err + '°C (Emissivity Offset)';
                    
}
function updateLab_treatment_3() {

                        const T_c = parseFloat(document.getElementById('trt_sper_temp_l3').value);
                        const thick = parseFloat(document.getElementById('trt_am_thick_l3').value);
                        const pl = document.getElementById('trt_orient_l3').value;
                        
                        const T_k = T_c + 273.15;
                        // v = 3.1e8 * exp(-2.7 eV / (8.617e-5 * T_k)) nm/s on (100)
                        let v = 3.1e8 * Math.exp(-2.7 / (8.617e-5 * T_k));
                        if (pl.includes('(110)')) v /= 2.5;
                        if (pl.includes('(111)')) v /= 25.0;
                        
                        const v_fmt = v.toFixed(3);
                        const t_regrow = (thick / v).toFixed(1);
                        
                        let st = t_regrow + ' seconds';
                        if (parseFloat(t_regrow) > 300) st = (parseFloat(t_regrow)/60).toFixed(1) + ' minutes';
                        document.getElementById('trt_v_sper_l3').textContent = v_fmt + ' nm/sec';
                        document.getElementById('trt_t_regrow_l3').textContent = st + ' (Defect-Free Crystal)';
                    
}
function updateLab_treatment_4() {

                        const tech = document.getElementById('trt_tech_l4').value;
                        const Tp = parseFloat(document.getElementById('trt_peak_t_l4').value);
                        const Tpre = parseFloat(document.getElementById('trt_preheat_l4').value);
                        
                        let spread = 0.74;
                        let act = '3.4 x 10^20 cm⁻³';
                        let st = 'Ultra-Shallow USJ Compliant';
                        if (tech.includes('Spike RTA')) {
                            spread = (2.8 + (Tp - 1000) * 0.015).toFixed(2);
                            act = '1.8 x 10^20 cm⁻³';
                            st = 'Standard 14nm FinFET Match';
                        } else if (tech.includes('Soak RTA')) {
                            spread = (8.5 + (Tp - 1000) * 0.03).toFixed(2);
                            act = '1.2 x 10^20 cm⁻³';
                            st = 'EXCESSIVE DIFFUSION: Short-Channel Failure';
                        }
                        
                        document.getElementById('trt_diff_spread_l4').textContent = spread + ' nm (' + st + ')';
                        document.getElementById('trt_act_level_l4').textContent = act;
                    
}
function updateLab_treatment_5() {

                        const v = parseFloat(document.getElementById('trt_scan_v_l5').value);
                        const p = parseFloat(document.getElementById('trt_laser_pwr_l5').value);
                        const w = parseFloat(document.getElementById('trt_beam_w_l5').value);
                        
                        // Dwell time = w / v
                        const tau_us = Math.round((w / v) * 1000);
                        // Peak temp approx = 600 (preheat) + (p / sqrt(tau_us)) * factor
                        const t_peak = Math.round(600 + (p * 450) / Math.sqrt(tau_us / 250.0));
                        
                        let st = 'ZERO SLIP (Stress < CRSS Threshold)';
                        if (t_peak > 1414) {
                            st = 'FATAL: Silicon Surface MELT (' + t_peak + '°C > 1414°C)';
                        } else if (t_peak > 1360) {
                            st = 'WARNING: High Shear Stress / Slip Line Risk';
                        }
                        document.getElementById('trt_dwell_l5').textContent = tau_us + ' µs (' + t_peak + '°C Peak)';
                        document.getElementById('trt_slip_risk_l5').textContent = st;
                    
}
function updateLab_treatment_6() {

                        const pt = parseFloat(document.getElementById('trt_pt_conc_l6').value);
                        const t_ni = parseFloat(document.getElementById('trt_ni_thick_l6').value);
                        const T = parseFloat(document.getElementById('trt_sal_temp_l6').value);
                        
                        // 1nm Ni consumes ~1.84nm Si to form ~2.20nm NiSi
                        const t_nisi = (t_ni * 2.20).toFixed(1);
                        const si_cons = (t_ni * 1.84).toFixed(1);
                        
                        // Contact resistivity ~ f(pt, T)
                        let rho_c = '8.5 x 10^-10 Ω·cm² (Sub-1nm Roadmap Pass)';
                        if (T > 600 && pt < 5) {
                            rho_c = 'FAILED: Phase Transformation to High-R NiSi2 (Agglomerated)';
                        } else if (pt >= 8) {
                            rho_c = '7.2 x 10^-10 Ω·cm² (Low-R Monosilicide Stable)';
                        }
                        document.getElementById('trt_nisi_t_l6').textContent = t_nisi + ' nm (Consumes ' + si_cons + ' nm Si)';
                        document.getElementById('trt_rhoc_l6').textContent = rho_c;
                    
}
function updateLab_treatment_7() {

                        const d = parseFloat(document.getElementById('trt_sub_thick_l7').value);
                        const F = parseFloat(document.getElementById('trt_laser_flu_l7').value);
                        const tau = parseFloat(document.getElementById('trt_pulse_dur_l7').value);
                        
                        // Backside temp scales with fluence
                        const T_back = Math.round(23 + F * 2.7);
                        // Thermal penetration depth L_th ~ sqrt(2 * alpha * tau)
                        const L_th = Math.round(Math.sqrt(2 * 0.8 * (tau * 1e-9)) * 1e7); // in nm
                        
                        // Attenuation across thinned silicon
                        const ratio = Math.exp(- (d - L_th) / (L_th * 1.5));
                        const T_front = Math.round(23 + (T_back - 23) * Math.min(1.0, ratio));
                        
                        let st = T_front + '°C (SAFE: Below 400°C Spec)';
                        if (T_front > 400) {
                            st = T_front + '°C (CRITICAL: Frontside Cu Melt / Voiding!)';
                        }
                        document.getElementById('trt_back_t_l7').textContent = T_back + '°C (Contact Anneal)';
                        document.getElementById('trt_front_t_l7').textContent = st;
                    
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
    updateLab_treatment_1();
    updateLab_treatment_2();
    updateLab_treatment_3();
    updateLab_treatment_4();
    updateLab_treatment_5();
    updateLab_treatment_6();
    updateLab_treatment_7();
    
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
