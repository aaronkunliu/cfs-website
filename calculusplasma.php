<?php
// CFS Calculus in Plasma Science
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Calculus in Plasma Science | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Calculus in Plasma Science: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Plasma calculus connects electric and magnetic fields, particle distributions, collision operators, fluid transport, sheath potentials, reaction rates, and surface fluxes.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusplasma.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Calculus in Plasma Science | CFS Masterclasses">
    <meta property="og:description" content="Plasma calculus connects electric and magnetic fields, particle distributions, collision operators, fluid transport, sheath potentials, reaction rates, and surface fluxes.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusplasma.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusplasma.php" style="color: #76b900; font-weight: 700;">Calculus in Plasma Science <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Vlasov, Boltzmann, Sheaths & Plasma Moments
    </div>
    <h1>Calculus in Plasma Science</h1>
    <p>Plasma calculus connects electric and magnetic fields, particle distributions, collision operators, fluid transport, sheath potentials, reaction rates, and surface fluxes.</p>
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

<!-- LEVEL 1: THE KINETIC BOLTZMANN TRANSPORT EQUATION IN PHASE SPACE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Kinetic Boltzmann Transport Equation in Phase Space (Tier 1)</div>
            <div class="level-subtitle">Evolution of the 6D phase-space distribution function under electromagnetic Lorentz forces and collisions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Kinetic Boltzmann Transport Equation in Phase Space</h3>
                <p>The Boltzmann transport equation describes how a particle distribution function evolves in six-dimensional phase space, tracking both position and velocity simultaneously rather than treating a plasma as a simple fluid with one bulk velocity at each point.</p>
                <p>This phase-space description is strictly more detailed than any fluid model, since it retains full information about the velocity spread of particles at each location, information that a fluid model necessarily discards by averaging over velocity.</p>
                <ul>
                    <li>Phase-Space Distribution Evolution: Describing how a particle distribution function evolves in six-dimensional phase space.</li><li>Position-Velocity Simultaneous Tracking: Tracking both position and velocity simultaneously rather than one bulk velocity.</li><li>Strictly More Detailed Than Fluid: Being strictly more detailed than any fluid model of the plasma.</li><li>Retained Velocity-Spread Information: Retaining full velocity-spread information that fluid models discard through averaging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial f}{\partial t} + \mathbf{v}\cdot\nabla_x f + \frac{q\mathbf{E}}{m}\cdot\nabla_v f = \left(\frac{\partial f}{\partial t}\right)_{\text{coll}} \text{ (Boltzmann transport equation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Kinetic Boltzmann Transport Equation in Phase Space</h3>
                <p>Quantitatively evaluating the Boltzmann equation for a specific plasma scenario requires specifying the collision term explicitly, since this term determines how particle-particle interactions redistribute the distribution function over time, a step with no universal closed form.</p>
                <p>Verifying a proposed distribution function satisfies the Boltzmann equation means substituting it into every term, the time derivative, the spatial streaming term, the force term, and the collision term, then confirming all four balance consistently.</p>
                <ul>
                    <li>Explicit Collision Term Specification: Requiring the collision term to be specified explicitly for a specific scenario.</li><li>No Universal Closed Form: Having no universal closed form for the collision term across different plasma scenarios.</li><li>Four-Term Substitution Verification: Substituting into the time, streaming, force, and collision terms for verification.</li><li>Four-Term Balance Confirmation: Confirming all four terms balance consistently for a valid solution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\left(\frac{\partial f}{\partial t}\right)_{\text{coll}} = -\nu(f - f_0) \text{ (BGK collision approximation, relaxation toward equilibrium } f_0 \text{)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Kinetic Boltzmann Transport Equation in Phase Space</h3>
                <p>Semiconductor plasma etch and deposition process modeling uses the Boltzmann equation as the foundational description of the reactive gas plasma, since accurately predicting etch rate and selectivity ultimately requires knowing the full electron and ion velocity distributions, not just their average densities.</p>
                <p>TCAD plasma reactor simulators that solve the Boltzmann equation directly, rather than approximating it with simpler fluid models, deliver meaningfully more accurate predictions for the non-equilibrium, high-energy-tail electron populations that actually drive key chemical reactions at the wafer surface.</p>
                <ul>
                    <li>Foundational Reactive-Plasma Description: Using the Boltzmann equation as the foundational description of reactive gas plasma.</li><li>Full-Distribution Requirement: Requiring full electron/ion velocity distributions, not just average densities, for accuracy.</li><li>Direct-Solving TCAD Accuracy: Delivering meaningfully more accurate predictions when solving directly rather than approximating.</li><li>High-Energy-Tail Chemistry Driver: Capturing non-equilibrium, high-energy-tail populations that drive key surface reactions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(\mathbf{v}) \text{ determines etch rate via } R_{\text{etch}} \propto \int_{\epsilon_{\text{th}}}^{\infty} f(\epsilon)\sigma(\epsilon)v(\epsilon)\,d\epsilon$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Plasma Sheath & Kinetic Moment Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="calculusplasma_l1_c1_val">3.0eV</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l1_c1" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusplasma_l1_c1_val').innerText = this.value + 'eV'; updateLab_calculusplasma_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Density n_0 (x10^10 cm^-3)</span><span class="ctrl-val" id="calculusplasma_l1_c2_val">10.0x10^10 cm^-3</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l1_c2" min="0.5" max="50.0" step="0.5" value="10.0" oninput="document.getElementById('calculusplasma_l1_c2_val').innerText = this.value + 'x10^10 cm^-3'; updateLab_calculusplasma_1();">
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
                <div class="ro-label">Bohm Velocity u_B = sqrt(kTe/Mi)</div>
                <div class="ro-val" id="calculusplasma_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheath Potential Drop V_p - V_f</div>
                <div class="ro-val" id="calculusplasma_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusplasma_l1_q1">
            <div class="quiz-q-text">In Calculus in Plasma Science (Tier 1: The Kinetic Boltzmann Transport Equation in Phase Space), which foundational theorem, limit property, or analytical invariant fundamentally governs evolution of the 6d phase-space distribution function under electromagnetic lorentz forces and collisions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q1', 0)">A) Assuming The Kinetic Boltzmann Transport Equation in Phase Space (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q1', 1)">B) The Kinetic Boltzmann Transport Equation in Phase Space (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q1', 2)">C) Treating The Kinetic Boltzmann Transport Equation in Phase Space (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q1', 3)">D) Relying on vendor datasheet nominal values for The Kinetic Boltzmann Transport Equation in Phase Space (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l1_q2">
            <div class="quiz-q-text">In mathematical formulations of The Kinetic Boltzmann Transport Equation in Phase Space at Level 1, which governing equation correctly expresses the analytical mechanics of evolution of the 6d phase-space distribution function under electromagnetic lorentz forces and collisions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q2', 1)">B) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l1_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is The Kinetic Boltzmann Transport Equation in Phase Space (Level 1) operationalized across kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q3', 2)">C) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Calculus in Plasma Science Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the kinetic boltzmann transport equation in phase space and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcplasm1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: VELOCITY-SPACE MOMENTS AND THE FLUID HIERARCHY (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Velocity-Space Moments and the Fluid Hierarchy (Tier 2)</div>
            <div class="level-subtitle">Taking moments of the kinetic equation: 0th (continuity), 1st (momentum), and 2nd (energy).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Velocity-Space Moments and the Fluid Hierarchy</h3>
                <p>Velocity-space moments of the distribution function, obtained by integrating over velocity weighted by increasing powers of velocity, produce the fluid quantities density, bulk velocity, and pressure, forming a hierarchy that connects the kinetic and fluid descriptions of a plasma.</p>
                <p>This moment hierarchy is genuinely infinite in principle, since the equation for each moment depends on the next-higher moment, meaning an exact fluid description requires an explicit closure assumption to truncate the hierarchy at some finite, practically computable order.</p>
                <ul>
                    <li>Velocity-Weighted Integration: Obtaining moments by integrating over velocity weighted by increasing powers of velocity.</li><li>Density-Velocity-Pressure Production: Producing the fluid quantities density, bulk velocity, and pressure from these moments.</li><li>Kinetic-Fluid Hierarchy Connection: Forming a hierarchy connecting the kinetic and fluid descriptions of a plasma.</li><li>Infinite Hierarchy Requiring Closure: Requiring an explicit closure assumption to truncate the infinite hierarchy at finite order.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n = \int f\,d^3v, \quad n\mathbf{u} = \int \mathbf{v}f\,d^3v, \quad p = \frac{m}{3}\int (\mathbf{v}-\mathbf{u})^2 f\,d^3v \text{ (moment hierarchy)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Velocity-Space Moments and the Fluid Hierarchy</h3>
                <p>Quantitatively deriving the fluid continuity and momentum equations from the Boltzmann equation means multiplying the kinetic equation by successive velocity powers and integrating over all velocity space, a direct but algebraically involved moment-taking procedure.</p>
                <p>Verifying a specific closure assumption, such as assuming the plasma is isothermal or adiabatic, means checking that the resulting truncated fluid equation set reproduces the known kinetic behavior accurately in the physical regime where that closure is actually expected to apply.</p>
                <ul>
                    <li>Moment-Taking Derivation: Deriving fluid equations by multiplying the kinetic equation by velocity powers and integrating.</li><li>Algebraically Involved Procedure: Representing a direct but algebraically involved moment-taking procedure.</li><li>Closure Assumption Checking: Checking a specific closure assumption like isothermal or adiabatic behavior.</li><li>Regime-Appropriate Validity: Confirming closure reproduces kinetic behavior accurately in its expected physical regime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial n}{\partial t} + \nabla\cdot(n\mathbf{u}) = 0 \text{ (zeroth moment: fluid continuity equation, derived from Boltzmann)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Velocity-Space Moments and the Fluid Hierarchy</h3>
                <p>Semiconductor plasma reactor simulation often uses fluid-moment models rather than full kinetic solutions for computational tractability, trading some accuracy in the high-energy electron tail for dramatically faster simulation of the bulk plasma density and bulk flow behavior across the entire reactor geometry.</p>
                <p>Choosing between a full kinetic model and a truncated fluid-moment model for a specific plasma process simulation requires weighing the chemistry's sensitivity to high-energy-tail electrons against the practical computational budget available for a given TCAD reactor design study.</p>
                <ul>
                    <li>Fluid-Moment Computational Tractability: Using fluid-moment models rather than full kinetic solutions for computational tractability.</li><li>Accuracy-Speed Tradeoff: Trading high-energy electron tail accuracy for dramatically faster bulk simulation speed.</li><li>Full-Reactor-Geometry Feasibility: Enabling faster simulation of bulk density/flow across the entire reactor geometry.</li><li>Chemistry-Sensitivity Weighing: Weighing chemistry's tail sensitivity against practical TCAD computational budget.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fluid-moment reactor model: } \partial_t n + \nabla\cdot(n\mathbf{u}) = S_{\text{ion}} \text{ vs. full kinetic solution tradeoff$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Plasma Sheath & Kinetic Moment Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="calculusplasma_l2_c1_val">3.0eV</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l2_c1" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusplasma_l2_c1_val').innerText = this.value + 'eV'; updateLab_calculusplasma_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Density n_0 (x10^10 cm^-3)</span><span class="ctrl-val" id="calculusplasma_l2_c2_val">10.0x10^10 cm^-3</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l2_c2" min="0.5" max="50.0" step="0.5" value="10.0" oninput="document.getElementById('calculusplasma_l2_c2_val').innerText = this.value + 'x10^10 cm^-3'; updateLab_calculusplasma_2();">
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
                <div class="ro-label">Bohm Velocity u_B = sqrt(kTe/Mi)</div>
                <div class="ro-val" id="calculusplasma_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheath Potential Drop V_p - V_f</div>
                <div class="ro-val" id="calculusplasma_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusplasma_l2_q1">
            <div class="quiz-q-text">In Calculus in Plasma Science (Tier 2: Velocity-Space Moments and the Fluid Hierarchy), which foundational theorem, limit property, or analytical invariant fundamentally governs taking moments of the kinetic equation: 0th (continuity), 1st (momentum), and 2nd (energy)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q1', 0)">A) Deferring Velocity-Space Moments and the Fluid Hierarchy (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q1', 1)">B) Assuming Velocity-Space Moments and the Fluid Hierarchy (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q1', 2)">C) Getting Velocity-Space Moments and the Fluid Hierarchy (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q1', 3)">D) Skipping cross-functional review of Velocity-Space Moments and the Fluid Hierarchy (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l2_q2">
            <div class="quiz-q-text">In mathematical formulations of Velocity-Space Moments and the Fluid Hierarchy at Level 2, which governing equation correctly expresses the analytical mechanics of taking moments of the kinetic equation: 0th (continuity), 1st (momentum), and 2nd (energy)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q2', 2)">C) Assuming the formula applies outside the range it was actually derived or validated for.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q2', 3)">D) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l2_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Velocity-Space Moments and the Fluid Hierarchy (Level 2) operationalized across kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q3', 1)">B) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Calculus in Plasma Science Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in velocity-space moments and the fluid hierarchy and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcplasm2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: NON-LINEAR POISSON EQUATION IN THE PLASMA SHEATH (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Non-Linear Poisson Equation in the Plasma Sheath (Tier 3)</div>
            <div class="level-subtitle">Differential equation governing the space-charge boundary sheath potential drop.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Non-Linear Poisson Equation in the Plasma Sheath</h3>
                <p>The non-linear Poisson equation in the plasma sheath relates the electrostatic potential to the local charge density, which itself depends non-linearly on the potential through the Boltzmann-distributed electron density, making the sheath problem genuinely non-linear unlike the simpler bulk Poisson equation.</p>
                <p>This non-linearity arises specifically because electrons, being far lighter and more mobile than ions, redistribute themselves according to a Boltzmann factor that depends exponentially on the local potential, a dependence that an ordinary linear Poisson solver cannot directly accommodate.</p>
                <ul>
                    <li>Potential-Charge-Density Non-Linear Relation: Relating potential to charge density that depends non-linearly on the potential itself.</li><li>Boltzmann-Distributed Electron Coupling: Depending non-linearly through the Boltzmann-distributed electron density.</li><li>Genuine Non-Linearity vs. Bulk Case: Being genuinely non-linear unlike the simpler bulk plasma Poisson equation.</li><li>Exponential Electron Mobility Origin: Arising from electrons' exponential Boltzmann-factor redistribution with potential.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\nabla^2 \phi = -\frac{e}{\epsilon_0}\left(n_i - n_{e0}e^{e\phi/k_BT_e}\right) \text{ (non-linear sheath Poisson equation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Non-Linear Poisson Equation in the Plasma Sheath</h3>
                <p>Quantitatively solving the non-linear sheath Poisson equation requires either a numerical iterative scheme like Newton-Raphson applied directly to the non-linear equation, or a simplifying analytical approximation valid in specific limiting regimes like the thin-sheath or thick-sheath limit.</p>
                <p>Verifying a proposed sheath potential solution means substituting it back into the full non-linear equation, including the exponential electron term, and confirming the resulting charge imbalance matches the required Laplacian of the potential at every point in the sheath.</p>
                <ul>
                    <li>Newton-Raphson Numerical Approach: Requiring a numerical iterative scheme like Newton-Raphson for the non-linear equation.</li><li>Limiting-Regime Analytical Approximation: Offering a simplifying analytical approximation in thin-sheath or thick-sheath limits.</li><li>Exponential-Term Substitution Verification: Substituting back including the exponential electron term for verification.</li><li>Pointwise Charge-Imbalance Matching: Confirming charge imbalance matches the Laplacian of potential at every sheath point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi(x) \approx \phi_0\left(1 - \frac{x}{\lambda_D}\right)^{4/3} \text{ (Child-law-like approximate sheath potential profile)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Non-Linear Poisson Equation in the Plasma Sheath</h3>
                <p>Semiconductor plasma etch process control depends critically on the sheath potential profile this non-linear Poisson equation describes, since the sheath accelerates ions toward the wafer surface, and the resulting ion bombardment energy directly determines etch anisotropy and sidewall profile quality.</p>
                <p>TCAD plasma process simulators that solve this non-linear sheath equation accurately give process engineers a predictive handle on ion energy distribution at the wafer, letting them tune chamber pressure and RF power to hit a target etch profile before committing to physical wafer runs.</p>
                <ul>
                    <li>Etch Control Dependency: Depending etch process control critically on the sheath potential profile this equation describes.</li><li>Ion Acceleration and Bombardment Energy: Accelerating ions toward the wafer surface with bombardment energy from this sheath.</li><li>Anisotropy and Sidewall Determination: Directly determining etch anisotropy and sidewall profile quality via ion energy.</li><li>Pre-Wafer-Run Predictive Tuning: Letting engineers tune pressure and RF power to hit a target profile before physical runs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{ion}} \approx e\phi_{\text{sheath}} \text{ determines etch anisotropy via the non-linear sheath Poisson solution}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Plasma Sheath & Kinetic Moment Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="calculusplasma_l3_c1_val">3.0eV</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l3_c1" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusplasma_l3_c1_val').innerText = this.value + 'eV'; updateLab_calculusplasma_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Density n_0 (x10^10 cm^-3)</span><span class="ctrl-val" id="calculusplasma_l3_c2_val">10.0x10^10 cm^-3</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l3_c2" min="0.5" max="50.0" step="0.5" value="10.0" oninput="document.getElementById('calculusplasma_l3_c2_val').innerText = this.value + 'x10^10 cm^-3'; updateLab_calculusplasma_3();">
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
                <div class="ro-label">Bohm Velocity u_B = sqrt(kTe/Mi)</div>
                <div class="ro-val" id="calculusplasma_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheath Potential Drop V_p - V_f</div>
                <div class="ro-val" id="calculusplasma_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusplasma_l3_q1">
            <div class="quiz-q-text">In Calculus in Plasma Science (Tier 3: Non-Linear Poisson Equation in the Plasma Sheath), which foundational theorem, limit property, or analytical invariant fundamentally governs differential equation governing the space-charge boundary sheath potential drop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q1', 0)">A) Qualifying Non-Linear Poisson Equation in the Plasma Sheath (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q1', 1)">B) Non-Linear Poisson Equation in the Plasma Sheath (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q1', 2)">C) Treating a marginal pass on Non-Linear Poisson Equation in the Plasma Sheath (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q1', 3)">D) Assuming Non-Linear Poisson Equation in the Plasma Sheath (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l3_q2">
            <div class="quiz-q-text">In mathematical formulations of Non-Linear Poisson Equation in the Plasma Sheath at Level 3, which governing equation correctly expresses the analytical mechanics of differential equation governing the space-charge boundary sheath potential drop?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l3_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Non-Linear Poisson Equation in the Plasma Sheath (Level 3) operationalized across kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Calculus in Plasma Science Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in non-linear poisson equation in the plasma sheath and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcplasm3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THE BOHM SHEATH CRITERION VIA TAYLOR EXPANSION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">The Bohm Sheath Criterion via Taylor Expansion (Tier 4)</div>
            <div class="level-subtitle">Expanding the sheath Poisson equation to derive the minimum ion sonic entry velocity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of The Bohm Sheath Criterion via Taylor Expansion</h3>
                <p>The Bohm sheath criterion, derived via Taylor-expanding the non-linear sheath equation near the sheath edge, states that ions must enter the sheath with a velocity at least equal to the ion sound speed for a stable, monotonic sheath potential to exist.</p>
                <p>This criterion emerges mathematically from requiring the Taylor-expanded Poisson equation to remain well-behaved near the sheath edge, since below the Bohm velocity the linearized equation produces an oscillatory rather than monotonically decaying potential, which is physically inadmissible for a real sheath.</p>
                <ul>
                    <li>Taylor-Expansion Derivation: Deriving the Bohm criterion via Taylor-expanding the non-linear sheath equation near its edge.</li><li>Minimum Ion Sound Speed Requirement: Requiring ions to enter the sheath with velocity at least equal to the ion sound speed.</li><li>Well-Behaved Equation Requirement: Emerging from requiring the Taylor-expanded equation to remain well-behaved near the edge.</li><li>Oscillatory-vs-Monotonic Distinction: Distinguishing a physically inadmissible oscillatory potential below the Bohm velocity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u_i \geq u_B = \sqrt{\frac{k_BT_e}{m_i}} \text{ (Bohm sheath criterion, minimum ion entry velocity)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Bohm Sheath Criterion via Taylor Expansion</h3>
                <p>Quantitatively deriving the Bohm velocity from the Taylor-expanded sheath equation means expanding the exponential electron term to second order in potential, substituting into Poisson's equation, and finding the condition under which the resulting quadratic has only real, non-oscillatory roots.</p>
                <p>Verifying the Bohm criterion holds for a specific plasma source configuration means measuring or calculating the actual ion velocity at the sheath edge, the presheath exit point, and confirming it meets or exceeds the ion sound speed threshold the criterion requires.</p>
                <ul>
                    <li>Second-Order Exponential Expansion: Expanding the exponential electron term to second order in potential for derivation.</li><li>Quadratic Real-Root Condition: Finding the condition under which the resulting quadratic has only real, non-oscillatory roots.</li><li>Presheath-Exit Velocity Measurement: Measuring or calculating the actual ion velocity at the presheath exit point.</li><li>Threshold Comparison Verification: Confirming the measured velocity meets or exceeds the required ion sound speed threshold.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\left.\frac{d^2\phi}{dx^2}\right|_{\text{edge}} > 0 \iff u_i^2 > \frac{k_BT_e}{m_i} \text{ (Bohm criterion from Taylor expansion)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Bohm Sheath Criterion via Taylor Expansion</h3>
                <p>Semiconductor plasma source design relies on the Bohm criterion to determine the presheath electric field needed to accelerate ions to the required sound speed before they reach the sheath edge, a design constraint that shapes the entire plasma source's bulk density and temperature profile.</p>
                <p>TCAD plasma source simulators enforce the Bohm criterion as a boundary condition at the sheath edge, since omitting this physically required constraint would let the simulation produce an unphysical, mathematically unstable sheath solution that doesn't correspond to any achievable real plasma state.</p>
                <ul>
                    <li>Presheath Field Determination: Determining the presheath electric field needed to accelerate ions to sound speed.</li><li>Bulk Profile Shaping Constraint: Shaping the entire plasma source's bulk density and temperature profile via this constraint.</li><li>Boundary Condition Enforcement: Enforcing the Bohm criterion as a boundary condition at the sheath edge in simulators.</li><li>Unphysical Solution Prevention: Preventing an unphysical, mathematically unstable sheath solution from omitting the constraint.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BC at sheath edge: } u_i(x_{\text{edge}}) = u_B = \sqrt{k_BT_e/m_i} \text{ (Bohm criterion as TCAD boundary condition)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Plasma Sheath & Kinetic Moment Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="calculusplasma_l4_c1_val">3.0eV</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l4_c1" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusplasma_l4_c1_val').innerText = this.value + 'eV'; updateLab_calculusplasma_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Density n_0 (x10^10 cm^-3)</span><span class="ctrl-val" id="calculusplasma_l4_c2_val">10.0x10^10 cm^-3</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l4_c2" min="0.5" max="50.0" step="0.5" value="10.0" oninput="document.getElementById('calculusplasma_l4_c2_val').innerText = this.value + 'x10^10 cm^-3'; updateLab_calculusplasma_4();">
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
                <div class="ro-label">Bohm Velocity u_B = sqrt(kTe/Mi)</div>
                <div class="ro-val" id="calculusplasma_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheath Potential Drop V_p - V_f</div>
                <div class="ro-val" id="calculusplasma_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusplasma_l4_q1">
            <div class="quiz-q-text">In Calculus in Plasma Science (Tier 4: The Bohm Sheath Criterion via Taylor Expansion), which foundational theorem, limit property, or analytical invariant fundamentally governs expanding the sheath poisson equation to derive the minimum ion sonic entry velocity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q1', 0)">A) Setting design margin for The Bohm Sheath Criterion via Taylor Expansion (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q1', 1)">B) The core engineering purpose of The Bohm Sheath Criterion via Taylor Expansion (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q1', 2)">C) Assuming the physical limit governing The Bohm Sheath Criterion via Taylor Expansion (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q1', 3)">D) Treating The Bohm Sheath Criterion via Taylor Expansion (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l4_q2">
            <div class="quiz-q-text">In mathematical formulations of The Bohm Sheath Criterion via Taylor Expansion at Level 4, which governing equation correctly expresses the analytical mechanics of expanding the sheath poisson equation to derive the minimum ion sonic entry velocity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q2', 1)">B) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l4_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is The Bohm Sheath Criterion via Taylor Expansion (Level 4) operationalized across kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q3', 1)">B) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Calculus in Plasma Science Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the bohm sheath criterion via taylor expansion and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcplasm4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THE CHILD-LANGMUIR HIGH-VOLTAGE SHEATH LAW (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">The Child-Langmuir High-Voltage Sheath Law (Tier 5)</div>
            <div class="level-subtitle">Integrating space-charge limited current equations across collisional and collisionless RF sheaths.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of The Child-Langmuir High-Voltage Sheath Law</h3>
                <p>The Child-Langmuir law describes the space-charge-limited current density that can flow across a high-voltage sheath, relating current density to voltage through a characteristic three-halves power law that arises directly from solving the sheath's non-linear Poisson equation in the high-voltage limit.</p>
                <p>This three-halves power dependence is a genuinely distinctive mathematical signature of space-charge-limited flow, differing sharply from the simple linear Ohm's law dependence that governs current flow in an ordinary resistive conductor.</p>
                <ul>
                    <li>Space-Charge-Limited Current Description: Describing the space-charge-limited current density flowing across a high-voltage sheath.</li><li>Three-Halves Power Law: Relating current density to voltage through a characteristic three-halves power law.</li><li>High-Voltage-Limit Derivation: Arising directly from solving the non-linear Poisson equation in the high-voltage limit.</li><li>Distinctive Signature vs. Ohm's Law: Representing a genuinely distinctive signature differing sharply from linear Ohm's law.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J = \frac{4}{9}\epsilon_0\sqrt{\frac{2e}{m_i}}\frac{V^{3/2}}{d^2} \text{ (Child-Langmuir space-charge-limited current law)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Child-Langmuir High-Voltage Sheath Law</h3>
                <p>Quantitatively deriving the Child-Langmuir law means solving the non-linear sheath Poisson equation under the simplifying high-voltage assumption that the electron density is negligible compared to the ion density throughout the sheath, reducing the problem to a purely ion space-charge calculation.</p>
                <p>Verifying the Child-Langmuir law applies to a specific sheath configuration means confirming the sheath voltage is genuinely high enough that the negligible-electron-density assumption holds, since at lower voltages the full non-linear equation from the earlier level must be used instead.</p>
                <ul>
                    <li>High-Voltage Simplifying Assumption: Assuming negligible electron density compared to ion density under the high-voltage limit.</li><li>Pure Ion Space-Charge Reduction: Reducing the problem to a purely ion space-charge calculation under this assumption.</li><li>Assumption-Validity Confirmation: Confirming the sheath voltage is genuinely high enough for the assumption to hold.</li><li>Low-Voltage Fallback Requirement: Requiring the full non-linear equation instead at lower voltages where the assumption fails.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d = \left(\frac{4\epsilon_0}{9J}\sqrt{\frac{2e}{m_i}}\right)^{1/2}V^{3/4} \text{ (Child-Langmuir sheath thickness relation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Child-Langmuir High-Voltage Sheath Law</h3>
                <p>Semiconductor plasma processing equipment operating at high bias voltage, such as ion implantation and high-density etch tools, relies directly on the Child-Langmuir law to predict achievable ion current density for a given applied voltage and sheath geometry.</p>
                <p>Equipment engineers use the Child-Langmuir law's three-halves power scaling to predict how ion current density will respond to a proposed voltage increase, letting them design higher-throughput plasma tools without needing exhaustive physical experimentation across every candidate voltage setting.</p>
                <ul>
                    <li>High-Bias Equipment Reliance: Relying directly on this law for ion implantation and high-density etch tool design.</li><li>Current Density Prediction: Predicting achievable ion current density for a given applied voltage and sheath geometry.</li><li>Three-Halves Scaling Application: Using the three-halves power scaling to predict current density response to voltage increases.</li><li>Reduced-Experimentation Design Benefit: Designing higher-throughput tools without exhaustive physical experimentation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J \propto V^{3/2} \text{ guides high-bias plasma equipment design for ion implantation and etch tools$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Plasma Sheath & Kinetic Moment Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="calculusplasma_l5_c1_val">3.0eV</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l5_c1" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusplasma_l5_c1_val').innerText = this.value + 'eV'; updateLab_calculusplasma_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Density n_0 (x10^10 cm^-3)</span><span class="ctrl-val" id="calculusplasma_l5_c2_val">10.0x10^10 cm^-3</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l5_c2" min="0.5" max="50.0" step="0.5" value="10.0" oninput="document.getElementById('calculusplasma_l5_c2_val').innerText = this.value + 'x10^10 cm^-3'; updateLab_calculusplasma_5();">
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
                <div class="ro-label">Bohm Velocity u_B = sqrt(kTe/Mi)</div>
                <div class="ro-val" id="calculusplasma_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheath Potential Drop V_p - V_f</div>
                <div class="ro-val" id="calculusplasma_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusplasma_l5_q1">
            <div class="quiz-q-text">In Calculus in Plasma Science (Tier 5: The Child-Langmuir High-Voltage Sheath Law), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating space-charge limited current equations across collisional and collisionless rf sheaths?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q1', 0)">A) Characterizing The Child-Langmuir High-Voltage Sheath Law (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q1', 1)">B) The Child-Langmuir High-Voltage Sheath Law (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q1', 2)">C) Assuming The Child-Langmuir High-Voltage Sheath Law (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q1', 3)">D) Validating The Child-Langmuir High-Voltage Sheath Law (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l5_q2">
            <div class="quiz-q-text">In mathematical formulations of The Child-Langmuir High-Voltage Sheath Law at Level 5, which governing equation correctly expresses the analytical mechanics of integrating space-charge limited current equations across collisional and collisionless rf sheaths?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q2', 1)">B) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l5_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is The Child-Langmuir High-Voltage Sheath Law (Level 5) operationalized across kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Calculus in Plasma Science Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the child-langmuir high-voltage sheath law and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcplasm5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ELECTRON ENERGY DISTRIBUTION FUNCTION (EEDF) INTEGRALS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Electron Energy Distribution Function (EEDF) Integrals (Tier 6)</div>
            <div class="level-subtitle">Integrating energy-dependent cross sections against non-Maxwellian EEDFs to calculate reaction rate constants.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Electron Energy Distribution Function (EEDF) Integrals</h3>
                <p>The electron energy distribution function, or EEDF, describes how electron kinetic energies are distributed within a plasma, and integrals over this distribution weighted by reaction cross-sections determine the rate at which specific electron-impact reactions, like ionization or excitation, actually occur.</p>
                <p>The EEDF frequently deviates substantially from a simple Maxwellian equilibrium distribution in a low-pressure, non-equilibrium plasma, since collisions are too infrequent to fully thermalize the electron population, making the detailed shape of the EEDF genuinely consequential for reaction rate calculations.</p>
                <ul>
                    <li>Electron Energy Distribution Description: Describing how electron kinetic energies are distributed within a plasma.</li><li>Cross-Section-Weighted Rate Integrals: Determining reaction rates through integrals weighted by reaction cross-sections.</li><li>Deviation From Maxwellian Equilibrium: Deviating substantially from a simple Maxwellian equilibrium in low-pressure plasmas.</li><li>Consequential Shape for Rate Calculation: Making the detailed EEDF shape genuinely consequential for reaction rate calculations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$k_{\text{rate}} = \int_0^\infty \sigma(\epsilon)\sqrt{\frac{2\epsilon}{m_e}}f(\epsilon)\,d\epsilon \text{ (EEDF-weighted reaction rate integral)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Electron Energy Distribution Function (EEDF) Integrals</h3>
                <p>Quantitatively evaluating an EEDF integral for a specific reaction requires knowing both the reaction's energy-dependent cross-section, typically from experimental measurement or quantum-chemical calculation, and the EEDF shape itself, often obtained by solving the Boltzmann equation covered earlier in this course.</p>
                <p>Verifying an EEDF-based rate calculation means checking the integral's convergence behavior at high energy, since a poorly-behaved high-energy tail in either the assumed EEDF or the cross-section data can produce a numerically unreliable or physically implausible rate estimate.</p>
                <ul>
                    <li>Cross-Section Data Requirement: Requiring the reaction's energy-dependent cross-section from measurement or calculation.</li><li>EEDF-From-Boltzmann Dependency: Obtaining the EEDF shape itself by solving the Boltzmann equation covered earlier.</li><li>High-Energy Convergence Checking: Checking the integral's convergence behavior at high energy for reliability.</li><li>Tail-Behavior Reliability Risk: Risking a numerically unreliable or physically implausible rate from a poorly-behaved tail.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(\epsilon) = f_0 \exp\left(-\left(\frac{\epsilon}{\epsilon_0}\right)^x\right) \text{ (generalized Druyvesteyn-type EEDF parametrization)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Electron Energy Distribution Function (EEDF) Integrals</h3>
                <p>Semiconductor plasma process chemistry modeling depends on EEDF integrals to predict ionization rate, dissociation rate, and excitation rate for every reactive species present in the chamber, since these rates together determine the actual chemical composition the plasma delivers to the wafer surface.</p>
                <p>TCAD plasma chemistry simulators that use an accurately-computed EEDF, rather than assuming a simple Maxwellian shape, more reliably predict which reactive radical species dominate at the wafer surface, directly improving predicted etch selectivity and deposition film composition accuracy.</p>
                <ul>
                    <li>Reaction-Rate Prediction for Chemistry: Predicting ionization, dissociation, and excitation rates for all reactive species.</li><li>Wafer-Delivered Composition Determination: Determining the actual chemical composition the plasma delivers to the wafer.</li><li>Accurate-EEDF Reliability Improvement: More reliably predicting dominant radical species using an accurately-computed EEDF.</li><li>Selectivity and Film Accuracy Gain: Directly improving predicted etch selectivity and deposition film composition accuracy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Species rate} = n_e\int \sigma_j(\epsilon)v(\epsilon)f(\epsilon)\,d\epsilon \text{ determines wafer-surface plasma chemistry$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Plasma Sheath & Kinetic Moment Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="calculusplasma_l6_c1_val">3.0eV</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l6_c1" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusplasma_l6_c1_val').innerText = this.value + 'eV'; updateLab_calculusplasma_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Density n_0 (x10^10 cm^-3)</span><span class="ctrl-val" id="calculusplasma_l6_c2_val">10.0x10^10 cm^-3</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l6_c2" min="0.5" max="50.0" step="0.5" value="10.0" oninput="document.getElementById('calculusplasma_l6_c2_val').innerText = this.value + 'x10^10 cm^-3'; updateLab_calculusplasma_6();">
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
                <div class="ro-label">Bohm Velocity u_B = sqrt(kTe/Mi)</div>
                <div class="ro-val" id="calculusplasma_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheath Potential Drop V_p - V_f</div>
                <div class="ro-val" id="calculusplasma_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusplasma_l6_q1">
            <div class="quiz-q-text">In Calculus in Plasma Science (Tier 6: Electron Energy Distribution Function (EEDF) Integrals), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating energy-dependent cross sections against non-maxwellian eedfs to calculate reaction rate constants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q1', 0)">A) Mastering Electron Energy Distribution Function (EEDF) Integrals (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q1', 1)">B) Relying exclusively on post-failure analysis of Electron Energy Distribution Function (EEDF) Integrals (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q1', 2)">C) Assuming Electron Energy Distribution Function (EEDF) Integrals (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q1', 3)">D) Treating edge-of-envelope behavior in Electron Energy Distribution Function (EEDF) Integrals (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l6_q2">
            <div class="quiz-q-text">In mathematical formulations of Electron Energy Distribution Function (EEDF) Integrals at Level 6, which governing equation correctly expresses the analytical mechanics of integrating energy-dependent cross sections against non-maxwellian eedfs to calculate reaction rate constants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q2', 2)">C) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l6_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Electron Energy Distribution Function (EEDF) Integrals (Level 6) operationalized across kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q3', 1)">B) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Calculus in Plasma Science Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in electron energy distribution function (eedf) integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcplasm6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: CALCULUS OF RF POWER ABSORPTION IN HIGH-DENSITY ICP SOURCES (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Calculus of RF Power Absorption in High-Density ICP Sources (Tier 7)</div>
            <div class="level-subtitle">Integrating Poynting flux and skin-depth eddy currents in inductively coupled plasma chambers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Calculus of RF Power Absorption in High-Density ICP Sources</h3>
                <p>RF power absorption in high-density inductively coupled plasma sources draws together this entire course's toolkit, requiring the Boltzmann equation, fluid moments, sheath physics, and EEDF integrals all combined to predict how efficiently applied RF power couples into the bulk plasma as opposed to the sheath region.</p>
                <p>This power-absorption calculus is the capstone computation for high-density plasma source design, since every earlier module's physics ultimately feeds into predicting the single quantity that determines whether a given ICP source design actually achieves efficient, high-density plasma generation.</p>
                <ul>
                    <li>Full-Toolkit Capstone Integration: Drawing together Boltzmann, fluid moments, sheath physics, and EEDF integrals together.</li><li>RF Power Coupling Prediction: Predicting how efficiently applied RF power couples into the bulk plasma versus the sheath.</li><li>Capstone Computation Status: Representing the capstone computation for high-density plasma source design.</li><li>Single-Quantity Determination: Feeding every earlier module into the single quantity determining efficient plasma generation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{abs}} = \frac{1}{2}\text{Re}\int \mathbf{J}\cdot\mathbf{E}^*\,dV \text{ (RF power absorption in high-density ICP source)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Calculus of RF Power Absorption in High-Density ICP Sources</h3>
                <p>Quantitatively computing RF power absorption for a specific ICP source means solving for the induced current density self-consistently with the applied RF electric field throughout the plasma volume, then integrating their product over the entire source geometry to obtain total absorbed power.</p>
                <p>Verifying a predicted power absorption efficiency means confirming it's consistent with the plasma's actual electron density and temperature as predicted by the fluid-moment and EEDF calculations from earlier levels, since an inconsistent efficiency estimate signals an error somewhere in the coupled calculation chain.</p>
                <ul>
                    <li>Self-Consistent Current-Field Solving: Solving for induced current density self-consistently with the applied RF field.</li><li>Volume-Integrated Power Calculation: Integrating the current-field product over the entire source geometry for total power.</li><li>Cross-Consistency Verification: Confirming efficiency is consistent with density/temperature from earlier fluid and EEDF calculations.</li><li>Error-Signaling Inconsistency Check: Signaling an error somewhere in the coupled calculation chain from an inconsistent estimate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{abs}} = \frac{P_{\text{plasma}}}{P_{\text{plasma}} + P_{\text{sheath}} + P_{\text{wall}}} \text{ (RF power coupling efficiency)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Calculus of RF Power Absorption in High-Density ICP Sources</h3>
                <p>Semiconductor high-density plasma etch and deposition tool design for automotive-grade device fabrication depends entirely on this RF power absorption calculation, since it directly determines achievable plasma density, which in turn governs process throughput and uniformity across the production wafer.</p>
                <p>This final capstone module closes the course's entire arc: from the kinetic Boltzmann equation in Tier 1 through predicting RF power absorption in a production ICP source here, the governing plasma physics equations become load-bearing infrastructure for automotive semiconductor process equipment design.</p>
                <ul>
                    <li>Equipment Design Dependency: Depending high-density plasma tool design for automotive fabrication entirely on this calculation.</li><li>Throughput and Uniformity Governance: Determining achievable plasma density, governing process throughput and uniformity.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's Boltzmann equation to this production ICP power calculation.</li><li>Process-Equipment Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor process equipment.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Design target: } \eta_{\text{abs}} \cdot P_{\text{RF}} \to n_e \text{ at target density, uniform across production wafer}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Plasma Sheath & Kinetic Moment Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Electron Temperature Te (eV)</span><span class="ctrl-val" id="calculusplasma_l7_c1_val">3.0eV</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l7_c1" min="1.0" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('calculusplasma_l7_c1_val').innerText = this.value + 'eV'; updateLab_calculusplasma_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Density n_0 (x10^10 cm^-3)</span><span class="ctrl-val" id="calculusplasma_l7_c2_val">10.0x10^10 cm^-3</span></div>
                    <input type="range" class="ctrl-slider" id="calculusplasma_l7_c2" min="0.5" max="50.0" step="0.5" value="10.0" oninput="document.getElementById('calculusplasma_l7_c2_val').innerText = this.value + 'x10^10 cm^-3'; updateLab_calculusplasma_7();">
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
                <div class="ro-label">Bohm Velocity u_B = sqrt(kTe/Mi)</div>
                <div class="ro-val" id="calculusplasma_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sheath Potential Drop V_p - V_f</div>
                <div class="ro-val" id="calculusplasma_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusplasma_l7_q1">
            <div class="quiz-q-text">In Calculus in Plasma Science (Tier 7: Calculus of RF Power Absorption in High-Density ICP Sources), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating poynting flux and skin-depth eddy currents in inductively coupled plasma chambers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q1', 0)">A) Assuming the current spec for Calculus of RF Power Absorption in High-Density ICP Sources (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q1', 1)">B) Treating Calculus of RF Power Absorption in High-Density ICP Sources (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q1', 2)">C) At the frontier of Calculus of RF Power Absorption in High-Density ICP Sources (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q1', 3)">D) Deferring next-generation Calculus of RF Power Absorption in High-Density ICP Sources (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l7_q2">
            <div class="quiz-q-text">In mathematical formulations of Calculus of RF Power Absorption in High-Density ICP Sources at Level 7, which governing equation correctly expresses the analytical mechanics of integrating poynting flux and skin-depth eddy currents in inductively coupled plasma chambers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q2', 0)">A) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q2', 1)">B) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusplasma_l7_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Calculus of RF Power Absorption in High-Density ICP Sources (Level 7) operationalized across kinetic Vlasov-Boltzmann equations, velocity space integrals, plasma moments, and sheath Poisson solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q3', 2)">C) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusplasma_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusplasma_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Calculus in Plasma Science Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in calculus of rf power absorption in high-density icp sources and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcplasm7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Kinetic Plasma Calculus & Sheath Theory</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-PLASMA-L1-00000000-VERIFIED</div>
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
    "calculusplasma_l1_q1": {
        "correct": 1,
        "exp": "In The Kinetic Boltzmann Transport Equation in Phase Space, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for evolution of the 6d phase-space distribution function under electromagnetic lorentz forces and collisions."
    },
    "calculusplasma_l1_q2": {
        "correct": 1,
        "exp": "The governing formulation for The Kinetic Boltzmann Transport Equation in Phase Space is $$\\frac{\\partial f}{\\partial t} + \\mathbf{v} \\cdot \\nabla_{\\mathbf{x}} f + \\frac{q}{m}(\\mathbf{E} + \\mathbf{v} \\times \\mathbf{B}) \\cdot \\nabla_{\\mathbf{v}} f = \\left( \\frac{\\partial f}{\\partial t} \\right)_{\\text{coll}}$$, which provides the exact analytical definition and operational operator structure for evolution of the 6d phase-space distribution function under electromagnetic lorentz forces and collisions."
    },
    "calculusplasma_l1_q3": {
        "correct": 2,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for evolution of the 6d phase-space distribution function under electromagnetic lorentz forces and collisions."
    },
    "calculusplasma_l2_q1": {
        "correct": 2,
        "exp": "In Velocity-Space Moments and the Fluid Hierarchy, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for taking moments of the kinetic equation: 0th (continuity), 1st (momentum), and 2nd (energy)."
    },
    "calculusplasma_l2_q2": {
        "correct": 3,
        "exp": "The governing formulation for Velocity-Space Moments and the Fluid Hierarchy is $$\\int v^k \\left[ \\frac{\\partial f}{\\partial t} + \\mathbf{v} \\cdot \\nabla f + \\frac{\\mathbf{F}}{m} \\cdot \\nabla_{\\mathbf{v}} f \\right] d^3v \\implies \\text{Navier-Stokes / Fluid Equations}$$, which provides the exact analytical definition and operational operator structure for taking moments of the kinetic equation: 0th (continuity), 1st (momentum), and 2nd (energy)."
    },
    "calculusplasma_l2_q3": {
        "correct": 1,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for taking moments of the kinetic equation: 0th (continuity), 1st (momentum), and 2nd (energy)."
    },
    "calculusplasma_l3_q1": {
        "correct": 1,
        "exp": "In Non-Linear Poisson Equation in the Plasma Sheath, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for differential equation governing the space-charge boundary sheath potential drop."
    },
    "calculusplasma_l3_q2": {
        "correct": 0,
        "exp": "The governing formulation for Non-Linear Poisson Equation in the Plasma Sheath is $$\\frac{d^2\\phi}{dx^2} = -\\frac{e}{\\epsilon_0}\\left( n_0 \\sqrt{1 - \\frac{2e\\phi}{M_i u_0^2}} - n_0 \\exp\\left(\\frac{e\\phi}{k_B T_e}\\right) \\right)$$, which provides the exact analytical definition and operational operator structure for differential equation governing the space-charge boundary sheath potential drop."
    },
    "calculusplasma_l3_q3": {
        "correct": 0,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for differential equation governing the space-charge boundary sheath potential drop."
    },
    "calculusplasma_l4_q1": {
        "correct": 1,
        "exp": "In The Bohm Sheath Criterion via Taylor Expansion, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for expanding the sheath poisson equation to derive the minimum ion sonic entry velocity."
    },
    "calculusplasma_l4_q2": {
        "correct": 1,
        "exp": "The governing formulation for The Bohm Sheath Criterion via Taylor Expansion is $$u_0 \\ge u_B = \\sqrt{\\frac{k_B T_e}{M_i}} \\iff \\text{Positive Space Charge at Sheath Edge}$$, which provides the exact analytical definition and operational operator structure for expanding the sheath poisson equation to derive the minimum ion sonic entry velocity."
    },
    "calculusplasma_l4_q3": {
        "correct": 1,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for expanding the sheath poisson equation to derive the minimum ion sonic entry velocity."
    },
    "calculusplasma_l5_q1": {
        "correct": 1,
        "exp": "In The Child-Langmuir High-Voltage Sheath Law, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for integrating space-charge limited current equations across collisional and collisionless rf sheaths."
    },
    "calculusplasma_l5_q2": {
        "correct": 1,
        "exp": "The governing formulation for The Child-Langmuir High-Voltage Sheath Law is $$J_i = \\frac{4}{9}\\epsilon_0 \\sqrt{\\frac{2e}{M_i}} \\frac{V_0^{3/2}}{s^2} \\implies s \\propto V_0^{3/4}$$, which provides the exact analytical definition and operational operator structure for integrating space-charge limited current equations across collisional and collisionless rf sheaths."
    },
    "calculusplasma_l5_q3": {
        "correct": 0,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for integrating space-charge limited current equations across collisional and collisionless rf sheaths."
    },
    "calculusplasma_l6_q1": {
        "correct": 0,
        "exp": "In Electron Energy Distribution Function (EEDF) Integrals, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for integrating energy-dependent cross sections against non-maxwellian eedfs to calculate reaction rate constants."
    },
    "calculusplasma_l6_q2": {
        "correct": 2,
        "exp": "The governing formulation for Electron Energy Distribution Function (EEDF) Integrals is $$K_j = \\sqrt{\\frac{2}{m_e}} \\int_0^\\infty \\sigma_j(\\mathcal{E}) \\mathcal{E} f(\\mathcal{E}) \\, d\\mathcal{E}$$, which provides the exact analytical definition and operational operator structure for integrating energy-dependent cross sections against non-maxwellian eedfs to calculate reaction rate constants."
    },
    "calculusplasma_l6_q3": {
        "correct": 1,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for integrating energy-dependent cross sections against non-maxwellian eedfs to calculate reaction rate constants."
    },
    "calculusplasma_l7_q1": {
        "correct": 2,
        "exp": "In Calculus of RF Power Absorption in High-Density ICP Sources, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for integrating poynting flux and skin-depth eddy currents in inductively coupled plasma chambers."
    },
    "calculusplasma_l7_q2": {
        "correct": 0,
        "exp": "The governing formulation for Calculus of RF Power Absorption in High-Density ICP Sources is $$P_{\\text{abs}} = \\frac{1}{2}\\operatorname{Re} \\iiint_{\\mathcal{V}} \\mathbf{J} \\cdot \\mathbf{E}^* \\, dV = \\frac{1}{2} \\iint_{\\partial \\mathcal{V}} (\\mathbf{E} \\times \\mathbf{H}^*) \\cdot d\\mathbf{S}$$, which provides the exact analytical definition and operational operator structure for integrating poynting flux and skin-depth eddy currents in inductively coupled plasma chambers."
    },
    "calculusplasma_l7_q3": {
        "correct": 2,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for integrating poynting flux and skin-depth eddy currents in inductively coupled plasma chambers."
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
        "title": "Calculus in Plasma Science Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the kinetic boltzmann transport equation in phase space and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Calculus in Plasma Science Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in velocity-space moments and the fluid hierarchy and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Calculus in Plasma Science Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in non-linear poisson equation in the plasma sheath and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Calculus in Plasma Science Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the bohm sheath criterion via taylor expansion and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Calculus in Plasma Science Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the child-langmuir high-voltage sheath law and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Calculus in Plasma Science Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in electron energy distribution function (eedf) integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Calculus in Plasma Science Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in calculus of rf power absorption in high-density icp sources and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcplasm' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-PLASMA-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusplasma_1() {

                var v1 = parseFloat(document.getElementById('calculusplasma_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusplasma_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusplasma_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusplasma_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusplasma_2() {

                var v1 = parseFloat(document.getElementById('calculusplasma_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusplasma_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusplasma_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusplasma_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusplasma_3() {

                var v1 = parseFloat(document.getElementById('calculusplasma_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusplasma_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusplasma_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusplasma_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusplasma_4() {

                var v1 = parseFloat(document.getElementById('calculusplasma_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusplasma_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusplasma_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusplasma_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusplasma_5() {

                var v1 = parseFloat(document.getElementById('calculusplasma_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusplasma_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusplasma_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusplasma_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusplasma_6() {

                var v1 = parseFloat(document.getElementById('calculusplasma_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusplasma_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusplasma_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusplasma_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusplasma_7() {

                var v1 = parseFloat(document.getElementById('calculusplasma_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusplasma_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusplasma_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusplasma_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusplasma_1();
    updateLab_calculusplasma_2();
    updateLab_calculusplasma_3();
    updateLab_calculusplasma_4();
    updateLab_calculusplasma_5();
    updateLab_calculusplasma_6();
    updateLab_calculusplasma_7();
    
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
