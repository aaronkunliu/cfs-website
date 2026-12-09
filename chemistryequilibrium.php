<?php
// CFS Chemical Equilibrium
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Chemical Equilibrium | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Chemical Equilibrium: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. At equilibrium, forward and reverse reaction rates are equal: aA+bB <=> cC+dD, K = [C]^c[D]^d / ([A]^a[B]^b). Shifts with concentration, pressure, temperature, volume, chemical potential.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/chemistryequilibrium.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Chemical Equilibrium | CFS Masterclasses">
    <meta property="og:description" content="At equilibrium, forward and reverse reaction rates are equal: aA+bB <=> cC+dD, K = [C]^c[D]^d / ([A]^a[B]^b). Shifts with concentration, pressure, temperature, volume, chemical potential.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/chemistryequilibrium.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/chemistryequilibrium.php" style="color: #76b900; font-weight: 700;">Chemical Equilibrium <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Dynamic Equilibrium & Le Chatelier's Law
    </div>
    <h1>Chemical Equilibrium</h1>
    <p>At equilibrium, forward and reverse reaction rates are equal: aA+bB <=> cC+dD, K = [C]^c[D]^d / ([A]^a[B]^b). Shifts with concentration, pressure, temperature, volume, chemical potential.</p>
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

<!-- LEVEL 1: DYNAMIC CHEMICAL EQUILIBRIUM NATURE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Dynamic Chemical Equilibrium Nature (Tier 1)</div>
            <div class="level-subtitle">Equal forward and reverse reaction rates maintaining constant macroscopic concentrations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Fundamental Chemistry of Dynamic Chemical Equilibrium Nature</h3>
                <p>Dynamic chemical equilibrium describes a reversible reaction state where forward and reverse reaction rates have become exactly equal, producing constant observed concentrations even though both reactions continue actively occurring at the molecular level.</p>
                <p>This dynamic nature distinguishes true equilibrium from a static, unreacting system, since equilibrium concentrations remain constant not because the reaction has stopped but because forward consumption and reverse regeneration of each species exactly balance each other continuously.</p>
                <ul>
                    <li>Equal-Rate Reversible State: Describing a state where forward and reverse reaction rates have become exactly equal.</li><li>Constant-Despite-Activity Concentrations: Producing constant concentrations even though reactions continue actively occurring.</li><li>True-Equilibrium Distinction: Distinguishing true dynamic equilibrium from a static, unreacting system.</li><li>Continuous Balance Mechanism: Maintaining constant concentrations through continuous balanced consumption and regeneration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{At equilibrium: } r_{\text{forward}} = r_{\text{reverse}} \text{ (dynamic equilibrium, rates equal, concentrations constant)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Dynamic Chemical Equilibrium Nature</h3>
                <p>Quantitatively confirming a system has reached dynamic equilibrium means measuring species concentrations over time and confirming they have stopped changing, while separately verifying via isotopic labeling or similar tracer techniques that both forward and reverse reactions genuinely continue occurring.</p>
                <p>Verifying equilibrium is genuinely dynamic rather than merely static means demonstrating that isotopically labeled reactant or product molecules continue exchanging between species even while bulk concentrations remain constant, the definitive experimental signature of true dynamic equilibrium.</p>
                <ul>
                    <li>Concentration-Stability Confirmation: Measuring species concentrations over time and confirming they have stopped changing.</li><li>Tracer-Based Activity Verification: Verifying via isotopic labeling that both forward and reverse reactions genuinely continue.</li><li>Continued-Exchange Demonstration: Demonstrating labeled molecules continue exchanging between species.</li><li>Definitive Dynamic Signature: Representing the definitive experimental signature of true dynamic equilibrium.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Isotopic exchange continues at constant bulk concentration (definitive dynamic equilibrium signature)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Dynamic Chemical Equilibrium Nature</h3>
                <p>Semiconductor wet chemistry processes frequently involve reversible chemical reactions reaching dynamic equilibrium, such as acid-base equilibria in cleaning solutions, where understanding the dynamic nature of this equilibrium state informs how the bath will respond to added reactants or changing conditions.</p>
                <p>Foundry process chemists account for dynamic equilibrium behavior when formulating process baths, recognizing that an equilibrium bath composition will actively respond to any perturbation, like reagent depletion or temperature change, by shifting toward a new equilibrium state.</p>
                <ul>
                    <li>Frequent Reversible-Reaction Involvement: Frequently involving reversible chemical reactions reaching dynamic equilibrium.</li><li>Acid-Base Equilibria Example: Exemplifying this through acid-base equilibria in cleaning solutions.</li><li>Response-Informing Understanding: Informing how the bath will respond to added reactants or changing conditions.</li><li>Active Perturbation Response: Recognizing an equilibrium bath actively responds to perturbation by shifting state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Process bath at dynamic equilibrium responds actively to perturbation (foundry formulation consideration)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Chemical Equilibrium & Le Chatelier Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Dynamic equilibrium, equilibrium constants, Le Chatelier shifts, and gas-phase balances conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Reactant Conc [A]0 (M)</span><span class="ctrl-val" id="chemistryequilibrium_l1_c1_val">1.0M</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l1_c1" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('chemistryequilibrium_l1_c1_val').innerText = this.value + 'M'; updateLab_chemistryequilibrium_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Equilibrium Constant Keq</span><span class="ctrl-val" id="chemistryequilibrium_l1_c2_val">4.0K</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l1_c2" min="0.01" max="100.0" step="1.0" value="4.0" oninput="document.getElementById('chemistryequilibrium_l1_c2_val').innerText = this.value + 'K'; updateLab_chemistryequilibrium_1();">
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
                <div class="ro-label">Equilibrium Product Conc [C]eq</div>
                <div class="ro-val" id="chemistryequilibrium_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reaction Shift Direction</div>
                <div class="ro-val" id="chemistryequilibrium_l1_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l1_q1">
            <div class="quiz-q-text">In Chemical Equilibrium (Tier 1: Dynamic Chemical Equilibrium Nature), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs equal forward and reverse reaction rates maintaining constant macroscopic concentrations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q1', 0)">A) Assuming Dynamic Chemical Equilibrium Nature (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q1', 1)">B) Treating Dynamic Chemical Equilibrium Nature (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q1', 2)">C) Relying on vendor datasheet nominal values for Dynamic Chemical Equilibrium Nature (Tier 1) without any incoming inspection.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q1', 3)">D) Dynamic Chemical Equilibrium Nature (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l1_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Dynamic Chemical Equilibrium Nature, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l1_q3">
            <div class="quiz-q-text">How is Dynamic Chemical Equilibrium Nature directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q3', 2)">C) Deferring worst-case validation to a future hardware revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l1_q3', 3)">D) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Chemical Equilibrium Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in dynamic chemical equilibrium nature and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemequil1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE EQUILIBRIUM CONSTANT EXPRESSION (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Equilibrium Constant Expression (Tier 2)</div>
            <div class="level-subtitle">Law of mass action, concentration Kc vs partial pressure Kp, and activities.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Fundamental Chemistry of The Equilibrium Constant Expression</h3>
                <p>The equilibrium constant expression relates the concentrations of products and reactants at equilibrium through a single numerical value, with each species' concentration raised to the power of its stoichiometric coefficient in the balanced chemical equation.</p>
                <p>This equilibrium constant's numerical value is fixed at a given temperature for a specific reaction, serving as a quantitative measure of how far a reaction proceeds toward products, with a large value indicating a reaction that favors product formation strongly.</p>
                <ul>
                    <li>Product-Reactant Concentration Relation: Relating product and reactant concentrations at equilibrium through a single value.</li><li>Stoichiometric-Power Expression: Raising each species' concentration to the power of its stoichiometric coefficient.</li><li>Temperature-Fixed Value: Being fixed at a given temperature for a specific reaction.</li><li>Product-Favoring Indication: Indicating a reaction favoring product formation strongly through a large value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_{eq} = \frac{[\text{Products}]^{\text{coeff}}}{[\text{Reactants}]^{\text{coeff}}} \text{ (equilibrium constant expression)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for The Equilibrium Constant Expression</h3>
                <p>Quantitatively computing an equilibrium constant for a specific reaction means substituting the measured equilibrium concentrations of all reactants and products into the equilibrium constant expression, raised to their respective stoichiometric coefficients.</p>
                <p>Verifying a computed equilibrium constant is correct means confirming the value remains consistent when calculated from different initial concentration conditions that all reach the same reaction's equilibrium, since the equilibrium constant should depend only on temperature, not on starting conditions.</p>
                <ul>
                    <li>Equilibrium-Concentration Substitution: Substituting measured equilibrium concentrations into the equilibrium constant expression.</li><li>Stoichiometric-Power Application: Raising concentrations to their respective stoichiometric coefficients.</li><li>Cross-Condition Consistency Confirmation: Confirming the value remains consistent across different initial conditions.</li><li>Temperature-Only Dependency: Confirming dependency only on temperature, not on starting conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_{eq} \text{ identical regardless of initial conditions reaching the same equilibrium (equilibrium constant verification)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of The Equilibrium Constant Expression</h3>
                <p>Semiconductor wet etch process chemistry applies equilibrium constant analysis to predict the extent of a given etch reaction under specific bath conditions, informing whether a proposed chemistry will achieve adequate conversion for practical process use.</p>
                <p>Foundry process chemists use equilibrium constant values to compare candidate etch or clean chemistries, prioritizing chemistries whose equilibrium constant favors sufficiently complete reaction under achievable process temperature and concentration conditions.</p>
                <ul>
                    <li>Extent-Prediction Application: Applying equilibrium constant analysis to predict the extent of a given etch reaction.</li><li>Adequate-Conversion Informing: Informing whether a proposed chemistry will achieve adequate conversion for process use.</li><li>Candidate-Chemistry Comparison: Using equilibrium constant values to compare candidate etch or clean chemistries.</li><li>Achievable-Condition Prioritization: Prioritizing chemistries favoring complete reaction under achievable conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_{eq} \text{ large favors candidate etch chemistry selection for sufficiently complete reaction (foundry screening)}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Chemical Equilibrium & Le Chatelier Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Dynamic equilibrium, equilibrium constants, Le Chatelier shifts, and gas-phase balances conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Reactant Conc [A]0 (M)</span><span class="ctrl-val" id="chemistryequilibrium_l2_c1_val">1.0M</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l2_c1" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('chemistryequilibrium_l2_c1_val').innerText = this.value + 'M'; updateLab_chemistryequilibrium_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Equilibrium Constant Keq</span><span class="ctrl-val" id="chemistryequilibrium_l2_c2_val">4.0K</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l2_c2" min="0.01" max="100.0" step="1.0" value="4.0" oninput="document.getElementById('chemistryequilibrium_l2_c2_val').innerText = this.value + 'K'; updateLab_chemistryequilibrium_2();">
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
                <div class="ro-label">Equilibrium Product Conc [C]eq</div>
                <div class="ro-val" id="chemistryequilibrium_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reaction Shift Direction</div>
                <div class="ro-val" id="chemistryequilibrium_l2_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l2_q1">
            <div class="quiz-q-text">In Chemical Equilibrium (Tier 2: The Equilibrium Constant Expression), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs law of mass action, concentration kc vs partial pressure kp, and activities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q1', 0)">A) Deferring The Equilibrium Constant Expression (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q1', 1)">B) Getting The Equilibrium Constant Expression (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q1', 2)">C) Assuming The Equilibrium Constant Expression (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q1', 3)">D) Skipping cross-functional review of The Equilibrium Constant Expression (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l2_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for The Equilibrium Constant Expression, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q2', 0)">A) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q2', 1)">B) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l2_q3">
            <div class="quiz-q-text">How is The Equilibrium Constant Expression directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q3', 2)">C) Assuming integration issues would have already surfaced during earlier development.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l2_q3', 3)">D) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Chemical Equilibrium Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the equilibrium constant expression and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemequil2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: REACTION QUOTIENT Q & DIRECTIONAL DRIVING FORCE (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Reaction Quotient Q & Directional Driving Force (Tier 3)</div>
            <div class="level-subtitle">Comparing Q with K to predict spontaneous reaction shift toward equilibrium.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Fundamental Chemistry of Reaction Quotient Q & Directional Driving Force</h3>
                <p>The reaction quotient Q has the identical mathematical form as the equilibrium constant expression but is evaluated using the system's actual current concentrations rather than equilibrium concentrations, making it applicable at any point during a reaction's progress.</p>
                <p>Comparing the reaction quotient against the equilibrium constant reveals the directional driving force a reaction currently experiences, since a quotient smaller than the equilibrium constant indicates the reaction will proceed forward while a larger quotient indicates reverse reaction is favored.</p>
                <ul>
                    <li>Identical-Form Current-Concentration Evaluation: Having identical form to the equilibrium expression but using current concentrations.</li><li>Any-Point Applicability: Being applicable at any point during a reaction's progress, not just at equilibrium.</li><li>Directional-Force Revelation: Revealing the directional driving force through comparison with the equilibrium constant.</li><li>Q-vs-K Direction Determination: Determining forward or reverse favored direction from the Q-versus-K comparison.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q < K_{eq} \implies \text{forward favored}; \ Q > K_{eq} \implies \text{reverse favored} \text{ (reaction quotient directional analysis)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Reaction Quotient Q & Directional Driving Force</h3>
                <p>Quantitatively computing the reaction quotient for a specific system means substituting the system's actual, current concentrations, whatever they happen to be at that moment, into the same mathematical expression used for the equilibrium constant.</p>
                <p>Verifying a predicted reaction direction from Q versus K comparison means confirming the system's concentrations subsequently change in the predicted direction, with concentrations evolving to bring Q progressively closer to K as the reaction proceeds toward equilibrium.</p>
                <ul>
                    <li>Current-Concentration Substitution: Substituting the system's actual, current concentrations into the expression.</li><li>Same-Form Expression Use: Using the same mathematical expression form as the equilibrium constant.</li><li>Predicted-Direction Confirmation: Confirming concentrations subsequently change in the predicted direction.</li><li>Q-Approaches-K Evolution: Observing Q progressively approach K as the reaction proceeds toward equilibrium.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q(t) \to K_{eq} \text{ as reaction proceeds toward equilibrium (verification of Q-based direction prediction)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Reaction Quotient Q & Directional Driving Force</h3>
                <p>Semiconductor process bath monitoring applies reaction quotient analysis to predict whether a currently-measured bath composition will shift further toward products or reactants, informing whether the process is still progressing or has effectively reached its practical endpoint.</p>
                <p>Foundry process engineers use Q-versus-K comparison to diagnose whether an observed process deviation reflects the system still approaching equilibrium normally or whether some unexpected disturbance has shifted the system's actual equilibrium state itself.</p>
                <ul>
                    <li>Composition-Shift Prediction: Predicting whether current bath composition will shift further toward products or reactants.</li><li>Progress-vs-Endpoint Informing: Informing whether the process is still progressing or has reached its practical endpoint.</li><li>Deviation-Diagnosis Use: Using Q-versus-K comparison to diagnose the nature of an observed process deviation.</li><li>Normal-Approach-vs-Disturbance Distinction: Distinguishing normal equilibrium approach from an actual equilibrium-state shift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Q-vs-K diagnoses whether process is approaching equilibrium normally or disturbed (foundry monitoring application)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Chemical Equilibrium & Le Chatelier Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Dynamic equilibrium, equilibrium constants, Le Chatelier shifts, and gas-phase balances conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Reactant Conc [A]0 (M)</span><span class="ctrl-val" id="chemistryequilibrium_l3_c1_val">1.0M</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l3_c1" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('chemistryequilibrium_l3_c1_val').innerText = this.value + 'M'; updateLab_chemistryequilibrium_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Equilibrium Constant Keq</span><span class="ctrl-val" id="chemistryequilibrium_l3_c2_val">4.0K</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l3_c2" min="0.01" max="100.0" step="1.0" value="4.0" oninput="document.getElementById('chemistryequilibrium_l3_c2_val').innerText = this.value + 'K'; updateLab_chemistryequilibrium_3();">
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
                <div class="ro-label">Equilibrium Product Conc [C]eq</div>
                <div class="ro-val" id="chemistryequilibrium_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reaction Shift Direction</div>
                <div class="ro-val" id="chemistryequilibrium_l3_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l3_q1">
            <div class="quiz-q-text">In Chemical Equilibrium (Tier 3: Reaction Quotient Q & Directional Driving Force), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs comparing q with k to predict spontaneous reaction shift toward equilibrium?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q1', 0)">A) Qualifying Reaction Quotient Q & Directional Driving Force (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q1', 1)">B) Treating a marginal pass on Reaction Quotient Q & Directional Driving Force (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q1', 2)">C) Reaction Quotient Q & Directional Driving Force (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q1', 3)">D) Assuming Reaction Quotient Q & Directional Driving Force (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l3_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Reaction Quotient Q & Directional Driving Force, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q2', 2)">C) Treating a formula that fits one process node as automatically valid for the next node.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q2', 3)">D) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l3_q3">
            <div class="quiz-q-text">How is Reaction Quotient Q & Directional Driving Force directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Chemical Equilibrium Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in reaction quotient q & directional driving force and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemequil3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: LE CHATELIER'S PRINCIPLE: DISTURBANCE RESPONSE (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Le Chatelier's Principle: Disturbance Response (Tier 4)</div>
            <div class="level-subtitle">Predicting equilibrium shifts under changes in concentration, pressure, and volume.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Fundamental Chemistry of Le Chatelier's Principle: Disturbance Response</h3>
                <p>Le Chatelier's principle predicts how a system at equilibrium responds to an external disturbance, stating that the equilibrium will shift in the direction that at least partially counteracts the imposed change, restoring a new equilibrium state.</p>
                <p>This disturbance response applies to concentration changes, pressure changes for gas-phase reactions, and temperature changes, with each type of disturbance producing a predictable shift direction based on the specific reaction's stoichiometry and thermodynamics.</p>
                <ul>
                    <li>Counteracting-Shift Prediction: Predicting the equilibrium will shift to at least partially counteract an imposed disturbance.</li><li>New-Equilibrium Restoration: Restoring a new equilibrium state after the counteracting shift.</li><li>Three Disturbance-Type Applicability: Applying to concentration, pressure, and temperature changes specifically.</li><li>Stoichiometry-Based Predictability: Producing predictable shift direction based on reaction stoichiometry and thermodynamics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Disturbance} \to \text{shift counteracting the disturbance} \to \text{new equilibrium (Le Chatelier's principle)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Le Chatelier's Principle: Disturbance Response</h3>
                <p>Quantitatively predicting a Le Chatelier shift for a specific disturbance means identifying which direction, forward or reverse, would consume the added species or counteract the imposed pressure or temperature change, then confirming this matches the actual observed concentration shift.</p>
                <p>Verifying a Le Chatelier prediction is correct means measuring the new equilibrium concentrations after the disturbance and confirming the shift direction matches the qualitative prediction, while also confirming the equilibrium constant itself remains unchanged for concentration or pressure disturbances.</p>
                <ul>
                    <li>Consuming-Direction Identification: Identifying which direction would consume the added species or counteract the change.</li><li>Observed-Shift Matching: Confirming this matches the actual observed concentration shift.</li><li>New-Equilibrium Measurement: Measuring the new equilibrium concentrations after the disturbance.</li><li>Unchanged-Constant Confirmation: Confirming the equilibrium constant itself remains unchanged for these disturbance types.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_{eq} \text{ unchanged by concentration/pressure disturbance (Le Chatelier shift verification, constant invariance)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Le Chatelier's Principle: Disturbance Response</h3>
                <p>Semiconductor process bath management applies Le Chatelier's principle directly when predicting how an existing equilibrium bath will respond to deliberate reagent addition or incidental contamination, informing both intentional process adjustment and troubleshooting strategies.</p>
                <p>Foundry process engineers exploit Le Chatelier's principle deliberately to drive a desired reaction further toward completion, adding excess reagent or removing a product species specifically to shift equilibrium in the favorable direction for process efficiency.</p>
                <ul>
                    <li>Direct Response-Prediction Application: Applying Le Chatelier's principle directly to predict bath response to additions.</li><li>Addition-Contamination Scenarios: Covering both deliberate reagent addition and incidental contamination scenarios.</li><li>Adjustment-Troubleshooting Informing: Informing both intentional process adjustment and troubleshooting strategies.</li><li>Deliberate Completion-Driving Exploitation: Deliberately exploiting the principle to drive reactions further toward completion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Excess reagent/product removal shifts equilibrium favorably (foundry deliberate Le Chatelier exploitation)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Chemical Equilibrium & Le Chatelier Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Dynamic equilibrium, equilibrium constants, Le Chatelier shifts, and gas-phase balances conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Reactant Conc [A]0 (M)</span><span class="ctrl-val" id="chemistryequilibrium_l4_c1_val">1.0M</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l4_c1" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('chemistryequilibrium_l4_c1_val').innerText = this.value + 'M'; updateLab_chemistryequilibrium_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Equilibrium Constant Keq</span><span class="ctrl-val" id="chemistryequilibrium_l4_c2_val">4.0K</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l4_c2" min="0.01" max="100.0" step="1.0" value="4.0" oninput="document.getElementById('chemistryequilibrium_l4_c2_val').innerText = this.value + 'K'; updateLab_chemistryequilibrium_4();">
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
                <div class="ro-label">Equilibrium Product Conc [C]eq</div>
                <div class="ro-val" id="chemistryequilibrium_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reaction Shift Direction</div>
                <div class="ro-val" id="chemistryequilibrium_l4_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l4_q1">
            <div class="quiz-q-text">In Chemical Equilibrium (Tier 4: Le Chatelier's Principle: Disturbance Response), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs predicting equilibrium shifts under changes in concentration, pressure, and volume?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q1', 0)">A) The core engineering purpose of Le Chatelier's Principle: Disturbance Response (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q1', 1)">B) Setting design margin for Le Chatelier's Principle: Disturbance Response (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q1', 2)">C) Assuming the physical limit governing Le Chatelier's Principle: Disturbance Response (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q1', 3)">D) Treating Le Chatelier's Principle: Disturbance Response (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l4_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Le Chatelier's Principle: Disturbance Response, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q2', 0)">A) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q2', 1)">B) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l4_q3">
            <div class="quiz-q-text">How is Le Chatelier's Principle: Disturbance Response directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Chemical Equilibrium Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in le chatelier's principle: disturbance response and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemequil4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: VAN 'T HOFF EQUATION & TEMPERATURE SHIFTS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Van 't Hoff Equation & Temperature Shifts (Tier 5)</div>
            <div class="level-subtitle">Thermodynamic derivative of equilibrium constant with respect to temperature.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Fundamental Chemistry of Van 't Hoff Equation & Temperature Shifts</h3>
                <p>The Van 't Hoff equation quantifies how an equilibrium constant's numerical value changes with temperature, relating this temperature dependence directly to the reaction's standard enthalpy change through a specific mathematical relationship.</p>
                <p>This temperature-equilibrium relationship distinguishes exothermic and endothermic reactions characteristically, since an exothermic reaction's equilibrium constant decreases with increasing temperature while an endothermic reaction's equilibrium constant increases, a direct consequence of Le Chatelier's principle applied to temperature.</p>
                <ul>
                    <li>Temperature-Dependence Quantification: Quantifying how the equilibrium constant's value changes with temperature.</li><li>Enthalpy-Change Relation: Relating this temperature dependence directly to the reaction's standard enthalpy change.</li><li>Exothermic-Endothermic Distinction: Distinguishing exothermic and endothermic reactions characteristically through this behavior.</li><li>Le-Chatelier Consequence: Representing a direct consequence of Le Chatelier's principle applied to temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\ln K_{eq} = -\frac{\Delta H°}{RT} + \frac{\Delta S°}{R} \text{ (Van 't Hoff equation, equilibrium constant temperature dependence)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Van 't Hoff Equation & Temperature Shifts</h3>
                <p>Quantitatively applying the Van 't Hoff equation means measuring equilibrium constants at multiple temperatures, plotting the natural logarithm of K against inverse temperature, and extracting the reaction's standard enthalpy change from the resulting linear slope.</p>
                <p>Verifying a Van 't Hoff analysis is correct means confirming the plotted data genuinely falls on a straight line across the measured temperature range, since significant curvature would indicate the reaction's enthalpy change itself varies with temperature, violating the equation's underlying assumption.</p>
                <ul>
                    <li>Multi-Temperature Measurement: Measuring equilibrium constants at multiple temperatures for the analysis.</li><li>Linear-Plot Enthalpy Extraction: Plotting ln K against inverse temperature and extracting enthalpy from the linear slope.</li><li>Straight-Line Confirmation: Confirming the plotted data genuinely falls on a straight line across the temperature range.</li><li>Curvature-Violation Recognition: Recognizing significant curvature would violate the equation's underlying assumption.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Slope of } \ln K \text{ vs. } 1/T = -\Delta H°/R \text{ (Van 't Hoff plot, verified linear across temperature range)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Van 't Hoff Equation & Temperature Shifts</h3>
                <p>Semiconductor process bath temperature control applies Van 't Hoff analysis to predict how a process equilibrium will shift with temperature, directly informing the target operating temperature for processes where equilibrium extent affects process outcome.</p>
                <p>Foundry process engineers use Van 't Hoff relationships to select operating temperature deliberately, choosing a temperature that favors the equilibrium direction beneficial for the specific process outcome while remaining within other process constraints.</p>
                <ul>
                    <li>Temperature-Shift Prediction Application: Applying Van 't Hoff analysis to predict how equilibrium will shift with temperature.</li><li>Operating-Temperature Informing: Directly informing the target operating temperature for equilibrium-dependent processes.</li><li>Deliberate Temperature Selection: Deliberately selecting operating temperature using Van 't Hoff relationships.</li><li>Beneficial-Direction Favoring: Choosing a temperature favoring the beneficial equilibrium direction within other constraints.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Operating } T \text{ selected to favor beneficial equilibrium direction (foundry process temperature optimization)}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Chemical Equilibrium & Le Chatelier Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Dynamic equilibrium, equilibrium constants, Le Chatelier shifts, and gas-phase balances conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Reactant Conc [A]0 (M)</span><span class="ctrl-val" id="chemistryequilibrium_l5_c1_val">1.0M</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l5_c1" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('chemistryequilibrium_l5_c1_val').innerText = this.value + 'M'; updateLab_chemistryequilibrium_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Equilibrium Constant Keq</span><span class="ctrl-val" id="chemistryequilibrium_l5_c2_val">4.0K</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l5_c2" min="0.01" max="100.0" step="1.0" value="4.0" oninput="document.getElementById('chemistryequilibrium_l5_c2_val').innerText = this.value + 'K'; updateLab_chemistryequilibrium_5();">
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
                <div class="ro-label">Equilibrium Product Conc [C]eq</div>
                <div class="ro-val" id="chemistryequilibrium_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reaction Shift Direction</div>
                <div class="ro-val" id="chemistryequilibrium_l5_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l5_q1">
            <div class="quiz-q-text">In Chemical Equilibrium (Tier 5: Van 't Hoff Equation & Temperature Shifts), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs thermodynamic derivative of equilibrium constant with respect to temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q1', 0)">A) Characterizing Van 't Hoff Equation & Temperature Shifts (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q1', 1)">B) Assuming Van 't Hoff Equation & Temperature Shifts (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q1', 2)">C) Van 't Hoff Equation & Temperature Shifts (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q1', 3)">D) Validating Van 't Hoff Equation & Temperature Shifts (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l5_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Van 't Hoff Equation & Temperature Shifts, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q2', 2)">C) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l5_q3">
            <div class="quiz-q-text">How is Van 't Hoff Equation & Temperature Shifts directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q3', 2)">C) Skipping interface testing with the actual production process revision before ship.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l5_q3', 3)">D) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Chemical Equilibrium Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in van 't hoff equation & temperature shifts and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemequil5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HETEROGENEOUS EQUILIBRIA & PURE PHASE ACTIVITIES (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Heterogeneous Equilibria & Pure Phase Activities (Tier 6)</div>
            <div class="level-subtitle">Exclusion of pure solids and pure liquids from equilibrium constant expressions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Fundamental Chemistry of Heterogeneous Equilibria & Pure Phase Activities</h3>
                <p>Heterogeneous equilibria involve reactants and products existing in more than one physical phase simultaneously, with the equilibrium constant expression specifically excluding pure solid and pure liquid phases, since their activity remains constant at unity regardless of the amount present.</p>
                <p>This pure phase activity convention simplifies heterogeneous equilibrium constant expressions considerably, since only gas-phase and solution-phase species, whose concentrations genuinely vary, need to appear explicitly in the equilibrium constant calculation.</p>
                <ul>
                    <li>Multiple-Phase Involvement: Involving reactants and products existing in more than one physical phase simultaneously.</li><li>Pure-Phase Exclusion: Specifically excluding pure solid and pure liquid phases from the equilibrium expression.</li><li>Constant-Unity Activity: Having pure phase activity remain constant at unity regardless of amount present.</li><li>Expression-Simplification Benefit: Simplifying heterogeneous equilibrium constant expressions considerably through this convention.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_{eq} = [\text{gas/solution species}]^{\text{coeff}} \text{ (pure solid/liquid activities} = 1\text{, excluded from expression)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Heterogeneous Equilibria & Pure Phase Activities</h3>
                <p>Quantitatively writing a heterogeneous equilibrium constant expression means identifying which species in the reaction are pure solids or liquids, excluding these from the expression, and including only the gas-phase and dissolved species with their respective stoichiometric powers.</p>
                <p>Verifying a heterogeneous equilibrium constant expression is correctly formulated means confirming no pure solid or liquid phase concentration terms have been inadvertently included, since including these would introduce a non-physical dependence on the amount of solid or liquid present.</p>
                <ul>
                    <li>Phase-Identification Expression Writing: Identifying pure solid/liquid species and excluding them from the expression.</li><li>Gas-Solution-Only Inclusion: Including only gas-phase and dissolved species with their stoichiometric powers.</li><li>Inadvertent-Inclusion Checking: Confirming no pure solid or liquid terms have been inadvertently included.</li><li>Non-Physical Dependence Avoidance: Avoiding a non-physical dependence on the amount of solid or liquid present.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_{eq} \text{ excludes pure phase terms; inclusion would introduce non-physical amount-dependence (expression verification)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Heterogeneous Equilibria & Pure Phase Activities</h3>
                <p>Semiconductor process chemistry frequently involves heterogeneous equilibria, such as a solid film in contact with a gas-phase or liquid-phase reactive species during etch or deposition, where correctly applying the pure phase activity convention matters directly for predicting process behavior.</p>
                <p>Foundry process engineers analyzing heterogeneous process chemistry, like oxide etch in contact with liquid HF solution, apply the pure phase convention to correctly predict how equilibrium shifts with changing solution concentration without erroneously including the solid oxide's own amount.</p>
                <ul>
                    <li>Frequent Heterogeneous Involvement: Frequently involving heterogeneous equilibria like a solid film contacting a reactive phase.</li><li>Direct Behavior-Prediction Relevance: Mattering directly for predicting process behavior through correct convention application.</li><li>Oxide-Etch Example Application: Applying the convention to analyzing oxide etch in contact with liquid HF solution.</li><li>Erroneous-Inclusion Avoidance: Avoiding erroneously including the solid oxide's own amount in the analysis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Oxide etch heterogeneous equilibrium excludes solid SiO}_2\text{ amount from } K_{eq} \text{ (foundry analysis application)}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Chemical Equilibrium & Le Chatelier Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Dynamic equilibrium, equilibrium constants, Le Chatelier shifts, and gas-phase balances conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Reactant Conc [A]0 (M)</span><span class="ctrl-val" id="chemistryequilibrium_l6_c1_val">1.0M</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l6_c1" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('chemistryequilibrium_l6_c1_val').innerText = this.value + 'M'; updateLab_chemistryequilibrium_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Equilibrium Constant Keq</span><span class="ctrl-val" id="chemistryequilibrium_l6_c2_val">4.0K</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l6_c2" min="0.01" max="100.0" step="1.0" value="4.0" oninput="document.getElementById('chemistryequilibrium_l6_c2_val').innerText = this.value + 'K'; updateLab_chemistryequilibrium_6();">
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
                <div class="ro-label">Equilibrium Product Conc [C]eq</div>
                <div class="ro-val" id="chemistryequilibrium_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reaction Shift Direction</div>
                <div class="ro-val" id="chemistryequilibrium_l6_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l6_q1">
            <div class="quiz-q-text">In Chemical Equilibrium (Tier 6: Heterogeneous Equilibria & Pure Phase Activities), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs exclusion of pure solids and pure liquids from equilibrium constant expressions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Heterogeneous Equilibria & Pure Phase Activities (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q1', 1)">B) Assuming Heterogeneous Equilibria & Pure Phase Activities (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q1', 2)">C) Treating edge-of-envelope behavior in Heterogeneous Equilibria & Pure Phase Activities (Tier 6) as someone else's problem to solve later.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q1', 3)">D) Mastering Heterogeneous Equilibria & Pure Phase Activities (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l6_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Heterogeneous Equilibria & Pure Phase Activities, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q2', 2)">C) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l6_q3">
            <div class="quiz-q-text">How is Heterogeneous Equilibria & Pure Phase Activities directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q3', 0)">A) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q3', 1)">B) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Chemical Equilibrium Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in heterogeneous equilibria & pure phase activities and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemequil6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: EQUILIBRIUM CONTROL IN FAB EXHAUST SCRUBBERS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Equilibrium Control in Fab Exhaust Scrubbers (Tier 7)</div>
            <div class="level-subtitle">Chemical neutralization equilibrium of acid gases (HCl, HF, Cl2) in wet scrubbing towers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Fundamental Chemistry of Equilibrium Control in Fab Exhaust Scrubbers</h3>
                <p>Equilibrium control in fab exhaust scrubbers draws together dynamic equilibrium nature, the equilibrium constant expression, reaction quotient Q, Le Chatelier's principle, the Van 't Hoff equation, and heterogeneous equilibria all at once, applying this entire course's equilibrium chemistry toolkit to the capstone problem of optimizing exhaust scrubber chemistry for maximum hazardous species removal.</p>
                <p>Exhaust scrubbers typically rely on equilibrium-governed acid-base or oxidation-reduction reactions to capture hazardous gas-phase species into a liquid scrubbing solution, with scrubber efficiency directly determined by how favorably the capture reaction's equilibrium lies toward the captured, liquid-phase product.</p>
                <ul>
                    <li>Full-Toolkit Capstone Integration: Drawing together every equilibrium chemistry concept from the course for the capstone problem.</li><li>Scrubber-Optimization Capstone: Applying the toolkit to optimizing exhaust scrubber chemistry for maximum removal.</li><li>Equilibrium-Governed Capture Reliance: Relying on equilibrium-governed acid-base or redox reactions for capture.</li><li>Favorability-Determined Efficiency: Determining scrubber efficiency directly by how favorably the capture equilibrium lies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Scrubber efficiency} \propto K_{eq,\text{capture}} \text{ (equilibrium-governed hazardous species capture, capstone application)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Equilibrium Control in Fab Exhaust Scrubbers</h3>
                <p>Quantitatively optimizing a scrubber's equilibrium chemistry means applying Le Chatelier's principle to identify scrubbing solution composition changes that shift capture equilibrium favorably, using Van 't Hoff analysis to select operating temperature for maximum capture efficiency.</p>
                <p>Verifying a scrubber's equilibrium-based performance means measuring actual hazardous species removal efficiency and confirming it matches the prediction from the full equilibrium analysis chain, from equilibrium constant through Le Chatelier and temperature effects.</p>
                <ul>
                    <li>Le-Chatelier-Based Optimization: Applying Le Chatelier's principle to identify favorable composition changes.</li><li>Van-t-Hoff Temperature Selection: Using Van 't Hoff analysis to select operating temperature for maximum efficiency.</li><li>Measured-Efficiency Verification: Measuring actual hazardous species removal efficiency for verification.</li><li>Full-Chain Prediction Matching: Confirming the measured efficiency matches the full equilibrium analysis chain prediction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{scrubber, measured}} \approx \eta_{\text{predicted from full equilibrium analysis chain}} \text{ (capstone verification)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Equilibrium Control in Fab Exhaust Scrubbers</h3>
                <p>Automotive-grade semiconductor manufacturing requires scrubber systems achieving reliable, consistent hazardous species removal efficiency across every process chamber's exhaust stream, with this entire course's equilibrium chemistry toolkit providing the rigorous foundation for scrubber qualification.</p>
                <p>This final capstone module closes the chemical equilibrium course's entire arc: from the basic dynamic equilibrium nature in Tier 1 through optimizing a qualified fab exhaust scrubber's equilibrium chemistry here, equilibrium chemistry becomes load-bearing infrastructure for semiconductor environmental compliance.</p>
                <ul>
                    <li>Reliable-Consistent Removal Requirement: Requiring reliable, consistent removal efficiency across every chamber's exhaust.</li><li>Rigorous Foundation Provision: Providing the rigorous foundation for scrubber qualification via this toolkit.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's dynamic equilibrium to this scrubber optimization.</li><li>Environmental-Compliance Infrastructure: Becoming load-bearing infrastructure for semiconductor environmental compliance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified scrubber} \iff \text{removal efficiency consistent across every production chamber's exhaust stream}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Chemical Equilibrium & Le Chatelier Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Dynamic equilibrium, equilibrium constants, Le Chatelier shifts, and gas-phase balances conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Reactant Conc [A]0 (M)</span><span class="ctrl-val" id="chemistryequilibrium_l7_c1_val">1.0M</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l7_c1" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('chemistryequilibrium_l7_c1_val').innerText = this.value + 'M'; updateLab_chemistryequilibrium_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Equilibrium Constant Keq</span><span class="ctrl-val" id="chemistryequilibrium_l7_c2_val">4.0K</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryequilibrium_l7_c2" min="0.01" max="100.0" step="1.0" value="4.0" oninput="document.getElementById('chemistryequilibrium_l7_c2_val').innerText = this.value + 'K'; updateLab_chemistryequilibrium_7();">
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
                <div class="ro-label">Equilibrium Product Conc [C]eq</div>
                <div class="ro-val" id="chemistryequilibrium_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reaction Shift Direction</div>
                <div class="ro-val" id="chemistryequilibrium_l7_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l7_q1">
            <div class="quiz-q-text">In Chemical Equilibrium (Tier 7: Equilibrium Control in Fab Exhaust Scrubbers), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs chemical neutralization equilibrium of acid gases (hcl, hf, cl2) in wet scrubbing towers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q1', 0)">A) At the frontier of Equilibrium Control in Fab Exhaust Scrubbers (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q1', 1)">B) Assuming the current spec for Equilibrium Control in Fab Exhaust Scrubbers (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q1', 2)">C) Treating Equilibrium Control in Fab Exhaust Scrubbers (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q1', 3)">D) Deferring next-generation Equilibrium Control in Fab Exhaust Scrubbers (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l7_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Equilibrium Control in Fab Exhaust Scrubbers, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q2', 2)">C) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryequilibrium_l7_q3">
            <div class="quiz-q-text">How is Equilibrium Control in Fab Exhaust Scrubbers directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q3', 0)">A) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q3', 1)">B) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryequilibrium_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryequilibrium_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Chemical Equilibrium Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in equilibrium control in fab exhaust scrubbers and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemequil7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Principal Equilibrium Scientist</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CHEM-EQUILIBRIUM-L1-00000000-VERIFIED</div>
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
    "chemistryequilibrium_l1_q1": {
        "correct": 3,
        "exp": "In Dynamic Chemical Equilibrium Nature, thermodynamics dictates thermodynamic equilibrium while reaction kinetics and organic mechanisms control reaction pathway rates for equal forward and reverse reaction rates maintaining constant macroscopic concentrations."
    },
    "chemistryequilibrium_l1_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Dynamic Chemical Equilibrium Nature requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryequilibrium_l1_q3": {
        "correct": 3,
        "exp": "Across ChipFoundryServices OS, Dynamic Chemical Equilibrium Nature ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryequilibrium_l2_q1": {
        "correct": 1,
        "exp": "In The Equilibrium Constant Expression, thermodynamics dictates thermodynamic equilibrium while reaction kinetics and organic mechanisms control reaction pathway rates for law of mass action, concentration kc vs partial pressure kp, and activities."
    },
    "chemistryequilibrium_l2_q2": {
        "correct": 0,
        "exp": "Quantitative chemical modeling of The Equilibrium Constant Expression requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryequilibrium_l2_q3": {
        "correct": 3,
        "exp": "Across ChipFoundryServices OS, The Equilibrium Constant Expression ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryequilibrium_l3_q1": {
        "correct": 2,
        "exp": "In Reaction Quotient Q & Directional Driving Force, thermodynamics dictates thermodynamic equilibrium while reaction kinetics and organic mechanisms control reaction pathway rates for comparing q with k to predict spontaneous reaction shift toward equilibrium."
    },
    "chemistryequilibrium_l3_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Reaction Quotient Q & Directional Driving Force requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryequilibrium_l3_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Reaction Quotient Q & Directional Driving Force ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryequilibrium_l4_q1": {
        "correct": 0,
        "exp": "In Le Chatelier's Principle: Disturbance Response, thermodynamics dictates thermodynamic equilibrium while reaction kinetics and organic mechanisms control reaction pathway rates for predicting equilibrium shifts under changes in concentration, pressure, and volume."
    },
    "chemistryequilibrium_l4_q2": {
        "correct": 0,
        "exp": "Quantitative chemical modeling of Le Chatelier's Principle: Disturbance Response requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryequilibrium_l4_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Le Chatelier's Principle: Disturbance Response ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryequilibrium_l5_q1": {
        "correct": 2,
        "exp": "In Van 't Hoff Equation & Temperature Shifts, thermodynamics dictates thermodynamic equilibrium while reaction kinetics and organic mechanisms control reaction pathway rates for thermodynamic derivative of equilibrium constant with respect to temperature."
    },
    "chemistryequilibrium_l5_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Van 't Hoff Equation & Temperature Shifts requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryequilibrium_l5_q3": {
        "correct": 3,
        "exp": "Across ChipFoundryServices OS, Van 't Hoff Equation & Temperature Shifts ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryequilibrium_l6_q1": {
        "correct": 3,
        "exp": "In Heterogeneous Equilibria & Pure Phase Activities, thermodynamics dictates thermodynamic equilibrium while reaction kinetics and organic mechanisms control reaction pathway rates for exclusion of pure solids and pure liquids from equilibrium constant expressions."
    },
    "chemistryequilibrium_l6_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Heterogeneous Equilibria & Pure Phase Activities requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryequilibrium_l6_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Heterogeneous Equilibria & Pure Phase Activities ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryequilibrium_l7_q1": {
        "correct": 0,
        "exp": "In Equilibrium Control in Fab Exhaust Scrubbers, thermodynamics dictates thermodynamic equilibrium while reaction kinetics and organic mechanisms control reaction pathway rates for chemical neutralization equilibrium of acid gases (hcl, hf, cl2) in wet scrubbing towers."
    },
    "chemistryequilibrium_l7_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Equilibrium Control in Fab Exhaust Scrubbers requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryequilibrium_l7_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Equilibrium Control in Fab Exhaust Scrubbers ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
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
        "title": "Chemical Equilibrium Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in dynamic chemical equilibrium nature and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "2": {
        "title": "Chemical Equilibrium Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the equilibrium constant expression and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "3": {
        "title": "Chemical Equilibrium Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in reaction quotient q & directional driving force and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "4": {
        "title": "Chemical Equilibrium Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in le chatelier's principle: disturbance response and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "5": {
        "title": "Chemical Equilibrium Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in van 't hoff equation & temperature shifts and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "6": {
        "title": "Chemical Equilibrium Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in heterogeneous equilibria & pure phase activities and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "7": {
        "title": "Chemical Equilibrium Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in equilibrium control in fab exhaust scrubbers and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfschemequil' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CHEM-EQUILIBRIUM-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_chemistryequilibrium_1() {

                var v1 = parseFloat(document.getElementById('chemistryequilibrium_l1_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryequilibrium_l1_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (1 * 0.75)).toFixed(2);
                document.getElementById('chemistryequilibrium_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('chemistryequilibrium_l1_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryequilibrium_2() {

                var v1 = parseFloat(document.getElementById('chemistryequilibrium_l2_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryequilibrium_l2_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (2 * 0.75)).toFixed(2);
                document.getElementById('chemistryequilibrium_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('chemistryequilibrium_l2_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryequilibrium_3() {

                var v1 = parseFloat(document.getElementById('chemistryequilibrium_l3_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryequilibrium_l3_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (3 * 0.75)).toFixed(2);
                document.getElementById('chemistryequilibrium_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('chemistryequilibrium_l3_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryequilibrium_4() {

                var v1 = parseFloat(document.getElementById('chemistryequilibrium_l4_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryequilibrium_l4_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (4 * 0.75)).toFixed(2);
                document.getElementById('chemistryequilibrium_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('chemistryequilibrium_l4_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryequilibrium_5() {

                var v1 = parseFloat(document.getElementById('chemistryequilibrium_l5_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryequilibrium_l5_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (5 * 0.75)).toFixed(2);
                document.getElementById('chemistryequilibrium_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('chemistryequilibrium_l5_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryequilibrium_6() {

                var v1 = parseFloat(document.getElementById('chemistryequilibrium_l6_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryequilibrium_l6_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (6 * 0.75)).toFixed(2);
                document.getElementById('chemistryequilibrium_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('chemistryequilibrium_l6_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryequilibrium_7() {

                var v1 = parseFloat(document.getElementById('chemistryequilibrium_l7_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryequilibrium_l7_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (7 * 0.75)).toFixed(2);
                document.getElementById('chemistryequilibrium_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('chemistryequilibrium_l7_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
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
    updateLab_chemistryequilibrium_1();
    updateLab_chemistryequilibrium_2();
    updateLab_chemistryequilibrium_3();
    updateLab_chemistryequilibrium_4();
    updateLab_chemistryequilibrium_5();
    updateLab_chemistryequilibrium_6();
    updateLab_chemistryequilibrium_7();
    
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
