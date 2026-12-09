<?php
// CFS Stoichiometry
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Stoichiometry | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Stoichiometry: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Stoichiometry describes quantitative relationships: aA+bB -> cC+dD. Moles, mass, molecular weight, gas volume, concentration, limiting reactants, theoretical yield, actual yield, reaction selectivity.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/chemistrystoichiometry.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Stoichiometry | CFS Masterclasses">
    <meta property="og:description" content="Stoichiometry describes quantitative relationships: aA+bB -> cC+dD. Moles, mass, molecular weight, gas volume, concentration, limiting reactants, theoretical yield, actual yield, reaction selectivity.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/chemistrystoichiometry.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/chemistrystoichiometry.php" style="color: #76b900; font-weight: 700;">Stoichiometry <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Quantitative Reactions & Yield Engineering
    </div>
    <h1>Stoichiometry</h1>
    <p>Stoichiometry describes quantitative relationships: aA+bB -> cC+dD. Moles, mass, molecular weight, gas volume, concentration, limiting reactants, theoretical yield, actual yield, reaction selectivity.</p>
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

<!-- LEVEL 1: THE MOLE CONCEPT & AVOGADRO NUMBER (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Mole Concept & Avogadro Number (Tier 1)</div>
            <div class="level-subtitle">Defining the mole via 12C standard, molar mass M, and particulate stoichiometry.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Fundamental Chemistry of The Mole Concept & Avogadro Number</h3>
                <p>At Academic Level 1, Stoichiometry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing the mole concept & avogadro number. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 1, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining the mole concept & avogadro number.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n = \frac{m}{M} = \frac{N}{N_A}, \quad N_A = 6.02214076 \times 10^{23} \, \text{mol}^{-1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for The Mole Concept & Avogadro Number</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how the mole concept & avogadro number is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during the mole concept & avogadro number.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n = \frac{m}{M} = \frac{N}{N_A}, \quad N_A = 6.02214076 \times 10^{23} \, \text{mol}^{-1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of The Mole Concept & Avogadro Number</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing the mole concept & avogadro number provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 1 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n = \frac{m}{M} = \frac{N}{N_A}, \quad N_A = 6.02214076 \times 10^{23} \, \text{mol}^{-1}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Stoichiometric Reactor & Yield Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant A Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l1_c1_val">10mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l1_c1" min="1" max="50" step="1" value="10" oninput="document.getElementById('chemistrystoichiometry_l1_c1_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant B Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l1_c2_val">15mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l1_c2" min="1" max="50" step="1" value="15" oninput="document.getElementById('chemistrystoichiometry_l1_c2_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_1();">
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
                <div class="ro-label">Theoretical Yield (mol)</div>
                <div class="ro-val" id="chemistrystoichiometry_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Limiting Reactant Status</div>
                <div class="ro-val" id="chemistrystoichiometry_l1_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l1_q1">
            <div class="quiz-q-text">In Stoichiometry (Tier 1: The Mole Concept & Avogadro Number), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs defining the mole via 12c standard, molar mass m, and particulate stoichiometry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q1', 0)">A) It permits atoms to annihilate during non-nuclear valence bonding reactions, altering the total number of protons in isolated chemical beakers.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q1', 1)">B) It treats all electron orbitals as spherically symmetric s-orbitals with identical energy levels regardless of principal quantum number.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q1', 2)">C) It allows identical fermions to share the exact same set of four quantum numbers simultaneously within a single valence subshell.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q1', 3)">D) It enforces the conservation of mass and atomic charge, minimizes orbital potential energy through covalent electron sharing or ionic Coulombic attraction, and satisfies Hund's rule and the Pauli exclusion principle.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l1_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for The Mole Concept & Avogadro Number, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q2', 2)">C) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l1_q3">
            <div class="quiz-q-text">How is The Mole Concept & Avogadro Number directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q3', 0)">A) It operates as a detached theoretical construct with zero relevance to semiconductor fab tool recipes or yield engineering.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q3', 1)">B) It overrides cleanroom metrology data with arbitrary stoichiometric guesses, causing chemical incompatibility and bath contamination.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q3', 2)">C) It treats hazardous wafer fab chemicals as inert household substances, bypassing cleanroom safety interlocks and gas sensors.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l1_q3', 3)">D) It grounds ChipFoundryServices OS chemical execution engines, recipe managers, and analytical modules in first-principles thermodynamics, reaction kinetics, and contamination control.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Stoichiometry Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the mole concept & avogadro number and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemstoic1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: BALANCED CHEMICAL EQUATIONS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Balanced Chemical Equations (Tier 2)</div>
            <div class="level-subtitle">Conservation of atomic species, stoichiometric coefficients, and reaction progression coordinate xi.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Fundamental Chemistry of Balanced Chemical Equations</h3>
                <p>At Academic Level 2, Stoichiometry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing balanced chemical equations. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 2, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining balanced chemical equations.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$dn_i = \nu_i d\xi, \quad \xi = \frac{n_i(t) - n_i(0)}{\nu_i}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Balanced Chemical Equations</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how balanced chemical equations is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during balanced chemical equations.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$dn_i = \nu_i d\xi, \quad \xi = \frac{n_i(t) - n_i(0)}{\nu_i}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Balanced Chemical Equations</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing balanced chemical equations provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 2 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$dn_i = \nu_i d\xi, \quad \xi = \frac{n_i(t) - n_i(0)}{\nu_i}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Stoichiometric Reactor & Yield Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant A Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l2_c1_val">10mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l2_c1" min="1" max="50" step="1" value="10" oninput="document.getElementById('chemistrystoichiometry_l2_c1_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant B Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l2_c2_val">15mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l2_c2" min="1" max="50" step="1" value="15" oninput="document.getElementById('chemistrystoichiometry_l2_c2_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_2();">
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
                <div class="ro-label">Theoretical Yield (mol)</div>
                <div class="ro-val" id="chemistrystoichiometry_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Limiting Reactant Status</div>
                <div class="ro-val" id="chemistrystoichiometry_l2_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l2_q1">
            <div class="quiz-q-text">In Stoichiometry (Tier 2: Balanced Chemical Equations), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs conservation of atomic species, stoichiometric coefficients, and reaction progression coordinate xi?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q1', 0)">A) It enforces the conservation of mass and atomic charge, minimizes orbital potential energy through covalent electron sharing or ionic Coulombic attraction, and satisfies Hund's rule and the Pauli exclusion principle.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q1', 1)">B) It permits atoms to annihilate during non-nuclear valence bonding reactions, altering the total number of protons in isolated chemical beakers.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q1', 2)">C) It treats all electron orbitals as spherically symmetric s-orbitals with identical energy levels regardless of principal quantum number.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q1', 3)">D) It allows identical fermions to share the exact same set of four quantum numbers simultaneously within a single valence subshell.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l2_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Balanced Chemical Equations, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q2', 2)">C) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l2_q3">
            <div class="quiz-q-text">How is Balanced Chemical Equations directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q3', 0)">A) It operates as a detached theoretical construct with zero relevance to semiconductor fab tool recipes or yield engineering.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q3', 1)">B) It overrides cleanroom metrology data with arbitrary stoichiometric guesses, causing chemical incompatibility and bath contamination.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q3', 2)">C) It treats hazardous wafer fab chemicals as inert household substances, bypassing cleanroom safety interlocks and gas sensors.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l2_q3', 3)">D) It grounds ChipFoundryServices OS chemical execution engines, recipe managers, and analytical modules in first-principles thermodynamics, reaction kinetics, and contamination control.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Stoichiometry Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in balanced chemical equations and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemstoic2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: LIMITING REACTANTS & EXCESS REAGENTS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Limiting Reactants & Excess Reagents (Tier 3)</div>
            <div class="level-subtitle">Determining reaction bottlenecks through normalized molar ratio comparisons.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Fundamental Chemistry of Limiting Reactants & Excess Reagents</h3>
                <p>At Academic Level 3, Stoichiometry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing limiting reactants & excess reagents. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 3, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining limiting reactants & excess reagents.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\xi_{\text{max}} = \min_i \left( -\frac{n_i(0)}{\nu_i} \right) \quad \text{for reactants } (\nu_i < 0)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Limiting Reactants & Excess Reagents</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how limiting reactants & excess reagents is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during limiting reactants & excess reagents.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\xi_{\text{max}} = \min_i \left( -\frac{n_i(0)}{\nu_i} \right) \quad \text{for reactants } (\nu_i < 0)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Limiting Reactants & Excess Reagents</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing limiting reactants & excess reagents provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 3 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\xi_{\text{max}} = \min_i \left( -\frac{n_i(0)}{\nu_i} \right) \quad \text{for reactants } (\nu_i < 0)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Stoichiometric Reactor & Yield Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant A Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l3_c1_val">10mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l3_c1" min="1" max="50" step="1" value="10" oninput="document.getElementById('chemistrystoichiometry_l3_c1_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant B Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l3_c2_val">15mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l3_c2" min="1" max="50" step="1" value="15" oninput="document.getElementById('chemistrystoichiometry_l3_c2_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_3();">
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
                <div class="ro-label">Theoretical Yield (mol)</div>
                <div class="ro-val" id="chemistrystoichiometry_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Limiting Reactant Status</div>
                <div class="ro-val" id="chemistrystoichiometry_l3_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l3_q1">
            <div class="quiz-q-text">In Stoichiometry (Tier 3: Limiting Reactants & Excess Reagents), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs determining reaction bottlenecks through normalized molar ratio comparisons?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q1', 0)">A) It enforces the conservation of mass and atomic charge, minimizes orbital potential energy through covalent electron sharing or ionic Coulombic attraction, and satisfies Hund's rule and the Pauli exclusion principle.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q1', 1)">B) It permits atoms to annihilate during non-nuclear valence bonding reactions, altering the total number of protons in isolated chemical beakers.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q1', 2)">C) It treats all electron orbitals as spherically symmetric s-orbitals with identical energy levels regardless of principal quantum number.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q1', 3)">D) It allows identical fermions to share the exact same set of four quantum numbers simultaneously within a single valence subshell.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l3_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Limiting Reactants & Excess Reagents, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q2', 1)">B) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q2', 2)">C) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l3_q3">
            <div class="quiz-q-text">How is Limiting Reactants & Excess Reagents directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q3', 0)">A) It grounds ChipFoundryServices OS chemical execution engines, recipe managers, and analytical modules in first-principles thermodynamics, reaction kinetics, and contamination control.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q3', 1)">B) It operates as a detached theoretical construct with zero relevance to semiconductor fab tool recipes or yield engineering.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q3', 2)">C) It overrides cleanroom metrology data with arbitrary stoichiometric guesses, causing chemical incompatibility and bath contamination.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l3_q3', 3)">D) It treats hazardous wafer fab chemicals as inert household substances, bypassing cleanroom safety interlocks and gas sensors.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Stoichiometry Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in limiting reactants & excess reagents and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemstoic3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: IDEAL GAS STOICHIOMETRY IN VACUUM SYSTEMS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Ideal Gas Stoichiometry in Vacuum Systems (Tier 4)</div>
            <div class="level-subtitle">Molar volume at STP, ideal gas law PV = nRT, and partial pressure stoichiometry.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Fundamental Chemistry of Ideal Gas Stoichiometry in Vacuum Systems</h3>
                <p>At Academic Level 4, Stoichiometry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing ideal gas stoichiometry in vacuum systems. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 4, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining ideal gas stoichiometry in vacuum systems.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_m = \frac{RT}{P}, \quad P_i = x_i P_{\text{total}} = \frac{n_i}{n_{\text{total}}} P_{\text{total}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Ideal Gas Stoichiometry in Vacuum Systems</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how ideal gas stoichiometry in vacuum systems is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during ideal gas stoichiometry in vacuum systems.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_m = \frac{RT}{P}, \quad P_i = x_i P_{\text{total}} = \frac{n_i}{n_{\text{total}}} P_{\text{total}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Ideal Gas Stoichiometry in Vacuum Systems</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing ideal gas stoichiometry in vacuum systems provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 4 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_m = \frac{RT}{P}, \quad P_i = x_i P_{\text{total}} = \frac{n_i}{n_{\text{total}}} P_{\text{total}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Stoichiometric Reactor & Yield Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant A Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l4_c1_val">10mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l4_c1" min="1" max="50" step="1" value="10" oninput="document.getElementById('chemistrystoichiometry_l4_c1_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant B Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l4_c2_val">15mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l4_c2" min="1" max="50" step="1" value="15" oninput="document.getElementById('chemistrystoichiometry_l4_c2_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_4();">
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
                <div class="ro-label">Theoretical Yield (mol)</div>
                <div class="ro-val" id="chemistrystoichiometry_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Limiting Reactant Status</div>
                <div class="ro-val" id="chemistrystoichiometry_l4_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l4_q1">
            <div class="quiz-q-text">In Stoichiometry (Tier 4: Ideal Gas Stoichiometry in Vacuum Systems), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs molar volume at stp, ideal gas law pv = nrt, and partial pressure stoichiometry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q1', 0)">A) It permits atoms to annihilate during non-nuclear valence bonding reactions, altering the total number of protons in isolated chemical beakers.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q1', 1)">B) It treats all electron orbitals as spherically symmetric s-orbitals with identical energy levels regardless of principal quantum number.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q1', 2)">C) It enforces the conservation of mass and atomic charge, minimizes orbital potential energy through covalent electron sharing or ionic Coulombic attraction, and satisfies Hund's rule and the Pauli exclusion principle.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q1', 3)">D) It allows identical fermions to share the exact same set of four quantum numbers simultaneously within a single valence subshell.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l4_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Ideal Gas Stoichiometry in Vacuum Systems, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q2', 2)">C) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q2', 3)">D) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l4_q3">
            <div class="quiz-q-text">How is Ideal Gas Stoichiometry in Vacuum Systems directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q3', 0)">A) It grounds ChipFoundryServices OS chemical execution engines, recipe managers, and analytical modules in first-principles thermodynamics, reaction kinetics, and contamination control.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q3', 1)">B) It operates as a detached theoretical construct with zero relevance to semiconductor fab tool recipes or yield engineering.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q3', 2)">C) It overrides cleanroom metrology data with arbitrary stoichiometric guesses, causing chemical incompatibility and bath contamination.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l4_q3', 3)">D) It treats hazardous wafer fab chemicals as inert household substances, bypassing cleanroom safety interlocks and gas sensors.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Stoichiometry Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in ideal gas stoichiometry in vacuum systems and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemstoic4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SOLUTION STOICHIOMETRY & MOLAR DILUTIONS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Solution Stoichiometry & Molar Dilutions (Tier 5)</div>
            <div class="level-subtitle">Molarity, molality, normality, and conservation of solute during fab wet chemical blending.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Fundamental Chemistry of Solution Stoichiometry & Molar Dilutions</h3>
                <p>At Academic Level 5, Stoichiometry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing solution stoichiometry & molar dilutions. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 5, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining solution stoichiometry & molar dilutions.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$M_1 V_1 = M_2 V_2, \quad C_M = \frac{n_{\text{solute}}}{V_{\text{solution}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Solution Stoichiometry & Molar Dilutions</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how solution stoichiometry & molar dilutions is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during solution stoichiometry & molar dilutions.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$M_1 V_1 = M_2 V_2, \quad C_M = \frac{n_{\text{solute}}}{V_{\text{solution}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Solution Stoichiometry & Molar Dilutions</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing solution stoichiometry & molar dilutions provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 5 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$M_1 V_1 = M_2 V_2, \quad C_M = \frac{n_{\text{solute}}}{V_{\text{solution}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Stoichiometric Reactor & Yield Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant A Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l5_c1_val">10mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l5_c1" min="1" max="50" step="1" value="10" oninput="document.getElementById('chemistrystoichiometry_l5_c1_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant B Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l5_c2_val">15mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l5_c2" min="1" max="50" step="1" value="15" oninput="document.getElementById('chemistrystoichiometry_l5_c2_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_5();">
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
                <div class="ro-label">Theoretical Yield (mol)</div>
                <div class="ro-val" id="chemistrystoichiometry_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Limiting Reactant Status</div>
                <div class="ro-val" id="chemistrystoichiometry_l5_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l5_q1">
            <div class="quiz-q-text">In Stoichiometry (Tier 5: Solution Stoichiometry & Molar Dilutions), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs molarity, molality, normality, and conservation of solute during fab wet chemical blending?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q1', 0)">A) It permits atoms to annihilate during non-nuclear valence bonding reactions, altering the total number of protons in isolated chemical beakers.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q1', 1)">B) It treats all electron orbitals as spherically symmetric s-orbitals with identical energy levels regardless of principal quantum number.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q1', 2)">C) It enforces the conservation of mass and atomic charge, minimizes orbital potential energy through covalent electron sharing or ionic Coulombic attraction, and satisfies Hund's rule and the Pauli exclusion principle.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q1', 3)">D) It allows identical fermions to share the exact same set of four quantum numbers simultaneously within a single valence subshell.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l5_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Solution Stoichiometry & Molar Dilutions, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q2', 2)">C) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l5_q3">
            <div class="quiz-q-text">How is Solution Stoichiometry & Molar Dilutions directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q3', 0)">A) It operates as a detached theoretical construct with zero relevance to semiconductor fab tool recipes or yield engineering.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q3', 1)">B) It overrides cleanroom metrology data with arbitrary stoichiometric guesses, causing chemical incompatibility and bath contamination.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q3', 2)">C) It grounds ChipFoundryServices OS chemical execution engines, recipe managers, and analytical modules in first-principles thermodynamics, reaction kinetics, and contamination control.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l5_q3', 3)">D) It treats hazardous wafer fab chemicals as inert household substances, bypassing cleanroom safety interlocks and gas sensors.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Stoichiometry Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in solution stoichiometry & molar dilutions and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemstoic5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: THEORETICAL YIELD, ACTUAL YIELD & SELECTIVITY (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Theoretical Yield, Actual Yield & Selectivity (Tier 6)</div>
            <div class="level-subtitle">Percentage yield calculation, side product formation, and reaction selectivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Fundamental Chemistry of Theoretical Yield, Actual Yield & Selectivity</h3>
                <p>At Academic Level 6, Stoichiometry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing theoretical yield, actual yield & selectivity. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 6, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining theoretical yield, actual yield & selectivity.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = \frac{\text{actual product}}{\text{theoretical product}} \times 100\%, \quad S_{C/D} = \frac{n_C}{n_D}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Theoretical Yield, Actual Yield & Selectivity</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how theoretical yield, actual yield & selectivity is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during theoretical yield, actual yield & selectivity.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = \frac{\text{actual product}}{\text{theoretical product}} \times 100\%, \quad S_{C/D} = \frac{n_C}{n_D}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Theoretical Yield, Actual Yield & Selectivity</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing theoretical yield, actual yield & selectivity provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 6 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield} = \frac{\text{actual product}}{\text{theoretical product}} \times 100\%, \quad S_{C/D} = \frac{n_C}{n_D}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Stoichiometric Reactor & Yield Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant A Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l6_c1_val">10mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l6_c1" min="1" max="50" step="1" value="10" oninput="document.getElementById('chemistrystoichiometry_l6_c1_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant B Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l6_c2_val">15mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l6_c2" min="1" max="50" step="1" value="15" oninput="document.getElementById('chemistrystoichiometry_l6_c2_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_6();">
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
                <div class="ro-label">Theoretical Yield (mol)</div>
                <div class="ro-val" id="chemistrystoichiometry_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Limiting Reactant Status</div>
                <div class="ro-val" id="chemistrystoichiometry_l6_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l6_q1">
            <div class="quiz-q-text">In Stoichiometry (Tier 6: Theoretical Yield, Actual Yield & Selectivity), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs percentage yield calculation, side product formation, and reaction selectivity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q1', 0)">A) It permits atoms to annihilate during non-nuclear valence bonding reactions, altering the total number of protons in isolated chemical beakers.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q1', 1)">B) It treats all electron orbitals as spherically symmetric s-orbitals with identical energy levels regardless of principal quantum number.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q1', 2)">C) It allows identical fermions to share the exact same set of four quantum numbers simultaneously within a single valence subshell.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q1', 3)">D) It enforces the conservation of mass and atomic charge, minimizes orbital potential energy through covalent electron sharing or ionic Coulombic attraction, and satisfies Hund's rule and the Pauli exclusion principle.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l6_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Theoretical Yield, Actual Yield & Selectivity, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q2', 0)">A) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q2', 1)">B) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q2', 2)">C) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q2', 3)">D) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l6_q3">
            <div class="quiz-q-text">How is Theoretical Yield, Actual Yield & Selectivity directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q3', 0)">A) It operates as a detached theoretical construct with zero relevance to semiconductor fab tool recipes or yield engineering.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q3', 1)">B) It overrides cleanroom metrology data with arbitrary stoichiometric guesses, causing chemical incompatibility and bath contamination.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q3', 2)">C) It grounds ChipFoundryServices OS chemical execution engines, recipe managers, and analytical modules in first-principles thermodynamics, reaction kinetics, and contamination control.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l6_q3', 3)">D) It treats hazardous wafer fab chemicals as inert household substances, bypassing cleanroom safety interlocks and gas sensors.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Stoichiometry Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in theoretical yield, actual yield & selectivity and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemstoic6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: GAS MASS FLOW RATIO CONTROL IN CVD CHAMBERS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Gas Mass Flow Ratio Control in CVD Chambers (Tier 7)</div>
            <div class="level-subtitle">Precursor stoichiometry in chemical vapor deposition of silicon nitride (3 SiH4 + 4 NH3 -> Si3N4 + 12 H2).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Fundamental Chemistry of Gas Mass Flow Ratio Control in CVD Chambers</h3>
                <p>At Academic Level 7, Stoichiometry establishes the core physical-chemical principles, thermodynamic invariants, and molecular structures governing gas mass flow ratio control in cvd chambers. Throughout fundamental and applied chemistry, establishing rigorous first principles guarantees stoichiometric consistency, enforces conservation of mass and charge, and provides the quantitative scaffolding required for reaction pathway predictions and multi-scale molecular dynamics.</p>
                <p>Rigorous study of Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields demands examining the underlying free energy balances, molecular orbital configurations, and transition state equilibria defining this domain. Without formal clarity at Level 7, subsequent continuum transport and wafer process models risk severe breakdown due to unstated assumptions, ill-defined boundary layers, or invalid thermodynamic approximations in extreme cleanroom operating regimes.</p>
                <ul>
                    <li><strong>Governing Invariants:</strong> The fundamental chemical laws, conservation principles, and boundary conditions defining gas mass flow ratio control in cvd chambers.</li><li><strong>Thermodynamic Formulations:</strong> Exact mathematical representations, free energy potentials, and limiting asymptotic behaviors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GasRatio} = \frac{Q(\text{NH}_3)}{Q(\text{SiH}_4)} \ge \frac{4}{3} \quad (\text{N-rich stoichiometric control})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Gas Mass Flow Ratio Control in CVD Chambers</h3>
                <p>Translating chemical theory into predictive engineering solutions requires robust mathematical formulations, differential rate laws, and numerical equilibrium models. This module investigates how gas mass flow ratio control in cvd chambers is modeled computationally using chemical kinetics solvers, evaluating rate constants, activation energies, and multi-component reaction equilibria under dynamic process conditions.</p>
                <p>Modern computational chemistry and TCAD systems translate continuous molecular and transport equations into deterministic solvers, leveraging density functional theory (DFT), molecular dynamics (MD), and kinetic Monte Carlo (kMC) frameworks. Rigorous stoichiometric balancing and phase equilibrium constraints prevent numerical divergence and preserve physical conservation laws during high-order iterative solving.</p>
                <ul>
                    <li><strong>Kinetic & Thermodynamic Scaling:</strong> Differential rate mechanics and $\mathcal{O}(N)$ scaling during gas mass flow ratio control in cvd chambers.</li><li><strong>Numerical Integrity:</strong> Mass-action equilibrium bounds, Arrhenius consistency, and grid convergence in chemical transport solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GasRatio} = \frac{Q(\text{NH}_3)}{Q(\text{SiH}_4)} \ge \frac{4}{3} \quad (\text{N-rich stoichiometric control})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Gas Mass Flow Ratio Control in CVD Chambers</h3>
                <p>In advanced semiconductor manufacturing, wafer fab processing, electronic design automation (EDA), and nanoscale device architecture, operationalizing gas mass flow ratio control in cvd chambers provides critical causal control. Research scientists and process engineers apply these first principles to optimize plasma etch profiles, control atomic layer deposition (ALD) kinetics, manage chemical bath longevity, and prevent contamination defects.</p>
                <p>From sub-2nm gate-all-around (GAA) nanosheet high-k gate stacks to EUV photolithography and copper dual-damascene superfilling, embedding Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields into ChipFoundryServices OS guarantees chemical fidelity, sub-part-per-trillion purity, and deterministic process recipes. Through this unified chemical architecture, cleanroom teams transform complex fab challenges into optimized, yield-maximizing production runs.</p>
                <ul>
                    <li><strong>Cleanroom Process Integration:</strong> Direct application of Level 7 chemistry to plasma etch chambers, ALD furnaces, and wet cleaning benches.</li><li><strong>Yield & Purity Assurance:</strong> Elimination of failure modes, bath aging stabilization, and contamination prevention protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GasRatio} = \frac{Q(\text{NH}_3)}{Q(\text{SiH}_4)} \ge \frac{4}{3} \quad (\text{N-rich stoichiometric control})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Stoichiometric Reactor & Yield Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Mole balance, limiting reagents, gas stoichiometry, and fab percentage yields conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant A Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l7_c1_val">10mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l7_c1" min="1" max="50" step="1" value="10" oninput="document.getElementById('chemistrystoichiometry_l7_c1_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reactant B Moles (mol)</span><span class="ctrl-val" id="chemistrystoichiometry_l7_c2_val">15mol</span></div>
                    <input type="range" class="ctrl-slider" id="chemistrystoichiometry_l7_c2" min="1" max="50" step="1" value="15" oninput="document.getElementById('chemistrystoichiometry_l7_c2_val').innerText = this.value + 'mol'; updateLab_chemistrystoichiometry_7();">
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
                <div class="ro-label">Theoretical Yield (mol)</div>
                <div class="ro-val" id="chemistrystoichiometry_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Limiting Reactant Status</div>
                <div class="ro-val" id="chemistrystoichiometry_l7_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l7_q1">
            <div class="quiz-q-text">In Stoichiometry (Tier 7: Gas Mass Flow Ratio Control in CVD Chambers), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs precursor stoichiometry in chemical vapor deposition of silicon nitride (3 sih4 + 4 nh3 -&gt; si3n4 + 12 h2)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q1', 0)">A) It permits atoms to annihilate during non-nuclear valence bonding reactions, altering the total number of protons in isolated chemical beakers.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q1', 1)">B) It enforces the conservation of mass and atomic charge, minimizes orbital potential energy through covalent electron sharing or ionic Coulombic attraction, and satisfies Hund's rule and the Pauli exclusion principle.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q1', 2)">C) It treats all electron orbitals as spherically symmetric s-orbitals with identical energy levels regardless of principal quantum number.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q1', 3)">D) It allows identical fermions to share the exact same set of four quantum numbers simultaneously within a single valence subshell.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l7_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Gas Mass Flow Ratio Control in CVD Chambers, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q2', 0)">A) The formulation rigorously maintains stoichiometric mass balance, exponential Arrhenius temperature dependence, and thermodynamic consistency across all active phases.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q2', 1)">B) The formulation exhibits dimensional mismatch between reactant and product activities, violating fundamental stoichiometric conservation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q2', 2)">C) The equation predicts that reaction rates become completely independent of temperature, reactant concentration, and catalyst presence.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q2', 3)">D) The formulation allows concentration of chemical species to become negative under standard equilibrium condition evaluations.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistrystoichiometry_l7_q3">
            <div class="quiz-q-text">How is Gas Mass Flow Ratio Control in CVD Chambers directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q3', 0)">A) It operates as a detached theoretical construct with zero relevance to semiconductor fab tool recipes or yield engineering.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q3', 1)">B) It overrides cleanroom metrology data with arbitrary stoichiometric guesses, causing chemical incompatibility and bath contamination.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q3', 2)">C) It treats hazardous wafer fab chemicals as inert household substances, bypassing cleanroom safety interlocks and gas sensors.</button>                <button class="quiz-option" onclick="checkQuiz('chemistrystoichiometry_l7_q3', 3)">D) It grounds ChipFoundryServices OS chemical execution engines, recipe managers, and analytical modules in first-principles thermodynamics, reaction kinetics, and contamination control.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistrystoichiometry_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Stoichiometry Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in gas mass flow ratio control in cvd chambers and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemstoic7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master Chemical Stoichiometrist</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CHEM-STOICHIOMETRY-L1-00000000-VERIFIED</div>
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
    "chemistrystoichiometry_l1_q1": {
        "correct": 3,
        "exp": "In The Mole Concept & Avogadro Number, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for defining the mole via 12c standard, molar mass m, and particulate stoichiometry."
    },
    "chemistrystoichiometry_l1_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of The Mole Concept & Avogadro Number requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistrystoichiometry_l1_q3": {
        "correct": 3,
        "exp": "Across ChipFoundryServices OS, The Mole Concept & Avogadro Number ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistrystoichiometry_l2_q1": {
        "correct": 0,
        "exp": "In Balanced Chemical Equations, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for conservation of atomic species, stoichiometric coefficients, and reaction progression coordinate xi."
    },
    "chemistrystoichiometry_l2_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Balanced Chemical Equations requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistrystoichiometry_l2_q3": {
        "correct": 3,
        "exp": "Across ChipFoundryServices OS, Balanced Chemical Equations ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistrystoichiometry_l3_q1": {
        "correct": 0,
        "exp": "In Limiting Reactants & Excess Reagents, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for determining reaction bottlenecks through normalized molar ratio comparisons."
    },
    "chemistrystoichiometry_l3_q2": {
        "correct": 1,
        "exp": "Quantitative chemical modeling of Limiting Reactants & Excess Reagents requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistrystoichiometry_l3_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Limiting Reactants & Excess Reagents ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistrystoichiometry_l4_q1": {
        "correct": 2,
        "exp": "In Ideal Gas Stoichiometry in Vacuum Systems, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for molar volume at stp, ideal gas law pv = nrt, and partial pressure stoichiometry."
    },
    "chemistrystoichiometry_l4_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Ideal Gas Stoichiometry in Vacuum Systems requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistrystoichiometry_l4_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Ideal Gas Stoichiometry in Vacuum Systems ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistrystoichiometry_l5_q1": {
        "correct": 2,
        "exp": "In Solution Stoichiometry & Molar Dilutions, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for molarity, molality, normality, and conservation of solute during fab wet chemical blending."
    },
    "chemistrystoichiometry_l5_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Solution Stoichiometry & Molar Dilutions requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistrystoichiometry_l5_q3": {
        "correct": 2,
        "exp": "Across ChipFoundryServices OS, Solution Stoichiometry & Molar Dilutions ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistrystoichiometry_l6_q1": {
        "correct": 3,
        "exp": "In Theoretical Yield, Actual Yield & Selectivity, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for percentage yield calculation, side product formation, and reaction selectivity."
    },
    "chemistrystoichiometry_l6_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Theoretical Yield, Actual Yield & Selectivity requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistrystoichiometry_l6_q3": {
        "correct": 2,
        "exp": "Across ChipFoundryServices OS, Theoretical Yield, Actual Yield & Selectivity ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistrystoichiometry_l7_q1": {
        "correct": 1,
        "exp": "In Gas Mass Flow Ratio Control in CVD Chambers, atomic and molecular foundations require conservation of mass, Aufbau energy minimization, and Pauli anti-symmetry for precursor stoichiometry in chemical vapor deposition of silicon nitride (3 sih4 + 4 nh3 -> si3n4 + 12 h2)."
    },
    "chemistrystoichiometry_l7_q2": {
        "correct": 0,
        "exp": "Quantitative chemical modeling of Gas Mass Flow Ratio Control in CVD Chambers requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistrystoichiometry_l7_q3": {
        "correct": 3,
        "exp": "Across ChipFoundryServices OS, Gas Mass Flow Ratio Control in CVD Chambers ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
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
        "title": "Stoichiometry Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the mole concept & avogadro number and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "2": {
        "title": "Stoichiometry Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in balanced chemical equations and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "3": {
        "title": "Stoichiometry Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in limiting reactants & excess reagents and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "4": {
        "title": "Stoichiometry Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in ideal gas stoichiometry in vacuum systems and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "5": {
        "title": "Stoichiometry Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in solution stoichiometry & molar dilutions and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "6": {
        "title": "Stoichiometry Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in theoretical yield, actual yield & selectivity and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "7": {
        "title": "Stoichiometry Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in gas mass flow ratio control in cvd chambers and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfschemstoic' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CHEM-STOICHIOMETRY-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_chemistrystoichiometry_1() {

                var v1 = parseFloat(document.getElementById('chemistrystoichiometry_l1_c1').value);
                var v2 = parseFloat(document.getElementById('chemistrystoichiometry_l1_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (1 * 0.75)).toFixed(2);
                document.getElementById('chemistrystoichiometry_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('chemistrystoichiometry_l1_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistrystoichiometry_2() {

                var v1 = parseFloat(document.getElementById('chemistrystoichiometry_l2_c1').value);
                var v2 = parseFloat(document.getElementById('chemistrystoichiometry_l2_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (2 * 0.75)).toFixed(2);
                document.getElementById('chemistrystoichiometry_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('chemistrystoichiometry_l2_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistrystoichiometry_3() {

                var v1 = parseFloat(document.getElementById('chemistrystoichiometry_l3_c1').value);
                var v2 = parseFloat(document.getElementById('chemistrystoichiometry_l3_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (3 * 0.75)).toFixed(2);
                document.getElementById('chemistrystoichiometry_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('chemistrystoichiometry_l3_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistrystoichiometry_4() {

                var v1 = parseFloat(document.getElementById('chemistrystoichiometry_l4_c1').value);
                var v2 = parseFloat(document.getElementById('chemistrystoichiometry_l4_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (4 * 0.75)).toFixed(2);
                document.getElementById('chemistrystoichiometry_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('chemistrystoichiometry_l4_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistrystoichiometry_5() {

                var v1 = parseFloat(document.getElementById('chemistrystoichiometry_l5_c1').value);
                var v2 = parseFloat(document.getElementById('chemistrystoichiometry_l5_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (5 * 0.75)).toFixed(2);
                document.getElementById('chemistrystoichiometry_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('chemistrystoichiometry_l5_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistrystoichiometry_6() {

                var v1 = parseFloat(document.getElementById('chemistrystoichiometry_l6_c1').value);
                var v2 = parseFloat(document.getElementById('chemistrystoichiometry_l6_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (6 * 0.75)).toFixed(2);
                document.getElementById('chemistrystoichiometry_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('chemistrystoichiometry_l6_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistrystoichiometry_7() {

                var v1 = parseFloat(document.getElementById('chemistrystoichiometry_l7_c1').value);
                var v2 = parseFloat(document.getElementById('chemistrystoichiometry_l7_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (7 * 0.75)).toFixed(2);
                document.getElementById('chemistrystoichiometry_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('chemistrystoichiometry_l7_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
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
    updateLab_chemistrystoichiometry_1();
    updateLab_chemistrystoichiometry_2();
    updateLab_chemistrystoichiometry_3();
    updateLab_chemistrystoichiometry_4();
    updateLab_chemistrystoichiometry_5();
    updateLab_chemistrystoichiometry_6();
    updateLab_chemistrystoichiometry_7();
    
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
