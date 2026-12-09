<?php
// CFS Indefinite Integrals
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Indefinite Integrals | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Indefinite Integrals: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. An indefinite integral represents a family of antiderivatives: int f(x)dx = F(x) + C, where F'(x) = f(x). The constant C represents the infinite family of functions sharing the same derivative.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusindefiniteintegrals.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Indefinite Integrals | CFS Masterclasses">
    <meta property="og:description" content="An indefinite integral represents a family of antiderivatives: int f(x)dx = F(x) + C, where F'(x) = f(x). The constant C represents the infinite family of functions sharing the same derivative.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusindefiniteintegrals.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusindefiniteintegrals.php" style="color: #76b900; font-weight: 700;">Indefinite Integrals <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Antiderivatives & The Constant of Integration
    </div>
    <h1>Indefinite Integrals</h1>
    <p>An indefinite integral represents a family of antiderivatives: int f(x)dx = F(x) + C, where F'(x) = f(x). The constant C represents the infinite family of functions sharing the same derivative.</p>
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

<!-- LEVEL 1: DEFINITION OF THE ANTIDERIVATIVE AND INDEFINITE INTEGRAL (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Definition of the Antiderivative and Indefinite Integral (Tier 1)</div>
            <div class="level-subtitle">Inverting differentiation: finding all parent functions whose slope field matches f(x).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Definition of the Antiderivative and Indefinite Integral</h3>
                <p>An antiderivative of a function is any function whose own derivative equals the original function back again, and the indefinite integral collects every single such antiderivative into one symbolic expression representing the entire family of functions sharing that same derivative.</p>
                <p>This reversal relationship directly inverts the differentiation process covered elsewhere in this course, meaning indefinite integration answers the question of which function, when differentiated, would produce the given function as its result.</p>
                <ul>
                    <li>Derivative-Reversal Definition: Defining an antiderivative as any function whose own derivative equals the original function back again.</li><li>Entire Family Collection: Collecting every single antiderivative into one symbolic expression representing the entire family.</li><li>Direct Differentiation Inversion: Directly inverting the differentiation process covered elsewhere in the course.</li><li>Which-Function Question: Answering the question of which function, when differentiated, produces the given function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$F'(x) = f(x) \implies \int f(x)\,dx = F(x) + C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Definition of the Antiderivative and Indefinite Integral</h3>
                <p>Quantitatively verifying a proposed antiderivative means differentiating the candidate function directly and confirming the result exactly matches the original integrand, a direct, mechanical check that provides immediate confidence in an indefinite integral computation without any additional reasoning.</p>
                <p>This verification technique is uniquely valuable precisely because differentiation is almost always easier than integration, letting a student check even a difficult integration result quickly and reliably by simply differentiating the proposed answer.</p>
                <ul>
                    <li>Direct Candidate Differentiation: Differentiating the candidate antiderivative function directly to check its correctness.</li><li>Exact Match Confirmation: Confirming the differentiated result exactly matches the original integrand.</li><li>Immediate Mechanical Confidence: Providing immediate confidence through a direct, mechanical check without additional reasoning.</li><li>Easier-Direction Verification Value: Exploiting that differentiation is almost always easier than integration for reliable checking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}\left[\frac{x^3}{3} + C\right] = x^2 \\ \implies \int x^2\,dx = \frac{x^3}{3} + C \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Definition of the Antiderivative and Indefinite Integral</h3>
                <p>Semiconductor process modeling frequently requires recovering a cumulative quantity, such as total implanted dose, from a known instantaneous rate function, and this recovery is precisely an antiderivative computation applied to the measured or modeled rate function.</p>
                <p>Recognizing a process-engineering question as fundamentally an antiderivative problem, rather than approaching it as an unfamiliar physical puzzle each time, lets an engineer apply this course's systematic integration techniques directly rather than reinventing an ad-hoc approach for each new process scenario.</p>
                <ul>
                    <li>Cumulative Quantity Recovery: Recovering a cumulative quantity like total implanted dose from a known instantaneous rate function.</li><li>Antiderivative Problem Recognition: Recognizing this recovery precisely as an antiderivative computation applied to the rate function.</li><li>Systematic Technique Application: Applying systematic integration techniques directly rather than an ad-hoc approach.</li><li>Avoided Reinvention: Avoiding reinventing an ad-hoc approach for each new process engineering scenario.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Dose}(t) = \int \phi(t)\,dt + C \\ \text{(cumulative dose from the flux)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Antiderivative Family & Integral Curve Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying antiderivative families, the arbitrary constant C, initial value problems, and antiderivative tables conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Constant C</span><span class="ctrl-val" id="calculusindefiniteintegrals_l1_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l1_c1" min="-5.0" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l1_c1_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Power p</span><span class="ctrl-val" id="calculusindefiniteintegrals_l1_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l1_c2" min="-2.0" max="4.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l1_c2_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_1();">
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
                <div class="ro-label">Antiderivative F(x) + C</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Integral Curve Family</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l1_q1">
            <div class="quiz-q-text">What does $\int f(x)\,dx = F(x) + C$ mean?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q1', 0)">A) $F'(x) = f(x)$, and every antiderivative has the form $F + C$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q1', 1)">B) $f$ is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q1', 2)">C) The integral is a single number.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q1', 3)">D) $F$ is the derivative of $f$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l1_q2">
            <div class="quiz-q-text">How can you check that $\int x^2\,dx = \frac{x^3}{3} + C$ is correct?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q2', 0)">A) By integrating again.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q2', 1)">B) By differentiating $\frac{x^3}{3} + C$ and getting $x^2$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q2', 2)">C) By setting $x = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q2', 3)">D) It cannot be checked.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l1_q3">
            <div class="quiz-q-text">Implant flux $\phi(t)$ is integrated to get dose. What does the constant $C$ represent physically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q3', 0)">A) Nothing</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q3', 1)">B) The beam energy</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q3', 2)">C) The dose already present at the reference time</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l1_q3', 3)">D) The ion mass</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Indefinite Integrals Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in definition of the antiderivative and indefinite integral and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcindef1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE ESSENTIAL ROLE OF THE INTEGRATION CONSTANT C (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Essential Role of the Integration Constant C (Tier 2)</div>
            <div class="level-subtitle">Why omitting +C causes mathematical collapse in differential equations and physics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Essential Role of the Integration Constant C</h3>
                <p>The integration constant C appears in every indefinite integral specifically because differentiation destroys information about a function's vertical position, meaning infinitely many functions, each differing only by a constant vertical shift, all share exactly the same derivative.</p>
                <p>Omitting this constant is a genuine mathematical error, not a minor stylistic omission, since without it the indefinite integral notation would incorrectly claim to represent only one specific antiderivative rather than the entire family of equally-valid antiderivatives that actually share the given derivative.</p>
                <ul>
                    <li>Vertical-Shift Information Loss: Appearing because differentiation destroys information about a function's vertical position.</li><li>Infinitely Many Shared-Derivative Functions: Having infinitely many functions differing only by vertical shift share the same derivative.</li><li>Genuine Mathematical Error Without It: Representing a genuine mathematical error, not a minor stylistic omission, if omitted.</li><li>Entire Family Representation: Correctly representing the entire family of equally-valid antiderivatives, not just one.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}(x^2 + 5) = \frac{d}{dx}(x^2 - 3) = 2x \\ \text{(antiderivatives differ by a constant)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Essential Role of the Integration Constant C</h3>
                <p>Quantitatively determining the specific value of C for a particular application means using an additional piece of information beyond the derivative relationship itself, typically a known function value at one specific point, to pin down exactly which member of the antiderivative family applies.</p>
                <p>This constant-determination step transforms the general, C-containing antiderivative family into one single, specific function appropriate to the particular physical or mathematical situation at hand, a transition this course's initial value problem techniques covered later will formalize fully.</p>
                <ul>
                    <li>Additional-Information Requirement: Using an additional piece of information beyond the derivative relationship to determine C.</li><li>Known-Point Pinning: Pinning down the specific C value typically using a known function value at one specific point.</li><li>Family-to-Single-Function Transition: Transforming the general antiderivative family into one single, specific function.</li><li>Formalization Preview: Previewing the initial value problem techniques this course formalizes fully later.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} F(x) = x^2 + C,\quad F(0) = 5 \\ \implies C = 5,\quad F(x) = x^2 + 5 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Essential Role of the Integration Constant C</h3>
                <p>Process engineers determine the integration constant in a dose-accumulation calculation using the physically obvious boundary condition that zero time has elapsed means zero dose has accumulated, pinning the otherwise-arbitrary constant to the single physically meaningful value appropriate to that specific process.</p>
                <p>Getting this constant wrong, or omitting it entirely, would produce a dose-accumulation model that's offset from physical reality by an arbitrary, unphysical amount, even though the model's underlying rate function and overall shape would otherwise be computed correctly.</p>
                <ul>
                    <li>Physical Boundary Condition Use: Using the physically obvious condition that zero elapsed time means zero accumulated dose.</li><li>Single Physically Meaningful Value: Pinning the constant to the single physically meaningful value for that specific process.</li><li>Offset-From-Reality Risk: Risking a dose model offset from physical reality by an arbitrary, unphysical amount if wrong.</li><li>Otherwise-Correct Shape: Occurring even though the underlying rate function and overall shape are computed correctly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Dose}(t) = \int \phi\,dt + C \\ \text{Dose}(0) = 0 \implies C \text{ fixed} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Antiderivative Family & Integral Curve Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying antiderivative families, the arbitrary constant C, initial value problems, and antiderivative tables conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Constant C</span><span class="ctrl-val" id="calculusindefiniteintegrals_l2_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l2_c1" min="-5.0" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l2_c1_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Power p</span><span class="ctrl-val" id="calculusindefiniteintegrals_l2_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l2_c2" min="-2.0" max="4.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l2_c2_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_2();">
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
                <div class="ro-label">Antiderivative F(x) + C</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Integral Curve Family</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l2_q1">
            <div class="quiz-q-text">Why are $x^2 + 5$ and $x^2 - 3$ both antiderivatives of $2x$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q1', 0)">A) Because $5 = -3$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q1', 1)">B) Because $2x$ is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q1', 2)">C) They are not.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q1', 3)">D) Because they differ by a constant, which has zero derivative.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l2_q2">
            <div class="quiz-q-text">If $F(x) = x^2 + C$ and $F(2) = 1$, what is $C$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q2', 0)">A) $-3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q2', 1)">B) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q2', 2)">C) $3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q2', 3)">D) $5$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l2_q3">
            <div class="quiz-q-text">Why does dropping $+C$ cause errors in process models?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q3', 0)">A) It makes integrals larger.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q3', 1)">B) Because the constant carries the initial state, such as starting dose or temperature, and omitting it fixes that state to zero by accident.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q3', 2)">C) Because constants are always large.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l2_q3', 3)">D) It causes no error.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Indefinite Integrals Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the essential role of the integration constant c and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcindef2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE POWER RULE FOR INTEGRATION AND THE LOGARITHMIC SINGULARITY (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Power Rule for Integration and the Logarithmic Singularity (Tier 3)</div>
            <div class="level-subtitle">Integrating x^n for all real exponents and resolving the critical 1/x harmonic exception.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Power Rule for Integration and the Logarithmic Singularity</h3>
                <p>The power rule for integration reverses the power rule for differentiation, raising the exponent by one and dividing by the new exponent, a formula that works for every real exponent except exactly negative one, where the formula's own division-by-zero breaks down.</p>
                <p>This single excluded exponent, negative one, isn't a minor technical footnote but requires an entirely different antiderivative, the natural logarithm of the absolute value of x, revealing that the integral of one over x is qualitatively different in kind from every other power-rule integral.</p>
                <ul>
                    <li>Differentiation Power Rule Reversal: Reversing the power rule for differentiation by raising the exponent and dividing by the new one.</li><li>Universal Exponent Coverage: Working for every real exponent except exactly negative one.</li><li>Division-by-Zero Breakdown: Breaking down at negative one due to the formula's own division-by-zero.</li><li>Qualitatively Different Exception: Requiring an entirely different, qualitatively different antiderivative at this excluded exponent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int x^n\,dx = \frac{x^{n+1}}{n+1} + C \ \ (n \neq -1) \\ \int \frac{dx}{x} = \ln|x| + C \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Power Rule for Integration and the Logarithmic Singularity</h3>
                <p>Quantitatively applying the power rule means identifying the exponent in a given power function, verifying it isn't negative one, raising it by one, and dividing by that new value, a mechanical three-step process that becomes fast and nearly automatic with practice.</p>
                <p>Recognizing when a given integrand is secretly the negative-one exponent case, such as one over x squared times x, requires careful algebraic simplification first, since the logarithmic case can hide inside an expression that doesn't superficially look like a simple one-over-x term.</p>
                <ul>
                    <li>Mechanical Three-Step Process: Identifying the exponent, verifying it isn't negative one, raising and dividing as a mechanical process.</li><li>Fast Automatic Practice: Becoming fast and nearly automatic with practice at this mechanical process.</li><li>Hidden Logarithmic Case Recognition: Recognizing when a given integrand is secretly the negative-one exponent case.</li><li>Pre-Simplification Requirement: Requiring careful algebraic simplification first since the case can hide inside an expression.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int \frac{dx}{x^2 \cdot x^{-1}} = \int \frac{dx}{x} = \ln|x| + C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Power Rule for Integration and the Logarithmic Singularity</h3>
                <p>Semiconductor electric field calculations occasionally produce an integrand following an inverse-distance relationship, exactly the negative-one exponent case this level's logarithmic singularity addresses, requiring the natural logarithm antiderivative rather than the ordinary power rule result.</p>
                <p>Recognizing this logarithmic singularity correctly matters practically because applying the ordinary power rule formula incorrectly to this specific exponent would produce a division-by-zero nonsense result rather than the correct, physically meaningful logarithmic field potential expression.</p>
                <ul>
                    <li>Inverse-Distance Field Relationship: Producing an integrand following an inverse-distance relationship in field calculations.</li><li>Logarithmic Singularity Exponent Match: Matching exactly the negative-one exponent case this level's singularity addresses.</li><li>Required Logarithmic Antiderivative: Requiring the natural logarithm antiderivative rather than the ordinary power rule result.</li><li>Division-by-Zero Nonsense Risk: Producing nonsense from incorrectly applying the ordinary power rule formula at this exponent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} E(r) = \frac{\lambda}{2\pi\varepsilon r} \\ \implies \phi(r) = -\frac{\lambda}{2\pi\varepsilon}\ln r + C \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Antiderivative Family & Integral Curve Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying antiderivative families, the arbitrary constant C, initial value problems, and antiderivative tables conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Constant C</span><span class="ctrl-val" id="calculusindefiniteintegrals_l3_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l3_c1" min="-5.0" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l3_c1_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Power p</span><span class="ctrl-val" id="calculusindefiniteintegrals_l3_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l3_c2" min="-2.0" max="4.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l3_c2_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_3();">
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
                <div class="ro-label">Antiderivative F(x) + C</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Integral Curve Family</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l3_q1">
            <div class="quiz-q-text">What is $\int x^{-1}\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q1', 0)">A) $x + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q1', 1)">B) $\frac{x^0}{0} + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q1', 2)">C) $\ln|x| + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q1', 3)">D) $-x^{-2} + C$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l3_q2">
            <div class="quiz-q-text">What is $\int x^{3/2}\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q2', 0)">A) $\frac{5}{2}x^{5/2} + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q2', 1)">B) $x^{5/2} + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q2', 2)">C) $\frac{3}{2}x^{1/2} + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q2', 3)">D) $\frac{2}{5}x^{5/2} + C$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l3_q3">
            <div class="quiz-q-text">The field of a long charged line is $E \propto \frac{1}{r}$. How does the potential depend on $r$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q3', 0)">A) $\propto -\ln r + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q3', 1)">B) $\propto r^2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q3', 2)">C) It is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l3_q3', 3)">D) $\propto \frac{1}{r}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Indefinite Integrals Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the power rule for integration and the logarithmic singularity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcindef3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: EXPONENTIAL AND TRIGONOMETRIC ANTIDERIVATIVE TABLES (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Exponential and Trigonometric Antiderivative Tables (Tier 4)</div>
            <div class="level-subtitle">Core antiderivative formulas for natural exponential, circular, and hyperbolic functions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Exponential and Trigonometric Antiderivative Tables</h3>
                <p>Exponential and trigonometric antiderivative tables catalog the known antiderivatives for this frequently-encountered function family, with the exponential function's own antiderivative being itself, exactly paralleling its own unique self-derivative property covered elsewhere in this course.</p>
                <p>Trigonometric antiderivatives follow a cyclic pattern through sine and cosine with alternating signs, a pattern directly inherited from the cyclic pattern their own derivatives follow, making memorizing one table largely sufficient to reconstruct the other through this derivative-antiderivative inverse relationship.</p>
                <ul>
                    <li>Known Antiderivative Cataloging: Cataloging the known antiderivatives for the exponential and trigonometric function family.</li><li>Self-Antiderivative Exponential: Being its own antiderivative, paralleling the exponential's own unique self-derivative property.</li><li>Cyclic Sine-Cosine Pattern: Following a cyclic pattern through sine and cosine with alternating signs.</li><li>Table-Reconstruction Sufficiency: Making memorizing one table largely sufficient to reconstruct the other via the inverse relationship.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int e^x\,dx = e^x + C,\quad \int \sin x\,dx = -\cos x + C \\ \int \cos x\,dx = \sin x + C \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Exponential and Trigonometric Antiderivative Tables</h3>
                <p>Quantitatively applying these antiderivative tables to composite exponential or trigonometric expressions, where the exponent or argument is itself a function of x, requires recognizing a disguised chain-rule structure and applying u-substitution to reduce the composite expression to a simple table lookup.</p>
                <p>This recognition skill, spotting when a complicated-looking integrand is secretly a simple table entry wearing a chain-rule disguise, is the genuine operator mechanic this level demands, since the table entries themselves require no further computation once correctly matched.</p>
                <ul>
                    <li>Composite Expression Challenge: Applying tables to composite expressions where the exponent or argument is itself a function of x.</li><li>Disguised Chain-Rule Recognition: Recognizing a disguised chain-rule structure within the composite expression.</li><li>U-Substitution Reduction: Applying u-substitution to reduce the composite expression to a simple table lookup.</li><li>Genuine Pattern-Matching Skill: Representing the genuine operator mechanic of spotting disguised simple table entries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int e^{3x}\,dx = \tfrac{1}{3}e^{3x} + C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Exponential and Trigonometric Antiderivative Tables</h3>
                <p>Oscillator and AC signal models in semiconductor circuit analysis require integrating a trigonometric voltage or current expression directly from these antiderivative tables, converting a known instantaneous signal expression into its corresponding accumulated charge or flux expression.</p>
                <p>This table-based integration lets circuit simulation software compute accumulated quantities analytically and instantly for any periodic signal expressible in these standard trigonometric or exponential forms, avoiding slower numerical integration for the large fraction of circuit signals that fit this common pattern.</p>
                <ul>
                    <li>Direct Table-Based Integration: Integrating a trigonometric voltage or current expression directly from the antiderivative tables.</li><li>Instantaneous-to-Accumulated Conversion: Converting a known instantaneous signal expression into an accumulated charge or flux expression.</li><li>Analytical Instant Computation: Computing accumulated quantities analytically and instantly for table-matching periodic signals.</li><li>Numerical Integration Avoidance: Avoiding slower numerical integration for signals fitting this common standard pattern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} Q(t) = \int I_0 \sin(\omega t)\,dt \\ = -\frac{I_0}{\omega}\cos(\omega t) + C \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Antiderivative Family & Integral Curve Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying antiderivative families, the arbitrary constant C, initial value problems, and antiderivative tables conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Constant C</span><span class="ctrl-val" id="calculusindefiniteintegrals_l4_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l4_c1" min="-5.0" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l4_c1_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Power p</span><span class="ctrl-val" id="calculusindefiniteintegrals_l4_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l4_c2" min="-2.0" max="4.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l4_c2_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_4();">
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
                <div class="ro-label">Antiderivative F(x) + C</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Integral Curve Family</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l4_q1">
            <div class="quiz-q-text">What is $\int \sin x\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q1', 0)">A) $\cos x + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q1', 1)">B) $-\cos x + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q1', 2)">C) $\sin x + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q1', 3)">D) $-\sin x + C$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l4_q2">
            <div class="quiz-q-text">What is $\int e^{-2x}\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q2', 0)">A) $\frac{1}{2}e^{-2x} + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q2', 1)">B) $e^{-2x} + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q2', 2)">C) $-\frac{1}{2}e^{-2x} + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q2', 3)">D) $-2e^{-2x} + C$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l4_q3">
            <div class="quiz-q-text">An AC current $I_0\sin(\omega t)$ charges a node. How does the amplitude of the accumulated charge depend on $\omega$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q3', 0)">A) It is independent of $\omega$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q3', 1)">B) It is $I_0\omega$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q3', 2)">C) It grows with $\omega$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l4_q3', 3)">D) It is $\frac{I_0}{\omega}$, smaller at higher frequency.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Indefinite Integrals Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in exponential and trigonometric antiderivative tables and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcindef4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: INITIAL VALUE PROBLEMS (IVPS) AND BOUNDARY PINNING (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Initial Value Problems (IVPs) and Boundary Pinning (Tier 5)</div>
            <div class="level-subtitle">Using initial conditions f(x_0)=y_0 to uniquely determine the constant C from a general family.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Initial Value Problems (IVPs) and Boundary Pinning</h3>
                <p>An initial value problem combines a differential equation with a specific known value at a particular point, and solving it means finding the antiderivative family first and then using the given initial condition to pin down the single specific constant C appropriate to that particular scenario.</p>
                <p>This boundary-pinning process is what converts the abstractly general, C-containing antiderivative family covered earlier in this course into one concrete, fully-determined function uniquely matching the specific physical or mathematical situation the initial value problem describes.</p>
                <ul>
                    <li>Differential-Equation-Plus-Condition Combination: Combining a differential equation with a specific known value at a particular point.</li><li>Family-Then-Pin Solution Process: Finding the antiderivative family first, then using the condition to pin down the specific constant.</li><li>Boundary-Pinning Conversion: Converting the abstractly general antiderivative family into one concrete, fully-determined function.</li><li>Unique Scenario Matching: Uniquely matching the specific physical or mathematical situation the problem describes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} y' = 2x,\quad y(1) = 3 \\ \implies y = x^2 + C,\ \ C = 2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Initial Value Problems (IVPs) and Boundary Pinning</h3>
                <p>Quantitatively solving an initial value problem means executing this process explicitly: integrating the given derivative expression to obtain the general antiderivative family, then substituting the given initial point's coordinates to solve algebraically for the specific constant C.</p>
                <p>Verifying the final solution means checking both that it satisfies the original differential equation through differentiation and that it passes through the specified initial point exactly, a dual verification step that catches errors in either the integration or the constant-solving stage.</p>
                <ul>
                    <li>Explicit Two-Step Execution: Integrating to obtain the general family, then substituting to solve for the specific constant.</li><li>Algebraic Constant Solving: Solving algebraically for the specific constant C using the given initial point's coordinates.</li><li>Dual Verification Requirement: Checking both differential equation satisfaction and exact passage through the initial point.</li><li>Dual Error Detection: Catching errors in either the integration stage or the constant-solving stage through this dual check.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} y = x^2 + 2: \\ y' = 2x \ \checkmark,\qquad y(1) = 3 \ \checkmark \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Initial Value Problems (IVPs) and Boundary Pinning</h3>
                <p>Semiconductor thermal and diffusion models routinely formulate an initial value problem using a known starting condition, such as zero dopant concentration before an implant step begins, to pin down the specific solution describing concentration evolution from that known starting point forward.</p>
                <p>This boundary-pinning technique is what connects an abstract diffusion differential equation to an actual, physically-specific predicted concentration profile a process engineer can compare directly against real measured wafer data from a specific production run.</p>
                <ul>
                    <li>Known Starting Condition Formulation: Formulating an initial value problem using a known starting condition like zero initial concentration.</li><li>Specific Solution Pinning: Pinning down the specific solution describing concentration evolution from that known starting point.</li><li>Abstract-to-Specific Connection: Connecting an abstract diffusion differential equation to an actual, physically-specific profile.</li><li>Direct Measurement Comparison: Enabling direct comparison against real measured wafer data from a specific production run.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\partial C}{\partial t} = D\frac{\partial^2 C}{\partial x^2} \\ C(x, 0) = C_0(x) \ \text{(initial profile)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Antiderivative Family & Integral Curve Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying antiderivative families, the arbitrary constant C, initial value problems, and antiderivative tables conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Constant C</span><span class="ctrl-val" id="calculusindefiniteintegrals_l5_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l5_c1" min="-5.0" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l5_c1_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Power p</span><span class="ctrl-val" id="calculusindefiniteintegrals_l5_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l5_c2" min="-2.0" max="4.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l5_c2_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_5();">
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
                <div class="ro-label">Antiderivative F(x) + C</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Integral Curve Family</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l5_q1">
            <div class="quiz-q-text">What is an initial value problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q1', 0)">A) A differential equation together with a condition such as $y(x_0) = y_0$ that fixes the constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q1', 1)">B) An integral with no limits.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q1', 2)">C) A table of antiderivatives.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q1', 3)">D) A problem with no solution.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l5_q2">
            <div class="quiz-q-text">Solve $y' = 3x^2$ with $y(0) = 4$.</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q2', 0)">A) $y = x^3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q2', 1)">B) $y = x^3 + 4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q2', 2)">C) $y = 3x^3 + 4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q2', 3)">D) $y = 6x + 4$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l5_q3">
            <div class="quiz-q-text">In a diffusion simulation, what plays the role of the initial condition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q3', 0)">A) The wafer diameter</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q3', 1)">B) The final junction depth</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q3', 2)">C) The dopant profile at the start of the anneal, $C(x, 0)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l5_q3', 3)">D) The furnace temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Indefinite Integrals Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in initial value problems (ivps) and boundary pinning and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcindef5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: LINEARITY AND OPERATIONAL TRANSFORMATIONS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Linearity and Operational Transformations (Tier 6)</div>
            <div class="level-subtitle">Distributing integration over sums and factoring out multiplicative constants.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Linearity and Operational Transformations</h3>
                <p>Linearity of integration states that the integral of a sum equals the sum of the integrals, and the integral of a constant multiple equals that constant times the integral, properties that let a complicated integrand be broken apart into simpler pieces integrated independently and then recombined.</p>
                <p>This linearity property is inherited directly from the corresponding linearity property of differentiation, since integration and differentiation are inverse operations, and an inverse of a linear operation remains linear itself, a general mathematical fact this specific case illustrates concretely.</p>
                <ul>
                    <li>Sum-and-Scalar Linearity: Stating the integral of a sum equals the sum of integrals, and a constant multiple factors out.</li><li>Decompose-and-Recombine Strategy: Breaking a complicated integrand into simpler pieces integrated independently and recombined.</li><li>Inherited From Differentiation: Inheriting this property directly from the corresponding linearity property of differentiation.</li><li>Inverse-of-Linear-Is-Linear Principle: Illustrating the general mathematical fact that an inverse of a linear operation remains linear.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int [a f(x) + b g(x)]\,dx \\ = a\int f(x)\,dx + b\int g(x)\,dx \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Linearity and Operational Transformations</h3>
                <p>Quantitatively applying linearity means splitting a sum-of-terms integrand into separate integrals, applying the appropriate table entry or rule to each piece independently, and then recombining the resulting antiderivatives with a single shared constant C rather than one constant per piece.</p>
                <p>This single-shared-constant convention matters because each piece's own individual constant would simply combine additively into one overall constant anyway, making it both unnecessary and notationally cluttered to carry separate constants through the entire computation.</p>
                <ul>
                    <li>Term-by-Term Splitting: Splitting a sum-of-terms integrand into separate integrals for independent application.</li><li>Independent Rule Application: Applying the appropriate table entry or rule to each piece independently.</li><li>Single Shared Constant: Recombining with a single shared constant C rather than one constant per piece.</li><li>Unnecessary Clutter Avoidance: Avoiding unnecessary notational clutter since individual constants would combine additively anyway.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int (3x^2 + 2\sin x)\,dx \\ = x^3 - 2\cos x + C \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Linearity and Operational Transformations</h3>
                <p>TCAD models computing a total accumulated physical quantity from several independently-contributing source terms apply linearity directly, integrating each contributing term's own rate function separately and then summing the resulting partial contributions into one total accumulated result.</p>
                <p>This linearity-based decomposition is computationally valuable because it lets a complex multi-source accumulation model be built and verified term by term, isolating any error to a specific contributing term rather than requiring the entire combined expression to be debugged as one indivisible unit.</p>
                <ul>
                    <li>Multi-Source Term Application: Applying linearity directly when computing accumulation from several independently-contributing sources.</li><li>Separate Integration, Summed Result: Integrating each term separately and summing partial contributions into one total result.</li><li>Term-by-Term Build and Verify: Building and verifying a complex multi-source model term by term through this decomposition.</li><li>Isolated Error Debugging: Isolating any error to a specific contributing term rather than debugging the whole expression at once.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int (\phi_1 + \phi_2)\,dt \\ = \int \phi_1\,dt + \int \phi_2\,dt \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Antiderivative Family & Integral Curve Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying antiderivative families, the arbitrary constant C, initial value problems, and antiderivative tables conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Constant C</span><span class="ctrl-val" id="calculusindefiniteintegrals_l6_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l6_c1" min="-5.0" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l6_c1_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Power p</span><span class="ctrl-val" id="calculusindefiniteintegrals_l6_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l6_c2" min="-2.0" max="4.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l6_c2_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_6();">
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
                <div class="ro-label">Antiderivative F(x) + C</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Integral Curve Family</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l6_q1">
            <div class="quiz-q-text">What does linearity of integration state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q1', 0)">A) $\int f^2 = (\int f)^2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q1', 1)">B) $\int \frac{f}{g} = \frac{\int f}{\int g}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q1', 2)">C) $\int fg = \int f \int g$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q1', 3)">D) $\int (af + bg) = a\int f + b\int g$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l6_q2">
            <div class="quiz-q-text">What is $\int (4x^3 - 6x + 2)\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q2', 0)">A) $x^4 - 3x^2 + 2x + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q2', 1)">B) $12x^2 - 6 + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q2', 2)">C) $x^4 - 6x^2 + 2 + C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q2', 3)">D) $4x^4 - 3x^2 + C$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l6_q3">
            <div class="quiz-q-text">Two ion species implant at fluxes $\phi_1$ and $\phi_2$. How is the total dose obtained?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q3', 0)">A) By multiplying the doses.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q3', 1)">B) By adding the separately integrated doses, since integration is linear.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q3', 2)">C) By taking the larger dose.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l6_q3', 3)">D) By averaging the fluxes.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Indefinite Integrals Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in linearity and operational transformations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcindef6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: INITIAL VALUE FORMULATION OF DIFFUSION DOPING PROFILES (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Initial Value Formulation of Diffusion Doping Profiles (Tier 7)</div>
            <div class="level-subtitle">Integrating semiconductor dopant flux to establish initial junction depth profiles.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Initial Value Formulation of Diffusion Doping Profiles</h3>
                <p>Initial value formulation of diffusion doping profiles applies this course's entire antiderivative and initial-value framework to the capstone problem of predicting a dopant's spatial concentration profile after a specific diffusion anneal step, pinned by the known pre-anneal starting concentration distribution.</p>
                <p>This capstone application synthesizes the course's complete arc, antiderivative computation, constant determination, power-rule and exponential antiderivative tables, and linearity-based decomposition, into the concrete, production-relevant task of predicting a doped semiconductor's final concentration profile.</p>
                <ul>
                    <li>Full-Framework Capstone Application: Applying the entire antiderivative and initial-value framework to predicting a doping profile.</li><li>Anneal-Step Concentration Prediction: Predicting a dopant's spatial concentration profile after a specific diffusion anneal step.</li><li>Pre-Anneal Pinning: Pinning the solution by the known pre-anneal starting concentration distribution.</li><li>Complete Course-Arc Synthesis: Synthesizing the course's complete arc into this concrete, production-relevant prediction task.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \partial_t C = D\,\partial_x^2 C \\ C(x, 0) = C_{\text{as-implanted}}(x) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Initial Value Formulation of Diffusion Doping Profiles</h3>
                <p>Quantitatively solving this diffusion initial value problem for a realistic doping profile means applying the power-rule and exponential antiderivative tables from this course to the diffusion equation's known closed-form solution structure, then pinning the result using the specific measured pre-anneal profile as the initial condition.</p>
                <p>This computation draws together every technique covered throughout this course applied to one real semiconductor process dataset, antiderivative tables, linearity decomposition for multi-term diffusion sources, and initial-value constant-pinning, producing a genuinely predictive process model rather than a purely theoretical exercise.</p>
                <ul>
                    <li>Table-Based Diffusion Solution: Applying power-rule and exponential tables to the diffusion equation's closed-form solution structure.</li><li>Measured-Profile Pinning: Pinning the result using the specific measured pre-anneal profile as the initial condition.</li><li>Full-Course Technique Convergence: Drawing together antiderivative tables, linearity, and constant-pinning applied to real data.</li><li>Genuinely Predictive Model: Producing a genuinely predictive process model rather than a purely theoretical exercise.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C(x, t) = \int_{-\infty}^{\infty} C_0(\xi)\, G(x - \xi, t)\,d\xi \\ G(x, t) = \frac{1}{\sqrt{4\pi D t}}\,e^{-x^2/4Dt} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Initial Value Formulation of Diffusion Doping Profiles</h3>
                <p>Automotive-grade diffusion process qualification ultimately requires this initial-value doping profile prediction to match measured post-anneal concentration data accurately enough that resulting junction depth and threshold voltage specifications hold across every production recipe variation the process actually encounters.</p>
                <p>This final capstone module closes the course's entire arc: from defining the basic antiderivative concept in Tier 1 through predicting a genuinely qualifiable automotive doping profile here, indefinite integration becomes load-bearing infrastructure for automotive semiconductor manufacturing precision.</p>
                <ul>
                    <li>Automotive Profile Matching Requirement: Requiring accurate matching to measured post-anneal concentration data.</li><li>Full Recipe Variation Coverage: Holding specifications across every production recipe variation the process encounters.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's basic antiderivative concept to this qualifiable doping prediction.</li><li>Load-Bearing Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor manufacturing precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |x_j^{\text{pred}} - x_j^{\text{SIMS}}| < \delta \\ \text{across recipe variation} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Antiderivative Family & Integral Curve Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying antiderivative families, the arbitrary constant C, initial value problems, and antiderivative tables conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Constant C</span><span class="ctrl-val" id="calculusindefiniteintegrals_l7_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l7_c1" min="-5.0" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l7_c1_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Power p</span><span class="ctrl-val" id="calculusindefiniteintegrals_l7_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusindefiniteintegrals_l7_c2" min="-2.0" max="4.0" step="0.5" value="1.0" oninput="document.getElementById('calculusindefiniteintegrals_l7_c2_val').innerText = this.value + ''; updateLab_calculusindefiniteintegrals_7();">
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
                <div class="ro-label">Antiderivative F(x) + C</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Integral Curve Family</div>
                <div class="ro-val" id="calculusindefiniteintegrals_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l7_q1">
            <div class="quiz-q-text">What extra information does the diffusion equation need to predict a dopant profile after anneal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q1', 0)">A) The wafer color</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q1', 1)">B) Nothing beyond the diffusion coefficient</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q1', 2)">C) The initial profile $C(x, 0)$ and boundary conditions</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q1', 3)">D) The measured final profile</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l7_q2">
            <div class="quiz-q-text">In the Green's function solution, what does $G(x, t)$ represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q2', 0)">A) The implant energy</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q2', 1)">B) A constant</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q2', 2)">C) The final profile</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q2', 3)">D) The spreading of a unit point source after time $t$, a Gaussian of width $\sqrt{2Dt}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusindefiniteintegrals_l7_q3">
            <div class="quiz-q-text">How is an annealed-profile model qualified for production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q3', 0)">A) By comparing predicted junction depth with SIMS measurements within tolerance across recipe variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q3', 1)">B) By running a longer anneal.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q3', 2)">C) By using a larger $D$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusindefiniteintegrals_l7_q3', 3)">D) By matching a textbook curve.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusindefiniteintegrals_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Indefinite Integrals Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in initial value formulation of diffusion doping profiles and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcindef7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Antiderivatives & Constant Fields</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-INDEFINITE-INTEGRALS-L1-00000000-VERIFIED</div>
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
    "calculusindefiniteintegrals_l1_q1": {
        "correct": 0,
        "exp": "The indefinite integral is the family of all antiderivatives. They differ only by a constant on an interval."
    },
    "calculusindefiniteintegrals_l1_q2": {
        "correct": 1,
        "exp": "Differentiation undoes integration. If the derivative of your answer equals the integrand, the antiderivative is right."
    },
    "calculusindefiniteintegrals_l1_q3": {
        "correct": 2,
        "exp": "The constant is fixed by a known value, usually zero dose at the start of the implant."
    },
    "calculusindefiniteintegrals_l2_q1": {
        "correct": 3,
        "exp": "Adding any constant to an antiderivative gives another one. That is why $+C$ is needed."
    },
    "calculusindefiniteintegrals_l2_q2": {
        "correct": 0,
        "exp": "$4 + C = 1$ gives $C = -3$, so $F(x) = x^2 - 3$."
    },
    "calculusindefiniteintegrals_l2_q3": {
        "correct": 1,
        "exp": "Without the constant, the model silently assumes a particular starting value. Real initial conditions are rarely zero."
    },
    "calculusindefiniteintegrals_l3_q1": {
        "correct": 2,
        "exp": "The power rule fails for $n = -1$ because it would divide by zero. This case gives the natural logarithm."
    },
    "calculusindefiniteintegrals_l3_q2": {
        "correct": 3,
        "exp": "$\\frac{x^{n+1}}{n+1}$ with $n = \\frac{3}{2}$ gives $\\frac{x^{5/2}}{5/2} = \\frac{2}{5}x^{5/2}$."
    },
    "calculusindefiniteintegrals_l3_q3": {
        "correct": 0,
        "exp": "$\\phi = -\\int E\\,dr$, and $\\int \\frac{dr}{r} = \\ln r$. This logarithmic potential appears for wires and coaxial structures."
    },
    "calculusindefiniteintegrals_l4_q1": {
        "correct": 1,
        "exp": "$\\frac{d}{dx}(-\\cos x) = \\sin x$. Sign errors here are among the most common integration mistakes."
    },
    "calculusindefiniteintegrals_l4_q2": {
        "correct": 2,
        "exp": "Differentiating $e^{-2x}$ gives a factor $-2$, so the antiderivative needs the factor $-\\frac{1}{2}$."
    },
    "calculusindefiniteintegrals_l4_q3": {
        "correct": 3,
        "exp": "$Q = -\\frac{I_0}{\\omega}\\cos(\\omega t) + C$. Faster oscillation leaves less time to accumulate charge each half cycle."
    },
    "calculusindefiniteintegrals_l5_q1": {
        "correct": 0,
        "exp": "The general solution has a free constant. The initial condition selects the one solution that matches the known state."
    },
    "calculusindefiniteintegrals_l5_q2": {
        "correct": 1,
        "exp": "$y = x^3 + C$ and $y(0) = C = 4$."
    },
    "calculusindefiniteintegrals_l5_q3": {
        "correct": 2,
        "exp": "The diffusion equation evolves a starting profile. Without $C(x, 0)$, typically the as-implanted profile, the solution is not determined."
    },
    "calculusindefiniteintegrals_l6_q1": {
        "correct": 3,
        "exp": "Integrals of sums split and constants factor out. Products and quotients do not split this way."
    },
    "calculusindefiniteintegrals_l6_q2": {
        "correct": 0,
        "exp": "Integrate term by term: $x^4 - 3x^2 + 2x$, with one combined constant $C$."
    },
    "calculusindefiniteintegrals_l6_q3": {
        "correct": 1,
        "exp": "$\\int (\\phi_1 + \\phi_2)\\,dt = \\int \\phi_1\\,dt + \\int \\phi_2\\,dt$. Each contribution can be computed and checked independently."
    },
    "calculusindefiniteintegrals_l7_q1": {
        "correct": 2,
        "exp": "The equation describes how the profile evolves. The initial profile and boundary conditions pin down the unique solution."
    },
    "calculusindefiniteintegrals_l7_q2": {
        "correct": 3,
        "exp": "Each slice of the initial profile spreads as a Gaussian. Superposing them with the integral gives the full profile, which works because diffusion is linear."
    },
    "calculusindefiniteintegrals_l7_q3": {
        "correct": 0,
        "exp": "SIMS gives the measured profile. The model must predict junction depth and shape within tolerance across the recipe window."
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
        "title": "Indefinite Integrals Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in definition of the antiderivative and indefinite integral and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Indefinite Integrals Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the essential role of the integration constant c and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Indefinite Integrals Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the power rule for integration and the logarithmic singularity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Indefinite Integrals Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in exponential and trigonometric antiderivative tables and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Indefinite Integrals Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in initial value problems (ivps) and boundary pinning and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Indefinite Integrals Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in linearity and operational transformations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Indefinite Integrals Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in initial value formulation of diffusion doping profiles and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcindef' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-INDEFINITE-INTEGRALS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusindefiniteintegrals_1() {

                var v1 = parseFloat(document.getElementById('calculusindefiniteintegrals_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusindefiniteintegrals_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusindefiniteintegrals_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusindefiniteintegrals_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusindefiniteintegrals_2() {

                var v1 = parseFloat(document.getElementById('calculusindefiniteintegrals_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusindefiniteintegrals_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusindefiniteintegrals_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusindefiniteintegrals_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusindefiniteintegrals_3() {

                var v1 = parseFloat(document.getElementById('calculusindefiniteintegrals_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusindefiniteintegrals_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusindefiniteintegrals_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusindefiniteintegrals_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusindefiniteintegrals_4() {

                var v1 = parseFloat(document.getElementById('calculusindefiniteintegrals_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusindefiniteintegrals_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusindefiniteintegrals_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusindefiniteintegrals_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusindefiniteintegrals_5() {

                var v1 = parseFloat(document.getElementById('calculusindefiniteintegrals_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusindefiniteintegrals_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusindefiniteintegrals_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusindefiniteintegrals_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusindefiniteintegrals_6() {

                var v1 = parseFloat(document.getElementById('calculusindefiniteintegrals_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusindefiniteintegrals_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusindefiniteintegrals_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusindefiniteintegrals_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusindefiniteintegrals_7() {

                var v1 = parseFloat(document.getElementById('calculusindefiniteintegrals_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusindefiniteintegrals_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusindefiniteintegrals_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusindefiniteintegrals_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusindefiniteintegrals_1();
    updateLab_calculusindefiniteintegrals_2();
    updateLab_calculusindefiniteintegrals_3();
    updateLab_calculusindefiniteintegrals_4();
    updateLab_calculusindefiniteintegrals_5();
    updateLab_calculusindefiniteintegrals_6();
    updateLab_calculusindefiniteintegrals_7();
    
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
<script id="cfs-formula-fit">
(function () {
  // Shrink a display formula just enough to fit its card (never below 62%), instead of clipping/scrolling.
  function fit() {
    document.querySelectorAll('.formula-box').forEach(function (el) {
      if (!el.offsetParent) return;
      el.style.fontSize = '';
      var base = parseFloat(getComputedStyle(el).fontSize), min = base * 0.62;
      for (var i = 0; i < 10 && el.scrollWidth > el.clientWidth + 1; i++) {
        var cur = parseFloat(getComputedStyle(el).fontSize);
        var s = Math.max(cur * 0.98 * (el.clientWidth - 32) / (el.scrollWidth - 32), min);
        el.style.fontSize = s + 'px';
        if (s <= min) break;
      }
    });
  }
  var orig = window.renderMath;
  if (typeof orig === 'function') {
    window.renderMath = function () { orig.apply(this, arguments); requestAnimationFrame(fit); setTimeout(fit, 400); };
  }
  window.addEventListener('load', function () { setTimeout(fit, 300); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { fit(); setTimeout(fit, 500); });
  window.addEventListener('resize', fit);
})();
</script>
</body>
</html>
