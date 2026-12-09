<?php
// CFS Multiple Integrals
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Multiple Integrals | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Multiple Integrals: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Double and triple integrals calculate accumulation over areas and volumes: iint f(x,y)dA and iiint f(x,y,z)dV. Applications include mass, charge, energy, heat, probability, and particle density.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusmultipleintegrals.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Multiple Integrals | CFS Masterclasses">
    <meta property="og:description" content="Double and triple integrals calculate accumulation over areas and volumes: iint f(x,y)dA and iiint f(x,y,z)dV. Applications include mass, charge, energy, heat, probability, and particle density.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusmultipleintegrals.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusmultipleintegrals.php" style="color: #76b900; font-weight: 700;">Multiple Integrals <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Double & Triple Integrals, Fubini & Volume
    </div>
    <h1>Multiple Integrals</h1>
    <p>Double and triple integrals calculate accumulation over areas and volumes: iint f(x,y)dA and iiint f(x,y,z)dV. Applications include mass, charge, energy, heat, probability, and particle density.</p>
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

<!-- LEVEL 1: DOUBLE INTEGRALS OVER RECTANGULAR REGIONS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Double Integrals over Rectangular Regions (Tier 1)</div>
            <div class="level-subtitle">Partitioning 2D domains into sub-rectangles Delta A = Delta x Delta y and taking double limits.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Double Integrals over Rectangular Regions</h3>
                <p>A double integral over a rectangular region accumulates a function's values across two dimensions simultaneously, generalizing the single-variable Riemann sum concept to a two-dimensional grid of small rectangular patches rather than a one-dimensional sequence of small strips.</p>
                <p>Over a simple rectangular domain, this double integral can be computed as two successive single-variable integrations, one with respect to each variable, a computational simplification this level introduces before the more general region shapes covered in later levels require additional care.</p>
                <ul>
                    <li>Two-Dimensional Simultaneous Accumulation: Accumulating a function's values across two dimensions simultaneously.</li><li>Riemann Sum Generalization: Generalizing the single-variable Riemann sum to a two-dimensional grid of small patches.</li><li>Rectangular-Domain Simplification: Computing this as two successive single-variable integrations over a simple rectangular domain.</li><li>Preparation for General Regions: Introducing this simplification before later levels require care for more general region shapes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\iint_R f(x,y)\,dA = \int_c^d \int_a^b f(x,y)\,dx\,dy \text{ (double integral over rectangle)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Double Integrals over Rectangular Regions</h3>
                <p>Quantitatively computing a double integral over a rectangle means performing the inner integration with respect to one variable while temporarily treating the other variable as a constant, then performing the outer integration with respect to the remaining variable on the resulting expression.</p>
                <p>This inner-then-outer procedure treats the partially-integrated inner result as an ordinary single-variable function of the remaining variable, letting every single-variable integration technique covered elsewhere in this course apply directly to the outer integration step.</p>
                <ul>
                    <li>Inner-Outer Sequential Procedure: Performing inner integration with one variable held constant, then outer integration.</li><li>Temporary Constant Treatment: Treating the outer variable as a constant temporarily during the inner integration step.</li><li>Ordinary Function Treatment: Treating the partially-integrated result as an ordinary single-variable function.</li><li>Direct Single-Variable Technique Application: Letting single-variable techniques apply directly to the outer integration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_0^1\int_0^2 xy\,dx\,dy = \int_0^1 2y\,dy = 1 \text{ (inner-then-outer double integral)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Double Integrals over Rectangular Regions</h3>
                <p>Semiconductor wafer surface metrology computes total surface deviation or total film volume over a rectangular measurement grid using exactly this double integral framework, summing a measured height or thickness function across both spatial dimensions of the inspection region simultaneously.</p>
                <p>This rectangular-region integration provides the baseline computational approach before the more complex device layouts with non-rectangular boundaries, covered in later levels of this course, require the additional region-boundary handling techniques those levels introduce.</p>
                <ul>
                    <li>Total Surface/Volume Computation: Computing total surface deviation or film volume over a rectangular measurement grid.</li><li>Simultaneous Both-Dimension Summing: Summing a measured function across both spatial dimensions simultaneously.</li><li>Baseline Computational Approach: Providing the baseline approach before more complex non-rectangular layouts require more.</li><li>Preparation for Boundary Handling: Preparing for the additional region-boundary techniques later levels introduce.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{film}} = \iint_{\text{grid}} t(x,y)\,dx\,dy \text{ (rectangular-region film volume measurement)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Multiple Integral Volume & Mass Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>X-Dimension Bound X_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l1_c1_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l1_c1" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l1_c1_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Y-Dimension Bound Y_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l1_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l1_c2" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l1_c2_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_1();">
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
                <div class="ro-label">Double Integral Value iint f dA</div>
                <div class="ro-val" id="calculusmultipleintegrals_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusmultipleintegrals_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l1_q1">
            <div class="quiz-q-text">In Multiple Integrals (Tier 1: Double Integrals over Rectangular Regions), which foundational theorem, limit property, or analytical invariant fundamentally governs partitioning 2d domains into sub-rectangles delta a = delta x delta y and taking double limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q1', 0)">A) Double Integrals over Rectangular Regions (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q1', 1)">B) Assuming Double Integrals over Rectangular Regions (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q1', 2)">C) Treating Double Integrals over Rectangular Regions (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Double Integrals over Rectangular Regions (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l1_q2">
            <div class="quiz-q-text">In mathematical formulations of Double Integrals over Rectangular Regions at Level 1, which governing equation correctly expresses the analytical mechanics of partitioning 2d domains into sub-rectangles delta a = delta x delta y and taking double limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l1_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Double Integrals over Rectangular Regions (Level 1) operationalized across double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q3', 2)">C) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Multiple Integrals Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in double integrals over rectangular regions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcmulti1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: FUBINI'S THEOREM AND ITERATED INTEGRALS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Fubini's Theorem and Iterated Integrals (Tier 2)</div>
            <div class="level-subtitle">Converting double integrals into sequential single integrals; independence of integration order.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Fubini's Theorem and Iterated Integrals</h3>
                <p>Fubini's theorem formally justifies computing a double integral as an iterated integral in either order, integrating with respect to x first then y, or y first then x, guaranteeing both orders produce the identical final numerical result whenever the function satisfies specific continuity or integrability conditions.</p>
                <p>This theorem transforms what might otherwise seem like an arbitrary computational choice into a genuinely justified mathematical fact, since without Fubini's theorem there would be no guarantee that choosing a convenient integration order wouldn't accidentally change the computed answer.</p>
                <ul>
                    <li>Order-Independence Justification: Formally justifying that computing a double integral in either iteration order works.</li><li>Identical-Result Guarantee: Guaranteeing both integration orders produce the identical final numerical result.</li><li>Continuity Condition Requirement: Requiring specific continuity or integrability conditions for this guarantee to hold.</li><li>Arbitrary-Choice-to-Justified-Fact Transformation: Transforming an apparently arbitrary choice into a genuinely justified mathematical fact.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_a^b\int_c^d f(x,y)\,dy\,dx = \int_c^d\int_a^b f(x,y)\,dx\,dy \text{ (Fubini's theorem, order interchangeable)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Fubini's Theorem and Iterated Integrals</h3>
                <p>Quantitatively exploiting Fubini's theorem means choosing whichever integration order makes the specific integrand easier to work with, a strategic decision this level develops judgment for, since one order can be dramatically simpler than the other depending on the integrand's own specific algebraic structure.</p>
                <p>Verifying both integration orders produce the same numerical result on a specific example builds concrete confidence in Fubini's theorem's abstract guarantee, a useful sanity check before relying on order-switching as a genuine computational simplification strategy.</p>
                <ul>
                    <li>Strategic Order Selection: Choosing whichever integration order makes the specific integrand easier to work with.</li><li>Structure-Dependent Simplicity: Finding one order dramatically simpler than the other depending on integrand structure.</li><li>Concrete Confidence Building: Verifying both orders match on a specific example to build concrete confidence in the theorem.</li><li>Sanity-Check Before Reliance: Providing a useful sanity check before relying on order-switching as a genuine strategy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_0^1\int_0^1 (x+y)\,dy\,dx = \int_0^1\int_0^1 (x+y)\,dx\,dy = 1 \text{ (both orders verified equal)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Fubini's Theorem and Iterated Integrals</h3>
                <p>Semiconductor thermal field simulations apply Fubini's theorem when integrating a two-dimensional heat generation profile across a device's surface, choosing whichever integration order, along the gate width direction first or along the channel length direction first, simplifies the specific heat profile's integral most.</p>
                <p>This order-choice flexibility matters practically for simulation efficiency, since a heat generation profile that varies simply along one dimension but complexly along the other benefits from integrating the simple dimension first, a computational optimization Fubini's theorem explicitly permits.</p>
                <ul>
                    <li>Thermal Profile Integration Application: Integrating a two-dimensional heat generation profile across a device's surface.</li><li>Direction-Choice Flexibility: Choosing whichever direction, gate width or channel length, simplifies the specific profile's integral.</li><li>Simulation Efficiency Relevance: Mattering practically for simulation efficiency through order-choice flexibility.</li><li>Permitted Computational Optimization: Permitting this optimization explicitly through Fubini's theorem's guarantee.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\iint_{\text{device}} q(x,y)\,dA \text{ computed in whichever order simplifies the heat profile integral$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Multiple Integral Volume & Mass Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>X-Dimension Bound X_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l2_c1_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l2_c1" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l2_c1_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Y-Dimension Bound Y_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l2_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l2_c2" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l2_c2_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_2();">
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
                <div class="ro-label">Double Integral Value iint f dA</div>
                <div class="ro-val" id="calculusmultipleintegrals_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusmultipleintegrals_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l2_q1">
            <div class="quiz-q-text">In Multiple Integrals (Tier 2: Fubini's Theorem and Iterated Integrals), which foundational theorem, limit property, or analytical invariant fundamentally governs converting double integrals into sequential single integrals; independence of integration order?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q1', 0)">A) Getting Fubini's Theorem and Iterated Integrals (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q1', 1)">B) Deferring Fubini's Theorem and Iterated Integrals (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q1', 2)">C) Assuming Fubini's Theorem and Iterated Integrals (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q1', 3)">D) Skipping cross-functional review of Fubini's Theorem and Iterated Integrals (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l2_q2">
            <div class="quiz-q-text">In mathematical formulations of Fubini's Theorem and Iterated Integrals at Level 2, which governing equation correctly expresses the analytical mechanics of converting double integrals into sequential single integrals; independence of integration order?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q2', 2)">C) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l2_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Fubini's Theorem and Iterated Integrals (Level 2) operationalized across double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Multiple Integrals Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fubini's theorem and iterated integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcmulti2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: DOUBLE INTEGRALS OVER GENERAL BOUNDED REGIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Double Integrals over General Bounded Regions (Tier 3)</div>
            <div class="level-subtitle">Integrating over Type I (vertically simple) and Type II (horizontally simple) planar regions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Double Integrals over General Bounded Regions</h3>
                <p>Double integrals over general bounded regions, rather than simple rectangles, require expressing the integration limits as functions describing the region's actual boundary curves, with the inner integral's limits depending on the outer variable rather than remaining fixed constants.</p>
                <p>Correctly setting up these variable integration limits means carefully identifying which boundary curve bounds the region from above and which bounds it from below, or correspondingly from the left and right, a geometric reasoning step beyond the purely algebraic manipulation rectangular regions required.</p>
                <ul>
                    <li>Non-Rectangular Boundary Requirement: Requiring integration limits expressed as functions describing the region's actual boundary curves.</li><li>Variable Inner Limits: Depending the inner integral's limits on the outer variable rather than remaining fixed constants.</li><li>Boundary Curve Identification: Carefully identifying which boundary curve bounds the region from above, below, left, or right.</li><li>Geometric Reasoning Beyond Algebra: Requiring geometric reasoning beyond the purely algebraic manipulation rectangles required.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\iint_D f(x,y)\,dA = \int_a^b \int_{g_1(x)}^{g_2(x)} f(x,y)\,dy\,dx \text{ (general region, variable limits)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Double Integrals over General Bounded Regions</h3>
                <p>Quantitatively setting up a double integral over a general region means sketching the region first, identifying the boundary curves as explicit functions, determining the correct order of integration based on which boundary description is simpler, and then evaluating the resulting iterated integral.</p>
                <p>Converting between the two possible descriptions of the same region, vertically-simple with x-limits as constants or horizontally-simple with y-limits as constants, is a genuine skill this level develops, since some regions admit a much simpler description in one orientation than the other.</p>
                <ul>
                    <li>Sketch-First Setup Procedure: Sketching the region first before identifying boundary curves and setting up the integral.</li><li>Boundary Curve Identification: Identifying the boundary curves as explicit functions of the appropriate variable.</li><li>Order-of-Integration Determination: Determining the correct order based on which boundary description is simpler.</li><li>Vertically-vs-Horizontally-Simple Conversion: Converting between two possible region descriptions, one much simpler than the other.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D: 0\le x\le 1, \ x^2\le y\le x \implies \iint_D f\,dA = \int_0^1\int_{x^2}^x f(x,y)\,dy\,dx$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Double Integrals over General Bounded Regions</h3>
                <p>Semiconductor layout area and volume computations over irregularly-shaped layer boundaries, such as a non-rectangular metal interconnect region, require exactly this general-region double integral technique, with the layer's own boundary geometry providing the variable integration limits.</p>
                <p>Automated layout software performs this general-region integration constantly when computing actual occupied area for complex, non-rectangular layer shapes, applying the same boundary-curve-identification and limit-setup procedure covered in this level at massive scale across millions of layout features.</p>
                <ul>
                    <li>Irregular Boundary Area Computation: Computing area or volume over irregularly-shaped layer boundaries like a non-rectangular interconnect.</li><li>Layer-Geometry Limit Provision: Providing the variable integration limits from the layer's own boundary geometry.</li><li>Automated Software Application: Performing this integration constantly in automated layout software for non-rectangular shapes.</li><li>Massive-Scale Same-Procedure Application: Applying the same procedure at massive scale across millions of layout features.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$A_{\text{layer}} = \iint_{\text{layer boundary}} 1\,dA \text{ (non-rectangular layer area via general-region double integral)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Multiple Integral Volume & Mass Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>X-Dimension Bound X_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l3_c1_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l3_c1" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l3_c1_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Y-Dimension Bound Y_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l3_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l3_c2" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l3_c2_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_3();">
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
                <div class="ro-label">Double Integral Value iint f dA</div>
                <div class="ro-val" id="calculusmultipleintegrals_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusmultipleintegrals_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l3_q1">
            <div class="quiz-q-text">In Multiple Integrals (Tier 3: Double Integrals over General Bounded Regions), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating over type i (vertically simple) and type ii (horizontally simple) planar regions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q1', 0)">A) Qualifying Double Integrals over General Bounded Regions (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q1', 1)">B) Treating a marginal pass on Double Integrals over General Bounded Regions (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q1', 2)">C) Double Integrals over General Bounded Regions (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q1', 3)">D) Assuming Double Integrals over General Bounded Regions (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l3_q2">
            <div class="quiz-q-text">In mathematical formulations of Double Integrals over General Bounded Regions at Level 3, which governing equation correctly expresses the analytical mechanics of integrating over type i (vertically simple) and type ii (horizontally simple) planar regions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l3_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Double Integrals over General Bounded Regions (Level 3) operationalized across double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q3', 2)">C) Assuming the process window is symmetric without measuring both extremes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l3_q3', 3)">D) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Multiple Integrals Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in double integrals over general bounded regions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcmulti3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: TRIPLE INTEGRALS OVER SOLID REGIONS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Triple Integrals over Solid Regions (Tier 4)</div>
            <div class="level-subtitle">Accumulation over 3D volumes: dV = dx dy dz, calculating total mass, charge, and thermal energy.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Triple Integrals over Solid Regions</h3>
                <p>Triple integrals over solid regions extend the double integral concept to accumulate a function's values across three spatial dimensions simultaneously, computed as three successive nested single-variable integrations with each inner integral's limits potentially depending on the outer variables.</p>
                <p>This extension follows the same conceptual pattern established by moving from single to double integrals, adding one further dimension of accumulation while preserving the same inner-to-outer iterated integration structure that made double integrals computationally tractable.</p>
                <ul>
                    <li>Three-Dimensional Simultaneous Accumulation: Accumulating a function's values across three spatial dimensions simultaneously.</li><li>Nested Successive Integration: Computing this as three successive nested single-variable integrations.</li><li>Same Conceptual Pattern Extension: Following the same conceptual pattern established moving from single to double integrals.</li><li>Preserved Iterated Structure: Preserving the same inner-to-outer iterated integration structure that made double integrals tractable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\iiint_E f(x,y,z)\,dV = \int_a^b\int_{g_1(x)}^{g_2(x)}\int_{h_1(x,y)}^{h_2(x,y)} f(x,y,z)\,dz\,dy\,dx$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Triple Integrals over Solid Regions</h3>
                <p>Quantitatively setting up a triple integral means identifying the solid region's own boundary surfaces, establishing which variable's limits depend on which other variables, and then evaluating the three nested integrations from innermost to outermost in sequence.</p>
                <p>Choosing the most convenient variable ordering for a specific solid region, exactly as choosing integration order mattered for double integrals, often dramatically simplifies the resulting computation, making this ordering choice a genuine strategic decision rather than an arbitrary formality.</p>
                <ul>
                    <li>Boundary Surface Identification: Identifying the solid region's own boundary surfaces for the triple integral setup.</li><li>Variable-Dependency Establishment: Establishing which variable's limits depend on which other variables.</li><li>Innermost-to-Outermost Evaluation: Evaluating the three nested integrations from innermost to outermost in sequence.</li><li>Strategic Ordering Choice: Choosing the most convenient variable ordering as a genuine strategic decision, not a formality.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E: \ 0\le x\le 1, \ 0\le y\le x, \ 0\le z\le xy \implies \iiint_E 1\,dV = \int_0^1\int_0^x\int_0^{xy} dz\,dy\,dx$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Triple Integrals over Solid Regions</h3>
                <p>Semiconductor package and die volume computations over genuinely three-dimensional solid regions, such as an irregularly-shaped mold compound encapsulation or a complex interconnect stack, require exactly this triple integral technique applied to the component's actual three-dimensional boundary geometry.</p>
                <p>This triple integral approach provides the rigorous volume computation foundation underlying thermal and mechanical stress simulations, since these simulations need accurate component volumes computed from actual geometry rather than crude geometric approximations.</p>
                <ul>
                    <li>Genuine 3D Solid Region Application: Applying this technique to genuinely three-dimensional solid regions like mold compound encapsulation.</li><li>Actual Boundary Geometry: Applying this to the component's actual three-dimensional boundary geometry, not an approximation.</li><li>Rigorous Volume Computation Foundation: Providing the rigorous foundation underlying thermal and mechanical stress simulations.</li><li>Accuracy Over Crude Approximation: Requiring accurate component volumes rather than crude geometric approximations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{package}} = \iiint_{\text{mold compound region}} 1\,dV \text{ (3D package volume via triple integral)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Multiple Integral Volume & Mass Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>X-Dimension Bound X_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l4_c1_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l4_c1" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l4_c1_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Y-Dimension Bound Y_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l4_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l4_c2" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l4_c2_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_4();">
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
                <div class="ro-label">Double Integral Value iint f dA</div>
                <div class="ro-val" id="calculusmultipleintegrals_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusmultipleintegrals_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l4_q1">
            <div class="quiz-q-text">In Multiple Integrals (Tier 4: Triple Integrals over Solid Regions), which foundational theorem, limit property, or analytical invariant fundamentally governs accumulation over 3d volumes: dv = dx dy dz, calculating total mass, charge, and thermal energy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q1', 0)">A) Setting design margin for Triple Integrals over Solid Regions (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q1', 1)">B) The core engineering purpose of Triple Integrals over Solid Regions (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q1', 2)">C) Assuming the physical limit governing Triple Integrals over Solid Regions (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q1', 3)">D) Treating Triple Integrals over Solid Regions (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l4_q2">
            <div class="quiz-q-text">In mathematical formulations of Triple Integrals over Solid Regions at Level 4, which governing equation correctly expresses the analytical mechanics of accumulation over 3d volumes: dv = dx dy dz, calculating total mass, charge, and thermal energy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q2', 2)">C) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l4_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Triple Integrals over Solid Regions (Level 4) operationalized across double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q3', 2)">C) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l4_q3', 3)">D) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Multiple Integrals Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in triple integrals over solid regions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcmulti4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CENTERS OF MASS, MOMENTS OF INERTIA AND CENTROIDS IN 3D (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Centers of Mass, Moments of Inertia and Centroids in 3D (Tier 5)</div>
            <div class="level-subtitle">First and second volumetric moments establishing centroid coordinates and rotational inertia.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Centers of Mass, Moments of Inertia and Centroids in 3D</h3>
                <p>Centers of mass, moments of inertia, and centroids in three dimensions extend the two-dimensional versions of these concepts covered elsewhere in this course, using triple integrals in place of double integrals to account for mass or volume distributed throughout genuine three-dimensional space.</p>
                <p>Moment of inertia specifically measures a three-dimensional mass distribution's resistance to rotation about a given axis, computed by integrating the product of each infinitesimal mass element and the square of its distance from that specific rotation axis across the entire solid region.</p>
                <ul>
                    <li>Two-to-Three-Dimension Extension: Extending the two-dimensional versions of these concepts using triple integrals.</li><li>Genuine 3D Mass/Volume Accounting: Accounting for mass or volume distributed throughout genuine three-dimensional space.</li><li>Rotational Resistance Measurement: Measuring a mass distribution's resistance to rotation about a given axis via moment of inertia.</li><li>Distance-Squared Integration: Integrating the product of mass element and squared distance from the rotation axis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\bar{x} = \frac{1}{M}\iiint_E x\,\rho\,dV; \quad I_z = \iiint_E (x^2+y^2)\,\rho\,dV \text{ (3D center of mass, moment of inertia)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Centers of Mass, Moments of Inertia and Centroids in 3D</h3>
                <p>Quantitatively computing a three-dimensional center of mass means setting up and evaluating three separate triple integrals, one for each coordinate direction, then dividing each result by the solid's total mass computed from its own separate triple integral.</p>
                <p>Computing a moment of inertia about a specific axis means identifying the correct distance-squared expression for that particular axis, since the distance formula changes depending on which axis, x, y, or z, the rotation is actually occurring around.</p>
                <ul>
                    <li>Three Separate Coordinate Integrals: Setting up and evaluating three separate triple integrals, one for each coordinate direction.</li><li>Mass-Normalized Division: Dividing each coordinate result by the solid's total mass from a separate triple integral.</li><li>Axis-Specific Distance Formula: Identifying the correct distance-squared expression for the specific rotation axis.</li><li>Axis-Dependent Expression Change: Changing the distance formula depending on which axis, x, y, or z, is the rotation axis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_x = \iiint_E (y^2+z^2)\,\rho\,dV \text{ (moment of inertia about x-axis specifically)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Centers of Mass, Moments of Inertia and Centroids in 3D</h3>
                <p>Semiconductor package reliability engineering computes a completed package's three-dimensional center of mass and moments of inertia directly, information essential for predicting how the package responds mechanically to vibration or shock during automotive service.</p>
                <p>These computed quantities feed directly into structural simulation software predicting resonant frequencies and mechanical stress distribution under automotive vibration profiles, making accurate three-dimensional moment computation a genuine input to automotive reliability qualification.</p>
                <ul>
                    <li>Package Center of Mass Computation: Computing a completed package's three-dimensional center of mass and moments of inertia directly.</li><li>Vibration Response Prediction: Providing information essential for predicting mechanical response to vibration or shock.</li><li>Structural Simulation Feed: Feeding directly into structural simulation software predicting resonant frequencies.</li><li>Reliability Qualification Input: Making accurate moment computation a genuine input to automotive reliability qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{package}} = \iiint_{\text{package volume}} r^2\,\rho\,dV \text{ (package moment of inertia for vibration analysis)}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Multiple Integral Volume & Mass Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>X-Dimension Bound X_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l5_c1_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l5_c1" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l5_c1_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Y-Dimension Bound Y_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l5_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l5_c2" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l5_c2_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_5();">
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
                <div class="ro-label">Double Integral Value iint f dA</div>
                <div class="ro-val" id="calculusmultipleintegrals_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusmultipleintegrals_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l5_q1">
            <div class="quiz-q-text">In Multiple Integrals (Tier 5: Centers of Mass, Moments of Inertia and Centroids in 3D), which foundational theorem, limit property, or analytical invariant fundamentally governs first and second volumetric moments establishing centroid coordinates and rotational inertia?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q1', 0)">A) Centers of Mass, Moments of Inertia and Centroids in 3D (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q1', 1)">B) Characterizing Centers of Mass, Moments of Inertia and Centroids in 3D (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q1', 2)">C) Assuming Centers of Mass, Moments of Inertia and Centroids in 3D (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q1', 3)">D) Validating Centers of Mass, Moments of Inertia and Centroids in 3D (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l5_q2">
            <div class="quiz-q-text">In mathematical formulations of Centers of Mass, Moments of Inertia and Centroids in 3D at Level 5, which governing equation correctly expresses the analytical mechanics of first and second volumetric moments establishing centroid coordinates and rotational inertia?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q2', 0)">A) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q2', 1)">B) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l5_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Centers of Mass, Moments of Inertia and Centroids in 3D (Level 5) operationalized across double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q3', 2)">C) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Multiple Integrals Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in centers of mass, moments of inertia and centroids in 3d and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcmulti5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: IMPROPER MULTIPLE INTEGRALS AND INTEGRABILITY (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Improper Multiple Integrals and Integrability (Tier 6)</div>
            <div class="level-subtitle">Handling unbounded regions or singular densities across multidimensional domains.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Improper Multiple Integrals and Integrability</h3>
                <p>Improper multiple integrals extend the single-variable improper integral concept to higher dimensions, handling integration domains that extend infinitely in one or more directions, or integrands with a singularity somewhere within an otherwise bounded region.</p>
                <p>Integrability in this higher-dimensional context asks whether this generalized improper multiple integral actually converges to a finite value, a question requiring the same careful limiting-process reasoning covered for single-variable improper integrals elsewhere in this course, now extended to multiple simultaneous dimensions.</p>
                <ul>
                    <li>Higher-Dimension Extension: Extending the single-variable improper integral concept to higher dimensions.</li><li>Infinite-Domain and Singularity Handling: Handling infinitely-extending domains or integrands with a singularity in a bounded region.</li><li>Convergence Question: Asking whether this generalized improper integral actually converges to a finite value.</li><li>Extended Limiting-Process Reasoning: Requiring the same careful reasoning covered for single-variable integrals, now in multiple dimensions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\iint_{\mathbb{R}^2} f(x,y)\,dA = \lim_{R\to\infty} \iint_{x^2+y^2\le R^2} f(x,y)\,dA \text{ (improper double integral)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Improper Multiple Integrals and Integrability</h3>
                <p>Quantitatively evaluating an improper multiple integral means taking the appropriate limit, either extending the integration region toward infinity or shrinking an excluded neighborhood around a singularity toward zero, and confirming the resulting limit produces a finite value.</p>
                <p>Converting to polar or spherical coordinates often simplifies evaluating an improper double or triple integral over a radially-symmetric domain, since the radial variable's own limit toward infinity or toward a singular point becomes a simple single-variable improper integral in that coordinate system.</p>
                <ul>
                    <li>Appropriate Limit-Taking: Taking the appropriate limit extending the region or shrinking an excluded neighborhood.</li><li>Finite-Value Confirmation: Confirming the resulting limit produces a finite value for genuine convergence.</li><li>Polar/Spherical Simplification: Simplifying evaluation over radially-symmetric domains using polar or spherical coordinates.</li><li>Reduction to Single-Variable Improper Integral: Reducing the radial variable's limit to a simple single-variable improper integral.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\iint_{\mathbb{R}^2} e^{-(x^2+y^2)}\,dA = \int_0^{2\pi}\int_0^\infty e^{-r^2} r\,dr\,d\theta = \pi \text{ (polar coordinates simplification)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Improper Multiple Integrals and Integrability</h3>
                <p>Semiconductor electromagnetic field energy calculations around a point-like charge source occasionally require integrating a field expression over an infinite or singular domain, producing exactly the improper multiple integral structure this level's convergence framework addresses.</p>
                <p>Correctly applying this improper multiple integral framework confirms whether a predicted total field energy genuinely converges to a finite, physically sensible value, or whether the idealized point-source model requires replacement with a more physically realistic extended geometry to avoid a diverging prediction.</p>
                <ul>
                    <li>Point-Source Field Energy Integration: Integrating a field expression over an infinite or singular domain around a point-like source.</li><li>Matching Improper Integral Structure: Producing exactly the improper multiple integral structure this level's framework addresses.</li><li>Finite-Physical-Value Confirmation: Confirming whether a predicted total energy genuinely converges to a finite, physical value.</li><li>Idealization Correction Signal: Signaling the need for a more realistic extended geometry if the prediction diverges instead.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{field}} = \iiint \frac{\rho^2}{r}\,dV \text{ (point-source field energy, improper triple integral convergence check)}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Multiple Integral Volume & Mass Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>X-Dimension Bound X_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l6_c1_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l6_c1" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l6_c1_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Y-Dimension Bound Y_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l6_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l6_c2" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l6_c2_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_6();">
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
                <div class="ro-label">Double Integral Value iint f dA</div>
                <div class="ro-val" id="calculusmultipleintegrals_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusmultipleintegrals_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l6_q1">
            <div class="quiz-q-text">In Multiple Integrals (Tier 6: Improper Multiple Integrals and Integrability), which foundational theorem, limit property, or analytical invariant fundamentally governs handling unbounded regions or singular densities across multidimensional domains?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Improper Multiple Integrals and Integrability (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q1', 1)">B) Assuming Improper Multiple Integrals and Integrability (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q1', 2)">C) Mastering Improper Multiple Integrals and Integrability (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q1', 3)">D) Treating edge-of-envelope behavior in Improper Multiple Integrals and Integrability (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l6_q2">
            <div class="quiz-q-text">In mathematical formulations of Improper Multiple Integrals and Integrability at Level 6, which governing equation correctly expresses the analytical mechanics of handling unbounded regions or singular densities across multidimensional domains?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q2', 0)">A) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q2', 1)">B) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l6_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Improper Multiple Integrals and Integrability (Level 6) operationalized across double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q3', 0)">A) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q3', 1)">B) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Multiple Integrals Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in improper multiple integrals and integrability and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcmulti6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: TOTAL DIE THERMAL DISSIPATION IN 3D HETEROGENEOUS STACKS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Total Die Thermal Dissipation in 3D Heterogeneous Stacks (Tier 7)</div>
            <div class="level-subtitle">Integrating non-uniform volumetric Joule heating across multi-chiplet stacked packages.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Total Die Thermal Dissipation in 3D Heterogeneous Stacks</h3>
                <p>Total die thermal dissipation in 3D heterogeneous stacks applies this course's entire multiple-integral toolkit to the capstone problem of computing total heat generation across a stacked multi-die package, integrating a position-dependent heat generation density across the full three-dimensional stack volume.</p>
                <p>This capstone application synthesizes the course's complete arc, double and triple integrals, Fubini's theorem for efficient order selection, general-region boundary handling, moment computation, and improper integral convergence checking, into the concrete, production-critical task of thermal budget certification.</p>
                <ul>
                    <li>Full-Toolkit Stack Thermal Application: Applying this course's entire multiple-integral toolkit to 3D heterogeneous stack thermal dissipation.</li><li>Position-Dependent Density Integration: Integrating a position-dependent heat generation density across the full stack volume.</li><li>Complete Course-Arc Synthesis: Synthesizing double/triple integrals, Fubini's theorem, boundary handling, moments, and improper integrals.</li><li>Thermal Budget Certification Application: Applying this synthesis to the concrete task of thermal budget certification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{total}} = \iiint_{\text{stack volume}} q(x,y,z)\,dV \text{ (3D heterogeneous stack total heat generation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Total Die Thermal Dissipation in 3D Heterogeneous Stacks</h3>
                <p>Quantitatively computing total stack thermal dissipation means applying Fubini's theorem to select the most efficient integration order across each die layer's own coordinate system, handling each die layer's general, non-rectangular boundary shape, and summing moments of thermal distribution across the full stack.</p>
                <p>This computation draws together nearly every technique covered throughout this course applied to one real 3D semiconductor package, iterated integration order selection, general-region boundary handling per layer, triple integral volume computation across the stack, and moment-based thermal distribution characterization.</p>
                <ul>
                    <li>Per-Layer Fubini Order Selection: Applying Fubini's theorem to select the most efficient order across each die layer's own system.</li><li>General Non-Rectangular Boundary Handling: Handling each die layer's general, non-rectangular boundary shape.</li><li>Thermal Moment Summation: Summing moments of thermal distribution across the full stack.</li><li>Full-Course Technique Convergence: Drawing together order selection, boundary handling, volume computation, and moment characterization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{total}} = \sum_{\text{layers}} \iiint_{\text{layer}_i} q_i(x,y,z)\,dV \text{ (per-layer integration summed across the stack)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Total Die Thermal Dissipation in 3D Heterogeneous Stacks</h3>
                <p>Automotive-grade 3D heterogeneous stack qualification ultimately requires this total thermal dissipation prediction to match measured package thermal behavior accurately enough that resulting junction temperature specifications hold across every die layer configuration and power profile the production device encounters.</p>
                <p>This final capstone module closes the course's entire arc: from double integrals over rectangles in Tier 1 through certifying a production-qualified automotive 3D stack's total thermal dissipation here, multiple integration becomes load-bearing infrastructure for automotive semiconductor manufacturing precision.</p>
                <ul>
                    <li>Thermal Prediction Matching Requirement: Requiring accurate matching to measured package thermal behavior for qualification.</li><li>Full Configuration-Profile Coverage: Holding junction temperature specifications across every layer configuration and power profile.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's rectangular double integrals to this qualified 3D stack dissipation.</li><li>Load-Bearing Infrastructure Status: Becoming load-bearing infrastructure for automotive semiconductor manufacturing precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} \iff |Q_{\text{predicted}} - Q_{\text{measured}}| < \delta \text{ across layer configuration/power profile variation}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Multiple Integral Volume & Mass Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>X-Dimension Bound X_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l7_c1_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l7_c1" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l7_c1_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Y-Dimension Bound Y_max</span><span class="ctrl-val" id="calculusmultipleintegrals_l7_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusmultipleintegrals_l7_c2" min="1.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusmultipleintegrals_l7_c2_val').innerText = this.value + 'cm'; updateLab_calculusmultipleintegrals_7();">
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
                <div class="ro-label">Double Integral Value iint f dA</div>
                <div class="ro-val" id="calculusmultipleintegrals_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulation Category</div>
                <div class="ro-val" id="calculusmultipleintegrals_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l7_q1">
            <div class="quiz-q-text">In Multiple Integrals (Tier 7: Total Die Thermal Dissipation in 3D Heterogeneous Stacks), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating non-uniform volumetric joule heating across multi-chiplet stacked packages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q1', 0)">A) Assuming the current spec for Total Die Thermal Dissipation in 3D Heterogeneous Stacks (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q1', 1)">B) Treating Total Die Thermal Dissipation in 3D Heterogeneous Stacks (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q1', 2)">C) At the frontier of Total Die Thermal Dissipation in 3D Heterogeneous Stacks (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q1', 3)">D) Deferring next-generation Total Die Thermal Dissipation in 3D Heterogeneous Stacks (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l7_q2">
            <div class="quiz-q-text">In mathematical formulations of Total Die Thermal Dissipation in 3D Heterogeneous Stacks at Level 7, which governing equation correctly expresses the analytical mechanics of integrating non-uniform volumetric joule heating across multi-chiplet stacked packages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q2', 2)">C) Treating the formula as obsolete the moment a newer process node is announced.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q2', 3)">D) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusmultipleintegrals_l7_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Total Die Thermal Dissipation in 3D Heterogeneous Stacks (Level 7) operationalized across double and triple integrals, Fubini's theorem, iterated integrals, and multidimensional mass/charge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q3', 2)">C) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusmultipleintegrals_l7_q3', 3)">D) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusmultipleintegrals_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Multiple Integrals Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in total die thermal dissipation in 3d heterogeneous stacks and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcmulti7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Multidimensional Accumulation & Volumes</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-MULTIPLE-INTEGRALS-L1-00000000-VERIFIED</div>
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
    "calculusmultipleintegrals_l1_q1": {
        "correct": 0,
        "exp": "In Double Integrals over Rectangular Regions, advanced numerical and computational calculus establishes stable discrete algorithms and exact automatic derivatives for partitioning 2d domains into sub-rectangles delta a = delta x delta y and taking double limits."
    },
    "calculusmultipleintegrals_l1_q2": {
        "correct": 2,
        "exp": "The governing formulation for Double Integrals over Rectangular Regions is $$\\iint_{\\mathcal{R}} f(x,y) \\, dA = \\lim_{\\|\\mathcal{P}\\|\\to 0} \\sum_{i=1}^m \\sum_{j=1}^n f(x_{ij}^*, y_{ij}^*) \\Delta x_i \\Delta y_j$$, which provides the exact analytical definition and operational operator structure for partitioning 2d domains into sub-rectangles delta a = delta x delta y and taking double limits."
    },
    "calculusmultipleintegrals_l1_q3": {
        "correct": 2,
        "exp": "In EDA and TCAD tools, numerical calculus and automatic differentiation enable scalable, high-speed solution of non-linear circuit and physical equations during partitioning 2d domains into sub-rectangles delta a = delta x delta y and taking double limits."
    },
    "calculusmultipleintegrals_l2_q1": {
        "correct": 0,
        "exp": "In Fubini's Theorem and Iterated Integrals, advanced numerical and computational calculus establishes stable discrete algorithms and exact automatic derivatives for converting double integrals into sequential single integrals; independence of integration order."
    },
    "calculusmultipleintegrals_l2_q2": {
        "correct": 2,
        "exp": "The governing formulation for Fubini's Theorem and Iterated Integrals is $$\\iint_{\\mathcal{R}} f(x,y) \\, dA = \\int_a^b \\left( \\int_c^d f(x,y) \\, dy \\right) dx = \\int_c^d \\left( \\int_a^b f(x,y) \\, dx \\right) dy$$, which provides the exact analytical definition and operational operator structure for converting double integrals into sequential single integrals; independence of integration order."
    },
    "calculusmultipleintegrals_l2_q3": {
        "correct": 2,
        "exp": "In EDA and TCAD tools, numerical calculus and automatic differentiation enable scalable, high-speed solution of non-linear circuit and physical equations during converting double integrals into sequential single integrals; independence of integration order."
    },
    "calculusmultipleintegrals_l3_q1": {
        "correct": 2,
        "exp": "In Double Integrals over General Bounded Regions, advanced numerical and computational calculus establishes stable discrete algorithms and exact automatic derivatives for integrating over type i (vertically simple) and type ii (horizontally simple) planar regions."
    },
    "calculusmultipleintegrals_l3_q2": {
        "correct": 0,
        "exp": "The governing formulation for Double Integrals over General Bounded Regions is $$\\iint_{\\mathcal{D}} f(x,y) \\, dA = \\int_a^b \\int_{g_1(x)}^{g_2(x)} f(x,y) \\, dy \\, dx = \\int_c^d \\int_{h_1(y)}^{h_2(y)} f(x,y) \\, dx \\, dy$$, which provides the exact analytical definition and operational operator structure for integrating over type i (vertically simple) and type ii (horizontally simple) planar regions."
    },
    "calculusmultipleintegrals_l3_q3": {
        "correct": 3,
        "exp": "In EDA and TCAD tools, numerical calculus and automatic differentiation enable scalable, high-speed solution of non-linear circuit and physical equations during integrating over type i (vertically simple) and type ii (horizontally simple) planar regions."
    },
    "calculusmultipleintegrals_l4_q1": {
        "correct": 1,
        "exp": "In Triple Integrals over Solid Regions, advanced numerical and computational calculus establishes stable discrete algorithms and exact automatic derivatives for accumulation over 3d volumes: dv = dx dy dz, calculating total mass, charge, and thermal energy."
    },
    "calculusmultipleintegrals_l4_q2": {
        "correct": 2,
        "exp": "The governing formulation for Triple Integrals over Solid Regions is $$\\iiint_{\\mathcal{E}} f(x,y,z) \\, dV = \\int_a^b \\int_{u_1(x)}^{u_2(x)} \\int_{w_1(x,y)}^{w_2(x,y)} f(x,y,z) \\, dz \\, dy \\, dx$$, which provides the exact analytical definition and operational operator structure for accumulation over 3d volumes: dv = dx dy dz, calculating total mass, charge, and thermal energy."
    },
    "calculusmultipleintegrals_l4_q3": {
        "correct": 3,
        "exp": "In EDA and TCAD tools, numerical calculus and automatic differentiation enable scalable, high-speed solution of non-linear circuit and physical equations during accumulation over 3d volumes: dv = dx dy dz, calculating total mass, charge, and thermal energy."
    },
    "calculusmultipleintegrals_l5_q1": {
        "correct": 0,
        "exp": "In Centers of Mass, Moments of Inertia and Centroids in 3D, advanced numerical and computational calculus establishes stable discrete algorithms and exact automatic derivatives for first and second volumetric moments establishing centroid coordinates and rotational inertia."
    },
    "calculusmultipleintegrals_l5_q2": {
        "correct": 0,
        "exp": "The governing formulation for Centers of Mass, Moments of Inertia and Centroids in 3D is $$\\bar{z} = \\frac{\\iiint z \\rho(x,y,z) dV}{\\iiint \\rho(x,y,z) dV}, \\quad I_z = \\iiint (x^2 + y^2) \\rho(x,y,z) \\, dV$$, which provides the exact analytical definition and operational operator structure for first and second volumetric moments establishing centroid coordinates and rotational inertia."
    },
    "calculusmultipleintegrals_l5_q3": {
        "correct": 2,
        "exp": "In EDA and TCAD tools, numerical calculus and automatic differentiation enable scalable, high-speed solution of non-linear circuit and physical equations during first and second volumetric moments establishing centroid coordinates and rotational inertia."
    },
    "calculusmultipleintegrals_l6_q1": {
        "correct": 2,
        "exp": "In Improper Multiple Integrals and Integrability, advanced numerical and computational calculus establishes stable discrete algorithms and exact automatic derivatives for handling unbounded regions or singular densities across multidimensional domains."
    },
    "calculusmultipleintegrals_l6_q2": {
        "correct": 0,
        "exp": "The governing formulation for Improper Multiple Integrals and Integrability is $$\\iint_{\\mathbb{R}^2} e^{-(x^2+y^2)} \\, dA = \\int_0^{2\\pi} \\int_0^\\infty e^{-r^2} r \\, dr \\, d\\theta = \\pi$$, which provides the exact analytical definition and operational operator structure for handling unbounded regions or singular densities across multidimensional domains."
    },
    "calculusmultipleintegrals_l6_q3": {
        "correct": 0,
        "exp": "In EDA and TCAD tools, numerical calculus and automatic differentiation enable scalable, high-speed solution of non-linear circuit and physical equations during handling unbounded regions or singular densities across multidimensional domains."
    },
    "calculusmultipleintegrals_l7_q1": {
        "correct": 2,
        "exp": "In Total Die Thermal Dissipation in 3D Heterogeneous Stacks, advanced numerical and computational calculus establishes stable discrete algorithms and exact automatic derivatives for integrating non-uniform volumetric joule heating across multi-chiplet stacked packages."
    },
    "calculusmultipleintegrals_l7_q2": {
        "correct": 3,
        "exp": "The governing formulation for Total Die Thermal Dissipation in 3D Heterogeneous Stacks is $$P_{\\text{total}} = \\sum_{k=1}^{N_{\\text{chip}}} \\iiint_{V_k} \\mathbf{J}(\\mathbf{r}) \\cdot \\mathbf{E}(\\mathbf{r}) \\, dV = \\iiint_{\\text{Package}} q'''(\\mathbf{r}) \\, dV$$, which provides the exact analytical definition and operational operator structure for integrating non-uniform volumetric joule heating across multi-chiplet stacked packages."
    },
    "calculusmultipleintegrals_l7_q3": {
        "correct": 3,
        "exp": "In EDA and TCAD tools, numerical calculus and automatic differentiation enable scalable, high-speed solution of non-linear circuit and physical equations during integrating non-uniform volumetric joule heating across multi-chiplet stacked packages."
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
        "title": "Multiple Integrals Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in double integrals over rectangular regions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Multiple Integrals Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fubini's theorem and iterated integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Multiple Integrals Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in double integrals over general bounded regions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Multiple Integrals Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in triple integrals over solid regions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Multiple Integrals Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in centers of mass, moments of inertia and centroids in 3d and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Multiple Integrals Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in improper multiple integrals and integrability and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Multiple Integrals Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in total die thermal dissipation in 3d heterogeneous stacks and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcmulti' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-MULTIPLE-INTEGRALS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusmultipleintegrals_1() {

                var v1 = parseFloat(document.getElementById('calculusmultipleintegrals_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusmultipleintegrals_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusmultipleintegrals_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusmultipleintegrals_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusmultipleintegrals_2() {

                var v1 = parseFloat(document.getElementById('calculusmultipleintegrals_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusmultipleintegrals_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusmultipleintegrals_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusmultipleintegrals_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusmultipleintegrals_3() {

                var v1 = parseFloat(document.getElementById('calculusmultipleintegrals_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusmultipleintegrals_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusmultipleintegrals_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusmultipleintegrals_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusmultipleintegrals_4() {

                var v1 = parseFloat(document.getElementById('calculusmultipleintegrals_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusmultipleintegrals_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusmultipleintegrals_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusmultipleintegrals_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusmultipleintegrals_5() {

                var v1 = parseFloat(document.getElementById('calculusmultipleintegrals_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusmultipleintegrals_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusmultipleintegrals_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusmultipleintegrals_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusmultipleintegrals_6() {

                var v1 = parseFloat(document.getElementById('calculusmultipleintegrals_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusmultipleintegrals_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusmultipleintegrals_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusmultipleintegrals_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusmultipleintegrals_7() {

                var v1 = parseFloat(document.getElementById('calculusmultipleintegrals_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusmultipleintegrals_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusmultipleintegrals_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusmultipleintegrals_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusmultipleintegrals_1();
    updateLab_calculusmultipleintegrals_2();
    updateLab_calculusmultipleintegrals_3();
    updateLab_calculusmultipleintegrals_4();
    updateLab_calculusmultipleintegrals_5();
    updateLab_calculusmultipleintegrals_6();
    updateLab_calculusmultipleintegrals_7();
    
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
