<?php
// CFS Planar Process
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Planar Process | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Planar Process: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The architectural bedrock that birthed the microchip: Jean Hoerni's silicon dioxide passivation, Robert Noyce's monolithic integration, photolithographic patterning, Deal-Grove kinetics, ion implantation, copper dual damascene, and atomic layer precision.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/planarprocess.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Planar Process | CFS Masterclasses">
    <meta property="og:description" content="The architectural bedrock that birthed the microchip: Jean Hoerni's silicon dioxide passivation, Robert Noyce's monolithic integration, photolithographic patterning, Deal-Grove kinetics, ion implantation, copper dual damascene, and atomic layer precision.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/planarprocess.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/planarprocess.php" style="color: #76b900; font-weight: 700;">Planar Process <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Hoerni Oxide Passivation, Photolithography, CMP & Monolithic 3D Fab
    </div>
    <h1>Planar Process</h1>
    <p>The architectural bedrock that birthed the microchip: Jean Hoerni's silicon dioxide passivation, Robert Noyce's monolithic integration, photolithographic patterning, Deal-Grove kinetics, ion implantation, copper dual damascene, and atomic layer precision.</p>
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

<!-- LEVEL 1: THE FLAT PRINTED CIRCUIT REVOLUTION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Flat Printed Circuit Revolution</div>
            <div class="level-subtitle">Discover how scientists learned to print microcircuits completely flat on silicon using light, glass shields, and invisible atomic stencils.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Problem with Delicate 3D Mesas</h3>
                <p>In the earliest days of semiconductors, transistors stood up like tiny mesa mountains carved out of germanium crystal. Their fragile electrical junctions were exposed to the air, dust, and moisture, causing them to rust and fail quickly.</p>
                <p>In 1959, Dr. Jean Hoerni at Fairchild Semiconductor discovered a miracle: pure silicon rusts into silicon dioxide ($SiO_2$)—the exact same material as quartz glass! This glass layer acts as a crystal shield that seals and protects delicate transistor junctions underneath.</p>
                <ul>
                    <li><strong>Fragile Mesas:</strong> Early 1950s transistors had exposed junctions that died from ambient humidity.</li><li><strong>Glass Shield:</strong> Thermal silicon dioxide ($SiO_2$) passivates the surface, keeping it chemically pure forever.</li><li><strong>Planar Structure:</strong> Everything is embedded flat beneath the surface, making mass production possible.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Oxidation Reaction: } \text{Si (solid)} + \text{O}_2\text{ (gas)} \longrightarrow \text{SiO}_2\text{ (protective glass passivator)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Photographic Stencils & Light Printing</h3>
                <p>How do you draw microscopic wires on silicon without touching them? You use light! The silicon wafer is coated with a light-sensitive liquid called photoresist, like old camera film.</p>
                <p>A bright ultraviolet light shines through a glass stencil called a photomask. The light hardens the exposed photoresist, while acid dissolves away the shadow parts, leaving open windows for doping atoms to enter.</p>
                <ul>
                    <li><strong>Photomask:</strong> A precision glass stencil containing millions of circuit patterns.</li><li><strong>Photoresist:</strong> Light-activated protective coating that shields selected silicon areas.</li><li><strong>Etching:</strong> Chemical acid baths or plasma gas that dissolve open windows through the glass.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Light Printing Step: } \text{Wafer} + \text{Photoresist} \xrightarrow{\text{UV Light via Mask}} \text{Patterned Windows}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Robert Noyce & The Monolithic Microchip</h3>
                <p>Before the planar process, every single transistor had to be wired together by hand with microscopic metal wires. It was called the 'tyranny of numbers' because circuits were too complex to solder.</p>
                <p>Robert Noyce realized that because Hoerni's planar process left the wafer completely flat and insulated with glass, metal wires could simply be evaporated directly across the top! In one stroke, an entire circuit of transistors and wires was born together.</p>
                <ul>
                    <li><strong>Monolithic Integration:</strong> Transistors, diodes, and interconnect wires built on a single piece of silicon.</li><li><strong>Printed Interconnects:</strong> Aluminum lines evaporated over the oxide glass replace hand-soldered wires.</li><li><strong>Mass Parallelism:</strong> Billions of transistors fabricated simultaneously on one silicon disc.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Monolithic Principle: } \text{Transistors} + \text{Interconnects} + \text{Isolation} = \text{Single Silicon Die}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Planar Lab 1</div>
            <div class="lab-title">Interactive Oxide Window & Dopant Etch Sandbox</div>
            <div class="lab-subtitle">Adjust the oxide growth thickness and acid etch time to carve clean windows and diffuse doping atoms into the silicon substrate.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxide Thickness $t_{ox}$ (nm)</span><span class="ctrl-val" id="pln1_tox_val">250 nm</span></div>
                    <input type="range" class="ctrl-slider" id="pln1_tox" min="50" max="600" step="25" value="250" oninput="document.getElementById('pln1_tox_val').innerText = this.value + ' nm'; updateLab_planarprocess_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Etch Time (seconds)</span><span class="ctrl-val" id="pln1_etch_val">60 s</span></div>
                    <input type="range" class="ctrl-slider" id="pln1_etch" min="10" max="120" step="5" value="60" oninput="document.getElementById('pln1_etch_val').innerText = this.value + ' s'; updateLab_planarprocess_1();">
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
                <div class="ro-label">Window State</div>
                <div class="ro-val" id="pln1_open">Clear Etch Window (Open)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sidewall Undercut</div>
                <div class="ro-val" id="pln1_undercut">45 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Passivation Integrity</div>
                <div class="ro-val" id="pln1_passivation">100% Hermetic Seal</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Level 1 Assessment: Planar Process Foundations</div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l1_q1">
            <div class="quiz-q-text">Why were early 1950s 'mesa' transistors prone to sudden failure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q1', 0)">A) Their electrical p-n junctions were exposed to ambient air and humidity</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q1', 1)">B) They were made out of pure diamond that shattered under heat</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q1', 2)">C) They required liquid water to conduct current</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q1', 3)">D) They were powered by radioactive uranium isotopes</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l1_q2">
            <div class="quiz-q-text">What revolutionary material did Jean Hoerni use to protect the silicon transistor surface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q2', 0)">A) Molten lead solder</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q2', 1)">B) Thermal silicon dioxide (SiO2) glass</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q2', 2)">C) Petroleum wax grease</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q2', 3)">D) Liquid mercury film</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l1_q3">
            <div class="quiz-q-text">What was Robert Noyce's key innovation that completed the monolithic integrated circuit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q3', 0)">A) Evaporating metal lines across the top of the insulating oxide to interconnect components</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q3', 1)">B) Connecting every transistor using thick copper telephone wires</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q3', 2)">C) Using vacuum tubes inside the silicon substrate</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l1_q3', 3)">D) Hand-painting wires with silver ink under a magnifying glass</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Planar Process Apprentice</h4>
            <p>Conferred for mastering the historic fundamentals of Jean Hoerni's planar invention, silicon dioxide surface passivation, and Robert Noyce's monolithic microchip integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspln1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: LITHOGRAPHY, DIFFUSION, AND METALLIZATION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Lithography, Diffusion, and Metallization</div>
            <div class="level-subtitle">Explore the three core fabrication pillars: growing thermal oxide, optical lithography pattern transfer, and high-temperature furnace diffusion.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Thermal Oxidation: Growing Quartz in Fire</h3>
                <p>Silicon wafers are placed into an ultra-clean quartz tube furnace heated between $900^\circ\text{C}$ and $1150^\circ\text{C}$. Oxygen gas ($\text{Dry } O_2$) or steam ($\text{Wet } H_2O$) flows over the wafers.</p>
                <p>Silicon atoms at the wafer surface react with oxygen to grow silicon dioxide ($SiO_2$). As the glass grows, silicon is consumed into the film, creating a pristine, atomic-level interface free of defects.</p>
                <ul>
                    <li><strong>Dry Oxidation ($O_2$):</strong> Slow growth rate, but forms the highest quality dielectric with minimal interface traps.</li><li><strong>Wet Oxidation ($H_2O$):</strong> Rapid growth rate, ideal for thick masking and field isolation layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Wet Oxidation: } \text{Si} + 2\text{H}_2\text{O} \longrightarrow \text{SiO}_2 + 2\text{H}_2 \quad\text{(Growth rate } 5\text{–}10\times\text{ faster than dry)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Optical Lithography & Photoresist Chemistry</h3>
                <p>Lithography is the optical printing process that transfers circuit layouts onto the wafer. Positive photoresist becomes soluble when struck by ultraviolet light, while negative photoresist hardens.</p>
                <p>A developer solution washes away the exposed areas in positive resist, leaving protective polymer stencils that withstand hydrofluoric acid (HF) etching of the underlying silicon dioxide.</p>
                <ul>
                    <li><strong>Positive Resist:</strong> Exposed polymer bonds break; dissolves in developer (standard in modern VLSI).</li><li><strong>Negative Resist:</strong> Exposed polymer crosslinks and hardens; unexposed regions wash away.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Exposure Energy: } D = I \cdot t_{\text{exp}} \quad [\text{mJ/cm}^2]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Furnace Diffusion & Metal Interconnects</h3>
                <p>Once windows are etched into the oxide, the wafer returns to a high-temperature furnace at $1000^\circ\text{C}$. A dopant vapor (such as phosphorus oxychloride, $\text{POCl}_3$) carries dopant atoms into the exposed silicon.</p>
                <p>Dopant atoms diffuse into the crystal matrix like dye spreading through hot water. After doping, a thin film of metal (originally aluminum) is evaporated across the wafer and patterned to wire the components.</p>
                <ul>
                    <li><strong>Predeposition:</strong> Introducing a high surface concentration of dopants ($Q = \text{dose}$).</li><li><strong>Drive-in:</strong> Thermal soaking to push dopants deeper and achieve the target junction depth $x_j$.</li><li><strong>Metallization:</strong> Aluminum-silicon alloy deposition to make ohmic contacts with zero rectifying barriers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Fick's Diffusion Length: } L_D = 2\sqrt{D t} \quad [\text{cm}]$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Planar Lab 2</div>
            <div class="lab-title">Thermal Oxidation & Furnace Diffusion Engine</div>
            <div class="lab-subtitle">Configure furnace temperature and ambient gas to calculate oxide thickness and dopant diffusion junction depth.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Furnace Temperature (°C)</span><span class="ctrl-val" id="pln2_temp_val">1000 °C</span></div>
                    <input type="range" class="ctrl-slider" id="pln2_temp" min="900" max="1150" step="25" value="1000" oninput="document.getElementById('pln2_temp_val').innerText = this.value + ' °C'; updateLab_planarprocess_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time (minutes)</span><span class="ctrl-val" id="pln2_time_val">60 min</span></div>
                    <input type="range" class="ctrl-slider" id="pln2_time" min="15" max="240" step="15" value="60" oninput="document.getElementById('pln2_time_val').innerText = this.value + ' min'; updateLab_planarprocess_2();">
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
                <div class="ro-label">Wet Oxide Thickness $t_{ox}$</div>
                <div class="ro-val" id="pln2_tox">285 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Junction Depth $x_j$</div>
                <div class="ro-val" id="pln2_xj">0.42 µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheet Resistance $R_s$</div>
                <div class="ro-val" id="pln2_rsh">24.5 Ω/□</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Level 2 Assessment: Thermal & Lithographic Processing</div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l2_q1">
            <div class="quiz-q-text">Why is wet oxidation (using H2O steam) faster than dry oxidation (pure O2)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q1', 0)">A) Water molecules have higher solubility and diffuse faster through existing SiO2</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q1', 1)">B) Steam chemically decomposes silicon into liquid puddle</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q1', 2)">C) Dry oxygen cannot react with silicon at temperatures above 500°C</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q1', 3)">D) Wet oxidation requires no furnace heating</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l2_q2">
            <div class="quiz-q-text">In positive optical photoresist, what happens to the areas struck by ultraviolet light?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q2', 0)">A) They become soluble in chemical developer and wash away</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q2', 1)">B) They turn into solid diamond crystals</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q2', 2)">C) They become permanently immune to all chemical acids</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q2', 3)">D) They expand by 500% to form electrical contact pads</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l2_q3">
            <div class="quiz-q-text">What physical parameter dictates how deep dopant atoms diffuse into the silicon crystal during thermal drive-in?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q3', 0)">A) The characteristic diffusion length L_D = 2 * sqrt(D * t)</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q3', 1)">B) The speed of sound in nitrogen gas</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q3', 2)">C) The color of the furnace tube quartz</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l2_q3', 3)">D) The barometric pressure outside the building</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Planar Lithography & Diffusion Specialist</h4>
            <p>Conferred for demonstrating competence in thermal oxidation physics, photoresist chemistry, and high-temperature furnace diffusion profiling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspln2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE INTEGRATED CIRCUIT & MONOLITHIC ISOLATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Integrated Circuit & Monolithic Isolation</div>
            <div class="level-subtitle">Understand how multiple transistors are isolated from each other inside a common silicon crystal substrate using reverse-biased p-n junctions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Isolation Dilemma</h3>
                <p>When multiple transistors are fabricated on the same silicon substrate, their collectors, bases, and emitters naturally touch the same conductive silicon bulk, causing catastrophic short circuits.</p>
                <p>The planar solution is <strong>P-N Junction Isolation</strong>. Deep p-type diffusion moats are driven all the way through an n-type epitaxial layer into the p-type wafer substrate, boxing each transistor into an isolated island.</p>
                <ul>
                    <li><strong>N-Epi Layer:</strong> High-purity crystalline layer grown on the substrate where transistors reside.</li><li><strong>Isolation Moats:</strong> Deep boron diffusions that surround each device island.</li><li><strong>Reverse Bias:</strong> Connecting the substrate to the most negative circuit voltage keeps all isolation junctions reverse-biased and non-conductive.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Isolation Condition: } V_{\text{substrate}} \le V_{\text{island, min}} \implies I_{\text{iso}} \approx I_0 \approx 0\ \text{pA}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Standard Planar NPN Fabrication Sequence</h3>
                <p>The standard planar bipolar transistor requires six consecutive photolithography masks, executed in precise sequence on an n-type epitaxial layer grown over a p-type substrate.</p>
                <p>Buried layer ($n^+$) $\to$ Epitaxial growth $\to$ Isolation diffusion ($p^+$) $	o$ Base diffusion ($p$) $	o$ Emitter diffusion ($n^+$) $	o$ Contact window cut $	o$ Metal interconnect patterning.</p>
                <ul>
                    <li><strong>Buried $n^+$ Layer:</strong> Low-resistance highway beneath the collector to minimize collector series resistance $R_C$.</li><li><strong>Narrow Base Width:</strong> Critical control of emitter and base junction depths ensures $W_B &lt; 0.5\ \mu\text{m}$ for high current gain $\beta$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Neutral Base Width: } W_B = x_{j,\text{base}} - x_{j,\text{emitter}} - W_{\text{depletion}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Self-Alignment and Interconnect Parasitics</h3>
                <p>Early planar transistors suffered from alignment tolerances: if an operator misaligned a mask by just two microns, the emitter would overlap the base contact, destroying the transistor.</p>
                <p>Modern planar processes introduced self-aligned processing, where the gate electrode or an oxide sidewall spacer acts as its own implantation mask, guaranteeing perfect sub-micron registration.</p>
                <ul>
                    <li><strong>Mask Overlay Tolerance:</strong> Mechanical alignment error limit ($3\sigma$ overlay budget).</li><li><strong>Self-Aligned Gates:</strong> Polysilicon or metal gates block source/drain ion implants with zero lateral overlap tolerance required.</li><li><strong>Interconnect RC Delay:</strong> Parasitic capacitance between metal lines and the silicon substrate limits clock frequency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Interconnect RC Constant: } \tau = R_{\text{metal}} \cdot C_{\text{oxide}} = \left(\rho \frac{L}{W \cdot t_m}\right) \cdot \left(\varepsilon_{ox} \frac{W \cdot L}{t_{ox}}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Planar Lab 3</div>
            <div class="lab-title">Planar NPN Bipolar Transistor Fabrication Simulator</div>
            <div class="lab-subtitle">Tune base diffusion depth and emitter drive-in time to engineer neutral base width, current gain beta, and collector breakdown voltage.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Base Junction Depth $x_{jb}$ (µm)</span><span class="ctrl-val" id="pln3_xj_base_val">1.4 µm</span></div>
                    <input type="range" class="ctrl-slider" id="pln3_xj_base" min="0.8" max="2.5" step="0.1" value="1.4" oninput="document.getElementById('pln3_xj_base_val').innerText = this.value + ' µm'; updateLab_planarprocess_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Emitter Junction Depth $x_{je}$ (µm)</span><span class="ctrl-val" id="pln3_xj_emit_val">1.05 µm</span></div>
                    <input type="range" class="ctrl-slider" id="pln3_xj_emit" min="0.4" max="1.8" step="0.05" value="1.05" oninput="document.getElementById('pln3_xj_emit_val').innerText = this.value + ' µm'; updateLab_planarprocess_3();">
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
                <div class="ro-label">Neutral Base Width $W_B$</div>
                <div class="ro-val" id="pln3_wb">0.35 µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Current Gain $\beta$</div>
                <div class="ro-val" id="pln3_beta">145</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Punch-Through Risk</div>
                <div class="ro-val" id="pln3_punch">Safe (BV > 25V)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Level 3 Assessment: Monolithic Isolation & Bipolar Integration</div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l3_q1">
            <div class="quiz-q-text">How does planar junction isolation prevent adjacent transistors on the same wafer from short-circuiting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q1', 0)">A) By surrounding each transistor with deep p-type diffusion moats connected to the most negative circuit potential</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q1', 1)">B) By placing sheets of rubber between each transistor</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q1', 2)">C) By cutting deep physical canyons across the wafer with a diamond saw</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q1', 3)">D) By applying high-voltage electric sparks that melt the silicon between chips</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l3_q2">
            <div class="quiz-q-text">What happens to a planar bipolar transistor if the emitter junction depth x_je equals or exceeds the base junction depth x_jb?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q2', 0)">A) The transistor achieves infinite speed and zero power</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q2', 1)">B) The emitter shorts directly into the collector, destroying the neutral base region</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q2', 2)">C) The transistor transforms into a solar panel</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q2', 3)">D) The silicon crystal becomes an optical laser</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l3_q3">
            <div class="quiz-q-text">What is the primary benefit of a self-aligned process compared to manual mask alignment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q3', 0)">A) The gate structure acts as its own implant barrier, guaranteeing perfect sub-micron registration without overlay errors</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q3', 1)">B) It allows wafers to be manufactured in unfiltered outdoor air</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q3', 2)">C) It replaces silicon with cheaper cardboard substrates</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l3_q3', 3)">D) It eliminates the need for electrical contacts</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Monolithic Process Architect</h4>
            <p>Conferred for mastering the architectural sequencing of monolithic planar ICs, junction isolation physics, and sub-micron self-alignment mechanisms.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspln3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: DEAL-GROVE KINETICS & ION IMPLANTATION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Deal-Grove Kinetics & Ion Implantation</div>
            <div class="level-subtitle">Derive the mathematical physics of thermal oxidation, Fickian diffusion equations, and Pearson-IV ion implantation distributions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Deal-Grove Oxidation Kinetic Model</h3>
                <p>In 1965, Bruce Deal and Andrew Grove published the foundational physical model of silicon thermal oxidation. Oxidant molecules transport from the gas stream across the surface boundary, diffuse through the growing oxide layer, and react at the $Si/SiO_2$ interface.</p>
                <p>For thin oxides ($x \ll A$), reaction kinetics at the interface dominate (Linear Regime: $x \approx \frac{B}{A}(t+\tau)$). For thick oxides ($x \gg A$), diffusion through the existing glass dominates (Parabolic Regime: $x^2 \approx B t$).</p>
                <ul>
                    <li><strong>Linear Rate Constant ($B/A$):</strong> Governed by the surface chemical reaction rate constant $k_s$.</li><li><strong>Parabolic Rate Constant ($B$):</strong> Governed by the oxidant diffusivity $D_{ox}$ through silica.</li><li><strong>Initial Oxide Offset ($\tau$):</strong> Accounts for rapid anomalous initial growth in dry $O_2$ ($x_i \approx 20\ \text{nm}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Deal-Grove Equation: } x_{ox}^2 + A x_{ox} = B (t + \tau) \iff x_{ox}(t) = \frac{A}{2}\left[\sqrt{1 + \frac{4B(t+\tau)}{A^2}} - 1\right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Ion Implantation Range & Straggle</h3>
                <p>Thermal furnace diffusion suffers from isotropic lateral spreading underneath masking edges, which limits channel scaling. Ion implantation replaced diffusion by firing high-energy ionized dopants ($B^+, P^+, As^+$) directly into the silicon crystal.</p>
                <p>High-voltage electrostatic accelerators (10 keV to 3 MeV) control the exact dopant dose $\Phi$ (integrated ion beam current) and depth. The resulting dopant profile is modeled by a Gaussian or Pearson-IV distribution.</p>
                <ul>
                    <li><strong>Projected Range ($R_p$):</strong> Average penetration depth along the incident ion beam direction.</li><li><strong>Projected Straggle ($\Delta R_p$):</strong> Standard deviation of depth due to nuclear and electronic stopping collisions.</li><li><strong>Lateral Straggle ($\Delta R_\perp$):</strong> Transverse spread under mask edges, dramatically smaller than thermal diffusion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Gaussian Implant Profile: } N(x) = \frac{\Phi}{\sqrt{2\pi} \Delta R_p} \exp\left(-\frac{(x - R_p)^2}{2 \Delta R_p^2}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Lattice Damage, Amorphization, and Rapid Thermal Annealing</h3>
                <p>Energetic heavy ions collide violently with lattice silicon atoms, knocking thousands of atoms out of their crystal sites and creating an amorphous silicon layer packed with Frenkel defect pairs.</p>
                <p>To restore crystal perfection and place dopant atoms into substitutional electrical sites, the wafer undergoes Rapid Thermal Annealing (RTA) using high-intensity halogen flashlamps or lasers at $1050^\circ\text{C}$ for milliseconds, achieving full activation with minimal diffusion.</p>
                <ul>
                    <li><strong>Critical Amorphization Dose:</strong> Threshold where the silicon crystal transforms into amorphous glass.</li><li><strong>Solid Phase Epitaxial Regrowth (SPER):</strong> Fast recrystallization from the undamaged crystal seed interface at $550\text{–}650^\circ\text{C}$.</li><li><strong>Transient Enhanced Diffusion (TED):</strong> Accelerated dopant diffusion caused by excess silicon self-interstitials.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Dopant Activation Fraction: } \alpha_{\text{act}} = \frac{N_A^-}{N_{\text{total}}} \approx 1 - \exp\left(-\frac{t_{\text{anneal}}}{\tau_{\text{act}}(T)}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Planar Lab 4</div>
            <div class="lab-title">Ion Implantation & Pearson-IV Profiler</div>
            <div class="lab-subtitle">Select ion species, beam acceleration energy, and implant dose to compute projected range, peak concentration, and sheet resistance.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dopant Species</span><span class="ctrl-val" id="pln4_species_val">2 (1=B, 2=P, 3=As)</span></div>
                    <input type="range" class="ctrl-slider" id="pln4_species" min="1" max="3" step="1" value="2" oninput="document.getElementById('pln4_species_val').innerText = this.value + ' (1=B, 2=P, 3=As)'; updateLab_planarprocess_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Implant Energy (keV)</span><span class="ctrl-val" id="pln4_energy_val">60 keV</span></div>
                    <input type="range" class="ctrl-slider" id="pln4_energy" min="20" max="150" step="10" value="60" oninput="document.getElementById('pln4_energy_val').innerText = this.value + ' keV'; updateLab_planarprocess_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dose $\Phi$ ($10^{15}\,\text{cm}^{-2}$)</span><span class="ctrl-val" id="pln4_dose_val">3.0 e15</span></div>
                    <input type="range" class="ctrl-slider" id="pln4_dose" min="0.5" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('pln4_dose_val').innerText = this.value + ' e15'; updateLab_planarprocess_4();">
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
                <div class="ro-label">Projected Range $R_p$</div>
                <div class="ro-val" id="pln4_rp">74 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Straggle $\Delta R_p$</div>
                <div class="ro-val" id="pln4_straggle">31 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Conc $N_p$</div>
                <div class="ro-val" id="pln4_peak">3.85 × 10²⁰ cm⁻³</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheet Resistance $R_\Box$</div>
                <div class="ro-val" id="pln4_rsh">48.2 Ω/□</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Level 4 Assessment: Deal-Grove Kinetics & Ion Implantation</div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l4_q1">
            <div class="quiz-q-text">In the Deal-Grove oxidation model, which physical regime governs the growth of very thick oxide layers (x &gt;&gt; A)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q1', 0)">A) The parabolic diffusion-limited regime where growth scales as x^2 ~ B * t</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q1', 1)">B) The linear surface reaction rate regime where growth scales as x ~ (B/A) * t</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q1', 2)">C) The supersonic shockwave regime</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q1', 3)">D) The quantum tunneling emission regime</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l4_q2">
            <div class="quiz-q-text">Why did ion implantation replace high-temperature gaseous thermal diffusion for modern MOSFET source/drain formation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q2', 0)">A) Ion implantation enables precise independent control of dopant dose and depth with minimal lateral straggle</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q2', 1)">B) Ion implantation operates with pure molten radioactive uranium</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q2', 2)">C) Thermal diffusion was banned because it made silicon radioactive</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q2', 3)">D) Ion implantation automatically solders copper wires to the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l4_q3">
            <div class="quiz-q-text">What is the primary objective of Rapid Thermal Annealing (RTA) following ion implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q3', 0)">A) To repair crystal lattice displacement damage and place dopants into substitutional lattice sites with minimal dopant diffusion</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q3', 1)">B) To melt the entire silicon wafer into a liquid pool</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q3', 2)">C) To evaporate all boron atoms out of the silicon into the exhaust</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l4_q3', 3)">D) To oxidize the backside of the wafer for mechanical rigidity</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Semiconductor Kinetics & Implantation Physicist</h4>
            <p>Conferred for rigorous mathematical derivation and computational mastery of Deal-Grove thermal kinetics, Pearson ion range physics, and rapid thermal defect annihilation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspln4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MULTI-LEVEL METALLIZATION & CMP -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Multi-Level Metallization & CMP</div>
            <div class="level-subtitle">Analyze copper dual-damascene processing, chemical mechanical planarization (CMP), Preston erosion mechanics, and Black's electromigration physics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Transition from Aluminum to Copper Dual Damascene</h3>
                <p>As transistor dimensions scaled below 250 nm, aluminum interconnect RC delays surpassed transistor gate switching delays as the primary speed bottleneck. Copper offered 40% lower bulk resistivity ($
ho_{\text{Cu}} = 1.68\ \mu\Omega\cdot\text{cm}$ vs $
ho_{\text{Al}} = 2.65\ \mu\Omega\cdot\text{cm}$) and vastly superior electromigration resistance.</p>
                <p>However, copper cannot be easily dry-etched by reactive ion etching (RIE) because copper halide byproducts have negligible volatility at fab temperatures. IBM solved this in 1997 with the <strong>Dual Damascene Process</strong>: etching trenches into the dielectric, depositing a barrier ($Ta/TaN$) and seed, electroplating copper, and polishing the excess off flat.</p>
                <ul>
                    <li><strong>Diffusion Barrier:</strong> Ultra-thin TaN/Ta bilayer prevents copper atoms from poisoning the surrounding silicon dielectric.</li><li><strong>Superfilling (Bottom-up Plating):</strong> Additive chemistry (accelerators, suppressors, levelers) achieves void-free electroplating in high-aspect-ratio vias.</li><li><strong>Dual Damascene:</strong> Trench and via are patterned and filled simultaneously, halving deposition steps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Interconnect RC Scaling Delay: } \tau_{\text{wire}} = R_{\text{line}} C_{\text{line}} = \left(\rho \frac{L}{W H}\right) \left(2 \kappa \varepsilon_0 \frac{L H}{S} + 2 \kappa \varepsilon_0 \frac{L W}{T_{\text{ILD}}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Chemical Mechanical Planarization (CMP) & Preston's Law</h3>
                <p>Without global planarization, stacking 10 to 15 layers of metal wiring results in topographical mountains and valleys that exceed the depth-of-focus (DoF) of advanced photolithography steppers.</p>
                <p>Chemical Mechanical Planarization (CMP) combines abrasive nanoparticle slurry chemistry ($SiO_2$ or $Al_2O_3$ particles in acidic/basic oxidizer) with mechanical downforce polishing on a polyurethane pad to achieve sub-nanometer global flatness across 300 mm wafers.</p>
                <ul>
                    <li><strong>Preston's Empirical Equation:</strong> Material removal rate scales linearly with downforce pressure $P$ and relative pad velocity $V$.</li><li><strong>Copper Dishing:</strong> Over-polishing wide metal lines causes recessed dishing relative to dielectric.</li><li><strong>Oxide Erosion:</strong> Dense arrays of narrow metal lines suffer localized dielectric thinning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Preston's CMP Equation: } \text{MRR} = \frac{\Delta h}{\Delta t} = K_p \cdot P \cdot V \quad [\text{nm/min}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Electromigration Reliability & Black's Equation</h3>
                <p>At modern current densities exceeding $10^6\ \text{A/cm}^2$, the momentum transfer from colliding conduction electrons ('electron wind') physically knocks metal atoms downstream, leaving voids that cause open circuits and hillocks that cause short circuits.</p>
                <p>In 1969, J. R. Black formulated the standard model for interconnect mean time to failure (MTTF). Electromigration in copper occurs primarily along interfaces and grain boundaries, requiring atomic capping layers (like $CoWP$ or selective ruthenium).</p>
                <ul>
                    <li><strong>Electron Wind Force:</strong> $F_{\text{wind}} = -q Z^* E$, where $Z^*$ is the effective valence charge number.</li><li><strong>Current Density Exponent:</strong> Typically $n \approx 2$ in Black's equation for void nucleation and growth.</li><li><strong>Blech Length Limit:</strong> Below critical threshold product $(j \cdot L)_{\text{crit}} \approx 3000\ \text{A/cm}$, back-stress halts net atom drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Black's Electromigration Model: } \text{MTTF} = \frac{A}{j^n} \exp\left(\frac{E_a}{k_B T}\right) \quad [\text{hours}]$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Planar Lab 5</div>
            <div class="lab-title">Copper Dual-Damascene CMP & Dishing Simulator</div>
            <div class="lab-subtitle">Control polishing pressure, platen rotational speed, and line pitch to optimize material removal rate and minimize copper dishing and dielectric erosion.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CMP Downforce Pressure $P$ (psi)</span><span class="ctrl-val" id="pln5_press_val">2.5 psi</span></div>
                    <input type="range" class="ctrl-slider" id="pln5_press" min="1.0" max="5.0" step="0.5" value="2.5" oninput="document.getElementById('pln5_press_val').innerText = this.value + ' psi'; updateLab_planarprocess_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Platen Linear Velocity $V$ (m/s)</span><span class="ctrl-val" id="pln5_vel_val">1.5 m/s</span></div>
                    <input type="range" class="ctrl-slider" id="pln5_vel" min="0.5" max="2.5" step="0.25" value="1.5" oninput="document.getElementById('pln5_vel_val').innerText = this.value + ' m/s'; updateLab_planarprocess_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polish Overpolish Time (s)</span><span class="ctrl-val" id="pln5_time_val">25 s</span></div>
                    <input type="range" class="ctrl-slider" id="pln5_time" min="5" max="60" step="5" value="25" oninput="document.getElementById('pln5_time_val').innerText = this.value + ' s'; updateLab_planarprocess_5();">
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
                <div class="ro-label">Removal Rate (MRR)</div>
                <div class="ro-val" id="pln5_mrr">450 nm/min</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cu Line Dishing</div>
                <div class="ro-val" id="pln5_dishing">18.5 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dielectric Erosion</div>
                <div class="ro-val" id="pln5_erosion">9.2 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Planarization Window</div>
                <div class="ro-val" id="pln5_status">Optimal (Litho DoF OK)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Level 5 Assessment: Advanced Metallization & Planarization</div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l5_q1">
            <div class="quiz-q-text">Why did the semiconductor industry adopt the Dual Damascene process for copper rather than traditional subtractive reactive ion etching (RIE)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q1', 0)">A) Copper halogen reaction compounds (CuClx) have extremely low volatility at fab temperatures, preventing plasma dry etching</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q1', 1)">B) Copper is completely transparent to ultraviolet light</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q1', 2)">C) Copper is an electrical insulator that cannot conduct plasma</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q1', 3)">D) Subtractive etching dissolves the entire silicon wafer in seconds</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l5_q2">
            <div class="quiz-q-text">According to Preston's Law of Chemical Mechanical Planarization (CMP), how does the material removal rate (MRR) depend on polishing parameters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q2', 0)">A) MRR is directly proportional to the product of downforce pressure P and relative platen velocity V</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q2', 1)">B) MRR is inversely proportional to temperature squared</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q2', 2)">C) MRR is independent of pressure and depends only on room humidity</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q2', 3)">D) MRR scales exponentially with wafer diameter</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l5_q3">
            <div class="quiz-q-text">In Black's Electromigration Equation, what is the physical driver behind the 'electron wind' atomic displacement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q3', 0)">A) Momentum transfer from colliding conduction electrons to metal ions under high current density</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q3', 1)">B) Gravitational pull from the moon</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q3', 2)">C) Thermal convection currents in the air above the chip</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l5_q3', 3)">D) Electrostatic attraction to the silicon crystal nucleus</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Advanced Metallization & CMP</h4>
            <p>Conferred for mastering copper dual damascene electrochemistry, sub-nanometer CMP surface planarization kinetics, and atomic electromigration reliability mechanics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspln5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: EXTREME UV LITHOGRAPHY & ATOMIC LAYER ETCH -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral</div>
            <div class="level-title">Extreme UV Lithography & Atomic Layer Etch</div>
            <div class="level-subtitle">Pioneer extreme ultraviolet ($13.5\,\text{nm}$) plasma source optics, stochastic shot-noise defects, and atomic layer etching (ALE) self-limiting surface chemistry.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>EUV Photolithography: 13.5 nm Laser-Produced Plasma</h3>
                <p>To overcome optical diffraction limits of 193 nm immersion lithography ($k_1$ limit $\sim 38\ \text{nm}$ pitch), Extreme Ultraviolet (EUV) lithography shifts wavelength to $\lambda = 13.5\ \text{nm}$ (soft X-rays).</p>
                <p>EUV photons are generated by firing high-power pulsed $\text{CO}_2$ laser pulses at 50,000 molten tin ($Sn$) droplets per second in vacuum, generating high-temperature tin plasma that radiates EUV light. Because all matter absorbs EUV, optics must use Bragg reflective mirrors coated with 40-50 pairs of alternating Molybdenum/Silicon ($Mo/Si$) nanolayers.</p>
                <ul>
                    <li><strong>Laser-Produced Plasma (LPP):</strong> High-power pulsed laser generates $30\ \text{eV}$ tin plasma emitting $13.5\ \text{nm}$ light.</li><li><strong>Bragg Multilayer Mirrors:</strong> $Mo/Si$ stacks achieve $\sim 70\%$ peak reflectivity per mirror, requiring high source power ($&gt;250\ \text{W}$) at intermediate focus.</li><li><strong>Pellicle Membrane:</strong> Ultra-thin carbon nanotube or polysilicon film that protects photomasks from particulate contamination without absorbing EUV.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Rayleigh Resolution Limit: } \text{CD} = k_1 \frac{\lambda}{\text{NA}} = k_1 \frac{13.5\ \text{nm}}{0.33} \quad\text{(High-NA: } \text{NA} = 0.55\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Photon Shot Noise, Stochastics & Line Edge Roughness</h3>
                <p>Because an EUV photon carries 14 times more energy than a 193 nm DUV photon ($E_{\text{photon}} = hc/\lambda = 91.8\ \text{eV}$), an exposure dose of $40\ \text{mJ/cm}^2$ delivers only $\sim 2.7$ photons per square nanometer!</p>
                <p>At such low photon numbers, Poisson quantum fluctuations in photon arrival ('shot noise') and chemical acid generation cause catastrophic stochastic defects: random nanometer bridge shorts, broken contact holes, and high line edge roughness (LER) that degrade sub-3nm yields.</p>
                <ul>
                    <li><strong>Photon Shot Noise:</strong> Relative fluctuation $\sigma_N / \bar{N} = 1/\sqrt{\bar{N}}$ increases sharply as features shrink.</li><li><strong>Stochastic Defects:</strong> Micro-bridging and line pinching caused by local photon deficiency.</li><li><strong>Line Edge Roughness (LER / LWR):</strong> Deviation of printed gate edges causing threshold voltage variations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\textbf{Photon Density at Exposure: } N_{\text{photons}} = \frac{\text{Dose}}{E_{\text{photon}}} = \frac{\text{Dose} \cdot \lambda}{h c} \quad [\text{photons/nm}^2]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Atomic Layer Etching (ALE): Sub-Monolayer Digital Removal</h3>
                <p>Traditional reactive ion etching (RIE) uses continuous simultaneous flux of reactive radicals and energetic ions, which causes microscopic profile loading, aspect ratio dependent etching (ARDE), and crystal lattice damage.</p>
                <p>Atomic Layer Etching (ALE) decouples etching into two distinct, self-limiting sequential half-cycles: (1) chemical surface adsorption (e.g., chlorine exposure saturating surface Si atoms to form volatile $SiCl_x$ monolayer without etching), followed by (2) low-energy inert ion bombardment ($Ar^+$ below sputter threshold) to selectively desorb only the modified chlorinated monolayer.</p>
                <ul>
                    <li><strong>Self-Limiting Adsorption:</strong> Radical chemisorption stops automatically once all surface dangling bonds are saturated.</li><li><strong>Sub-Sputter Desorption:</strong> Ion energy tuned ($20\text{–}50\ \text{eV}$) above desorption threshold but strictly below physical sputtering threshold.</li><li><strong>Digital Precision:</strong> Atomically smooth surfaces with etch selectivity exceeding $100:1$ and zero ARDE.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ALE Synergy Parameter}: S = \frac{\text{EPC} - (\alpha + \beta)}{\text{EPC}} \quad\text{where EPC is Etch Per Cycle (}\approx 0.1\text{–}0.3\ \text{nm/cycle)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Planar Lab 6</div>
            <div class="lab-title">EUV Stochastic Scanner & Atomic Layer Etch Modeler</div>
            <div class="lab-subtitle">Simulate EUV exposure dose, numerical aperture (NA), and ALE desorption cycles to evaluate critical dimension (CD), stochastic defect rate, and line edge roughness (LER).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>EUV Dose ($mJ/cm^2$)</span><span class="ctrl-val" id="pln6_dose_val">45 mJ/cm²</span></div>
                    <input type="range" class="ctrl-slider" id="pln6_dose" min="20" max="90" step="5" value="45" oninput="document.getElementById('pln6_dose_val').innerText = this.value + ' mJ/cm²'; updateLab_planarprocess_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scanner Optics NA</span><span class="ctrl-val" id="pln6_na_val">0.33 NA</span></div>
                    <input type="range" class="ctrl-slider" id="pln6_na" min="0.33" max="0.55" step="0.22" value="0.33" oninput="document.getElementById('pln6_na_val').innerText = this.value + ' NA'; updateLab_planarprocess_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>ALE Cycles</span><span class="ctrl-val" id="pln6_ale_cycles_val">40 cycles</span></div>
                    <input type="range" class="ctrl-slider" id="pln6_ale_cycles" min="10" max="100" step="5" value="40" oninput="document.getElementById('pln6_ale_cycles_val').innerText = this.value + ' cycles'; updateLab_planarprocess_6();">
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
                <div class="ro-label">Critical Dimension (CD)</div>
                <div class="ro-val" id="pln6_cd">13.2 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Line Edge Roughness ($3\sigma$ LER)</div>
                <div class="ro-val" id="pln6_ler">1.45 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stochastic Defect Rate</div>
                <div class="ro-val" id="pln6_stoch">1.2 ppb (Acceptable)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">ALE Etch Depth</div>
                <div class="ro-val" id="pln6_depth">6.8 nm</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Level 6 Assessment: EUV Optics & Atomic Layer Etching</div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l6_q1">
            <div class="quiz-q-text">Why does EUV lithography (13.5 nm) mandate all-reflective Bragg multilayer optics instead of conventional refractive quartz lenses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q1', 0)">A) All optical glass and air strongly absorb 13.5 nm soft X-ray photons, necessitating vacuum and Mo/Si reflective mirrors</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q1', 1)">B) Quartz lenses shatter when exposed to green light</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q1', 2)">C) Refractive lenses are too lightweight to support high-speed scanners</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q1', 3)">D) EUV photons are magnetic and can only be guided by copper coils</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l6_q2">
            <div class="quiz-q-text">What fundamental quantum phenomenon causes 'stochastic defects' (micro-bridging and broken vias) in low-dose EUV exposures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q2', 0)">A) Poisson photon shot noise due to low absolute number of high-energy (91.8 eV) photons per unit area</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q2', 1)">B) Gravitational lensing inside the scanner chamber</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q2', 2)">C) Thermonuclear fusion reactions within photoresist polymers</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q2', 3)">D) Cosmic ray interference from deep space</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l6_q3">
            <div class="quiz-q-text">What guarantees the self-limiting behavior of the desorption step in Atomic Layer Etching (ALE)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q3', 0)">A) Tuning ion bombardment energy strictly below the physical sputtering threshold of unmodified substrate material</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q3', 1)">B) Filling the chamber with liquid nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q3', 2)">C) Running the etching tool in complete darkness</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l6_q3', 3)">D) Using ultra-high gas pressure to choke chemical reactions</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Advanced Lithography & Atomic Processing</h4>
            <p>Conferred for pioneering doctoral research in laser-produced plasma EUV optics, stochastic shot-noise mitigation, and sub-monolayer atomic layer etching surface thermodynamics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspln6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-ANGSTROM MONOLITHIC FAB & 3D HETEROGENEOUS PLANAR INTEGRATION -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Post-Doctoral / Fellow</div>
            <div class="level-title">Sub-Angstrom Monolithic Fab & 3D Heterogeneous Planar Integration</div>
            <div class="level-subtitle">Architect the ultimate frontier of semiconductor manufacturing: monolithic 3D BEOL transistors, wafer-to-wafer direct hybrid bonding, and atom-precise 300 mm fab integration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Monolithic 3D Sequential Fab & Thermal Budget Constraints</h3>
                <p>As 2D planar transistor scaling approaches physical atomic lattice spacing ($a_{\text{Si}} = 0.543\ \text{nm}$), the industry is pivoting to Monolithic 3D (M3D) sequential fabrication: fabricating a second layer of active transistors directly on top of the back-end-of-line (BEOL) interconnects.</p>
                <p>The supreme physical challenge is the <strong>Thermal Budget</strong>: top-tier processing temperatures must not exceed $400\text{–}450^\circ\text{C}$ to avoid melting, degrading, or causing copper atom diffusion through low-k dielectric barriers in the lower metal levels already in place.</p>
                <ul>
                    <li><strong>Low-Temperature Dopant Activation:</strong> Microwave annealing (MWA), excimer laser spike annealing, or solid-phase epitaxy (SPER) at $\le 450^\circ\text{C}$.</li><li><strong>Oxide-Semiconductor BEOL Transistors:</strong> Atomic-layer-deposited IGZO or 2D transition metal dichalcogenides ($\text{MoS}_2, \text{WSe}_2$) requiring zero high-temperature activation.</li><li><strong>Sub-50 nm Inter-Tier Vias:</strong> Extremely dense vertical 3D connectivity ($&gt;10^8\ \text{vias/mm}^2$) bypassing package-level latency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{M3D Thermal Budget Limit}: \int D(T(t))\,dt < x_{\text{limit}}^2 \implies T_{\text{top tier}} \le 400^\circ\text{C}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Wafer-to-Wafer Direct Hybrid Bonding (Cu-Cu / SiO2-SiO2)</h3>
                <p>When sequential thermal limits cannot be avoided, heterogeneous integration joins two independently fabricated 300 mm wafers face-to-face or face-to-back using Direct Hybrid Bonding without solder microbumps.</p>
                <p>The bonding surface features recessed copper pads planarized by CMP surrounded by dielectric ($SiO_2$ or $SiCN$). At room temperature, van der Waals forces bond the dielectric surfaces instantly. Subsequent annealing at $150\text{–}250^\circ\text{C}$ causes copper to thermally expand faster than oxide ($\alpha_{\text{Cu}} &gt; \alpha_{\text{SiO}_2}$), driving copper-copper interdiffusion and forming seamless metallic ohmic bonds at sub-micron pitch.</p>
                <ul>
                    <li><strong>Sub-Micron Bond Pitch:</strong> Interconnect pitch scaled down to $\le 0.5\ \mu\text{m}$, achieving $&gt;10^7\ \text{contacts/mm}^2$.</li><li><strong>Surface Planarity Requirement:</strong> CMP surface topography roughness must be $&lt; 0.5\ \text{nm}$ RMS with copper recess strictly controlled to $1\text{–}3\ \text{nm}$.</li><li><strong>Differential Thermal Expansion:</strong> $\Delta \alpha = \alpha_{\text{Cu}} - \alpha_{\text{SiO}_2} \approx 17 \times 10^{-6}\ \text{K}^{-1}$, creating high compressive contact stress that drives grain boundary diffusion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thermal Expansion Contact Stress}: \sigma = \frac{E_{\text{eff}}}{1 - \nu} (\alpha_{\text{Cu}} - \alpha_{\text{SiO}_2}) \Delta T$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Sub-Angstrom Metrology & Fab-Wide Digital Twin Systems</h3>
                <p>At the 1 nm / 10 Angstrom technology nodes, variations of two silicon crystal lattice planes cause intolerable device-to-device threshold voltage mismatches. Traditional post-production inspection is too late; fabs require real-time atomic metrology.</p>
                <p>Fabs employ grazing-incidence X-ray diffraction (GIXRD), Mueller matrix spectroscopic ellipsometry, and multi-beam scanning electron microscopy (SEM with 61 parallel beams) feeding real-time machine learning physics digital twins to dynamically adjust process parameters wafer-by-wafer.</p>
                <ul>
                    <li><strong>High-Throughput Multi-Beam SEM:</strong> Array of 61 to 331 electron beams scanning wafers at Gigapixel/second throughput to catch stochastic defects.</li><li><strong>Scatterometry & OCD:</strong> Optical critical dimension metrology measuring 3D profile shapes with 0.05 nm precision across full wafers.</li><li><strong>Fab Digital Twin:</strong> Physics-informed neural networks simulating 1,500 sequential fab steps in real time to steer lithography overlay and plasma etch bias.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fab Overall Equipment Effectiveness (OEE)} = \text{Availability} \times \text{Performance} \times \text{Atomic Yield} \ (>99.5\%)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Planar Lab 7</div>
            <div class="lab-title">Monolithic BEOL & Direct Hybrid Bonding Stress Lab</div>
            <div class="lab-subtitle">Engineer wafer bonding overlay alignment, anneal temperature profile, and CMP copper recess depth to optimize Cu-Cu contact resistance and interconnect yield.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bond Alignment Overlay Error (nm)</span><span class="ctrl-val" id="pln7_overlay_val">50 nm</span></div>
                    <input type="range" class="ctrl-slider" id="pln7_overlay" min="20" max="200" step="10" value="50" oninput="document.getElementById('pln7_overlay_val').innerText = this.value + ' nm'; updateLab_planarprocess_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>CMP Cu Pad Recess (nm)</span><span class="ctrl-val" id="pln7_recess_val">2.0 nm</span></div>
                    <input type="range" class="ctrl-slider" id="pln7_recess" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('pln7_recess_val').innerText = this.value + ' nm'; updateLab_planarprocess_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bonding Anneal Temp (°C)</span><span class="ctrl-val" id="pln7_temp_val">250 °C</span></div>
                    <input type="range" class="ctrl-slider" id="pln7_temp" min="150" max="350" step="25" value="250" oninput="document.getElementById('pln7_temp_val').innerText = this.value + ' °C'; updateLab_planarprocess_7();">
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
                <div class="ro-label">Cu-Cu Contact Resistance $R_c$</div>
                <div class="ro-val" id="pln7_rc">0.14 Ω/via</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Interfacial Compressive Stress</div>
                <div class="ro-val" id="pln7_stress">142 MPa</div>
            </div>            <div class="readout-item">
                <div class="ro-label">3D Hybrid Interconnect Yield</div>
                <div class="ro-val" id="pln7_yield">99.985%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dielectric Bond Hermeticity</div>
                <div class="ro-val" id="pln7_integrity">Pass (Zero Voids)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Level 7 Assessment: Monolithic 3D & Hybrid Integration</div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l7_q1">
            <div class="quiz-q-text">Why is the top-tier thermal budget strictly capped at ~400°C in Monolithic 3D (M3D) sequential transistor fabrication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q1', 0)">A) Temperatures above 400°C cause copper diffusion, void formation, and breakdown of low-k BEOL dielectric layers already fabricated below</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q1', 1)">B) Silicon instantly evaporates into gas at 401°C</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q1', 2)">C) The cleanroom air conditioning cannot operate above 400°C</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q1', 3)">D) All electrical electrons would disappear from the transistors</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l7_q2">
            <div class="quiz-q-text">What physical mechanism causes the recessed copper pads in Direct Hybrid Bonding to make seamless metallic contact after room-temperature dielectric pre-bonding?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q2', 0)">A) The much higher coefficient of thermal expansion of copper relative to SiO2 produces large compressive stress and interdiffusion during thermal annealing</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q2', 1)">B) High-power lasers melt the entire wafer together</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q2', 2)">C) A layer of lead solder paste is placed between the pads</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q2', 3)">D) Capillary action sucks liquid mercury into the gap</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-planarprocess_l7_q3">
            <div class="quiz-q-text">What is the primary technological advantage of direct hybrid bonding compared to conventional microbump packaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q3', 0)">A) It enables sub-micron interconnect pitch, reducing parasitic inductance/capacitance and increasing interconnect density by over 1,000x</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q3', 1)">B) It eliminates the need for cleanroom air filtration</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q3', 2)">C) It allows chips to operate without electrical power</button>                <button class="quiz-option" onclick="checkQuiz('planarprocess_l7_q3', 3)">D) It converts standard silicon into superconducting graphene</button>
            </div>
            <div class="quiz-explanation" id="exp-planarprocess_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Planar Semiconductor Fabrication Fellow</h4>
            <p>Conferred for lifetime mastery across 70 years of planar semiconductor evolution: from Jean Hoerni's 1959 oxide passivation and Robert Noyce's monolithic IC to EUV stochastics, atomic layer etching, and monolithic 3D hybrid bonding.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspln7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Planar Semiconductor Fabrication Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PLN-L1-00000000-VERIFIED</div>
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
    "planarprocess_l1_q1": {
        "correct": 0,
        "exp": "Early mesa transistors had their raw p-n junctions exposed on the side cliffs of the mesa. Moisture and dust contaminated the junction surface, leading to severe leakage and rapid failure."
    },
    "planarprocess_l1_q2": {
        "correct": 1,
        "exp": "Hoerni realized that naturally grown thermal silicon dioxide (SiO2) creates a high-purity, chemically inert quartz-like glass that seals the junction permanently underneath."
    },
    "planarprocess_l1_q3": {
        "correct": 0,
        "exp": "Robert Noyce realized that because Hoerni's planar transistor left the surface flat and coated with insulating SiO2, metal lines could be deposited and etched directly on the surface to connect all devices into a single circuit."
    },
    "planarprocess_l2_q1": {
        "correct": 0,
        "exp": "Water vapor (H2O) has a much higher solid solubility in SiO2 than molecular O2, resulting in significantly higher oxidant flux through the oxide and a 5 to 10 times faster growth rate."
    },
    "planarprocess_l2_q2": {
        "correct": 0,
        "exp": "Positive photoresist undergoes photochemical scission: UV photons break polymeric bonds, making the exposed areas highly soluble in aqueous alkaline developer solution."
    },
    "planarprocess_l2_q3": {
        "correct": 0,
        "exp": "Dopant diffusion follows Fick's Second Law. The characteristic diffusion length is given by L_D = 2 * sqrt(D * t), where D is the temperature-dependent diffusion coefficient and t is the anneal time."
    },
    "planarprocess_l3_q1": {
        "correct": 0,
        "exp": "Junction isolation uses deep p+ diffusions extending down to the p-type substrate. Biasing the substrate to the lowest circuit voltage keeps all isolation p-n junctions reverse-biased, isolating each n-type island."
    },
    "planarprocess_l3_q2": {
        "correct": 1,
        "exp": "If x_je >= x_jb, the emitter diffuses completely through the base into the collector epilayer, eliminating the neutral base (W_B <= 0) and creating a dead emitter-collector short circuit."
    },
    "planarprocess_l3_q3": {
        "correct": 0,
        "exp": "Self-alignment uses existing structural features (like the polysilicon gate electrode) to block subsequent ion implantations, guaranteeing automatic, exact registration of source/drain junctions to the gate edges."
    },
    "planarprocess_l4_q1": {
        "correct": 0,
        "exp": "For thick oxide films (x >> A), oxidant molecules must diffuse through a long glass network to reach the silicon interface. The diffusion of oxidant through the existing oxide becomes the bottleneck, producing the parabolic law x^2 = B * t."
    },
    "planarprocess_l4_q2": {
        "correct": 0,
        "exp": "Ion implantation provides exact electrical beam current dosimetry (precise dose control), independent energy acceleration (depth control), low-temperature processing, and minimal lateral straggle compared to isotropic thermal diffusion."
    },
    "planarprocess_l4_q3": {
        "correct": 0,
        "exp": "Ion implantation shatters the crystal lattice into an amorphous state. RTA uses ultra-short, high-temperature thermal cycles (seconds to milliseconds) to activate dopants substitutionally and recrystallize the silicon without causing unwanted dopant diffusion."
    },
    "planarprocess_l5_q1": {
        "correct": 0,
        "exp": "Unlike aluminum which readily forms volatile AlCl3 gas under chlorine RIE, copper chlorides have negligible vapor pressure below 200\u00b0C. Therefore, trenches must be etched into the dielectric first and then filled with copper (damascene)."
    },
    "planarprocess_l5_q2": {
        "correct": 0,
        "exp": "Preston's Law states that MRR = K_p * P * V, indicating that removal rate is linearly proportional to the applied downforce polishing pressure P and the relative tangential velocity V of the polishing pad."
    },
    "planarprocess_l5_q3": {
        "correct": 0,
        "exp": "At current densities above 10^5 A/cm^2, high-velocity conduction electrons repeatedly collide with metal lattice ions. The cumulative momentum transfer ('electron wind') pushes metal atoms in the direction of electron flow, causing voids and hillocks."
    },
    "planarprocess_l6_q1": {
        "correct": 0,
        "exp": "At 13.5 nm wavelength, the index of refraction of virtually all materials is extremely close to 1 with strong absorption (extinction coefficient k > 0). No transparent lens material exists, so systems operate under high vacuum using Mo/Si Bragg interference reflectors."
    },
    "planarprocess_l6_q2": {
        "correct": 0,
        "exp": "Because each 13.5 nm EUV photon carries 91.8 eV (14x more energy than 193 nm DUV), an identical exposure dose in mJ/cm^2 contains 14x fewer photons. The Poisson variance (1/sqrt(N)) leads to localized photon starvation and random stochastic patterning failures."
    },
    "planarprocess_l6_q3": {
        "correct": 0,
        "exp": "In ALE, the ion energy (typically 20-40 eV) is chosen to exceed the binding energy of the chemically modified surface layer (e.g., SiClx) while remaining strictly below the physical sputter threshold of pristine Si (~50 eV). Once modified atoms desorb, etching automatically halts."
    },
    "planarprocess_l7_q1": {
        "correct": 0,
        "exp": "In sequential M3D integration, bottom-tier transistors and multiple layers of copper/low-k interconnects are already in place. Subjecting the wafer to typical frontend temperatures (>900\u00b0C) would cause copper migration, barrier breakdown, delamination, and disastrous interconnect degradation."
    },
    "planarprocess_l7_q2": {
        "correct": 0,
        "exp": "Copper has a coefficient of thermal expansion (~17 ppm/K) nearly 30 times higher than SiO2 (~0.5 ppm/K). During annealing at 150-250\u00b0C, the copper expands out of its recessed pocket, exerting intense compressive stress against the opposing copper pad and driving solid-state grain boundary diffusion."
    },
    "planarprocess_l7_q3": {
        "correct": 0,
        "exp": "Direct hybrid bonding eliminates solder microbumps, reducing interconnect pitch from ~25-40 \u00b5m down to < 1 \u00b5m. This scales 3D interconnect density beyond 1,000,000 interconnects/mm^2 while drastically slashing parasitic RC delay and power dissipation."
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
        "title": "Planar Process Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the historic fundamentals of Jean Hoerni's planar invention, silicon dioxide surface passivation, and Robert Noyce's monolithic microchip integration."
    },
    "2": {
        "title": "Planar Lithography & Diffusion Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrating competence in thermal oxidation physics, photoresist chemistry, and high-temperature furnace diffusion profiling."
    },
    "3": {
        "title": "Monolithic Process Architect",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering the architectural sequencing of monolithic planar ICs, junction isolation physics, and sub-micron self-alignment mechanisms."
    },
    "4": {
        "title": "Semiconductor Kinetics & Implantation Physicist",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous mathematical derivation and computational mastery of Deal-Grove thermal kinetics, Pearson ion range physics, and rapid thermal defect annihilation."
    },
    "5": {
        "title": "Master of Advanced Metallization & CMP",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for mastering copper dual damascene electrochemistry, sub-nanometer CMP surface planarization kinetics, and atomic electromigration reliability mechanics."
    },
    "6": {
        "title": "Doctor of Advanced Lithography & Atomic Processing",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in laser-produced plasma EUV optics, stochastic shot-noise mitigation, and sub-monolayer atomic layer etching surface thermodynamics."
    },
    "7": {
        "title": "Distinguished Planar Semiconductor Fabrication Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across 70 years of planar semiconductor evolution: from Jean Hoerni's 1959 oxide passivation and Robert Noyce's monolithic IC to EUV stochastics, atomic layer etching, and monolithic 3D hybrid bonding."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspln' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PLN-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_planarprocess_1() {

                    var tox = parseFloat(document.getElementById('pln1_tox').value);
                    var t_etch = parseFloat(document.getElementById('pln1_etch').value);
                    var etch_rate = 5.0; // nm/s
                    var etched_depth = t_etch * etch_rate;
                    var state = "Under-Etched (Closed)";
                    var undercut = 0;
                    if (etched_depth < tox) {
                        var remain = Math.round(tox - etched_depth);
                        state = "Blocked (" + remain + " nm oxide remaining)";
                        undercut = 0;
                    } else {
                        var overetch = etched_depth - tox;
                        undercut = Math.round(overetch * 0.85);
                        state = "Window Open (Clear Etch)";
                    }
                    var pass = tox >= 150 ? "100% Hermetic Seal" : "Marginal (<150 nm)";
                    document.getElementById('pln1_open').innerText = state;
                    document.getElementById('pln1_undercut').innerText = undercut + " nm";
                    document.getElementById('pln1_passivation').innerText = pass;
                    
}
function updateLab_planarprocess_2() {

                    var T_C = parseFloat(document.getElementById('pln2_temp').value);
                    var t_min = parseFloat(document.getElementById('pln2_time').value);
                    var T_K = T_C + 273.15;
                    var k_B = 8.617e-5;
                    // Arrhenius oxidation rate approx
                    var B = 386 * Math.exp(-2.05 / (k_B * T_K)); // um^2/hr
                    var t_hr = t_min / 60.0;
                    var tox_um = Math.sqrt(B * t_hr);
                    var tox_nm = Math.round(tox_um * 1000);
                    // Dopant diffusion approx (Boron/Phos)
                    var D0 = 0.76; // cm^2/s
                    var Ea = 3.46; // eV
                    var D = D0 * Math.exp(-Ea / (k_B * T_K));
                    var t_sec = t_min * 60.0;
                    var L_diff_um = 2 * Math.sqrt(D * t_sec) * 1e4;
                    var xj = (L_diff_um * 1.8).toFixed(2);
                    var rsh = (500.0 / (Math.sqrt(t_min) * (T_C / 1000.0))).toFixed(1);
                    document.getElementById('pln2_tox').innerText = tox_nm + " nm";
                    document.getElementById('pln2_xj').innerText = xj + " µm";
                    document.getElementById('pln2_rsh').innerText = rsh + " Ω/□";
                    
}
function updateLab_planarprocess_3() {

                    var xjb = parseFloat(document.getElementById('pln3_xj_base').value);
                    var xje = parseFloat(document.getElementById('pln3_xj_emit').value);
                    var wb = xjb - xje;
                    if (wb <= 0.05) {
                        document.getElementById('pln3_wb').innerText = "0.00 µm (SHORT!)";
                        document.getElementById('pln3_beta').innerText = "0 (Emitter-Collector Short)";
                        document.getElementById('pln3_punch').innerText = "FATAL PUNCH-THROUGH";
                    } else {
                        var wb_um = wb.toFixed(2);
                        // Beta scales roughly as (L_n / W_B)^2 or D_n N_E / (D_p N_B W_B)
                        var beta = Math.round(18.0 / (wb * wb));
                        if (beta > 800) beta = 800;
                        var punch = wb < 0.15 ? "High Risk (Punch-through < 5V)" : "Safe (BV > 25V)";
                        document.getElementById('pln3_wb').innerText = wb_um + " µm";
                        document.getElementById('pln3_beta').innerText = beta;
                        document.getElementById('pln3_punch').innerText = punch;
                    }
                    
}
function updateLab_planarprocess_4() {

                    var spec = parseInt(document.getElementById('pln4_species').value);
                    var E = parseFloat(document.getElementById('pln4_energy').value);
                    var phi = parseFloat(document.getElementById('pln4_dose').value) * 1e15;
                    // Empirical range approx for Si
                    var Rp_nm = 0;
                    var dRp_nm = 0;
                    if (spec === 1) { // Boron
                        Rp_nm = 3.5 * Math.pow(E, 0.85);
                        dRp_nm = 1.6 * Math.pow(E, 0.72);
                    } else if (spec === 2) { // Phosphorus
                        Rp_nm = 1.3 * Math.pow(E, 0.98);
                        dRp_nm = 0.55 * Math.pow(E, 0.95);
                    } else { // Arsenic
                        Rp_nm = 0.8 * Math.pow(E, 0.96);
                        dRp_nm = 0.35 * Math.pow(E, 0.94);
                    }
                    var Rp = Math.round(Rp_nm);
                    var dRp = Math.round(dRp_nm);
                    var dRp_cm = dRp * 1e-7;
                    var Np = phi / (Math.sqrt(2 * Math.PI) * dRp_cm);
                    var Np_str = (Np / 1e20).toFixed(2) + " × 10²⁰ cm⁻³";
                    var mob = spec === 1 ? 80 : 150; // cm^2/V-s at high dop
                    var q = 1.602e-19;
                    var rsh = (1.0 / (q * mob * phi)).toFixed(1);
                    document.getElementById('pln4_rp').innerText = Rp + " nm";
                    document.getElementById('pln4_straggle').innerText = dRp + " nm";
                    document.getElementById('pln4_peak').innerText = Np_str;
                    document.getElementById('pln4_rsh').innerText = rsh + " Ω/□";
                    
}
function updateLab_planarprocess_5() {

                    var P = parseFloat(document.getElementById('pln5_press').value);
                    var V = parseFloat(document.getElementById('pln5_vel').value);
                    var t_op = parseFloat(document.getElementById('pln5_time').value);
                    // Preston MRR
                    var Kp = 120; // nm / (min * psi * m/s)
                    var mrr = Math.round(Kp * P * V);
                    // Dishing model approx
                    var dishing = (0.015 * mrr * (t_op / 60.0) * (1 + P * 0.4)).toFixed(1);
                    var erosion = (0.5 * parseFloat(dishing)).toFixed(1);
                    var status = "Optimal (Litho DoF OK)";
                    if (parseFloat(dishing) > 28.0) {
                        status = "Excessive Dishing (Resistance Rise)";
                    } else if (parseFloat(dishing) < 8.0 && t_op < 15) {
                        status = "Under-polished (Cu Residue Shorts!)";
                    }
                    document.getElementById('pln5_mrr').innerText = mrr + " nm/min";
                    document.getElementById('pln5_dishing').innerText = dishing + " nm";
                    document.getElementById('pln5_erosion').innerText = erosion + " nm";
                    document.getElementById('pln5_status').innerText = status;
                    
}
function updateLab_planarprocess_6() {

                    var dose = parseFloat(document.getElementById('pln6_dose').value);
                    var na = parseFloat(document.getElementById('pln6_na').value);
                    var cyc = parseFloat(document.getElementById('pln6_ale_cycles').value);
                    // Rayleigh CD
                    var k1 = 0.32;
                    var cd = (k1 * 13.5 / na).toFixed(1);
                    // Stochastic photon scaling
                    var photons_per_nm2 = (dose * 1e-3 * 1e-4) / (91.8 * 1.602e-19 * 1e-18);
                    var ler = (3.8 / Math.sqrt(photons_per_nm2) * (0.33 / na)).toFixed(2);
                    var stoch_rate = 0;
                    var stoch_str = "";
                    if (dose < 30) {
                        stoch_str = "High Stochastic Failure (Broken lines / shorts!)";
                    } else if (dose < 50) {
                        stoch_str = "1.2 ppb (Acceptable Yield)";
                    } else {
                        stoch_str = "< 0.01 ppb (Ultra-clean Yield, Lower Throughput)";
                    }
                    var depth = (cyc * 0.17).toFixed(1);
                    document.getElementById('pln6_cd').innerText = cd + " nm";
                    document.getElementById('pln6_ler').innerText = ler + " nm";
                    document.getElementById('pln6_stoch').innerText = stoch_str;
                    document.getElementById('pln6_depth').innerText = depth + " nm";
                    
}
function updateLab_planarprocess_7() {

                    var ovl = parseFloat(document.getElementById('pln7_overlay').value);
                    var rec = parseFloat(document.getElementById('pln7_recess').value);
                    var T = parseFloat(document.getElementById('pln7_temp').value);
                    // Stress from expansion
                    var dT = T - 25.0;
                    var stress_MPa = Math.round(0.65 * dT);
                    // Contact resistance approx
                    var ovl_factor = 1.0 / Math.max(0.1, 1.0 - (ovl / 350.0));
                    var rec_factor = rec > 3.5 ? (rec / 2.0) : 1.0;
                    var rc = (0.08 * ovl_factor * rec_factor * (300.0 / T)).toFixed(2);
                    // Yield approx
                    var y = 100.0 - (ovl * 0.002 + Math.abs(rec - 2.0) * 0.04 + (T < 200 ? 0.08 : 0));
                    if (y > 99.99) y = 99.99;
                    var y_str = y.toFixed(3) + "%";
                    var herm = (rec <= 3.0 && ovl <= 120) ? "Pass (Zero Voids)" : "Risk (Interfacial Micro-voids Detected)";
                    document.getElementById('pln7_rc').innerText = rc + " Ω/via";
                    document.getElementById('pln7_stress').innerText = stress_MPa + " MPa";
                    document.getElementById('pln7_yield').innerText = y_str;
                    document.getElementById('pln7_integrity').innerText = herm;
                    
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
    updateLab_planarprocess_1();
    updateLab_planarprocess_2();
    updateLab_planarprocess_3();
    updateLab_planarprocess_4();
    updateLab_planarprocess_5();
    updateLab_planarprocess_6();
    updateLab_planarprocess_7();
    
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
